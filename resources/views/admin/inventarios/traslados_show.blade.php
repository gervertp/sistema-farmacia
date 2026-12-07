@extends('layouts.admin')

@push('styles')
    <style>
        html[data-bs-theme="dark"] .card { background: #1e293b; border-color: rgba(148,163,184,0.15); }
        html[data-bs-theme="dark"] .form-label { color: #f1f5f9; }

        .timeline { position: relative; padding-left: 2rem; }
        .timeline::before { content: ''; position: absolute; left: 0.5rem; top: 0; bottom: 0; width: 2px; background: rgba(148,163,184,0.3); }
        .timeline-item { position: relative; padding-bottom: 1.5rem; }
        .timeline-item::before { content: ''; position: absolute; left: -1.65rem; top: 0.25rem; width: 12px; height: 12px; border-radius: 50%; }
        .timeline-item.transito::before { background: #0d6efd; }
        .timeline-item.recibido::before { background: #198754; }
        .timeline-item.cancelado::before { background: #6c757d; }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Traslado #{{ $traslado->id }}</h3>
            <a href="{{ route('admin.inventarios.traslados') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Detalle del traslado</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted" style="width:120px">Producto</td>
                            <td><strong>{{ $traslado->inventarioOrigen?->producto?->nombre_comercial ?? '—' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Lote</td>
                            <td>{{ $traslado->inventarioOrigen?->lote?->numero_lote ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Cantidad</td>
                            <td><strong>{{ number_format($traslado->cantidad, 0) }}</strong> unidades</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Origen</td>
                            <td>{{ $traslado->sucursalOrigen?->nombre ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Destino</td>
                            <td>{{ $traslado->sucursalDestino?->nombre ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Estado</td>
                            <td>
                                @if ($traslado->estado === 'en_transito')
                                    <span class="badge bg-primary">En tránsito</span>
                                @elseif ($traslado->estado === 'recibido')
                                    <span class="badge bg-success">Recibido</span>
                                @elseif ($traslado->estado === 'cancelado')
                                    <span class="badge bg-secondary">Cancelado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Creado por</td>
                            <td>{{ $traslado->usuario?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Motivo</td>
                            <td>{{ $traslado->motivo ?: '—' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Línea de tiempo</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item transito">
                            <small class="text-muted">{{ $traslado->fecha_traslado ? \Carbon\Carbon::parse($traslado->fecha_traslado)->format('d/m/Y H:i') : $traslado->created_at->format('d/m/Y H:i') }}</small>
                            <p class="mb-0"><strong>Traslado creado</strong> — Salió de {{ $traslado->sucursalOrigen?->nombre ?? '—' }}</p>
                        </div>
                        @if ($traslado->estado === 'recibido' && $traslado->fecha_recepcion)
                            <div class="timeline-item recibido">
                                <small class="text-muted">{{ \Carbon\Carbon::parse($traslado->fecha_recepcion)->format('d/m/Y H:i') }}</small>
                                <p class="mb-0"><strong>Recibido</strong> — Por {{ $traslado->usuarioReceptor?->name ?? '—' }} en {{ $traslado->sucursalDestino?->nombre ?? '—' }}</p>
                            </div>
                        @endif
                        @if ($traslado->estado === 'cancelado')
                            <div class="timeline-item cancelado">
                                <small class="text-muted">{{ $traslado->updated_at->format('d/m/Y H:i') }}</small>
                                <p class="mb-0"><strong>Cancelado</strong> — Stock devuelto a origen</p>
                            </div>
                        @endif
                    </div>

                    @if ($traslado->estado === 'en_transito')
                        <div class="d-flex gap-2 mt-4">
                            <form id="formRecibir" method="POST" action="{{ route('admin.inventarios.traslados.recibir', $traslado->id) }}">
                                @csrf
                                <button type="button" onclick="confirmarRecibir()" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Recibir traslado</button>
                            </form>
                            <form id="formCancelar" method="POST" action="{{ route('admin.inventarios.traslados.cancelar', $traslado->id) }}">
                                @csrf
                                <button type="button" onclick="confirmarCancelar()" class="btn btn-outline-danger"><i class="bi bi-x-lg me-1"></i>Cancelar traslado</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmarRecibir() {
            Swal.fire({
                title: '¿Recibir este traslado?',
                html: 'El stock se <strong>sumará</strong> en la sucursal destino.<br><small class="text-muted">Se creará el inventario si no existe.</small>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-check-lg me-1"></i>Sí, recibir',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#198754',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formRecibir').submit();
                }
            });
        }

        function confirmarCancelar() {
            Swal.fire({
                title: '¿Cancelar este traslado?',
                html: 'El stock se <strong>devolverá</strong> a la sucursal origen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-x-lg me-1"></i>Sí, cancelar',
                cancelButtonText: 'Volver',
                confirmButtonColor: '#dc3545',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('formCancelar').submit();
                }
            });
        }
    </script>
@endpush
