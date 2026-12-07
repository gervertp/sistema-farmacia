<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes(['register' => false]);

// ============ DASHBOARD ============
Route::get('/home', [App\Http\Controllers\Admin::class, 'index'])->name('home')->middleware(['auth', 'can:ver dashboard']);
Route::get('/admin', [App\Http\Controllers\Admin::class, 'index'])->name('admin.index')->middleware(['auth', 'can:ver dashboard']);

// ============ PERFIL ============
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit')->middleware(['auth', 'can:ver perfil']);
Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update')->middleware(['auth', 'can:actualizar perfil']);
Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'password'])->name('profile.password')->middleware(['auth', 'can:cambiar contraseña']);

// ============ AJUSTES ============
Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.ajustes.index')->middleware(['auth', 'can:ver ajustes']);
Route::post('/admin/ajustes/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.ajustes.store')->middleware(['auth', 'can:guardar ajustes']);

// ============ ROLES ============
Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware(['auth', 'can:ver roles']);
Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware(['auth', 'can:guardar rol']);
Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware(['auth', 'can:actualizar rol']);
Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware(['auth', 'can:eliminar rol']);
Route::get('/admin/roles/{id}/permisos', [App\Http\Controllers\RoleController::class, 'permissions'])->name('admin.roles.permissions')->middleware(['auth', 'can:ver permisos']);
Route::put('/admin/roles/{id}/permisos/toggle', [App\Http\Controllers\RoleController::class, 'togglePermission'])->name('admin.roles.permissions.toggle')->middleware(['auth', 'can:actualizar permisos']);

