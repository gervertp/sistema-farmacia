@extends('layouts.admin')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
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

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection {
            background-color: #0f172a !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            color: #e2e8f0 !important;
        }

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-dropdown {
            background-color: #1e293b !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-dropdown .select2-search__field {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-results__option {
            color: #e2e8f0 !important;
        }

        html[data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: #2563eb !important;
        }

        .table-kardex thead th {
            background: #0f172a;
            color: #e2e8f0;
            font-size: 12px;
        }

        .kardex-entrada {
            color: #22c55e;
            font-weight: 600;
        }

        .kardex-salida {
            color: #ef4444;
            font-weight: 600;
        }

        .kardex-saldo-neg {
            color: #ef4444;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Kardex por producto / lote</h3>
        <p class="text-muted">Historial cronológico de movimientos y saldo.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.inventarios.kardex') }}" id="kardexForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-12">
                            <div class="btn-group mb-2" role="group">
                                <input type="radio" class="btn-check" name="modo" id="modoProducto" value="producto" autocomplete="off"
                                    {{ $modo !== 'lote' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm" for="modoProducto"><i class="bi bi-box me-1"></i>Por producto</label>
                                <input type="radio" class="btn-check" name="modo" id="modoLote" value="lote" autocomplete="off"
                                    {{ $modo === 'lote' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm" for="modoLote"><i class="bi bi-tag me-1"></i>Por lote</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-4" id="wrapProducto">
                            <label class="form-label">Producto <span class="text-danger">*</span></label>
                            <select name="producto_id" id="productoSelect" class="form-select">
                                <option value="">Buscar producto...</option>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}" {{ $productoId == $p->id ? 'selected' : '' }}>
                                        {{ $p->nombre_comercial }}
                                        @if ($p->concentracion || $p->unidad_medida)
                                            ({{ trim($p->concentracion . ' ' . $p->unidad_medida) }})
                                        @endif
                                        | Cód: {{ $p->codigo_producto }}
                                        @if ($p->codigo_barra) | Barra: {{ $p->codigo_barra }} @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4" id="wrapLote" style="display:none;">
                            <label class="form-label">Lote <span class="text-danger">*</span></label>
                            <select name="lote_id" id="loteSelect" class="form-select">
                                <option value="">Buscar lote...</option>
                                @foreach ($lotesTodos as $l)
                                    <option value="{{ $l->id }}" {{ $loteId == $l->id ? 'selected' : '' }}>
                                        {{ $l->numero_lote }}
                                        @if ($l->fecha_vencimiento)
                                            | Vence: {{ \Carbon\Carbon::parse($l->fecha_vencimiento)->format('d/m/Y') }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-2">
                            <label class="form-label">Sucursal</label>
                            <select name="sucursal_id" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($sucursales as $s)
                                    <option value="{{ $s->id }}" {{ $sucursalId == $s->id ? 'selected' : '' }}>
                                        {{ $s->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-1">
                            <label class="form-label">Desde</label>
                            <input type="date" name="fecha_desde" class="form-control" value="{{ $fechaDesde }}">
                        </div>
                        <div class="col-6 col-md-1">
                            <label class="form-label">Hasta</label>
                            <input type="date" name="fecha_hasta" class="form-control" value="{{ $fechaHasta }}">
                        </div>
                        <div class="col-6 col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Consultar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if (($productoId || $loteId) && $movimientos->count() > 0)
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        @if ($loteId)
                            @php $loteSel = $lotesTodos->firstWhere('id', $loteId); @endphp
                            @if ($loteSel)
                                Lote: {{ $loteSel->numero_lote }}
                                | {{ $loteSel->producto?->nombre_comercial ?? '—' }}
                                @if ($loteSel->fecha_vencimiento)
                                    <small class="text-muted">(Vence: {{ \Carbon\Carbon::parse($loteSel->fecha_vencimiento)->format('d/m/Y') }})</small>
                                @endif
                            @endif
                        @else
                            {{ $productoSeleccionado?->nombre_comercial ?? 'Producto #' . $productoId }}
                            @if ($productoSeleccionado?->concentracion || $productoSeleccionado?->unidad_medida)
                                <small class="text-muted">({{ trim(($productoSeleccionado->concentracion ?? '') . ' ' . ($productoSeleccionado->unidad_medida ?? '')) }})</small>
                            @endif
                        @endif
                    </h5>
                    <small class="text-muted">{{ $movimientos->count() }} movimientos</small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-kardex table-striped mb-0">
                            <thead>
                                <tr>
                                    <th style="width:110px">Fecha</th>
                                    <th style="width:130px">Tipo</th>
                                    <th>Documento</th>
                                    <th>Lote</th>
                                    <th>Sucursal</th>
                                    <th class="text-end" style="width:85px">Entrada</th>
                                    <th class="text-end" style="width:85px">Salida</th>
                                    <th class="text-end" style="width:85px">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $saldoAcum = 0; @endphp
                                @foreach ($movimientos as $m)
                                    @php $saldoAcum += (int) $m->entrada - (int) $m->salida; @endphp
                                    <tr>
                                        <td><small>{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y H:i') }}</small></td>
                                        <td>
                                            @if (str_contains($m->tipo_movimiento, 'Compra'))
                                                <span class="badge bg-success">{{ $m->tipo_movimiento }}</span>
                                            @elseif (str_contains($m->tipo_movimiento, 'Venta'))
                                                <span class="badge bg-info text-dark">{{ $m->tipo_movimiento }}</span>
                                            @else
                                                @if (str_contains($m->tipo_movimiento, 'entrada'))
                                                    <span
                                                        class="badge bg-warning text-dark">{{ $m->tipo_movimiento }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $m->tipo_movimiento }}</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $m->documento }}</td>
                                        <td>{{ $m->lote }}</td>
                                        <td>{{ $m->sucursal }}</td>
                                        <td class="text-end">
                                            @if ($m->entrada > 0)
                                                <span class="kardex-entrada">+{{ number_format($m->entrada, 0) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if ($m->salida > 0)
                                                <span class="kardex-salida">-{{ number_format($m->salida, 0) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end {{ $saldoAcum < 0 ? 'kardex-saldo-neg' : '' }}">
                                            <strong>{{ number_format($saldoAcum, 0) }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-secondary">
                                    <th colspan="5">Totales</th>
                                    <th class="text-end">{{ number_format($movimientos->sum('entrada'), 0) }}</th>
                                    <th class="text-end">{{ number_format($movimientos->sum('salida'), 0) }}</th>
                                    <th class="text-end">{{ number_format($saldoAcum, 0) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @elseif (($productoId || $loteId) && $movimientos->count() === 0)
            <div class="card">
                <div class="card-body text-center text-muted py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No se encontraron movimientos para este producto con los filtros seleccionados.
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            try {
                $('#productoSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar producto...',
                    width: '100%'
                });
                $('#loteSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar lote...',
                    width: '100%'
                });
            } catch(e) { console.error('Select2 init error:', e); }

            var modoProducto = document.getElementById('modoProducto');
            var modoLote = document.getElementById('modoLote');
            var wrapProducto = document.getElementById('wrapProducto');
            var wrapLote = document.getElementById('wrapLote');

            function cambiarModo() {
                if (modoLote.checked) {
                    wrapProducto.style.display = 'none';
                    wrapLote.style.display = '';
                    document.getElementById('productoSelect').removeAttribute('required');
                    document.getElementById('loteSelect').setAttribute('required', 'required');
                } else {
                    wrapProducto.style.display = '';
                    wrapLote.style.display = 'none';
                    document.getElementById('productoSelect').setAttribute('required', 'required');
                    document.getElementById('loteSelect').removeAttribute('required');
                }
            }

            modoProducto.addEventListener('change', cambiarModo);
            modoLote.addEventListener('change', cambiarModo);
            cambiarModo();
        });
    </script>
@endpush
