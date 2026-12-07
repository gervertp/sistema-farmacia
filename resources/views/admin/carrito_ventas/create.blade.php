@extends('layouts.admin')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Carrito de Ventas</h3>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.ventas.index') }}">Ventas</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Nueva Venta</li>
                        </ol>
                    </nav>
                </div>
            </div>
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

    <div class="page-content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Agregar Productos a la Venta</h4>
                    </div>
                    <div class="card-body">
                        <form id="formCarrito" method="POST" action="">
                            @csrf

                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Buscar Producto</label>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <select id="filtroSucursal" class="form-select form-select-lg">
                                                <option value="">Todas las sucursales</option>
                                                @foreach ($sucursales as $sucursal)
                                                    <option value="{{ $sucursal->id }}"
                                                        {{ $sucursal->id == $sucursalUsuarioId ? 'selected' : '' }}>
                                                        {{ $sucursal->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <input type="text" id="buscarProducto"
                                                    class="form-control form-control-lg"
                                                    placeholder="Busca por c&oacute;digo, nombre, laboratorio, categor&iacute;a, forma, presentaci&oacute;n, lote...">
                                                <button class="btn btn-outline-secondary" type="button" id="btnBuscar">
                                                    <i class="bi bi-search"></i> Buscar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="table-responsive" style="min-height: auto;">
                                        <table id="tablaProductos" class="table table-hover table-striped table-sm mb-0">
                                            <thead class="table-light" style="position: sticky; top: 0;">
                                                <tr>
                                                    <th>#</th>
                                                    <th>C&oacute;digo / Barra</th>
                                                    <th>Nombre Comercial</th>
                                                    <th>Nombre Gen&eacute;rico</th>
                                                    <th>Concentraci&oacute;n</th>
                                                    <th>Laboratorio</th>
                                                    <th>Categor&iacute;a</th>
                                                    <th>Acci&oacute;n Terap.</th>
                                                    <th>Receta</th>
                                                    <th>Forma / Present.</th>
                                                    <th>P. Venta</th>
                                                    <th>Stock</th>
                                                    <th>Sucursal / Ubicaci&oacute;n</th>
                                                    <th>Vencimiento</th>
                                                    <th>D&iacute;as</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productosBody">
                                                @foreach ($inventarios as $inventario)
                                                    @php
                                                        $p = $inventario->producto;
                                                         $diasVencerRow = $inventario->lote?->fecha_vencimiento
                                                            ? (int) \Carbon\Carbon::now()->diffInDays(
                                                                $inventario->lote->fecha_vencimiento,
                                                                false,
                                                            )
                                                            : null;
                                                        $rowClass = '';
                                                        if ($diasVencerRow !== null) {
                                                            if ($diasVencerRow < 0) {
                                                                $rowClass = 'row-expired';
                                                            } elseif ($diasVencerRow <= 30) {
                                                                $rowClass = 'row-expiring';
                                                            }
                                                        }
                                                        if ((int) $inventario->stock_actual < 1) {
                                                            $rowClass = $rowClass ? $rowClass . ' row-no-stock' : 'row-no-stock';
                                                        }
                                                    @endphp
                                                    <tr class="producto-row {{ $rowClass }}"
                                                        data-id="{{ $inventario->id }}"
                                                        data-sucursal="{{ $inventario->sucursal_id }}"
                                                        data-codigo="{{ $p->codigo_producto ?? '' }}"
                                                        data-codigo-barra="{{ $p->codigo_barra ?? '' }}"
                                                        data-nombre-comercial="{{ $p->nombre_comercial ?? '' }}"
                                                        data-nombre-generico="{{ $p->nombre_generico ?? '' }}"
                                                        data-laboratorio="{{ $p->laboratorio ? $p->laboratorio->nombre : 'N/A' }}"
                                                        data-categoria="{{ $p->categoria ? $p->categoria->nombre : 'N/A' }}"
                                                        data-forma-farmaceutica="{{ $p->formaFarmaceutica ? $p->formaFarmaceutica->nombre : 'N/A' }}"
                                                        data-presentacion="{{ $p->presentacion ? $p->presentacion->nombre : 'N/A' }}"
                                                        data-concentracion="{{ $p->concentracion ?? '' }}"
                                                        data-unidad-medida="{{ $p->unidad_medida ?? '' }}"
                                                        data-accion-terapeutica="{{ $p->accion_terapeutica ?? '' }}"
                                                        data-usa-receta="{{ $p->usa_receta ? '1' : '0' }}"
                                                        data-sucursal-nombre="{{ $inventario->sucursal?->nombre ?? '' }}"
                                                        data-ubicacion="{{ $inventario->ubicacionFisica?->nombre ?? '' }}"
                                                        data-lote="{{ $inventario->lote ? $inventario->lote->numero_lote : 'N/A' }}"
                                                        data-vencimiento="{{ $inventario->lote && $inventario->lote->fecha_vencimiento ? $inventario->lote->fecha_vencimiento->format('d/m/Y') : 'N/A' }}"
                                                        data-stock="{{ $inventario->stock_actual }}"
                                                        data-precio-venta="{{ $inventario->precio_venta_unidad }}">
                                                        <td><small class="text-muted">{{ $loop->iteration }}</small></td>
                                                        <td><small><span class="badge bg-info"
                                                                    style="font-size:0.7rem;">{{ $p->codigo_producto ?? '' }}</span>
                                                                @if ($p->codigo_barra)
                                                                    <br><small
                                                                        class="text-muted">{{ $p->codigo_barra }}</small>
                                                                @endif
                                                            </small></td>
                                                        <td><small><strong>{{ $p->nombre_comercial ?? '' }}</strong></small>
                                                        </td>
                                                        <td><small
                                                                class="text-muted">{{ $p->nombre_generico ?? '-' }}</small>
                                                        </td>
                                                        <td><small>{{ $p->concentracion ?? '-' }}{{ $p->unidad_medida ? ' ' . $p->unidad_medida : '' }}</small>
                                                        </td>
                                                        <td><small>{{ $p->laboratorio ? $p->laboratorio->nombre : '-' }}</small>
                                                        </td>
                                                        <td><small>{{ $p->categoria ? $p->categoria->nombre : '-' }}</small>
                                                        </td>
                                                        <td><small>{{ $p->accion_terapeutica ?? '-' }}</small>
                                                        </td>
                                                        <td><small>
                                                                @if ($p->usa_receta)
                                                                    <span class="badge bg-warning text-dark">Con
                                                                    receta</span>@else<span class="badge bg-success">Sin
                                                                        receta</span>
                                                                @endif
                                                            </small>
                                                        </td>
                                                        <td><small>{{ $p->formaFarmaceutica ? $p->formaFarmaceutica->nombre : '-' }}<br><span
                                                                    class="text-muted">{{ $p->presentacion ? $p->presentacion->nombre : '' }}</span></small>
                                                        </td>
                                                        <td><small class="text-nowrap">{{ $ajuste->divisa ?? 'Bs.' }}
                                                                {{ number_format((float) $inventario->precio_venta_unidad, 2, '.', ',') }}</small>
                                                        </td>
                                                        <td><small>{{ $inventario->stock_actual }}</small></td>
                                                        <td><small>{{ $inventario->sucursal?->nombre ?? '-' }}<br><span
                                                                    class="text-muted">{{ $inventario->ubicacionFisica?->nombre ?? '' }}</span></small>
                                                        </td>
                                                        <td><small
                                                                class="text-nowrap">{{ $inventario->lote?->fecha_vencimiento?->format('d/m/Y') ?? '-' }}</small>
                                                        </td>
                                                        <td><small>@php $diasVencer = $inventario->lote?->fecha_vencimiento ? (int) \Carbon\Carbon::now()->diffInDays($inventario->lote->fecha_vencimiento, false) : null; @endphp
                                                                @if ($diasVencer === null)
                                                                    -
                                                                @elseif ($diasVencer < 0)
                                                                    <span
                                                                        class="text-danger fw-bold">{{ abs($diasVencer) }}
                                                                        d vencido</span>
                                                                @elseif ($diasVencer <= 30)
                                                                    <span class="text-warning fw-bold">{{ $diasVencer }}
                                                                        d</span>
                                                                @else
                                                                    {{ $diasVencer }} d
                                                                @endif
                                                            </small></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <small class="text-muted">Mostrando <span id="infoProductos">0</span>
                                            productos</small>
                                        <nav aria-label="Paginaci&oacute;n de productos">
                                            <ul class="pagination pagination-sm mb-0" id="paginacionProductos"></ul>
                                        </nav>
                                    </div>
                                </div>

                                <input type="hidden" id="inventario_id" name="inventario_id" value="">
                                <input type="hidden" id="cantidad" value="1">
                                <input type="hidden" id="precio_venta_hidden" value="0">
                            </div>

                            <input type="hidden" id="estado" name="estado" value="activo">

                            <hr>

                            <h5 class="mb-3"><i class="bi bi-cart-check"></i> Productos agregados al carrito</h5>

                            <div class="table-responsive">
                                <table id="tablaCarrito" class="table table-hover">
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
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="carritoBody">
                                        <tr id="filaVacia" class="text-center">
                                            <td colspan="11" class="py-4 text-muted">
                                                <i class="bi bi-inbox"></i> Carrito vac&iacute;o. Agrega productos para
                                                comenzar.
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="table-light" id="tablaFooter" style="display: none;">
                                        <tr style="border-top: 2px solid #dee2e6;">
                                            <td colspan="1"></td>
                                            <td colspan="5"><strong>Totales:</strong></td>
                                            <td class="text-center"><strong>Total items: <span
                                                        id="totalItemsCount">0</span></strong></td>
                                            <td class="text-center"><strong><span id="totalCantidad">0</span></strong>
                                            </td>
                                            <td class="text-center"></td>
                                            <td class="text-end"><strong>{{ $ajuste->divisa ?? 'Bs.' }} <span
                                                        id="totalVenta">0.00</span></strong></td>
                                            <td class="text-center"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 d-flex gap-2 justify-content-end">
                                    <button type="button" class="btn btn-secondary btn-lg" onclick="limpiarCarrito()">
                                        <i class="bi bi-trash"></i> Limpiar
                                    </button>
                                    <button type="button" id="btnSiguiente" class="btn btn-primary btn-lg"
                                        @if (!$tieneArqueoAbierto) disabled @endif>
                                        <i class="bi bi-arrow-right-circle"></i> Siguiente &rarr;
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
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .form-control-lg,
        .form-select-lg {
            font-size: 1rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        #tablaProductos {
            font-size: 0.8rem;
            margin-bottom: 0;
        }

        #tablaProductos thead {
            background-color: #e9ecef;
        }

        #tablaProductos thead th {
            padding: 0.3rem 0.35rem;
            font-weight: 600;
            font-size: 0.75rem;
            white-space: nowrap;
        }

        #tablaProductos tbody td {
            padding: 0.2rem 0.35rem;
            vertical-align: middle;
        }

        #tablaProductos tbody tr {
            height: auto;
        }

        #tablaProductos tbody tr td small {
            line-height: 1.2;
        }

        #tablaProductos .badge {
            font-size: 0.7rem;
        }

        .producto-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
            user-select: none;
        }

        .producto-row:hover {
            background-color: #f0f7ff !important;
        }

        .producto-row.table-active {
            background-color: #cce5ff !important;
        }

        #tablaProductos .row-expired,
        #tablaProductos.table-striped>tbody>tr.row-expired>* {
            --bs-table-bg: #f8d7da;
        }

        #tablaProductos .row-expired:hover,
        #tablaProductos.table-striped>tbody>tr.row-expired:hover>* {
            --bs-table-hover-bg: #f1c1c7;
        }

        #tablaProductos .row-expiring,
        #tablaProductos.table-striped>tbody>tr.row-expiring>* {
            --bs-table-bg: #fff3cd;
        }

        #tablaProductos .row-expiring:hover,
        #tablaProductos.table-striped>tbody>tr.row-expiring:hover>* {
            --bs-table-hover-bg: #ffe8a1;
        }

        #tablaProductos .row-no-stock {
            opacity: 0.5;
        }
        #tablaProductos .row-no-stock:hover {
            opacity: 0.7;
        }
        #tablaProductos .row-no-stock .badge {
            opacity: 0.6;
        }

        #tablaCarrito .cantidad-input {
            width: 80px;
            margin: 0 auto;
            display: block;
            text-align: center;
        }

        #tablaCarrito .precio-venta-input {
            width: 90px;
            margin: 0 auto;
            display: block;
            text-align: center;
        }

        html[data-bs-theme="dark"] .table-hover tbody tr:hover {
            background-color: rgba(148, 163, 184, 0.08) !important;
        }

        html[data-bs-theme="dark"] .table-light {
            --bs-table-bg: #0f172a !important;
            --bs-table-color: #f1f5f9 !important;
        }

        html[data-bs-theme="dark"] #tablaProductos thead,
        html[data-bs-theme="dark"] #tablaCarrito thead,
        html[data-bs-theme="dark"] #tablaCarrito tfoot {
            background-color: #0f172a !important;
            border-bottom: 2px solid rgba(96, 165, 250, 0.3) !important;
        }

        html[data-bs-theme="dark"] #tablaProductos thead th,
        html[data-bs-theme="dark"] #tablaCarrito thead th,
        html[data-bs-theme="dark"] #tablaCarrito tfoot th {
            color: #f1f5f9 !important;
            font-weight: 700;
            border-color: rgba(148, 163, 184, 0.15) !important;
        }

        html[data-bs-theme="dark"] #tablaProductos tbody td,
        html[data-bs-theme="dark"] #tablaCarrito tbody td {
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.1) !important;
        }

        html[data-bs-theme="dark"] .producto-row:hover {
            background-color: rgba(96, 165, 250, 0.15) !important;
        }

        html[data-bs-theme="dark"] .producto-row.table-active {
            background-color: rgba(37, 99, 235, 0.25) !important;
        }

        html[data-bs-theme="dark"] #tablaProductos .row-expired,
        html[data-bs-theme="dark"] #tablaProductos.table-striped>tbody>tr.row-expired>* {
            --bs-table-bg: rgba(220, 38, 38, 0.15);
        }

        html[data-bs-theme="dark"] #tablaProductos .row-expired:hover,
        html[data-bs-theme="dark"] #tablaProductos.table-striped>tbody>tr.row-expired:hover>* {
            --bs-table-hover-bg: rgba(220, 38, 38, 0.25);
        }

        html[data-bs-theme="dark"] #tablaProductos .row-expiring,
        html[data-bs-theme="dark"] #tablaProductos.table-striped>tbody>tr.row-expiring>* {
            --bs-table-bg: rgba(234, 179, 8, 0.15);
        }

        html[data-bs-theme="dark"] #tablaProductos .row-expiring:hover,
        html[data-bs-theme="dark"] #tablaProductos.table-striped>tbody>tr.row-expiring:hover>* {
            --bs-table-hover-bg: rgba(234, 179, 8, 0.25);
        }

        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .card-header {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }

        html[data-bs-theme="dark"] .card-header h4 {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] #tablaProductos tbody td,
        html[data-bs-theme="dark"] #tablaCarrito tbody td {
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .pagination .page-link {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
            color: #e2e8f0;
        }

        html[data-bs-theme="dark"] .pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const MONEDA = '{{ $ajuste->divisa ?? 'Bs.' }}';
        const itemsPorPagina = 10;
        const sucursalUsuarioId = '{{ $sucursalUsuarioId ?? '' }}';

        let paginaActual = 1;
        let productosOriginales = [];
        let productosVisibles = [];
        let carrito = [];
        let addingProductIds = new Set();

        document.addEventListener('DOMContentLoaded', function() {
            productosOriginales = Array.from(document.querySelectorAll('.producto-row'));
            productosVisibles = [...productosOriginales];
            inicializarPaginacion();
            mostrarPagina(1);

            document.getElementById('buscarProducto').addEventListener('input', filtrarProductos);
            document.getElementById('btnBuscar').addEventListener('click', filtrarProductos);
            document.getElementById('filtroSucursal').addEventListener('change', filtrarProductos);

            document.getElementById('productosBody').addEventListener('click', function(e) {
                const fila = e.target.closest('.producto-row');
                if (!fila || fila.style.display === 'none') return;
                const inventarioId = fila.getAttribute('data-id');
                seleccionarProducto(inventarioId, fila);
            });

            document.getElementById('btnSiguiente').addEventListener('click', function() {
                if (carrito.length === 0) {
                    Swal.fire('Aviso', 'Agrega al menos un producto al carrito', 'warning');
                    return;
                }
                window.location.href = '{{ route('admin.carrito_ventas.checkout') }}';
            });

            carrito = [];
            renderizarCarrito();
            filtrarProductos();
        });

        function inicializarPaginacion() {
            const totalPaginas = Math.ceil(productosVisibles.length / itemsPorPagina);
            const paginacionContainer = document.getElementById('paginacionProductos');
            paginacionContainer.innerHTML = '';

            const btnAnterior = document.createElement('li');
            btnAnterior.className = 'page-item';
            btnAnterior.innerHTML = '<a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a>';
            btnAnterior.addEventListener('click', function(e) {
                e.preventDefault();
                if (paginaActual > 1) mostrarPagina(paginaActual - 1);
            });
            paginacionContainer.appendChild(btnAnterior);

            for (let i = 1; i <= totalPaginas; i++) {
                const btnPagina = document.createElement('li');
                btnPagina.className = 'page-item' + (i === paginaActual ? ' active' : '');
                btnPagina.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                btnPagina.addEventListener('click', function(e) {
                    e.preventDefault();
                    mostrarPagina(i);
                });
                paginacionContainer.appendChild(btnPagina);
            }

            const btnSiguiente = document.createElement('li');
            btnSiguiente.className = 'page-item';
            btnSiguiente.innerHTML = '<a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>';
            btnSiguiente.addEventListener('click', function(e) {
                e.preventDefault();
                if (paginaActual < totalPaginas) mostrarPagina(paginaActual + 1);
            });
            paginacionContainer.appendChild(btnSiguiente);
        }

        function mostrarPagina(numeroPagina) {
            paginaActual = numeroPagina;
            const inicio = (numeroPagina - 1) * itemsPorPagina;
            const fin = inicio + itemsPorPagina;

            productosOriginales.forEach(fila => {
                fila.style.display = 'none';
            });
            productosVisibles.slice(inicio, fin).forEach(fila => {
                fila.style.display = '';
            });

            inicializarPaginacion();

            const totalVisibles = productosVisibles.length;
            document.getElementById('infoProductos').textContent =
                `${inicio + 1}-${Math.min(fin, totalVisibles)} de ${totalVisibles}`;
        }

        function filtrarProductos() {
            const busqueda = document.getElementById('buscarProducto').value.toLowerCase();
            const sucursalFiltro = document.getElementById('filtroSucursal').value;

            productosVisibles = productosOriginales.filter(fila => {
                if (sucursalFiltro && fila.getAttribute('data-sucursal') !== sucursalFiltro) {
                    return false;
                }
                if (busqueda === '') return true;
                const attrs = [
                    'data-codigo', 'data-codigo-barra', 'data-lote',
                    'data-nombre-comercial', 'data-nombre-generico', 'data-laboratorio', 'data-categoria',
                    'data-forma-farmaceutica', 'data-presentacion', 'data-concentracion',
                    'data-unidad-medida', 'data-accion-terapeutica', 'data-usa-receta',
                    'data-sucursal-nombre', 'data-ubicacion', 'data-lote'
                ];
                return attrs.some(attr =>
                    (fila.getAttribute(attr) || '').toLowerCase().includes(busqueda)
                );
            });

            paginaActual = 1;
            mostrarPagina(1);
        }

        function seleccionarProducto(inventarioId, fila) {
            if (addingProductIds.has(inventarioId)) return;

            const sucursalSelect = document.getElementById('filtroSucursal');
            const sucursalFiltro = sucursalSelect.value;
            const sucursalValidar = sucursalFiltro || sucursalUsuarioId;
            if (sucursalValidar && fila.getAttribute('data-sucursal') !== sucursalValidar) {
                const nombre = fila.getAttribute('data-nombre-comercial') || 'Producto';
                const opcionSel = Array.from(sucursalSelect.options).find(o => o.value === sucursalValidar);
                const sucursalNombre = opcionSel ? opcionSel.text : 'la sucursal';
                Swal.fire({
                    icon: 'error',
                    title: 'Producto no disponible',
                    html: `"<strong>${nombre}</strong>" no pertenece al inventario de <strong>${sucursalNombre}</strong>.`,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (fila.classList.contains('row-expired')) {
                const nombre = fila.getAttribute('data-nombre-comercial') || 'Producto';
                const vencimiento = fila.getAttribute('data-vencimiento') || 'desconocida';
                Swal.fire({
                    icon: 'error',
                    title: 'Producto vencido',
                    html: `<strong>${nombre}</strong><br>Fecha de vencimiento: ${vencimiento}<br><br>No se puede agregar un producto vencido al carrito.`,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            const itemExistente = carrito.find(item => String(item.inventario_id) === String(inventarioId));
            if (itemExistente) {
                enfocarCantidadItem(itemExistente.id);
                return;
            }

            const stockActual = parseInt(fila.getAttribute('data-stock')) || 0;
            if (stockActual < 1) {
                const nombre = fila.getAttribute('data-nombre-comercial') || 'Producto';
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin stock',
                    html: `<strong>${nombre}</strong><br>No hay stock disponible de este producto.`,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#f0ad4e'
                });
                return;
            }

            addingProductIds.add(inventarioId);

            document.querySelectorAll('.producto-row').forEach(f => f.classList.remove('table-active'));
            fila.classList.add('table-active');

            const codigo = fila.getAttribute('data-codigo');
            const codigoBarra = fila.getAttribute('data-codigo-barra');
            const nombreComercial = fila.getAttribute('data-nombre-comercial');
            const concentracion = fila.getAttribute('data-concentracion');
            const unidadMedida = fila.getAttribute('data-unidad-medida');
            const laboratorio = fila.getAttribute('data-laboratorio');
            const nombreGenerico = fila.getAttribute('data-nombre-generico');
            const formaFarmaceutica = fila.getAttribute('data-forma-farmaceutica');
            const presentacion = fila.getAttribute('data-presentacion');

            fetch('{{ route('admin.carrito_ventas.addItems') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        inventario_id: inventarioId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const precioVenta = parseFloat(fila.getAttribute('data-precio-venta')) || 0;
                        const item = {
                            id: data.item_id,
                            inventario_id: inventarioId,
                            codigo: codigo,
                            codigo_barra: codigoBarra,
                            nombre_comercial: nombreComercial,
                            nombre_generico: nombreGenerico,
                            concentracion: concentracion,
                            unidad_medida: unidadMedida,
                            laboratorio: laboratorio,
                            forma_farmaceutica: formaFarmaceutica,
                            presentacion: presentacion,
                            stock_actual: stockActual,
                            cantidad: 1,
                            precio_venta: precioVenta,
                            subtotal: precioVenta
                        };
                        carrito.push(item);
                        renderizarCarrito(true);
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'No se pudo agregar el producto', 'error');
                })
                .finally(() => {
                    addingProductIds.delete(inventarioId);
                });
        }

        function enfocarCantidadItem(itemId) {
            const filaItem = document.querySelector(`tr[data-item-id="${itemId}"]`);
            if (!filaItem) return;
            filaItem.classList.add('table-active');
            setTimeout(() => filaItem.classList.remove('table-active'), 800);
            const cantidadInput = filaItem.querySelector('.cantidad-input');
            if (cantidadInput) {
                cantidadInput.focus();
                cantidadInput.select();
            }
        }

        function actualizarTotales() {
            let totalItems = 0;
            let totalVenta = 0;
            carrito.forEach(item => {
                totalItems += item.cantidad;
                totalVenta += item.subtotal;
            });
            document.getElementById('totalItemsCount').textContent = carrito.length;
            document.getElementById('totalCantidad').textContent = totalItems;
            document.getElementById('totalVenta').textContent = totalVenta.toFixed(2);
        }

        function actualizarItemCarrito(itemId, datos) {
            const item = carrito.find(i => String(i.id) === String(itemId));
            if (!item) return;

            if (datos.cantidad !== undefined) item.cantidad = datos.cantidad;
            item.subtotal = item.cantidad * item.precio_venta;

            fetch('{{ route('admin.carrito_ventas.updateItem', 'ITEM_ID') }}'.replace('ITEM_ID', itemId), {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(datos)
                })
                .catch(error => console.error('Error:', error));
        }

        function renderizarCarrito(autoFocusCantidad = false) {
            const carritoBody = document.getElementById('carritoBody');
            const filaVacia = document.getElementById('filaVacia');
            const btnSiguiente = document.getElementById('btnSiguiente');
            const tablaFooter = document.getElementById('tablaFooter');

            if (carrito.length === 0) {
                carritoBody.innerHTML =
                    '<tr id="filaVacia" class="text-center"><td colspan="11" class="py-4 text-muted"><i class="bi bi-inbox"></i> Carrito vac&iacute;o. Agrega productos para comenzar.</td></tr>';
                if (btnSiguiente) btnSiguiente.classList.add('disabled');
                tablaFooter.style.display = 'none';
                return;
            }

            carritoBody.innerHTML = '';
            tablaFooter.style.display = '';
            let totalItems = 0;
            let totalVenta = 0;

            carrito.forEach((item, index) => {
                const subtotal = item.cantidad * item.precio_venta;
                totalItems += item.cantidad;
                totalVenta += subtotal;

                const fila = document.createElement('tr');
                fila.setAttribute('data-item-id', item.id);
                const codigoBarraHtml = item.codigo_barra ?
                    `<br><small class="text-muted">${item.codigo_barra}</small>` : '';
                const concHtml = item.concentracion ? (item.concentracion + (item.unidad_medida ? ' ' + item
                    .unidad_medida : '')) : '-';
                const formaPresentHtml = (item.forma_farmaceutica && item.forma_farmaceutica !== 'N/A' ? item
                    .forma_farmaceutica : '-') + ' / ' + (item.presentacion && item.presentacion !== 'N/A' ?
                    item.presentacion : '-');
                fila.innerHTML = `
                    <td><small class="text-muted">${index + 1}</small></td>
                    <td><small><span class="badge bg-info" style="font-size:0.7rem;">${item.codigo || ''}</span>${codigoBarraHtml}</small></td>
                    <td><small><strong>${item.nombre_comercial || ''}</strong></small></td>
                    <td><small class="text-muted">${item.nombre_generico || '-'}</small></td>
                    <td><small>${concHtml}</small></td>
                    <td><small>${item.laboratorio || '-'}</small></td>
                    <td><small>${formaPresentHtml}</small></td>
                    <td class="text-center">
                        <input type="number" class="form-control form-control-sm cantidad-input" value="${item.cantidad === 0 ? '' : item.cantidad}" min="0" style="width: 70px; margin: 0 auto; display: block;">
                    </td>
                    <td class="text-end"><small class="precio-venta-text">${MONEDA} ${item.precio_venta > 0 ? item.precio_venta.toFixed(2) : '0.00'}</small></td>
                    <td class="text-end"><strong class="subtotal-valor">${MONEDA} ${subtotal.toFixed(2)}</strong></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDelCarrito(${item.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;

                const cantidadInput = fila.querySelector('.cantidad-input');

                cantidadInput.addEventListener('input', function() {
                    const nuevoValor = parseInt(this.value) || 0;
                    const stockMax = item.stock_actual;

                    if (nuevoValor > stockMax && stockMax > 0) {
                        this.value = item.cantidad;
                        Swal.fire({
                            icon: 'warning',
                            title: 'Stock insuficiente',
                            html: `Stock disponible: <strong>${stockMax}</strong><br>No puede superar el stock actual.`,
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#f0ad4e'
                        });
                        return;
                    }

                    item.cantidad = nuevoValor;
                    item.subtotal = nuevoValor * item.precio_venta;

                    const filaItem = this.closest('tr');
                    const subtotalEl = filaItem.querySelector('.subtotal-valor');
                    if (subtotalEl) {
                        subtotalEl.textContent = `${MONEDA} ${item.subtotal.toFixed(2)}`;
                    }

                    actualizarTotales();
                });

                cantidadInput.addEventListener('change', function() {
                    const datos = {
                        cantidad: item.cantidad
                    };
                    fetch('{{ route('admin.carrito_ventas.updateItem', 'ITEM_ID') }}'.replace('ITEM_ID',
                        item.id), {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content
                        },
                        body: JSON.stringify(datos)
                    }).catch(error => console.error('Error:', error));
                });

                cantidadInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || (e.key === 'Tab' && !e.shiftKey)) {
                        e.preventDefault();
                        enfocarBuscadorProducto();
                    }
                });

                carritoBody.appendChild(fila);

                if (autoFocusCantidad && index === carrito.length - 1) {
                    setTimeout(() => {
                        cantidadInput.focus();
                        cantidadInput.select();
                    }, 100);
                }
            });

            actualizarTotales();
            if (btnSiguiente) btnSiguiente.classList.remove('disabled');
        }

        function eliminarDelCarrito(itemId) {
            const item = carrito.find(i => String(i.id) === String(itemId));
            if (!item) return;

            if (typeof item.id === 'number') {
                fetch('{{ route('admin.carrito_ventas.removeItem', 'ITEM_ID') }}'.replace('ITEM_ID', itemId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).catch(error => console.error('Error:', error));
            }

            carrito = carrito.filter(i => String(i.id) !== String(itemId));
            renderizarCarrito();
        }

        function limpiarCarrito() {
            if (carrito.length === 0) return;

            const ids = carrito.filter(i => typeof i.id === 'number').map(i => i.id);
            if (ids.length > 0) {
                fetch('{{ route('admin.carrito_ventas.clearItems') }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        item_ids: ids
                    })
                }).catch(error => console.error('Error:', error));
            }

            carrito = [];
            renderizarCarrito();
            Swal.fire('Carrito limpiado', 'Se han eliminado todos los productos', 'info');
        }

        function enfocarBuscadorProducto() {
            const input = document.getElementById('buscarProducto');
            if (input) {
                setTimeout(() => {
                    input.focus();
                    input.select();
                }, 0);
            }
        }
    </script>
@endpush
