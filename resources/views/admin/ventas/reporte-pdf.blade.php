<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte {{ ucfirst($tipo) }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 4px; }
        h2 { text-align: center; font-size: 14px; color: #666; margin-top: 0; font-weight: normal; }
        .filtros { text-align: center; font-size: 11px; color: #888; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0d6efd; color: #fff; padding: 6px 8px; font-size: 11px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) td { background: #f8f9fa; }
        .text-end { text-align: right; }
        .total-row td { font-weight: bold; background: #e9ecef !important; font-size: 12px; }
        .footer { text-align: center; font-size: 10px; color: #999; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 8px; }
    </style>
</head>
<body>
    <h1>{{ $ajuste->nombre_empresa ?? 'Farmacia' }}</h1>
    <h2>Reporte de {{ ucfirst($tipo) }}</h2>
    <div class="filtros">
        {{ now()->format('d/m/Y H:i') }}
        @if($fecha_desde) | Desde: {{ \Carbon\Carbon::parse($fecha_desde)->format('d/m/Y') }} @endif
        @if($fecha_hasta) | Hasta: {{ \Carbon\Carbon::parse($fecha_hasta)->format('d/m/Y') }} @endif
        @if(isset($cliente) && $cliente) | Cliente: {{ $cliente->nombre }} @endif
    </div>

    <table>
        <thead>
            <tr>
                @if($tipo === 'diario' || $tipo === 'general')
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Sucursal</th>
                    <th>Tipo Pago</th>
                    <th class="text-end">Total</th>
                @elseif($tipo === 'cliente')
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Sucursal</th>
                    <th>Tipo Pago</th>
                    <th class="text-end">Total</th>
                @elseif($tipo === 'producto' || $tipo === 'top_productos')
                    <th>Producto</th>
                    <th>Presentaci&oacute;n</th>
                    <th>Laboratorio</th>
                    <th>Categor&iacute;a</th>
                    <th class="text-end">Cantidad</th>
                    <th class="text-end">Total</th>
                @elseif($tipo === 'sucursal')
                    <th>Sucursal</th>
                    <th class="text-end">Ventas</th>
                    <th class="text-end">Total</th>
                @elseif($tipo === 'tipo_pago')
                    <th>Tipo Pago</th>
                    <th class="text-end">Ventas</th>
                    <th class="text-end">Total</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($registros as $r)
            <tr>
                @if($tipo === 'diario' || $tipo === 'general')
                    <td>{{ $r->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->fecha_venta)->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->cliente?->nombres_apellidos ?? 'Sin cliente' }}</td>
                    <td>{{ $r->sucursal?->nombre ?? 'Sin sucursal' }}</td>
                    <td>{{ ucfirst($r->tipo_pago) }}</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($r->total_venta, 2) }}</td>
                @elseif($tipo === 'cliente')
                    <td>{{ $r->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->fecha_venta)->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->cliente?->nombres_apellidos ?? 'Sin cliente' }}</td>
                    <td>{{ $r->sucursal?->nombre ?? 'Sin sucursal' }}</td>
                    <td>{{ ucfirst($r->tipo_pago) }}</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($r->total_venta, 2) }}</td>
                @elseif($tipo === 'producto' || $tipo === 'top_productos')
                    <td>{{ $r['producto'] }}</td>
                    <td>{{ trim(($r['concentracion'] ?? '') . ' ' . ($r['unidad_medida'] ?? '')) }}</td>
                    <td>{{ $r['laboratorio'] ?? '' }}</td>
                    <td>{{ $r['categoria'] ?? '' }}</td>
                    <td class="text-end">{{ number_format($r['cantidad'], 2) }}</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($r['total'], 2) }}</td>
                @elseif($tipo === 'sucursal')
                    <td>{{ $r['sucursal'] }}</td>
                    <td class="text-end">{{ $r['cantidad'] }}</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($r['total'], 2) }}</td>
                @elseif($tipo === 'tipo_pago')
                    <td>{{ $r['tipo_pago'] }}</td>
                    <td class="text-end">{{ $r['cantidad'] }}</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($r['total'], 2) }}</td>
                @endif
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#999;">Sin registros</td></tr>
            @endforelse
        </tbody>
        @if(count($registros))
        <tfoot>
            <tr class="total-row">
                @if(in_array($tipo, ['diario','general','cliente']))
                    <td colspan="4"></td>
                    <td class="text-end">Total {{ $total }} ventas</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($subtotal, 2) }}</td>
                @elseif(in_array($tipo, ['producto','top_productos']))
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="text-end">Total {{ $total }} unidades</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($subtotal, 2) }}</td>
                @else
                    <td></td>
                    <td class="text-end">Total {{ $total }} registros</td>
                    <td class="text-end">{{ $divisa }} {{ number_format($subtotal, 2) }}</td>
                @endif
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        {{ $ajuste->nombre_empresa ?? 'Farmacia' }} &mdash; Reporte generado {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>