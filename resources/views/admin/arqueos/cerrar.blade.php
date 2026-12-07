@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Cerrar turno</h3>
            <a href="{{ route('admin.arqueos.show', $arqueo->id) }}" class="btn btn-light-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Cierre de turno</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm mb-3">
                            <tr>
                                <td class="fw-semibold">Caja</td>
                                <td>{{ $arqueo->caja->nombre }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Cajero</td>
                                <td>{{ $arqueo->usuario->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Apertura</td>
                                <td>{{ $arqueo->fecha_apertura->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Monto inicial</td>
                                <td>{{ $divisa }} {{ number_format($arqueo->monto_inicial, 2, '.', ',') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total ingresos</td>
                                <td class="text-success">+ {{ $divisa }} {{ number_format($arqueo->total_ingresos, 2, '.', ',') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total egresos</td>
                                <td class="text-danger">- {{ $divisa }} {{ number_format($arqueo->total_egresos, 2, '.', ',') }}</td>
                            </tr>
                            <tr class="table-active">
                                <td class="fw-bold">Efectivo esperado</td>
                                <td class="fw-bold">
                                    {{ $divisa }} {{ number_format($arqueo->monto_inicial + $arqueo->total_ingresos - $arqueo->total_egresos, 2, '.', ',') }}
                                </td>
                            </tr>
                        </table>

                        <form method="POST" action="{{ route('admin.arqueos.cerrar.update', $arqueo->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="monto_contado">Monto contado (efectivo en caja) (*)</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $divisa }}</span>
                                    <input type="number" name="monto_contado" id="monto_contado" class="form-control"
                                        value="{{ old('monto_contado') }}" step="0.01" min="0" required
                                        placeholder="Ingrese el monto contado fisicamente">
                                </div>
                                @error('monto_contado')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="observaciones">Observaciones</label>
                                <textarea name="observaciones" id="observaciones" class="form-control" rows="2"
                                    placeholder="Notas adicionales...">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Cerrar turno
                                </button>
                                <a href="{{ route('admin.arqueos.show', $arqueo->id) }}"
                                    class="btn btn-light-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
