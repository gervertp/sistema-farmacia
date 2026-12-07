<?php

namespace App\Exports;

use App\Models\Venta;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReporteExport
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function download()
    {
        $tipo = $this->request->input('tipo', 'general');
        $fecha_desde = $this->request->input('fecha_desde');
        $fecha_hasta = $this->request->input('fecha_hasta');
        $cliente_id = $this->request->input('cliente_id');
        $ajuste = \App\Models\Ajuste::query()->first();
        $divisa = $ajuste->divisa ?? 'Bs.';
        $nombreEmpresa = $ajuste->nombre ?? 'Farmacia';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(ucfirst(str_replace('_', ' ', $tipo)));

        $titulo = match ($tipo) {
            'diario' => 'Ventas por dia',
            'cliente' => 'Ventas por cliente',
            'producto' => 'Ventas por producto',
            'sucursal' => 'Ventas por sucursal',
            'tipo_pago' => 'Ventas por tipo de pago',
            'top_productos' => 'Productos mas vendidos',
            default => 'Reporte general de ventas',
        };

        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', $nombreEmpresa);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', $titulo . ' — ' . now()->format('d/m/Y H:i'));
        $sheet->getStyle('A2')->getFont()->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headerRow = 4;

        switch ($tipo) {
            case 'producto':
            case 'top_productos':
                $headers = ['#', 'Producto', 'Presentaci&oacute;n', 'Laboratorio', 'Categor&iacute;a', 'Cantidad', 'Total'];
                $sheet->getStyle('A' . $headerRow . ':G' . $headerRow)->getFont()->setBold(true);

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

                $row = $headerRow + 1;
                foreach ($registros as $idx => $r) {
                    $sheet->setCellValue('A' . $row, $idx + 1);
                    $sheet->setCellValue('B' . $row, $r['producto']);
                    $sheet->setCellValue('C' . $row, trim(($r['concentracion'] ?? '') . ' ' . ($r['unidad_medida'] ?? '')));
                    $sheet->setCellValue('D' . $row, $r['laboratorio'] ?? '');
                    $sheet->setCellValue('E' . $row, $r['categoria'] ?? '');
                    $sheet->setCellValue('F' . $row, $r['cantidad']);
                    $sheet->setCellValue('G' . $row, $divisa . ' ' . number_format((float) $r['total'], 2, '.', ','));
                    $row++;
                }
                break;

            case 'sucursal':
                $headers = ['#', 'Sucursal', 'Ventas', 'Total'];
                $sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->getFont()->setBold(true);

                $query = Venta::with(['sucursal'])->where('estado', 'emitida');
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->get()->groupBy(fn($v) => $v->sucursal?->nombre ?? 'Sin sucursal')
                    ->map(fn($items, $nombre) => [
                        'sucursal' => $nombre,
                        'cantidad' => $items->count(),
                        'total' => $items->sum('total_venta'),
                    ])->values();

                $row = $headerRow + 1;
                foreach ($registros as $idx => $r) {
                    $sheet->setCellValue('A' . $row, $idx + 1);
                    $sheet->setCellValue('B' . $row, $r['sucursal']);
                    $sheet->setCellValue('C' . $row, $r['cantidad']);
                    $sheet->setCellValue('D' . $row, $divisa . ' ' . number_format((float) $r['total'], 2, '.', ','));
                    $row++;
                }
                break;

            case 'tipo_pago':
                $headers = ['#', 'Tipo de pago', 'Ventas', 'Total'];
                $sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->getFont()->setBold(true);

                $query = Venta::where('estado', 'emitida');
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->get()->groupBy('tipo_pago')
                    ->map(fn($items, $tipo) => [
                        'tipo_pago' => ucfirst($tipo),
                        'cantidad' => $items->count(),
                        'total' => $items->sum('total_venta'),
                    ])->values();

                $row = $headerRow + 1;
                foreach ($registros as $idx => $r) {
                    $sheet->setCellValue('A' . $row, $idx + 1);
                    $sheet->setCellValue('B' . $row, $r['tipo_pago']);
                    $sheet->setCellValue('C' . $row, $r['cantidad']);
                    $sheet->setCellValue('D' . $row, $divisa . ' ' . number_format((float) $r['total'], 2, '.', ','));
                    $row++;
                }
                break;

            case 'cliente':
            case 'diario':
            default:
                $headers = ['# Venta', 'Cliente', 'Documento', 'Sucursal', 'Usuario', 'Fecha', 'Tipo Pago', 'Total'];
                $sheet->getStyle('A' . $headerRow . ':H' . $headerRow)->getFont()->setBold(true);

                $query = Venta::with(['sucursal', 'cliente', 'usuario'])->where('estado', 'emitida');
                if ($cliente_id) $query->where('cliente_id', $cliente_id);
                if ($fecha_desde) $query->whereDate('fecha_venta', '>=', $fecha_desde);
                if ($fecha_hasta) $query->whereDate('fecha_venta', '<=', $fecha_hasta);
                $registros = $query->orderBy('fecha_venta', 'desc')->get();

                $row = $headerRow + 1;
                foreach ($registros as $v) {
                    $sheet->setCellValue('A' . $row, $v->id);
                    $sheet->setCellValue('B' . $row, $v->cliente?->nombres_apellidos ?? 'Sin cliente');
                    $sheet->setCellValue('C' . $row, $v->cliente?->ci_nit ?? '');
                    $sheet->setCellValue('D' . $row, $v->sucursal?->nombre ?? '');
                    $sheet->setCellValue('E' . $row, $v->usuario?->name ?? '');
                    $sheet->setCellValue('F' . $row, $v->fecha_venta->format('d/m/Y H:i'));
                    $sheet->setCellValue('G' . $row, ucfirst($v->tipo_pago));
                    $sheet->setCellValue('H' . $row, $divisa . ' ' . number_format((float) $v->total_venta, 2, '.', ''));
                    $row++;
                }
                break;
        }

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . $headerRow, $h);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="reporte_' . $tipo . '.xlsx"',
        ]);
    }
}
