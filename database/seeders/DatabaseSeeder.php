<?php

namespace Database\Seeders;

use App\Models\Arqueo;
use App\Models\Caja;
use App\Models\FormaFarmaceutica;
use App\Models\Laboratorio;
use App\Models\Presentacion;
use App\Models\Sucursal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Sucursal::query()->firstOrCreate(
            ['nombre' => 'CASA MATRIZ'],
            [
                'direccion' => 'Av. Principal 123 - Centro',
                'telefono' => '987654321',
                'estado' => true,
            ]
        );

        $this->call([
            RoleSeeder::class,
            AjusteSeeder::class,
            SucursalSeeder::class,
            UbicacionFisicaSeeder::class,
            CategoriaSeeder::class,
            EmpleadoSeeder::class,
            ProveedorSeeder::class,
            ClienteSeeder::class,
        ]);

        Laboratorio::factory()->count(20)->create();
        FormaFarmaceutica::factory()->count(20)->create();
        Presentacion::factory()->count(20)->create();
        $this->call([
            ProductoSeeder::class,
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Freddy Hilari', 'password' => bcrypt('12345678')]
        );

        $superAdminRole = Role::query()->firstOrCreate([
            'name' => 'SUPER ADMIN',
            'guard_name' => 'web',
        ]);

        $admin->syncRoles([$superAdminRole->name]);

        Caja::create(['sucursal_id' => 1, 'nombre' => 'Caja Principal', 'estado' => 'abierta']);

        Arqueo::create([
            'caja_id' => 1,
            'usuario_id' => 1,
            'sucursal_id' => 1,
            'fecha_apertura' => Carbon::now(),
            'monto_inicial' => 500,
            'total_ingresos' => 0,
            'total_egresos' => 0,
            'monto_contado' => 0,
            'diferencia' => 0,
            'estado' => 'abierto',
        ]);

        $this->call([
            CompraSeeder::class,
        ]);
    }
}
