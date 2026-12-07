# Sistema de Gestión Farmacéutica (Laravel + Docker)

Sistema web integral para la administración de farmacias multi-sucursal construido con **Laravel 13**, **PHP 8.3**, **MySQL 8.0** y **Docker**. Incluye control de inventario por lotes y fechas de vencimiento, kardex, traslados entre sucursales, órdenes de compra, punto de venta (POS), arqueo de cajas, emisión de tickets/comprobantes en PDF con código QR y control de acceso basado en roles y permisos.

---

## Características Principales

- **Dashboard y Ajustes del Sistema:** Indicadores generales, configuración de empresa, moneda y logotipo.
- **Control de Acceso (RBAC):** Gestión de usuarios, empleados, roles y permisos granulares con `spatie/laravel-permission`.
- **Multi-Sucursal y Catálogo Farmacéutico:** Sucursales, ubicaciones físicas (estantes/secciones), categorías, laboratorios, formas farmacéuticas, presentaciones y productos.
- **Compras y Proveedores:**
  - Gestión de proveedores y órdenes de compra temporales.
  - Envío de órdenes de compra por **correo electrónico** y **WhatsApp**.
  - Recepción de compras con asignación de **lotes**, fechas de fabricación/vencimiento y ubicación física, vinculadas al turno de caja abierto.
- **Inventario Avanzado:**
  - Panel resumen, existencias por sucursal y lote, y consulta rápida (Select2).
  - **Kardex**, historial de movimientos y ajustes de inventario.
  - Alertas y control de **lotes próximos a vencer**.
  - **Traslados entre sucursales** (registro, recepción y cancelación).
- **Cajas y Arqueos:** Apertura y cierre de turnos por sucursal, control de monto inicial, ingresos, egresos y cálculo de diferencias.
- **Punto de Venta (POS) y Reportes:**
  - Carrito de ventas y checkout, gestión de clientes e historial de ventas.
  - Impresión de facturas/comprobantes y tickets en **PDF** (`barryvdh/laravel-dompdf`) con **código QR** (`endroid/qr-code`).
  - Exportación a **Excel** (`maatwebsite/excel`) y reportes de inventario y ventas.

---

## Stack Tecnológico

| Capa | Tecnología |
| :--- | :--- |
| **Backend** | PHP 8.3+, Laravel 13 |
| **Frontend** | Blade, Bootstrap 5, Tailwind CSS, Vite |
| **Base de Datos** | MySQL 8.0 (SQLite en memoria para tests) |
| **Servidor Web** | Nginx (Alpine) + PHP-FPM 8.3 |
| **Contenedores** | Docker & Docker Compose |
| **Paquetes Clave** | `spatie/laravel-permission`, `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `endroid/qr-code` |

---

## Levantar con Docker (Recomendado)

Al iniciar el contenedor de la aplicación, el script `docker/app/entrypoint.sh` crea `.env` desde `.env.example` si no existe, instala las dependencias de Composer, genera `APP_KEY`, compila los assets con Vite y prepara `storage`.

1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd sistema-de-farmacia
   ```

2. **Construir y levantar los contenedores:**
   ```bash
   docker compose up -d --build
   ```

3. **Acceder a la aplicación:**
   - Web: [http://localhost:8080](http://localhost:8080)
   - MySQL: `localhost:3306` (Base de datos: `farmacia`, Usuario: `root`, Contraseña vacía por defecto)

> **Nota sobre la base de datos inicial:** Al crearse por primera vez el contenedor `farmacia-db`, MySQL importa automáticamente el archivo `farmacia.sql`. Si prefieres iniciar con la estructura limpia o usar migraciones y seeders:
> ```bash
> docker compose exec app php artisan migrate:fresh --seed
> ```
> También se incluye `farmacia_vacio.sql` como respaldo de esquema sin datos de prueba.

---

## Credenciales de Demostración (Seeders)

Si ejecutas `php artisan db:seed` (`DatabaseSeeder`), se crea el usuario administrador por defecto:

- **Correo:** `admin@admin.com`
- **Contraseña:** `12345678`
- **Rol:** `SUPER ADMIN`

> Cambia estas credenciales antes de desplegar en un entorno productivo.

---

## Instalación Local sin Docker

Requisitos: PHP `^8.3`, Composer, Node.js/npm y MySQL 8.0 (o SQLite).

```bash
cp .env.example .env
# Ajusta DB_HOST=127.0.0.1 y tus credenciales en .env

composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

npm install
npm run build
php artisan serve
```

---

## Pruebas Automatizadas

La suite de pruebas está configurada con PHPUnit y SQLite en memoria (`phpunit.xml`).

```bash
# En local
php artisan test

# Dentro de Docker
docker compose exec app php artisan test
```

---

## Estructura Relevante del Proyecto

```text
├── app/Http/Controllers/    # Controladores por módulo (Compras, Ventas, Inventario, Arqueos, etc.)
├── database/
│   ├── migrations/          # Migraciones del esquema relacional completo
│   ├── factories/           # Factories para pruebas y seeders
│   ├── seeders/             # Datos iniciales, roles y usuario SUPER ADMIN
│   └── esquema_cajas.txt    # Documentación del flujo de cajas y arqueos
├── docker/
│   ├── app/                 # Dockerfile PHP 8.3 FPM + entrypoint.sh
│   └── nginx/conf.d/        # Configuración virtual host Nginx
├── public/diagrama.dbml     # Esquema DBML de la base de datos
├── routes/web.php           # Rutas web protegidas por middleware y permisos
├── tests/                   # Pruebas unitarias y funcionales (PHPUnit)
└── docker-compose.yml       # Orquestación app + nginx + mysql
```

---

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](LICENSE).
