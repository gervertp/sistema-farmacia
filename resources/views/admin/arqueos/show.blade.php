@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Detalle del turno</h3>
            <div class="d-flex gap-2">
                @if ($arqueo->estado === 'abierto')
                    <a href="{{ route('admin.arqueos.edit', $arqueo->id) }}" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Cerrar turno
                    </a>
                @endif
                <a href="{{ route('admin.arqueos.index') }}" class="btn btn-light-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12 col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Resumen del turno</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm mb-0">
                            <tr>
                                <td class="fw-semibold">Caja</td>
                                <td>{{ $arqueo->caja->nombre }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Sucursal</td>
                                <td>{{ $arqueo->sucursal->nombre }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Cajero</td>
                                <td>{{ $arqueo->usuario->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Estado</td>
                                <td>
                                    @if ($arqueo->estado === 'abierto')
                                        <span class="badge bg-success">Abierto</span>
                                    @elseif($arqueo->estado === 'conciliado')
                                        <span class="badge bg-info">Conciliado</span>
                                    @else
                                        <span class="badge bg-secondary">Cerrado</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Apertura</td>
                                <td>{{ $arqueo->fecha_apertura->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Cierre</td>
                                <td>{{ $arqueo->fecha_cierre?->format('d/m/Y H:i') ?? '—' }}</td>
                            </tr>
                        </table>
                        <hr>
                        <table class="table table-sm mb-0">
                            <tr>
                                <td class="fw-semibold">Monto inicial</td>
                                <td class="text-end">{{ $divisa }} {{ number_format($arqueo->monto_inicial, 2, '.', ',') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total ingresos</td>
                                <td class="text-end text-success">+ {{ $divisa }} {{ number_format($arqueo->total_ingresos, 2, '.', ',') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total egresos</td>
                                <td class="text-end text-danger">- {{ $divisa }} {{ number_format($arqueo->total_egresos, 2, '.', ',') }}</td>
                            </tr>
                            <tr class="table-active">
                                <td class="fw-bold">Efectivo esperado</td>
                                <td class="text-end fw-bold">
                                    {{ $divisa }} {{ number_format($arqueo->monto_inicial + $arqueo->total_ingresos - $arqueo->total_egresos, 2, '.', ',') }}
                                </td>
                            </tr>
                            @if ($arqueo->estado !== 'abierto')
                                <tr>
                                    <td class="fw-semibold">Monto contado</td>
                                    <td class="text-end">{{ $divisa }} {{ number_format($arqueo->monto_contado, 2, '.', ',') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Diferencia</td>
                                    <td class="text-end {{ $arqueo->diferencia >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $arqueo->diferencia >= 0 ? '+' : '' }}{{ $divisa }}
                                        {{ number_format($arqueo->diferencia, 2, '.', ',') }}
                                    </td>
                                </tr>
                                @if ($arqueo->observaciones)
                                    <tr>
                                        <td class="fw-semibold">Observaciones</td>
                                        <td>{{ $arqueo->observaciones }}</td>
                                    </tr>
                                @endif
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Movimientos</h4>
                        @if ($arqueo->estado === 'abierto')
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#addDetalleModal">
                                <i class="bi bi-plus-circle"></i> Agregar
                            </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px;">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tipo</th>
                                        <th>Concepto</th>
                                        <th>Referencia</th>
                                        <th class="text-end">Monto</th>
                                        @if ($arqueo->estado === 'abierto')
                                                        <th style="width: 80px;"></th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($arqueo->detalles as $detalle)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if ($detalle->tipo === 'ingreso')
                                                    <span class="badge bg-success">Ingreso</span>
                                                @else
                                                    <span class="badge bg-danger">Egreso</span>
                                                @endif
                                            </td>
                                            <td>{{ $detalle->concepto }}</td>
                                            <td>{{ $detalle->referencia ?? '—' }}</td>
                                            <td class="text-end {{ $detalle->tipo === 'ingreso' ? 'text-success' : 'text-danger' }}">
                                                {{ $detalle->tipo === 'ingreso' ? '+' : '-' }}{{ $divisa }}
                                                {{ number_format($detalle->monto, 2, '.', ',') }}
                                            </td>
                                            @if ($arqueo->estado === 'abierto' && $detalle->referencia === 'manual')
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-success py-0 px-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editDetalleModal-{{ $detalle->id }}"
                                                        title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger py-0 px-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteDetalleModal-{{ $detalle->id }}"
                                                        title="Eliminar">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </td>
                                            @elseif ($arqueo->estado === 'abierto')
                                                <td></td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $arqueo->estado === 'abierto' ? '6' : '5' }}"
                                                class="text-center text-muted py-3">
                                                Sin movimientos registrados.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($arqueo->estado === 'abierto')
        <div class="modal fade" id="addDetalleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form class="modal-content" method="POST"
                    action="{{ route('admin.arqueos.detalles.store', $arqueo->id) }}">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" style="color:white">Agregar movimiento</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group mb-2">
                            <label for="tipo">Tipo (*)</label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="ingreso" {{ old('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                                <option value="egreso" {{ old('tipo') === 'egreso' ? 'selected' : '' }}>Egreso</option>
                            </select>
                            @error('tipo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="concepto">Concepto (*)</label>
                            <input type="text" name="concepto" id="concepto" class="form-control"
                                value="{{ old('concepto') }}" placeholder="Ej: Venta, Compra, Gasto, Retiro..."
                                required>
                            @error('concepto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-2">
                            <label for="referencia">Referencia</label>
                            <input type="text" name="referencia" id="referencia" class="form-control"
                                value="{{ old('referencia') }}" placeholder="Ej: Venta #123, Compra #45">
                            @error('referencia')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="monto">Monto ({{ $divisa }}) (*)</label>
                            <input type="number" name="monto" id="monto" class="form-control"
                                value="{{ old('monto') }}" step="0.01" min="0.01" required>
                            @error('monto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($arqueo->estado === 'abierto')
        @foreach ($arqueo->detalles as $detalle)
            @if ($detalle->referencia === 'manual')
            <div class="modal fade" id="editDetalleModal-{{ $detalle->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" method="POST"
                        action="{{ route('admin.arqueos.detalles.update', [$arqueo->id, $detalle->id]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" style="color:white">Editar movimiento</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group mb-2">
                                <label for="edit-tipo-{{ $detalle->id }}">Tipo (*)</label>
                                <select name="tipo" id="edit-tipo-{{ $detalle->id }}" class="form-select" required>
                                    <option value="ingreso"
                                        {{ (session('open_modal') === 'editDetalleModal-' . $detalle->id ? old('tipo', $detalle->tipo) : $detalle->tipo) === 'ingreso' ? 'selected' : '' }}>
                                        Ingreso</option>
                                    <option value="egreso"
                                        {{ (session('open_modal') === 'editDetalleModal-' . $detalle->id ? old('tipo', $detalle->tipo) : $detalle->tipo) === 'egreso' ? 'selected' : '' }}>
                                        Egreso</option>
                                </select>
                                @if (session('open_modal') === 'editDetalleModal-' . $detalle->id)
                                    @error('tipo')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>

                            <div class="form-group mb-2">
                                <label for="edit-concepto-{{ $detalle->id }}">Concepto (*)</label>
                                <input type="text" name="concepto" id="edit-concepto-{{ $detalle->id }}"
                                    class="form-control"
                                    value="{{ session('open_modal') === 'editDetalleModal-' . $detalle->id ? old('concepto', $detalle->concepto) : $detalle->concepto }}"
                                    required>
                                @if (session('open_modal') === 'editDetalleModal-' . $detalle->id)
                                    @error('concepto')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>

                            <div class="form-group mb-2">
                                <label for="edit-referencia-{{ $detalle->id }}">Referencia</label>
                                <input type="text" name="referencia" id="edit-referencia-{{ $detalle->id }}"
                                    class="form-control"
                                    value="{{ session('open_modal') === 'editDetalleModal-' . $detalle->id ? old('referencia', $detalle->referencia) : $detalle->referencia }}">
                                @if (session('open_modal') === 'editDetalleModal-' . $detalle->id)
                                    @error('referencia')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="edit-monto-{{ $detalle->id }}">Monto ({{ $divisa }}) (*)</label>
                                <input type="number" name="monto" id="edit-monto-{{ $detalle->id }}"
                                    class="form-control"
                                    value="{{ session('open_modal') === 'editDetalleModal-' . $detalle->id ? old('monto', $detalle->monto) : $detalle->monto }}"
                                    step="0.01" min="0.01" required>
                                @if (session('open_modal') === 'editDetalleModal-' . $detalle->id)
                                    @error('monto')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-secondary"
                                data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        @endforeach

        @foreach ($arqueo->detalles as $detalle)
            @if ($detalle->referencia === 'manual')
            <div class="modal fade" id="deleteDetalleModal-{{ $detalle->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content" method="POST"
                        action="{{ route('admin.arqueos.detalles.destroy', [$arqueo->id, $detalle->id]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" style="color: white">Eliminar movimiento</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Esta seguro de eliminar el movimiento
                                <strong>{{ $detalle->concepto }}</strong> ({{ $divisa }}
                                {{ number_format($detalle->monto, 2, '.', ',') }})?
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-secondary"
                                data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        @endforeach
    @endif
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
