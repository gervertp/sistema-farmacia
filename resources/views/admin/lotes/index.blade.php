@extends('layouts.admin')

@section('content')
    <div class="page-heading">
        <h3>Lotes</h3>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Listado de lotes</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.lotes.index') }}" class="mb-3">
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-md-8">
                                    <label for="search" class="form-label mb-1">Buscar lote</label>
                                    <div class="input-group">
                                        <span class="input-group-text d-flex justify-content-center align-items-center"
                                            style="width: 46px;"><i class="bi bi-search"></i></span>
                                        <input type="text" name="search" id="search" class="form-control"
                                            value="{{ $search ?? '' }}" placeholder="Escribe el nombre del lote">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                                    <a href="{{ route('admin.lotes.index') }}"
                                        class="btn btn-light-secondary w-100">Limpiar</a>
                                </div>
                            </div>
                        </form>

                        @if (!empty($search))
                            <div class="alert alert-info py-2 mb-3" role="alert">
                                Se encontraron {{ $lotes->total() }} resultado(s) para "{{ $search }}".
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        <th>Proveedor</th>
                                        <th>Nombre lote</th>
                                        <th>Vencimiento</th>
                                        <th style="width: 100px;">Acci&oacute;n</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lotes as $lote)
                                        <tr>
                                            <td>{{ $lotes->firstItem() + $loop->index }}</td>
                                            <td>{{ $lote->proveedor?->nombre ?? '-' }}</td>
                                            <td>{{ $lote->nombre }}</td>
                                            <td>{{ $lote->fecha_vencimiento ? $lote->fecha_vencimiento->format('d/m/Y') : '-' }}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.lotes.show', $lote->id) }}"
                                                    class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Ver productos</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No hay lotes registrados.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($lotes->count() > 0)
                            <div
                                class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
                                <small class="text-muted">
                                    Mostrando {{ $lotes->firstItem() }} a {{ $lotes->lastItem() }} de
                                    {{ $lotes->total() }} registros
                                </small>
                                <div>
                                    {{ $lotes->links('vendor.pagination.bootstrap-5-no-summary') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