// ============ USUARIOS ============
Route::get('/admin/users', [App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index')->middleware(['auth', 'can:ver usuarios']);
Route::post('/admin/users/create', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store')->middleware(['auth', 'can:guardar usuario']);
Route::put('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update')->middleware(['auth', 'can:actualizar usuario']);
Route::delete('/admin/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy')->middleware(['auth', 'can:eliminar usuario']);

// ============ SUCURSALES ============
Route::get('/admin/sucursales', [App\Http\Controllers\SucursalController::class, 'index'])->name('admin.sucursales.index')->middleware(['auth', 'can:ver sucursales']);
Route::post('/admin/sucursales/create', [App\Http\Controllers\SucursalController::class, 'store'])->name('admin.sucursales.store')->middleware(['auth', 'can:guardar sucursal']);
Route::put('/admin/sucursales/{id}', [App\Http\Controllers\SucursalController::class, 'update'])->name('admin.sucursales.update')->middleware(['auth', 'can:actualizar sucursal']);
Route::delete('/admin/sucursales/{id}', [App\Http\Controllers\SucursalController::class, 'destroy'])->name('admin.sucursales.destroy')->middleware(['auth', 'can:eliminar sucursal']);

// ============ UBICACIONES ============
Route::get('/admin/ubicacion-fisicas', [App\Http\Controllers\UbicacionFisicaController::class, 'index'])->name('admin.ubicacion_fisicas.index')->middleware(['auth', 'can:ver ubicaciones']);
Route::post('/admin/ubicacion-fisicas/create', [App\Http\Controllers\UbicacionFisicaController::class, 'store'])->name('admin.ubicacion_fisicas.store')->middleware(['auth', 'can:guardar ubicacion']);
Route::put('/admin/ubicacion-fisicas/{id}', [App\Http\Controllers\UbicacionFisicaController::class, 'update'])->name('admin.ubicacion_fisicas.update')->middleware(['auth', 'can:actualizar ubicacion']);
Route::delete('/admin/ubicacion-fisicas/{id}', [App\Http\Controllers\UbicacionFisicaController::class, 'destroy'])->name('admin.ubicacion_fisicas.destroy')->middleware(['auth', 'can:eliminar ubicacion']);

// ============ CATEGORIAS ============
Route::get('/admin/categorias', [App\Http\Controllers\CategoriaController::class, 'index'])->name('admin.categorias.index')->middleware(['auth', 'can:ver categorias']);
Route::post('/admin/categorias/create', [App\Http\Controllers\CategoriaController::class, 'store'])->name('admin.categorias.store')->middleware(['auth', 'can:guardar categoria']);
Route::put('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'update'])->name('admin.categorias.update')->middleware(['auth', 'can:actualizar categoria']);
Route::delete('/admin/categorias/{id}', [App\Http\Controllers\CategoriaController::class, 'destroy'])->name('admin.categorias.destroy')->middleware(['auth', 'can:eliminar categoria']);

// ============ LABORATORIOS ============
Route::get('/admin/laboratorios', [App\Http\Controllers\LaboratorioController::class, 'index'])->name('admin.laboratorios.index')->middleware(['auth', 'can:ver laboratorios']);
Route::post('/admin/laboratorios/create', [App\Http\Controllers\LaboratorioController::class, 'store'])->name('admin.laboratorios.store')->middleware(['auth', 'can:guardar laboratorio']);
Route::put('/admin/laboratorios/{id}', [App\Http\Controllers\LaboratorioController::class, 'update'])->name('admin.laboratorios.update')->middleware(['auth', 'can:actualizar laboratorio']);
Route::delete('/admin/laboratorios/{id}', [App\Http\Controllers\LaboratorioController::class, 'destroy'])->name('admin.laboratorios.destroy')->middleware(['auth', 'can:eliminar laboratorio']);

// ============ FORMAS FARMACÉUTICAS ============
Route::get('/admin/forma-farmaceuticas', [App\Http\Controllers\FormaFarmaceuticaController::class, 'index'])->name('admin.forma_farmaceuticas.index')->middleware(['auth', 'can:ver formas farmaceuticas']);
Route::post('/admin/forma-farmaceuticas/create', [App\Http\Controllers\FormaFarmaceuticaController::class, 'store'])->name('admin.forma_farmaceuticas.store')->middleware(['auth', 'can:guardar forma farmaceutica']);
Route::put('/admin/forma-farmaceuticas/{id}', [App\Http\Controllers\FormaFarmaceuticaController::class, 'update'])->name('admin.forma_farmaceuticas.update')->middleware(['auth', 'can:actualizar forma farmaceutica']);
Route::delete('/admin/forma-farmaceuticas/{id}', [App\Http\Controllers\FormaFarmaceuticaController::class, 'destroy'])->name('admin.forma_farmaceuticas.destroy')->middleware(['auth', 'can:eliminar forma farmaceutica']);

// ============ PRESENTACIONES ============
Route::get('/admin/presentaciones', [App\Http\Controllers\PresentacionController::class, 'index'])->name('admin.presentaciones.index')->middleware(['auth', 'can:ver presentaciones']);
Route::post('/admin/presentaciones/create', [App\Http\Controllers\PresentacionController::class, 'store'])->name('admin.presentaciones.store')->middleware(['auth', 'can:guardar presentacion']);
Route::put('/admin/presentaciones/{id}', [App\Http\Controllers\PresentacionController::class, 'update'])->name('admin.presentaciones.update')->middleware(['auth', 'can:actualizar presentacion']);
Route::delete('/admin/presentaciones/{id}', [App\Http\Controllers\PresentacionController::class, 'destroy'])->name('admin.presentaciones.destroy')->middleware(['auth', 'can:eliminar presentacion']);

// ============ EMPLEADOS ============
Route::get('/admin/empleados', [App\Http\Controllers\EmpleadoController::class, 'index'])->name('admin.empleados.index')->middleware(['auth', 'can:ver empleados']);
Route::post('/admin/empleados/create', [App\Http\Controllers\EmpleadoController::class, 'store'])->name('admin.empleados.store')->middleware(['auth', 'can:guardar empleado']);
Route::put('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'update'])->name('admin.empleados.update')->middleware(['auth', 'can:actualizar empleado']);
Route::delete('/admin/empleados/{id}', [App\Http\Controllers\EmpleadoController::class, 'destroy'])->name('admin.empleados.destroy')->middleware(['auth', 'can:eliminar empleado']);

// ============ PRODUCTOS ============
Route::get('/admin/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('admin.productos.index')->middleware(['auth', 'can:ver productos']);
Route::get('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'create'])->name('admin.productos.create')->middleware(['auth', 'can:ver formulario crear producto']);
Route::post('/admin/productos/create', [App\Http\Controllers\ProductoController::class, 'store'])->name('admin.productos.store')->middleware(['auth', 'can:guardar producto']);
Route::get('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'show'])->name('admin.productos.show')->middleware(['auth', 'can:ver detalle producto']);
Route::get('/admin/productos/{id}/edit', [App\Http\Controllers\ProductoController::class, 'edit'])->name('admin.productos.edit')->middleware(['auth', 'can:ver formulario editar producto']);
Route::put('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->name('admin.productos.update')->middleware(['auth', 'can:actualizar producto']);
Route::delete('/admin/productos/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->name('admin.productos.destroy')->middleware(['auth', 'can:eliminar producto']);

// ============ PROVEEDORES ============
Route::get('/admin/proveedores', [App\Http\Controllers\ProveedorController::class, 'index'])->name('admin.proveedores.index')->middleware(['auth', 'can:ver proveedores']);
Route::post('/admin/proveedores/create', [App\Http\Controllers\ProveedorController::class, 'store'])->name('admin.proveedores.store')->middleware(['auth', 'can:guardar proveedor']);
Route::put('/admin/proveedores/{id}', [App\Http\Controllers\ProveedorController::class, 'update'])->name('admin.proveedores.update')->middleware(['auth', 'can:actualizar proveedor']);
Route::delete('/admin/proveedores/{id}', [App\Http\Controllers\ProveedorController::class, 'destroy'])->name('admin.proveedores.destroy')->middleware(['auth', 'can:eliminar proveedor']);

// ============ CLIENTES ============
Route::get('/admin/clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.clientes.index')->middleware(['auth', 'can:ver clientes']);
Route::get('/admin/clientes/select2', [App\Http\Controllers\ClienteController::class, 'select2'])->name('admin.clientes.select2')->middleware(['auth', 'can:buscar clientes select2']);
Route::post('/admin/clientes/create', [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.clientes.store')->middleware(['auth', 'can:guardar cliente']);
Route::put('/admin/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'update'])->name('admin.clientes.update')->middleware(['auth', 'can:actualizar cliente']);
Route::delete('/admin/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('admin.clientes.destroy')->middleware(['auth', 'can:eliminar cliente']);

// ============ LOTES ============
Route::get('/admin/lotes', [App\Http\Controllers\LoteController::class, 'index'])->name('admin.lotes.index')->middleware(['auth', 'can:ver lotes']);
Route::get('/admin/lotes/{id}', [App\Http\Controllers\LoteController::class, 'show'])->name('admin.lotes.show')->middleware(['auth', 'can:ver detalle lote']);

// ============ ÓRDENES DE COMPRA ============
Route::get('/admin/ordenes_compra', [App\Http\Controllers\CompraTmpController::class, 'index'])->name('admin.ordenes_compra.index')->middleware(['auth', 'can:ver ordenes compra']);
Route::get('/admin/ordenes_compra/create', [App\Http\Controllers\CompraTmpController::class, 'create'])->name('admin.ordenes_compra.create')->middleware(['auth', 'can:ver formulario crear orden compra']);
Route::post('/admin/ordenes_compra/create', [App\Http\Controllers\CompraTmpController::class, 'store'])->name('admin.ordenes_compra.store')->middleware(['auth', 'can:guardar orden compra']);
Route::get('/admin/ordenes_compra/compra/{id}', [App\Http\Controllers\CompraTmpController::class, 'show'])->name('admin.ordenes_compra.show')->middleware(['auth', 'can:ver detalle orden compra']);
Route::get('/admin/ordenes_compra/compra/{id}/edit', [App\Http\Controllers\CompraTmpController::class, 'edit'])->name('admin.ordenes_compra.edit')->middleware(['auth', 'can:ver formulario editar orden compra']);
Route::put('/admin/ordenes_compra/{id}', [App\Http\Controllers\CompraTmpController::class, 'update'])->name('admin.ordenes_compra.update')->middleware(['auth', 'can:actualizar orden compra']);
Route::delete('/admin/ordenes_compra/{id}', [App\Http\Controllers\CompraTmpController::class, 'destroy'])->name('admin.ordenes_compra.destroy')->middleware(['auth', 'can:eliminar orden compra']);
Route::post('/admin/ordenes_compra/items/add', [App\Http\Controllers\CompraTmpController::class, 'addItems'])->name('admin.ordenes_compra.addItems')->middleware(['auth', 'can:agregar item orden compra']);
Route::put('/admin/ordenes_compra/items/{itemId}', [App\Http\Controllers\CompraTmpController::class, 'updateItem'])->name('admin.ordenes_compra.updateItem')->middleware(['auth', 'can:actualizar item orden compra']);
Route::delete('/admin/ordenes_compra/items/{itemId}', [App\Http\Controllers\CompraTmpController::class, 'removeItem'])->name('admin.ordenes_compra.removeItem')->middleware(['auth', 'can:eliminar item orden compra']);
Route::delete('/admin/ordenes_compra/items', [App\Http\Controllers\CompraTmpController::class, 'clearItems'])->name('admin.ordenes_compra.clearItems')->middleware(['auth', 'can:limpiar items orden compra']);
Route::post('/admin/ordenes_compra/{id}/send-email', [App\Http\Controllers\CompraTmpController::class, 'sendEmail'])->name('admin.ordenes_compra.sendEmail')->middleware(['auth', 'can:enviar email orden compra']);
Route::get('/admin/ordenes_compra/{id}/send-whatsapp', [App\Http\Controllers\CompraTmpController::class, 'sendWhatsapp'])->name('admin.ordenes_compra.sendWhatsapp')->middleware(['auth', 'can:enviar whatsapp orden compra']);

// ============ COMPRAS (DETALLE/CARRITO) ============
Route::post('/admin/compras/{compra_id}/items/add', [App\Http\Controllers\CompraDetalleController::class, 'addItem'])->name('admin.compras.items.add')->middleware(['auth', 'can:agregar item compra']);
Route::put('/admin/compras/{compra_id}/items/{item_id}', [App\Http\Controllers\CompraDetalleController::class, 'updateItem'])->name('admin.compras.items.update')->middleware(['auth', 'can:actualizar item compra']);
Route::delete('/admin/compras/{compra_id}/items/{item_id}', [App\Http\Controllers\CompraDetalleController::class, 'removeItem'])->name('admin.compras.items.remove')->middleware(['auth', 'can:eliminar item compra']);
Route::delete('/admin/compras/{compra_id}/items', [App\Http\Controllers\CompraDetalleController::class, 'clearItems'])->name('admin.compras.items.clear')->middleware(['auth', 'can:limpiar items compra']);

// ============ COMPRAS ============
Route::get('/admin/compras', [App\Http\Controllers\CompraController::class, 'index'])->name('admin.compras.index')->middleware(['auth', 'can:ver compras']);
Route::get('/admin/compras/{id}/create', [App\Http\Controllers\CompraController::class, 'create'])->name('admin.compras.create')->middleware(['auth', 'can:ver formulario crear compra']);
Route::post('/admin/compras/{id}/create', [App\Http\Controllers\CompraController::class, 'store'])->name('admin.compras.store')->middleware(['auth', 'can:guardar compra']);
Route::post('/admin/compras/{id}/create/lote', [App\Http\Controllers\CompraController::class, 'create_lote'])->name('admin.compras.create.lote')->middleware(['auth', 'can:guardar lote desde compra']);
Route::get('/admin/compras/{id}', [App\Http\Controllers\CompraController::class, 'show'])->name('admin.compras.show')->middleware(['auth', 'can:ver detalle compra']);
Route::get('/admin/compras/{id}/edit', [App\Http\Controllers\CompraController::class, 'edit'])->name('admin.compras.edit')->middleware(['auth', 'can:ver formulario editar compra']);
Route::put('/admin/compras/{id}', [App\Http\Controllers\CompraController::class, 'update'])->name('admin.compras.update')->middleware(['auth', 'can:actualizar compra']);
Route::delete('/admin/compras/{id}', [App\Http\Controllers\CompraController::class, 'destroy'])->name('admin.compras.destroy')->middleware(['auth', 'can:eliminar compra']);

// ============ SELECT2 ============
Route::get('/admin/productos/select2', [App\Http\Controllers\InventarioController::class, 'productosSelect2'])->name('admin.productos.select2')->middleware(['auth', 'can:buscar productos select2']);
Route::get('/admin/inventarios/select2', [App\Http\Controllers\InventarioController::class, 'inventariosSelect2'])->name('admin.inventarios.select2')->middleware(['auth', 'can:buscar inventarios select2']);

// ============ INVENTARIO ============
Route::get('/admin/inventarios', [App\Http\Controllers\InventarioController::class, 'index'])->name('admin.inventarios.index')->middleware(['auth', 'can:ver inventario panel']);
Route::get('/admin/inventarios/resumen', [App\Http\Controllers\InventarioController::class, 'resumen'])->name('admin.inventarios.resumen')->middleware(['auth', 'can:ver inventario resumen']);
Route::get('/admin/inventarios/existencias', [App\Http\Controllers\InventarioController::class, 'existencias'])->name('admin.inventarios.existencias')->middleware(['auth', 'can:ver inventario existencias']);
Route::get('/admin/inventarios/movimientos', [App\Http\Controllers\InventarioController::class, 'movimientos'])->name('admin.inventarios.movimientos')->middleware(['auth', 'can:ver inventario movimientos']);
Route::get('/admin/inventarios/ajustes', [App\Http\Controllers\InventarioController::class, 'ajustesIndex'])->name('admin.inventarios.ajustes.index')->middleware(['auth', 'can:ver inventario ajustes']);
Route::get('/admin/inventarios/ajustes/create', [App\Http\Controllers\InventarioController::class, 'ajustesCreate'])->name('admin.inventarios.ajustes.create')->middleware(['auth', 'can:ver formulario crear ajuste inventario']);
Route::post('/admin/inventarios/ajustes', [App\Http\Controllers\InventarioController::class, 'ajustesStore'])->name('admin.inventarios.ajustes.store')->middleware(['auth', 'can:guardar ajuste inventario']);
Route::delete('/admin/inventarios/ajustes/{id}', [App\Http\Controllers\InventarioController::class, 'ajustesDestroy'])->name('admin.inventarios.ajustes.destroy')->middleware(['auth', 'can:eliminar ajuste inventario']);
Route::get('/admin/inventarios/kardex', [App\Http\Controllers\InventarioController::class, 'kardex'])->name('admin.inventarios.kardex')->middleware(['auth', 'can:ver inventario kardex']);
Route::get('/admin/inventarios/lotes-vencimiento', [App\Http\Controllers\InventarioController::class, 'lotesVencimiento'])->name('admin.inventarios.lotesVencimiento')->middleware(['auth', 'can:ver inventario lotes vencimiento']);
Route::get('/admin/inventarios/traslados', [App\Http\Controllers\InventarioController::class, 'traslados'])->name('admin.inventarios.traslados')->middleware(['auth', 'can:ver inventario traslados']);
Route::get('/admin/inventarios/traslados/create', [App\Http\Controllers\InventarioController::class, 'trasladosCreate'])->name('admin.inventarios.traslados.create')->middleware(['auth', 'can:ver formulario crear traslado inventario']);
Route::post('/admin/inventarios/traslados', [App\Http\Controllers\InventarioController::class, 'trasladosStore'])->name('admin.inventarios.traslados.store')->middleware(['auth', 'can:guardar traslado inventario']);
Route::get('/admin/inventarios/traslados/{id}', [App\Http\Controllers\InventarioController::class, 'trasladosShow'])->name('admin.inventarios.traslados.show')->middleware(['auth', 'can:ver detalle traslado inventario']);
Route::post('/admin/inventarios/traslados/{id}/recibir', [App\Http\Controllers\InventarioController::class, 'trasladosRecibir'])->name('admin.inventarios.traslados.recibir')->middleware(['auth', 'can:recibir traslado inventario']);
Route::post('/admin/inventarios/traslados/{id}/cancelar', [App\Http\Controllers\InventarioController::class, 'trasladosCancelar'])->name('admin.inventarios.traslados.cancelar')->middleware(['auth', 'can:cancelar traslado inventario']);
Route::get('/admin/inventarios/reportes', [App\Http\Controllers\InventarioController::class, 'reportes'])->name('admin.inventarios.reportes')->middleware(['auth', 'can:ver inventario reportes']);

// ============ CAJAS ============
Route::get('/admin/cajas', [App\Http\Controllers\CajaController::class, 'index'])->name('admin.cajas.index')->middleware(['auth', 'can:ver cajas']);
Route::post('/admin/cajas/create', [App\Http\Controllers\CajaController::class, 'store'])->name('admin.cajas.store')->middleware(['auth', 'can:guardar caja']);
Route::put('/admin/cajas/{id}', [App\Http\Controllers\CajaController::class, 'update'])->name('admin.cajas.update')->middleware(['auth', 'can:actualizar caja']);
Route::delete('/admin/cajas/{id}', [App\Http\Controllers\CajaController::class, 'destroy'])->name('admin.cajas.destroy')->middleware(['auth', 'can:eliminar caja']);

// ============ ARQUEOS ============
Route::get('/admin/arqueos', [App\Http\Controllers\ArqueoController::class, 'index'])->name('admin.arqueos.index')->middleware(['auth', 'can:ver arqueos']);
Route::get('/admin/arqueos/create', [App\Http\Controllers\ArqueoController::class, 'create'])->name('admin.arqueos.create')->middleware(['auth', 'can:ver formulario crear arqueo']);
Route::post('/admin/arqueos/store', [App\Http\Controllers\ArqueoController::class, 'store'])->name('admin.arqueos.store')->middleware(['auth', 'can:guardar arqueo']);
Route::get('/admin/arqueos/{id}', [App\Http\Controllers\ArqueoController::class, 'show'])->name('admin.arqueos.show')->middleware(['auth', 'can:ver detalle arqueo']);
Route::get('/admin/arqueos/{id}/cerrar', [App\Http\Controllers\ArqueoController::class, 'cerrar'])->name('admin.arqueos.cerrar')->middleware(['auth', 'can:ver formulario cerrar arqueo']);
Route::put('/admin/arqueos/{id}/cerrar', [App\Http\Controllers\ArqueoController::class, 'cerrarUpdate'])->name('admin.arqueos.cerrar.update')->middleware(['auth', 'can:cerrar arqueo']);
Route::get('/admin/arqueos/{id}/edit', [App\Http\Controllers\ArqueoController::class, 'edit'])->name('admin.arqueos.edit')->middleware(['auth', 'can:ver formulario editar arqueo']);
Route::put('/admin/arqueos/{id}', [App\Http\Controllers\ArqueoController::class, 'update'])->name('admin.arqueos.update')->middleware(['auth', 'can:actualizar arqueo']);
Route::delete('/admin/arqueos/{id}', [App\Http\Controllers\ArqueoController::class, 'destroy'])->name('admin.arqueos.destroy')->middleware(['auth', 'can:eliminar arqueo']);
Route::post('/admin/arqueos/{arqueo_id}/detalles/store', [App\Http\Controllers\ArqueoDetalleController::class, 'store'])->name('admin.arqueos.detalles.store')->middleware(['auth', 'can:guardar detalle arqueo']);
Route::put('/admin/arqueos/{arqueo_id}/detalles/{id}', [App\Http\Controllers\ArqueoDetalleController::class, 'update'])->name('admin.arqueos.detalles.update')->middleware(['auth', 'can:actualizar detalle arqueo']);
Route::delete('/admin/arqueos/{arqueo_id}/detalles/{id}', [App\Http\Controllers\ArqueoDetalleController::class, 'destroy'])->name('admin.arqueos.detalles.destroy')->middleware(['auth', 'can:eliminar detalle arqueo']);

// ============ VENTAS (CARRITO) ============
Route::get('/admin/carrito_ventas/create', [App\Http\Controllers\VentaTmpController::class, 'create'])->name('admin.carrito_ventas.create')->middleware(['auth', 'can:ver formulario crear venta']);
Route::get('/admin/carrito_ventas/checkout', [App\Http\Controllers\VentaTmpController::class, 'checkout'])->name('admin.carrito_ventas.checkout')->middleware(['auth', 'can:ver checkout venta']);
Route::post('/admin/carrito_ventas/create', [App\Http\Controllers\VentaTmpController::class, 'store'])->name('admin.carrito_ventas.store')->middleware(['auth', 'can:guardar venta']);
Route::post('/admin/carrito_ventas/items/add', [App\Http\Controllers\VentaTmpController::class, 'addItems'])->name('admin.carrito_ventas.addItems')->middleware(['auth', 'can:agregar item venta']);
Route::put('/admin/carrito_ventas/items/{itemId}', [App\Http\Controllers\VentaTmpController::class, 'updateItem'])->name('admin.carrito_ventas.updateItem')->middleware(['auth', 'can:actualizar item venta']);
Route::delete('/admin/carrito_ventas/items', [App\Http\Controllers\VentaTmpController::class, 'clearItems'])->name('admin.carrito_ventas.clearItems')->middleware(['auth', 'can:limpiar items venta']);
Route::delete('/admin/carrito_ventas/items/{itemId}', [App\Http\Controllers\VentaTmpController::class, 'removeItem'])->name('admin.carrito_ventas.removeItem')->middleware(['auth', 'can:eliminar item venta']);
Route::get('/admin/carrito_ventas/venta/{id}/edit', [App\Http\Controllers\VentaTmpController::class, 'edit'])->name('admin.carrito_ventas.edit')->middleware(['auth', 'can:ver formulario editar venta']);
Route::put('/admin/carrito_ventas/{id}', [App\Http\Controllers\VentaTmpController::class, 'update'])->name('admin.carrito_ventas.update')->middleware(['auth', 'can:actualizar venta']);

// ============ VENTAS (EMITIDAS) ============
Route::get('/admin/ventas', [App\Http\Controllers\VentaController::class, 'index'])->name('admin.ventas.index')->middleware(['auth', 'can:ver ventas']);
Route::get('/admin/ventas/historial', [App\Http\Controllers\VentaHistorialController::class, 'index'])->name('admin.ventas.historial')->middleware(['auth', 'can:ver historial ventas']);
Route::get('/admin/ventas/exportar', [App\Http\Controllers\VentaController::class, 'exportar'])->name('admin.ventas.exportar')->middleware(['auth', 'can:exportar ventas']);
Route::get('/admin/ventas/reportes', [App\Http\Controllers\VentaController::class, 'reportes'])->name('admin.ventas.reportes')->middleware(['auth', 'can:ver reportes ventas']);
Route::get('/admin/ventas/reportes/ver', [App\Http\Controllers\VentaController::class, 'reporte'])->name('admin.ventas.reporte')->middleware(['auth', 'can:ver reporte ventas']);
Route::get('/admin/ventas/{venta}', [App\Http\Controllers\VentaController::class, 'show'])->name('admin.ventas.show')->middleware(['auth', 'can:ver detalle venta']);
Route::post('/admin/ventas/{venta}/cancelar', [App\Http\Controllers\VentaController::class, 'cancel'])->name('admin.ventas.cancel')->middleware(['auth', 'can:cancelar venta']);
Route::get('/admin/ventas/{venta}/imprimir', [App\Http\Controllers\VentaController::class, 'imprimir'])->name('admin.ventas.imprimir')->middleware(['auth', 'can:imprimir venta']);
Route::get('/admin/ventas/{venta}/imprimir/ticket', [App\Http\Controllers\VentaController::class, 'imprimirTicket'])->name('admin.ventas.imprimir-ticket')->middleware(['auth', 'can:imprimir ticket venta']);
