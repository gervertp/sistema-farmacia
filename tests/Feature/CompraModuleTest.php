<?php

namespace Tests\Feature;

use App\Models\Ajuste;
use App\Models\Arqueo;
use App\Models\Caja;
use App\Models\Categoria;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\CompraTmp;
use App\Models\FormaFarmaceutica;
use App\Models\Laboratorio;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Presentacion;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\UbicacionFisica;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class CompraModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware();
    }

    protected function createBaseData(): array
    {
        $user = User::factory()->create();
        $sucursal = Sucursal::factory()->create();
        $proveedor = Proveedor::factory()->create();
        $categoria = Categoria::factory()->create();
        $laboratorio = Laboratorio::factory()->create();
        $formaFarmaceutica = FormaFarmaceutica::factory()->create();
        $presentacion = Presentacion::factory()->create();
        $producto = Producto::factory()->create([
            'categoria_id' => $categoria->id,
            'laboratorio_id' => $laboratorio->id,
            'forma_farmaceutica_id' => $formaFarmaceutica->id,
            'presentacion_id' => $presentacion->id,
        ]);
        $lote = Lote::factory()->create([
            'producto_id' => $producto->id,
            'proveedor_id' => $proveedor->id,
        ]);
        $ubicacion = UbicacionFisica::factory()->create([
            'sucursal_id' => $sucursal->id,
        ]);

        Ajuste::create([
            'nombre' => 'Test Ajuste',
            'descripcion' => 'Ajuste de prueba',
            'direccion' => 'Calle Falsa 123',
            'telefono' => '+1234567890',
            'email' => 'test@example.com',
            'divisa' => 'USD',
            'logo' => null,
            'web' => 'https://example.com',
        ]);

        return compact(
            'user',
            'sucursal',
            'proveedor',
            'categoria',
            'laboratorio',
            'formaFarmaceutica',
            'presentacion',
            'producto',
            'lote',
            'ubicacion'
        );
    }

    public function test_temporary_purchase_item_crud_flow()
    {
        $data = $this->createBaseData();
        $this->actingAs($data['user']);

        $response = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->postJson(route('admin.ordenes_compra.addItems'), [
                'sucursal_id' => $data['sucursal']->id,
                'producto_id' => $data['producto']->id,
            ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true, 'message' => 'Producto agregado']);

        $itemId = $response->json('item_id');
        $this->assertDatabaseHas('compra_tmps', [
            'id' => $itemId,
            'usuario_id' => $data['user']->id,
            'producto_id' => $data['producto']->id,
        ]);

        $updateResponse = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->putJson(route('admin.ordenes_compra.updateItem', $itemId), [
                'cantidad' => 5,
                'precio_compra_unidad' => 10,
                'precio_venta_unidad' => 12,
                'porcentaje_ganancia_unidad' => 20,
            ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true, 'message' => 'Producto actualizado']);

        $this->assertDatabaseHas('compra_tmps', [
            'id' => $itemId,
            'cantidad' => 5,
            'precio_compra_unidad' => 10.00,
        ]);

        $request = Request::create('/admin/ordenes_compra/items', 'DELETE', [
            'item_ids' => [$itemId],
        ]);
        $request->setUserResolver(fn () => $data['user']);

        $clearResponse = app(\App\Http\Controllers\CompraTmpController::class)->clearItems($request);

        $this->assertSame(200, $clearResponse->getStatusCode());
        $this->assertSame(1, $clearResponse->original['deleted_count']);

        $this->assertDatabaseMissing('compra_tmps', ['id' => $itemId]);
    }

    public function test_purchase_detail_and_order_finalization_flow()
    {
        $data = $this->createBaseData();
        $this->actingAs($data['user']);

        $compra = Compra::create([
            'sucursal_id' => $data['sucursal']->id,
            'proveedor_id' => $data['proveedor']->id,
            'usuario_id' => $data['user']->id,
            'fecha_compra' => now()->toDateString(),
            'total' => 0,
            'estado' => 'pendiente',
            'comprobante' => null,
            'nota' => null,
        ]);

        $addItemResponse = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->postJson(route('admin.compras.items.add', $compra->id), [
                'producto_id' => $data['producto']->id,
            ]);

        $addItemResponse->assertStatus(201)
            ->assertJson(['success' => true, 'message' => 'Producto agregado']);

        $detalleId = $addItemResponse->json('item_id');
        $this->assertDatabaseHas('compra_detalles', [
            'id' => $detalleId,
            'compra_id' => $compra->id,
            'producto_id' => $data['producto']->id,
        ]);

        $updateDetalleResponse = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->putJson(route('admin.compras.items.update', [$compra->id, $detalleId]), [
                'cantidad' => 3,
                'precio_compra_unidad' => 15,
                'precio_venta_unidad' => 20,
                'lote_id' => $data['lote']->id,
                'ubicacion_fisica_id' => $data['ubicacion']->id,
            ]);

        $updateDetalleResponse->assertOk()
            ->assertJson(['success' => true, 'message' => 'Producto actualizado']);

        $this->assertDatabaseHas('compra_detalles', [
            'id' => $detalleId,
            'cantidad' => 3,
            'precio_compra_unidad' => 15.00,
        ]);

        $this->assertDatabaseHas('inventarios', [
            'lote_id' => $data['lote']->id,
            'producto_id' => $data['producto']->id,
            'sucursal_id' => $data['sucursal']->id,
        ]);

        $caja = Caja::create([
            'sucursal_id' => $data['sucursal']->id,
            'nombre' => 'Caja Principal',
            'estado' => 'abierta',
        ]);

        Arqueo::create([
            'caja_id' => $caja->id,
            'usuario_id' => $data['user']->id,
            'sucursal_id' => $data['sucursal']->id,
            'fecha_apertura' => now(),
            'monto_inicial' => 500,
            'total_ingresos' => 0,
            'total_egresos' => 0,
            'monto_contado' => 0,
            'diferencia' => 0,
            'estado' => 'abierto',
        ]);

        $storeResponse = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->postJson(route('admin.compras.store', $compra->id), [
                'sucursal_id' => $data['sucursal']->id,
                'proveedor_id' => $data['proveedor']->id,
                'comprobante' => 'COM-123',
                'nota' => 'Finalizando compra',
                'carrito' => json_encode([
                    [
                        'id' => $detalleId,
                        'producto_id' => $data['producto']->id,
                        'cantidad' => 3,
                        'precio_compra' => 15,
                        'precio_venta' => 20,
                        'porcentaje_ganancia' => 33.33,
                        'lote_id' => $data['lote']->id,
                        'ubicacion_fisica_id' => $data['ubicacion']->id,
                        'stock_minimo' => 1,
                        'stock_maximo' => 10,
                    ],
                ]),
            ]);

        $storeResponse->assertOk()
            ->assertJson(['success' => true, 'message' => 'Compra registrada exitosamente']);

        $this->assertDatabaseHas('compras', [
            'id' => $compra->id,
            'estado' => 'completada',
            'total' => 45.00,
            'comprobante' => 'COM-123',
        ]);

        $deleteResponse = $this->delete(route('admin.compras.destroy', $compra->id));
        $deleteResponse->assertRedirect(route('admin.compras.index'));

        $this->assertDatabaseMissing('compras', ['id' => $compra->id]);
    }

    public function test_purchase_finalization_requires_open_arqueo_for_branch()
    {
        $data = $this->createBaseData();
        $this->actingAs($data['user']);

        $compra = Compra::create([
            'sucursal_id' => $data['sucursal']->id,
            'proveedor_id' => $data['proveedor']->id,
            'usuario_id' => $data['user']->id,
            'fecha_compra' => now()->toDateString(),
            'total' => 0,
            'estado' => 'pendiente',
        ]);

        $response = $this->withSession(['_token' => csrf_token()])
            ->withHeaders(['X-CSRF-TOKEN' => csrf_token()])
            ->postJson(route('admin.compras.store', $compra->id), [
                'sucursal_id' => $data['sucursal']->id,
                'proveedor_id' => $data['proveedor']->id,
                'carrito' => json_encode([
                    [
                        'producto_id' => $data['producto']->id,
                        'cantidad' => 2,
                        'precio_compra' => 10,
                        'precio_venta' => 15,
                        'lote_id' => $data['lote']->id,
                        'ubicacion_fisica_id' => $data['ubicacion']->id,
                    ],
                ]),
            ]);

        $response->assertStatus(422)
            ->assertJson(['success' => false]);
    }
}
