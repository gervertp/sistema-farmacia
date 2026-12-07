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

        html[data-bs-theme="dark"] .border {
            border-color: rgba(148, 163, 184, 0.2) !important;
        }
    </style>
@endpush

@section('content')
    <div class="page-heading">
        <h3>Nuevo ajuste de inventario</h3>
        <p class="text-muted">Registra una entrada o salida manual de stock.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.inventarios.ajustes.store') }}" id="ajusteForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Tipo de ajuste <span class="text-danger">*</span></label>
                            <select name="tipo" id="ajusteTipo" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="entrada" {{ old('tipo') == 'entrada' ? 'selected' : '' }}>Entrada (+)
                                </option>
                                <option value="salida" {{ old('tipo') == 'salida' ? 'selected' : '' }}>Salida (-)</option>
                            </select>
                        </div>

                        <div class="col-12" id="prodWrap" style="display:none;">
                            <label class="form-label">Producto <span class="text-danger">*</span></label>
                            <select name="producto_id" id="prodSelect" class="form-select">
                                <option value="">Buscar producto...</option>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('producto_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nombre_comercial }}
                                        @if ($p->concentracion || $p->unidad_medida)
                                            ({{ trim($p->concentracion . ' ' . $p->unidad_medida) }})
                                        @endif
                                        | Cód: {{ $p->codigo_producto }}
                                        @if ($p->codigo_barra)
                                            | Barra: {{ $p->codigo_barra }}
                                        @endif
                                        @if ($p->nombre_generico)
                                            | {{ $p->nombre_generico }}
                                        @endif
                                        @if ($p->laboratorio)
                                            | {{ $p->laboratorio->nombre }}
                                        @endif
                                        @if ($p->categoria)
                                            | {{ $p->categoria->nombre }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="invWrap">
                            <label class="form-label">Producto / Lote / Sucursal <span class="text-danger">*</span></label>
                            <select name="inventario_id" id="invSelect" class="form-select">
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
                                    <option value="{{ $inv->id }}" data-vencimiento="{{ $dias ?? '' }}"
                                        {{ old('inventario_id') == $inv->id ? 'selected' : '' }}>
                                        {{ $p?->nombre_comercial ?? '—' }}
                                        @if ($p && ($p->concentracion || $p->unidad_medida))
                                            ({{ trim($p->concentracion . ' ' . $p->unidad_medida) }})
                                        @endif
                                        @if ($p?->codigo_barra)
                                            | Barra: {{ $p->codigo_barra }}
                                        @endif
                                        | Lote: {{ $l?->numero_lote ?? '—' }}
                                        @if ($vence)
                                            | Vence: {{ $vence->format('d/m/Y') }}
                                            @if ($dias !== null)
                                                @if ($dias < 0)
                                                    (Vencido hace {{ abs($dias) }} d)
                                                @elseif ($dias == 0)
                                                    (Vence hoy)
                                                @else
                                                    ({{ $dias }} d)
                                                @endif
                                            @endif
                                        @endif
                                        | {{ $inv->sucursal?->nombre ?? '—' }}
                                        | Stock: {{ $inv->stock_actual }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" id="sucWrap" style="display:none;">
                            <label class="form-label">Sucursal <span class="text-danger">*</span></label>
                            <select name="sucursal_id" class="form-select">
                                <option value="">Seleccione...</option>
                                @foreach ($sucursales as $s)
                                    <option value="{{ $s->id }}"
                                        {{ old('sucursal_id') == $s->id ? 'selected' : '' }}>{{ $s->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" id="ubiWrap" style="display:none;">
                            <label class="form-label">Ubicación física</label>
                            <select name="ubicacion_fisica_id" id="ubiSelect" class="form-select">
                                <option value="">Seleccione...</option>
                                @foreach ($ubicaciones as $u)
                                    <option value="{{ $u->id }}" data-sucursal="{{ $u->sucursal_id }}"
                                        {{ old('ubicacion_fisica_id') == $u->id ? 'selected' : '' }}>{{ $u->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="loteWrap" style="display:none;">
                            <div class="border rounded p-3">
                                <small class="text-muted fw-semibold d-block mb-2">Nuevo lote y precios</small>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small mb-0">Proveedor <span
                                                class="text-danger">*</span></label>
                                        <select name="proveedor_id" class="form-select">
                                            <option value="">Seleccione...</option>
                                            @foreach ($proveedores as $prov)
                                                <option value="{{ $prov->id }}"
                                                    {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>
                                                    {{ $prov->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-0">Número de lote <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="nuevo_numero_lote" class="form-control"
                                            placeholder="Número de lote" value="{{ old('nuevo_numero_lote') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-0">Fecha vencimiento <span
                                                class="text-danger">*</span></label>
                                        <input type="date" name="nueva_fecha_vencimiento" class="form-control"
                                            value="{{ old('nueva_fecha_vencimiento') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-0">Fecha fabricación</label>
                                        <input type="date" name="nueva_fecha_fabricacion" class="form-control"
                                            value="{{ old('nueva_fecha_fabricacion') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-0">Precio compra</label>
                                        <input type="number" name="precio_compra" class="form-control" step="0.01"
                                            min="0" value="{{ old('precio_compra', '0') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-0">Precio venta</label>
                                        <input type="number" name="precio_venta" class="form-control" step="0.01"
                                            min="0" value="{{ old('precio_venta', '0') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-0">Stock mínimo</label>
                                        <input type="number" name="stock_minimo" class="form-control" min="0"
                                            value="{{ old('stock_minimo', '0') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-0">Stock máximo</label>
                                        <input type="number" name="stock_maximo" class="form-control" min="0"
                                            value="{{ old('stock_maximo', '9999') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" class="form-control" min="1"
                                value="{{ old('cantidad') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Motivo <span class="text-danger">*</span></label>
                            <textarea name="motivo" class="form-control" rows="3" maxlength="500" required>{{ old('motivo') }}</textarea>
                            <small class="text-muted">Ej: error de conteo, producto vencido, devolución, reposición,
                                etc.</small>
                        </div>

                        <div class="col-12">
                            <hr>
                            <div class="d-flex gap-2">
                                <button type="button" id="btnGuardar" class="btn btn-primary"><i
                                        class="bi bi-check-lg me-1"></i>Guardar ajuste</button>
                                <a href="{{ route('admin.inventarios.ajustes.index') }}"
                                    class="btn btn-outline-secondary">Cancelar</a>
                            </div>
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
                $('#prodSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar producto...',
                    width: '100%'
                });
                $('#invSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar producto, lote o sucursal...',
                    width: '100%',
                    templateResult: function(option) {
                        if (!option.id) return option.text;
                        var dias = $(option.element).data('vencimiento');
                        var bg = '';
                        if (dias !== undefined && dias !== '' && dias !== null) {
                            dias = parseInt(dias);
                            if (dias < 0) bg = 'rgba(220,53,69,0.15)';
                            else if (dias <= 30) bg = 'rgba(255,193,7,0.15)';
                        }
                        if (bg) {
                            return $('<span style="background:' + bg +
                                ';display:block;padding:2px 6px;margin:-2px -6px;border-radius:4px">' +
                                option.text + '</span>');
                        }
                        return option.text;
                    }
                });
            } catch (e) {
                console.error('Select2 init error:', e);
            }

            var tipo = document.getElementById('ajusteTipo');
            var sucSelect = document.querySelector('[name="sucursal_id"]');
            var ubiSelect = document.getElementById('ubiSelect');
            var allUbiOptions = [];
            for (var i = 0; i < ubiSelect.options.length; i++) allUbiOptions.push(ubiSelect.options[i].cloneNode(
                true));

            var prodSelect = document.getElementById('prodSelect');
            var invSelect = document.getElementById('invSelect');
            var form = document.getElementById('ajusteForm');
            var btnGuardar = document.getElementById('btnGuardar');

            function toggle() {
                var e = tipo.value === 'entrada';
                document.getElementById('prodWrap').style.display = e ? '' : 'none';
                document.getElementById('invWrap').style.display = e ? 'none' : '';
                document.getElementById('loteWrap').style.display = e ? '' : 'none';
                document.getElementById('sucWrap').style.display = e ? '' : 'none';
                document.getElementById('ubiWrap').style.display = e ? '' : 'none';

                if (e) {
                    prodSelect.setAttribute('required', 'required');
                    prodSelect.disabled = false;
                    invSelect.removeAttribute('required');
                    invSelect.disabled = true;
                    invSelect.value = '';
                    try {
                        $('#invSelect').val(null).trigger('change');
                    } catch (ex) {}

                    document.querySelectorAll(
                        '[name="nuevo_numero_lote"], [name="nueva_fecha_vencimiento"], [name="sucursal_id"], [name="proveedor_id"]'
                        ).forEach(function(el) {
                        el.setAttribute('required', 'required');
                        el.disabled = false;
                    });
                } else {
                    prodSelect.removeAttribute('required');
                    prodSelect.disabled = true;
                    invSelect.setAttribute('required', 'required');
                    invSelect.disabled = false;
                    prodSelect.value = '';
                    try {
                        $('#prodSelect').val(null).trigger('change');
                    } catch (ex) {}

                    document.querySelectorAll(
                        '[name="nuevo_numero_lote"], [name="nueva_fecha_vencimiento"], [name="sucursal_id"], [name="proveedor_id"]'
                        ).forEach(function(el) {
                        el.removeAttribute('required');
                        el.disabled = true;
                    });
                }
                if (e && sucSelect.value) sucSelect.dispatchEvent(new Event('change'));
            }

            function guardar() {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                btnGuardar.disabled = true;
                btnGuardar.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Guardando...';

                try {
                    var formData = new FormData(form);
                    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                        document.querySelector('input[name="_token"]')?.value;

                    fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                        .then(function(response) {
                            if (response.ok) {
                                return response.json().then(function(data) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Ajuste registrado',
                                        text: data.message ||
                                            'Ajuste de inventario registrado correctamente.',
                                        confirmButtonText: 'Continuar',
                                        allowOutsideClick: false
                                    }).then(function() {
                                        window.location.href =
                                            '{{ route('admin.inventarios.ajustes.index') }}';
                                    });
                                }).catch(function() {
                                    window.location.href =
                                        '{{ route('admin.inventarios.ajustes.index') }}';
                                });
                            } else if (response.status === 422) {
                                return response.json().then(function(data) {
                                    var errores = [];
                                    for (var campo in data.errors) {
                                        errores.push('<li>' + data.errors[campo].join('<br>') +
                                        '</li>');
                                    }
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error de validación',
                                        html: '<ul style="text-align:left">' + errores.join(
                                            '') + '</ul>',
                                        confirmButtonText: 'Entendido'
                                    });
                                    btnGuardar.disabled = false;
                                    btnGuardar.innerHTML =
                                        '<i class="bi bi-check-lg me-1"></i>Guardar ajuste';
                                });
                            } else {
                                return response.text().then(function(text) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error ' + response.status,
                                        html: '<pre style="text-align:left;max-height:300px;overflow:auto;font-size:11px">' +
                                            text.substring(0, 1000) + '</pre>',
                                        confirmButtonText: 'Entendido'
                                    });
                                    btnGuardar.disabled = false;
                                    btnGuardar.innerHTML =
                                        '<i class="bi bi-check-lg me-1"></i>Guardar ajuste';
                                });
                            }
                        })
                        .catch(function(error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error de conexión',
                                text: error.message || 'No se pudo conectar al servidor.',
                                confirmButtonText: 'Entendido'
                            });
                            btnGuardar.disabled = false;
                            btnGuardar.innerHTML = '<i class="bi bi-check-lg me-1"></i>Guardar ajuste';
                        });
                } catch (ex) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error inesperado',
                        text: ex.message || 'Ocurrió un error al procesar el formulario.',
                        confirmButtonText: 'Entendido'
                    });
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="bi bi-check-lg me-1"></i>Guardar ajuste';
                }
            }

            btnGuardar.addEventListener('click', guardar);
            form.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    guardar();
                }
            });

            tipo.addEventListener('change', toggle);
            sucSelect.addEventListener('change', function() {
                var sid = this.value;
                ubiSelect.innerHTML = '';
                var no = document.createElement('option');
                no.value = '';
                no.textContent = 'Seleccione...';
                ubiSelect.appendChild(no);
                for (var j = 0; j < allUbiOptions.length; j++) {
                    if (allUbiOptions[j].value === '') continue;
                    if (!sid || allUbiOptions[j].getAttribute('data-sucursal') === sid)
                        ubiSelect.appendChild(allUbiOptions[j].cloneNode(true));
                }
            });

            @if (old('tipo') === 'entrada')
                tipo.value = 'entrada';
                toggle();
                @if (old('sucursal_id'))
                    sucSelect.dispatchEvent(new Event('change'));
                @endif
            @elseif (old('tipo') === 'salida')
                tipo.value = 'salida';
                toggle();
            @else
                toggle();
            @endif
        });
    </script>
@endpush
