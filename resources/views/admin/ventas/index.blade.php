@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .venta-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        html[data-bs-theme="dark"] .venta-shell .card:not(.inventory-stat) {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15) !important;
        }

        html[data-bs-theme="dark"] .venta-shell .inventory-stat {
            background: #1e293b;
        }

        html[data-bs-theme="dark"] .venta-shell .inventory-stat .value {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .venta-shell .inventory-stat .label {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .venta-shell .card-body h6 {
            color: #f1f5f9 !important;
        }

        html[data-bs-theme="dark"] .venta-shell .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .table thead th {
            color: #f1f5f9;
            background-color: #0f172a;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3);
        }

        html[data-bs-theme="dark"] .venta-shell .table td {
            border-color: rgba(148, 163, 184, 0.1);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .table tbody tr:hover {
            --bs-table-hover-bg: rgba(148, 163, 184, 0.05);
        }

        html[data-bs-theme="dark"] .venta-shell .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        html[data-bs-theme="dark"] .venta-shell .pagination .page-item.disabled .page-link {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.1);
            color: #64748b;
        }

        html[data-bs-theme="dark"] .venta-shell .btn-outline-secondary {
            border-color: rgba(148, 163, 184, 0.3);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .btn-outline-secondary:hover {
            background: rgba(148, 163, 184, 0.1);
            border-color: rgba(148, 163, 184, 0.5);
        }

        html[data-bs-theme="dark"] .venta-shell .badge.bg-light {
            background: rgba(148, 163, 184, 0.15) !important;
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .form-control,
        html[data-bs-theme="dark"] .venta-shell .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .form-control:focus,
        html[data-bs-theme="dark"] .venta-shell .form-select:focus {
            background: #0f172a;
            border-color: #2563eb;
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .venta-shell .input-group-text {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.2);
            color: #94a3b8;
        }
    </style>
@endpush

@section('content')
    <div class="venta-shell">
        <div class="page-heading">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3>Ventas realizadas</h3>
                @can('ver formulario crear venta')
                <a href="{{ route('admin.carrito_ventas.create') }}" class="btn btn-primary btn-sm shadow-sm @if(!$tieneArqueoAbierto) disabled @endif">
                    <i class="bi bi-plus-circle me-1 align-middle"></i>
                    Nueva venta
                </a>
                @endcan
            </div>
        </div>

        @if (!$tieneArqueoAbierto)
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span class="flex-grow-1">No hay ningún turno (arqueo) abierto en ninguna sucursal. Debe abrir un turno antes de registrar ventas.</span>
                <a href="{{ route('admin.arqueos.index') }}" class="btn btn-info btn-sm">
                    <i class="bi bi-cash-coin"></i> Abrir turno
                </a>
            </div>
        @endif

        <section class="section">
            <div class="inventory-stat-grid">
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-blue);">
                            <i class="bi bi-cart-check fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Ventas hoy</p>
                            <p class="value">{{ $stats['ventas_hoy'] }}</p>
                            <p class="label" style="margin-top:0.2rem;">
                                {{ $ajuste->divisa }}{{ number_format($stats['total_hoy'], 2, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-emerald);">
                            <i class="bi bi-calendar-check fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Ventas del mes</p>
                            <p class="value">{{ $stats['ventas_mes'] }}</p>
                            <p class="label" style="margin-top:0.2rem;">
                                {{ $ajuste->divisa }}{{ number_format($stats['total_mes'], 2, '.', ',') }}</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-cyan);">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Total recaudado</p>
                            <p class="value">{{ $ajuste->divisa }}{{ number_format($stats['total_general'], 2, '.', ',') }}
                            </p>
                            <p class="label" style="margin-top:0.2rem;">Todas las ventas emitidas</p>
                        </div>
                    </div>
                </div>
                <div class="card inventory-stat">
                    <div class="card-body">
                        <div class="inventory-icon" style="background: var(--inv-rose);">
                            <i class="bi bi-x-circle fs-5"></i>
                        </div>
                        <div>
                            <p class="label">Canceladas</p>
                            <p class="value">{{ $stats['canceladas'] }}</p>
                            <p class="label" style="margin-top:0.2rem;">Ventas canceladas</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm" style="border-radius:1.1rem;border:1px solid rgba(148,163,184,0.3);">
                        <div class="card-body">
                            <h6 class="mb-3 fw-bold" style="color:var(--inv-ink);">Ventas de los &uacute;ltimos 7 d&iacute;as</h6>
                            <div id="chartVentasDiarias"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm" style="border-radius:1.1rem;border:1px solid rgba(148,163,184,0.3);">
                        <div class="card-body">
                            <h6 class="mb-3 fw-bold" style="color:var(--inv-ink);">Tipo de pago</h6>
                            <div id="chartTipoPago"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                                <h4 class="card-title mb-0">Listado de ventas</h4>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.ventas.exportar') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-file-earmark-excel"></i> Exportar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row g-2 mb-3">
                                <div class="col-12 col-md-4">
                                    <input type="text" name="search" class="form-control form-control-sm"
                                        placeholder="Buscar por ID, cliente, sucursal, usuario..."
                                        value="{{ request('search') }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <select name="estado" class="form-select form-select-sm">
                                        <option value="">Todos los estados</option>
                                        <option value="emitida" @selected(request('estado') === 'emitida')>Emitida</option>
                                        <option value="cancelada" @selected(request('estado') === 'cancelada')>Cancelada</option>
                                        <option value="devuelta" @selected(request('estado') === 'devuelta')>Devuelta</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        placeholder="Desde" value="{{ request('fecha_desde') }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        placeholder="Hasta" value="{{ request('fecha_hasta') }}">
                                </div>
                                <div class="col-6 col-md-2 d-flex gap-1">
                                    <button type="submit" class="btn btn-sm btn-primary flex-fill">
                                        <i class="bi bi-search"></i> Buscar
                                    </button>
                                    <a href="{{ route('admin.ventas.index') }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i>
                                    </a>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">#</th>
                                            <th>Sucursal</th>
                                            <th>Cliente</th>
                                            <th>Usuario</th>
                                            <th>Fecha</th>
                                            <th>Tipo pago</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th style="width: 130px;">Acci&oacute;n</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($ventas as $venta)
                                            <tr>
                                                <td>{{ $ventas->firstItem() + $loop->index }}</td>
                                                <td>{{ $venta->sucursal->nombre }}</td>
                                                <td>{{ $venta->cliente->nombres_apellidos ?? 'Sin cliente' }}</td>
                                                <td>{{ $venta->usuario->name }}</td>
                                                <td>{{ $venta->fecha_venta->format('d/m/Y') }}</td>
                                                <td>{{ ucfirst($venta->tipo_pago) }}</td>
                                                <td>{{ $ajuste->divisa }}
                                                    {{ number_format((float) $venta->total_venta, 2, '.', ',') }}</td>
                                                <td>
                                                    @php
                                                        $badge = match ($venta->estado) {
                                                            'emitida' => 'bg-success',
                                                            'cancelada' => 'bg-danger',
                                                            'devuelta' => 'bg-info',
                                                            default => 'bg-secondary',
                                                        };
                                                    @endphp
                                                    <span
                                                        class="badge {{ $badge }}">{{ ucfirst($venta->estado) }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        @can('ver detalle venta')
                                                        <a href="{{ route('admin.ventas.show', $venta->id) }}"
                                                            class="btn btn-sm btn-info" title="Ver">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        @endcan
                                                        @if ($venta->estado === 'emitida')
                                                            @can('imprimir venta')
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                title="Imprimir normal"
                                                                onclick="verPDF('{{ route('admin.ventas.imprimir', $venta->id) }}')">
                                                                <i class="bi bi-file-earmark-pdf"></i>
                                                            </button>
                                                            @endcan
                                                            @can('imprimir venta')
                                                            <button type="button" class="btn btn-sm btn-warning"
                                                                title="Imprimir ticket"
                                                                onclick="verPDF('{{ route('admin.ventas.imprimir-ticket', $venta->id) }}')">
                                                                <i class="bi bi-receipt"></i>
                                                            </button>
                                                            @endcan
                                                            @can('cancelar venta')
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#modalCancelar{{ $venta->id }}"
                                                                title="Cancelar">
                                                                <i class="bi bi-x-circle"></i>
                                                            </button>
                                                            @endcan
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-4">No hay ventas
                                                    registradas.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($ventas->count() > 0)
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                                    <small class="text-muted">
                                        Mostrando {{ $ventas->firstItem() }} a {{ $ventas->lastItem() }} de
                                        {{ $ventas->total() }} registros
                                    </small>
                                    <div>{{ $ventas->links('vendor.pagination.bootstrap-5-no-summary') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @foreach ($ventas as $venta)
        @if ($venta->estado === 'emitida')
            <div class="modal fade" id="modalCancelar{{ $venta->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('admin.ventas.cancel', $venta->id) }}">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Cancelar Venta #{{ $venta->id }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-0">¿Estás seguro de cancelar esta venta de
                                    <strong>{{ $ajuste->divisa }}{{ number_format((float) $venta->total_venta, 2, '.', ',') }}</strong>?
                                </p>
                                <p class="text-muted small mb-0 mt-2">Se devolverá el stock al inventario y se revertirá
                                    el ingreso del arqueo. Esta acción no se puede deshacer.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Volver</button>
                                <button type="submit" class="btn btn-danger">Sí, cancelar venta</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <div class="modal fade" id="modalPDF" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:95%;height:95%;">
            <div class="modal-content" style="height:95vh;">
                <div class="modal-header py-2">
                    <h5 class="modal-title">Vista previa</h5>
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-primary" onclick="imprimirPDF()">
                            <i class="bi bi-printer"></i> Imprimir
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
                <div class="modal-body p-0" style="height:calc(100% - 50px);">
                    <iframe id="iframePDF" src="" style="width:100%;height:100%;border:none;"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let pdfUrl = '';

        function verPDF(url) {
            pdfUrl = url;
            var iframe = document.getElementById('iframePDF');
            var modalEl = document.getElementById('modalPDF');
            var esTicket = url.indexOf('ticket') !== -1;
            if (esTicket) {
                modalEl.querySelector('.modal-dialog').style.maxWidth = '400px';
                iframe.style.width = '100%';
                iframe.style.margin = '0';
                iframe.style.display = '';
            } else {
                modalEl.querySelector('.modal-dialog').style.maxWidth = '95%';
                iframe.style.width = '100%';
                iframe.style.margin = '0';
                iframe.style.display = '';
            }
            iframe.src = url;
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }

        function imprimirPDF() {
            var iframe = document.getElementById('iframePDF');
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var dias = @json($dias);
            var ventasDiarias = @json($ventasDiarias);
            var tipoPago = @json($tipoPago);

            if (document.getElementById('chartVentasDiarias')) {
                var optionsDiarias = {
                    chart: { type: 'bar', height: 200, toolbar: { show: false } },
                    series: [{ name: 'Ventas ({{ $ajuste->divisa }})', data: ventasDiarias }],
                    xaxis: { categories: dias, labels: { style: { fontSize: '11px' } } },
                    yaxis: { labels: { formatter: function(v) { return '{{ $ajuste->divisa }}' + v.toFixed(0); } } },
                    colors: ['#2563eb'],
                    plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' } },
                    grid: { borderColor: '#e2e8f0' },
                    tooltip: { y: { formatter: function(v) { return '{{ $ajuste->divisa }}' + v.toFixed(2); } } },
                    dataLabels: { enabled: false }
                };
                new ApexCharts(document.getElementById('chartVentasDiarias'), optionsDiarias).render();
            }

            if (document.getElementById('chartTipoPago')) {
                var labels = Object.keys(tipoPago).map(function(k) { return k.charAt(0).toUpperCase() + k.slice(1); });
                var values = Object.values(tipoPago).map(Number);
                var optionsPago = {
                    chart: { type: 'donut', height: 200 },
                    series: values,
                    labels: labels,
                    colors: ['#2563eb', '#059669', '#d97706', '#e11d48', '#0891b2'],
                    legend: { position: 'bottom', fontSize: '12px' },
                    dataLabels: { enabled: false },
                    plotOptions: { pie: { donut: { size: '60%' } } },
                    tooltip: { y: { formatter: function(v) { return v + ' ventas'; } } }
                };
                new ApexCharts(document.getElementById('chartTipoPago'), optionsPago).render();
            }
        });
    </script>
@endpush
