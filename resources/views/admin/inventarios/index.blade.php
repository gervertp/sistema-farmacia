@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        html[data-bs-theme="dark"] .inventory-hero {
            background: radial-gradient(circle at 0% 0%, rgba(56, 189, 248, 0.1), transparent 48%),
                radial-gradient(circle at 100% 100%, rgba(37, 99, 235, 0.08), transparent 42%),
                linear-gradient(130deg, #1e293b, #0f172a);
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .inventory-hero h3,
        html[data-bs-theme="dark"] .module-title {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .hero-chip {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .inventory-stat {
            background: #1e293b;
        }

        html[data-bs-theme="dark"] .inventory-stat .value,
        html[data-bs-theme="dark"] .module-card h5 {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .module-card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .module-desc {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .module-badge {
            background: rgba(96, 165, 250, 0.15);
            color: #93c5fd;
        }

        html[data-bs-theme="dark"] .card:not(.inventory-stat):not(.module-card) {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .card-header {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .card-header h6 {
            color: #f1f5f9;
        }

        .module-grid {
            grid-template-columns: repeat(4, 1fr) !important;
        }
        @media (max-width: 767px) {
            .module-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $modulos = [
            [
                'titulo' => 'Resumen de inventario',
                'descripcion' => 'Vista consolidada de indicadores principales del inventario.',
                'icono' => 'bi bi-speedometer2',
                'ruta' => route('admin.inventarios.resumen'),
            ],
            [
                'titulo' => 'Existencias por producto',
                'descripcion' => 'Consulta de stock por producto, lote y sucursal.',
                'icono' => 'bi bi-box-seam',
                'ruta' => route('admin.inventarios.existencias'),
            ],
            [
                'titulo' => 'Movimientos',
                'descripcion' => 'Entradas, salidas y ajustes de inventario.',
                'icono' => 'bi bi-arrow-left-right',
                'ruta' => route('admin.inventarios.movimientos'),
            ],
            [
                'titulo' => 'Ajustes de inventario',
                'descripcion' => 'Entradas y salidas manuales de stock con registro de motivo.',
                'icono' => 'bi bi-tools',
                'ruta' => route('admin.inventarios.ajustes.index'),
            ],
            [
                'titulo' => 'Kardex por producto/lote',
                'descripcion' => 'Historial cronologico de movimientos y saldo.',
                'icono' => 'bi bi-journal-text',
                'ruta' => route('admin.inventarios.kardex'),
            ],
            [
                'titulo' => 'Lotes y vencimientos',
                'descripcion' => 'Control sanitario de lotes vigentes y vencidos.',
                'icono' => 'bi bi-calendar-event',
                'ruta' => route('admin.inventarios.lotesVencimiento'),
            ],

            [
                'titulo' => 'Traslados entre sucursales',
                'descripcion' => 'Transferencias de inventario entre almacenes.',
                'icono' => 'bi bi-truck',
                'ruta' => route('admin.inventarios.traslados'),
            ],

            [
                'titulo' => 'Reportes y exportaciones',
                'descripcion' => 'Descarga reportes operativos en diferentes formatos.',
                'icono' => 'bi bi-file-earmark-spreadsheet',
                'ruta' => route('admin.inventarios.reportes'),
            ],
        ];
    @endphp

    <div class="inventory-shell">
        <div class="page-heading">
            <div class="inventory-hero">
                <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                    <div>
                        <h3>Inventario</h3>
                        <p>Panel resumen del inventario y acceso a cada vista especializada.</p>
                        <div class="hero-chip-wrap">
                            <span class="hero-chip">Registros: {{ $totalItems }}</span>
                            <span class="hero-chip">Stock total: {{ number_format($totalStock, 0, '.', ',') }}</span>
                            <span class="hero-chip">Bajo minimo: {{ $totalBajoMinimo }}</span>
                            <span class="hero-chip">Por vencer: {{ $totalPorVencer }}</span>
                            <span class="hero-chip">Sin ubicacion: {{ $totalSinUbicacion }}</span>
                        </div>
                    </div>
                    <div class="text-lg-end">
                        <h6 class="mb-1 text-muted">Valorizacion global</h6>
                        <div><strong>Costo:</strong> {{ $divisa }} {{ number_format($valorCompra, 2, '.', ',') }}
                        </div>
                        <div><strong>Venta:</strong> {{ $divisa }} {{ number_format($valorVenta, 2, '.', ',') }}</div>
                        <div><strong>Margen:</strong>
                            {{ $divisa }} {{ number_format(max($valorVenta - $valorCompra, 0), 2, '.', ',') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="inventory-stat-grid">
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-blue);">
                            <i class="bi bi-boxes fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Registros</p>
                            <p class="value">{{ number_format($totalItems, 0, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-cyan);">
                            <i class="bi bi-layers fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Unidades en stock</p>
                            <p class="value">{{ number_format($totalStock, 0, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-amber);">
                            <i class="bi bi-exclamation-triangle fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Stock bajo minimo</p>
                            <p class="value">{{ number_format($totalBajoMinimo, 0, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-rose);">
                            <i class="bi bi-calendar-x fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Lotes por vencer</p>
                            <p class="value">{{ number_format($totalPorVencer, 0, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <div class="card inventory-stat">
                        <div class="card-body">
                            <div class="inventory-icon" style="background: #2563eb;">
                                <i class="bi bi-cart-check fs-5"></i>
                            </div>
                            <div>
                                <p class="label">Compras (7 d&iacute;as)</p>
                                <p class="value">{{ number_format($totalCompras7d, 0, '.', ',') }}</p>
                                <small class="text-muted">{{ $divisa }}
                                    {{ number_format($montoCompras7d, 2, '.', ',') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card inventory-stat">
                        <div class="card-body">
                            <div class="inventory-icon" style="background: #059669;">
                                <i class="bi bi-graph-up-arrow fs-5"></i>
                            </div>
                            <div>
                                <p class="label">Ventas (7 d&iacute;as)</p>
                                <p class="value">{{ number_format($totalVentas7d, 0, '.', ',') }}</p>
                                <small class="text-muted">{{ $divisa }}
                                    {{ number_format($montoVentas7d, 2, '.', ',') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card inventory-stat">
                        <div class="card-body">
                            <div class="inventory-icon" style="background: #d97706;">
                                <i class="bi bi-currency-exchange fs-5"></i>
                            </div>
                            <div>
                                <p class="label">Margen bruto 7 d&iacute;as</p>
                                <p class="value">{{ $divisa }}
                                    {{ number_format(max($montoVentas7d - $montoCompras7d, 0), 2, '.', ',') }}</p>
                                @php $margenPct = $montoCompras7d > 0 ? round(($montoVentas7d - $montoCompras7d) / $montoCompras7d * 100, 1) : 0; @endphp
                                <small class="text-muted">{{ $margenPct }}%</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card inventory-stat">
                        <div class="card-body">
                            <div class="inventory-icon" style="background: #dc2626;">
                                <i class="bi bi-boxes fs-5"></i>
                            </div>
                            <div>
                                <p class="label">Valor inventario</p>
                                <p class="value">{{ $divisa }} {{ number_format($valorVenta, 2, '.', ',') }}</p>
                                <small class="text-muted">a precio venta</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Compras vs Ventas &uacute;ltimos 7 d&iacute;as</h6>
                        </div>
                        <div class="card-body">
                            <div id="chart-compras-ventas" style="height:300px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Monto transado &uacute;ltimos 7 d&iacute;as</h6>
                        </div>
                        <div class="card-body">
                            <div id="chart-monto" style="height:300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="module-grid">
                @foreach ($modulos as $modulo)
                    <div class="card module-card">
                        <div class="card-body">
                            <div class="module-header">
                                <span class="module-badge">
                                    <i class="{{ $modulo['icono'] }}"></i>
                                </span>
                                <h5 class="module-title">{{ $modulo['titulo'] }}</h5>
                            </div>
                            <p class="module-desc">{{ $modulo['descripcion'] }}</p>
                            <div class="mt-auto">
                                <a href="{{ $modulo['ruta'] }}" class="btn btn-primary btn-sm w-100">
                                    Ver mas
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof ApexCharts === 'undefined') return;

            var dias = @json($dias->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')));
            var compras = @json($comprasChart);
            var ventas = @json($ventasChart);
            var comprasMonto = @json($comprasMonto);
            var ventasMonto = @json($ventasMonto);

            new ApexCharts(document.querySelector('#chart-compras-ventas'), {
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                        name: 'Compras',
                        data: compras
                    },
                    {
                        name: 'Ventas',
                        data: ventas
                    }
                ],
                xaxis: {
                    categories: dias
                },
                yaxis: {
                    labels: {
                        formatter: function(v) {
                            return Number(v).toLocaleString('es-BO');
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '60%'
                    }
                },
                colors: ['#2563eb', '#059669'],
                dataLabels: {
                    enabled: false
                },
                grid: {
                    borderColor: '#e2e8f0'
                },
                legend: {
                    position: 'top'
                }
            }).render();

            new ApexCharts(document.querySelector('#chart-monto'), {
                chart: {
                    type: 'line',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                        name: 'Monto compras',
                        data: comprasMonto
                    },
                    {
                        name: 'Monto ventas',
                        data: ventasMonto
                    }
                ],
                xaxis: {
                    categories: dias
                },
                yaxis: {
                    labels: {
                        formatter: function(v) {
                            return Number(v).toLocaleString('es-BO', {
                                minimumFractionDigits: 2
                            });
                        }
                    }
                },
                colors: ['#2563eb', '#059669'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5
                },
                grid: {
                    borderColor: '#e2e8f0'
                },
                legend: {
                    position: 'top'
                }
            }).render();
        });
    </script>
@endpush
