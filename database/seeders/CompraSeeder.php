<?php

namespace Database\Seeders;

use App\Models\Arqueo;
use App\Models\ArqueoDetalle;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Inventario;
use App\Models\Lote;
use App\Models\Proveedor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CompraSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['id' => 1,  'nombre' => 'PARACET PLUS'],
            ['id' => 2,  'nombre' => 'IBUREL'],
            ['id' => 3,  'nombre' => 'AMOXILIN'],
            ['id' => 4,  'nombre' => 'CLARITRON'],
            ['id' => 5,  'nombre' => 'LORATEX'],
            ['id' => 6,  'nombre' => 'OMEPRAL'],
        ];

        $itemsCompra1 = [
            ['producto_id' => 1, 'cantidad' => 100, 'precio_compra' => 2.50, 'precio_venta' => 5.00, 'lote' => 'LOTE-001', 'vencimiento' => '2026-12-31'],
            ['producto_id' => 2, 'cantidad' => 50,  'precio_compra' => 3.00, 'precio_venta' => 6.00, 'lote' => 'LOTE-002', 'vencimiento' => '2026-11-30'],
            ['producto_id' => 3, 'cantidad' => 80,  'precio_compra' => 4.00, 'precio_venta' => 8.00, 'lote' => 'LOTE-003', 'vencimiento' => '2027-01-15'],
        ];

        $itemsCompra2 = [
            ['producto_id' => 4, 'cantidad' => 60,  'precio_compra' => 5.00, 'precio_venta' => 10.00, 'lote' => 'LOTE-004', 'vencimiento' => '2026-10-20'],
            ['producto_id' => 5, 'cantidad' => 90,  'precio_compra' => 1.50, 'precio_venta' => 3.00,  'lote' => 'LOTE-005', 'vencimiento' => '2026-09-10'],
            ['producto_id' => 6, 'cantidad' => 120, 'precio_compra' => 3.50, 'precio_venta' => 7.00,  'lote' => 'LOTE-006', 'vencimiento' => '2027-03-01'],
        ];

        $itemsCompra3 = [
            ['producto_id' => 1, 'cantidad' => 30, 'precio_compra' => 2.50, 'precio_venta' => 5.00, 'lote' => 'LOTE-EXP',  'vencimiento' => Carbon::now()->addDays(15)->toDateString()],
            ['producto_id' => 2, 'cantidad' => 20, 'precio_compra' => 3.00, 'precio_venta' => 6.00, 'lote' => 'LOTE-VENC', 'vencimiento' => Carbon::now()->subDays(10)->toDateString()],
        ];

        $itemsCompra4 = [];
        for ($i = 7; $i <= 16; $i++) {
            $itemsCompra4[] = [
                'producto_id' => $i,
                'cantidad' => rand(30, 100),
                'precio_compra' => round(rand(100, 500) / 100, 2),
                'precio_venta' => round(rand(300, 1500) / 100, 2),
                'lote' => 'LOTE-MASIVO-A' . str_pad($i - 6, 2, '0', STR_PAD_LEFT),
                'vencimiento' => Carbon::now()->addMonths(rand(3, 18))->toDateString(),
            ];
        }

        $itemsCompra5 = [];
        for ($i = 17; $i <= 26; $i++) {
            $itemsCompra5[] = [
                'producto_id' => $i,
                'cantidad' => rand(30, 100),
                'precio_compra' => round(rand(100, 500) / 100, 2),
                'precio_venta' => round(rand(300, 1500) / 100, 2),
                'lote' => 'LOTE-MASIVO-B' . str_pad($i - 16, 2, '0', STR_PAD_LEFT),
                'vencimiento' => Carbon::now()->addMonths(rand(3, 18))->toDateString(),
            ];
        }

        $this->crearCompra(1, 1, $itemsCompra1);
        $this->crearCompra(2, 2, $itemsCompra2);
        $this->crearCompra(1, 1, $itemsCompra3);
        $this->crearCompra(2, 1, $itemsCompra4);
        $this->crearCompra(1, 2, $itemsCompra5);
    }

    private function crearCompra(int $proveedorId, int $sucursalId, array $items): void
    {
        $total = array_sum(array_map(fn($i) => $i['cantidad'] * $i['precio_compra'], $items));

        $compra = Compra::create([
            'sucursal_id' => $sucursalId,
            'proveedor_id' => $proveedorId,
            'usuario_id' => 1,
            'fecha_compra' => Carbon::now()->subDays(rand(1, 30)),
            'total' => $total,
            'estado' => 'completada',
            'comprobante' => null,
            'nota' => null,
        ]);

        foreach ($items as $item) {
            $lote = Lote::create([
                'producto_id' => $item['producto_id'],
                'proveedor_id' => $proveedorId,
                'numero_lote' => $item['lote'],
                'fecha_vencimiento' => $item['vencimiento'],
                'fecha_fabricacion' => Carbon::now()->subMonths(3),
            ]);

            CompraDetalle::create([
                'compra_id' => $compra->id,
                'producto_id' => $item['producto_id'],
                'lote_id' => $lote->id,
                'precio_compra_unidad' => $item['precio_compra'],
                'precio_venta_unidad' => $item['precio_venta'],
                'porcentaje_ganancia_unidad' => round((($item['precio_venta'] - $item['precio_compra']) / $item['precio_compra']) * 100, 2),
                'cantidad' => $item['cantidad'],
            ]);

            Inventario::create([
                'compra_id' => $compra->id,
                'lote_id' => $lote->id,
                'ubicacion_fisica_id' => rand(1, 10),
                'sucursal_id' => $sucursalId,
                'producto_id' => $item['producto_id'],
                'precio_compra_unidad' => $item['precio_compra'],
                'precio_venta_unidad' => $item['precio_venta'],
                'stock_actual' => $item['cantidad'],
                'stock_minimo' => 10,
                'stock_maximo' => 200,
                'fecha_registro' => Carbon::now(),
                'estado' => 'compra',
            ]);
        }

        $proveedor = Proveedor::find($proveedorId);
        ArqueoDetalle::create([
            'arqueo_id' => 1,
            'tipo' => 'egreso',
            'concepto' => 'Compra #' . $compra->id . ' - ' . ($proveedor->nombre ?? 'Proveedor'),
            'monto' => $total,
            'referencia' => 'Compra #' . $compra->id,
        ]);
        Arqueo::find(1)->increment('total_egresos', $total);
    }
}
