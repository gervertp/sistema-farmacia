<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CajaController extends Controller
{
    public function index()
    {
        $search = trim((string) request('search', ''));

        $cajas = Caja::query()
            ->with('sucursal')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nombre', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $sucursales = Sucursal::query()->orderBy('nombre')->get(['id', 'nombre']);

        return view('admin.cajas.index', compact('cajas', 'sucursales', 'search'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sucursal_id' => ['required', 'integer', 'exists:sucursals,id'],
            'nombre' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.cajas.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'createCajaModal');
        }

        Caja::query()->create([
            'sucursal_id' => (int) $request->input('sucursal_id'),
            'nombre' => trim((string) $request->input('nombre')),
            'estado' => 'cerrada',
        ]);

        return redirect()
            ->route('admin.cajas.index')
            ->with('success', 'Caja creada correctamente.');
    }

    public function update(Request $request, string $id)
    {
        $caja = Caja::query()->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'sucursal_id' => ['required', 'integer', 'exists:sucursals,id'],
            'nombre' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.cajas.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'editCajaModal-' . $caja->id);
        }

        $caja->update([
            'sucursal_id' => (int) $request->input('sucursal_id'),
            'nombre' => trim((string) $request->input('nombre')),
        ]);

        return redirect()
            ->route('admin.cajas.index')
            ->with('success', 'Caja actualizada correctamente.');
    }

    public function destroy(string $id)
    {
        $caja = Caja::query()->findOrFail($id);
        $caja->delete();

        return redirect()
            ->route('admin.cajas.index')
            ->with('success', 'Caja eliminada correctamente.');
    }
}
