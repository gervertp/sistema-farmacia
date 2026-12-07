<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Venta #{{ $venta->id }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            color: #333;
            margin: 1.5cm;
            position: relative;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #1a73e8;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header-left h1 {
            margin: 0;
            font-size: 18pt;
            color: #1a73e8;
        }

        .header-left p {
            margin: 2px 0;
            font-size: 9pt;
            color: #555;
        }

        .header-right {
            text-align: right;
            font-size: 9pt;
            color: #555;
        }

        .header-right strong {
            color: #333;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-grid table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-grid td {
            width: 50%;
            vertical-align: top;
            padding: 0;
        }

        .info-grid .group {
            border: 1px solid #ddd;
            padding: 10px 12px;
            margin: 0 5px;
        }

        .info-grid .group h3 {
            margin: 0 0 6px 0;
            font-size: 9pt;
            color: #1a73e8;
            text-transform: uppercase;
        }

        .info-grid .group p {
            margin: 1px 0;
            font-size: 9.5pt;
        }

        .info-grid .group .label {
            color: #777;
        }

        table.detalles {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 15px;
        }

        table.detalles thead th {
            background: #1a73e8;
            color: #fff;
            padding: 7px 8px;
            text-align: left;
            font-size: 9pt;
        }

        table.detalles thead th:nth-child(4),
        table.detalles thead th:nth-child(5),
        table.detalles thead th:nth-child(6) {
            text-align: right;
        }

        table.detalles tbody td {
            padding: 6px 8px;
            border-bottom: 1px solid #eee;
        }

        table.detalles tbody td:nth-child(4),
        table.detalles tbody td:nth-child(5),
        table.detalles tbody td:nth-child(6) {
            text-align: right;
        }

        table.detalles tfoot td {
            padding: 6px 8px;
            font-weight: 600;
        }

        table.detalles tfoot td:first-child {
            text-align: right;
        }

        .total-row td {
            border-top: 2px solid #333;
            font-size: 11pt;
        }

        .nota {
            background: #f9f9f9;
            border-left: 3px solid #1a73e8;
            padding: 8px 12px;
            font-size: 9pt;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            font-size: 8pt;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 25px;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #777;
        }

        .fw-semibold {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-left">
            <h1>{{ $ajuste->nombre ?? 'Farmacia' }}</h1>
            @if ($ajuste->direccion)
                <p>{{ $ajuste->direccion }}</p>
            @endif
            @if ($ajuste->telefono)
                <p>Tel: {{ $ajuste->telefono }}</p>
            @endif
            @if ($ajuste->email)
                <p>{{ $ajuste->email }}</p>
            @endif
            @if ($ajuste->web)
                <p>{{ $ajuste->web }}</p>
            @endif
        </div>
        <div class="header-right">
            <p><strong>Venta #{{ $venta->id }}</strong></p>
            <p>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</p>
            <p><strong>{{ ucfirst($venta->estado) }}</strong></p>
        </div>
        <img src="{{ $qrDataUri }}" style="position:absolute;top:0;right:0;width:90px;height:90px;" alt="QR">
    </div>

    <div class="info-grid">
        <table>
            <tr>
                <td>
                    <div class="group">
                        <h3>Cliente</h3>
                        <p>{{ $venta->cliente?->nombres_apellidos ?? 'Sin cliente' }}</p>
                        @if ($venta->cliente?->ci_nit)
                            <p><span class="label">Doc:</span> {{ $venta->cliente->ci_nit }}</p>
                        @endif
                        @if ($venta->cliente?->telefono)
                            <p><span class="label">Tel:</span> {{ $venta->cliente->telefono }}</p>
                        @endif
                        @if ($venta->cliente?->email)
                            <p><span class="label">Email:</span> {{ $venta->cliente->email }}</p>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="group">
                        <h3>Venta</h3>
                        <p><span class="label">Sucursal:</span> {{ $venta->sucursal?->nombre ?? 'N/A' }}</p>
                        <p><span class="label">Usuario:</span> {{ $venta->usuario?->name ?? 'N/A' }}</p>
                        <p><span class="label">Tipo pago:</span> {{ ucfirst($venta->tipo_pago) }}</p>
                        <p><span class="label">Items:</span> {{ $totalItems }}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="detalles">
        <thead>
            <tr>
                <th style="width:30px;">#</th>
                <th>Producto</th>
                <th>Lote</th>
                <th style="width:60px;">Cant.</th>
                <th style="width:80px;">P. Venta</th>
                <th style="width:90px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detalles as $detalle)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $detalle->inventario?->producto?->nombre_comercial ?? 'N/A' }}
                        <br><span
                            class="text-muted">{{ $detalle->inventario?->producto?->codigo_producto ?? '' }}</span>
                        @php $p = $detalle->inventario?->producto; @endphp
                        @if ($p && ($p->concentracion || $p->unidad_medida))
                            <br><span class="text-muted">{{ trim($p->concentracion . ' ' . $p->unidad_medida) }}</span>
                        @endif
                    </td>
                    <td>{{ $detalle->inventario?->lote?->numero_lote ?? 'N/A' }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>{{ $ajuste->divisa }} {{ number_format((float) $detalle->precio_venta_unidad, 2, '.', ',') }}
                    </td>
                    <td>{{ $ajuste->divisa }}
                        {{ number_format((float) $detalle->cantidad * (float) $detalle->precio_venta_unidad, 2, '.', ',') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Sin detalles</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5">Total {{ $ajuste->divisa }}</td>
                <td>{{ number_format((float) $venta->total_venta, 2, '.', ',') }}</td>
            </tr>
            <tr>
                <td colspan="6" style="text-align:right;font-size:9pt;font-style:italic;padding-top:4px;border:none;">
                    Son: {{ App\Helpers\NumeroALetra::convertir($venta->total_venta) }} {{ $ajuste->divisa }}
                </td>
            </tr>
        </tfoot>
    </table>

    @if (!empty($venta->notas))
        <div class="nota">
            <strong>Nota:</strong> {{ $venta->notas }}
        </div>
    @endif

    <div class="footer">
        Documento generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>

</html>
