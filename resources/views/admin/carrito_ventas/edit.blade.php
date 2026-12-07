@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Editar orden de venta #{{ $venta->id }}</h3>
                    <p class="text-subtitle text-muted">Modifica los productos, cantidades o precios de la venta.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.ventas.index') }}">Ventas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Editar</li>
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
                        <h4 class="card-title mb-0">Carrito de la Venta</h4>
                        <a href="{{ route('admin.ventas.show', $venta->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Volver al Detalle
                        </a>
                    </div>
                    <div class="card-body">
                        <form id="formCarrito" method="POST" action="">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="sucursal_id" class="form-label">Sucursal <span class="text-danger">*</span></label>
                                    <select id="sucursal_id" name="sucursal_id"
                                        class="form-select form-select-lg" required>
                                        <option value="">-- Selecciona una Sucursal --</option>
                                        @foreach ($sucursales as $sucursal)
                                            <option value="{{ $sucursal->id }}"
                                                {{ (string) old('sucursal_id', $venta->sucursal_id) === (string) $sucursal->id ? 'selected' : '' }}>
                                                {{ $sucursal->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                                    <select id="cliente_id" name="cliente_id"
                                        class="form-select form-select-lg" required>
                                        <option value="">-- Selecciona un Cliente --</option>
                                        @foreach ($clientes as $cliente)
                                            <option value="{{ $cliente->id }}"
                                                {{ (string) old('cliente_id', $venta->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                                                {{ $cliente->nombres_apellidos }} - {{ $cliente->ci_nit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="tipo_pago" class="form-label">Tipo de pago</label>
                                    <select id="tipo_pago" name="tipo_pago" class="form-select form-select-lg">
                                        <option value="efectivo" {{ $venta->tipo_pago === 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                                        <option value="tarjeta" {{ $venta->tipo_pago === 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                                        <option value="transferencia" {{ $venta->tipo_pago === 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                                        <option value="mixto" {{ $venta->tipo_pago === 'mixto' ? 'selected' : '' }}>Mixto</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Seleccionar producto del inventario</label>
                                    <div class="input-group">
                                        <input type="text" id="buscarProducto" class="form-control form-control-lg"
                                            placeholder="Busca por c&oacute;digo, nombre, laboratorio, lote...">
                                        <button class="btn btn-outline-secondary" type="button" id="btnBuscar">
                                            <i class="bi bi-search"></i> Buscar
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="table-responsive" style="min-height: auto;">
                                        <table id="tablaProductos" class="table table-hover table-sm mb-0">
                                            <thead class="table-light" style="position: sticky; top: 0;">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Codigo</th>
                                                    <th>Nombre Comercial</th>
                                                    <th>Lote</th>
                                                    <th>Stock</th>
                                                    <th>P. Venta</th>
                                                    <th>Acci&oacute;n</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($inventarios as $inventario)
                                                    <tr class="producto-row"
                                                        data-search="{{ strtolower(
                                                            ($inventario->producto->codigo_producto ?? '') . ' ' .
                                                            ($inventario->producto->nombre_comercial ?? '') . ' ' .
                                                            ($inventario->producto->nombre_generico ?? '') . ' ' .
                                                            ($inventario->producto->laboratorio->nombre ?? '') . ' ' .
                                                            ($inventario->lote->numero_lote ?? '')
                                                        ) }}">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $inventario->producto->codigo_producto ?? 'N/A' }}</td>
                                                        <td>{{ $inventario->producto->nombre_comercial ?? 'N/A' }}</td>
                                                        <td>{{ $inventario->lote->numero_lote ?? 'N/A' }}</td>
                                                        <td>{{ $inventario->stock_actual }}</td>
                                                        <td>{{ number_format((float) $inventario->precio_venta_unidad, 2) }}</td>
                                                        <td>
                                                            @if ($inventario->stock_actual > 0)
                                                                <button type="button" class="btn btn-success btn-sm btn-agregar"
                                                                    data-inventario-id="{{ $inventario->id }}"
                                                                    data-producto-nombre="{{ $inventario->producto->nombre_comercial ?? 'Producto' }}"
                                                                    data-precio-venta="{{ $inventario->precio_venta_unidad }}">
                                                                    <i class="bi bi-cart-plus"></i>
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="7" class="text-center text-muted py-3">Sin inventario disponible.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">Productos seleccionados</h5>
                            <div class="table-responsive">
                                <table id="tablaCarrito" class="table table-bordered table-sm mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 5%;">#</th>
                                            <th style="width: 30%;">Producto</th>
                                            <th style="width: 15%;">Precio Venta</th>
                                            <th style="width: 15%;">Cantidad</th>
                                            <th style="width: 15%;">Subtotal</th>
                                            <th style="width: 10%;">Acci&oacute;n</th>
                                        </tr>
                                    </thead>
                                    <tbody id="carritoBody">
                                        <tr id="filaVacia" style="display: none;">
                                            <td colspan="6" class="text-center text-muted py-3">No hay productos en el carrito.</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">TOTAL:</td>
                                            <td class="text-end fw-bold" id="totalCarrito">0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12 mb-3">
                                    <label for="notas" class="form-label">Notas</label>
                                    <textarea id="notas" name="notas" class="form-control" rows="2" maxlength="1000">{{ old('notas', $venta->notas) }}</textarea>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 d-flex gap-2 justify-content-end">
                                    <button type="button" class="btn btn-secondary btn-lg" onclick="limpiarCarrito()">
                                        <i class="bi bi-trash"></i> Limpiar
                                    </button>
                                    <button type="submit" id="btnConfirmar" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle"></i> Actualizar Venta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
        .form-control-lg, .form-select-lg { font-size: 1rem; }
        .btn-lg { padding: 0.75rem 1.5rem; font-size: 1rem; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        #tablaProductos { max-height: 400px; overflow-y: auto; }
        #tablaCarrito .cantidad-input { width: 80px; text-align: center; }
        #tablaCarrito .precio-input { width: 100px; text-align: right; }
    </style>
@endpush

@push('scripts')
    <script>
        let carrito = [];
        let contador = 0;

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('btnBuscar').addEventListener('click', filtrarProductos);
            document.getElementById('buscarProducto').addEventListener('keyup', function(e) {
                if (e.key === 'Enter') filtrarProductos();
            });

            document.querySelectorAll('.btn-agregar').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const inventarioId = parseInt(this.dataset.inventarioId);
                    const productoNombre = this.dataset.productoNombre;
                    const precioVenta = parseFloat(this.dataset.precioVenta);
                    agregarAlCarrito(inventarioId, productoNombre, precioVenta);
                });
            });

            @if (!empty($carritoInicial))
                @foreach ($carritoInicial as $item)
                    carrito.push({
                        id: {{ $item['id'] }},
                        inventario_id: {{ $item['inventario_id'] }},
                        producto_nombre: '{{ addslashes($item['producto_nombre']) }}',
                        precio_venta: {{ $item['precio_venta'] }},
                        cantidad: {{ $item['cantidad'] }},
                        subtotal: {{ $item['subtotal'] }}
                    });
                @endforeach
                renderCarrito();
            @endif

            document.getElementById('formCarrito').addEventListener('submit', function(e) {
                e.preventDefault();

                if (carrito.length === 0) {
                    Swal.fire('Error', 'El carrito está vacío', 'error');
                    return;
                }

                const btn = document.getElementById('btnConfirmar');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';

                const formData = new FormData();
                formData.append('sucursal_id', document.getElementById('sucursal_id').value);
                formData.append('cliente_id', document.getElementById('cliente_id').value);
                formData.append('tipo_pago', document.getElementById('tipo_pago').value);
                formData.append('notas', document.getElementById('notas').value);
                formData.append('carrito', JSON.stringify(carrito));

                fetch('{{ route('admin.carrito_ventas.update', $venta->id) }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Éxito', data.message, 'success').then(() => {
                            window.location.href = data.redirect || '{{ route('admin.ventas.index') }}';
                        });
                    } else {
                        Swal.fire('Error', data.message || 'Error al actualizar la venta', 'error');
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-check-circle"></i> Actualizar Venta';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Error de conexión', 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-circle"></i> Actualizar Venta';
                });
            });
        });

        function filtrarProductos() {
            const texto = document.getElementById('buscarProducto').value.trim().toLowerCase();
            document.querySelectorAll('.producto-row').forEach(function(row) {
                row.style.display = texto === '' || (row.getAttribute('data-search') || '').includes(texto) ? '' : 'none';
            });
        }

        function agregarAlCarrito(inventarioId, productoNombre, precioVenta) {
            if (carrito.some(i => i.inventario_id === inventarioId)) {
                Swal.fire('Aviso', 'Este producto ya está en el carrito', 'warning');
                return;
            }

            contador++;
            carrito.push({
                id: 'tmp_' + Date.now(),
                inventario_id: inventarioId,
                producto_nombre: productoNombre,
                precio_venta: precioVenta,
                cantidad: 1,
                subtotal: precioVenta
            });
            renderCarrito();
        }

        function renderCarrito() {
            const tbody = document.getElementById('carritoBody');
            const filaVacia = document.getElementById('filaVacia');
            let total = 0;

            tbody.querySelectorAll('.item-carrito').forEach(function(el) { el.remove(); });

            if (carrito.length === 0) {
                filaVacia.style.display = '';
                document.getElementById('totalCarrito').textContent = '0.00';
                return;
            }

            filaVacia.style.display = 'none';

            carrito.forEach(function(item, index) {
                const tr = document.createElement('tr');
                tr.className = 'item-carrito';
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${item.producto_nombre}</td>
                    <td><input type="number" class="form-control form-control-sm precio-input" step="0.01" min="0"
                        value="${item.precio_venta}" onchange="actualizarPrecio(${index}, this.value)"></td>
                    <td><input type="number" class="form-control form-control-sm cantidad-input" min="1"
                        value="${item.cantidad}" onchange="actualizarCantidad(${index}, this.value)"></td>
                    <td class="text-end fw-bold">${item.subtotal.toFixed(2)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarDelCarrito(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
                total += item.subtotal;
            });

            document.getElementById('totalCarrito').textContent = total.toFixed(2);
        }

        function actualizarPrecio(index, value) {
            const precio = parseFloat(value) || 0;
            carrito[index].precio_venta = precio;
            carrito[index].subtotal = precio * (carrito[index].cantidad || 1);
            renderCarrito();
        }

        function actualizarCantidad(index, value) {
            const cantidad = parseInt(value) || 0;
            carrito[index].cantidad = cantidad;
            carrito[index].subtotal = (carrito[index].precio_venta || 0) * cantidad;
            renderCarrito();
        }

        function eliminarDelCarrito(index) {
            carrito.splice(index, 1);
            renderCarrito();
        }

        function limpiarCarrito() {
            if (carrito.length === 0) return;
            Swal.fire({
                title: '¿Limpiar carrito?',
                text: 'Se eliminarán todos los productos',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, limpiar',
                cancelButtonText: 'Cancelar'
            }).then(function(result) {
                if (result.isConfirmed) {
                    carrito = [];
                    contador = 0;
                    renderCarrito();
                }
            });
        }
    </script>
@endpush
