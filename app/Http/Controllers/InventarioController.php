<?php

namespace App\Http\Controllers;

use App\Models\InventarioAjuste;
use App\Models\InventarioTraslado;
use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Inventario;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventario::query();

        $totalItems = (clone $query)->count();
        $totalStock = (int) (clone $query)->sum('stock_actual');
        $totalBajoMinimo = (clone $query)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->count();
        $totalSinUbicacion = (clone $query)->whereNull('ubicacion_fisica_id')->count();

        $hoy = now()->toDateString();
        $en30Dias = now()->addDays(30)->toDateString();
        $totalPorVencer = (clone $query)
            ->whereHas('lote', function ($loteQuery) use ($hoy, $en30Dias) {
                $loteQuery->whereNotNull('fecha_vencimiento')
                    ->whereBetween('fecha_vencimiento', [$hoy, $en30Dias]);
            })
            ->count();

        $valorCompra = (float) ((clone $query)
            ->selectRaw('COALESCE(SUM(stock_actual * precio_compra_unidad), 0) as total')
            ->value('total') ?? 0);

        $valorVenta = (float) ((clone $query)
            ->selectRaw('COALESCE(SUM(stock_actual * precio_venta_unidad), 0) as total')
            ->value('total') ?? 0);

        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        $inicioSemana = now()->subDays(6)->startOfDay();
        $dias = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dias->push(now()->subDays($i)->format('Y-m-d'));
        }

        $comprasDiarias = Compra::query()
            ->where('estado', 'emitida')
            ->whereDate('fecha_compra', '>=', $inicioSemana)
            ->selectRaw('DATE(fecha_compra) as dia')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(total), 0) as monto')
            ->groupBy('dia')
            ->orderBy('dia')
            ->get()
            ->keyBy('dia');

        $ventasDiarias = Venta::query()
            ->where('estado', 'emitida')
            ->whereDate('fecha_venta', '>=', $inicioSemana)
            ->selectRaw('DATE(fecha_venta) as dia')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(total_venta), 0) as monto')
            ->groupBy('dia')
            ->orderBy('dia')
            ->get()
            ->keyBy('dia');

        $comprasChart = $dias->map(fn($d) => (int) ($comprasDiarias[$d]->total ?? 0));
        $ventasChart = $dias->map(fn($d) => (int) ($ventasDiarias[$d]->total ?? 0));
        $comprasMonto = $dias->map(fn($d) => (float) ($comprasDiarias[$d]->monto ?? 0));
        $ventasMonto = $dias->map(fn($d) => (float) ($ventasDiarias[$d]->monto ?? 0));

        $totalCompras7d = $comprasChart->sum();
        $totalVentas7d = $ventasChart->sum();
        $montoCompras7d = $comprasMonto->sum();
        $montoVentas7d = $ventasMonto->sum();

        return view('admin.inventarios.index', compact(
            'divisa',
            'totalItems',
            'totalStock',
            'totalBajoMinimo',
            'totalPorVencer',
            'totalSinUbicacion',
            'valorCompra',
            'valorVenta',
            'dias',
            'comprasChart',
            'ventasChart',
            'comprasMonto',
            'ventasMonto',
            'totalCompras7d',
            'totalVentas7d',
            'montoCompras7d',
            'montoVentas7d'
        ));
    }

    public function resumen(Request $request)
    {
        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        $sucursales = Sucursal::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $estadosPermitidos = ['todos', 'compra', 'ajuste', 'traslado'];
        $vencimientosPermitidos = ['todos', 'vencidos', 'por_vencer_30', 'sin_fecha', 'vigentes'];

        $filtroSucursal = $request->filled('sucursal_id') ? (int) $request->input('sucursal_id') : null;
        if ($filtroSucursal !== null && !$sucursales->contains('id', $filtroSucursal)) {
            $filtroSucursal = null;
        }

        $filtroEstado = $request->string('estado')->toString();
        if (!in_array($filtroEstado, $estadosPermitidos, true)) {
            $filtroEstado = 'todos';
        }

        $filtroVencimiento = $request->string('vencimiento')->toString();
        if (!in_array($filtroVencimiento, $vencimientosPermitidos, true)) {
            $filtroVencimiento = 'todos';
        }

        $hoy = now()->toDateString();
        $en30Dias = now()->addDays(30)->toDateString();
        $inicioCompras = now()->subDays(30)->toDateString();

        $inventarioBase = Inventario::query()
            ->from('inventarios as i')
            ->join('productos as p', 'p.id', '=', 'i.producto_id')
            ->leftJoin('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->leftJoin('sucursals as s', 's.id', '=', 'i.sucursal_id')
            ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
            ->leftJoin('proveedores as prov', 'prov.id', '=', 'l.proveedor_id')
            ->leftJoin('ubicacion_fisicas as uf', 'uf.id', '=', 'i.ubicacion_fisica_id');

        $this->aplicarFiltrosInventario($inventarioBase, $filtroSucursal, $filtroEstado, $filtroVencimiento, $hoy, $en30Dias);

        $kpis = (clone $inventarioBase)
            ->selectRaw('
                COUNT(*) as registros,
                COUNT(DISTINCT i.producto_id) as productos_unicos,
                COUNT(DISTINCT i.lote_id) as lotes_unicos,
                COALESCE(SUM(i.stock_actual), 0) as stock_total,
                COALESCE(SUM(i.stock_actual * i.precio_compra_unidad), 0) as valor_compra,
                COALESCE(SUM(i.stock_actual * i.precio_venta_unidad), 0) as valor_venta,
                SUM(CASE WHEN i.stock_actual <= i.stock_minimo THEN 1 ELSE 0 END) as bajo_minimo,
                SUM(CASE WHEN i.stock_maximo > 0 AND i.stock_actual > i.stock_maximo THEN 1 ELSE 0 END) as sobre_stock,
                SUM(CASE WHEN i.ubicacion_fisica_id IS NULL THEN 1 ELSE 0 END) as sin_ubicacion,
                SUM(CASE WHEN l.fecha_vencimiento IS NULL THEN 1 ELSE 0 END) as sin_fecha_vencimiento,
                SUM(CASE WHEN l.fecha_vencimiento < ? THEN 1 ELSE 0 END) as vencidos,
                SUM(CASE WHEN l.fecha_vencimiento BETWEEN ? AND ? THEN 1 ELSE 0 END) as por_vencer_30
            ', [$hoy, $hoy, $en30Dias])
            ->first();

        $stockPorSucursal = (clone $inventarioBase)
            ->selectRaw("COALESCE(s.nombre, 'Sin sucursal') as nombre")
            ->selectRaw('COALESCE(SUM(i.stock_actual), 0) as stock')
            ->selectRaw('COALESCE(SUM(i.stock_actual * i.precio_compra_unidad), 0) as valor_compra')
            ->selectRaw('COALESCE(SUM(i.stock_actual * i.precio_venta_unidad), 0) as valor_venta')
            ->groupBy('s.nombre')
            ->orderByDesc('stock')
            ->limit(8)
            ->get();

        $stockPorCategoria = (clone $inventarioBase)
            ->selectRaw("COALESCE(c.nombre, 'Sin categoria') as nombre")
            ->selectRaw('COALESCE(SUM(i.stock_actual), 0) as stock')
            ->selectRaw('COALESCE(SUM(i.stock_actual * i.precio_venta_unidad), 0) as valor_venta')
            ->groupBy('c.nombre')
            ->orderByDesc('stock')
            ->limit(4)
            ->get();

        $distribucionEstado = (clone $inventarioBase)
            ->selectRaw('i.estado, COUNT(*) as total')
            ->groupBy('i.estado')
            ->pluck('total', 'estado')
            ->toArray();

        $productosCriticos = (clone $inventarioBase)
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(c.nombre, "Sin categoria") as categoria')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('l.fecha_vencimiento')
            ->selectRaw('i.stock_actual')
            ->selectRaw('i.stock_minimo')
            ->selectRaw('i.stock_maximo')
            ->whereColumn('i.stock_actual', '<=', 'i.stock_minimo')
            ->orderByRaw('(i.stock_minimo - i.stock_actual) DESC')
            ->orderBy('p.nombre_comercial')
            ->limit(10)
            ->get();

        $proximosVencimientos = (clone $inventarioBase)
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('l.fecha_vencimiento')
            ->selectRaw('i.stock_actual')
            ->whereNotNull('l.fecha_vencimiento')
            ->whereDate('l.fecha_vencimiento', '>=', $hoy)
            ->whereDate('l.fecha_vencimiento', '<=', $en30Dias)
            ->where('i.stock_actual', '>', 0)
            ->orderBy('l.fecha_vencimiento')
            ->limit(10)
            ->get();

        $productosVencidos = (clone $inventarioBase)
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('l.fecha_vencimiento')
            ->selectRaw('i.stock_actual')
            ->whereNotNull('l.fecha_vencimiento')
            ->whereDate('l.fecha_vencimiento', '<', $hoy)
            ->where('i.stock_actual', '>', 0)
            ->orderBy('l.fecha_vencimiento')
            ->limit(10)
            ->get();

        $comprasBase = Compra::query()->from('compras as co');
        if ($filtroSucursal !== null) {
            $comprasBase->where('co.sucursal_id', $filtroSucursal);
        }

        $compras30Dias = (clone $comprasBase)
            ->whereDate('co.fecha_compra', '>=', $inicioCompras)
            ->selectRaw('COUNT(*) as total_compras')
            ->selectRaw('COALESCE(SUM(co.total), 0) as monto_total')
            ->first();

        $detalleCompras30Dias = CompraDetalle::query()
            ->from('compra_detalles as cd')
            ->join('compras as co', 'co.id', '=', 'cd.compra_id')
            ->when($filtroSucursal !== null, function (Builder $query) use ($filtroSucursal) {
                $query->where('co.sucursal_id', $filtroSucursal);
            })
            ->whereDate('co.fecha_compra', '>=', $inicioCompras)
            ->selectRaw('COALESCE(SUM(cd.cantidad), 0) as unidades')
            ->selectRaw('COALESCE(AVG(cd.porcentaje_ganancia_unidad), 0) as margen_promedio')
            ->selectRaw('COUNT(DISTINCT co.proveedor_id) as proveedores_activos')
            ->first();

        $topProveedores = (clone $comprasBase)
            ->join('proveedores as pr', 'pr.id', '=', 'co.proveedor_id')
            ->whereDate('co.fecha_compra', '>=', $inicioCompras)
            ->selectRaw('pr.nombre')
            ->selectRaw('COUNT(*) as compras')
            ->selectRaw('COALESCE(SUM(co.total), 0) as monto')
            ->groupBy('pr.id', 'pr.nombre')
            ->orderByDesc('monto')
            ->limit(5)
            ->get();

        $ventasBase = Venta::query()->from('ventas as v')->where('v.estado', 'emitida');
        if ($filtroSucursal !== null) {
            $ventasBase->where('v.sucursal_id', $filtroSucursal);
        }

        $ventas30Dias = (clone $ventasBase)
            ->whereDate('v.fecha_venta', '>=', $inicioCompras)
            ->selectRaw('COUNT(*) as total_ventas')
            ->selectRaw('COALESCE(SUM(v.total_venta), 0) as monto_total')
            ->first();

        $detalleVentas30Dias = VentaDetalle::query()
            ->from('venta_detalles as vd')
            ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
            ->when($filtroSucursal !== null, function (Builder $query) use ($filtroSucursal) {
                $query->where('v.sucursal_id', $filtroSucursal);
            })
            ->where('v.estado', 'emitida')
            ->whereDate('v.fecha_venta', '>=', $inicioCompras)
            ->selectRaw('COALESCE(SUM(vd.cantidad), 0) as unidades')
            ->selectRaw('COUNT(DISTINCT v.cliente_id) as clientes_activos')
            ->first();

        $topProductosVendidos = VentaDetalle::query()
            ->from('venta_detalles as vd')
            ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
            ->join('inventarios as i', 'i.id', '=', 'vd.inventario_id')
            ->join('productos as p', 'p.id', '=', 'i.producto_id')
            ->leftJoin('categorias as cat', 'cat.id', '=', 'p.categoria_id')
            ->where('v.estado', 'emitida')
            ->whereDate('v.fecha_venta', '>=', $inicioCompras)
            ->when($filtroSucursal !== null, function (Builder $query) use ($filtroSucursal) {
                $query->where('v.sucursal_id', $filtroSucursal);
            })
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(cat.nombre, "Sin categoria") as categoria')
            ->selectRaw('COALESCE(SUM(vd.cantidad), 0) as cantidad')
            ->selectRaw('COALESCE(SUM(vd.cantidad * vd.precio_venta_unidad), 0) as total')
            ->groupBy('p.id', 'p.nombre_comercial', 'cat.nombre')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->get();

        $productosSinStock = (clone $inventarioBase)
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('COALESCE(uf.nombre, "Sin ubicacion") as ubicacion')
            ->selectRaw('i.stock_actual')
            ->selectRaw('i.stock_minimo')
            ->where('i.stock_actual', 0)
            ->orderBy('p.nombre_comercial')
            ->limit(10)
            ->get();

        $productosSobreStock = (clone $inventarioBase)
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('i.stock_actual')
            ->selectRaw('i.stock_maximo')
            ->whereColumn('i.stock_actual', '>', 'i.stock_maximo')
            ->where('i.stock_maximo', '>', 0)
            ->orderByDesc('i.stock_actual')
            ->limit(10)
            ->get();

        $conteoTablas = [
            'sucursales' => Sucursal::query()->count(),
            'categorias' => Categoria::query()->count(),
            'productos' => Producto::query()->count(),
            'lotes' => Lote::query()->count(),
            'proveedores' => Proveedor::query()->count(),
            'ubicaciones' => UbicacionFisica::query()->count(),
        ];

        $detalleInventario = (clone $inventarioBase)
            ->leftJoin('forma_farmaceuticas as ff', 'ff.id', '=', 'p.forma_farmaceutica_id')
            ->leftJoin('laboratorios as lab', 'lab.id', '=', 'p.laboratorio_id')
            ->leftJoin('presentacions as pres', 'pres.id', '=', 'p.presentacion_id')
            ->leftJoin('compras as co', 'co.id', '=', 'i.compra_id')
            ->selectRaw('p.nombre_comercial as producto')
            ->selectRaw('p.concentracion')
            ->selectRaw('p.unidad_medida')
            ->selectRaw('COALESCE(pres.nombre, p.concentracion, "-") as presentacion')
            ->selectRaw('p.nombre_generico as componente')
            ->selectRaw('p.codigo_producto as codigo')
            ->selectRaw('COALESCE(p.codigo_barra, "-") as codigo_barras')
            ->selectRaw('COALESCE(ff.nombre, "-") as tipo')
            ->selectRaw('COALESCE(c.nombre, "Sin categoria") as categoria')
            ->selectRaw('COALESCE(lab.nombre, "-") as fabricante')
            ->selectRaw('COALESCE(s.nombre, "Sin sucursal") as sucursal')
            ->selectRaw('COALESCE(uf.nombre, "Sin ubicacion") as ubicacion')
            ->selectRaw('COALESCE(l.numero_lote, "-") as lote')
            ->selectRaw('l.fecha_vencimiento')
            ->selectRaw('i.stock_actual')
            ->selectRaw('i.stock_minimo')
            ->selectRaw('i.stock_maximo')
            ->selectRaw('i.precio_compra_unidad')
            ->selectRaw('i.precio_venta_unidad')
            ->selectRaw("(i.precio_venta_unidad - i.precio_compra_unidad) as margen")
            ->selectRaw('i.fecha_registro')
            ->selectRaw('i.estado as estado_movimiento')
            ->selectRaw('i.created_at as registro_fecha')
            ->selectRaw('co.fecha_compra')
            ->orderBy('p.nombre_comercial')
            ->paginate(10)
            ->withQueryString();

        $valorCompra = (float) ($kpis->valor_compra ?? 0);
        $valorVenta = (float) ($kpis->valor_venta ?? 0);
        $margenEstimado = $valorVenta - $valorCompra;

        $coberturaStock = (int) ($kpis->registros ?? 0) > 0
            ? round((((int) $kpis->registros - (int) $kpis->bajo_minimo) / (int) $kpis->registros) * 100, 2)
            : 0;

        return view('admin.inventarios.resumen', [
            'divisa' => $divisa,
            'sucursales' => $sucursales,
            'filtroSucursal' => $filtroSucursal,
            'filtroEstado' => $filtroEstado,
            'filtroVencimiento' => $filtroVencimiento,
            'hoy' => $hoy,
            'en30Dias' => $en30Dias,
            'inicioCompras' => $inicioCompras,
            'kpis' => $kpis,
            'valorCompra' => $valorCompra,
            'valorVenta' => $valorVenta,
            'margenEstimado' => $margenEstimado,
            'coberturaStock' => $coberturaStock,
            'stockPorSucursal' => $stockPorSucursal,
            'stockPorCategoria' => $stockPorCategoria,
            'distribucionEstado' => $distribucionEstado,
            'productosCriticos' => $productosCriticos,
            'proximosVencimientos' => $proximosVencimientos,
            'productosVencidos' => $productosVencidos,
            'productosSinStock' => $productosSinStock,
            'productosSobreStock' => $productosSobreStock,
            'compras30Dias' => $compras30Dias,
            'detalleCompras30Dias' => $detalleCompras30Dias,
            'topProveedores' => $topProveedores,
            'ventas30Dias' => $ventas30Dias,
            'detalleVentas30Dias' => $detalleVentas30Dias,
            'topProductosVendidos' => $topProductosVendidos,
            'conteoTablas' => $conteoTablas,
            'detalleInventario' => $detalleInventario,
        ]);
    }

    private function aplicarFiltrosInventario(Builder $query, ?int $sucursalId, string $estado, string $vencimiento, string $hoy, string $en30Dias): void
    {
        if ($sucursalId !== null) {
            $query->where('i.sucursal_id', $sucursalId);
        }

        if ($estado !== 'todos') {
            $query->where('i.estado', $estado);
        }

        switch ($vencimiento) {
            case 'vencidos':
                $query->whereNotNull('l.fecha_vencimiento')
                    ->whereDate('l.fecha_vencimiento', '<', $hoy);
                break;
            case 'por_vencer_30':
                $query->whereNotNull('l.fecha_vencimiento')
                    ->whereBetween('l.fecha_vencimiento', [$hoy, $en30Dias]);
                break;
            case 'sin_fecha':
                $query->whereNull('l.fecha_vencimiento');
                break;
            case 'vigentes':
                $query->whereNotNull('l.fecha_vencimiento')
                    ->whereDate('l.fecha_vencimiento', '>', $en30Dias);
                break;
        }
    }

    public function existencias(Request $request)
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        $query = Inventario::with([
            'producto:id,nombre_comercial,codigo_producto,codigo_barra,nombre_generico,concentracion,unidad_medida,forma_farmaceutica_id,presentacion_id,laboratorio_id,categoria_id',
            'producto.categoria:id,nombre',
            'producto.laboratorio:id,nombre',
            'producto.formaFarmaceutica:id,nombre',
            'producto.presentacion:id,nombre',
            'lote:id,numero_lote,fecha_vencimiento',
            'sucursal:id,nombre',
            'ubicacionFisica:id,nombre',
        ]);

        if ($request->filled('sucursal_id')) {
            $query->where('sucursal_id', $request->sucursal_id);
        }

        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->whereHas('producto', function ($q) use ($search) {
                $q->where('nombre_comercial', 'like', "%{$search}%")
                    ->orWhere('codigo_producto', 'like', "%{$search}%")
                    ->orWhere('codigo_barra', 'like', "%{$search}%")
                    ->orWhere('nombre_generico', 'like', "%{$search}%");
            })->orWhereHas('lote', function ($q) use ($search) {
                $q->where('numero_lote', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('sucursal_id')
            ->orderBy('producto_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventarios.existencias', compact('items', 'sucursales'));
    }

    public function movimientos(Request $request)
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();
        $filtroTipo = $request->get('tipo');

        $entradas = $filtroTipo && $filtroTipo !== 'entrada' ? null :
            CompraDetalle::selectRaw("'entrada' as tipo, compra_detalles.id as origen_id, compra_id as ref_id, producto_id, lote_id, 0 as inventario_id, cantidad as cantidad, compra_detalles.precio_compra_unidad, compra_detalles.precio_venta_unidad, compra_detalles.created_at as fecha")
                ->when($request->filled('sucursal_id'), function ($q) use ($request) {
                    $q->whereHas('compra', fn($cq) => $cq->where('sucursal_id', $request->sucursal_id));
                });

        $salidas = $filtroTipo && $filtroTipo !== 'salida' ? null :
            VentaDetalle::selectRaw("'salida' as tipo, venta_detalles.id as origen_id, venta_id as ref_id, inventarios.producto_id as producto_id, inventarios.lote_id as lote_id, inventarios.id as inventario_id, cantidad as cantidad, 0 as precio_compra_unidad, venta_detalles.precio_venta_unidad, venta_detalles.created_at as fecha")
                ->join('inventarios', 'venta_detalles.inventario_id', '=', 'inventarios.id')
                ->when($request->filled('sucursal_id'), function ($q) use ($request) {
                    $q->whereHas('venta', fn($vq) => $vq->where('sucursal_id', $request->sucursal_id));
                });

        $ajustes = $filtroTipo && $filtroTipo !== 'ajuste' ? null :
            InventarioAjuste::selectRaw("CONCAT('ajuste_', inventario_ajustes.tipo) as tipo, inventario_ajustes.id as origen_id, inventario_ajustes.id as ref_id, inventarios.producto_id as producto_id, inventarios.lote_id as lote_id, inventarios.id as inventario_id, inventario_ajustes.cantidad as cantidad, 0 as precio_compra_unidad, 0 as precio_venta_unidad, inventario_ajustes.created_at as fecha")
                ->join('inventarios', 'inventario_ajustes.inventario_id', '=', 'inventarios.id')
                ->when($request->filled('sucursal_id'), function ($q) use ($request) {
                    $q->whereHas('inventario', fn($iq) => $iq->where('sucursal_id', $request->sucursal_id));
                });

        $queries = collect([$entradas, $salidas, $ajustes])->filter();
        $union = $queries->shift();
        foreach ($queries as $q) {
            $union = $union->unionAll($q);
        }

        $total = $union->count();
        $perPage = 10;
        $page = $request->get('page', 1);

        $items = $union->orderByDesc('fecha')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $productoIds = collect();
        $loteIds = collect();
        $compraIds = collect();
        $ventaIds = collect();
        $ajusteInventarioIds = collect();
        foreach ($items as $mov) {
            $productoIds->push($mov->producto_id);
            $loteIds->push($mov->lote_id);
            if ($mov->tipo === 'entrada') {
                $compraIds->push($mov->ref_id);
            } elseif ($mov->tipo === 'salida') {
                $ventaIds->push($mov->ref_id);
            } else {
                $ajusteInventarioIds->push($mov->inventario_id);
            }
        }

        $productos = Producto::whereIn('id', $productoIds->filter()->unique())->get()->keyBy('id');
        $lotes = Lote::whereIn('id', $loteIds->filter()->unique())->get()->keyBy('id');
        $compras = Compra::with(['sucursal:id,nombre', 'proveedor:id,nombre'])->whereIn('id', $compraIds->filter()->unique())->get()->keyBy('id');
        $ventas = Venta::with(['sucursal:id,nombre', 'cliente:id,nombres_apellidos'])->whereIn('id', $ventaIds->filter()->unique())->get()->keyBy('id');
        $ajusteInventarios = Inventario::with('sucursal:id,nombre')->whereIn('id', $ajusteInventarioIds->filter()->unique())->get()->keyBy('id');

        $movimientos = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.inventarios.movimientos', compact('movimientos', 'sucursales', 'productos', 'lotes', 'compras', 'ventas', 'ajusteInventarios'));
    }

    public function productosSelect2(Request $request)
    {
        $q = trim($request->get('q', ''));
        $productos = Producto::with('laboratorio:id,nombre', 'categoria:id,nombre')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sq) use ($q) {
                    $sq->where('nombre_comercial', 'like', "%{$q}%")
                       ->orWhere('codigo_producto', 'like', "%{$q}%")
                       ->orWhere('codigo_barra', 'like', "%{$q}%")
                       ->orWhere('nombre_generico', 'like', "%{$q}%");
                });
            })
            ->orderBy('nombre_comercial')
            ->limit(20)
            ->get(['id', 'nombre_comercial', 'concentracion', 'unidad_medida', 'codigo_producto', 'codigo_barra', 'nombre_generico', 'laboratorio_id', 'categoria_id']);

        $results = $productos->map(function ($p) {
            $text = $p->nombre_comercial;
            if ($p->concentracion || $p->unidad_medida) {
                $text .= ' (' . trim($p->concentracion . ' ' . $p->unidad_medida) . ')';
            }
            $text .= ' | Cód: ' . $p->codigo_producto;
            if ($p->codigo_barra) $text .= ' | Barra: ' . $p->codigo_barra;
            if ($p->nombre_generico) $text .= ' | ' . $p->nombre_generico;
            if ($p->laboratorio) $text .= ' | ' . $p->laboratorio->nombre;
            if ($p->categoria) $text .= ' | ' . $p->categoria->nombre;
            return ['id' => $p->id, 'text' => $text];
        });

        return response()->json(['results' => $results]);
    }

    public function inventariosSelect2(Request $request)
    {
        $q = trim($request->get('q', ''));
        $inventarios = Inventario::with([
                'producto:id,nombre_comercial,concentracion,unidad_medida,codigo_producto,codigo_barra,nombre_generico,laboratorio_id,categoria_id',
                'producto.laboratorio:id,nombre',
                'producto.categoria:id,nombre',
                'lote:id,numero_lote,fecha_vencimiento',
                'sucursal:id,nombre',
            ])
            ->where('stock_actual', '>', 0)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sq) use ($q) {
                    $sq->whereHas('producto', fn($pq) => $pq->where('nombre_comercial', 'like', "%{$q}%")
                        ->orWhere('codigo_producto', 'like', "%{$q}%")
                        ->orWhere('codigo_barra', 'like', "%{$q}%")
                        ->orWhere('nombre_generico', 'like', "%{$q}%"))
                       ->orWhereHas('lote', fn($lq) => $lq->where('numero_lote', 'like', "%{$q}%"))
                       ->orWhereHas('sucursal', fn($sq2) => $sq2->where('nombre', 'like', "%{$q}%"));
                });
            })
            ->orderBy('sucursal_id')
            ->orderBy('producto_id')
            ->limit(20)
            ->get();

        $hoy = now()->startOfDay();
        $results = $inventarios->map(function ($inv) use ($hoy) {
            $p = $inv->producto;
            $text = $p?->nombre_comercial ?? '—';
            if ($p && ($p->concentracion || $p->unidad_medida)) {
                $text .= ' (' . trim($p->concentracion . ' ' . $p->unidad_medida) . ')';
            }
            $text .= ' | Lote: ' . ($inv->lote?->numero_lote ?? '—');
            if ($inv->lote?->fecha_vencimiento) {
                $venc = \Carbon\Carbon::parse($inv->lote->fecha_vencimiento)->endOfDay();
                $dias = (int) round($hoy->diffInDays($venc, false));
                $text .= ' | Vence: ' . $venc->format('d/m/Y');
                if ($dias < 0) {
                    $text .= ' (Vencido hace ' . abs($dias) . ' día' . (abs($dias) !== 1 ? 's' : '') . ')';
                } elseif ($dias === 0) {
                    $text .= ' (Vence hoy)';
                } else {
                    $text .= ' (' . $dias . ' día' . ($dias !== 1 ? 's' : '') . ')';
                }
            }
            $text .= ' | ' . ($inv->sucursal?->nombre ?? '—');
            $text .= ' | Stock: ' . $inv->stock_actual;
            return ['id' => $inv->id, 'text' => $text];
        });

        return response()->json(['results' => $results]);
    }

    public function ajustesIndex(Request $request)
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();
        $query = InventarioAjuste::with([
            'inventario.producto:id,nombre_comercial,codigo_producto,codigo_barra,concentracion,unidad_medida,nombre_generico,laboratorio_id,categoria_id',
            'inventario.producto.laboratorio:id,nombre',
            'inventario.producto.categoria:id,nombre',
            'inventario.lote:id,numero_lote',
            'inventario.sucursal:id,nombre',
            'usuario:id,name',
        ]);

        if ($request->filled('sucursal_id')) {
            $query->whereHas('inventario', fn($q) => $q->where('sucursal_id', $request->sucursal_id));
        }

        $ajustes = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $inventarios = Inventario::with([
            'producto:id,nombre_comercial,codigo_producto,concentracion,unidad_medida',
            'lote:id,numero_lote,fecha_vencimiento',
            'sucursal:id,nombre',
        ])
            ->where(function ($q) {
                $q->where('stock_actual', '>=', 0)
                  ->orWhereIn('id', InventarioAjuste::select('inventario_id')->distinct());
            })
            ->orderBy('sucursal_id')
            ->orderBy('producto_id')
            ->get();

        return view('admin.inventarios.ajustes', compact('ajustes', 'sucursales', 'inventarios'));
    }

    public function ajustesCreate()
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        $productos = Producto::with('laboratorio:id,nombre', 'categoria:id,nombre')
            ->select('id', 'nombre_comercial', 'concentracion', 'unidad_medida', 'codigo_producto', 'codigo_barra', 'nombre_generico', 'laboratorio_id', 'categoria_id')
            ->orderBy('nombre_comercial')
            ->get();

        $inventarios = Inventario::with([
                'producto:id,nombre_comercial,concentracion,unidad_medida,codigo_producto,codigo_barra,nombre_generico,laboratorio_id,categoria_id',
                'producto.laboratorio:id,nombre',
                'producto.categoria:id,nombre',
                'lote:id,numero_lote,fecha_vencimiento',
                'sucursal:id,nombre',
            ])
            ->where('stock_actual', '>', 0)
            ->orderBy('sucursal_id')
            ->orderBy('producto_id')
            ->get();

        $ubicaciones = UbicacionFisica::select('id', 'nombre', 'sucursal_id')->orderBy('nombre')->get();
        
        $proveedores = Proveedor::select('id', 'nombre')->orderBy('nombre')->get();

        return view('admin.inventarios.ajustes_create', compact('sucursales', 'productos', 'inventarios', 'ubicaciones', 'proveedores'));
    }

    public function ajustesStore(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:500',
            'inventario_id' => 'required_without:producto_id|exists:inventarios,id',
            'producto_id' => 'required_without:inventario_id|exists:productos,id',
            'sucursal_id' => 'required_without:inventario_id|exists:sucursals,id',
            'ubicacion_fisica_id' => 'nullable|exists:ubicacion_fisicas,id',
            'proveedor_id' => 'required_without:inventario_id|exists:proveedores,id',
            'nuevo_numero_lote' => 'required_without:inventario_id|string|max:100',
            'nueva_fecha_vencimiento' => 'required_without:inventario_id|date',
            'nueva_fecha_fabricacion' => 'nullable|date',
            'precio_compra' => 'nullable|numeric|min:0',
            'precio_venta' => 'nullable|numeric|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'stock_maximo' => 'nullable|integer|min:0',
        ]);

        $cantidad = (int) $validated['cantidad'];

        try {
            DB::transaction(function () use ($validated, $cantidad) {
                if ($validated['tipo'] === 'entrada') {
                    $producto = Producto::findOrFail($validated['producto_id']);
                    $lote = Lote::firstOrCreate(
                        ['producto_id' => $producto->id, 'numero_lote' => $validated['nuevo_numero_lote']],
                        [
                            'proveedor_id' => $validated['proveedor_id'],
                            'fecha_vencimiento' => $validated['nueva_fecha_vencimiento'],
                            'fecha_fabricacion' => $validated['nueva_fecha_fabricacion'] ?? null,
                        ]
                    );

                    $inventario = Inventario::firstOrCreate(
                        ['producto_id' => $producto->id, 'lote_id' => $lote->id, 'sucursal_id' => $validated['sucursal_id']],
                        [
                            'stock_actual' => 0,
                            'stock_minimo' => (int) ($validated['stock_minimo'] ?? 0),
                            'stock_maximo' => (int) ($validated['stock_maximo'] ?? 9999),
                            'precio_compra_unidad' => (float) ($validated['precio_compra'] ?? 0),
                            'precio_venta_unidad' => (float) ($validated['precio_venta'] ?? 0),
                            'estado' => 'ajuste',
                            'fecha_registro' => now(),
                            'ubicacion_fisica_id' => $validated['ubicacion_fisica_id'] ?? null,
                        ]
                    );
                } else {
                    $inventario = Inventario::findOrFail($validated['inventario_id']);
                    if ($cantidad > $inventario->stock_actual) {
                        throw new \Exception('La cantidad de salida supera el stock actual (' . $inventario->stock_actual . ').');
                    }
                }

                $stockAnterior = $inventario->stock_actual;
                $nuevoStock = $validated['tipo'] === 'entrada'
                    ? $stockAnterior + $cantidad
                    : $stockAnterior - $cantidad;

                $inventario->update(['stock_actual' => $nuevoStock]);

                InventarioAjuste::create([
                    'inventario_id' => $inventario->id,
                    'usuario_id' => auth()->id(),
                    'tipo' => $validated['tipo'],
                    'cantidad' => $cantidad,
                    'motivo' => $validated['motivo'],
                    'stock_anterior' => $stockAnterior,
                    'stock_posterior' => $nuevoStock,
                ]);
            });
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Ajuste de inventario registrado correctamente.']);
        }

        return redirect()->route('admin.inventarios.ajustes.index')
            ->with('success', 'Ajuste de inventario registrado correctamente.');
    }

    public function ajustesDestroy($id)
    {
        $ajuste = InventarioAjuste::findOrFail($id);

        DB::transaction(function () use ($ajuste) {
            $inventario = $ajuste->inventario;
            $loteId = $inventario->lote_id;

            if ($ajuste->tipo === 'entrada') {
                $inventario->decrement('stock_actual', $ajuste->cantidad);
            } else {
                $inventario->increment('stock_actual', $ajuste->cantidad);
            }

            $inventario->refresh();

            if ($inventario->stock_actual <= 0 && $inventario->estado === 'ajuste') {
                $inventario->delete();

                if ($loteId && Inventario::where('lote_id', $loteId)->doesntExist()) {
                    Lote::find($loteId)?->delete();
                }
            }

            $ajuste->delete();
        });

        return redirect()->route('admin.inventarios.ajustes.index')
            ->with('success', 'Ajuste eliminado y stock revertido correctamente.');
    }

    public function kardex(Request $request)
    {
        $modo = $request->input('modo', 'producto');
        $productoId = $modo === 'lote' ? null : $request->input('producto_id');
        $loteId = $modo === 'lote' ? $request->input('lote_id') : null;
        $sucursalId = $request->input('sucursal_id');
        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');

        $productos = Producto::select('id', 'nombre_comercial', 'concentracion', 'unidad_medida', 'codigo_producto', 'codigo_barra')
            ->orderBy('nombre_comercial')->get();

        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        $lotesTodos = Lote::with('producto:id,nombre_comercial')
            ->orderBy('numero_lote')
            ->get();

        $movimientos = collect();

        if ($productoId || $loteId) {
            $compras = DB::table('compra_detalles as cd')
                ->join('compras as c', 'c.id', '=', 'cd.compra_id')
                ->leftJoin('lotes as l', 'l.id', '=', 'cd.lote_id')
                ->leftJoin('sucursals as s', 's.id', '=', 'c.sucursal_id')
                ->when($productoId, fn($q) => $q->where('cd.producto_id', $productoId))
                ->when($loteId, fn($q) => $q->where('cd.lote_id', $loteId))
                ->when($sucursalId, fn($q) => $q->where('c.sucursal_id', $sucursalId))
                ->when($fechaDesde, fn($q) => $q->whereDate('c.fecha_compra', '>=', $fechaDesde))
                ->when($fechaHasta, fn($q) => $q->whereDate('c.fecha_compra', '<=', $fechaHasta))
                ->select(
                    'c.fecha_compra as fecha',
                    DB::raw("'Compra' as tipo_movimiento"),
                    DB::raw("CONCAT('Compra #', c.id) as documento"),
                    DB::raw("COALESCE(l.numero_lote, '-') as lote"),
                    'cd.cantidad as entrada',
                    DB::raw('0 as salida'),
                    DB::raw("COALESCE(s.nombre, '-') as sucursal")
                );

            $ventas = DB::table('venta_detalles as vd')
                ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
                ->join('inventarios as i', 'i.id', '=', 'vd.inventario_id')
                ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                ->leftJoin('sucursals as s', 's.id', '=', 'v.sucursal_id')
                ->when($productoId, fn($q) => $q->where('i.producto_id', $productoId))
                ->when($loteId, fn($q) => $q->where('i.lote_id', $loteId))
                ->when($sucursalId, fn($q) => $q->where('v.sucursal_id', $sucursalId))
                ->when($fechaDesde, fn($q) => $q->whereDate('v.fecha_venta', '>=', $fechaDesde))
                ->when($fechaHasta, fn($q) => $q->whereDate('v.fecha_venta', '<=', $fechaHasta))
                ->select(
                    'v.fecha_venta as fecha',
                    DB::raw("'Venta' as tipo_movimiento"),
                    DB::raw("CONCAT('Venta #', v.id) as documento"),
                    DB::raw("COALESCE(l.numero_lote, '-') as lote"),
                    DB::raw('0 as entrada'),
                    'vd.cantidad as salida',
                    DB::raw("COALESCE(s.nombre, '-') as sucursal")
                );

            $ajustes = DB::table('inventario_ajustes as ia')
                ->join('inventarios as i', 'i.id', '=', 'ia.inventario_id')
                ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                ->leftJoin('sucursals as s', 's.id', '=', 'i.sucursal_id')
                ->when($productoId, fn($q) => $q->where('i.producto_id', $productoId))
                ->when($loteId, fn($q) => $q->where('i.lote_id', $loteId))
                ->when($sucursalId, fn($q) => $q->where('i.sucursal_id', $sucursalId))
                ->when($fechaDesde, fn($q) => $q->whereDate('ia.created_at', '>=', $fechaDesde))
                ->when($fechaHasta, fn($q) => $q->whereDate('ia.created_at', '<=', $fechaHasta))
                ->select(
                    'ia.created_at as fecha',
                    DB::raw("CONCAT('Ajuste ', ia.tipo) as tipo_movimiento"),
                    DB::raw("CONCAT('Ajuste #', ia.id) as documento"),
                    DB::raw("COALESCE(l.numero_lote, '-') as lote"),
                    DB::raw("IF(ia.tipo = 'entrada', ia.cantidad, 0) as entrada"),
                    DB::raw("IF(ia.tipo = 'salida', ia.cantidad, 0) as salida"),
                    DB::raw("COALESCE(s.nombre, '-') as sucursal")
                );

            $movimientos = $compras->unionAll($ventas)->unionAll($ajustes)
                ->orderBy('fecha')
                ->orderBy('tipo_movimiento')
                ->get();

            $saldo = 0;
            $movimientos = $movimientos->map(function ($m) use (&$saldo) {
                $saldo += (int) $m->entrada - (int) $m->salida;
                $m->saldo = $saldo;
                return $m;
            });
        }

        $productoSeleccionado = $productoId ? Producto::find($productoId) : null;

        return view('admin.inventarios.kardex', compact(
            'modo', 'productos', 'lotesTodos', 'sucursales', 'movimientos', 'productoSeleccionado',
            'productoId', 'loteId', 'sucursalId', 'fechaDesde', 'fechaHasta'
        ));
    }

    public function lotesVencimiento(Request $request)
    {
        $estado = $request->input('estado', 'todos');
        $sucursalId = $request->input('sucursal_id');
        $search = $request->input('search');
        $hoy = now()->startOfDay();
        $en30Dias = now()->addDays(30)->endOfDay();

        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        $query = Inventario::with(['producto:id,nombre_comercial,concentracion,unidad_medida,codigo_producto,codigo_barra,nombre_generico,laboratorio_id', 'producto.laboratorio:id,nombre', 'lote:id,numero_lote,fecha_vencimiento', 'sucursal:id,nombre', 'ubicacionFisica:id,nombre'])
            ->whereHas('lote', fn($q) => $q->whereNotNull('fecha_vencimiento'))
            ->where('stock_actual', '>', 0)
            ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->whereHas('producto', fn($pq) => $pq->where('nombre_comercial', 'like', "%{$search}%")
                            ->orWhere('codigo_producto', 'like', "%{$search}%")
                            ->orWhere('codigo_barra', 'like', "%{$search}%"))
                       ->orWhereHas('lote', fn($lq) => $lq->where('numero_lote', 'like', "%{$search}%"));
                });
            });

        switch ($estado) {
            case 'vencidos':
                $query->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '<', $hoy));
                break;
            case 'por_vencer_30':
                $query->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '>=', $hoy)
                    ->whereDate('fecha_vencimiento', '<=', $en30Dias));
                break;
            case 'vigentes':
                $query->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '>', $en30Dias));
                break;
        }

        $registros = $query->orderBy('sucursal_id')->orderBy('producto_id')->paginate(10)->onEachSide(1)->withQueryString();

        $totales = Inventario::whereHas('lote', fn($q) => $q->whereNotNull('fecha_vencimiento'))
            ->where('stock_actual', '>', 0)
            ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId));

        $totalVencidos = (clone $totales)->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '<', $hoy))->count();
        $totalPorVencer = (clone $totales)->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '>=', $hoy)->whereDate('fecha_vencimiento', '<=', $en30Dias))->count();
        $totalVigentes = (clone $totales)->whereHas('lote', fn($q) => $q->whereDate('fecha_vencimiento', '>', $en30Dias))->count();

        return view('admin.inventarios.lotes_vencimiento', compact(
            'registros', 'estado', 'sucursalId', 'sucursales', 'search',
            'totalVencidos', 'totalPorVencer', 'totalVigentes', 'hoy', 'en30Dias'
        ));
    }

    public function traslados(Request $request)
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();
        $estado = $request->input('estado');
        $sucursalId = $request->input('sucursal_id');

        $query = InventarioTraslado::with([
                'inventarioOrigen.producto:id,nombre_comercial,concentracion,unidad_medida',
                'inventarioOrigen.lote:id,numero_lote',
                'sucursalOrigen:id,nombre',
                'sucursalDestino:id,nombre',
                'usuario:id,name',
                'usuarioReceptor:id,name',
            ])
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->when($sucursalId, fn($q) => $q->where(function ($sq) use ($sucursalId) {
                $sq->where('sucursal_origen_id', $sucursalId)
                   ->orWhere('sucursal_destino_id', $sucursalId);
            }))
            ->orderBy('created_at', 'desc');

        $traslados = $query->paginate(10)->onEachSide(1)->withQueryString();

        return view('admin.inventarios.traslados', compact('traslados', 'sucursales', 'estado', 'sucursalId'));
    }

    public function trasladosCreate()
    {
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();
        $inventarios = Inventario::with(['producto:id,nombre_comercial,concentracion,unidad_medida,codigo_producto,codigo_barra', 'lote:id,numero_lote,fecha_vencimiento', 'sucursal:id,nombre'])
            ->where('stock_actual', '>', 0)
            ->orderBy('sucursal_id')
            ->orderBy('producto_id')
            ->get();

        return view('admin.inventarios.traslados_create', compact('sucursales', 'inventarios'));
    }

    public function trasladosStore(Request $request)
    {
        $validated = $request->validate([
            'inventario_origen_id' => 'required|exists:inventarios,id',
            'sucursal_destino_id' => 'required|exists:sucursals,id|different:sucursal_origen',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'nullable|string|max:500',
        ]);

        $inventarioOrigen = Inventario::findOrFail($validated['inventario_origen_id']);
        $cantidad = (int) $validated['cantidad'];

        if ($cantidad > $inventarioOrigen->stock_actual) {
            return back()->withInput()->with('error', 'La cantidad supera el stock disponible (' . $inventarioOrigen->stock_actual . ').');
        }

        if ($validated['sucursal_destino_id'] == $inventarioOrigen->sucursal_id) {
            return back()->withInput()->with('error', 'La sucursal destino debe ser diferente a la sucursal origen.');
        }

        try {
            DB::transaction(function () use ($inventarioOrigen, $validated, $cantidad) {
                $inventarioOrigen->decrement('stock_actual', $cantidad);

                InventarioTraslado::create([
                    'inventario_origen_id' => $inventarioOrigen->id,
                    'usuario_id' => auth()->id(),
                    'sucursal_origen_id' => $inventarioOrigen->sucursal_id,
                    'sucursal_destino_id' => $validated['sucursal_destino_id'],
                    'cantidad' => $cantidad,
                    'motivo' => $validated['motivo'] ?? null,
                    'estado' => 'en_transito',
                    'fecha_traslado' => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.inventarios.traslados')
            ->with('success', 'Traslado registrado. El inventario salió de origen y está en tránsito.');
    }

    public function trasladosShow($id)
    {
        $traslado = InventarioTraslado::with([
            'inventarioOrigen.producto', 'inventarioOrigen.lote', 'inventarioOrigen.sucursal',
            'inventarioDestino.producto', 'inventarioDestino.lote', 'inventarioDestino.sucursal',
            'sucursalOrigen', 'sucursalDestino', 'usuario', 'usuarioReceptor',
        ])->findOrFail($id);

        return view('admin.inventarios.traslados_show', compact('traslado'));
    }

    public function trasladosRecibir(Request $request, $id)
    {
        $traslado = InventarioTraslado::with('inventarioOrigen')->findOrFail($id);

        if ($traslado->estado !== 'en_transito') {
            return back()->with('error', 'Solo se pueden recibir traslados en tránsito.');
        }

        try {
            DB::transaction(function () use ($traslado) {
                $inventarioDestino = Inventario::firstOrCreate(
                    [
                        'producto_id' => $traslado->inventarioOrigen->producto_id,
                        'lote_id' => $traslado->inventarioOrigen->lote_id,
                        'sucursal_id' => $traslado->sucursal_destino_id,
                    ],
                    [
                        'stock_actual' => 0,
                        'stock_minimo' => 0,
                        'stock_maximo' => 9999,
                        'precio_compra_unidad' => $traslado->inventarioOrigen->precio_compra_unidad ?? 0,
                        'precio_venta_unidad' => $traslado->inventarioOrigen->precio_venta_unidad ?? 0,
                        'estado' => 'traslado',
                        'fecha_registro' => now(),
                        'ubicacion_fisica_id' => $traslado->inventarioOrigen->ubicacion_fisica_id ?? 1,
                    ]
                );

                $inventarioDestino->increment('stock_actual', $traslado->cantidad);

                $traslado->update([
                    'estado' => 'recibido',
                    'inventario_destino_id' => $inventarioDestino->id,
                    'usuario_receptor_id' => auth()->id(),
                    'fecha_recepcion' => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.inventarios.traslados')
            ->with('success', 'Traslado recibido correctamente. Stock actualizado en destino.');
    }

    public function trasladosCancelar($id)
    {
        $traslado = InventarioTraslado::findOrFail($id);

        if (!in_array($traslado->estado, ['pendiente', 'en_transito'])) {
            return back()->with('error', 'Solo se pueden cancelar traslados pendientes o en tránsito.');
        }

        try {
            DB::transaction(function () use ($traslado) {
                $traslado->inventarioOrigen->increment('stock_actual', $traslado->cantidad);
                $traslado->update(['estado' => 'cancelado']);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.inventarios.traslados')
            ->with('success', 'Traslado cancelado. Stock devuelto a origen.');
    }

    public function reportes(Request $request)
    {
        $tipo = $request->input('tipo', 'stock');
        $sucursalId = $request->input('sucursal_id');
        $fechaDesde = $request->input('fecha_desde');
        $fechaHasta = $request->input('fecha_hasta');
        $export = $request->input('export');
        $perPage = 10;

        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();
        $datos = collect();
        $columnas = [];
        $registros = null;

        if ($tipo === 'stock') {
            $columnas = ['Producto', 'Concentración', 'Código', 'Barra', 'Genérico', 'Laboratorio', 'Forma Farm.', 'Presentación', 'Lote', 'Sucursal', 'Stock', 'P. Compra', 'P. Venta', 'Vencimiento'];
            $query = Inventario::with([
                    'producto:id,nombre_comercial,concentracion,unidad_medida,codigo_producto,codigo_barra,nombre_generico,laboratorio_id,forma_farmaceutica_id,presentacion_id',
                    'producto.laboratorio:id,nombre',
                    'producto.formaFarmaceutica:id,nombre',
                    'producto.presentacion:id,nombre',
                    'lote:id,numero_lote,fecha_vencimiento',
                    'sucursal:id,nombre',
                ])
                ->where('stock_actual', '>', 0)
                ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId))
                ->orderBy('sucursal_id')->orderBy('producto_id');

            if (in_array($export, ['csv', 'xlsx', 'pdf'])) {
                $datos = $query->get()->map(fn($i) => [
                    $i->producto?->nombre_comercial ?? '—',
                    trim(($i->producto->concentracion ?? '') . ' ' . ($i->producto->unidad_medida ?? '')),
                    $i->producto?->codigo_producto ?? '—',
                    $i->producto?->codigo_barra ?? '—',
                    $i->producto?->nombre_generico ?? '—',
                    $i->producto?->laboratorio?->nombre ?? '—',
                    $i->producto?->formaFarmaceutica?->nombre ?? '—',
                    $i->producto?->presentacion?->nombre ?? '—',
                    $i->lote?->numero_lote ?? '—',
                    $i->sucursal?->nombre ?? '—',
                    $i->stock_actual,
                    number_format($i->precio_compra_unidad, 2),
                    number_format($i->precio_venta_unidad, 2),
                    $i->lote?->fecha_vencimiento?->format('d/m/Y') ?? '—',
                ]);
            } else {
                $registros = $query->paginate($perPage)->onEachSide(1)->withQueryString();
                $registros->getCollection()->transform(fn($i) => (object)[
                    'producto' => $i->producto?->nombre_comercial ?? '—',
                    'concentracion' => trim(($i->producto->concentracion ?? '') . ' ' . ($i->producto->unidad_medida ?? '')),
                    'codigo' => $i->producto?->codigo_producto ?? '—',
                    'barra' => $i->producto?->codigo_barra ?? '—',
                    'generico' => $i->producto?->nombre_generico ?? '—',
                    'laboratorio' => $i->producto?->laboratorio?->nombre ?? '—',
                    'forma' => $i->producto?->formaFarmaceutica?->nombre ?? '—',
                    'presentacion' => $i->producto?->presentacion?->nombre ?? '—',
                    'lote' => $i->lote?->numero_lote ?? '—',
                    'sucursal' => $i->sucursal?->nombre ?? '—',
                    'stock' => $i->stock_actual,
                    'compra' => number_format($i->precio_compra_unidad, 2),
                    'venta' => number_format($i->precio_venta_unidad, 2),
                    'vencimiento' => $i->lote?->fecha_vencimiento?->format('d/m/Y') ?? '—',
                ]);
            }
        } elseif ($tipo === 'vencimientos') {
            $hoy = now()->startOfDay();
            $columnas = ['Producto', 'Código', 'Lote', 'Sucursal', 'Stock', 'Vencimiento', 'Días', 'Estado'];
            $query = Inventario::with([
                    'producto:id,nombre_comercial,codigo_producto',
                    'lote:id,numero_lote,fecha_vencimiento',
                    'sucursal:id,nombre',
                ])
                ->whereHas('lote', fn($q) => $q->whereNotNull('fecha_vencimiento'))
                ->where('stock_actual', '>', 0)
                ->when($sucursalId, fn($q) => $q->where('sucursal_id', $sucursalId))
                ->orderBy('sucursal_id');

            if (in_array($export, ['csv', 'xlsx', 'pdf'])) {
                $datos = $query->get()->map(function ($i) use ($hoy) {
                    $vence = $i->lote?->fecha_vencimiento ? \Carbon\Carbon::parse($i->lote->fecha_vencimiento) : null;
                    $dias = $vence ? (int) round($hoy->diffInDays($vence, false)) : null;
                    return [
                        $i->producto?->nombre_comercial ?? '—',
                        $i->producto?->codigo_producto ?? '—',
                        $i->lote?->numero_lote ?? '—',
                        $i->sucursal?->nombre ?? '—',
                        $i->stock_actual,
                        $vence?->format('d/m/Y') ?? '—',
                        $dias !== null ? ($dias < 0 ? abs($dias) . ' d vencido' : $dias . ' d') : '—',
                        $dias !== null ? ($dias < 0 ? 'Vencido' : ($dias <= 30 ? 'Por vencer' : 'Vigente')) : '—',
                    ];
                });
            } else {
                $registros = $query->paginate($perPage)->onEachSide(1)->withQueryString();
                $registros->getCollection()->transform(function ($i) use ($hoy) {
                    $vence = $i->lote?->fecha_vencimiento ? \Carbon\Carbon::parse($i->lote->fecha_vencimiento) : null;
                    $dias = $vence ? (int) round($hoy->diffInDays($vence, false)) : null;
                    return (object)[
                        'producto' => $i->producto?->nombre_comercial ?? '—',
                        'codigo' => $i->producto?->codigo_producto ?? '—',
                        'lote' => $i->lote?->numero_lote ?? '—',
                        'sucursal' => $i->sucursal?->nombre ?? '—',
                        'stock' => $i->stock_actual,
                        'vencimiento' => $vence?->format('d/m/Y') ?? '—',
                        'dias' => $dias !== null ? ($dias < 0 ? abs($dias) . ' d vencido' : $dias . ' d') : '—',
                        'estado' => $dias !== null ? ($dias < 0 ? 'Vencido' : ($dias <= 30 ? 'Por vencer' : 'Vigente')) : '—',
                    ];
                });
            }
        } elseif ($tipo === 'movimientos') {
            $columnas = ['Fecha', 'Tipo', 'Documento', 'Producto', 'Lote', 'Sucursal', 'Entrada', 'Salida'];

            if (in_array($export, ['csv', 'xlsx', 'pdf'])) {
                $compras = DB::table('compra_detalles as cd')
                    ->join('compras as c', 'c.id', '=', 'cd.compra_id')
                    ->join('productos as p', 'p.id', '=', 'cd.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'cd.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'c.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('c.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('c.fecha_compra', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('c.fecha_compra', '<=', $fechaHasta))
                    ->select('c.fecha_compra as fecha', DB::raw("'Compra' as tipo"), DB::raw("CONCAT('Compra #',c.id) as documento"),
                        'p.nombre_comercial as producto', DB::raw("COALESCE(l.numero_lote,'-') as lote"),
                        DB::raw("COALESCE(s.nombre,'-') as sucursal"), 'cd.cantidad as entrada', DB::raw('0 as salida'));

                $ventas = DB::table('venta_detalles as vd')
                    ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
                    ->join('inventarios as i', 'i.id', '=', 'vd.inventario_id')
                    ->join('productos as p', 'p.id', '=', 'i.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'v.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('v.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('v.fecha_venta', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('v.fecha_venta', '<=', $fechaHasta))
                    ->select('v.fecha_venta as fecha', DB::raw("'Venta' as tipo"), DB::raw("CONCAT('Venta #',v.id) as documento"),
                        'p.nombre_comercial as producto', DB::raw("COALESCE(l.numero_lote,'-') as lote"),
                        DB::raw("COALESCE(s.nombre,'-') as sucursal"), DB::raw('0 as entrada'), 'vd.cantidad as salida');

                $ajustesM = DB::table('inventario_ajustes as ia')
                    ->join('inventarios as i', 'i.id', '=', 'ia.inventario_id')
                    ->join('productos as p', 'p.id', '=', 'i.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'i.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('i.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('ia.created_at', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('ia.created_at', '<=', $fechaHasta))
                    ->select('ia.created_at as fecha', DB::raw("CONCAT('Ajuste ',ia.tipo) as tipo"),
                        DB::raw("CONCAT('Ajuste #',ia.id) as documento"), 'p.nombre_comercial as producto',
                        DB::raw("COALESCE(l.numero_lote,'-') as lote"), DB::raw("COALESCE(s.nombre,'-') as sucursal"),
                        DB::raw("IF(ia.tipo='entrada',ia.cantidad,0) as entrada"),
                        DB::raw("IF(ia.tipo='salida',ia.cantidad,0) as salida"));

                $datos = $compras->unionAll($ventas)->unionAll($ajustesM)
                    ->orderBy('fecha', 'desc')
                    ->get()
                    ->map(fn($r) => [
                        \Carbon\Carbon::parse($r->fecha)->format('d/m/Y H:i'), $r->tipo, $r->documento,
                        $r->producto, $r->lote, $r->sucursal,
                        $r->entrada > 0 ? $r->entrada : '', $r->salida > 0 ? $r->salida : '',
                    ]);
            } else {
                $compras = DB::table('compra_detalles as cd')
                    ->join('compras as c', 'c.id', '=', 'cd.compra_id')
                    ->join('productos as p', 'p.id', '=', 'cd.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'cd.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'c.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('c.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('c.fecha_compra', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('c.fecha_compra', '<=', $fechaHasta))
                    ->select('c.fecha_compra as fecha', DB::raw("'Compra' as tipo"), DB::raw("CONCAT('Compra #',c.id) as documento"),
                        'p.nombre_comercial as producto', DB::raw("COALESCE(l.numero_lote,'-') as lote"),
                        DB::raw("COALESCE(s.nombre,'-') as sucursal"), 'cd.cantidad as entrada', DB::raw('0 as salida'));

                $ventas = DB::table('venta_detalles as vd')
                    ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
                    ->join('inventarios as i', 'i.id', '=', 'vd.inventario_id')
                    ->join('productos as p', 'p.id', '=', 'i.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'v.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('v.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('v.fecha_venta', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('v.fecha_venta', '<=', $fechaHasta))
                    ->select('v.fecha_venta as fecha', DB::raw("'Venta' as tipo"), DB::raw("CONCAT('Venta #',v.id) as documento"),
                        'p.nombre_comercial as producto', DB::raw("COALESCE(l.numero_lote,'-') as lote"),
                        DB::raw("COALESCE(s.nombre,'-') as sucursal"), DB::raw('0 as entrada'), 'vd.cantidad as salida');

                $ajustesM = DB::table('inventario_ajustes as ia')
                    ->join('inventarios as i', 'i.id', '=', 'ia.inventario_id')
                    ->join('productos as p', 'p.id', '=', 'i.producto_id')
                    ->leftJoin('lotes as l', 'l.id', '=', 'i.lote_id')
                    ->leftJoin('sucursals as s', 's.id', '=', 'i.sucursal_id')
                    ->when($sucursalId, fn($q) => $q->where('i.sucursal_id', $sucursalId))
                    ->when($fechaDesde, fn($q) => $q->whereDate('ia.created_at', '>=', $fechaDesde))
                    ->when($fechaHasta, fn($q) => $q->whereDate('ia.created_at', '<=', $fechaHasta))
                    ->select('ia.created_at as fecha', DB::raw("CONCAT('Ajuste ',ia.tipo) as tipo"),
                        DB::raw("CONCAT('Ajuste #',ia.id) as documento"), 'p.nombre_comercial as producto',
                        DB::raw("COALESCE(l.numero_lote,'-') as lote"), DB::raw("COALESCE(s.nombre,'-') as sucursal"),
                        DB::raw("IF(ia.tipo='entrada',ia.cantidad,0) as entrada"),
                        DB::raw("IF(ia.tipo='salida',ia.cantidad,0) as salida"));

                $todos = $compras->unionAll($ventas)->unionAll($ajustesM)
                    ->orderBy('fecha', 'desc')
                    ->get();

                $page = LengthAwarePaginator::resolveCurrentPage();
                $total = $todos->count();
                $items = $todos->slice(($page - 1) * $perPage, $perPage)->values();
                $registros = new LengthAwarePaginator($items, $total, $perPage, $page, ['path' => $request->url(), 'query' => $request->query()]);
            }
        }

        if (in_array($export, ['csv', 'xlsx', 'pdf'])) {
            $filename = 'reporte_' . $tipo . '_' . now()->format('Ymd_His');

            if ($export === 'xlsx') {
                $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                $sheet = $spreadsheet->getActiveSheet();

                $tiposNombre = ['stock' => 'Stock Actual', 'vencimientos' => 'Vencimientos', 'movimientos' => 'Movimientos'];
                $titulo = 'Reporte: ' . ($tiposNombre[$tipo] ?? ucfirst($tipo));
                $sheet->setCellValue('A1', $titulo);
                $sheet->mergeCells('A1:' . chr(64 + count($columnas)) . '1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->setCellValue('A2', 'Generado: ' . now()->format('d/m/Y H:i') . ' | Registros: ' . $datos->count());
                $sheet->mergeCells('A2:' . chr(64 + count($columnas)) . '2');
                $sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setARGB('666666');

                $headerRow = 4;
                $col = 'A';
                foreach ($columnas as $header) {
                    $cell = $sheet->setCellValue($col . $headerRow, $header);
                    $sheet->getStyle($col . $headerRow)->getFont()->setBold(true)->setSize(10);
                    $sheet->getStyle($col . $headerRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('0f172a');
                    $sheet->getStyle($col . $headerRow)->getFont()->getColor()->setARGB('ffffff');
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                    $col++;
                }

                $row = 5;
                foreach ($datos as $dato) {
                    $col = 'A';
                    foreach ((array) $dato as $cell) {
                        $sheet->setCellValue($col . $row, $cell);
                        $col++;
                    }
                    $row++;
                }

                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                return response()->stream(function () use ($writer) {
                    $writer->save('php://output');
                }, 200, [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '.xlsx"',
                ]);
            }

            if ($export === 'pdf') {
                $html = '<html><head><meta charset="UTF-8"><style>
                    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
                    table { width: 100%; border-collapse: collapse; }
                    th { background: #0f172a; color: #fff; padding: 6px 4px; text-align: left; font-size: 9px; }
                    td { padding: 4px; border-bottom: 1px solid #ddd; font-size: 9px; }
                    h3 { font-size: 14px; margin-bottom: 4px; }
                    .meta { color: #666; font-size: 9px; margin-bottom: 8px; }
                </style></head><body>
                <h3>Reporte: ' . ucfirst($tipo) . '</h3>
                <p class="meta">Generado: ' . now()->format('d/m/Y H:i') . ' | Registros: ' . $datos->count() . '</p>
                <table><thead><tr>';
                foreach ($columnas as $col) $html .= '<th>' . $col . '</th>';
                $html .= '</tr></thead><tbody>';
                foreach ($datos as $dato) {
                    $html .= '<tr>';
                    foreach ((array) $dato as $cell) $html .= '<td>' . $cell . '</td>';
                    $html .= '</tr>';
                }
                $html .= '</tbody></table></body></html>';

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('A4', 'landscape');
                return $pdf->download($filename . '.pdf');
            }

            // CSV
            return response()->stream(function () use ($columnas, $datos) {
                $handle = fopen('php://output', 'w');
                fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($handle, $columnas);
                foreach ($datos as $row) fputcsv($handle, (array) $row);
                fclose($handle);
            }, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"']);
        }

        return view('admin.inventarios.reportes', compact(
            'tipo', 'sucursalId', 'sucursales', 'fechaDesde', 'fechaHasta', 'datos', 'registros', 'columnas'
        ));
    }
}
