<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $search = trim((string) request('search', ''));

        $roles = Role::query()
            ->where('name', '!=', 'SUPER ADMIN')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.roles.index', compact('roles', 'search'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => mb_strtoupper(trim((string) $request->input('name')), 'UTF-8'),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100', 'unique:roles,name', 'not_in:SUPER ADMIN'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.roles.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'createRoleModal');
        }

        $rol = new Role();
        $rol->name = $request->input('name');
        $rol->guard_name = 'web';
        $rol->save();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rol creado correctamente.');
    }

    public function update(Request $request, string $id)
    {
        $role = Role::query()->findOrFail($id);

        if (in_array($role->name, ['SUPER ADMIN', 'EMPLEADO'])) {
            return redirect()->route('admin.roles.index')->with('error', 'Este rol no puede ser editado.');
        }

        $request->merge([
            'name' => mb_strtoupper(trim((string) $request->input('name')), 'UTF-8'),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100', 'unique:roles,name,' . $role->id],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.roles.index')
                ->withErrors($validator)
                ->withInput()
                ->with('open_modal', 'editRoleModal-' . $role->id);
        }

        $role->name = $request->input('name');
        $role->save();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $role = Role::query()->findOrFail($id);
        if (in_array($role->name, ['SUPER ADMIN', 'EMPLEADO'])) {
            return redirect()->route('admin.roles.index')->with('error', 'Este rol no puede ser eliminado.');
        }
        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Rol eliminado correctamente.');
    }

    public function permissions(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $todosPermisos = \Spatie\Permission\Models\Permission::orderBy('name')->get();

        $modulos = [
            'Dashboard' => ['ver dashboard'],
            'Perfil' => ['ver perfil', 'actualizar perfil', 'cambiar contraseña'],
            'Ajustes' => ['ver ajustes', 'guardar ajustes'],
            'Roles' => ['ver roles', 'guardar rol', 'actualizar rol', 'eliminar rol', 'ver permisos', 'actualizar permisos'],
            'Usuarios' => ['ver usuarios', 'guardar usuario', 'actualizar usuario', 'eliminar usuario'],
            'Sucursales' => ['ver sucursales', 'guardar sucursal', 'actualizar sucursal', 'eliminar sucursal'],
            'Ubicaciones' => ['ver ubicaciones', 'guardar ubicacion', 'actualizar ubicacion', 'eliminar ubicacion'],
            'Categorias' => ['ver categorias', 'guardar categoria', 'actualizar categoria', 'eliminar categoria'],
            'Laboratorios' => ['ver laboratorios', 'guardar laboratorio', 'actualizar laboratorio', 'eliminar laboratorio'],
            'Formas Farm.' => ['ver formas farmaceuticas', 'guardar forma farmaceutica', 'actualizar forma farmaceutica', 'eliminar forma farmaceutica'],
            'Presentaciones' => ['ver presentaciones', 'guardar presentacion', 'actualizar presentacion', 'eliminar presentacion'],
            'Empleados' => ['ver empleados', 'guardar empleado', 'actualizar empleado', 'eliminar empleado'],
            'Productos' => ['ver productos', 'ver formulario crear producto', 'guardar producto', 'ver detalle producto', 'ver formulario editar producto', 'actualizar producto', 'eliminar producto'],
            'Proveedores' => ['ver proveedores', 'guardar proveedor', 'actualizar proveedor', 'eliminar proveedor'],
            'Clientes' => ['ver clientes', 'buscar clientes select2', 'guardar cliente', 'actualizar cliente', 'eliminar cliente'],
            'Lotes' => ['ver lotes', 'ver detalle lote'],
            'Órdenes Compra' => ['ver ordenes compra', 'ver formulario crear orden compra', 'guardar orden compra', 'ver detalle orden compra', 'ver formulario editar orden compra', 'actualizar orden compra', 'eliminar orden compra', 'agregar item orden compra', 'actualizar item orden compra', 'eliminar item orden compra', 'limpiar items orden compra', 'enviar email orden compra', 'enviar whatsapp orden compra'],
            'Compras' => ['ver compras', 'ver formulario crear compra', 'guardar compra', 'guardar lote desde compra', 'ver detalle compra', 'ver formulario editar compra', 'actualizar compra', 'eliminar compra', 'agregar item compra', 'actualizar item compra', 'eliminar item compra', 'limpiar items compra'],
            'Select2' => ['buscar productos select2', 'buscar inventarios select2'],
            'Inventario Panel' => ['ver inventario panel'],
            'Inventario Resumen' => ['ver inventario resumen'],
            'Inventario Existencias' => ['ver inventario existencias'],
            'Inventario Movimientos' => ['ver inventario movimientos'],
            'Inventario Ajustes' => ['ver inventario ajustes', 'ver formulario crear ajuste inventario', 'guardar ajuste inventario', 'eliminar ajuste inventario'],
            'Inventario Kardex' => ['ver inventario kardex'],
            'Inventario Lotes Venc.' => ['ver inventario lotes vencimiento'],
            'Inventario Traslados' => ['ver inventario traslados', 'ver formulario crear traslado inventario', 'guardar traslado inventario', 'ver detalle traslado inventario', 'recibir traslado inventario', 'cancelar traslado inventario'],
            'Inventario Reportes' => ['ver inventario reportes'],
            'Cajas' => ['ver cajas', 'guardar caja', 'actualizar caja', 'eliminar caja'],
            'Arqueos' => ['ver arqueos', 'ver formulario crear arqueo', 'guardar arqueo', 'ver detalle arqueo', 'ver formulario cerrar arqueo', 'cerrar arqueo', 'ver formulario editar arqueo', 'actualizar arqueo', 'eliminar arqueo', 'guardar detalle arqueo', 'actualizar detalle arqueo', 'eliminar detalle arqueo'],
            'Ventas Carrito' => ['ver formulario crear venta', 'ver checkout venta', 'guardar venta', 'agregar item venta', 'actualizar item venta', 'limpiar items venta', 'eliminar item venta', 'ver formulario editar venta', 'actualizar venta'],
            'Ventas Emitidas' => ['ver ventas', 'ver historial ventas', 'exportar ventas', 'ver reportes ventas', 'ver reporte ventas', 'ver detalle venta', 'cancelar venta', 'imprimir venta', 'imprimir ticket venta'],
        ];

        $permisosRol = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.permissions', compact('role', 'modulos', 'permisosRol'));
    }

    public function togglePermission(Request $request, string $id)
    {
        $role = Role::findOrFail($id);
        $permiso = $request->input('permiso');

        if (!$permiso) {
            return response()->json(['success' => false, 'message' => 'Permiso no especificado.'], 400);
        }

        if ($role->hasPermissionTo($permiso)) {
            $role->revokePermissionTo($permiso);
            return response()->json(['success' => true, 'action' => 'removed', 'permiso' => $permiso]);
        } else {
            $role->givePermissionTo($permiso);
            return response()->json(['success' => true, 'action' => 'added', 'permiso' => $permiso]);
        }
    }
}
