<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\Caja;
use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ArqueoController extends Controller
{
    public function index()
    {
        $search = trim((string) request('search', ''));

        $arqueos = Arqueo::query()
            ->with(['caja', 'usuario', 'sucursal'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('caja', function ($subQuery) use ($search) {
                    $subQuery->where('nombre', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $cajasDisponibles = Caja::query()
            ->with('sucursal')
            ->where('estado', 'cerrada')
            ->orderBy('nombre')
            ->get();

        $todasCajas = Caja::query()
            ->with('sucursal')
            ->orderBy('nombre')
            ->get();

        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        return view('admin.arqueos.index', compact('arqueos', 'cajasDisponibles', 'todasCajas', 'search', 'divisa'));
    }

    public function create()
    {
        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';
        $cajas = Caja::query()
            ->with('sucursal')
            ->where('estado', 'cerrada')
            ->orderBy('nombre')
            ->get();

        return view('admin.arqueos.create', compact('cajas'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
            'monto_inicial' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.arqueos.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'createArqueoModal');
        }

        $caja = Caja::query()->findOrFail((int) $request->input('caja_id'));

        if ($caja->estado !== 'cerrada') {
            return redirect()
                ->route('admin.arqueos.create')
                ->with('error', 'La caja seleccionada no está disponible.');
        }

        $arqueo = Arqueo::query()->create([
            'caja_id' => $caja->id,
            'usuario_id' => Auth::id(),
            'sucursal_id' => $caja->sucursal_id,
            'fecha_apertura' => now(),
            'monto_inicial' => (float) $request->input('monto_inicial'),
            'total_ingresos' => 0,
            'total_egresos' => 0,
            'monto_contado' => 0,
            'diferencia' => 0,
            'estado' => 'abierto',
            'observaciones' => null,
        ]);

        $caja->update(['estado' => 'abierta']);

        return redirect()
            ->route('admin.arqueos.show', $arqueo->id)
            ->with('success', 'Turno abierto correctamente.');
    }

    public function show(string $id)
    {
        $arqueo = Arqueo::query()
            ->with(['caja', 'usuario', 'sucursal', 'detalles'])
            ->findOrFail($id);

        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        return view('admin.arqueos.show', compact('arqueo', 'divisa'));
    }

    public function edit(string $id)
    {
        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';
        $arqueo = Arqueo::query()
            ->with(['caja', 'usuario', 'sucursal', 'detalles'])
            ->findOrFail($id);

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'Este turno ya está cerrado.');
        }

        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        return view('admin.arqueos.edit', compact('arqueo', 'divisa'));
    }

    public function cerrar(string $id)
    {
        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';
        $arqueo = Arqueo::query()
            ->with(['caja', 'usuario', 'sucursal', 'detalles'])
            ->findOrFail($id);

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'Este turno ya está cerrado.');
        }

        $divisa = Ajuste::query()->value('divisa') ?? 'Bs.';

        return view('admin.arqueos.cerrar', compact('arqueo', 'divisa'));
    }

    public function cerrarUpdate(Request $request, string $id)
    {
        $arqueo = Arqueo::query()->with('caja')->findOrFail($id);

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'Este turno ya está cerrado.');
        }

        $validator = Validator::make($request->all(), [
            'monto_contado' => ['required', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.arqueos.cerrar', $arqueo->id)
                ->withErrors($validator)
                ->withInput();
        }

        $montoContado = (float) $request->input('monto_contado');
        $efectivoEsperado = $arqueo->monto_inicial + $arqueo->total_ingresos - $arqueo->total_egresos;
        $diferencia = $montoContado - $efectivoEsperado;

        $arqueo->update([
            'fecha_cierre' => now(),
            'monto_contado' => $montoContado,
            'diferencia' => $diferencia,
            'estado' => 'cerrado',
            'observaciones' => $request->input('observaciones'),
        ]);

        $arqueo->caja->update(['estado' => 'cerrada']);

        return redirect()
            ->route('admin.arqueos.show', $arqueo->id)
            ->with('success', 'Turno cerrado correctamente.');
    }

    public function update(Request $request, string $id)
    {
        $arqueo = Arqueo::query()->with('caja')->findOrFail($id);

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'Este turno ya está cerrado.');
        }

        if ($request->has('monto_contado')) {
            $validator = Validator::make($request->all(), [
                'monto_contado' => ['required', 'numeric', 'min:0'],
                'observaciones' => ['nullable', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return redirect()
                    ->route('admin.arqueos.cerrar', $arqueo->id)
                    ->withErrors($validator)
                    ->withInput();
            }

            $montoContado = (float) $request->input('monto_contado');
            $efectivoEsperado = $arqueo->monto_inicial + $arqueo->total_ingresos - $arqueo->total_egresos;
            $diferencia = $montoContado - $efectivoEsperado;

            $arqueo->update([
                'fecha_cierre' => now(),
                'monto_contado' => $montoContado,
                'diferencia' => $diferencia,
                'estado' => 'cerrado',
                'observaciones' => $request->input('observaciones'),
            ]);

            $arqueo->caja->update(['estado' => 'cerrada']);

            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('success', 'Turno cerrado correctamente.');
        }

        $validator = Validator::make($request->all(), [
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
            'monto_inicial' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.arqueos.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'editArqueoModal-' . $arqueo->id);
        }

        if ((int) $request->input('caja_id') !== $arqueo->caja_id) {
            $nuevaCaja = Caja::query()->findOrFail((int) $request->input('caja_id'));
            $arqueo->caja->update(['estado' => 'cerrada']);
            $nuevaCaja->update(['estado' => 'abierta']);
        }

        $arqueo->update([
            'caja_id' => (int) $request->input('caja_id'),
            'monto_inicial' => $request->has('monto_inicial') ? (float) $request->input('monto_inicial') : $arqueo->monto_inicial,
        ]);

        return redirect()
            ->route('admin.arqueos.index')
            ->with('success', 'Turno actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $arqueo = Arqueo::query()->with('caja')->findOrFail($id);

        if ($arqueo->estado === 'abierto') {
            $arqueo->caja->update(['estado' => 'cerrada']);
        }

        $arqueo->delete();

        return redirect()
            ->route('admin.arqueos.index')
            ->with('success', 'Arqueo eliminado correctamente.');
    }
}
