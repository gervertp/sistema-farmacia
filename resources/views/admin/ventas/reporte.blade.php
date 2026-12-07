@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/inventario.css') }}">
    <style>
        .report-shell { font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; }
        .report-table th { background: #f1f5f9; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
        .report-table td { font-size: 0.88rem; vertical-align: middle; }
        .report-title { font-size: 1.3rem; font-weight: 800; color: #0f172a; }
        .report-subtitle { color: #64748b; font-size: 0.9rem; }
        .report-summary { display: flex; gap: 1rem; flex-wrap: wrap; }
        .report-summary-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.8rem; padding: 0.6rem 1rem; }
        .report-summary-item .label { font-size: 0.75rem; color: #64748b; }
        .report-summary-item .value { font-size: 1.1rem; font-weight: 700; color: #0f172a; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .card { box-shadow: none !important; border: 1px solid #ddd; }
        }
    </style>
@endpush

@section('content')
    <div class="report-shell">
        <div class="page-heading no-print">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h3>
                    @switch($tipo)
                        @case('diario') Ventas por d&iacute;a @break
                        @case('cliente') Ventas por cliente @break
                        @case('producto') Ventas por producto @break
                        @case('sucursal') Ventas por sucursal @break
                        @case('tipo_pago') Ventas por tipo de pago @break
                        @case('top_productos') Productos m&aacute;s vendidos @break
                        @default Reporte general de ventas
                    @endswitch
                </h3>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.ventas.reporte', request()->all() + ['pdf' => 1]) }}" class="btn btn-sm btn-danger"><i class="bi bi-filetype-pdf"></i> PDF</a>
                    <a href="{{ route('admin.ventas.reporte', request()->all() + ['excel' => 1]) }}" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                    <a href="{{ route('admin.ventas.reportes') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="report-title">{{ $ajuste->nombre ?? 'Farmacia' }}</div>
                            <div class="report-subtitle">
                                Reporte de
                                @switch($tipo)
                                    @case('diario') ventas por d&iacute;a @break
                                    @case('cliente') ventas por cliente @break
                                    @case('producto') ventas por producto @break
                                    @case('sucursal') ventas por sucursal @break
                                    @case('tipo_pago') ventas por tipo de pago @break
                                    @case('top_productos') productos m&aacute;s vendidos @break
                                    @default general de ventas
                                @endswitch
                                @if (isset($fecha_desde) && $fecha_desde) | {{ $fecha_desde }} al {{ $fecha_hasta ?? now()->format('Y-m-d') }} @endif
                                @if (isset($cliente) && $cliente) | Cliente: {{ $cliente->nombres_apellidos }} @endif
                            </div>
                            <div class="report-subtitle">Emitido: {{ now()->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>

                    <div class="report-summary mb-3">
                        <div class="report-summary-item">
                            <div class="label">Total registros</div>
                            <div class="value">{{ number_format($total, 0, '.', ',') }}</div>
                        </div>
                        <div class="report-summary-item">
                            <div class="label">Total {{ $divisa }}</div>
                            <div class="value">{{ $divisa }} {{ number_format((float) $subtotal, 2, '.', ',') }}</div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered report-table mb-0">
                            <thead>
                                <tr>
                                    @switch($tipo)
                                        @case('diario')
                                            <th>#</th>
                                            <th>Venta ID</th>
                                            <th>Cliente</th>
                                            <th>Sucursal</th>
                                            <th>Usuario</th>
                                            <th>Fecha</th>
                                            <th>Tipo pago</th>
                                            <th class="text-end">Total</th>
                                            <th class="no-print">Acci&oacute;n</th>
                                        @break
                                        @case('cliente')
                                            <th>#</th>
                                            <th>Venta ID</th>
                                            <th>Cliente</th>
                                            <th>Sucursal</th>
                                            <th>Usuario</th>
                                            <th>Fecha</th>
                                            <th>Tipo pago</th>
                                            <th class="text-end">Total</th>
                                            <th class="no-print">Acci&oacute;n</th>
                                        @break
                                        @case('producto')
                                            <th>#</th>
                                            <th>Producto</th>
                                            <th>Presentaci&oacute;n</th>
                                            <th>Laboratorio</th>
                                            <th>Categor&iacute;a</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-end">Total</th>
                                        @break
                                        @case('sucursal')
                                            <th>#</th>
                                            <th>Sucursal</th>
                                            <th class="text-center">Ventas</th>
                                            <th class="text-end">Total</th>
                                        @break
                                        @case('tipo_pago')
                                            <th>#</th>
                                            <th>Tipo de pago</th>
                                            <th class="text-center">Ventas</th>
                                            <th class="text-end">Total</th>
                                        @break
                                        @case('top_productos')
                                            <th>#</th>
                                            <th>Producto</th>
                                            <th>Presentaci&oacute;n</th>
                                            <th>Laboratorio</th>
                                            <th>Categor&iacute;a</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-end">Total</th>
                                        @break
                                        @default
                                            <th>#</th>
                                            <th>Venta ID</th>
                                            <th>Cliente</th>
                                            <th>Sucursal</th>
                                            <th>Usuario</th>
                                            <th>Fecha</th>
                                            <th>Tipo pago</th>
                                            <th class="text-end">Total</th>
                                            <th class="no-print">Acci&oacute;n</th>
                                    @endswitch
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registros as $idx => $r)
                                    <tr>
                                        @switch($tipo)
                                        @case('diario')
                                            <td>{{ $idx + 1 }}</td>
                                            <td>#{{ $r->id }}</td>
                                            <td>{{ $r->cliente?->nombres_apellidos ?? 'Sin cliente' }}</td>
                                            <td>{{ $r->sucursal?->nombre ?? '' }}</td>
                                            <td>{{ $r->usuario?->name ?? '' }}</td>
                                            <td>{{ $r->fecha_venta->format('d/m/Y H:i') }}</td>
                                            <td>{{ ucfirst($r->tipo_pago) }}</td>
                                            <td class="text-end">{{ $divisa }} {{ number_format((float) $r->total_venta, 2, '.', ',') }}</td>
                                            <td class="no-print"><a href="{{ route('admin.ventas.show', $r->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                        @break
                                        @case('cliente')
                                            <td>{{ $idx + 1 }}</td>
                                            <td>#{{ $r->id }}</td>
                                            <td>{{ $r->cliente?->nombres_apellidos ?? 'Sin cliente' }}</td>
                                            <td>{{ $r->sucursal?->nombre ?? '' }}</td>
                                            <td>{{ $r->usuario?->name ?? '' }}</td>
                                            <td>{{ $r->fecha_venta->format('d/m/Y H:i') }}</td>
                                            <td>{{ ucfirst($r->tipo_pago) }}</td>
                                            <td class="text-end">{{ $divisa }} {{ number_format((float) $r->total_venta, 2, '.', ',') }}</td>
                                            <td class="no-print"><a href="{{ route('admin.ventas.show', $r->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                        @break
                                            @case('producto')
                                                <td>{{ $idx + 1 }}</td>
                                                <td>{{ $r['producto'] ?? '' }}</td>
                                                <td>{{ trim(($r['concentracion'] ?? '') . ' ' . ($r['unidad_medida'] ?? '')) }}</td>
                                                <td>{{ $r['laboratorio'] ?? '' }}</td>
                                                <td>{{ $r['categoria'] ?? '' }}</td>
                                                <td class="text-center">{{ number_format((int) ($r['cantidad'] ?? 0), 0, '.', ',') }}</td>
                                                <td class="text-end">{{ $divisa }} {{ number_format((float) ($r['total'] ?? 0), 2, '.', ',') }}</td>
                                            @break
                                            @case('sucursal')
                                                <td>{{ $idx + 1 }}</td>
                                                <td>{{ $r['sucursal'] ?? '' }}</td>
                                                <td class="text-center">{{ number_format((int) ($r['cantidad'] ?? 0), 0, '.', ',') }}</td>
                                                <td class="text-end">{{ $divisa }} {{ number_format((float) ($r['total'] ?? 0), 2, '.', ',') }}</td>
                                            @break
                                            @case('tipo_pago')
                                                <td>{{ $idx + 1 }}</td>
                                                <td>{{ $r['tipo_pago'] ?? '' }}</td>
                                                <td class="text-center">{{ number_format((int) ($r['cantidad'] ?? 0), 0, '.', ',') }}</td>
                                                <td class="text-end">{{ $divisa }} {{ number_format((float) ($r['total'] ?? 0), 2, '.', ',') }}</td>
                                            @break
                                            @case('top_productos')
                                                <td>{{ $idx + 1 }}</td>
                                                <td>{{ $r['producto'] ?? '' }}</td>
                                                <td>{{ trim(($r['concentracion'] ?? '') . ' ' . ($r['unidad_medida'] ?? '')) }}</td>
                                                <td>{{ $r['laboratorio'] ?? '' }}</td>
                                                <td>{{ $r['categoria'] ?? '' }}</td>
                                                <td class="text-center">{{ number_format((int) ($r['cantidad'] ?? 0), 0, '.', ',') }}</td>
                                                <td class="text-end">{{ $divisa }} {{ number_format((float) ($r['total'] ?? 0), 2, '.', ',') }}</td>
                                            @break
                                            @default
                                                <td>{{ $idx + 1 }}</td>
                                                <td>#{{ $r->id }}</td>
                                                <td>{{ $r->cliente?->nombres_apellidos ?? 'Sin cliente' }}</td>
                                                <td>{{ $r->sucursal?->nombre ?? '' }}</td>
                                                <td>{{ $r->usuario?->name ?? '' }}</td>
                                                <td>{{ $r->fecha_venta->format('d/m/Y H:i') }}</td>
                                                <td>{{ ucfirst($r->tipo_pago) }}</td>
                                                <td class="text-end">{{ $divisa }} {{ number_format((float) $r->total_venta, 2, '.', ',') }}</td>
                                                <td class="no-print"><a href="{{ route('admin.ventas.show', $r->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                                        @endswitch
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No hay datos para este reporte.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="{{ in_array($tipo, ['sucursal','tipo_pago']) ? 3 : (in_array($tipo, ['producto','top_productos']) ? 6 : 8) }}" class="text-end fw-bold">Totales:</td>
                                    <td class="text-end fw-bold">{{ $divisa }} {{ number_format((float) $subtotal, 2, '.', ',') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
