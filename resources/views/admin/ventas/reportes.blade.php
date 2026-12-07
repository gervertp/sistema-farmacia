@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .venta-shell {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        .report-card {
            border-radius: 1.1rem;
            border: 1px solid rgba(148, 163, 184, 0.3);
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.08);
            height: 100%;
        }

        .report-card .card-body {
            display: flex;
            flex-direction: column;
        }

        .report-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')
    <div class="venta-shell">
        <div class="page-heading">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3>Reportes de Ventas</h3>
            </div>
        </div>

        <section class="section">
            <div class="module-grid">
                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(37,99,235,0.12);color:var(--inv-blue);">
                                <i class="bi bi-calendar-range"></i>
                            </span>
                            <h5 class="module-title">Ventas por d&iacute;a</h5>
                        </div>
                        <p class="module-desc">Total de ventas agrupadas por d&iacute;a en un rango de fechas.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="diario">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(5,150,105,0.12);color:var(--inv-emerald);">
                                <i class="bi bi-people"></i>
                            </span>
                            <h5 class="module-title">Ventas por cliente</h5>
                        </div>
                        <p class="module-desc">Listado de ventas filtrado por un cliente espec&iacute;fico.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="cliente">
                            <div class="mb-2">
                                <select name="cliente_id" class="form-select form-select-sm" required>
                                    <option value="">Seleccionar cliente...</option>
                                    @foreach (\App\Models\Cliente::orderBy('nombres_apellidos')->get() as $c)
                                        <option value="{{ $c->id }}">{{ $c->nombres_apellidos }} -
                                            {{ $c->ci_nit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(8,145,178,0.12);color:var(--inv-cyan);">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            <h5 class="module-title">Ventas por producto</h5>
                        </div>
                        <p class="module-desc">Productos vendidos en un per&iacute;odo, con cantidades y totales.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="producto">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(217,119,6,0.12);color:var(--inv-amber);">
                                <i class="bi bi-geo-alt"></i>
                            </span>
                            <h5 class="module-title">Ventas por sucursal</h5>
                        </div>
                        <p class="module-desc">Ventas agrupadas por sucursal en un rango de fechas.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="sucursal">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(225,29,72,0.12);color:var(--inv-rose);">
                                <i class="bi bi-credit-card"></i>
                            </span>
                            <h5 class="module-title">Ventas por tipo de pago</h5>
                        </div>
                        <p class="module-desc">Distribuci&oacute;n de ventas seg&uacute;n el m&eacute;todo de pago.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="tipo_pago">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(37,99,235,0.12);color:var(--inv-blue);">
                                <i class="bi bi-graph-up-arrow"></i>
                            </span>
                            <h5 class="module-title">Productos m&aacute;s vendidos</h5>
                        </div>
                        <p class="module-desc">Ranking de los 20 productos con mayor cantidad de ventas.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="top_productos">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card module-card report-card">
                    <div class="card-body">
                        <div class="module-header">
                            <span class="module-badge" style="background:rgba(5,150,105,0.12);color:var(--inv-emerald);">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                            </span>
                            <h5 class="module-title">Reporte general</h5>
                        </div>
                        <p class="module-desc">Todas las ventas emitidas, con filtros de fechas.</p>
                        <form method="GET" action="{{ route('admin.ventas.reporte') }}" class="mt-auto">
                            <input type="hidden" name="tipo" value="general">
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                        value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                        value="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-primary flex-fill"><i
                                        class="bi bi-eye"></i> Ver</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
