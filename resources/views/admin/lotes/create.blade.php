@extends('layouts.admin')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        html[data-bs-theme="dark"] .card {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }
        html[data-bs-theme="dark"] .card-header {
            background: #1e293b;
            border-color: rgba(148, 163, 184, 0.15);
        }
        html[data-bs-theme="dark"] .card-header h5,
        html[data-bs-theme="dark"] .form-label {
            color: #f1f5f9;
        }
        html[data-bs-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-select {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
        }
        html[data-bs-theme="dark"] .form-control:focus,
        html[data-bs-theme="dark"] .form-select:focus {
            background: #0f172a;
            border-color: #2563eb;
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
        <h3>Crear lote</h3>
        <p class="text-muted">Registra un lote manualmente sin pasar por compras.</p>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.lotes.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Producto <span class="text-danger">*</span></label>
                            <select name="producto_id" id="loteProductoId" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}" {{ old('producto_id') == $p->id ? 'selected' : '' }}>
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
                                        @if ($p->formaFarmaceutica)
                                            | {{ $p->formaFarmaceutica->nombre }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Proveedor</label>
                            <select name="proveedor_id" class="form-select">
                                <option value="">Ninguno</option>
                                @foreach ($proveedores as $prov)
                                    <option value="{{ $prov->id }}" {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>
                                        {{ $prov->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Número de lote <span class="text-danger">*</span></label>
                            <input type="text" name="numero_lote" class="form-control" value="{{ old('numero_lote') }}" maxlength="100" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Fecha vencimiento <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_vencimiento" class="form-control" value="{{ old('fecha_vencimiento') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Fecha fabricación</label>
                            <input type="date" name="fecha_fabricacion" class="form-control" value="{{ old('fecha_fabricacion') }}">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label">
                                Sucursal <small class="text-muted">(opcional, crea inventario inicial)</small>
                            </label>
                            <select name="sucursal_id" class="form-select">
                                <option value="">No crear inventario</option>
                                @foreach ($sucursales as $s)
                                    <option value="{{ $s->id }}" {{ old('sucursal_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stock inicial</label>
                            <input type="number" name="stock_inicial" class="form-control" min="0" value="{{ old('stock_inicial', 0) }}">
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Crear lote</button>
                        <a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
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
            $('#loteProductoId').select2({
                theme: 'bootstrap-5',
                placeholder: 'Buscar producto...',
                allowClear: true,
                width: '100%',
            });
        });
    </script>
@endpush
