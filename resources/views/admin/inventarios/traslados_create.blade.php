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
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Nuevo traslado</h3>
        <p class="text-muted">Transferir inventario de una sucursal a otra.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.inventarios.traslados.store') }}" id="trasladoForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Producto / Lote a trasladar (origen) <span
                                    class="text-danger">*</span></label>
                            <select name="inventario_origen_id" id="invSelect" class="form-select">
                                <option value="">Buscar inventario...</option>
                                @php $hoy = now()->startOfDay(); @endphp
                                @foreach ($inventarios as $inv)
                                    @php
                                        $p = $inv->producto;
                                        $l = $inv->lote;
                                        $vence = $l?->fecha_vencimiento
                                            ? \Carbon\Carbon::parse($l->fecha_vencimiento)->endOfDay()
                                            : null;
                                        $dias = $vence ? (int) round($hoy->diffInDays($vence, false)) : null;
                                    @endphp
                                    <option value="{{ $inv->id }}" data-sucursal="{{ $inv->sucursal_id }}"
                                        data-stock="{{ $inv->stock_actual }}" data-vencimiento="{{ $dias ?? '' }}"
                                        {{ old('inventario_origen_id') == $inv->id ? 'selected' : '' }}>
                                        {{ $p?->nombre_comercial ?? '—' }}
                                        @if ($p && ($p->concentracion || $p->unidad_medida))
                                            ({{ trim($p->concentracion . ' ' . $p->unidad_medida) }})
                                        @endif
                                        @if ($p?->codigo_barra)
                                            | Barra: {{ $p->codigo_barra }}
                                        @endif
                                        | Lote: {{ $l?->numero_lote ?? '—' }}
                                        | {{ $inv->sucursal?->nombre ?? '—' }}
                                        | Stock: {{ $inv->stock_actual }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted mt-1 d-block" id="stockInfo"></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sucursal destino <span class="text-danger">*</span></label>
                            <select name="sucursal_destino_id" id="destinoSelect" class="form-select">
                                <option value="">Seleccione...</option>
                                @foreach ($sucursales as $s)
                                    <option value="{{ $s->id }}"
                                        {{ old('sucursal_destino_id') == $s->id ? 'selected' : '' }}>{{ $s->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" class="form-control" min="1"
                                value="{{ old('cantidad') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Motivo</label>
                            <textarea name="motivo" class="form-control" rows="2" maxlength="500">{{ old('motivo') }}</textarea>
                        </div>

                        <div class="col-12">
                            <hr>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-truck me-1"></i>Registrar
                                traslado</button>
                            <a href="{{ route('admin.inventarios.traslados') }}"
                                class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            try {
                $('#invSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar producto, lote o sucursal...',
                    width: '100%'
                });
            } catch (e) {
                console.error(e);
            }

            var invSelect = document.getElementById('invSelect');
            var stockInfo = document.getElementById('stockInfo');
            var destinoSelect = document.getElementById('destinoSelect');

            function actualizarInfo() {
                var selected = invSelect.options[invSelect.selectedIndex];
                if (selected && selected.value) {
                    var stock = selected.getAttribute('data-stock');
                    var suc = selected.getAttribute('data-sucursal');
                    stockInfo.textContent = 'Stock disponible en origen: ' + stock + ' unidades';
                    if (destinoSelect) {
                        for (var i = 0; i < destinoSelect.options.length; i++) {
                            destinoSelect.options[i].disabled = (destinoSelect.options[i].value === suc);
                        }
                    }
                } else {
                    stockInfo.textContent = '';
                }
            }

            $('#invSelect').on('change', actualizar);
            actualizarInfo();
        });
    </script>
@endpush
