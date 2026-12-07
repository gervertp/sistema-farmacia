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

        html[data-bs-theme="dark"] .input-group-text {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        .stat-card {
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card .stat-icon {
            font-size: 2rem;
        }

        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-lotes thead th {
            background: #0f172a;
            color: #e2e8f0;
            font-size: 12px;
            white-space: nowrap;
        }

        .table-lotes tbody tr.row-vencido {
            background: rgba(220, 53, 69, 0.08) !important;
        }

        .table-lotes tbody tr.row-por-vencer {
            background: rgba(255, 193, 7, 0.06) !important;
        }

        html[data-bs-theme="dark"] .table-lotes tbody tr.row-vencido {
            background: rgba(220, 53, 69, 0.12) !important;
        }

        html[data-bs-theme="dark"] .table-lotes tbody tr.row-por-vencer {
            background: rgba(255, 193, 7, 0.10) !important;
        }

        .badge-vencido {
            background: #dc3545;
            color: #fff;
        }

        .badge-por-vencer {
            background: #ffc107;
            color: #000;
        }

        .badge-vigente {
            background: #198754;
            color: #fff;
        }

        .nav-pills .nav-link {
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 13px;
        }

        .nav-pills .nav-link.active {
            font-weight: 600;
        }

        html[data-bs-theme="dark"] .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }

        html[data-bs-theme="dark"] .pagination .page-item.disabled .page-link {
            background: #0f172a;
            color: #64748b;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Lotes y vencimientos</h3>
        <p class="text-muted">Control sanitario de lotes vigentes y vencidos.</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-danger border-opacity-25">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon text-danger"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    <div>
                        <div class="stat-value text-danger">{{ $totalVencidos }}</div>
                        <div class="stat-label text-muted">Lotes vencidos</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-warning border-opacity-25">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon text-warning"><i class="bi bi-clock-fill"></i></div>
                    <div>
                        <div class="stat-value text-warning">{{ $totalPorVencer }}</div>
                        <div class="stat-label text-muted">Por vencer (30 d)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-success border-opacity-25">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon text-success"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <div class="stat-value text-success">{{ $totalVigentes }}</div>
                        <div class="stat-label text-muted">Lotes vigentes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <ul class="nav nav-pills mb-0" id="estadoTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $estado === 'todos' ? 'active' : '' }}"
                            href="{{ route('admin.inventarios.lotesVencimiento', array_merge(request()->except('estado', 'page'), ['estado' => 'todos'])) }}">Todos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $estado === 'vigentes' ? 'active' : '' }}"
                            href="{{ route('admin.inventarios.lotesVencimiento', array_merge(request()->except('estado', 'page'), ['estado' => 'vigentes'])) }}">Vigentes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $estado === 'por_vencer_30' ? 'active' : '' }}"
                            href="{{ route('admin.inventarios.lotesVencimiento', array_merge(request()->except('estado', 'page'), ['estado' => 'por_vencer_30'])) }}">Por
                            vencer 30 d</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $estado === 'vencidos' ? 'active' : '' }}"
                            href="{{ route('admin.inventarios.lotesVencimiento', array_merge(request()->except('estado', 'page'), ['estado' => 'vencidos'])) }}">Vencidos</a>
                    </li>
                </ul>
                <form method="GET" action="{{ route('admin.inventarios.lotesVencimiento') }}" class="d-flex gap-2">
                    <input type="hidden" name="estado" value="{{ $estado }}">
                    <select name="sucursal_id" class="form-select form-select-sm" style="width:160px"
                        onchange="this.form.submit()">
                        <option value="">Todas las sucursales</option>
                        @foreach ($sucursales as $s)
                            <option value="{{ $s->id }}" {{ $sucursalId == $s->id ? 'selected' : '' }}>
                                {{ $s->nombre }}</option>
                        @endforeach
                    </select>
                    <div class="input-group input-group-sm" style="width:220px">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Lote o producto..."
                            value="{{ $search }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-lotes table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Lote</th>
                                <th>Producto</th>
                                <th>Sucursal</th>
                                <th class="text-end" style="width:80px">Stock</th>
                                <th style="width:110px">Vencimiento</th>
                                <th style="width:100px">Días</th>
                                <th style="width:100px">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $now = \Carbon\Carbon::now()->startOfDay(); @endphp
                            @forelse ($registros as $inv)
                                @php
                                    $lote = $inv->lote;
                                    $prod = $inv->producto;
                                    $vence = $lote?->fecha_vencimiento
                                        ? \Carbon\Carbon::parse($lote->fecha_vencimiento)->endOfDay()
                                        : null;
                                    $dias = $vence ? (int) round($now->diffInDays($vence, false)) : null;
                                    if ($dias !== null) {
                                        $rowClass = $dias < 0 ? 'row-vencido' : ($dias <= 30 ? 'row-por-vencer' : '');
                                        $estadoBadge = $dias < 0 ? 'vencido' : ($dias <= 30 ? 'por_vencer' : 'vigente');
                                        $diasTexto =
                                            $dias < 0
                                                ? abs($dias) . ' d vencido'
                                                : ($dias == 0
                                                    ? 'Vence hoy'
                                                    : $dias . ' d');
                                    } else {
                                        $rowClass = '';
                                        $estadoBadge = 'sin_fecha';
                                        $diasTexto = '—';
                                    }
                                @endphp
                                <tr class="{{ $rowClass }}">
                                    <td>{{ $registros->firstItem() + $loop->index }}</td>
                                    <td><strong>{{ $lote?->numero_lote ?? '—' }}</strong></td>
                                    <td>
                                        <strong>{{ $prod?->nombre_comercial ?? '—' }}</strong>
                                        @if ($prod)
                                            @php $pres = trim(($prod->concentracion ?? '') . ' ' . ($prod->unidad_medida ?? '')); @endphp
                                            @if ($pres)
                                                <small class="text-muted"> &mdash; {{ $pres }}</small>
                                            @endif
                                            <small class="text-muted d-block">
                                                Cód: {{ $prod->codigo_producto }}
                                                @if ($prod->codigo_barra)
                                                    &nbsp;|&nbsp; <i class="bi bi-upc-scan"></i> {{ $prod->codigo_barra }}
                                                @endif
                                            </small>
                                            @if ($prod->nombre_generico)
                                                <small class="text-muted d-block">{{ $prod->nombre_generico }}</small>
                                            @endif
                                            @if ($prod->laboratorio)
                                                <small class="text-muted d-block"><i class="bi bi-building"></i>
                                                    {{ $prod->laboratorio->nombre }}</small>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        {{ $inv->sucursal?->nombre ?? '—' }}
                                        @if ($inv->ubicacionFisica)
                                            <small class="text-muted d-block"><i class="bi bi-geo-alt"></i>
                                                {{ $inv->ubicacionFisica->nombre }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end"><strong>{{ number_format($inv->stock_actual, 0) }}</strong></td>
                                    <td>{{ $vence?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $diasTexto }}</td>
                                    <td>
                                        @if ($estadoBadge === 'vencido')
                                            <span class="badge badge-vencido">Vencido</span>
                                        @elseif ($estadoBadge === 'por_vencer')
                                            <span class="badge badge-por-vencer">Por vencer</span>
                                        @elseif ($estadoBadge === 'vigente')
                                            <span class="badge badge-vigente">Vigente</span>
                                        @else
                                            <span class="badge bg-secondary">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No se encontraron lotes con los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($registros->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">Mostrando {{ $registros->firstItem() }}–{{ $registros->lastItem() }} de
                            {{ $registros->total() }} lotes</small>
                        {{ $registros->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
