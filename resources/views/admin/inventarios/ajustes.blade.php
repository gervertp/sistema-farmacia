@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .aj-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        html[data-bs-theme="dark"] .aj-shell .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .aj-shell .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .aj-shell .table thead th {
            color: #f1f5f9;
            background-color: #0f172a;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3);
        }

        html[data-bs-theme="dark"] .aj-shell .table td {
            border-color: rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .aj-shell .form-control,
        html[data-bs-theme="dark"] .aj-shell .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .aj-shell .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .aj-shell .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }
    </style>
@endpush

@section('content')
    <div class="aj-shell">
        <div class="page-heading">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3>Ajustes de inventario</h3>
                    <p class="text-muted">Historial de ajustes manuales de stock.</p>
                </div>
                <a href="{{ route('admin.inventarios.ajustes.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Nuevo ajuste
                </a>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Sucursal</label>
                            <select name="sucursal_id" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($sucursales as $s)
                                    <option value="{{ $s->id }}"
                                        {{ request('sucursal_id') == $s->id ? 'selected' : '' }}>{{ $s->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos</option>
                                <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entrada
                                </option>
                                <option value="salida" {{ request('tipo') == 'salida' ? 'selected' : '' }}>Salida</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100"><i
                                    class="bi bi-funnel me-1"></i>Filtrar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Producto</th>
                                    <th>Lote</th>
                                    <th>Sucursal</th>
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">Stock anterior</th>
                                    <th class="text-end">Stock posterior</th>
                                    <th>Motivo</th>
                                    <th>Usuario</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ajustes as $aj)
                                    <tr>
                                        <td>{{ $loop->iteration + ($ajustes->currentPage() - 1) * $ajustes->perPage() }}
                                        </td>
                                        <td>{{ $aj->created_at?->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $aj->tipo === 'entrada' ? 'success' : 'danger' }}">
                                                <i
                                                    class="bi bi-{{ $aj->tipo === 'entrada' ? 'arrow-down-circle' : 'arrow-up-circle' }} me-1"></i>
                                                {{ ucfirst($aj->tipo) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php $prod = $aj->inventario?->producto; @endphp
                                            <strong>{{ $prod?->nombre_comercial ?? '—' }}</strong>
                                            @if ($prod && ($prod->concentracion || $prod->unidad_medida))
                                                <small class="text-muted">({{ trim($prod->concentracion . ' ' . $prod->unidad_medida) }})</small>
                                            @endif
                                            <small class="d-block text-muted">
                                                {{ $prod?->codigo_producto ?? '' }}
                                                @if ($prod?->codigo_barra)
                                                    | {{ $prod->codigo_barra }}
                                                @endif
                                                @if ($prod?->nombre_generico)
                                                    | {{ $prod->nombre_generico }}
                                                @endif
                                            </small>
                                            <small class="d-block text-muted">
                                                {{ $prod?->laboratorio?->nombre ?? '' }}
                                                @if ($prod?->laboratorio && $prod?->categoria)
                                                    |
                                                @endif
                                                {{ $prod?->categoria?->nombre ?? '' }}
                                            </small>
                                        </td>
                                        <td>{{ $aj->inventario?->lote?->numero_lote ?? '—' }}</td>
                                        <td>{{ $aj->inventario?->sucursal?->nombre ?? '—' }}</td>
                                        <td
                                            class="text-end fw-bold {{ $aj->tipo === 'entrada' ? 'text-success' : 'text-danger' }}">
                                            {{ $aj->tipo === 'entrada' ? '+' : '-' }}{{ number_format($aj->cantidad, 0, '.', ',') }}
                                        </td>
                                        <td class="text-end">{{ number_format($aj->stock_anterior, 0, '.', ',') }}</td>
                                        <td class="text-end">{{ number_format($aj->stock_posterior, 0, '.', ',') }}</td>
                                        <td><small>{{ $aj->motivo }}</small></td>
                                        <td><small>{{ $aj->usuario?->name ?? '—' }}</small></td>
                                        <td class="text-center">
                                            <div class="d-flex gap-1 justify-content-center">
                                                
                                                <button type="button" class="btn btn-sm btn-danger" title="Eliminar ajuste"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteAjusteModal-{{ $aj->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center py-4 text-muted">No hay ajustes registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @foreach ($ajustes as $aj)
                    <div class="modal fade" id="deleteAjusteModal-{{ $aj->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form class="modal-content" method="POST"
                                action="{{ route('admin.inventarios.ajustes.destroy', $aj->id) }}">
                                @csrf
                                @method('DELETE')
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title text-white">Eliminar ajuste de inventario</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-0">¿Está seguro de eliminar este ajuste? Se revertirá el stock. Si el inventario y lote fueron creados por este ajuste, también se eliminarán.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light-secondary"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach

                @if ($ajustes->hasPages())
                    <div class="card-footer">
                        {{ $ajustes->links('vendor.pagination.bootstrap-5-no-summary') }}
                    </div>
                @endif
            </div>
        </section>
    </div>

@endsection
