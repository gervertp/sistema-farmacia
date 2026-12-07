<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::firstOrCreate(['name' => 'SUPER ADMIN', 'guard_name' => 'web']);
        $admin      = Role::firstOrCreate(['name' => 'ADMINISTRADOR', 'guard_name' => 'web']);
        $contador   = Role::firstOrCreate(['name' => 'CONTADOR', 'guard_name' => 'web']);
        $vendedor   = Role::firstOrCreate(['name' => 'VENDEDOR', 'guard_name' => 'web']);
        $empleado   = Role::firstOrCreate(['name' => 'EMPLEADO', 'guard_name' => 'web']);

        $todos       = [$superAdmin, $admin, $contador, $vendedor, $empleado];
        $adminSup    = [$superAdmin, $admin];
        $sinEmpleado = [$superAdmin, $admin, $contador, $vendedor];
        $soloAdmin   = [$superAdmin, $admin];

        // ===================== DASHBOARD =====================
        Permission::create(['name' => 'ver dashboard'])->syncRoles($todos);

        // ===================== PERFIL =====================
        Permission::create(['name' => 'ver perfil'])->syncRoles($todos);
        Permission::create(['name' => 'actualizar perfil'])->syncRoles($todos);
        Permission::create(['name' => 'cambiar contraseña'])->syncRoles($todos);

        // ===================== AJUSTES =====================
        Permission::create(['name' => 'ver ajustes'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar ajustes'])->syncRoles($superAdmin);

        // ===================== ROLES =====================
        Permission::create(['name' => 'ver roles'])->syncRoles($superAdmin);
        Permission::create(['name' => 'guardar rol'])->syncRoles($superAdmin);
        Permission::create(['name' => 'actualizar rol'])->syncRoles($superAdmin);
        Permission::create(['name' => 'eliminar rol'])->syncRoles($superAdmin);
        Permission::create(['name' => 'ver permisos'])->syncRoles($superAdmin);
        Permission::create(['name' => 'actualizar permisos'])->syncRoles($superAdmin);

        // ===================== USUARIOS =====================
        Permission::create(['name' => 'ver usuarios'])->syncRoles($superAdmin);
        Permission::create(['name' => 'guardar usuario'])->syncRoles($superAdmin);
        Permission::create(['name' => 'actualizar usuario'])->syncRoles($superAdmin);
        Permission::create(['name' => 'eliminar usuario'])->syncRoles($superAdmin);

        // ===================== SUCURSALES =====================
        Permission::create(['name' => 'ver sucursales'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar sucursal'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar sucursal'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar sucursal'])->syncRoles($soloAdmin);

        // ===================== UBICACIONES =====================
        Permission::create(['name' => 'ver ubicaciones'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar ubicacion'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar ubicacion'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar ubicacion'])->syncRoles($soloAdmin);

        // ===================== CATEGORIAS =====================
        Permission::create(['name' => 'ver categorias'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar categoria'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar categoria'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar categoria'])->syncRoles($soloAdmin);

        // ===================== LABORATORIOS =====================
        Permission::create(['name' => 'ver laboratorios'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar laboratorio'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar laboratorio'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar laboratorio'])->syncRoles($soloAdmin);

        // ===================== FORMAS FARMACEUTICAS =====================
        Permission::create(['name' => 'ver formas farmaceuticas'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar forma farmaceutica'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar forma farmaceutica'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar forma farmaceutica'])->syncRoles($soloAdmin);

        // ===================== PRESENTACIONES =====================
        Permission::create(['name' => 'ver presentaciones'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar presentacion'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar presentacion'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar presentacion'])->syncRoles($soloAdmin);

        // ===================== EMPLEADOS =====================
        Permission::create(['name' => 'ver empleados'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar empleado'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'actualizar empleado'])->syncRoles($soloAdmin);
        Permission::create(['name' => 'eliminar empleado'])->syncRoles($soloAdmin);

        // ===================== PRODUCTOS =====================
        Permission::create(['name' => 'ver productos'])->syncRoles([$superAdmin, $admin, $contador, $vendedor, $empleado]);
        Permission::create(['name' => 'ver formulario crear producto'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar producto'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver detalle producto'])->syncRoles([$superAdmin, $admin, $contador, $vendedor, $empleado]);
        Permission::create(['name' => 'ver formulario editar producto'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar producto'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar producto'])->syncRoles($adminSup);

        // ===================== PROVEEDORES =====================
        Permission::create(['name' => 'ver proveedores'])->syncRoles($todos);
        Permission::create(['name' => 'guardar proveedor'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar proveedor'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar proveedor'])->syncRoles($adminSup);

        // ===================== CLIENTES =====================
        Permission::create(['name' => 'ver clientes'])->syncRoles($todos);
        Permission::create(['name' => 'buscar clientes select2'])->syncRoles($todos);
        Permission::create(['name' => 'guardar cliente'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'actualizar cliente'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'eliminar cliente'])->syncRoles($adminSup);

        // ===================== LOTES =====================
        Permission::create(['name' => 'ver lotes'])->syncRoles($todos);
        Permission::create(['name' => 'ver detalle lote'])->syncRoles($sinEmpleado);

        // ===================== ORDENES DE COMPRA =====================
        Permission::create(['name' => 'ver ordenes compra'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario crear orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver detalle orden compra'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario editar orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'agregar item orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar item orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar item orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'limpiar items orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'enviar email orden compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'enviar whatsapp orden compra'])->syncRoles($adminSup);

        // ===================== COMPRAS =====================
        Permission::create(['name' => 'ver compras'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario crear compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar lote desde compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver detalle compra'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario editar compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'agregar item compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar item compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar item compra'])->syncRoles($adminSup);
        Permission::create(['name' => 'limpiar items compra'])->syncRoles($adminSup);

        // ===================== SELECT2 =====================
        Permission::create(['name' => 'buscar productos select2'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'buscar inventarios select2'])->syncRoles($sinEmpleado);

        // ===================== INVENTARIO =====================
        Permission::create(['name' => 'ver inventario panel'])->syncRoles($todos);
        Permission::create(['name' => 'ver inventario resumen'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver inventario existencias'])->syncRoles($todos);
        Permission::create(['name' => 'ver inventario movimientos'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver inventario ajustes'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver formulario crear ajuste inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar ajuste inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar ajuste inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver inventario kardex'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver inventario lotes vencimiento'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver inventario traslados'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario crear traslado inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar traslado inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver detalle traslado inventario'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'recibir traslado inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'cancelar traslado inventario'])->syncRoles($adminSup);
        Permission::create(['name' => 'ver inventario reportes'])->syncRoles($sinEmpleado);

        // ===================== CAJAS =====================
        Permission::create(['name' => 'ver cajas'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'guardar caja'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar caja'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar caja'])->syncRoles($adminSup);

        // ===================== ARQUEOS =====================
        Permission::create(['name' => 'ver arqueos'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver formulario crear arqueo'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'guardar arqueo'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'ver detalle arqueo'])->syncRoles($todos);
        Permission::create(['name' => 'ver formulario cerrar arqueo'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'cerrar arqueo'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'ver formulario editar arqueo'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar arqueo'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar arqueo'])->syncRoles($adminSup);
        Permission::create(['name' => 'guardar detalle arqueo'])->syncRoles($adminSup);
        Permission::create(['name' => 'actualizar detalle arqueo'])->syncRoles($adminSup);
        Permission::create(['name' => 'eliminar detalle arqueo'])->syncRoles($adminSup);

        // ===================== VENTAS (CARRITO) =====================
        Permission::create(['name' => 'ver formulario crear venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'ver checkout venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'guardar venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'agregar item venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'actualizar item venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'limpiar items venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'eliminar item venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'ver formulario editar venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);
        Permission::create(['name' => 'actualizar venta'])->syncRoles([$superAdmin, $admin, $vendedor, $empleado]);

        // ===================== VENTAS (EMITIDAS) =====================
        Permission::create(['name' => 'ver ventas'])->syncRoles($todos);
        Permission::create(['name' => 'ver historial ventas'])->syncRoles($todos);
        Permission::create(['name' => 'exportar ventas'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver reportes ventas'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver reporte ventas'])->syncRoles($sinEmpleado);
        Permission::create(['name' => 'ver detalle venta'])->syncRoles($todos);
        Permission::create(['name' => 'cancelar venta'])->syncRoles($adminSup);
        Permission::create(['name' => 'imprimir venta'])->syncRoles($todos);
        Permission::create(['name' => 'imprimir ticket venta'])->syncRoles($todos);
    }
}
