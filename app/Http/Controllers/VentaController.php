<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Arqueo;
use App\Models\ArqueoDetalle;
use App\Models\Inventario;
use App\Models\Venta;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ajuste = Ajuste::query()->first();

        $hoy = now()->format('Y-m-d');
        $inicioMes = now()->startOfMonth()->format('Y-m-d');

        $stats = [
            'ventas_hoy' => Venta::where('estado', 'emitida')->whereDate('fecha_venta', $hoy)->count(),
            'total_hoy' => (float) Venta::where('estado', 'emitida')->whereDate('fecha_venta', $hoy)->sum('total_venta'),
            'ventas_mes' => Venta::where('estado', 'emitida')->whereDate('fecha_venta', '>=', $inicioMes)->count(),
            'total_mes' => (float) Venta::where('estado', 'emitida')->whereDate('fecha_venta', '>=', $inicioMes)->sum('total_venta'),
            'total_general' => (float) Venta::where('estado', 'emitida')->sum('total_venta'),
            'canceladas' => Venta::where('estado', 'cancelada')->count(),
        ];

        $query = Venta::with(['sucursal', 'cliente', 'usuario']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('cliente', fn($sq) => $sq->where('nombres_apellidos', 'like', "%{$search}%")->orWhere('ci_nit', 'like', "%{$search}%"))
                  ->orWhereHas('sucursal', fn($sq) => $sq->where('nombre', 'like', "%{$search}%"))
                  ->orWhereHas('usuario', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($estado = $request->input('estado')) {
            $query->where('estado', $estado);
        } else {
            $query->whereIn('estado', ['emitida', 'cancelada', 'devuelta']);
        }

        if ($fecha_desde = $request->input('fecha_desde')) {
            $query->whereDate('fecha_venta', '>=', $fecha_desde);
        }

        if ($fecha_hasta = $request->input('fecha_hasta')) {
            $query->whereDate('fecha_venta', '<=', $fecha_hasta);
        }

        $ventas = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        $tieneArqueoAbierto = Arqueo::query()->where('estado', 'abierto')->exists();

        // Chart data: daily sales last 7 days
        $dias = collect();
        $ventasDiarias = collect();
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i)->format('Y-m-d');
            $dias->push(now()->subDays($i)->format('d/m'));
            $ventasDiarias->push((float) Venta::where('estado', 'emitida')->whereDate('fecha_venta', $fecha)->sum('total_venta'));
        }

        // Payment type distribution
        $tipoPago = Venta::where('estado', 'emitida')
            ->selectRaw('tipo_pago, COUNT(*) as total')
            ->groupBy('tipo_pago')
            ->pluck('total', 'tipo_pago');

        return view('admin.ventas.index', compact('ajuste', 'ventas', 'stats', 'dias', 'ventasDiarias', 'tipoPago', 'tieneArqueoAbierto'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Export ventas to Excel.
     */
    public function exportar(Request $request)
    {
        return (new \App\Exports\VentasExport($request))->download();
    }

    /**
     * Reportes de ventas.
     */
    public function reportes()
    {
        $ajuste = Ajuste::query()->first();
        return view('admin.ventas.reportes', compact('ajuste'));
    }

    /**
     * Ver reporte especifico.
     */
    public function reporte(Request $request)
    {
        if ($request->input('excel')) {
            return (new \App\Exports\ReporteExport($request))->download();
        }

        if ($request->input('pdf')) {
            return $this->reportePdf($request);
        }
        $data = $this->getReporteData($request);
        return view('admin.ventas.reporte', $data);
    }

    /**
     * Generate PDF for a report.
     */
    private function reportePdf(Request $request)
    {
        $data = $this->getReporteData($request);
        extract($data);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.ventas.reporte-pdf', compact(
            'ajuste', 'tipo', 'registros', 'subtotal', 'total',
            'fecha_desde', 'fecha_hasta', 'cliente', 'divisa'
        ));
        $pdf->setPaper('letter');
        return $pdf->stream('reporte_' . $tipo . '.pdf');
    }

    /**
     * Get report data (shared between view and PDF).
     */
    private function getReporteData(Request $request)
    {
        $ajuste = Ajuste::query()->first();
        $tipo = $request->input('tipo', 'general');
        $fecha_desde = $request->input('fecha_desde');
        $fecha_hasta = $request->input('fecha_hasta');
        $cliente_id = $request->input('cliente_id');
        $divisa = $ajuste->divisa ?? 'Bs.';
        $cliente = null;

        switch ($tipo) {
            case 'diario':
                $query = Venta::with(['sucursal', 'cliente', 'usuario']);
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $query->where('estado', 'emitida')->orderBy('fecha_venta', 'desc');
                $registros = $query->get();
                $subtotal = $registros->sum('total_venta');
                $total = $registros->count();
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');

            case 'cliente':
                $query = Venta::with(['sucursal', 'cliente', 'usuario'])->where('estado', 'emitida');
                if ($cliente_id) $query->where('cliente_id', $cliente_id);
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->orderBy('fecha_venta', 'desc')->get();
                if ($cliente_id) $cliente = \App\Models\Cliente::find($cliente_id);
                $subtotal = $registros->sum('total_venta');
                $total = $registros->count();
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');

            case 'producto':
            case 'top_productos':
                $detalles = \App\Models\VentaDetalle::with(['inventario.producto.categoria', 'inventario.producto.laboratorio', 'venta'])
                    ->whereHas('venta', fn($q) => $q->where('estado', 'emitida'));
                if ($fecha_desde) $detalles->whereHas('venta', fn($q) => $q->whereDate('fecha_venta', '>=', $fecha_desde));
                if ($fecha_hasta) $detalles->whereHas('venta', fn($q) => $q->whereDate('fecha_venta', '<=', $fecha_hasta));
                $registros = $detalles->get()->groupBy(fn($d) => $d->inventario?->producto?->id ?? 'sin-id')
                    ->map(fn($items, $id) => [
                        'producto' => $items->first()->inventario?->producto?->nombre_comercial ?? 'Sin nombre',
                        'concentracion' => $items->first()->inventario?->producto?->concentracion,
                        'unidad_medida' => $items->first()->inventario?->producto?->unidad_medida,
                        'laboratorio' => $items->first()->inventario?->producto?->laboratorio?->nombre,
                        'categoria' => $items->first()->inventario?->producto?->categoria?->nombre,
                        'cantidad' => $items->sum('cantidad'),
                        'total' => $items->sum(fn($d) => (float) $d->cantidad * (float) $d->precio_venta_unidad),
                    ])->sortByDesc('cantidad');
                if ($tipo === 'top_productos') $registros = $registros->take(20);
                $registros = $registros->values();
                $subtotal = $registros->sum('total');
                $total = $registros->sum('cantidad');
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');

            case 'sucursal':
                $query = Venta::with(['sucursal', 'cliente', 'usuario'])->where('estado', 'emitida');
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->get()->groupBy(fn($v) => $v->sucursal?->nombre ?? 'Sin sucursal')
                    ->map(fn($items, $nombre) => [
                        'sucursal' => $nombre,
                        'cantidad' => $items->count(),
                        'total' => $items->sum('total_venta'),
                    ])->values();
                $subtotal = $registros->sum('total');
                $total = $registros->sum('cantidad');
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');

            case 'tipo_pago':
                $query = Venta::with(['sucursal', 'cliente', 'usuario'])->where('estado', 'emitida');
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->get()->groupBy('tipo_pago')
                    ->map(fn($items, $tipo) => [
                        'tipo_pago' => ucfirst($tipo),
                        'cantidad' => $items->count(),
                        'total' => $items->sum('total_venta'),
                    ])->values();
                $subtotal = $registros->sum('total');
                $total = $registros->sum('cantidad');
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');

            default: // general
                $query = Venta::with(['sucursal', 'cliente', 'usuario'])->where('estado', 'emitida');
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->orderBy('fecha_venta', 'desc')->get();
                $subtotal = $registros->sum('total_venta');
                $total = $registros->count();
                return compact('ajuste', 'tipo', 'registros', 'subtotal', 'total', 'fecha_desde', 'fecha_hasta', 'cliente', 'divisa');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        $venta->load([
            'sucursal',
            'cliente',
            'usuario',
            'detalles.inventario.producto.categoria',
            'detalles.inventario.producto.laboratorio',
            'detalles.inventario.producto.formaFarmaceutica',
            'detalles.inventario.producto.presentacion',
            'detalles.inventario.lote',
        ]);

        $detalles = $venta->detalles->sortBy('id')->values();
        $totalItems = $detalles->sum('cantidad');
        $totalCantidad = $detalles->sum('cantidad');

        $ajuste = Ajuste::query()->first();
        return view('admin.ventas.show', compact('venta', 'detalles', 'totalItems', 'totalCantidad', 'ajuste'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        //
    }

    public function imprimir(Venta $venta)
    {
        $ajuste = Ajuste::query()->first();

        $venta->load([
            'sucursal',
            'cliente',
            'usuario',
            'detalles.inventario.producto.categoria',
            'detalles.inventario.producto.laboratorio',
            'detalles.inventario.producto.formaFarmaceutica',
            'detalles.inventario.producto.presentacion',
            'detalles.inventario.lote',
        ]);

        $detalles = $venta->detalles->sortBy('id')->values();
        $totalItems = $detalles->sum('cantidad');
        $totalCantidad = $detalles->sum('cantidad');

        $qrData = json_encode([
            'venta' => $venta->id,
            'fecha' => $venta->fecha_venta->format('d/m/Y H:i'),
            'cliente' => $venta->cliente?->nombres_apellidos ?? 'Sin cliente',
            'total' => number_format((float) $venta->total_venta, 2, '.', ','),
            'divisa' => $ajuste->divisa ?? 'Bs.',
            'estado' => $venta->estado,
        ], JSON_UNESCAPED_UNICODE);

        $qrCode = new QrCode($qrData);
        $writer = new PngWriter();
        $qrResult = $writer->write($qrCode);
        $qrDataUri = $qrResult->getDataUri();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.ventas.imprimir', compact('venta', 'detalles', 'totalItems', 'totalCantidad', 'ajuste', 'qrDataUri'))
            ->setPaper('letter');

        return $pdf->stream('venta_' . $venta->id . '.pdf');
    }

    public function imprimirTicket(Venta $venta)
    {
        $ajuste = Ajuste::query()->first();

        $venta->load([
            'sucursal',
            'cliente',
            'usuario',
            'detalles.inventario.producto.categoria',
            'detalles.inventario.producto.laboratorio',
            'detalles.inventario.producto.formaFarmaceutica',
            'detalles.inventario.producto.presentacion',
            'detalles.inventario.lote',
        ]);

        $detalles = $venta->detalles->sortBy('id')->values();
        $totalItems = $detalles->sum('cantidad');
        $totalCantidad = $detalles->sum('cantidad');

        $qrData = json_encode([
            'venta' => $venta->id,
            'fecha' => $venta->fecha_venta->format('d/m/Y H:i'),
            'cliente' => $venta->cliente?->nombres_apellidos ?? 'Sin cliente',
            'total' => number_format((float) $venta->total_venta, 2, '.', ','),
            'divisa' => $ajuste->divisa ?? 'Bs.',
            'estado' => $venta->estado,
        ], JSON_UNESCAPED_UNICODE);

        $qrCode = new QrCode($qrData);
        $writer = new PngWriter();
        $qrResult = $writer->write($qrCode);
        $qrDataUri = $qrResult->getDataUri();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.ventas.imprimir-ticket', compact('venta', 'detalles', 'totalItems', 'totalCantidad', 'ajuste', 'qrDataUri'));
        $pdf->setOption([
            'dpi' => 120,
            'defaultPaperSize' => [0, 0, 226.77, 0],
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Arial',
        ]);
        $pdf->setPaper([0, 0, 226.77, 999999], 'portrait');
        return $pdf->stream('ticket_venta_' . $venta->id . '.pdf');
    }

    public function cancel(Venta $venta)
    {
        if ($venta->estado !== 'emitida') {
            return redirect()->back()->with('error', 'Solo se pueden cancelar ventas en estado emitida.');
        }

        DB::beginTransaction();
        try {
            $venta->load('detalles');

            foreach ($venta->detalles as $detalle) {
                Inventario::where('id', $detalle->inventario_id)
                    ->increment('stock_actual', $detalle->cantidad);
            }

            $detalleArqueo = ArqueoDetalle::query()
                ->where('referencia', 'Venta #' . $venta->id)
                ->first();

            if ($detalleArqueo) {
                $arqueo = $detalleArqueo->arqueo;
                if ($arqueo && $arqueo->estado !== 'cerrado') {
                    $arqueo->decrement('total_ingresos', $detalleArqueo->monto);
                }
                $detalleArqueo->delete();
            }

            $venta->estado = 'cancelada';
            $venta->save();

            if ($venta->historial) {
                $venta->historial->update(['estado' => 'cancelada']);
            }

            DB::commit();

            return redirect()->route('admin.ventas.index')
                ->with('success', 'Venta #' . $venta->id . ' cancelada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al cancelar la venta: ' . $e->getMessage());
        }
    }
}
