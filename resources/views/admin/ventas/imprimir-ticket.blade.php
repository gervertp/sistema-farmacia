<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ticket Venta #{{ $venta->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            color: #000;
            width: 72mm;
            padding: 8mm 5mm 3mm;
        }

        .center {
            text-align: center;
        }

        .titulo {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 2mm;
        }

        .sub {
            font-size: 8pt;
            margin-bottom: 1mm;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 2mm 0;
        }

        .line-solid {
            border-top: 1px solid #000;
            margin: 2mm 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 8pt;
            margin-bottom: 0.5mm;
        }

        .info-row .label {
            color: #555;
        }

        table.detalles {
            width: 100%;
            font-size: 8pt;
            border-collapse: collapse;
            margin: 2mm 0;
        }

        table.detalles th {
            text-align: left;
            font-size: 7.5pt;
            border-bottom: 1px solid #000;
            padding: 1mm 0;
        }

        table.detalles th:last-child,
        table.detalles td:last-child {
            text-align: right;
        }

        table.detalles td {
            padding: 0.8mm 0;
            vertical-align: top;
        }

        table.detalles .prod {
            max-width: 40mm;
            word-break: break-all;
        }

        table.detalles .cant,
        table.detalles .precio,
        table.detalles .subtotal {
            text-align: right;
            white-space: nowrap;
        }

        .total-row {
            font-size: 10pt;
            font-weight: bold;
            border-top: 2px solid #000;
            padding-top: 1mm;
        }

        .nota {
            font-size: 7.5pt;
            margin-top: 1mm;
            font-style: italic;
        }

        .qr-wrap {
            text-align: center;
            margin-top: 2mm;
        }

        .qr-wrap img {
            width: 60px;
            height: 60px;
        }

        .footer-text {
            text-align: center;
            font-size: 7pt;
            margin-top: 2mm;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="center">
        <div class="titulo">{{ $ajuste->nombre ?? 'Farmacia' }}</div>
        @if ($ajuste->direccion)
            <div class="sub">{{ $ajuste->direccion }}</div>
        @endif
        @if ($ajuste->telefono)
            <div class="sub">Tel: {{ $ajuste->telefono }}</div>
        @endif
        @if ($ajuste->email)
            <div class="sub">{{ $ajuste->email }}</div>
        @endif
    </div>

    <div class="line"></div>

    <div class="info-row"><span class="label">Venta #:</span><span>{{ $venta->id }}</span></div>
    <div class="info-row"><span class="label">Fecha:</span><span>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</span>
    </div>
    <div class="info-row"><span class="label">Sucursal:</span><span>{{ $venta->sucursal?->nombre ?? 'N/A' }}</span>
    </div>
    <div class="info-row"><span
            class="label">Cliente:</span><span>{{ $venta->cliente?->nombres_apellidos ?? 'Sin cliente' }}</span></div>
    @if ($venta->cliente?->ci_nit)
        <div class="info-row"><span class="label">Doc:</span><span>{{ $venta->cliente->ci_nit }}</span></div>
    @endif
    <div class="info-row"><span class="label">Tipo pago:</span><span>{{ ucfirst($venta->tipo_pago) }}</span></div>
    <div class="info-row"><span class="label">Usuario:</span><span>{{ $venta->usuario?->name ?? 'N/A' }}</span></div>

    <div class="line"></div>

    <table class="detalles">
        <thead>
            <tr>
                <th>Producto</th>
                <th style="text-align:center;">Cant</th>
                <th style="text-align:right;">Precio</th>
                <th style="text-align:right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detalles as $detalle)
                <tr>
                    <td class="prod">
                        {{ $detalle->inventario?->producto?->nombre_comercial ?? 'N/A' }}
                        @php $p = $detalle->inventario?->producto; @endphp
                        @if ($p && ($p->concentracion || $p->unidad_medida))
                            <br><small>{{ trim($p->concentracion . ' ' . $p->unidad_medida) }}</small>
                        @endif
                    </td>
                    <td class="cant">{{ $detalle->cantidad }}</td>
                    <td class="precio">
                        {{ $ajuste->divisa }}{{ number_format((float) $detalle->precio_venta_unidad, 2, '.', ',') }}
                    </td>
                    <td class="subtotal">
                        {{ $ajuste->divisa }}{{ number_format((float) $detalle->cantidad * (float) $detalle->precio_venta_unidad, 2, '.', ',') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Sin detalles</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="line-solid"></div>

    <div class="info-row" style="font-size:10pt;font-weight:bold;">
        <span>Total {{ $ajuste->divisa }}</span>
        <span>{{ number_format((float) $venta->total_venta, 2, '.', ',') }}</span>
    </div>
    <div class="info-row" style="font-size:7pt;font-style:italic;margin-top:1mm;">
        <span></span>
        <span>Son: {{ App\Helpers\NumeroALetra::convertir($venta->total_venta) }} {{ $ajuste->divisa }}</span>
    </div>

    @if (!empty($venta->notas))
        <div class="line"></div>
        <div class="nota">Nota: {{ $venta->notas }}</div>
    @endif

    <div class="line"></div>

    <div class="qr-wrap">
        <img src="{{ $qrDataUri }}" alt="QR" style="width:120px;height:120px;">
    </div>



    <div class="footer-text">
        {{ now()->format('d/m/Y H:i') }}<br>
        Gracias por su compra
    </div>
</body>

</html>
