@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center">
            <h3>Lote: {{ $lote->nombre }}</h3>
            <a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <strong>Producto:</strong> {{ $lote->producto?->nombre_comercial ?? '-' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Proveedor:</strong> {{ $lote->proveedor?->nombre ?? '-' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Vencimiento:</strong> {{ $lote->fecha_vencimiento ? $lote->fecha_vencimiento->format('d/m/Y') : '-' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Fabricaci&oacute;n:</strong> {{ $lote->fecha_fabricacion ? $lote->fecha_fabricacion->format('d/m/Y') : '-' }}
                            </div>
                        </div>

                        <h5 class="mb-3">Productos en inventario de este lote</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Producto</th>
                                        <th>Sucursal</th>
                                        <th>Ubicaci&oacute;n</th>
                                        <th>Stock actual</th>
                                        <th>Stock m&iacute;n</th>
                                        <th>Stock m&aacute;x</th>
                                        <th>Precio compra</th>
                                        <th>Precio venta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($inventarios as $item)
                                        <tr>
                                            <td>{{ $inventarios->firstItem() + $loop->index }}</td>
                                            <td>
                                                @if ($item->producto)
                                                    <strong>{{ $item->producto->nombre_comercial }}
                                                        @php $pres = trim(($item->producto->concentracion ?? '') . ' ' . ($item->producto->unidad_medida ?? '')); @endphp
                                                        @if ($pres)
                                                            <small class="text-muted fw-normal"> &mdash; {{ $pres }}</small>
                                                        @endif
                                                    </strong><br>
                                                    <small class="text-muted">
                                                        <i class="bi bi-upc-scan"></i> {{ $item->producto->codigo_producto }}
                                                        @if ($item->producto->codigo_barra)
                                                            &nbsp;|&nbsp; <i class="bi bi-upc-scan"></i> {{ $item->producto->codigo_barra }}
                                                        @endif
                                                    </small><br>
                                                    <small class="text-muted">
                                                        <i class="bi bi-droplet"></i> {{ $item->producto->nombre_generico ?? '-' }}
                                                    </small><br>
                                                    <small class="text-muted">
                                                        <i class="bi bi-capsule"></i> {{ $item->producto->formaFarmaceutica?->nombre ?? '-' }}
                                                        @if ($item->producto->presentacion)
                                                            &nbsp;|&nbsp; {{ $item->producto->presentacion->nombre }}
                                                        @endif
                                                    </small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $item->sucursal?->nombre ?? '-' }}</td>
                                            <td>{{ $item->ubicacionFisica?->nombre ?? '-' }}</td>
                                            <td>
                                                <span class="badge {{ $item->stock_actual <= $item->stock_minimo ? 'bg-danger' : 'bg-success' }}">
                                                    {{ number_format((int) $item->stock_actual, 0, '.', ',') }}
                                                </span>
                                            </td>
                                            <td>{{ number_format((int) $item->stock_minimo, 0, '.', ',') }}</td>
                                            <td>{{ number_format((int) $item->stock_maximo, 0, '.', ',') }}</td>
                                            <td>{{ number_format((float) $item->precio_compra_unidad, 2, '.', ',') }}</td>
                                            <td>{{ number_format((float) $item->precio_venta_unidad, 2, '.', ',') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">No hay productos asociados a este lote.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($inventarios->count() > 0)
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                                <small class="text-muted">
                                    Mostrando {{ $inventarios->firstItem() }} a {{ $inventarios->lastItem() }} de {{ $inventarios->total() }} registros
                                </small>
                                <div>{{ $inventarios->links('vendor.pagination.bootstrap-5-no-summary') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
