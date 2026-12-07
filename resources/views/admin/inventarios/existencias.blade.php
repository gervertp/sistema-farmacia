@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .ex-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        html[data-bs-theme="dark"] .ex-shell .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .ex-shell .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .ex-shell .table thead th {
            color: #f1f5f9;
            background-color: #0f172a;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3);
        }

        html[data-bs-theme="dark"] .ex-shell .table td {
            border-color: rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .ex-shell .form-control,
        html[data-bs-theme="dark"] .ex-shell .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .ex-shell .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .ex-shell .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }

        .ex-badge-stock {
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.85rem;
        }

        .ex-badge-ok {
            background: rgba(5, 150, 105, 0.15);
            color: #059669;
        }

        .ex-badge-warn {
            background: rgba(217, 119, 6, 0.15);
            color: #d97706;
        }

        .ex-badge-danger {
            background: rgba(220, 38, 38, 0.15);
            color: #dc2626;
        }
    </style>
@endpush

@section('content')
    <div class="ex-shell">
        <div class="page-heading">
            <h3>Existencias por producto</h3>
            <p class="text-muted">Consulta de stock por producto, lote y sucursal.</p>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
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
                        <div class="col-md-6">
                            <label class="form-label">Buscar</label>
                            <input type="text" name="buscar" class="form-control" placeholder="Código, nombre, lote..."
                                value="{{ request('buscar') }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i
                                    class="bi bi-search me-1"></i>Filtrar</button>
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
                                    <th>Producto</th>
                                    <th>Laboratorio</th>
                                    <th>Categoría</th>
                                    <th>Lote</th>
                                    <th>Vencimiento</th>
                                    <th>Sucursal</th>
                                    <th>Ubicación</th>
                                    <th class="text-end">Stock</th>
                                    <th class="text-end">P. Compra</th>
                                    <th class="text-end">P. Venta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $item)
                                    @php
                                        $stockClass =
                                            $item->stock_actual <= 0
                                                ? 'ex-badge-danger'
                                                : ($item->stock_actual <= $item->stock_minimo
                                                    ? 'ex-badge-warn'
                                                    : 'ex-badge-ok');
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                                        <td>
                                            @if ($item->producto)
                                                @php $pres = trim(($item->producto->concentracion ?? '') . ' ' . ($item->producto->unidad_medida ?? '')); @endphp
                                                <strong>{{ $item->producto->nombre_comercial }}
                                                    @if ($pres)
                                                        <small class="text-muted fw-normal"> &mdash;
                                                            {{ $pres }}</small>
                                                    @endif
                                                </strong>
                                                <small class="d-block text-muted" style="line-height:1.6;">
                                                    <i class="bi bi-upc-scan"></i> {{ $item->producto->codigo_producto }}
                                                    @if ($item->producto->codigo_barra)
                                                        &nbsp;|&nbsp; <i class="bi bi-upc-scan"></i>
                                                        {{ $item->producto->codigo_barra }}
                                                    @endif
                                                    <br><i class="bi bi-droplet"></i>
                                                    {{ $item->producto->nombre_generico ?? '-' }}
                                                    <br><i class="bi bi-capsule"></i>
                                                    {{ $item->producto->formaFarmaceutica?->nombre ?? '-' }}
                                                    @if ($item->producto->presentacion)
                                                        &nbsp;|&nbsp; {{ $item->producto->presentacion->nombre }}
                                                    @endif
                                                </small>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ $item->producto?->laboratorio?->nombre ?? '—' }}</td>
                                        <td>{{ $item->producto?->categoria?->nombre ?? '—' }}</td>
                                        <td>{{ $item->lote?->numero_lote ?? '—' }}</td>
                                        <td>{{ $item->lote?->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                                        <td>{{ $item->sucursal?->nombre ?? '—' }}</td>
                                        <td>{{ $item->ubicacionFisica?->nombre ?? '—' }}</td>
                                        <td class="text-end">
                                            <span
                                                class="ex-badge-stock {{ $stockClass }}">{{ number_format($item->stock_actual, 0, '.', ',') }}</span>
                                        </td>
                                        <td class="text-end">{{ number_format($item->precio_compra_unidad, 2, '.', ',') }}
                                        </td>
                                        <td class="text-end">{{ number_format($item->precio_venta_unidad, 2, '.', ',') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4 text-muted">No se encontraron
                                            existencias.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($items->hasPages())
                    <div class="card-footer">
                        {{ $items->links('vendor.pagination.bootstrap-5-no-summary') }}
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
