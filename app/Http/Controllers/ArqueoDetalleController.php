<?php

namespace App\Http\Controllers;

use App\Models\Arqueo;
use App\Models\ArqueoDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArqueoDetalleController extends Controller
{
    public function store(Request $request, string $arqueoId)
    {
        $arqueo = Arqueo::query()->findOrFail($arqueoId);

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'No se pueden agregar movimientos a un turno cerrado.');
        }

        $validator = Validator::make($request->all(), [
            'tipo' => ['required', 'string', 'in:ingreso,egreso'],
            'concepto' => ['required', 'string', 'max:200'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'addDetalleModal');
        }

        ArqueoDetalle::query()->create([
            'arqueo_id' => $arqueo->id,
            'tipo' => $request->input('tipo'),
            'concepto' => trim((string) $request->input('concepto')),
            'monto' => (float) $request->input('monto'),
            'referencia' => 'manual',
        ]);

        $monto = (float) $request->input('monto');

        if ($request->input('tipo') === 'ingreso') {
            $arqueo->increment('total_ingresos', $monto);
        } else {
            $arqueo->increment('total_egresos', $monto);
        }

        return redirect()
            ->route('admin.arqueos.show', $arqueo->id)
            ->with('success', 'Movimiento registrado correctamente.');
    }

    public function update(Request $request, string $arqueoId, string $id)
    {
        $detalle = ArqueoDetalle::query()->findOrFail($id);
        $arqueo = $detalle->arqueo;

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'No se pueden editar movimientos de un turno cerrado.');
        }

        if ($detalle->referencia !== 'manual') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'No se puede editar un movimiento generado automáticamente por el sistema.');
        }

        $validator = Validator::make($request->all(), [
            'tipo' => ['required', 'string', 'in:ingreso,egreso'],
            'concepto' => ['required', 'string', 'max:200'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'editDetalleModal-' . $detalle->id);
        }

        $montoAnterior = $detalle->monto;
        $tipoAnterior = $detalle->tipo;

        if ($tipoAnterior === 'ingreso') {
            $arqueo->decrement('total_ingresos', $montoAnterior);
        } else {
            $arqueo->decrement('total_egresos', $montoAnterior);
        }

        $detalle->update([
            'tipo' => $request->input('tipo'),
            'concepto' => trim((string) $request->input('concepto')),
            'monto' => (float) $request->input('monto'),
            'referencia' => $request->input('referencia'),
        ]);

        if ($request->input('tipo') === 'ingreso') {
            $arqueo->increment('total_ingresos', (float) $request->input('monto'));
        } else {
            $arqueo->increment('total_egresos', (float) $request->input('monto'));
        }

        return redirect()
            ->route('admin.arqueos.show', $arqueo->id)
            ->with('success', 'Movimiento actualizado correctamente.');
    }

    public function destroy(string $arqueoId, string $id)
    {
        $detalle = ArqueoDetalle::query()->findOrFail($id);
        $arqueo = $detalle->arqueo;

        if ($arqueo->estado !== 'abierto') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'No se pueden eliminar movimientos de un turno cerrado.');
        }

        if ($detalle->referencia !== 'manual') {
            return redirect()
                ->route('admin.arqueos.show', $arqueo->id)
                ->with('error', 'No se puede eliminar un movimiento generado automáticamente por el sistema.');
        }

        if ($detalle->tipo === 'ingreso') {
            $arqueo->decrement('total_ingresos', $detalle->monto);
        } else {
            $arqueo->decrement('total_egresos', $detalle->monto);
        }

        $detalle->delete();

        return redirect()
            ->route('admin.arqueos.show', $arqueo->id)
            ->with('success', 'Movimiento eliminado correctamente.');
    }
}
