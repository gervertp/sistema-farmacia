<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\Arqueo;
use App\Models\ArqueoDetalle;
use App\Models\Cliente;
use App\Models\Inventario;
use App\Models\Sucursal;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\VentaHistorial;
use App\Models\VentaTmp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VentaTmpController extends Controller
{
    public function create()
    {
        $sucursales = Sucursal::all();
        $clientes = Cliente::all();
        $inventarios = Inventario::with(['producto.categoria', 'producto.laboratorio', 'producto.formaFarmaceutica', 'producto.presentacion', 'lote', 'sucursal', 'ubicacionFisica'])
            ->where('stock_actual', '>', 0)
            ->get();
        $ajuste = Ajuste::query()->first();
        $tieneArqueoAbierto = Arqueo::query()->where('estado', 'abierto')->exists();
        $empleado = Auth::user()->empleado;
        $sucursalUsuarioId = $empleado?->sucursal_id ?? $sucursales->first()?->id;
        return view('admin.carrito_ventas.create', compact('sucursales', 'clientes', 'inventarios', 'ajuste', 'tieneArqueoAbierto', 'sucursalUsuarioId'));
    }

    public function checkout()
    {
        $usuarioId = Auth::id();
        $items = VentaTmp::with('inventario.producto.categoria', 'inventario.producto.laboratorio', 'inventario.producto.formaFarmaceutica', 'inventario.producto.presentacion', 'inventario.lote', 'inventario.sucursal')
            ->where('usuario_id', $usuarioId)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('admin.carrito_ventas.create')
                ->with('error', 'El carrito está vacío. Agrega productos primero.');
        }

        $tieneArqueoAbierto = Arqueo::query()->where('estado', 'abierto')->exists();
        if (!$tieneArqueoAbierto) {
            return redirect()->route('admin.ventas.index')
                ->with('error', 'No hay ningún turno (arqueo) abierto. Debe abrir un turno en Cajas primero.');
        }

        $clientes = \App\Models\Cliente::all();
        $ajuste = Ajuste::query()->first();
        return view('admin.carrito_ventas.checkout', compact('items', 'clientes', 'ajuste'));
    }

    public function addItems(Request $request)
    {
        try {
            $validated = $request->validate([
                'inventario_id' => 'required|exists:inventarios,id',
            ]);

            $inventario = Inventario::find($validated['inventario_id']);
            if (!$inventario || (int) $inventario->stock_actual < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay stock disponible de este producto.'
                ], 422);
            }

            $item = VentaTmp::create([
                'usuario_id' => Auth::id(),
                'inventario_id' => $validated['inventario_id'],
                'cantidad' => 1,
            ]);

            return response()->json([
                'success' => true,
                'item_id' => $item->id,
                'message' => 'Producto agregado'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Exception en VentaTmp addItems:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar producto: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateItem(Request $request, $itemId)
    {
        try {
            $validated = $request->validate([
                'cantidad' => 'nullable|numeric|min:0',
            ]);

            $item = VentaTmp::where('id', $itemId)
                ->where('usuario_id', Auth::id())
                ->first();

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Producto no encontrado o no tienes permiso'
                ], 404);
            }

            $item->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en VentaTmp updateItem:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar producto: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeItem($itemId)
    {
        try {
            $item = VentaTmp::where('id', $itemId)
                ->where('usuario_id', Auth::id())
                ->first();

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para eliminar este producto',
                ], 403);
            }

            $item->delete();

            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error en VentaTmp removeItem: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar producto: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clearItems(Request $request)
    {
        try {
            $validated = $request->validate([
                'item_ids' => 'required|array|min:1',
                'item_ids.*' => 'integer|min:1',
            ]);

            $deleted = VentaTmp::where('usuario_id', Auth::id())
                ->whereIn('id', $validated['item_ids'])
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Carrito limpiado correctamente',
                'deleted_count' => $deleted,
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos para limpiar carrito',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en VentaTmp clearItems: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al limpiar carrito: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'sucursal_id' => 'nullable|exists:sucursals,id',
                'cliente_id' => 'nullable|exists:clientes,id',
                'tipo_pago' => 'nullable|string|max:50',
                'notas' => 'nullable|string|max:1000',
                'carrito' => 'required|json',
            ]);

            $carrito = json_decode($request->input('carrito'), true) ?? [];

            if (empty($carrito)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El carrito está vacío'
                ], 400);
            }

            $itemsValidos = collect($carrito)
                ->filter(function ($item) {
                    return isset($item['inventario_id'], $item['cantidad'])
                        && (int) $item['cantidad'] > 0;
                })
                ->values();

            if ($itemsValidos->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe ingresar al menos un item con cantidad mayor a 0.'
                ], 422);
            }

            if (empty($validated['sucursal_id'])) {
                $primerInventario = Inventario::find($itemsValidos->first()['inventario_id'] ?? null);
                $sucursalId = $primerInventario?->sucursal_id;
            } else {
                $sucursalId = $validated['sucursal_id'];
            }

            if (!$sucursalId) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudo determinar la sucursal para la venta.'
                ], 422);
            }

            $arqueoAbierto = Arqueo::query()
                ->where('sucursal_id', $sucursalId)
                ->where('estado', 'abierto')
                ->first();

            if (!$arqueoAbierto) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede registrar la venta porque no hay un turno (arqueo) abierto en esta sucursal. Debe abrir un turno en Cajas primero.'
                ], 422);
            }

            DB::beginTransaction();

            try {
                $usuarioId = Auth::id();
                $clienteId = $validated['cliente_id'] ?: null;
                $ahora = Carbon::now();

                $totalVenta = $itemsValidos->sum(function ($item) {
                    return ((float) ($item['cantidad'] ?? 0)) * ((float) ($item['precio_venta'] ?? 0));
                });

                $venta = new Venta();
                $venta->sucursal_id = $sucursalId;
                $venta->cliente_id = $clienteId;
                $venta->usuario_id = $usuarioId;
                $venta->fecha_venta = $ahora;
                $venta->total_venta = $totalVenta;
                $venta->estado = 'emitida';
                $venta->tipo_pago = $request->input('tipo_pago', 'efectivo');
                $venta->notas = $request->input('notas');
                $venta->save();

                $ventaId = $venta->id;

                foreach ($itemsValidos as $item) {
                    $detalle = new VentaDetalle();
                    $detalle->venta_id = $ventaId;
                    $detalle->inventario_id = (int) $item['inventario_id'];
                    $detalle->precio_venta_unidad = (float) ($item['precio_venta'] ?? 0);
                    $detalle->cantidad = (int) ($item['cantidad'] ?? 0);
                    $detalle->save();

                    Inventario::where('id', (int) $item['inventario_id'])
                        ->decrement('stock_actual', (int) ($item['cantidad'] ?? 0));
                }

                $cliente = $clienteId ? Cliente::find($clienteId) : null;

                $clienteNombre = $cliente?->nombres_apellidos ?? 'Sin cliente';
                $clienteDoc = $cliente?->ci_nit ?? '';
                $conceptoVenta = 'Venta #' . $ventaId . ' - ' . $clienteNombre . ($clienteDoc ? ' (' . $clienteDoc . ')' : '');

                ArqueoDetalle::query()->create([
                    'arqueo_id' => $arqueoAbierto->id,
                    'tipo' => 'ingreso',
                    'concepto' => $conceptoVenta,
                    'monto' => $totalVenta,
                    'referencia' => 'Venta #' . $ventaId,
                ]);
                $arqueoAbierto->increment('total_ingresos', $totalVenta);

                VentaTmp::where('usuario_id', $usuarioId)->delete();
                $sucursal = Sucursal::find($sucursalId);
                $usuario = Auth::user();

                $detallesData = $itemsValidos->map(function ($item) {
                    $inv = Inventario::with('producto')->find($item['inventario_id']);
                    return [
                        'inventario_id' => (int) $item['inventario_id'],
                        'producto' => $inv?->producto?->nombre_comercial ?? 'N/A',
                        'cantidad' => (int) ($item['cantidad'] ?? 0),
                        'precio_venta_unidad' => (float) ($item['precio_venta'] ?? 0),
                        'subtotal' => ((int) ($item['cantidad'] ?? 0)) * ((float) ($item['precio_venta'] ?? 0)),
                    ];
                })->toArray();

                VentaHistorial::create([
                    'venta_id' => $ventaId,
                    'cliente_nombre' => $cliente?->nombres_apellidos,
                    'cliente_documento' => $cliente?->ci_nit,
                    'cliente_email' => $cliente?->email,
                    'cliente_celular' => $cliente?->telefono,
                    'sucursal_nombre' => $sucursal?->nombre,
                    'usuario_nombre' => $usuario?->name,
                    'fecha_venta' => $ahora,
                    'total_venta' => $totalVenta,
                    'estado' => 'emitida',
                    'tipo_pago' => $request->input('tipo_pago', 'efectivo'),
                    'notas' => $request->input('notas'),
                    'detalles' => $detallesData,
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Venta registrada exitosamente',
                    'venta_id' => $ventaId,
                    'redirect' => route('admin.ventas.index')
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en VentaTmpController@store: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la venta: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit(string $id)
    {
        $venta = Venta::with(['detalles.inventario.producto'])
            ->where('usuario_id', Auth::id())
            ->findOrFail($id);

        $sucursales = Sucursal::all();
        $clientes = Cliente::all();
        $inventarios = Inventario::with(['producto.categoria', 'producto.laboratorio', 'producto.formaFarmaceutica', 'producto.presentacion', 'lote', 'sucursal', 'ubicacionFisica'])->get();

        $carritoInicial = $venta->detalles->map(function ($detalle) {
            $inventario = $detalle->inventario;
            $producto = $inventario?->producto;

            $nombreComercial = $producto?->nombre_comercial ?? 'Producto';
            $nombreGenerico = $producto?->nombre_generico ?? 'N/A';
            $codigo = $producto?->codigo_producto ?? 'N/A';

            return [
                'id' => $detalle->id,
                'inventario_id' => $detalle->inventario_id,
                'producto_nombre' => $nombreComercial . ' (' . $nombreGenerico . ') - Código: ' . $codigo,
                'cantidad' => (int) $detalle->cantidad,
                'precio_venta' => (float) $detalle->precio_venta_unidad,
                'subtotal' => (float) $detalle->cantidad * (float) $detalle->precio_venta_unidad,
            ];
        })->values();

        $ajuste = Ajuste::query()->first();
        return view('admin.carrito_ventas.edit', compact(
            'venta',
            'sucursales',
            'clientes',
            'inventarios',
            'carritoInicial',
            'ajuste'
        ));
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'sucursal_id' => 'required|exists:sucursals,id',
                'cliente_id' => 'nullable|exists:clientes,id',
                'tipo_pago' => 'nullable|string|max:50',
                'notas' => 'nullable|string|max:1000',
                'carrito' => 'required|json',
            ]);

            $carrito = json_decode($request->input('carrito'), true) ?? [];

            if (empty($carrito)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El carrito está vacío'
                ], 400);
            }

            $itemsValidos = collect($carrito)
                ->filter(function ($item) {
                    return isset($item['inventario_id'], $item['cantidad'])
                        && (int) $item['cantidad'] > 0;
                })
                ->values();

            if ($itemsValidos->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe ingresar al menos un item con cantidad mayor a 0.'
                ], 422);
            }

            DB::beginTransaction();

            try {
                $venta = Venta::with('detalles')
                    ->where('usuario_id', Auth::id())
                    ->findOrFail($id);

                $totalVenta = $itemsValidos->sum(function ($item) {
                    return ((float) ($item['cantidad'] ?? 0)) * ((float) ($item['precio_venta'] ?? 0));
                });

                $totalAnterior = $venta->total_venta;

                foreach ($venta->detalles as $detalleOld) {
                    Inventario::where('id', $detalleOld->inventario_id)
                        ->increment('stock_actual', $detalleOld->cantidad);
                }

                $venta->sucursal_id = $validated['sucursal_id'];
                $venta->cliente_id = $validated['cliente_id'];
                $venta->total_venta = $totalVenta;
                $venta->tipo_pago = $request->input('tipo_pago', 'efectivo');
                $venta->notas = $request->input('notas');
                $venta->save();

                $arqueoDetalle = ArqueoDetalle::query()
                    ->where('referencia', 'Venta #' . $venta->id)
                    ->first();

                if ($arqueoDetalle) {
                    $arqueo = $arqueoDetalle->arqueo;
                    $arqueo->decrement('total_ingresos', $arqueoDetalle->monto);
                    $arqueoDetalle->update(['monto' => $totalVenta]);
                    $arqueo->increment('total_ingresos', $totalVenta);
                }

                $detallesExistentes = $venta->detalles->keyBy('id');
                $detallesMantener = [];

                foreach ($itemsValidos as $item) {
                    $detalleId = isset($item['id']) && is_numeric($item['id']) ? (int) $item['id'] : null;

                    if ($detalleId && $detallesExistentes->has($detalleId)) {
                        $detalle = $detallesExistentes->get($detalleId);
                    } else {
                        $detalle = new VentaDetalle();
                        $detalle->venta_id = $venta->id;
                    }

                    $detalle->inventario_id = (int) $item['inventario_id'];
                    $detalle->precio_venta_unidad = (float) ($item['precio_venta'] ?? 0);
                    $detalle->cantidad = (int) $item['cantidad'];
                    $detalle->save();

                    $detallesMantener[] = $detalle->id;

                    Inventario::where('id', (int) $item['inventario_id'])
                        ->decrement('stock_actual', (int) $item['cantidad']);
                }

                if (empty($detallesMantener)) {
                    $venta->detalles()->delete();
                } else {
                    $venta->detalles()->whereNotIn('id', $detallesMantener)->delete();
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Venta actualizada exitosamente',
                    'venta_id' => $venta->id,
                    'redirect' => route('admin.ventas.index')
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en VentaTmpController@update: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la venta: ' . $e->getMessage()
            ], 500);
        }
    }

}
