@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        html[data-bs-theme="dark"] .row-expired {
            --bs-table-bg: rgba(220, 53, 69, 0.18);
        }
        html[data-bs-theme="dark"] .row-expired:hover {
            --bs-table-hover-bg: rgba(220, 53, 69, 0.28);
        }
        html[data-bs-theme="dark"] .row-expiring {
            --bs-table-bg: rgba(255, 193, 7, 0.14);
        }
        html[data-bs-theme="dark"] .row-expiring:hover {
            --bs-table-hover-bg: rgba(255, 193, 7, 0.22);
        }

        html[data-bs-theme="dark"] .sum-hero .card-body { background: #1e293b; }
        html[data-bs-theme="dark"] .sum-filter-panel .form-label { color: #f1f5f9; }
        html[data-bs-theme="dark"] .sum-filter-panel .form-select { background: #0f172a; border-color: rgba(148,163,184,0.2); color: #e2e8f0; }
        html[data-bs-theme="dark"] .sum-pill { background: #1e293b; border-color: rgba(148,163,184,0.2); color: #e2e8f0; }

        html[data-bs-theme="dark"] .sum-kpi { background: #1e293b; border-color: rgba(148,163,184,0.15); }
        html[data-bs-theme="dark"] .sum-kpi .label { color: #94a3b8; }
        html[data-bs-theme="dark"] .sum-kpi .value { color: #f1f5f9; }

        html[data-bs-theme="dark"] .sum-panel { background: #1e293b; border-color: rgba(148,163,184,0.15); }
        html[data-bs-theme="dark"] .sum-panel .card-header { background: #1e293b; border-color: rgba(148,163,184,0.1); }
        html[data-bs-theme="dark"] .sum-panel .card-header h6 { color: #f1f5f9; }
        html[data-bs-theme="dark"] .sum-panel .card-body { background: #1e293b; }

        html[data-bs-theme="dark"] .sum-title { color: #f1f5f9; }
        html[data-bs-theme="dark"] .sum-subtitle { color: #94a3b8; }

        html[data-bs-theme="dark"] .table { --bs-table-color: #e2e8f0; }
        html[data-bs-theme="dark"] .table thead th { background: #0f172a; color: #e2e8f0; border-color: rgba(148,163,184,0.15); }
        html[data-bs-theme="dark"] .table tbody td { border-color: rgba(148,163,184,0.08); color: #e2e8f0; }
    </style>
@endpush

@section('content')
    @php
        $estadoLabels = [
            'compra' => 'Compra',
            'ajuste' => 'Ajuste',
            'traslado' => 'Traslado',
        ];

        $totalRegistros = (int) ($kpis->registros ?? 0);
        $totalProductosUnicos = (int) ($kpis->productos_unicos ?? 0);
        $totalLotesUnicos = (int) ($kpis->lotes_unicos ?? 0);
        $stockTotal = (int) ($kpis->stock_total ?? 0);
        $bajoMinimo = (int) ($kpis->bajo_minimo ?? 0);
        $sobreStock = (int) ($kpis->sobre_stock ?? 0);
        $sinUbicacion = (int) ($kpis->sin_ubicacion ?? 0);
        $sinFechaVenc = (int) ($kpis->sin_fecha_vencimiento ?? 0);
        $vencidos = (int) ($kpis->vencidos ?? 0);
        $porVencer30 = (int) ($kpis->por_vencer_30 ?? 0);

        $alertasTotales = $bajoMinimo + $vencidos + $porVencer30 + $sinUbicacion;
        $riesgoInventario = $totalRegistros > 0 ? round(($alertasTotales * 100) / $totalRegistros, 2) : 0;

        $sucursalActiva = $filtroSucursal ? $sucursales->firstWhere('id', $filtroSucursal) : null;

        $stockSucursalLabels = $stockPorSucursal->pluck('nombre')->values();
        $stockSucursalValues = $stockPorSucursal->pluck('stock')->map(fn($value) => (float) $value)->values();

        $stockCategoriaLabels = $stockPorCategoria->pluck('nombre')->values();
        $stockCategoriaValues = $stockPorCategoria->pluck('stock')->map(fn($value) => (float) $value)->values();

        $estadoSeries = [
            (int) ($distribucionEstado['compra'] ?? 0),
            (int) ($distribucionEstado['ajuste'] ?? 0),
            (int) ($distribucionEstado['traslado'] ?? 0),
        ];

        $maxCategoriaStock = (float) ($stockPorCategoria->max('stock') ?? 0);
    @endphp

    <div class="sum-shell">
        <div class="card sum-hero">
            <div class="card-body">
                <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 align-items-xl-center">
                    <div>
                        <h3 class="sum-title">Resumen de Inventario</h3>
                        <p class="sum-subtitle">
                            Vista consolidada y operativa de stock, alertas, vencimientos, compras y ventas recientes para
                            tomar
                            decisiones rapidas en cada sucursal.
                        </p>
                        <div class="sum-chip-row">
                            <span class="sum-chip">Sucursal: {{ $sucursalActiva?->nombre ?? 'Todas' }}</span>
                            <span class="sum-chip">Estado: {{ $estadoLabels[$filtroEstado] ?? 'Todos' }}</span>
                            <span class="sum-chip">Vencimiento:
                                {{ str_replace('_', ' ', strtoupper($filtroVencimiento)) }}</span>
                            <span class="sum-chip">Registros: {{ number_format($totalRegistros, 0, '.', ',') }}</span>
                            <span class="sum-chip">Riesgo: {{ number_format($riesgoInventario, 2, '.', ',') }}%</span>
                        </div>
                    </div>

                    <div class="sum-pill-grid">
                        <span class="sum-pill">Sucursales:
                            {{ number_format($conteoTablas['sucursales'] ?? 0, 0, '.', ',') }}</span>
                        <span class="sum-pill">Categorias:
                            {{ number_format($conteoTablas['categorias'] ?? 0, 0, '.', ',') }}</span>
                        <span class="sum-pill">Productos:
                            {{ number_format($conteoTablas['productos'] ?? 0, 0, '.', ',') }}</span>
                        <span class="sum-pill">Lotes: {{ number_format($conteoTablas['lotes'] ?? 0, 0, '.', ',') }}</span>
                        <span class="sum-pill">Proveedores:
                            {{ number_format($conteoTablas['proveedores'] ?? 0, 0, '.', ',') }}</span>
                        <span class="sum-pill">Ubicaciones:
                            {{ number_format($conteoTablas['ubicaciones'] ?? 0, 0, '.', ',') }}</span>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.inventarios.resumen') }}" class="sum-filter-panel">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label">Sucursal</label>
                            <select name="sucursal_id" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}" @selected((int) $filtroSucursal === (int) $sucursal->id)>
                                        {{ $sucursal->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label">Estado de movimiento</label>
                            <select name="estado" class="form-select">
                                <option value="todos" @selected($filtroEstado === 'todos')>Todos</option>
                                <option value="compra" @selected($filtroEstado === 'compra')>Compra</option>
                                <option value="ajuste" @selected($filtroEstado === 'ajuste')>Ajuste</option>
                                <option value="traslado" @selected($filtroEstado === 'traslado')>Traslado</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4 col-xl-3">
                            <label class="form-label">Filtro de vencimiento</label>
                            <select name="vencimiento" class="form-select">
                                <option value="todos" @selected($filtroVencimiento === 'todos')>Todos</option>
                                <option value="vencidos" @selected($filtroVencimiento === 'vencidos')>Vencidos</option>
                                <option value="por_vencer_30" @selected($filtroVencimiento === 'por_vencer_30')>Por vencer (30 dias)</option>
                                <option value="sin_fecha" @selected($filtroVencimiento === 'sin_fecha')>Sin fecha</option>
                                <option value="vigentes" @selected($filtroVencimiento === 'vigentes')>Vigentes (+30 dias)</option>
                            </select>
                        </div>

                        <div class="col-12 col-xl-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel"></i> Aplicar
                            </button>
                            <a href="{{ route('admin.inventarios.resumen') }}" class="btn btn-outline-secondary w-100">
                                Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <section class="sum-grid-kpi">
            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: var(--sum-blue);"><i class="bi bi-boxes"></i></span>
                    <div>
                        <p class="label">Registros inventario</p>
                        <p class="value">{{ number_format($totalRegistros, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: var(--sum-cyan);"><i class="bi bi-bag-check"></i></span>
                    <div>
                        <p class="label">Productos unicos</p>
                        <p class="value">{{ number_format($totalProductosUnicos, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: #0f766e;"><i class="bi bi-layers"></i></span>
                    <div>
                        <p class="label">Unidades en stock</p>
                        <p class="value">{{ number_format($stockTotal, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: #1d4ed8;"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <p class="label">Valor costo</p>
                        <p class="value">{{ $divisa }} {{ number_format($valorCompra, 2, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: var(--sum-emerald);"><i
                            class="bi bi-graph-up-arrow"></i></span>
                    <div>
                        <p class="label">Valor venta</p>
                        <p class="value">{{ $divisa }} {{ number_format($valorVenta, 2, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: #047857;"><i class="bi bi-percent"></i></span>
                    <div>
                        <p class="label">Margen estimado</p>
                        <p class="value">{{ $divisa }} {{ number_format($margenEstimado, 2, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: var(--sum-orange);"><i
                            class="bi bi-shield-check"></i></span>
                    <div>
                        <p class="label">Cobertura sobre minimo</p>
                        <p class="value">{{ number_format($coberturaStock, 2, '.', ',') }}%</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: var(--sum-rose);"><i
                            class="bi bi-exclamation-diamond"></i></span>
                    <div>
                        <p class="label">Alertas activas</p>
                        <p class="value">{{ number_format($alertasTotales, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: #dc2626;"><i class="bi bi-clock-history"></i></span>
                    <div>
                        <p class="label">Productos vencidos</p>
                        <p class="value">{{ number_format($kpis->vencidos ?? 0, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <div class="card sum-kpi">
                <div class="card-body">
                    <span class="sum-icon" style="background: #f59e0b;"><i class="bi bi-hourglass-split"></i></span>
                    <div>
                        <p class="label">Por vencer (30 dias)</p>
                        <p class="value">{{ number_format($kpis->por_vencer_30 ?? 0, 0, '.', ',') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="sum-panels">
            <div class="card sum-panel">
                <div class="card-header">
                    <h6>Stock por sucursal (top)</h6>
                </div>
                <div class="card-body">
                    <div id="sum-chart-sucursal" class="sum-chart"></div>
                </div>
            </div>

            <div class="card sum-panel">
                <div class="card-header">
                    <h6>Distribucion por estado</h6>
                </div>
                <div class="card-body">
                    <div id="sum-chart-estados" class="sum-chart"></div>
                </div>
            </div>

            <div class="card sum-panel">
                <div class="card-header">
                    <h6>Categorias con mayor stock</h6>
                </div>
                <div class="card-body">
                    @if ($stockPorCategoria->isEmpty())
                        <div class="sum-empty">No hay datos para la seleccion actual.</div>
                    @else
                        <div class="sum-rank">
                            @foreach ($stockPorCategoria as $categoria)
                                @php
                                    $porcentaje =
                                        $maxCategoriaStock > 0
                                            ? ((float) $categoria->stock * 100) / $maxCategoriaStock
                                            : 0;
                                @endphp
                                <div class="sum-rank-item">
                                    <div class="sum-rank-head">
                                        <p class="sum-rank-name">{{ $categoria->nombre }}</p>
                                        <p class="sum-rank-value">
                                            {{ number_format((float) $categoria->stock, 0, '.', ',') }} u.</p>
                                    </div>
                                    <div class="sum-progress">
                                        <div class="sum-progress-bar" style="width: {{ min($porcentaje, 100) }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="sum-metric-strip">
            <div class="sum-metric-card">
                <p class="sum-metric-label">Stock bajo minimo</p>
                <p class="sum-metric-value">{{ number_format($bajoMinimo, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Sobre stock</p>
                <p class="sum-metric-value">{{ number_format($sobreStock, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Sin ubicacion</p>
                <p class="sum-metric-value">{{ number_format($sinUbicacion, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Lotes vencidos</p>
                <p class="sum-metric-value">{{ number_format($vencidos, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Por vencer (30 dias)</p>
                <p class="sum-metric-value">{{ number_format($porVencer30, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Sin fecha de vencimiento</p>
                <p class="sum-metric-value">{{ number_format($sinFechaVenc, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Compras 30 dias</p>
                <p class="sum-metric-value">{{ number_format((int) ($compras30Dias->total_compras ?? 0), 0, '.', ',') }}
                </p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Monto compras 30 dias</p>
                <p class="sum-metric-value">{{ $divisa }}
                    {{ number_format((float) ($compras30Dias->monto_total ?? 0), 2, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Unidades ingresadas 30 dias</p>
                <p class="sum-metric-value">{{ number_format((int) ($detalleCompras30Dias->unidades ?? 0), 0, '.', ',') }}
                </p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Margen promedio compra</p>
                <p class="sum-metric-value">
                    {{ number_format((float) ($detalleCompras30Dias->margen_promedio ?? 0), 2, '.', ',') }}%</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Proveedores activos 30 dias</p>
                <p class="sum-metric-value">
                    {{ number_format((int) ($detalleCompras30Dias->proveedores_activos ?? 0), 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Lotes unicos activos</p>
                <p class="sum-metric-value">{{ number_format($totalLotesUnicos, 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Ventas 30 dias</p>
                <p class="sum-metric-value">{{ number_format((int) ($ventas30Dias->total_ventas ?? 0), 0, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Monto ventas 30 dias</p>
                <p class="sum-metric-value">{{ $divisa }}
                    {{ number_format((float) ($ventas30Dias->monto_total ?? 0), 2, '.', ',') }}</p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Unidades vendidas 30 dias</p>
                <p class="sum-metric-value">{{ number_format((int) ($detalleVentas30Dias->unidades ?? 0), 0, '.', ',') }}
                </p>
            </div>
            <div class="sum-metric-card">
                <p class="sum-metric-label">Clientes activos 30 dias</p>
                <p class="sum-metric-value">
                    {{ number_format((int) ($detalleVentas30Dias->clientes_activos ?? 0), 0, '.', ',') }}</p>
            </div>
        </section>

        <div class="card sum-table-card">
            <div class="card-header d-flex justify-content-between align-items-center gap-2">
                <h6>Productos criticos (stock &lt;= minimo)</h6>
                <span class="badge bg-danger">{{ $productosCriticos->count() }} visibles</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoria</th>
                            <th>Sucursal</th>
                            <th>Lote</th>
                            <th>Stock</th>
                            <th>Minimo</th>
                            <th>Maximo</th>
                            <th>Vencimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productosCriticos as $item)
                            <tr>
                                <td>{{ $item->producto }}</td>
                                <td>{{ $item->categoria }}</td>
                                <td>{{ $item->sucursal }}</td>
                                <td>{{ $item->lote }}</td>
                                <td><strong>{{ number_format((int) $item->stock_actual, 0, '.', ',') }}</strong></td>
                                <td>{{ number_format((int) $item->stock_minimo, 0, '.', ',') }}</td>
                                <td>{{ number_format((int) $item->stock_maximo, 0, '.', ',') }}</td>
                                <td>
                                    @if ($item->fecha_vencimiento)
                                        @php
                                            $dias = now()
                                                ->startOfDay()
                                                ->diffInDays(
                                                    \Carbon\Carbon::parse($item->fecha_vencimiento)->startOfDay(),
                                                    false,
                                                );
                                        @endphp
                                        @if ($dias < 0)
                                            <span class="sum-badge sum-badge-danger">Vencido</span>
                                        @elseif($dias <= 30)
                                            <span class="sum-badge sum-badge-warning">{{ $dias }} dias</span>
                                        @else
                                            <span class="sum-badge sum-badge-safe">{{ $dias }} dias</span>
                                        @endif
                                    @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No hay productos criticos para el
                                    filtro actual.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-xl-12">
                <div class="card sum-table-card mt-0">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Lotes por vencer en 30 dias</h6>
                        <span class="badge bg-warning text-dark">{{ $proximosVencimientos->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width:48px">#</th>
                                    <th>Producto</th>
                                    <th>Sucursal</th>
                                    <th>Lote</th>
                                    <th>Fecha venc.</th>
                                    <th>Dias</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($proximosVencimientos as $item)
                                    @php
                                        $dias = now()
                                            ->startOfDay()
                                            ->diffInDays(
                                                \Carbon\Carbon::parse($item->fecha_vencimiento)->startOfDay(),
                                                false,
                                            );
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->producto }}</td>
                                        <td>{{ $item->sucursal }}</td>
                                        <td>{{ $item->lote }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->fecha_vencimiento)->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($dias <= 7)
                                                <span class="sum-badge sum-badge-danger">{{ $dias }} dias</span>
                                            @elseif($dias <= 15)
                                                <span class="sum-badge sum-badge-warning">{{ $dias }} dias</span>
                                            @else
                                                <span class="sum-badge sum-badge-safe">{{ $dias }} dias</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format((int) $item->stock_actual, 0, '.', ',') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No hay lotes proximos a
                                            vencer con el filtro actual.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3 mt-1">
            <div class="col-12 col-xl-12">
                <div class="card sum-table-card mt-0">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Medicamentos vencidos</h6>
                        <span class="badge bg-danger">{{ $productosVencidos->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width:48px">#</th>
                                    <th>Producto</th>
                                    <th>Sucursal</th>
                                    <th>Lote</th>
                                    <th>Fecha venc.</th>
                                    <th>Dias vencido</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($productosVencidos as $item)
                                    @php
                                        $diasVencido = now()
                                            ->startOfDay()
                                            ->diffInDays(
                                                \Carbon\Carbon::parse($item->fecha_vencimiento)->startOfDay(),
                                                false,
                                            );
                                    @endphp
                                    <tr>
                                        <td class="text-center text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->producto }}</td>
                                        <td>{{ $item->sucursal }}</td>
                                        <td>{{ $item->lote }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->fecha_vencimiento)->format('d/m/Y') }}</td>
                                        <td><span class="sum-badge sum-badge-danger">{{ abs($diasVencido) }} dias</span>
                                        </td>
                                        <td>{{ number_format((int) $item->stock_actual, 0, '.', ',') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No hay medicamentos
                                            vencidos.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="card sum-table-card mt-0 h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Top proveedores (30 dias)</h6>
                        <span class="badge bg-info">{{ $topProveedores->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Proveedor</th>
                                    <th>Compras</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProveedores as $proveedor)
                                    <tr>
                                        <td>{{ $proveedor->nombre }}</td>
                                        <td>{{ number_format((int) $proveedor->compras, 0, '.', ',') }}</td>
                                        <td>{{ $divisa }}
                                            {{ number_format((float) $proveedor->monto, 2, '.', ',') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Sin compras registradas en
                                            los ultimos 30 dias.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="card sum-table-card mt-0 h-100">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Top productos vendidos (30 dias)</h6>
                        <span class="badge bg-success">{{ $topProductosVendidos->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Categoria</th>
                                    <th>Cantidad</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProductosVendidos as $item)
                                    <tr>
                                        <td class="text-center text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->producto }}</td>
                                        <td>{{ $item->categoria }}</td>
                                        <td>{{ number_format((int) $item->cantidad, 0, '.', ',') }}</td>
                                        <td>{{ $divisa }} {{ number_format((float) $item->total, 2, '.', ',') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Sin ventas registradas en
                                            los ultimos 30 dias.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-12 col-xl-6">
                <div class="card sum-table-card mt-0">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Productos sin stock</h6>
                        <span class="badge bg-secondary">{{ $productosSinStock->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width:48px">#</th>
                                    <th>Producto</th>
                                    <th>Sucursal</th>
                                    <th>Lote</th>
                                    <th>Ubicación</th>
                                    <th>Stock</th>
                                    <th>Min.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($productosSinStock as $item)
                                    <tr>
                                        <td class="text-center text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->producto }}</td>
                                        <td>{{ $item->sucursal }}</td>
                                        <td>{{ $item->lote }}</td>
                                        <td>{{ $item->ubicacion }}</td>
                                        <td><span class="sum-badge sum-badge-danger">0</span></td>
                                        <td>{{ (int) $item->stock_minimo }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No hay productos sin stock.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="card sum-table-card mt-0">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2">
                        <h6>Productos sobre stock</h6>
                        <span class="badge bg-info">{{ $productosSobreStock->count() }} visibles</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width:48px">#</th>
                                    <th>Producto</th>
                                    <th>Sucursal</th>
                                    <th>Lote</th>
                                    <th>Stock</th>
                                    <th>Max.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($productosSobreStock as $item)
                                    <tr>
                                        <td class="text-center text-muted small fw-semibold">{{ $loop->iteration }}</td>
                                        <td>{{ $item->producto }}</td>
                                        <td>{{ $item->sucursal }}</td>
                                        <td>{{ $item->lote }}</td>
                                        <td>{{ (int) $item->stock_actual }}</td>
                                        <td>{{ (int) $item->stock_maximo }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No hay productos sobre
                                            stock.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Inventario Detallado</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Producto</th>
                                <th>Sucursal / Ubicación</th>
                                <th>Lote / Vencimiento</th>
                                <th>Cantidad (Stock)</th>
                                <th>Precio (Compra / Venta / Margen)</th>
                                <th>Estado</th>
                                <th>Registro Fecha</th>
                                <th>Compra Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($detalleInventario as $item)
                                @php
                                    $precioCompra = (float) $item->precio_compra_unidad;
                                    $precioVenta = (float) $item->precio_venta_unidad;
                                    $margenNormal = $precioVenta - $precioCompra;
                                    $porcentajeNormal =
                                        $precioCompra > 0 ? round(($margenNormal / $precioCompra) * 100, 1) : 0;

                                    $diasVenc = $item->fecha_vencimiento
                                        ? now()
                                            ->startOfDay()
                                            ->diffInDays(
                                                \Carbon\Carbon::parse($item->fecha_vencimiento)->startOfDay(),
                                                false,
                                            )
                                        : null;

                                    $stockActualVal = (int) $item->stock_actual;
                                    $stockMinVal = (int) $item->stock_minimo;
                                    $stockMaxVal = (int) $item->stock_maximo;
                                    $stockPct = $stockMaxVal > 0 ? round(($stockActualVal / $stockMaxVal) * 100) : 0;
                                    $stockPct = min($stockPct, 100);
                                    if ($stockActualVal <= $stockMinVal && $stockMinVal > 0) {
                                        $barClass = 'bg-danger';
                                    } elseif ($stockActualVal > $stockMaxVal && $stockMaxVal > 0) {
                                        $barClass = 'bg-info';
                                    } else {
                                        $barClass = 'bg-success';
                                    }
                                @endphp
                                @php
                                    $rowClass = '';
                                    if ($diasVenc !== null) {
                                        if ($diasVenc < 0) {
                                            $rowClass = 'row-expired';
                                        } elseif ($diasVenc <= 30) {
                                            $rowClass = 'row-expiring';
                                        }
                                    }
                                @endphp
                                <tr class="{{ $rowClass }}">
                                    <td style="text-align:center">
                                        {{ $detalleInventario->firstItem() + $loop->index }}
                                    </td>
                                    <td>
                                        <div class="product-detail-wrap">
                                            <div class="product-name"
                                                title="{{ $item->producto }}{{ $item->concentracion ? ' ' . $item->concentracion : '' }}{{ $item->unidad_medida ? ' ' . $item->unidad_medida : '' }}">
                                                {{ $item->producto }}
                                                @if ($item->concentracion || $item->unidad_medida)
                                                    <span class="product-sub">
                                                        @if ($item->concentracion)
                                                            {{ $item->concentracion }}
                                                        @endif
                                                        @if ($item->unidad_medida)
                                                            {{ $item->unidad_medida }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="product-meta">
                                                @if ($item->presentacion && $item->presentacion !== '-')
                                                    <span><i class="bi bi-capsule"></i>{{ $item->presentacion }}</span>
                                                @endif
                                                @if ($item->componente && $item->componente !== $item->producto)
                                                    <span><i class="bi bi-droplet"></i>{{ $item->componente }}</span>
                                                @endif
                                                <span><i class="bi bi-upc-scan"></i><code
                                                        class="px-1 rounded bg-light">{{ $item->codigo }}</code></span>
                                                @if ($item->codigo_barras && $item->codigo_barras !== '-')
                                                    <span class="font-monospace">{{ $item->codigo_barras }}</span>
                                                @endif
                                                <span>{{ $item->tipo }}</span>
                                                <span><i class="bi bi-tag"></i>{{ $item->categoria }} ·
                                                    {{ $item->fabricante }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap">{{ $item->sucursal }} <br> {{ $item->ubicacion }}</td>
                                    <td class="text-nowrap">
                                        <div class="fw-semibold small">{{ $item->lote }}</div>
                                        @if ($item->fecha_vencimiento)
                                            <div class="small">
                                                {{ \Carbon\Carbon::parse($item->fecha_vencimiento)->format('d/m/Y') }}
                                                @if ($diasVenc !== null)
                                                    @if ($diasVenc < 0)
                                                        <span class="sum-badge sum-badge-danger ms-1">Vencido hace
                                                            {{ abs($diasVenc) }} días</span>
                                                    @elseif($diasVenc <= 30)
                                                        <span class="sum-badge sum-badge-warning ms-1">faltan
                                                            {{ $diasVenc }}
                                                            días</span>
                                                    @else
                                                        <span class="sum-badge sum-badge-safe ms-1">faltan
                                                            {{ $diasVenc }}
                                                            días</span>
                                                    @endif
                                                @endif
                                            </div>
                                        @else
                                            <span class="status-pill-table status-muted">Sin fecha</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap" style="min-width:130px">
                                        <span
                                            class="stock-value">{{ number_format($stockActualVal, 0, '.', ',') }}</span>
                                        <br>
                                        <span class="stock-range">min
                                            {{ number_format($stockMinVal, 0, '.', ',') }} · max
                                            {{ number_format($stockMaxVal, 0, '.', ',') }}</span>
                                        <div class="stock-bar-wrap mt-1">
                                            <div class="stock-bar-track">
                                                <div class="stock-bar-fill {{ $barClass }}"
                                                    style="width: {{ $stockPct }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap" style="min-width:140px">
                                        <div class="d-flex flex-column gap-1">
                                            <div class="d-flex justify-content-between small">
                                                <span class="text-muted">Compra:</span>
                                                <span class="price">{{ $divisa }}
                                                    {{ number_format($precioCompra, 2, '.', ',') }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between small">
                                                <span class="text-muted">Venta:</span>
                                                <span class="price">{{ $divisa }}
                                                    {{ number_format($precioVenta, 2, '.', ',') }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between small">
                                                <span class="text-muted">Margen:</span>
                                                <span
                                                    class="margin {{ $margenNormal >= 0 ? 'margin-positive' : 'margin-negative' }}">
                                                    {{ $divisa }} {{ number_format($margenNormal, 2, '.', ',') }}
                                                    ({{ $porcentajeNormal }}%)
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap">
                                        @php
                                            $estadoEtiq = match ($item->estado_movimiento ?? 'compra') {
                                                'compra' => 'Compra',
                                                'ajuste' => 'Ajuste',
                                                'traslado' => 'Traslado',
                                                default => ucfirst($item->estado_movimiento ?? 'Compra'),
                                            };
                                            $estadoBadge = match ($item->estado_movimiento ?? 'compra') {
                                                'compra' => 'status-normal',
                                                'ajuste' => 'status-warning',
                                                'traslado' => 'status-info',
                                                default => 'status-muted',
                                            };
                                        @endphp
                                        <span class="status-pill-table {{ $estadoBadge }}">
                                            {{ $estadoEtiq }}
                                        </span>
                                    </td>
                                    <td class="text-nowrap"><span
                                            class="date-cell">{{ $item->registro_fecha ? \Carbon\Carbon::parse($item->registro_fecha)->format('d/m/Y') : '-' }}</span>
                                    </td>
                                    <td class="text-nowrap"><span
                                            class="date-cell">{{ $item->fecha_compra ? \Carbon\Carbon::parse($item->fecha_compra)->format('d/m/Y') : '-' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No hay registros de inventario
                                        para
                                        los filtros actuales.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($detalleInventario->count() > 0)
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                        <small class="text-muted">
                            Mostrando {{ $detalleInventario->firstItem() }} a {{ $detalleInventario->lastItem() }} de
                            {{ $detalleInventario->total() }} registros
                        </small>
                        <div>{{ $detalleInventario->links('vendor.pagination.bootstrap-5-no-summary') }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof ApexCharts === 'undefined') {
                    return;
                }

                const labelsSucursal = @json($stockSucursalLabels);
                const valuesSucursal = @json($stockSucursalValues);
                const labelsCategoria = @json($stockCategoriaLabels);
                const valuesCategoria = @json($stockCategoriaValues);
                const estadoSeries = @json($estadoSeries);
                const estadoLabels = ['Compra', 'Ajuste', 'Traslado'];

                const sucursalEl = document.querySelector('#sum-chart-sucursal');
                if (sucursalEl) {
                    if (labelsSucursal.length === 0) {
                        sucursalEl.innerHTML = '<div class="sum-empty">No hay datos de stock por sucursal.</div>';
                    } else {
                        const sucursalChart = new ApexCharts(sucursalEl, {
                            chart: {
                                type: 'bar',
                                height: 290,
                                toolbar: {
                                    show: false
                                }
                            },
                            series: [{
                                name: 'Stock',
                                data: valuesSucursal
                            }],
                            xaxis: {
                                categories: labelsSucursal,
                                labels: {
                                    trim: true,
                                    style: {
                                        fontSize: '12px'
                                    }
                                }
                            },
                            yaxis: {
                                labels: {
                                    formatter: function(value) {
                                        return Number(value).toLocaleString('es-BO');
                                    }
                                }
                            },
                            plotOptions: {
                                bar: {
                                    borderRadius: 7,
                                    horizontal: false,
                                    columnWidth: '56%'
                                }
                            },
                            dataLabels: {
                                enabled: false
                            },
                            colors: ['#2563eb'],
                            grid: {
                                borderColor: '#e2e8f0'
                            },
                            tooltip: {
                                y: {
                                    formatter: function(value) {
                                        return Number(value).toLocaleString('es-BO') + ' unidades';
                                    }
                                }
                            }
                        });

                        sucursalChart.render();
                    }
                }

                const estadosEl = document.querySelector('#sum-chart-estados');
                if (estadosEl) {
                    const estadoTotal = estadoSeries.reduce((acc, value) => acc + Number(value), 0);

                    if (estadoTotal === 0) {
                        estadosEl.innerHTML =
                            '<div class="sum-empty">No hay distribucion de estados para este filtro.</div>';
                    } else {
                        const estadoChart = new ApexCharts(estadosEl, {
                            chart: {
                                type: 'donut',
                                height: 290
                            },
                            labels: estadoLabels,
                            series: estadoSeries,
                            legend: {
                                position: 'bottom'
                            },
                            colors: ['#0284c7', '#f97316', '#10b981'],
                            dataLabels: {
                                enabled: true
                            },
                            stroke: {
                                width: 0
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '62%'
                                    }
                                }
                            }
                        });

                        estadoChart.render();
                    }
                }

                const categoriaTarget = document.createElement('div');
                categoriaTarget.id = 'sum-chart-categorias-hidden';
                categoriaTarget.style.display = 'none';
                document.body.appendChild(categoriaTarget);

                if (labelsCategoria.length > 0) {
                    const categoriaChart = new ApexCharts(categoriaTarget, {
                        chart: {
                            type: 'bar',
                            height: 1,
                            sparkline: {
                                enabled: true
                            }
                        },
                        series: [{
                            data: valuesCategoria
                        }],
                        xaxis: {
                            categories: labelsCategoria
                        },
                        colors: ['#0891b2']
                    });
                    categoriaChart.render().then(() => categoriaChart.destroy());
                }
            });
        </script>
    @endpush
