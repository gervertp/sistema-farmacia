@extends('layouts.admin')

@push('styles')
    <style>
        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .form-label {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        .report-table thead th {
            background: #0f172a;
            color: #e2e8f0;
            font-size: 12px;
            white-space: nowrap;
        }

        .report-table tbody td {
            font-size: 13px;
        }

        .nav-pills .nav-link {
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 13px;
        }

        .nav-pills .nav-link.active {
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Reportes y exportaciones</h3>
            @if ($registros && $registros->count() > 0)
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.inventarios.reportes', array_merge(request()->except('export', 'page'), ['export' => 'csv'])) }}"
                        class="btn btn-success btn-sm" title="CSV">
                        <i class="bi bi-download me-1"></i>CSV
                    </a>
                    <a href="{{ route('admin.inventarios.reportes', array_merge(request()->except('export', 'page'), ['export' => 'xlsx'])) }}"
                        class="btn btn-outline-success btn-sm" title="Excel">
                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                    </a>
                    <a href="{{ route('admin.inventarios.reportes', array_merge(request()->except('export', 'page'), ['export' => 'pdf'])) }}"
                        class="btn btn-outline-danger btn-sm" title="PDF">
                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                    </a>
                </div>
            @endif
        </div>
        <p class="text-muted">Descarga reportes operativos en diferentes formatos.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <form method="GET" action="{{ route('admin.inventarios.reportes') }}" class="row g-2 align-items-end">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-2">
                            <li class="nav-item">
                                <a class="nav-link {{ $tipo === 'stock' ? 'active' : '' }}"
                                    href="{{ route('admin.inventarios.reportes', array_merge(request()->except('tipo', 'page'), ['tipo' => 'stock'])) }}"><i
                                        class="bi bi-boxes me-1"></i>Stock actual</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tipo === 'movimientos' ? 'active' : '' }}"
                                    href="{{ route('admin.inventarios.reportes', array_merge(request()->except('tipo', 'page'), ['tipo' => 'movimientos'])) }}"><i
                                        class="bi bi-arrow-left-right me-1"></i>Movimientos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $tipo === 'vencimientos' ? 'active' : '' }}"
                                    href="{{ route('admin.inventarios.reportes', array_merge(request()->except('tipo', 'page'), ['tipo' => 'vencimientos'])) }}"><i
                                        class="bi bi-calendar-x me-1"></i>Vencimientos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <select name="sucursal_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Todas las sucursales</option>
                            @foreach ($sucursales as $s)
                                <option value="{{ $s->id }}" {{ $sucursalId == $s->id ? 'selected' : '' }}>
                                    {{ $s->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if ($tipo === 'movimientos')
                        <div class="col-md-2">
                            <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                value="{{ $fechaDesde }}" placeholder="Desde" onchange="this.form.submit()">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                value="{{ $fechaHasta }}" placeholder="Hasta" onchange="this.form.submit()">
                        </div>
                    @endif
                    <input type="hidden" name="tipo" value="{{ $tipo }}">
                </form>
            </div>
            <div class="card-body p-0">
                @if ($registros && $registros->count() > 0)
                    <div class="table-responsive">
                        <table class="table report-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th style="width:50px">#</th>
                                    @foreach ($columnas as $col)
                                        <th>{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($registros as $i => $row)
                                    <tr>
                                        <td>{{ $registros->firstItem() + $i }}</td>
                                        @foreach ((array) $row as $cell)
                                            <td>{{ $cell }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($registros->hasPages())
                        <div class="card-footer">
                            {{ $registros->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No se encontraron datos con los filtros seleccionados.
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
