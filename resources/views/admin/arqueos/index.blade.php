@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Arqueos</h3>
            @can('guardar arqueo')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createArqueoModal">
                <i class="bi bi-plus-circle"></i> Abrir turno
            </button>
            @endcan
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Historial de arqueos</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.arqueos.index') }}" class="mb-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-md-8">
                                    <label for="search" class="form-label mb-1">Buscar por caja</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" name="search" id="search" class="form-control"
                                            value="{{ $search ?? '' }}" placeholder="Nombre de la caja">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                                    <a href="{{ route('admin.arqueos.index') }}"
                                        class="btn btn-light-secondary w-100">Limpiar</a>
                                </div>
                            </div>
                        </form>

                        @if (!empty($search))
                            <div class="alert alert-info py-2 mb-3" role="alert">
                                Se encontraron {{ $arqueos->total() }} resultado(s) para "{{ $search }}".
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">#</th>
                                        <th>Caja</th>
                                        <th>Cajero</th>
                                        <th>Apertura</th>
                                        <th>Cierre</th>
                                        <th>Monto inicial</th>
                                        <th>Monto contado</th>
                                        <th>Diferencia</th>
                                        <th>Estado</th>
                                        <th style="width: 220px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($arqueos as $arqueo)
                                        <tr>
                                            <td>{{ $arqueos->firstItem() + $loop->index }}</td>
                                            <td>{{ $arqueo->caja->nombre }}</td>
                                            <td>{{ $arqueo->usuario->name ?? '—' }}</td>
                                            <td class="text-nowrap">{{ $arqueo->fecha_apertura->format('d/m/Y H:i') }}</td>
                                            <td class="text-nowrap">
                                                {{ $arqueo->fecha_cierre?->format('d/m/Y H:i') ?? '—' }}
                                            </td>
                                            <td class="text-end">{{ $divisa }} {{ number_format($arqueo->monto_inicial, 2, '.', ',') }}</td>
                                            <td class="text-end">
                                                @if ($arqueo->estado !== 'abierto')
                                                    {{ $divisa }} {{ number_format($arqueo->monto_contado, 2, '.', ',') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if ($arqueo->estado === 'cerrado')
                                                    <span
                                                        class="{{ $arqueo->diferencia >= 0 ? 'text-success' : 'text-danger' }}">
                                                        {{ $arqueo->diferencia >= 0 ? '+' : '' }}{{ $divisa }} {{ number_format($arqueo->diferencia, 2, '.', ',') }}
                                                    </span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if ($arqueo->estado === 'abierto')
                                                    <span class="badge bg-success">Abierto</span>
                                                @elseif($arqueo->estado === 'conciliado')
                                                    <span class="badge bg-info">Conciliado</span>
                                                @else
                                                    <span class="badge bg-secondary">Cerrado</span>
                                                @endif
                                            </td>
                                            <td>
                                                @can('ver detalle arqueo')
                                                <a href="{{ route('admin.arqueos.show', $arqueo->id) }}"
                                                    class="btn btn-sm btn-info" title="Ver detalle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @endcan
                                                @if ($arqueo->estado === 'abierto')
                                                    @can('ver formulario cerrar arqueo')
                                                    <a href="{{ route('admin.arqueos.cerrar', $arqueo->id) }}"
                                                        class="btn btn-sm btn-primary" title="Cerrar turno">
                                                        <i class="bi bi-check-circle"></i>
                                                    </a>
                                                    @endcan
                                                    @can('ver formulario editar arqueo')
                                                    <button type="button" class="btn btn-sm btn-success"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editArqueoModal-{{ $arqueo->id }}"
                                                        title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    @endcan
                                                    @can('eliminar arqueo')
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteArqueoModal-{{ $arqueo->id }}"
                                                        title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                    @endcan
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">No hay arqueos registrados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($arqueos->count() > 0)
                            <div
                                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                                <small class="text-muted">
                                    Mostrando {{ $arqueos->firstItem() }} a {{ $arqueos->lastItem() }} de
                                    {{ $arqueos->total() }} registros
                                </small>
                                <div>
                                    {{ $arqueos->links('vendor.pagination.bootstrap-5-no-summary') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="createArqueoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('admin.arqueos.store') }}">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" style="color:white">Abrir turno</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="create-caja_id">Caja (*)</label>
                        <select name="caja_id" id="create-caja_id" class="form-select" required>
                            <option value="">Seleccione una caja</option>
                            @foreach ($cajasDisponibles as $caja)
                                <option value="{{ $caja->id }}"
                                    {{ old('caja_id') == $caja->id ? 'selected' : '' }}>
                                    {{ $caja->nombre }} — {{ $caja->sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('caja_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        @if ($cajasDisponibles->isEmpty())
                            <small class="text-muted">No hay cajas disponibles.</small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="create-monto_inicial">Monto inicial (fondo de caja) (*)</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ $divisa }}</span>
                            <input type="number" name="monto_inicial" id="create-monto_inicial" class="form-control"
                                value="{{ old('monto_inicial', '0.00') }}" step="0.01" min="0" required>
                        </div>
                        @error('monto_inicial')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Abrir turno</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($arqueos->where('estado', 'abierto') as $arqueo)
        <div class="modal fade" id="editArqueoModal-{{ $arqueo->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" method="POST" action="{{ route('admin.arqueos.update', $arqueo->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" style="color:white">Editar turno</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="edit-caja-{{ $arqueo->id }}">Caja (*)</label>
                            <select name="caja_id" id="edit-caja-{{ $arqueo->id }}" class="form-select" required>
                                @foreach ($todasCajas as $caja)
                                    <option value="{{ $caja->id }}"
                                        {{ (session('open_modal') === 'editArqueoModal-' . $arqueo->id ? old('caja_id', $arqueo->caja_id) : $arqueo->caja_id) == $caja->id ? 'selected' : '' }}>
                                        {{ $caja->nombre }} — {{ $caja->sucursal->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @if (session('open_modal') === 'editArqueoModal-' . $arqueo->id)
                                @error('caja_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="edit-monto-inicial-{{ $arqueo->id }}">Monto inicial</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $divisa }}</span>
                                <input type="number" name="monto_inicial" id="edit-monto-inicial-{{ $arqueo->id }}"
                                    class="form-control"
                                    value="{{ session('open_modal') === 'editArqueoModal-' . $arqueo->id ? old('monto_inicial', $arqueo->monto_inicial) : $arqueo->monto_inicial }}"
                                    step="0.01" min="0">
                            </div>
                            @if (session('open_modal') === 'editArqueoModal-' . $arqueo->id)
                                @error('monto_inicial')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="deleteArqueoModal-{{ $arqueo->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST"
                    action="{{ route('admin.arqueos.destroy', $arqueo->id) }}">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" style="color: white">Eliminar arqueo</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Esta seguro de eliminar el arqueo de la caja
                            <strong>{{ $arqueo->caja->nombre }}</strong>?
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancelar</button>
                        @can('eliminar arqueo')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                        @endcan
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        (function() {
            const openModalId = @json(session('open_modal'));
            if (!openModalId) {
                return;
            }

            const modalElement = document.getElementById(openModalId);
            if (!modalElement || typeof bootstrap === 'undefined') {
                return;
            }

            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        })();
    </script>
@endpush
