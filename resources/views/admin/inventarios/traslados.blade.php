@extends('layouts.admin')

@push('styles')
    <style>
        html[data-bs-theme="dark"] .card { background: #1e293b; border-color: rgba(148,163,184,0.15); }
        html[data-bs-theme="dark"] .form-label { color: #f1f5f9; }
        html[data-bs-theme="dark"] .form-control, html[data-bs-theme="dark"] .form-select {
            background: #0f172a; border-color: rgba(148,163,184,0.2); color: #e2e8f0;
        }

        .badge-transito { background: #0d6efd; }
        .badge-recibido { background: #198754; }
        .badge-cancelado { background: #6c757d; }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Traslados entre sucursales</h3>
            <a href="{{ route('admin.inventarios.traslados.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-truck me-1"></i>Nuevo traslado
            </a>
        </div>
        <p class="text-muted">Transferencias de inventario entre almacenes.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.inventarios.traslados') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small mb-0">Estado</label>
                        <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <option value="en_transito" {{ $estado === 'en_transito' ? 'selected' : '' }}>En tránsito</option>
                            <option value="recibido" {{ $estado === 'recibido' ? 'selected' : '' }}>Recibidos</option>
                            <option value="cancelado" {{ $estado === 'cancelado' ? 'selected' : '' }}>Cancelados</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-0">Sucursal</label>
                        <select name="sucursal_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todas</option>
                            @foreach ($sucursales as $s)
                                <option value="{{ $s->id }}" {{ $sucursalId == $s->id ? 'selected' : '' }}>{{ $s->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Producto / Lote</th>
                                <th>Origen</th>
                                <th>Destino</th>
                                <th class="text-end" style="width:70px">Cant.</th>
                                <th style="width:100px">Estado</th>
                                <th style="width:120px">Fecha</th>
                                <th style="width:80px">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($traslados as $t)
                                <tr>
                                    <td>{{ $t->id }}</td>
                                    <td>
                                        <strong>{{ $t->inventarioOrigen?->producto?->nombre_comercial ?? '—' }}</strong>
                                        <small class="text-muted d-block">Lote: {{ $t->inventarioOrigen?->lote?->numero_lote ?? '—' }}</small>
                                    </td>
                                    <td>{{ $t->sucursalOrigen?->nombre ?? '—' }}</td>
                                    <td>{{ $t->sucursalDestino?->nombre ?? '—' }}</td>
                                    <td class="text-end">{{ number_format($t->cantidad, 0) }}</td>
                                    <td>
                                        @if ($t->estado === 'en_transito')
                                            <span class="badge badge-transito">En tránsito</span>
                                        @elseif ($t->estado === 'recibido')
                                            <span class="badge badge-recibido">Recibido</span>
                                        @elseif ($t->estado === 'cancelado')
                                            <span class="badge badge-cancelado">Cancelado</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pendiente</span>
                                        @endif
                                    </td>
                                    <td><small>{{ $t->fecha_traslado ? \Carbon\Carbon::parse($t->fecha_traslado)->format('d/m/Y H:i') : $t->created_at->format('d/m/Y H:i') }}</small></td>
                                    <td>
                                        <a href="{{ route('admin.inventarios.traslados.show', $t->id) }}" class="btn btn-sm btn-info" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No hay traslados registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($traslados->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">{{ $traslados->firstItem() }}–{{ $traslados->lastItem() }} de {{ $traslados->total() }}</small>
                        {{ $traslados->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
