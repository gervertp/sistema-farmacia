<?php

namespace App\Http\Controllers;

use App\Models\VentaHistorial;
use Illuminate\Http\Request;

class VentaHistorialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ajuste = \App\Models\Ajuste::query()->first();

        $query = VentaHistorial::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('venta_id', $search)
                  ->orWhere('cliente_nombre', 'like', "%{$search}%")
                  ->orWhere('cliente_documento', 'like', "%{$search}%")
                  ->orWhere('sucursal_nombre', 'like', "%{$search}%")
                  ->orWhere('usuario_nombre', 'like', "%{$search}%");
            });
        }

        if ($estado = $request->input('estado')) {
            $query->where('estado', $estado);
        }

        if ($fecha_desde = $request->input('fecha_desde')) {
            $query->whereDate('fecha_venta', '>=', $fecha_desde);
        }

        if ($fecha_hasta = $request->input('fecha_hasta')) {
            $query->whereDate('fecha_venta', '<=', $fecha_hasta);
        }

        $historiales = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('admin.ventas.historial', compact('ajuste', 'historiales'));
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
     * Display the specified resource.
     */
    public function show(VentaHistorial $ventaHistorial)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VentaHistorial $ventaHistorial)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VentaHistorial $ventaHistorial)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VentaHistorial $ventaHistorial)
    {
        //
    }
}
