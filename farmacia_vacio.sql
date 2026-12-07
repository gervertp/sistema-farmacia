-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 23-07-2026 a las 21:25:04
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `farmacia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ajustes`
--

DROP TABLE IF EXISTS `ajustes`;
CREATE TABLE IF NOT EXISTS `ajustes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `divisa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `web` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ajustes`
--

INSERT INTO `ajustes` (`id`, `nombre`, `descripcion`, `direccion`, `telefono`, `email`, `divisa`, `logo`, `web`, `created_at`, `updated_at`) VALUES
(1, 'Farmacia Demo', 'Configuracion inicial del sistema', 'Av. Principal 123 - Centro', '987654321', 'contacto@farmacia.com', 'Bs', 'ajustes/ChsdWiwBPXA9DFr2KthhYgtMMf6aWVVCRFP4oOQT.jpg', 'https://farmacia.test', '2026-06-18 22:28:34', '2026-06-18 22:28:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueos`
--

DROP TABLE IF EXISTS `arqueos`;
CREATE TABLE IF NOT EXISTS `arqueos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `caja_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `fecha_apertura` datetime NOT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `monto_inicial` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_ingresos` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_egresos` decimal(12,2) NOT NULL DEFAULT '0.00',
  `monto_contado` decimal(12,2) NOT NULL DEFAULT '0.00',
  `diferencia` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estado` enum('abierto','cerrado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierto',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `arqueos_caja_id_foreign` (`caja_id`),
  KEY `arqueos_usuario_id_foreign` (`usuario_id`),
  KEY `arqueos_sucursal_id_foreign` (`sucursal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueo_detalles`
--

DROP TABLE IF EXISTS `arqueo_detalles`;
CREATE TABLE IF NOT EXISTS `arqueo_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `arqueo_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('ingreso','egreso') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ingreso',
  `concepto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto` decimal(12,2) NOT NULL DEFAULT '0.00',
  `referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `arqueo_detalles_arqueo_id_foreign` (`arqueo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajas`
--

DROP TABLE IF EXISTS `cajas`;
CREATE TABLE IF NOT EXISTS `cajas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('abierta','cerrada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cerrada',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cajas_sucursal_id_foreign` (`sucursal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `ci_nit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres_apellidos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clientes_ci_nit_unique` (`ci_nit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

DROP TABLE IF EXISTS `compras`;
CREATE TABLE IF NOT EXISTS `compras` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_compra` date NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `estado` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comprobante` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `compras_proveedor_id_foreign` (`proveedor_id`),
  KEY `compras_usuario_id_foreign` (`usuario_id`),
  KEY `compras_sucursal_id_proveedor_id_usuario_id_index` (`sucursal_id`,`proveedor_id`,`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_detalles`
--

DROP TABLE IF EXISTS `compra_detalles`;
CREATE TABLE IF NOT EXISTS `compra_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `compra_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `lote_id` bigint UNSIGNED DEFAULT NULL,
  `precio_compra_unidad` decimal(12,2) NOT NULL,
  `precio_venta_unidad` decimal(12,2) NOT NULL,
  `porcentaje_ganancia_unidad` decimal(8,2) NOT NULL,
  `cantidad` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `compra_detalles_producto_id_foreign` (`producto_id`),
  KEY `compra_detalles_lote_id_foreign` (`lote_id`),
  KEY `compra_detalles_compra_id_producto_id_lote_id_index` (`compra_id`,`producto_id`,`lote_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_tmps`
--

DROP TABLE IF EXISTS `compra_tmps`;
CREATE TABLE IF NOT EXISTS `compra_tmps` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `precio_compra_unidad` decimal(12,2) NOT NULL,
  `precio_venta_unidad` decimal(12,2) NOT NULL,
  `porcentaje_ganancia_unidad` decimal(5,2) NOT NULL,
  `cantidad` int NOT NULL,
  `fecha_creacion` datetime NOT NULL,
  `estado` enum('activo','inactivo','pendiente','confirmado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `compra_tmps_sucursal_id_foreign` (`sucursal_id`),
  KEY `compra_tmps_producto_id_foreign` (`producto_id`),
  KEY `compra_tmps_usuario_id_sucursal_id_producto_id_index` (`usuario_id`,`sucursal_id`,`producto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

DROP TABLE IF EXISTS `empleados`;
CREATE TABLE IF NOT EXISTS `empleados` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `nombres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_doc` enum('CI','DNI','RUC','PASAPORTE','OTRO') COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_doc` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `profesion` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `genero` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('activo','inactivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `empleados_numero_doc_unique` (`numero_doc`),
  KEY `empleados_usuario_id_foreign` (`usuario_id`),
  KEY `empleados_sucursal_id_foreign` (`sucursal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `forma_farmaceuticas`
--

DROP TABLE IF EXISTS `forma_farmaceuticas`;
CREATE TABLE IF NOT EXISTS `forma_farmaceuticas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `forma_farmaceuticas_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventarios`
--

DROP TABLE IF EXISTS `inventarios`;
CREATE TABLE IF NOT EXISTS `inventarios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `lote_id` bigint UNSIGNED NOT NULL,
  `ubicacion_fisica_id` bigint UNSIGNED NOT NULL,
  `compra_id` bigint UNSIGNED DEFAULT NULL,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `producto_id` bigint UNSIGNED NOT NULL,
  `precio_compra_unidad` decimal(12,2) NOT NULL,
  `precio_venta_unidad` decimal(12,2) NOT NULL,
  `stock_actual` int NOT NULL DEFAULT '0',
  `stock_minimo` int NOT NULL DEFAULT '0',
  `stock_maximo` int NOT NULL DEFAULT '0',
  `fecha_registro` date DEFAULT NULL,
  `estado` enum('compra','ajuste','traslado') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventarios_lote_id_foreign` (`lote_id`),
  KEY `inventarios_ubicacion_fisica_id_foreign` (`ubicacion_fisica_id`),
  KEY `inventarios_compra_id_foreign` (`compra_id`),
  KEY `inventarios_sucursal_id_producto_id_lote_id_compra_id_index` (`sucursal_id`,`producto_id`,`lote_id`,`compra_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_ajustes`
--

DROP TABLE IF EXISTS `inventario_ajustes`;
CREATE TABLE IF NOT EXISTS `inventario_ajustes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `inventario_id` bigint UNSIGNED NOT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `tipo` enum('entrada','salida') COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` int NOT NULL,
  `motivo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_anterior` int NOT NULL,
  `stock_posterior` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventario_ajustes_inventario_id_foreign` (`inventario_id`),
  KEY `inventario_ajustes_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_traslados`
--

DROP TABLE IF EXISTS `inventario_traslados`;
CREATE TABLE IF NOT EXISTS `inventario_traslados` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `inventario_origen_id` bigint UNSIGNED NOT NULL,
  `inventario_destino_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `usuario_receptor_id` bigint UNSIGNED DEFAULT NULL,
  `sucursal_origen_id` bigint UNSIGNED NOT NULL,
  `sucursal_destino_id` bigint UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `motivo` text COLLATE utf8mb4_unicode_ci,
  `estado` enum('pendiente','en_transito','recibido','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `fecha_traslado` timestamp NULL DEFAULT NULL,
  `fecha_recepcion` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventario_traslados_inventario_origen_id_foreign` (`inventario_origen_id`),
  KEY `inventario_traslados_inventario_destino_id_foreign` (`inventario_destino_id`),
  KEY `inventario_traslados_usuario_id_foreign` (`usuario_id`),
  KEY `inventario_traslados_usuario_receptor_id_foreign` (`usuario_receptor_id`),
  KEY `inventario_traslados_sucursal_origen_id_foreign` (`sucursal_origen_id`),
  KEY `inventario_traslados_sucursal_destino_id_foreign` (`sucursal_destino_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorios`
--

DROP TABLE IF EXISTS `laboratorios`;
CREATE TABLE IF NOT EXISTS `laboratorios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `laboratorios_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lotes`
--

DROP TABLE IF EXISTS `lotes`;
CREATE TABLE IF NOT EXISTS `lotes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `producto_id` bigint UNSIGNED NOT NULL,
  `proveedor_id` bigint UNSIGNED NOT NULL,
  `numero_lote` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `fecha_fabricacion` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lotes_producto_id_numero_lote_unique` (`producto_id`,`numero_lote`),
  KEY `lotes_proveedor_id_foreign` (`proveedor_id`),
  KEY `lotes_producto_id_proveedor_id_numero_lote_index` (`producto_id`,`proveedor_id`,`numero_lote`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_20_112736_create_ajustes_table', 1),
(5, '2026_04_20_210205_create_permission_tables', 1),
(6, '2026_04_22_142718_create_sucursals_table', 1),
(7, '2026_04_27_160000_create_empleados_table', 1),
(8, '2026_04_27_170000_create_categorias_table', 1),
(9, '2026_04_29_182829_create_laboratorios_table', 1),
(10, '2026_05_01_120000_create_clientes_table', 1),
(11, '2026_05_04_113345_create_forma_farmaceuticas_table', 1),
(12, '2026_05_04_113430_create_presentacions_table', 1),
(13, '2026_05_12_120000_create_proveedores_table', 1),
(14, '2026_05_12_150000_create_productos_table', 1),
(15, '2026_05_12_151357_create_lotes_table', 1),
(16, '2026_05_14_145037_create_compras_table', 1),
(17, '2026_05_14_145153_create_compra_detalles_table', 1),
(18, '2026_05_14_145229_create_compra_tmps_table', 1),
(19, '2026_05_14_212551_create_ubicacion_fisicas_table', 1),
(20, '2026_05_14_213331_create_inventarios_table', 1),
(21, '2026_06_04_145758_create_cajas_table', 1),
(22, '2026_06_04_150009_create_arqueos_table', 1),
(23, '2026_06_04_150302_create_arqueo_detalles_table', 1),
(24, '2026_06_08_122135_create_venta_tmps_table', 1),
(25, '2026_06_08_122334_create_ventas_table', 1),
(26, '2026_06_08_122603_create_venta_detalles_table', 1),
(27, '2026_06_08_122735_create_venta_historials_table', 1),
(28, '2026_06_15_120226_create_inventario_ajustes_table', 1),
(29, '2026_06_16_115701_create_inventario_traslados_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'ver dashboard', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(2, 'ver perfil', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(3, 'actualizar perfil', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(4, 'cambiar contraseña', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(5, 'ver ajustes', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(6, 'guardar ajustes', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(7, 'ver roles', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(8, 'guardar rol', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(9, 'actualizar rol', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(10, 'eliminar rol', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(11, 'ver permisos', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(12, 'actualizar permisos', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(13, 'ver usuarios', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(14, 'guardar usuario', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(15, 'actualizar usuario', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(16, 'eliminar usuario', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(17, 'ver sucursales', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(18, 'guardar sucursal', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(19, 'actualizar sucursal', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(20, 'eliminar sucursal', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(21, 'ver ubicaciones', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(22, 'guardar ubicacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(23, 'actualizar ubicacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(24, 'eliminar ubicacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(25, 'ver categorias', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(26, 'guardar categoria', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(27, 'actualizar categoria', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(28, 'eliminar categoria', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(29, 'ver laboratorios', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(30, 'guardar laboratorio', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(31, 'actualizar laboratorio', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(32, 'eliminar laboratorio', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(33, 'ver formas farmaceuticas', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(34, 'guardar forma farmaceutica', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(35, 'actualizar forma farmaceutica', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(36, 'eliminar forma farmaceutica', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(37, 'ver presentaciones', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(38, 'guardar presentacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(39, 'actualizar presentacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(40, 'eliminar presentacion', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(41, 'ver empleados', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(42, 'guardar empleado', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(43, 'actualizar empleado', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(44, 'eliminar empleado', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(45, 'ver productos', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(46, 'ver formulario crear producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(47, 'guardar producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(48, 'ver detalle producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(49, 'ver formulario editar producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(50, 'actualizar producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(51, 'eliminar producto', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(52, 'ver proveedores', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(53, 'guardar proveedor', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(54, 'actualizar proveedor', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(55, 'eliminar proveedor', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(56, 'ver clientes', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(57, 'buscar clientes select2', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(58, 'guardar cliente', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(59, 'actualizar cliente', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(60, 'eliminar cliente', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(61, 'ver lotes', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(62, 'ver detalle lote', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(63, 'ver ordenes compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(64, 'ver formulario crear orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(65, 'guardar orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(66, 'ver detalle orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(67, 'ver formulario editar orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(68, 'actualizar orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(69, 'eliminar orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(70, 'agregar item orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(71, 'actualizar item orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(72, 'eliminar item orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(73, 'limpiar items orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(74, 'enviar email orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(75, 'enviar whatsapp orden compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(76, 'ver compras', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(77, 'ver formulario crear compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(78, 'guardar compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(79, 'guardar lote desde compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(80, 'ver detalle compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(81, 'ver formulario editar compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(82, 'actualizar compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(83, 'eliminar compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(84, 'agregar item compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(85, 'actualizar item compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(86, 'eliminar item compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(87, 'limpiar items compra', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(88, 'buscar productos select2', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(89, 'buscar inventarios select2', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(90, 'ver inventario panel', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(91, 'ver inventario resumen', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(92, 'ver inventario existencias', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(93, 'ver inventario movimientos', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(94, 'ver inventario ajustes', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(95, 'ver formulario crear ajuste inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(96, 'guardar ajuste inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(97, 'eliminar ajuste inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(98, 'ver inventario kardex', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(99, 'ver inventario lotes vencimiento', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(100, 'ver inventario traslados', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(101, 'ver formulario crear traslado inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(102, 'guardar traslado inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(103, 'ver detalle traslado inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(104, 'recibir traslado inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(105, 'cancelar traslado inventario', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(106, 'ver inventario reportes', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(107, 'ver cajas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(108, 'guardar caja', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(109, 'actualizar caja', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(110, 'eliminar caja', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(111, 'ver arqueos', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(112, 'ver formulario crear arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(113, 'guardar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(114, 'ver detalle arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(115, 'ver formulario cerrar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(116, 'cerrar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(117, 'ver formulario editar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(118, 'actualizar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(119, 'eliminar arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(120, 'guardar detalle arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(121, 'actualizar detalle arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(122, 'eliminar detalle arqueo', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(123, 'ver formulario crear venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(124, 'ver checkout venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(125, 'guardar venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(126, 'agregar item venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(127, 'actualizar item venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(128, 'limpiar items venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(129, 'eliminar item venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(130, 'ver formulario editar venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(131, 'actualizar venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(132, 'ver ventas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(133, 'ver historial ventas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(134, 'exportar ventas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(135, 'ver reportes ventas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(136, 'ver reporte ventas', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(137, 'ver detalle venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(138, 'cancelar venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(139, 'imprimir venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34'),
(140, 'imprimir ticket venta', 'web', '2026-06-18 22:28:34', '2026-06-18 22:28:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presentacions`
--

DROP TABLE IF EXISTS `presentacions`;
CREATE TABLE IF NOT EXISTS `presentacions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `presentacions_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoria_id` bigint UNSIGNED NOT NULL,
  `laboratorio_id` bigint UNSIGNED DEFAULT NULL,
  `forma_farmaceutica_id` bigint UNSIGNED DEFAULT NULL,
  `presentacion_id` bigint UNSIGNED DEFAULT NULL,
  `codigo_producto` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_barra` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_comercial` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_generico` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `concentracion` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accion_terapeutica` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unidad_medida` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usa_receta` tinyint(1) NOT NULL DEFAULT '0',
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `productos_codigo_producto_unique` (`codigo_producto`),
  UNIQUE KEY `productos_codigo_barra_unique` (`codigo_barra`),
  KEY `productos_categoria_id_foreign` (`categoria_id`),
  KEY `productos_laboratorio_id_foreign` (`laboratorio_id`),
  KEY `productos_forma_farmaceutica_id_foreign` (`forma_farmaceutica_id`),
  KEY `productos_presentacion_id_foreign` (`presentacion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empresa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'SUPER ADMIN', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(2, 'ADMINISTRADOR', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(3, 'CONTADOR', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(4, 'VENDEDOR', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33'),
(5, 'EMPLEADO', 'web', '2026-06-18 22:28:33', '2026-06-18 22:28:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(86, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(97, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(102, 1),
(103, 1),
(104, 1),
(105, 1),
(106, 1),
(107, 1),
(108, 1),
(109, 1),
(110, 1),
(111, 1),
(112, 1),
(113, 1),
(114, 1),
(115, 1),
(116, 1),
(117, 1),
(118, 1),
(119, 1),
(120, 1),
(121, 1),
(122, 1),
(123, 1),
(124, 1),
(125, 1),
(126, 1),
(127, 1),
(128, 1),
(129, 1),
(130, 1),
(131, 1),
(132, 1),
(133, 1),
(134, 1),
(135, 1),
(136, 1),
(137, 1),
(138, 1),
(139, 1),
(140, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(55, 2),
(56, 2),
(57, 2),
(58, 2),
(59, 2),
(60, 2),
(61, 2),
(62, 2),
(63, 2),
(64, 2),
(65, 2),
(66, 2),
(67, 2),
(68, 2),
(69, 2),
(70, 2),
(71, 2),
(72, 2),
(73, 2),
(74, 2),
(75, 2),
(76, 2),
(77, 2),
(78, 2),
(79, 2),
(80, 2),
(81, 2),
(82, 2),
(83, 2),
(84, 2),
(85, 2),
(86, 2),
(87, 2),
(88, 2),
(89, 2),
(90, 2),
(91, 2),
(92, 2),
(93, 2),
(94, 2),
(95, 2),
(96, 2),
(97, 2),
(98, 2),
(99, 2),
(100, 2),
(101, 2),
(102, 2),
(103, 2),
(104, 2),
(105, 2),
(106, 2),
(107, 2),
(108, 2),
(109, 2),
(110, 2),
(111, 2),
(112, 2),
(113, 2),
(114, 2),
(115, 2),
(116, 2),
(117, 2),
(118, 2),
(119, 2),
(120, 2),
(121, 2),
(122, 2),
(123, 2),
(124, 2),
(125, 2),
(126, 2),
(127, 2),
(128, 2),
(129, 2),
(130, 2),
(131, 2),
(132, 2),
(133, 2),
(134, 2),
(135, 2),
(136, 2),
(137, 2),
(138, 2),
(139, 2),
(140, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(45, 3),
(48, 3),
(52, 3),
(56, 3),
(57, 3),
(61, 3),
(62, 3),
(63, 3),
(66, 3),
(76, 3),
(80, 3),
(88, 3),
(89, 3),
(90, 3),
(91, 3),
(92, 3),
(93, 3),
(98, 3),
(99, 3),
(100, 3),
(103, 3),
(106, 3),
(107, 3),
(111, 3),
(114, 3),
(132, 3),
(133, 3),
(134, 3),
(135, 3),
(136, 3),
(137, 3),
(139, 3),
(140, 3),
(1, 4),
(2, 4),
(3, 4),
(4, 4),
(45, 4),
(48, 4),
(52, 4),
(56, 4),
(57, 4),
(58, 4),
(59, 4),
(61, 4),
(62, 4),
(63, 4),
(66, 4),
(76, 4),
(80, 4),
(88, 4),
(89, 4),
(90, 4),
(91, 4),
(92, 4),
(93, 4),
(98, 4),
(99, 4),
(100, 4),
(103, 4),
(106, 4),
(107, 4),
(111, 4),
(112, 4),
(113, 4),
(114, 4),
(115, 4),
(116, 4),
(123, 4),
(124, 4),
(125, 4),
(126, 4),
(127, 4),
(128, 4),
(129, 4),
(130, 4),
(131, 4),
(132, 4),
(133, 4),
(134, 4),
(135, 4),
(136, 4),
(137, 4),
(139, 4),
(140, 4),
(1, 5),
(2, 5),
(3, 5),
(4, 5),
(45, 5),
(48, 5),
(52, 5),
(56, 5),
(57, 5),
(58, 5),
(59, 5),
(61, 5),
(90, 5),
(92, 5),
(112, 5),
(113, 5),
(114, 5),
(115, 5),
(116, 5),
(123, 5),
(124, 5),
(125, 5),
(126, 5),
(127, 5),
(128, 5),
(129, 5),
(130, 5),
(131, 5),
(132, 5),
(133, 5),
(137, 5),
(139, 5),
(140, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('CBdPTPu7I0OoxQUOFwqMzOkGfRbyBrt9cdCK7TjF', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJHMThyNkhuSDRaTGhTRmREbnUwQ3B6UUpkaEFnNnhJR3JoVFU4NFRhIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9mYXJtYWNpYVwvcHVibGljXC9ob21lIiwicm91dGUiOiJob21lIn0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJhdXRoIjp7InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI6MTc4MTgxMjU0NH19', 1781812623),
('efP7SezkCkfXVObq7tm0xIpECwCbtlQDMQjM0vPj', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJVWTJVSFZFMGZ6Wmg4NkVEUWR1ckZZRVdnQlRGNGF2Vm9iN2pYWE5iIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvZmFybWFjaWFcL3B1YmxpY1wvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1782249382);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sucursals`
--

DROP TABLE IF EXISTS `sucursals`;
CREATE TABLE IF NOT EXISTS `sucursals` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sucursals`
--

INSERT INTO `sucursals` (`id`, `nombre`, `direccion`, `telefono`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'CASA MATRIZ', 'Av. Principal 123 - Centro', '987654321', 1, '2026-06-18 22:28:33', '2026-06-18 22:28:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicacion_fisicas`
--

DROP TABLE IF EXISTS `ubicacion_fisicas`;
CREATE TABLE IF NOT EXISTS `ubicacion_fisicas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ubicacion_fisicas_sucursal_id_nombre_index` (`sucursal_id`,`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Freddy Hilari', 'admin@admin.com', NULL, '$2y$12$9hAR816AxjAxjKz/W2S/FeLS6LfwrGmpksYEkQWRf3iXlCPJ7j6Wy', NULL, '2026-06-18 22:28:35', '2026-06-18 22:28:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

DROP TABLE IF EXISTS `ventas`;
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `sucursal_id` bigint UNSIGNED NOT NULL,
  `cliente_id` bigint UNSIGNED DEFAULT NULL,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `fecha_venta` datetime NOT NULL,
  `total_venta` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estado` enum('pendiente','emitida','cancelada','devuelta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'emitida',
  `tipo_pago` enum('efectivo','tarjeta','transferencia','mixto') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'efectivo',
  `notas` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ventas_sucursal_id_foreign` (`sucursal_id`),
  KEY `ventas_cliente_id_foreign` (`cliente_id`),
  KEY `ventas_usuario_id_foreign` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_detalles`
--

DROP TABLE IF EXISTS `venta_detalles`;
CREATE TABLE IF NOT EXISTS `venta_detalles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `inventario_id` bigint UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `precio_venta_unidad` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_detalles_venta_id_foreign` (`venta_id`),
  KEY `venta_detalles_inventario_id_foreign` (`inventario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_historials`
--

DROP TABLE IF EXISTS `venta_historials`;
CREATE TABLE IF NOT EXISTS `venta_historials` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `venta_id` bigint UNSIGNED NOT NULL,
  `cliente_nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_documento` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cliente_celular` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sucursal_nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario_nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_venta` datetime NOT NULL,
  `total_venta` decimal(12,2) NOT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_pago` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci,
  `detalles` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_historials_venta_id_foreign` (`venta_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_tmps`
--

DROP TABLE IF EXISTS `venta_tmps`;
CREATE TABLE IF NOT EXISTS `venta_tmps` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint UNSIGNED NOT NULL,
  `inventario_id` bigint UNSIGNED NOT NULL,
  `cantidad` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_tmps_usuario_id_foreign` (`usuario_id`),
  KEY `venta_tmps_inventario_id_foreign` (`inventario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `arqueos`
--
ALTER TABLE `arqueos`
  ADD CONSTRAINT `arqueos_caja_id_foreign` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `arqueos_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `arqueos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `arqueo_detalles`
--
ALTER TABLE `arqueo_detalles`
  ADD CONSTRAINT `arqueo_detalles_arqueo_id_foreign` FOREIGN KEY (`arqueo_id`) REFERENCES `arqueos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cajas`
--
ALTER TABLE `cajas`
  ADD CONSTRAINT `cajas_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compras_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compras_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compra_detalles`
--
ALTER TABLE `compra_detalles`
  ADD CONSTRAINT `compra_detalles_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_detalles_lote_id_foreign` FOREIGN KEY (`lote_id`) REFERENCES `lotes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compra_detalles_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compra_tmps`
--
ALTER TABLE `compra_tmps`
  ADD CONSTRAINT `compra_tmps_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_tmps_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_tmps_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `empleados_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `inventarios`
--
ALTER TABLE `inventarios`
  ADD CONSTRAINT `inventarios_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventarios_lote_id_foreign` FOREIGN KEY (`lote_id`) REFERENCES `lotes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventarios_ubicacion_fisica_id_foreign` FOREIGN KEY (`ubicacion_fisica_id`) REFERENCES `ubicacion_fisicas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventario_ajustes`
--
ALTER TABLE `inventario_ajustes`
  ADD CONSTRAINT `inventario_ajustes_inventario_id_foreign` FOREIGN KEY (`inventario_id`) REFERENCES `inventarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_ajustes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventario_traslados`
--
ALTER TABLE `inventario_traslados`
  ADD CONSTRAINT `inventario_traslados_inventario_destino_id_foreign` FOREIGN KEY (`inventario_destino_id`) REFERENCES `inventarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventario_traslados_inventario_origen_id_foreign` FOREIGN KEY (`inventario_origen_id`) REFERENCES `inventarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_traslados_sucursal_destino_id_foreign` FOREIGN KEY (`sucursal_destino_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_traslados_sucursal_origen_id_foreign` FOREIGN KEY (`sucursal_origen_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_traslados_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_traslados_usuario_receptor_id_foreign` FOREIGN KEY (`usuario_receptor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `lotes`
--
ALTER TABLE `lotes`
  ADD CONSTRAINT `lotes_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lotes_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `productos_forma_farmaceutica_id_foreign` FOREIGN KEY (`forma_farmaceutica_id`) REFERENCES `forma_farmaceuticas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `productos_laboratorio_id_foreign` FOREIGN KEY (`laboratorio_id`) REFERENCES `laboratorios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `productos_presentacion_id_foreign` FOREIGN KEY (`presentacion_id`) REFERENCES `presentacions` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ubicacion_fisicas`
--
ALTER TABLE `ubicacion_fisicas`
  ADD CONSTRAINT `ubicacion_fisicas_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ventas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_detalles`
--
ALTER TABLE `venta_detalles`
  ADD CONSTRAINT `venta_detalles_inventario_id_foreign` FOREIGN KEY (`inventario_id`) REFERENCES `inventarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venta_detalles_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_historials`
--
ALTER TABLE `venta_historials`
  ADD CONSTRAINT `venta_historials_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `venta_tmps`
--
ALTER TABLE `venta_tmps`
  ADD CONSTRAINT `venta_tmps_inventario_id_foreign` FOREIGN KEY (`inventario_id`) REFERENCES `inventarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venta_tmps_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
