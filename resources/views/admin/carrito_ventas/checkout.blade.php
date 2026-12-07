@extends('layouts.admin')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        .select2-container--bootstrap-5 .select2-selection--single {
            height: calc(3rem + 2px);
            padding: 0.5rem 1rem;
            font-size: 1.25rem;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 2rem;
        }
        .input-group .select2-container--bootstrap-5 {
            flex: 1 1 auto;
            width: 1% !important;
        }

        html[data-bs-theme="dark"] .table-light {
            --bs-table-bg: #0f172a !important;
            --bs-table-color: #f1f5f9 !important;
        }

        html[data-bs-theme="dark"] #tablaCarritoCheckout thead,
        html[data-bs-theme="dark"] #tablaCarritoCheckout tfoot {
            background-color: #0f172a !important;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3) !important;
        }

        html[data-bs-theme="dark"] #tablaCarritoCheckout thead th,
        html[data-bs-theme="dark"] #tablaCarritoCheckout tfoot th {
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.15) !important;
        }

        html[data-bs-theme="dark"] #tablaCarritoCheckout tbody td {
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.1) !important;
        }

        html[data-bs-theme="dark"] #tablaCarritoCheckout tbody td {
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .card-header h5,
        html[data-bs-theme="dark"] .card-header h4 {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .card-header {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .table-hover tbody tr:hover {
            background-color: rgba(148, 163, 184, 0.08) !important;
        }
    </style>
@endpush

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Confirmar Venta</h3>
                    <p class="text-subtitle text-muted">Revisa los productos y completa los datos de la venta.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.carrito_ventas.create') }}">Carrito de Ventas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Confirmar</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Resumen del Carrito</h4>
                        <a href="{{ route('admin.carrito_ventas.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Volver a productos
                        </a>
                    </div>
                    <div class="card-body">
                        <form id="formCheckout" method="POST" action="{{ route('admin.carrito_ventas.store') }}">
                            @csrf

                            <div class="table-responsive">
                                <table id="tablaCheckout" class="table table-hover table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>C&oacute;digo / Barra</th>
                                            <th>Nombre Comercial</th>
                                            <th>Nombre Gen&eacute;rico</th>
                                            <th>Concentraci&oacute;n</th>
                                            <th>Laboratorio</th>
                                            <th>Forma / Present.</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-end">P. Unitario</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($items as $item)
                                            @php
                                                $inv = $item->inventario;
                                                $p = $inv?->producto;
                                                $conc = ($p->concentracion ?? '') . ($p->unidad_medida ? ' ' . $p->unidad_medida : '');
                                                $formaPresent = ($p->formaFarmaceutica?->nombre ?? '-') . ' / ' . ($p->presentacion?->nombre ?? '-');
                                            @endphp
                                            <tr>
                                                <td><small class="text-muted">{{ $loop->iteration }}</small></td>
                                                <td><small><span class="badge bg-info" style="font-size:0.7rem;">{{ $p->codigo_producto ?? '' }}</span>@if ($p->codigo_barra)<br><small class="text-muted">{{ $p->codigo_barra }}</small>@endif</small></td>
                                                <td><small><strong>{{ $p->nombre_comercial ?? '' }}</strong></small></td>
                                                <td><small class="text-muted">{{ $p->nombre_generico ?? '-' }}</small></td>
                                                <td><small>{{ $conc ?: '-' }}</small></td>
                                                <td><small>{{ $p->laboratorio?->nombre ?? '-' }}</small></td>
                                                <td><small>{{ $formaPresent }}</small></td>
                                                <td class="text-center"><small class="cantidad-text">{{ $item->cantidad }}</small>
                                                    <input type="hidden" class="inventario-id-hidden" value="{{ $item->inventario_id }}">
                                                    <input type="hidden" class="precio-venta-hidden" value="{{ $inv->precio_venta_unidad ?? 0 }}">
                                                </td>
                                                <td class="text-end"><small>{{ $ajuste->divisa ?? 'Bs.' }} {{ number_format((float) ($inv->precio_venta_unidad ?? 0), 2, '.', ',') }}</small></td>
                                                <td class="text-end fw-bold"><small>{{ $ajuste->divisa ?? 'Bs.' }} <span class="subtotal-item" data-item-id="{{ $item->id }}">{{ number_format((float) ($item->cantidad * ($inv->precio_venta_unidad ?? 0)), 2, '.', ',') }}</span></small></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center text-muted py-4">
                                                    <i class="bi bi-inbox"></i> No hay productos en el carrito.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="8"></td>
                                            <td class="text-end fw-bold">Total:</td>
                                            <td class="text-end fw-bold">{{ $ajuste->divisa ?? 'Bs.' }} <span id="totalVenta">0.00</span></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cliente_id" class="form-label">Cliente</label>
                                    <div class="input-group">
                                        <select id="cliente_id" name="cliente_id" class="form-select form-select-lg">
                                            <option value="">-- Sin cliente / Buscar --</option>
                                        </select>
                                        <button type="button" class="btn btn-outline-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createClienteModal" title="Nuevo cliente">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="tipo_pago" class="form-label">Tipo de pago <span class="text-danger">*</span></label>
                                    <select id="tipo_pago" name="tipo_pago" class="form-select form-select-lg" required>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="transferencia">Transferencia</option>
                                        <option value="mixto">Mixto</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="monto_recibido" class="form-label">Monto recibido</label>
                                    <input type="number" id="monto_recibido" name="monto_recibido" class="form-control form-control-lg"
                                        placeholder="0.00" min="0" step="0.01">
                                    <small class="text-muted">Cambio: <strong><span id="cambioCalculado">0.00</span></strong></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="notas" class="form-label">Notas</label>
                                    <textarea id="notas" name="notas" class="form-control" rows="2" maxlength="1000">{{ old('notas') }}</textarea>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.carrito_ventas.create') }}" class="btn btn-secondary btn-lg">
                                        <i class="bi bi-arrow-left"></i> Volver
                                    </a>
                                    <button type="submit" id="btnConfirmar" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle"></i> Confirmar Venta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createClienteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" style="color:white">Nuevo Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formCreateCliente" action="{{ route('admin.clientes.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="create-ci-nit" class="form-label">CI/NIT <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <input type="text" name="ci_nit" id="create-ci-nit" class="form-control" placeholder="Documento del cliente" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create-nombres-apellidos" class="form-label">Nombres y apellidos <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-lines-fill"></i></span>
                                    <input type="text" name="nombres_apellidos" id="create-nombres-apellidos" class="form-control" placeholder="Nombre completo del cliente" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create-telefono" class="form-label">Telefono</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" name="telefono" id="create-telefono" class="form-control" placeholder="Telefono de contacto">
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create-email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="email" name="email" id="create-email" class="form-control" placeholder="correo@dominio.com">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" id="btnGuardarCliente" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            recalcularTotal();

            $('#cliente_id').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: '-- Busca por nombre o documento --',
                allowClear: true,
                ajax: {
                    url: '{{ route('admin.clientes.select2') }}',
                    dataType: 'json',
                    delay: 300,
                    data: function (params) {
                        return { q: params.term || '' };
                    },
                    processResults: function (data) {
                        return { results: data.results };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });

            document.getElementById('monto_recibido').addEventListener('input', calcularCambio);

            document.getElementById('formCheckout').addEventListener('submit', function(e) {
                e.preventDefault();

                const btn = document.getElementById('btnConfirmar');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';

                const items = [];
                document.querySelectorAll('#tablaCheckout tbody tr').forEach(function(fila) {
                    const hiddenInvId = fila.querySelector('.inventario-id-hidden');
                    const hiddenPrecio = fila.querySelector('.precio-venta-hidden');
                    const cantidad = parseInt(fila.querySelector('.cantidad-text')?.textContent) || 0;
                    const inventarioId = hiddenInvId ? parseInt(hiddenInvId.value) : 0;
                    const precioVenta = hiddenPrecio ? parseFloat(hiddenPrecio.value) : 0;
                    if (inventarioId > 0) {
                        items.push({ inventario_id: inventarioId, cantidad: cantidad, precio_venta: precioVenta });
                    }
                });

                const formData = new FormData();
                formData.append('sucursal_id', '');
                formData.append('cliente_id', document.getElementById('cliente_id').value);
                formData.append('tipo_pago', document.getElementById('tipo_pago').value);
                formData.append('notas', document.getElementById('notas').value);
                formData.append('carrito', JSON.stringify(items));

                fetch('{{ route('admin.carrito_ventas.store') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                })
                .then(response => response.text().then(text => { try { return { status: response.status, data: JSON.parse(text) }; } catch (e) { throw new Error('Respuesta inválida: ' + text.substring(0, 200)); } }))
                .then(({ status, data }) => {
                    if (data.success) {
                        Swal.fire('Éxito', data.message, 'success').then(() => {
                            window.location.href = data.redirect || '{{ route('admin.ventas.index') }}';
                        });
                    } else {
                        const msg = data.errors ? Object.values(data.errors).flat().join('<br>') : (data.message || 'Error al guardar');
                        Swal.fire('Error', msg, 'error');
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar Venta';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Error: ' + error.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-circle"></i> Confirmar Venta';
                });
            });
        });

        document.getElementById('formCreateCliente').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarCliente');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';

            const formData = new FormData(this);
            fetch('{{ route('admin.clientes.store') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            })
            .then(response => {
                return response.text().then(text => {
                    try {
                        const data = JSON.parse(text);
                        return { status: response.status, data };
                    } catch (e) {
                        throw new Error('Respuesta inválida del servidor: ' + text.substring(0, 200));
                    }
                });
            })
            .then(({ status, data }) => {
                if (status === 200 || status === 201) {
                    const option = new Option(data.text || data.cliente.nombres_apellidos + ' - ' + data.cliente.ci_nit, data.cliente.id, true, true);
                    $('#cliente_id').append(option).trigger('change');
                    const modalEl = document.getElementById('createClienteModal');
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();
                    this.reset();
                    Swal.fire('Éxito', 'Cliente creado correctamente', 'success');
                } else {
                    const errores = data.errors ? Object.values(data.errors).flat().join('<br>') : data.message;
                    Swal.fire('Error', errores || 'Error al crear cliente', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Error: ' + error.message, 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'Guardar';
            });
        });

        function recalcularTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal-item').forEach(function(el) {
                total += parseFloat(el.textContent.replace(/[^0-9.,]/g, '').replace(',', '')) || 0;
            });
            document.getElementById('totalVenta').textContent = total.toFixed(2);
            calcularCambio();
        }

        function calcularCambio() {
            const total = parseFloat(document.getElementById('totalVenta').textContent) || 0;
            const recibido = parseFloat(document.getElementById('monto_recibido').value) || 0;
            const cambio = Math.max(0, recibido - total);
            document.getElementById('cambioCalculado').textContent = cambio.toFixed(2);
        }
    </script>
@endpush