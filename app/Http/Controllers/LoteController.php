<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    public function index()
    {
        $search = trim((string) request('search', ''));

        $lotes = Lote::with(['producto.categoria', 'producto.laboratorio', 'producto.formaFarmaceutica', 'producto.presentacion'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('numero_lote', 'like', '%' . $search . '%');
            })
            ->orderBy('numero_lote')
            ->paginate(10)
            ->withQueryString();

        return view('admin.lotes.index', compact('lotes', 'search'));
    }

    public function create()
    {
        $productos = Producto::with('laboratorio:id,nombre', 'categoria:id,nombre', 'formaFarmaceutica:id,nombre')
            ->select('id', 'nombre_comercial', 'concentracion', 'unidad_medida', 'codigo_producto', 'codigo_barra', 'nombre_generico', 'laboratorio_id', 'categoria_id', 'forma_farmaceutica_id')
            ->orderBy('nombre_comercial')
            ->get();
        $proveedores = Proveedor::select('id', 'nombre')->orderBy('nombre')->get();
        $sucursales = Sucursal::select('id', 'nombre')->orderBy('nombre')->get();

        return view('admin.lotes.create', compact('productos', 'proveedores', 'sucursales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'numero_lote' => 'required|string|max:100|unique:lotes,numero_lote,NULL,id,producto_id,' . $request->producto_id,
            'fecha_vencimiento' => 'required|date',
            'fecha_fabricacion' => 'nullable|date',
            'sucursal_id' => 'nullable|exists:sucursals,id',
            'stock_inicial' => 'nullable|integer|min:0',
        ]);

        $lote = Lote::create([
            'producto_id' => $validated['producto_id'],
            'proveedor_id' => $validated['proveedor_id'],
            'numero_lote' => $validated['numero_lote'],
            'fecha_vencimiento' => $validated['fecha_vencimiento'],
            'fecha_fabricacion' => $validated['fecha_fabricacion'] ?? null,
        ]);

        if ($validated['sucursal_id'] ?? null) {
            Inventario::create([
                'producto_id' => $validated['producto_id'],
                'lote_id' => $lote->id,
                'sucursal_id' => $validated['sucursal_id'],
                'stock_actual' => (int) ($validated['stock_inicial'] ?? 0),
                'stock_minimo' => 0,
                'stock_maximo' => 9999,
                'ubicacion_fisica_id' => null,
                'estado' => 'ajuste',
            ]);
        }

        return redirect()->route('admin.lotes.index')
            ->with('success', 'Lote creado correctamente.');
    }

    public function show(string $id)
    {
        $lote = Lote::with(['producto', 'proveedor'])->findOrFail($id);

        $inventarios = Inventario::with(['producto.categoria', 'producto.laboratorio', 'sucursal', 'ubicacionFisica'])
            ->where('lote_id', $id)
            ->paginate(15)
            ->withQueryString();

        return view('admin.lotes.show', compact('lote', 'inventarios'));
    }
}
