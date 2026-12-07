@extends('layouts.admin')

@push('styles')
    <style>
        @import url('https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&display=swap');

        :root {
            --dash-ink: #0f172a;
            --dash-muted: #64748b;
            --dash-soft: #e2e8f0;
            --dash-glow: rgba(15, 23, 42, 0.08);
            --dash-indigo: #1d4ed8;
            --dash-emerald: #10b981;
            --dash-amber: #f59e0b;
            --dash-rose: #f43f5e;
            --dash-sky: #38bdf8;
        }

        .dashboard-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        .dash-hero {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .hero-card {
            border-radius: 1.5rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.18), transparent 55%),
                linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            box-shadow: 0 24px 45px var(--dash-glow);
            padding: 1.75rem;
        }

        .hero-card h2 {
            font-weight: 700;
            color: var(--dash-ink);
            margin-bottom: 0.5rem;
        }

        .hero-card p {
            color: var(--dash-muted);
            margin-bottom: 1.25rem;
        }

        .hero-metrics {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .hero-chip {
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background: #fff;
            font-size: 0.85rem;
            color: var(--dash-ink);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 18px 40px var(--dash-glow);
            overflow: hidden;
        }

        .stat-card-body {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.4rem;
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .stat-icon i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            font-size: 1.5rem;
        }

        .stat-icon i::before {
            vertical-align: 0;
        }

        .stat-title {
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
            color: var(--dash-muted);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dash-ink);
            margin-bottom: 0.15rem;
        }

        .stat-desc {
            margin: 0;
            color: var(--dash-muted);
            font-size: 0.85rem;
        }

        .dash-panel {
            border-radius: 1.5rem;
            border: 1px solid rgba(148, 163, 184, 0.3);
            box-shadow: 0 18px 45px var(--dash-glow);
        }

        .dash-panel .card-body {
            padding: 1.6rem;
        }

        .dash-progress {
            height: 12px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .dash-progress span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #f97316, #f43f5e);
        }

        .dash-table {
            display: grid;
            gap: 0.75rem;
        }

        .dash-table-row {
            padding: 0.75rem 1rem;
            border-radius: 1rem;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .dash-table-row small {
            color: var(--dash-muted);
        }

        .dash-tag {
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(37, 99, 235, 0.12);
            color: var(--dash-indigo);
        }

        .dash-tag.pending {
            background: rgba(249, 115, 22, 0.12);
            color: #c2410c;
        }

        .dash-card-muted {
            background: #f8fafc;
            border-radius: 1rem;
            padding: 1rem;
        }

        html[data-bs-theme="dark"] .hero-card {
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.08), transparent 55%),
                linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .hero-chip {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .stat-card {
            background: #1e293b;
        }

        html[data-bs-theme="dark"] .stat-value,
        html[data-bs-theme="dark"] .hero-card h2 {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .dash-panel {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .dash-table-row {
            background: #0f172a;
        }

        html[data-bs-theme="dark"] .dash-table-row small,
        html[data-bs-theme="dark"] .dash-card-muted small {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .dash-card-muted {
            background: #0f172a;
        }

        html[data-bs-theme="dark"] .dash-progress {
            background: #334155;
        }

        html[data-bs-theme="dark"] .dash-tag {
            background: rgba(96, 165, 250, 0.15);
            color: #93c5fd;
        }

        html[data-bs-theme="dark"] .dash-tag.pending {
            background: rgba(251, 191, 36, 0.15);
            color: #fcd34d;
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-shell">
        <div class="page-heading">
            <div class="dash-hero">
                <div class="hero-card">
                    <h2>Dashboard Farmacia</h2>
                    <p>Panorama general de operaciones, compras y stock en tiempo real.</p>
                    <div class="hero-metrics">
                        <span class="hero-chip"><i class="bi bi-cart-check"></i> Compras hoy:
                            {{ $stats['compras_hoy'] }}</span>
                        <span class="hero-chip"><i class="bi bi-cart-check-fill"></i> Compras mes:
                            {{ $stats['compras_mes'] }}</span>
                        <span class="hero-chip"><i class="bi bi-receipt"></i> Ventas hoy: {{ $stats['ventas_hoy'] }}</span>
                        <span class="hero-chip"><i class="bi bi-receipt-cutoff"></i> Ventas mes:
                            {{ $stats['ventas_mes'] }}</span>
                        <span class="hero-chip"><i class="bi bi-cash-stack"></i> Total recaudado:
                            {{ number_format($stats['ventas_total'], 0, '.', ',') }} {{ $config?->divisa ?? 'USD' }}</span>
                    </div>
                </div>
                @php
                    $user = auth()->user();
                    $empleado = $user?->empleado;
                    $roles = $user?->getRoleNames();
                    $avatar = $empleado?->avatar;
                    $iniciales = strtoupper(substr($user?->name ?? 'U', 0, 1));
                @endphp
                <div class="hero-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="stat-icon"
                            style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #1d4ed8, #6366f1); font-size: 1.6rem; font-weight: 700;">
                            @if ($avatar)
                                <img src="{{ asset('storage/' . $avatar) }}" alt="Avatar"
                                    style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
                            @else
                                {{ $iniciales }}
                            @endif
                        </div>
                        <div>
                            <h2 style="margin-bottom: 0.15rem;">{{ $user?->name ?? 'Usuario' }}</h2>
                            <p style="margin-bottom: 0; color: var(--dash-muted); font-size: 0.9rem;">
                                <i class="bi bi-envelope me-1"></i>{{ $user?->email }}
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @forelse ($roles as $rol)
                            <span class="hero-chip"
                                style="background: rgba(29,78,216,0.1); border-color: rgba(29,78,216,0.25); color: #1d4ed8; font-weight: 600;">
                                <i class="bi bi-shield-fill-check me-1"></i>{{ $rol }}
                            </span>
                        @empty
                            <span class="hero-chip text-muted">Sin rol</span>
                        @endforelse
                    </div>
                    <div class="d-flex flex-wrap gap-2" style="font-size: 0.85rem; color: var(--dash-muted);">
                        @if ($empleado)
                            <span class="hero-chip"><i
                                    class="bi bi-building me-1"></i>{{ $empleado->sucursal?->nombre ?? 'Sin sucursal' }}</span>
                            <span class="hero-chip"><i
                                    class="bi bi-file-earmark-text me-1"></i>{{ $empleado->tipo_doc ?? 'Doc' }}:
                                {{ $empleado->numero_doc }}</span>
                            @if ($empleado->telefono)
                                <span class="hero-chip"><i
                                        class="bi bi-telephone me-1"></i>{{ $empleado->telefono }}</span>
                            @endif
                            <span class="hero-chip"><i
                                    class="bi bi-toggle-{{ $empleado->estado === 'activo' ? 'on text-success' : 'off text-danger' }} me-1"></i>{{ ucfirst($empleado->estado) }}</span>
                        @else
                            <span class="hero-chip text-muted">Perfil de empleado no vinculado</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="stat-grid">
                @can('ver ventas')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: #059669;">
                                <i class="bi bi-cart-check-fill fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Ventas hoy</p>
                                <p class="stat-value">{{ $stats['ventas_hoy'] }}</p>
                                <p class="stat-desc">{{ number_format($stats['ventas_hoy_monto'], 2) }}
                                    {{ $config?->divisa ?? 'USD' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: #0891b2;">
                                <i class="bi bi-calendar-check fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Ventas del mes</p>
                                <p class="stat-value">{{ $stats['ventas_mes'] }}</p>
                                <p class="stat-desc">{{ number_format($stats['ventas_mes_monto'], 2) }}
                                    {{ $config?->divisa ?? 'USD' }}</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver productos')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: var(--dash-amber);">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Productos</p>
                                <p class="stat-value">{{ $stats['productos'] }}</p>
                                <p class="stat-desc">Catalogo disponible</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver ventas')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: var(--dash-rose);">
                                <i class="bi bi-cash-stack fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Total recaudado</p>
                                <p class="stat-value">{{ number_format($stats['ventas_total'], 0, '.', ',') }}
                                    {{ $config?->divisa ?? 'USD' }}</p>
                                <p class="stat-desc">Ventas emitidas</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver usuarios')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: var(--dash-indigo);">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Usuarios</p>
                                <p class="stat-value">{{ $stats['usuarios'] }}</p>
                                <p class="stat-desc">Usuarios activos en plataforma</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver empleados')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: var(--dash-emerald);">
                                <i class="bi bi-person-badge-fill fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Empleados</p>
                                <p class="stat-value">{{ $stats['empleados'] }}</p>
                                <p class="stat-desc">{{ $stats['empleados_activos'] }} activos /
                                    {{ $stats['empleados_inactivos'] }} inactivos</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver proveedores')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: var(--dash-sky);">
                                <i class="bi bi-truck fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Proveedores</p>
                                <p class="stat-value">{{ $stats['proveedores'] }}</p>
                                <p class="stat-desc">Red de suministro</p>
                            </div>
                        </div>
                    </div>
                @endcan

                @can('ver inventario panel')
                    <div class="card stat-card">
                        <div class="stat-card-body">
                            <div class="stat-icon" style="background: #0ea5e9;">
                                <i class="bi bi-stack fs-4"></i>
                            </div>
                            <div>
                                <p class="stat-title">Inventarios</p>
                                <p class="stat-value">{{ $stats['inventarios'] }}</p>
                                <p class="stat-desc">Registros de stock</p>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>

            @canany(['ver ventas', 'ver compras'])
                <div class="row g-3">
                    @can('ver ventas')
                        <div class="col-12 col-xl-5">
                            <div class="card dash-panel">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title mb-0">Ventas recientes</h5>
                                        <span class="dash-tag">Ultimas 6</span>
                                    </div>
                                    <div class="dash-table">
                                        @forelse ($latestVentas as $venta)
                                            <div class="dash-table-row">
                                                <div>
                                                    <strong>#{{ $venta->id }}</strong>
                                                    <small class="d-block">
                                                        {{ $venta->cliente?->nombres_apellidos ?? 'Sin cliente' }} -
                                                        {{ $venta->sucursal?->nombre ?? 'Sucursal' }}
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <small class="d-block">{{ $venta->created_at?->format('d/m/Y') }}</small>
                                                    <span class="dash-tag {{ $venta->estado === 'cancelada' ? 'pending' : '' }}">
                                                        {{ ucfirst($venta->estado) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="dash-table-row">
                                                <small class="text-muted">Aun no hay ventas registradas.</small>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endcan

                    @can('ver compras')
                        <div class="col-12 col-xl-7">
                            <div class="card dash-panel">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title mb-0">Compras recientes</h5>
                                        <span class="dash-tag">Ultimas 6</span>
                                    </div>
                                    <div class="dash-table">
                                        @forelse ($latestCompras as $compra)
                                            <div class="dash-table-row">
                                                <div>
                                                    <strong>#{{ $compra->id }}</strong>
                                                    <small class="d-block">
                                                        {{ $compra->proveedor?->nombre ?? 'Proveedor' }} -
                                                        {{ $compra->sucursal?->nombre ?? 'Sucursal' }}
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <small class="d-block">{{ $compra->fecha_compra?->format('d/m/Y') }}</small>
                                                    <span class="dash-tag {{ $compra->estado === 'pendiente' ? 'pending' : '' }}">
                                                        {{ ucfirst($compra->estado) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="dash-table-row">
                                                <small class="text-muted">Aun no hay compras registradas.</small>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endcan
                </div>
            @endcanany

            @can('ver ventas')
                <div class="row g-3 mt-3">
                    <div class="col-12">
                        <div class="card dash-panel">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Ventas &mdash; ultimos 7 dias</h5>
                                <div id="ventasChart"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-12 col-xl-4">
                        <div class="card dash-panel">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Ventas por tipo de pago</h5>
                                <div id="tipoPagoChart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-8">
                        <div class="card dash-panel">
                            <div class="card-body">
                                <h5 class="card-title">Ventas del mes</h5>
                                <div class="row mt-3">
                                    <div class="col-4">
                                        <p class="text-muted mb-1">Ventas emitidas</p>
                                        <h3 class="mb-0">{{ $stats['ventas_count'] }}</h3>
                                    </div>
                                    <div class="col-4">
                                        <p class="text-muted mb-1">Canceladas</p>
                                        <h3 class="mb-0">{{ $stats['ventas_canceladas'] }}</h3>
                                    </div>
                                    <div class="col-4">
                                        <p class="text-muted mb-1">Recaudado (mes)</p>
                                        <h3 class="mb-0">{{ number_format($stats['ventas_mes_monto'], 0, '.', ',') }}
                                            {{ $config?->divisa ?? 'USD' }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

        </section>
    </div>
    @can('ver ventas')
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var chartVentas = new ApexCharts(document.querySelector('#ventasChart'), {
                        series: [{
                            name: 'Ventas',
                            type: 'bar',
                            data: @json($ventas7Data)
                        }, {
                            name: 'Monto',
                            type: 'line',
                            data: @json($ventas7Monto)
                        }],
                        chart: {
                            height: 280,
                            toolbar: {
                                show: false
                            },
                            fontFamily: 'Space Grotesk, sans-serif'
                        },
                        colors: ['#1d4ed8', '#10b981'],
                        labels: @json($ventas7Labels),
                        xaxis: {
                            axisBorder: {
                                show: false
                            },
                            axisTicks: {
                                show: false
                            }
                        },
                        yaxis: {
                            labels: {
                                formatter: function(v) {
                                    return v < 1 ? v.toFixed(0) : v.toFixed(0);
                                }
                            }
                        },
                        stroke: {
                            width: [0, 3],
                            curve: 'smooth'
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 6,
                                columnWidth: '55%'
                            }
                        },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right'
                        }
                    });
                    chartVentas.render();

                    var tipoPagoLabels = [];
                    var tipoPagoData = [];
                    @foreach ($ventasTipoPago as $tp)
                        tipoPagoLabels.push('{{ ucfirst($tp->tipo_pago) }}');
                        tipoPagoData.push({{ $tp->total }});
                    @endforeach

                    var chartTipoPago = new ApexCharts(document.querySelector('#tipoPagoChart'), {
                        series: tipoPagoData,
                        labels: tipoPagoLabels.length ? tipoPagoLabels : ['Sin datos'],
                        chart: {
                            type: 'donut',
                            height: 260,
                            fontFamily: 'Space Grotesk, sans-serif'
                        },
                        colors: ['#1d4ed8', '#10b981', '#f59e0b', '#f43f5e', '#38bdf8'],
                        legend: {
                            position: 'bottom'
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }]
                    });
                    chartTipoPago.render();
                });
            </script>
        @endpush
    @endcan
@endsection
