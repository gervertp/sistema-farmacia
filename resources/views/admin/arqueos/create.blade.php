@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Abrir turno</h3>
            <a href="{{ route('admin.arqueos.index') }}" class="btn btn-light-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Nuevo turno</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.arqueos.store') }}">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="caja_id">Caja (*)</label>
                                <select name="caja_id" id="caja_id" class="form-select" required>
                                    <option value="">Seleccione una caja</option>
                                    @foreach ($cajas as $caja)
                                        <option value="{{ $caja->id }}"
                                            {{ old('caja_id') == $caja->id ? 'selected' : '' }}>
                                            {{ $caja->nombre }} — {{ $caja->sucursal->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('caja_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @if ($cajas->isEmpty())
                                    <small class="text-muted">No hay cajas disponibles. Todas están ocupadas.</small>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label for="monto_inicial">Monto inicial (fondo de caja) (*)</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ $divisa }}</span>
                                    <input type="number" name="monto_inicial" id="monto_inicial" class="form-control"
                                        value="{{ old('monto_inicial', '0.00') }}" step="0.01" min="0" required>
                                </div>
                                @error('monto_inicial')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-play-circle"></i> Abrir turno
                                </button>
                                <a href="{{ route('admin.arqueos.index') }}" class="btn btn-light-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
