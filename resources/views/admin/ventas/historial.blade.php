@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Historial de Ventas</h3>
            <a href="{{ route('admin.ventas.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver a Ventas
            </a>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Registro historico de ventas (snapshot)</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row g-2 mb-3">
                            <div class="col-12 col-md-4">
                                <input type="text" name="search" class="form-control form-control-sm"
                                    placeholder="Buscar por ID, cliente, sucursal, usuario..."
                                    value="{{ request('search') }}">
                            </div>
                            <div class="col-6 col-md-2">
                                <select name="estado" class="form-select form-select-sm">
                                    <option value="">Todos los estados</option>
                                    <option value="emitida" @selected(request('estado') === 'emitida')>Emitida</option>
                                    <option value="cancelada" @selected(request('estado') === 'cancelada')>Cancelada</option>
                                    <option value="devuelta" @selected(request('estado') === 'devuelta')>Devuelta</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <input type="date" name="fecha_desde" class="form-control form-control-sm"
                                    placeholder="Desde" value="{{ request('fecha_desde') }}">
                            </div>
                            <div class="col-6 col-md-2">
                                <input type="date" name="fecha_hasta" class="form-control form-control-sm"
                                    placeholder="Hasta" value="{{ request('fecha_hasta') }}">
                            </div>
                            <div class="col-6 col-md-2 d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                                    <i class="bi bi-search"></i> Buscar
                                </button>
                                <a href="{{ route('admin.ventas.historial') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:50px;">#</th>
                                        <th>Venta ID</th>
                                        <th>Cliente</th>
                                        <th>Sucursal</th>
                                        <th>Usuario</th>
                                        <th>Fecha</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th style="width:150px;">Accion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($historiales as $h)
                                        <tr>
                                            <td>{{ $historiales->firstItem() + $loop->index }}</td>
                                            <td>
                                                <a href="{{ route('admin.ventas.show', $h->venta_id) }}" class="fw-semibold">
                                                    #{{ $h->venta_id }}
                                                </a>
                                            </td>
                                            <td>
                                                {{ $h->cliente_nombre ?? 'Sin cliente' }}
                                                @if ($h->cliente_documento)
                                                    <br><small class="text-muted">{{ $h->cliente_documento }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $h->sucursal_nombre }}</td>
                                            <td>{{ $h->usuario_nombre }}</td>
                                            <td>{{ $h->fecha_venta->format('d/m/Y H:i') }}</td>
                                            <td>{{ $ajuste->divisa }} {{ number_format((float) $h->total_venta, 2, '.', ',') }}</td>
                                            <td>
                                                @php
                                                    $badge = match ($h->estado) {
                                                        'emitida' => 'bg-success',
                                                        'cancelada' => 'bg-danger',
                                                        'devuelta' => 'bg-info',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badge }}">{{ ucfirst($h->estado) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('admin.ventas.show', $h->venta_id) }}" class="btn btn-sm btn-info" title="Ver venta">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @if ($h->estado === 'emitida')
                                                        <button type="button" class="btn btn-sm btn-warning"
                                                            title="Imprimir normal"
                                                            onclick="verPDF('{{ route('admin.ventas.imprimir', $h->venta_id) }}')">
                                                            <i class="bi bi-file-earmark-pdf"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-warning"
                                                            title="Imprimir ticket"
                                                            onclick="verPDF('{{ route('admin.ventas.imprimir-ticket', $h->venta_id) }}')">
                                                            <i class="bi bi-receipt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">No hay registros en el historial.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($historiales->count() > 0)
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                                <small class="text-muted">
                                    Mostrando {{ $historiales->firstItem() }} a {{ $historiales->lastItem() }} de
                                    {{ $historiales->total() }} registros
                                </small>
                                <div>{{ $historiales->links('vendor.pagination.bootstrap-5-no-summary') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="modalPDF" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:95%;height:95%;">
            <div class="modal-content" style="height:95vh;">
                <div class="modal-header py-2">
                    <h5 class="modal-title">Vista previa</h5>
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-primary" onclick="imprimirPDF()">
                            <i class="bi bi-printer"></i> Imprimir
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
                <div class="modal-body p-0" style="height:calc(100% - 50px);">
                    <iframe id="iframePDF" src="" style="width:100%;height:100%;border:none;"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let pdfUrl = '';

        function verPDF(url) {
            pdfUrl = url;
            var iframe = document.getElementById('iframePDF');
            var modalEl = document.getElementById('modalPDF');
            var esTicket = url.indexOf('ticket') !== -1;
            if (esTicket) {
                modalEl.querySelector('.modal-dialog').style.maxWidth = '400px';
                iframe.style.width = '100%';
                iframe.style.margin = '0';
                iframe.style.display = '';
            } else {
                modalEl.querySelector('.modal-dialog').style.maxWidth = '95%';
                iframe.style.width = '100%';
                iframe.style.margin = '0';
                iframe.style.display = '';
            }
            iframe.src = url;
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }

        function imprimirPDF() {
            var iframe = document.getElementById('iframePDF');
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }
    </script>
@endpush
