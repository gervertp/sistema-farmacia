<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Empleado;
use App\Models\Inventario;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\User;
use App\Models\Venta;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;

class Admin extends Controller
{
    public function index()
    {
        $config = Ajuste::query()->first();

        $totalEmpleados = Empleado::count();
        $empleadosActivos = Empleado::where('estado', 'activo')->count();
        $empleadosInactivos = Empleado::where('estado', 'inactivo')->count();

        $totalCompras = Compra::count();
        $comprasPendientes = Compra::where('estado', 'pendiente')->count();
        $comprasCompletadas = Compra::where('estado', 'completada')->count();

        $ventasHoy = Venta::whereDate('created_at', Carbon::today())->count();
        $ventasHoyMonto = Venta::whereDate('created_at', Carbon::today())->sum('total_venta');
        $ventasMes = Venta::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $ventasMesMonto = Venta::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_venta');
        $ventasCanceladas = Venta::where('estado', 'cancelada')->count();
        $ventasEmitidas = Venta::where('estado', 'emitida')->count();
        $ventasTotal = Venta::where('estado', 'emitida')->sum('total_venta');
        $ventasCount = Venta::count();

        $ventas7Dias = Venta::where('created_at', '>=', Carbon::today()->subDays(6))
            ->where('estado', 'emitida')
            ->selectRaw('DATE(created_at) as fecha')
            ->selectRaw('COUNT(*) as total_ventas')
            ->selectRaw('COALESCE(SUM(total_venta), 0) as monto')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get()
            ->keyBy('fecha');

        $ventas7Labels = [];
        $ventas7Data = [];
        $ventas7Monto = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i)->toDateString();
            $ventas7Labels[] = Carbon::today()->subDays($i)->locale('es')->isoFormat('ddd');
            $ventas7Data[] = (int) ($ventas7Dias[$fecha]->total_ventas ?? 0);
            $ventas7Monto[] = (float) ($ventas7Dias[$fecha]->monto ?? 0);
        }

        $ventasTipoPago = Venta::where('estado', 'emitida')
            ->selectRaw('tipo_pago')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(total_venta), 0) as monto')
            ->groupBy('tipo_pago')
            ->get();

        $stats = [
            'configuracion' => $config ? 1 : 0,
            'roles' => Role::count(),
            'usuarios' => User::count(),
            'sucursales' => Sucursal::count(),
            'empleados' => $totalEmpleados,
            'empleados_activos' => $empleadosActivos,
            'empleados_inactivos' => $empleadosInactivos,
            'proveedores' => Proveedor::count(),
            'productos' => Producto::count(),
            'lotes' => Lote::count(),
            'inventarios' => Inventario::count(),
            'compras_total' => $totalCompras,
            'compras_pendientes' => $comprasPendientes,
            'compras_completadas' => $comprasCompletadas,
            'compras_mes' => Compra::whereBetween('fecha_compra', [
                Carbon::now()->startOfMonth()->toDateString(),
                Carbon::now()->endOfMonth()->toDateString(),
            ])->count(),
            'compras_hoy' => Compra::whereDate('fecha_compra', Carbon::today()->toDateString())->count(),
            'items_compra' => CompraDetalle::count(),
            'ventas_count' => $ventasCount,
            'ventas_emitidas' => $ventasEmitidas,
            'ventas_hoy' => $ventasHoy,
            'ventas_hoy_monto' => $ventasHoyMonto,
            'ventas_mes' => $ventasMes,
            'ventas_mes_monto' => $ventasMesMonto,
            'ventas_canceladas' => $ventasCanceladas,
            'ventas_total' => $ventasTotal,
        ];

        $activeRatio = $totalEmpleados > 0
            ? round(($empleadosActivos / $totalEmpleados) * 100, 1)
            : 0;

        $comprasPendientesRatio = $totalCompras > 0
            ? round(($comprasPendientes / $totalCompras) * 100, 1)
            : 0;

        $latestEmployees = Empleado::with(['usuario:id,name,email', 'sucursal:id,nombre'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $latestCompras = Compra::with(['proveedor:id,nombre', 'sucursal:id,nombre', 'usuario:id,name'])
            ->orderByDesc('fecha_compra')
            ->limit(6)
            ->get();

        $latestVentas = Venta::with(['cliente:id,nombres_apellidos', 'sucursal:id,nombre', 'usuario:id,name'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('admin.index', compact(
            'config',
            'stats',
            'latestVentas',
            'latestCompras',
            'activeRatio',
            'comprasPendientesRatio',
            'ventas7Labels',
            'ventas7Data',
            'ventas7Monto',
            'ventasTipoPago'
        ));
    }
}
