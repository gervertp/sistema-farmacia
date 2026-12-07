@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .mov-shell { font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; }

        .mov-badge {
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
        }

        .mov-badge-in { background: rgba(5, 150, 105, 0.15); color: #059669; }
        .mov-badge-out { background: rgba(220, 38, 38, 0.15); color: #dc2626; }

        html[data-bs-theme="dark"] .mov-shell .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .mov-shell .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .mov-shell .table thead th {
            color: #f1f5f9;
            background-color: #0f172a;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3);
        }

        html[data-bs-theme="dark"] .mov-shell .table td {
            border-color: rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .mov-shell .form-control,
        html[data-bs-theme="dark"] .mov-shell .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .mov-shell .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .mov-shell .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }
    </style>
@endpush

@section('content')
    <div class="mov-shell">
        <div class="page-heading">
            <h3>Movimientos de inventario</h3>
            <p class="text-muted">Historial de entradas (compras) y salidas (ventas).</p>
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
                                    <option value="{{ $s->id }}" {{ request('sucursal_id') == $s->id ? 'selected' : '' }}>{{ $s->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos</option>
                                <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entradas</option>
                                <option value="salida" {{ request('tipo') == 'salida' ? 'selected' : '' }}>Salidas</option>
                                <option value="ajuste" {{ request('tipo') == 'ajuste' ? 'selected' : '' }}>Ajustes</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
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
                                    <th class="text-end">Cantidad</th>
                                    <th class="text-end">P. Unitario</th>
                                    <th>Referencia</th>
                                    <th>Sucursal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($movimientos as $mov)
                                    @php
                                        $tipo = match($mov->tipo) {
                                            'entrada' => 'Entrada',
                                            'salida' => 'Salida',
                                            'ajuste_entrada' => 'Ajuste +',
                                            'ajuste_salida' => 'Ajuste -',
                                            default => ucfirst($mov->tipo),
                                        };
                                        $isEntrada = in_array($mov->tipo, ['entrada', 'ajuste_entrada']);
                                        $isAjuste = str_starts_with($mov->tipo, 'ajuste_');
                                        $badgeClass = $isEntrada ? 'mov-badge-in' : 'mov-badge-out';
                                        $icon = $isEntrada ? 'bi-arrow-down-circle' : 'bi-arrow-up-circle';
                                        $producto = $productos[$mov->producto_id] ?? null;
                                        $lote = $lotes[$mov->lote_id] ?? null;
                                        $refId = $mov->ref_id;
                                        $refLabel = match($mov->tipo) {
                                            'entrada' => 'Compra #',
                                            'salida' => 'Venta #',
                                            'ajuste_entrada', 'ajuste_salida' => 'Ajuste #',
                                            default => '#',
                                        };
                                        $ref = match($mov->tipo) {
                                            'entrada' => $compras[$mov->ref_id] ?? null,
                                            'salida' => $ventas[$mov->ref_id] ?? null,
                                            default => null,
                                        };
                                        $ajusteInv = ($isAjuste && isset($mov->inventario_id))
                                            ? ($ajusteInventarios[$mov->inventario_id] ?? null)
                                            : null;
                                        $sucursal = $ref?->sucursal ?? $ajusteInv?->sucursal;
                                        $origen = match($mov->tipo) {
                                            'entrada' => $ref?->proveedor?->nombre ?? '—',
                                            'salida' => $ref?->cliente?->nombres_apellidos ?? '—',
                                            default => 'Ajuste manual',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration + ($movimientos->currentPage() - 1) * $movimientos->perPage() }}</td>
                                        <td>{{ $mov->fecha ? \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y H:i') : '—' }}</td>
                                        <td>
                                            <span class="mov-badge {{ $badgeClass }}">
                                                <i class="bi {{ $icon }} me-1"></i>{{ $tipo }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $producto?->nombre_comercial ?? '—' }}</strong>
                                            <small class="d-block text-muted">{{ $producto?->codigo_producto ?? '' }}</small>
                                        </td>
                                        <td>{{ $lote?->numero_lote ?? '—' }}</td>
                                        <td class="text-end fw-bold {{ $isEntrada ? 'text-success' : 'text-danger' }}">
                                            {{ $isEntrada ? '+' : '-' }}{{ number_format($mov->cantidad, 0, '.', ',') }}
                                        </td>
                                        <td class="text-end">{{ number_format($mov->precio_venta_unidad, 2, '.', ',') }}</td>
                                        <td>
                                            {{ $refLabel }}{{ $refId }}
                                            <small class="d-block text-muted">{{ $origen }}</small>
                                        </td>
                                        <td>{{ $sucursal?->nombre ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">No se encontraron movimientos.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($movimientos->hasPages())
                    <div class="card-footer">
                        {{ $movimientos->links('vendor.pagination.bootstrap-5-no-summary') }}
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
