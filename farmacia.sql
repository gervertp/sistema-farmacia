-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 17-06-2026 a las 20:10:40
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
(1, 'Farmacia Demo', 'Configuracion inicial del sistema', 'Av. Principal 123 - Centro', '987654321', 'contacto@farmacia.com', 'Bs', 'ajustes/ChsdWiwBPXA9DFr2KthhYgtMMf6aWVVCRFP4oOQT.jpg', 'https://farmacia.test', '2026-06-17 19:38:27', '2026-06-17 19:38:27');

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `arqueos`
--

INSERT INTO `arqueos` (`id`, `caja_id`, `usuario_id`, `sucursal_id`, `fecha_apertura`, `fecha_cierre`, `monto_inicial`, `total_ingresos`, `total_egresos`, `monto_contado`, `diferencia`, `estado`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-06-17 15:38:31', NULL, 500.00, 0.00, 5924.30, 0.00, 0.00, 'abierto', NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `arqueo_detalles`
--

INSERT INTO `arqueo_detalles` (`id`, `arqueo_id`, `tipo`, `concepto`, `monto`, `referencia`, `created_at`, `updated_at`) VALUES
(1, 1, 'egreso', 'Compra #1 - Sra. Nuria Chacón', 720.00, 'Compra #1', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(2, 1, 'egreso', 'Compra #2 - Dr. Ángeles Corrales Hijo', 855.00, 'Compra #2', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(3, 1, 'egreso', 'Compra #3 - Sra. Nuria Chacón', 135.00, 'Compra #3', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(4, 1, 'egreso', 'Compra #4 - Dr. Ángeles Corrales Hijo', 2163.07, 'Compra #4', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(5, 1, 'egreso', 'Compra #5 - Sra. Nuria Chacón', 2051.23, 'Compra #5', '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:140:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"ver dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"ver perfil\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:17:\"actualizar perfil\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:19:\"cambiar contraseña\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:11:\"ver ajustes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"guardar ajustes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:9:\"ver roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:11:\"guardar rol\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:14:\"actualizar rol\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:12:\"eliminar rol\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"ver permisos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:19:\"actualizar permisos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:12:\"ver usuarios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:15:\"guardar usuario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:18:\"actualizar usuario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:16:\"eliminar usuario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:14:\"ver sucursales\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:16:\"guardar sucursal\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:19:\"actualizar sucursal\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:17:\"eliminar sucursal\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:15:\"ver ubicaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:17:\"guardar ubicacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:20:\"actualizar ubicacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:18:\"eliminar ubicacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:14:\"ver categorias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:17:\"guardar categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:20:\"actualizar categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:18:\"eliminar categoria\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:16:\"ver laboratorios\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:19:\"guardar laboratorio\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:22:\"actualizar laboratorio\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:20:\"eliminar laboratorio\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:24:\"ver formas farmaceuticas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:26:\"guardar forma farmaceutica\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:29:\"actualizar forma farmaceutica\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:27:\"eliminar forma farmaceutica\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:18:\"ver presentaciones\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:20:\"guardar presentacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:23:\"actualizar presentacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:21:\"eliminar presentacion\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:13:\"ver empleados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:16:\"guardar empleado\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:19:\"actualizar empleado\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:17:\"eliminar empleado\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:13:\"ver productos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:29:\"ver formulario crear producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:16:\"guardar producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:20:\"ver detalle producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:30:\"ver formulario editar producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:19:\"actualizar producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:17:\"eliminar producto\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:15:\"ver proveedores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:17:\"guardar proveedor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:20:\"actualizar proveedor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:18:\"eliminar proveedor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:12:\"ver clientes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:23:\"buscar clientes select2\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:15:\"guardar cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:18:\"actualizar cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:16:\"eliminar cliente\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:5;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:9:\"ver lotes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:16:\"ver detalle lote\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:18:\"ver ordenes compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:33:\"ver formulario crear orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:20:\"guardar orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:24:\"ver detalle orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:34:\"ver formulario editar orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:23:\"actualizar orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:21:\"eliminar orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:25:\"agregar item orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:28:\"actualizar item orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:26:\"eliminar item orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:26:\"limpiar items orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:25:\"enviar email orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:28:\"enviar whatsapp orden compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:11:\"ver compras\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:27:\"ver formulario crear compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:14:\"guardar compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:25:\"guardar lote desde compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:18:\"ver detalle compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:28:\"ver formulario editar compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:17:\"actualizar compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:82;a:4:{s:1:\"a\";i:83;s:1:\"b\";s:15:\"eliminar compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:83;a:4:{s:1:\"a\";i:84;s:1:\"b\";s:19:\"agregar item compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:84;a:4:{s:1:\"a\";i:85;s:1:\"b\";s:22:\"actualizar item compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:85;a:4:{s:1:\"a\";i:86;s:1:\"b\";s:20:\"eliminar item compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:86;a:4:{s:1:\"a\";i:87;s:1:\"b\";s:20:\"limpiar items compra\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:87;a:4:{s:1:\"a\";i:88;s:1:\"b\";s:24:\"buscar productos select2\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:88;a:4:{s:1:\"a\";i:89;s:1:\"b\";s:26:\"buscar inventarios select2\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:89;a:4:{s:1:\"a\";i:90;s:1:\"b\";s:20:\"ver inventario panel\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:90;a:4:{s:1:\"a\";i:91;s:1:\"b\";s:22:\"ver inventario resumen\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:91;a:4:{s:1:\"a\";i:92;s:1:\"b\";s:26:\"ver inventario existencias\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:92;a:4:{s:1:\"a\";i:93;s:1:\"b\";s:26:\"ver inventario movimientos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:93;a:4:{s:1:\"a\";i:94;s:1:\"b\";s:22:\"ver inventario ajustes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:94;a:4:{s:1:\"a\";i:95;s:1:\"b\";s:38:\"ver formulario crear ajuste inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:95;a:4:{s:1:\"a\";i:96;s:1:\"b\";s:25:\"guardar ajuste inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:96;a:4:{s:1:\"a\";i:97;s:1:\"b\";s:26:\"eliminar ajuste inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:97;a:4:{s:1:\"a\";i:98;s:1:\"b\";s:21:\"ver inventario kardex\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:98;a:4:{s:1:\"a\";i:99;s:1:\"b\";s:32:\"ver inventario lotes vencimiento\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:99;a:4:{s:1:\"a\";i:100;s:1:\"b\";s:24:\"ver inventario traslados\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:100;a:4:{s:1:\"a\";i:101;s:1:\"b\";s:40:\"ver formulario crear traslado inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:101;a:4:{s:1:\"a\";i:102;s:1:\"b\";s:27:\"guardar traslado inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:102;a:4:{s:1:\"a\";i:103;s:1:\"b\";s:31:\"ver detalle traslado inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:103;a:4:{s:1:\"a\";i:104;s:1:\"b\";s:27:\"recibir traslado inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:104;a:4:{s:1:\"a\";i:105;s:1:\"b\";s:28:\"cancelar traslado inventario\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:105;a:4:{s:1:\"a\";i:106;s:1:\"b\";s:23:\"ver inventario reportes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:106;a:4:{s:1:\"a\";i:107;s:1:\"b\";s:9:\"ver cajas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:107;a:4:{s:1:\"a\";i:108;s:1:\"b\";s:12:\"guardar caja\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:108;a:4:{s:1:\"a\";i:109;s:1:\"b\";s:15:\"actualizar caja\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:109;a:4:{s:1:\"a\";i:110;s:1:\"b\";s:13:\"eliminar caja\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:110;a:4:{s:1:\"a\";i:111;s:1:\"b\";s:11:\"ver arqueos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:111;a:4:{s:1:\"a\";i:112;s:1:\"b\";s:27:\"ver formulario crear arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:112;a:4:{s:1:\"a\";i:113;s:1:\"b\";s:14:\"guardar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:113;a:4:{s:1:\"a\";i:114;s:1:\"b\";s:18:\"ver detalle arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:114;a:4:{s:1:\"a\";i:115;s:1:\"b\";s:28:\"ver formulario cerrar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:115;a:4:{s:1:\"a\";i:116;s:1:\"b\";s:13:\"cerrar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:116;a:4:{s:1:\"a\";i:117;s:1:\"b\";s:28:\"ver formulario editar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:117;a:4:{s:1:\"a\";i:118;s:1:\"b\";s:17:\"actualizar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:118;a:4:{s:1:\"a\";i:119;s:1:\"b\";s:15:\"eliminar arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:119;a:4:{s:1:\"a\";i:120;s:1:\"b\";s:22:\"guardar detalle arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:120;a:4:{s:1:\"a\";i:121;s:1:\"b\";s:25:\"actualizar detalle arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:121;a:4:{s:1:\"a\";i:122;s:1:\"b\";s:23:\"eliminar detalle arqueo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:122;a:4:{s:1:\"a\";i:123;s:1:\"b\";s:26:\"ver formulario crear venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:123;a:4:{s:1:\"a\";i:124;s:1:\"b\";s:18:\"ver checkout venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:124;a:4:{s:1:\"a\";i:125;s:1:\"b\";s:13:\"guardar venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:125;a:4:{s:1:\"a\";i:126;s:1:\"b\";s:18:\"agregar item venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:126;a:4:{s:1:\"a\";i:127;s:1:\"b\";s:21:\"actualizar item venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:127;a:4:{s:1:\"a\";i:128;s:1:\"b\";s:19:\"limpiar items venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:128;a:4:{s:1:\"a\";i:129;s:1:\"b\";s:19:\"eliminar item venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:129;a:4:{s:1:\"a\";i:130;s:1:\"b\";s:27:\"ver formulario editar venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:130;a:4:{s:1:\"a\";i:131;s:1:\"b\";s:16:\"actualizar venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;}}i:131;a:4:{s:1:\"a\";i:132;s:1:\"b\";s:10:\"ver ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:132;a:4:{s:1:\"a\";i:133;s:1:\"b\";s:20:\"ver historial ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:133;a:4:{s:1:\"a\";i:134;s:1:\"b\";s:15:\"exportar ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:134;a:4:{s:1:\"a\";i:135;s:1:\"b\";s:19:\"ver reportes ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:135;a:4:{s:1:\"a\";i:136;s:1:\"b\";s:18:\"ver reporte ventas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:136;a:4:{s:1:\"a\";i:137;s:1:\"b\";s:17:\"ver detalle venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:137;a:4:{s:1:\"a\";i:138;s:1:\"b\";s:14:\"cancelar venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:138;a:4:{s:1:\"a\";i:139;s:1:\"b\";s:14:\"imprimir venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:139;a:4:{s:1:\"a\";i:140;s:1:\"b\";s:21:\"imprimir ticket venta\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}}s:5:\"roles\";a:5:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"SUPER ADMIN\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:13:\"ADMINISTRADOR\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"CONTADOR\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:8:\"VENDEDOR\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:8:\"EMPLEADO\";s:1:\"c\";s:3:\"web\";}}}', 1781810061);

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cajas`
--

INSERT INTO `cajas` (`id`, `sucursal_id`, `nombre`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 'Caja Principal', 'abierta', '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Bebidas', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(2, 'Hogar', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(3, 'Bebés', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(4, 'Belleza', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(5, 'Nutrición', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(6, 'Aparatos Médicos', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(7, 'Alimentos', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(8, 'Medicamentos', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(9, 'Salud Sexual', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(10, 'Veterinaria', '2026-06-17 19:38:27', '2026-06-17 19:38:27');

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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `ci_nit`, `nombres_apellidos`, `email`, `telefono`) VALUES
(1, '483639259', 'Lic. Guillermo Nevárez', 'blanca79@example.org', '+34 968 48 5617'),
(2, '973327087', 'Julia Parra', 'luis.almanza@example.org', NULL),
(3, '995342051', 'Lic. Samuel Torres Tercero', 'elena.archuleta@example.net', NULL),
(4, '462704639', 'Dr. Javier De Jesús', 'rdelrio@example.net', NULL),
(5, '092468888', 'Rocío Blanco', NULL, NULL),
(6, '797577651', 'Aina Reina', 'ian.caban@example.org', NULL),
(7, '769956575', 'Javier Mireles', 'noelia16@example.org', NULL),
(8, '706797581', 'Nuria Cabello', 'kpastor@example.com', NULL),
(9, '058082616', 'Ander Pozo Tercero', 'casillas.sandra@example.net', NULL),
(10, '086158107', 'María Dolores Benito', 'adam64@example.org', '940 548638'),
(11, '423312910', 'Adam Zaragoza', NULL, NULL),
(12, '985125514', 'Sra. Silvia Loera Hijo', 'aleman.sofia@example.org', NULL),
(13, '693391727', 'Sr. Diego Olvera', 'natalia.gonzalez@example.org', NULL),
(14, '345205525', 'Francisco Sarabia', NULL, NULL),
(15, '322814508', 'Rosa María Solorio', NULL, NULL),
(16, '547340996', 'Fernando Domingo', 'jgamez@example.net', '951-77-1113'),
(17, '505362764', 'Sra. Josefa Alvarado', NULL, '901-08-3957'),
(18, '485991596', 'Claudia Domingo', NULL, NULL),
(19, '212195054', 'Lic. Oriol Villagómez Tercero', NULL, '974097024'),
(20, '746908936', 'Samuel Cervantes', 'hrincon@example.org', '918485636');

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `sucursal_id`, `proveedor_id`, `usuario_id`, `fecha_compra`, `total`, `estado`, `comprobante`, `nota`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-05-22', 720.00, 'completada', NULL, NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(2, 2, 2, 1, '2026-06-11', 855.00, 'completada', NULL, NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(3, 1, 1, 1, '2026-06-11', 135.00, 'completada', NULL, NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(4, 1, 2, 1, '2026-05-27', 2163.07, 'completada', NULL, NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(5, 2, 1, 1, '2026-06-15', 2051.23, 'completada', NULL, NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compra_detalles`
--

INSERT INTO `compra_detalles` (`id`, `compra_id`, `producto_id`, `lote_id`, `precio_compra_unidad`, `precio_venta_unidad`, `porcentaje_ganancia_unidad`, `cantidad`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 2.50, 5.00, 100.00, 100, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(2, 1, 2, 2, 3.00, 6.00, 100.00, 50, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(3, 1, 3, 3, 4.00, 8.00, 100.00, 80, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(4, 2, 4, 4, 5.00, 10.00, 100.00, 60, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(5, 2, 5, 5, 1.50, 3.00, 100.00, 90, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(6, 2, 6, 6, 3.50, 7.00, 100.00, 120, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(7, 3, 1, 7, 2.50, 5.00, 100.00, 30, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(8, 3, 2, 8, 3.00, 6.00, 100.00, 20, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(9, 4, 7, 9, 2.58, 13.90, 438.76, 98, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(10, 4, 8, 10, 3.48, 6.88, 97.70, 47, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(11, 4, 9, 11, 4.34, 7.18, 65.44, 34, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(12, 4, 10, 12, 4.93, 4.09, -17.04, 75, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(13, 4, 11, 13, 4.82, 3.26, -32.37, 73, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(14, 4, 12, 14, 2.08, 5.72, 175.00, 50, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(15, 4, 13, 15, 4.12, 11.90, 188.83, 40, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(16, 4, 14, 16, 2.97, 14.71, 395.29, 60, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(17, 4, 15, 17, 3.25, 7.12, 119.08, 98, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(18, 4, 16, 18, 2.24, 13.32, 494.64, 50, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(19, 5, 17, 19, 4.64, 14.04, 202.59, 92, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(20, 5, 18, 20, 3.13, 9.27, 196.17, 81, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(21, 5, 19, 21, 1.62, 10.63, 556.17, 80, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(22, 5, 20, 22, 4.98, 10.70, 114.86, 89, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(23, 5, 21, 23, 3.99, 5.42, 35.84, 62, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(24, 5, 22, 24, 1.36, 13.25, 874.26, 93, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(25, 5, 23, 25, 1.42, 11.81, 731.69, 79, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(26, 5, 24, 26, 1.21, 4.36, 260.33, 92, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(27, 5, 25, 27, 1.14, 8.59, 653.51, 80, '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(28, 5, 26, 28, 2.88, 4.97, 72.57, 38, '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `usuario_id`, `sucursal_id`, `nombres`, `apellidos`, `tipo_doc`, `numero_doc`, `telefono`, `direccion`, `profesion`, `fecha_nacimiento`, `genero`, `avatar`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'Teresa', 'Mojica', 'DNI', '5466945148', '+34 939-67-1104', 'Passeig Delrío, 34, 2º C, 28907, Los Rascón', 'sit', '1988-12-20', 'M', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(2, 2, 3, 'Inés', 'Abrego', 'DNI', '0372195878', '990192745', 'Praza Victoria, 60, 8º E, 72101, Los Madrid', 'reprehenderit', '1990-07-04', 'M', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(3, 3, 3, 'Ana María', 'Barraza', 'DNI', '1738850836', '968612082', 'Plaça Lara, 514, Bajo 9º, 94514, Vall Caballero del Bages', 'magni', '1998-12-07', 'F', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(4, 4, 2, 'David', 'Luis', 'RUC', '6984113078', '912-500206', 'Carrer Rosa María, 4, 4º B, 94776, Villa Caro', 'dolorum', '1980-08-27', 'F', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(5, 5, 5, 'Mar', 'Benítez', 'DNI', '7809844127', '+34 951-356346', 'Ronda África, 243, 3º, 52561, Las Montemayor Medio', 'ea', '1976-06-24', 'M', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(6, 6, 1, 'Patricia', 'Quintanilla', 'RUC', '4670163096', '+34 915-180551', 'Rúa Laura, 283, Ático 3º, 26352, Menchaca del Penedès', 'doloribus', '1991-05-22', 'F', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(7, 7, 2, 'Jon', 'Chapa', 'OTRO', '2334027893', '+34 939 08 3968', 'Plaza Francisca, 150, 0º D, 47996, Cintrón Baja', 'consequatur', '1995-11-12', 'M', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(8, 8, 6, 'Beatriz', 'Moral', 'OTRO', '5122119728', '+34 913-974961', 'Passeig Ojeda, 667, Entre suelo 7º, 29268, Ruiz de San Pedro', 'eligendi', '1977-07-11', 'F', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(9, 9, 6, 'José Antonio', 'Aragón', 'RUC', '6068620566', '969-09-7181', 'Travessera Ángel, 85, Entre suelo 8º, 29444, Villa Quesada del Puerto', 'pariatur', '1991-03-20', 'F', NULL, 'activo', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(10, 10, 5, 'Adam', 'Montenegro', 'CI', '7499227036', '+34 917 448200', 'Camino Ian, 6, Ático 3º, 29793, Pabón del Vallès', 'ad', '1991-07-23', 'M', NULL, 'inactivo', '2026-06-17 19:38:28', '2026-06-17 19:38:28');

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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `forma_farmaceuticas`
--

INSERT INTO `forma_farmaceuticas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'NASAL', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(2, 'SUPOSITORIO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(3, 'TABLETA SUBLINGUAL', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(4, 'LOCIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(5, 'ESPUMA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(6, 'SUSPENSIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(7, 'TABLETA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(8, 'INYECCIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(9, 'GOTAS', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(10, 'PARCHES', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(11, 'SPRAY', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(12, 'ÓVULOS', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(13, 'PASTILLA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(14, 'AEROSOL', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(15, 'NEBULIZADOR', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(16, 'INHALADOR', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(17, 'TABLETA MASTICABLE', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(18, 'CREMA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(19, 'JARABE', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(20, 'GEL', '2026-06-17 19:38:30', '2026-06-17 19:38:30');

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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inventarios`
--

INSERT INTO `inventarios` (`id`, `lote_id`, `ubicacion_fisica_id`, `compra_id`, `sucursal_id`, `producto_id`, `precio_compra_unidad`, `precio_venta_unidad`, `stock_actual`, `stock_minimo`, `stock_maximo`, `fecha_registro`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 1, 1, 1, 2.50, 5.00, 100, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(2, 2, 1, 1, 1, 2, 3.00, 6.00, 50, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(3, 3, 6, 1, 1, 3, 4.00, 8.00, 80, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(4, 4, 2, 2, 2, 4, 5.00, 10.00, 60, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(5, 5, 9, 2, 2, 5, 1.50, 3.00, 90, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(6, 6, 7, 2, 2, 6, 3.50, 7.00, 120, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(7, 7, 6, 3, 1, 1, 2.50, 5.00, 30, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(8, 8, 3, 3, 1, 2, 3.00, 6.00, 20, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(9, 9, 5, 4, 1, 7, 2.58, 13.90, 98, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(10, 10, 3, 4, 1, 8, 3.48, 6.88, 47, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(11, 11, 3, 4, 1, 9, 4.34, 7.18, 34, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(12, 12, 9, 4, 1, 10, 4.93, 4.09, 75, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(13, 13, 7, 4, 1, 11, 4.82, 3.26, 73, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(14, 14, 2, 4, 1, 12, 2.08, 5.72, 50, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(15, 15, 5, 4, 1, 13, 4.12, 11.90, 40, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(16, 16, 8, 4, 1, 14, 2.97, 14.71, 60, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(17, 17, 10, 4, 1, 15, 3.25, 7.12, 98, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(18, 18, 8, 4, 1, 16, 2.24, 13.32, 50, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(19, 19, 3, 5, 2, 17, 4.64, 14.04, 92, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(20, 20, 6, 5, 2, 18, 3.13, 9.27, 81, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(21, 21, 6, 5, 2, 19, 1.62, 10.63, 80, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(22, 22, 5, 5, 2, 20, 4.98, 10.70, 89, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(23, 23, 10, 5, 2, 21, 3.99, 5.42, 62, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(24, 24, 5, 5, 2, 22, 1.36, 13.25, 93, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(25, 25, 7, 5, 2, 23, 1.42, 11.81, 79, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(26, 26, 6, 5, 2, 24, 1.21, 4.36, 92, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(27, 27, 1, 5, 2, 25, 1.14, 8.59, 80, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(28, 28, 6, 5, 2, 26, 2.88, 4.97, 38, 10, 200, '2026-06-17', 'compra', '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `laboratorios`
--

INSERT INTO `laboratorios` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'VIAJES PINEDA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(2, 'GLOBAL ZÚÑIGA-GARCÍA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(3, 'PERALTA Y SOLORIO Y ASOC.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(4, 'AGUILERA DE SEGURA SA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(5, 'RAYA-ROIG', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(6, 'GLOBAL MARRERO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(7, 'ROMO DE GRANADOS E HIJA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(8, 'MUNGUÍA-SANTOS E HIJA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(9, 'JUÁREZ DE COLLADO Y FLIA.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(10, 'CORPORACIÓN GIMENO SRL', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(11, 'CENTRO SANTIAGO Y FLIA.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(12, 'URÍAS-SEGURA E HIJOS', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(13, 'MEJÍA Y MARRERO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(14, 'BERMEJO, NARVÁEZ Y QUEZADA Y FLIA.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(15, 'GLOBAL ALANIZ-OTERO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(16, 'ROLDÁN, ESTÉVEZ Y BALLESTEROS SA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(17, 'RIERA-GUERRA S. DE H.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(18, 'GRUPO GALLEGOS', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(19, 'MANZANO, MONTALVO Y SANTAMARÍA S. DE H.', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(20, 'GARCÍA-FLÓREZ SRL', '2026-06-17 19:38:30', '2026-06-17 19:38:30');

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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lotes`
--

INSERT INTO `lotes` (`id`, `producto_id`, `proveedor_id`, `numero_lote`, `fecha_vencimiento`, `fecha_fabricacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'LOTE-001', '2026-12-31', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(2, 2, 1, 'LOTE-002', '2026-11-30', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(3, 3, 1, 'LOTE-003', '2027-01-15', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(4, 4, 2, 'LOTE-004', '2026-10-20', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(5, 5, 2, 'LOTE-005', '2026-09-10', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(6, 6, 2, 'LOTE-006', '2027-03-01', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(7, 1, 1, 'LOTE-EXP', '2026-07-02', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(8, 2, 1, 'LOTE-VENC', '2026-06-07', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(9, 7, 2, 'LOTE-MASIVO-A01', '2027-12-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(10, 8, 2, 'LOTE-MASIVO-A02', '2027-09-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(11, 9, 2, 'LOTE-MASIVO-A03', '2027-07-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(12, 10, 2, 'LOTE-MASIVO-A04', '2026-10-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(13, 11, 2, 'LOTE-MASIVO-A05', '2027-11-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(14, 12, 2, 'LOTE-MASIVO-A06', '2027-06-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(15, 13, 2, 'LOTE-MASIVO-A07', '2027-06-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(16, 14, 2, 'LOTE-MASIVO-A08', '2027-08-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(17, 15, 2, 'LOTE-MASIVO-A09', '2027-02-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(18, 16, 2, 'LOTE-MASIVO-A10', '2027-01-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(19, 17, 1, 'LOTE-MASIVO-B01', '2027-08-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(20, 18, 1, 'LOTE-MASIVO-B02', '2027-11-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(21, 19, 1, 'LOTE-MASIVO-B03', '2027-04-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(22, 20, 1, 'LOTE-MASIVO-B04', '2027-02-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(23, 21, 1, 'LOTE-MASIVO-B05', '2027-03-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(24, 22, 1, 'LOTE-MASIVO-B06', '2027-09-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(25, 23, 1, 'LOTE-MASIVO-B07', '2027-08-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(26, 24, 1, 'LOTE-MASIVO-B08', '2027-01-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(27, 25, 1, 'LOTE-MASIVO-B09', '2027-09-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31'),
(28, 26, 1, 'LOTE-MASIVO-B10', '2027-01-17', '2026-03-17', '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
(5, 'App\\Models\\User', 1),
(5, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 3),
(5, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 8),
(5, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 10),
(1, 'App\\Models\\User', 11);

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

--
-- Volcado de datos para la tabla `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('admin@admin.com', '$2y$12$yc6lxTFWETnbj8Or7Sy3wO2hXvxcHS8mULca.4tvyb6Zwr3Ode27.', '2026-06-18 00:07:17');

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
(1, 'ver dashboard', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(2, 'ver perfil', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(3, 'actualizar perfil', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(4, 'cambiar contraseña', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(5, 'ver ajustes', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(6, 'guardar ajustes', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(7, 'ver roles', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(8, 'guardar rol', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(9, 'actualizar rol', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(10, 'eliminar rol', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(11, 'ver permisos', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(12, 'actualizar permisos', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(13, 'ver usuarios', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(14, 'guardar usuario', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(15, 'actualizar usuario', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(16, 'eliminar usuario', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(17, 'ver sucursales', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(18, 'guardar sucursal', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(19, 'actualizar sucursal', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(20, 'eliminar sucursal', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(21, 'ver ubicaciones', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(22, 'guardar ubicacion', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(23, 'actualizar ubicacion', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(24, 'eliminar ubicacion', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(25, 'ver categorias', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(26, 'guardar categoria', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(27, 'actualizar categoria', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(28, 'eliminar categoria', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(29, 'ver laboratorios', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(30, 'guardar laboratorio', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(31, 'actualizar laboratorio', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(32, 'eliminar laboratorio', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(33, 'ver formas farmaceuticas', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(34, 'guardar forma farmaceutica', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(35, 'actualizar forma farmaceutica', 'web', '2026-06-17 19:38:10', '2026-06-17 19:38:10'),
(36, 'eliminar forma farmaceutica', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(37, 'ver presentaciones', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(38, 'guardar presentacion', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(39, 'actualizar presentacion', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(40, 'eliminar presentacion', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(41, 'ver empleados', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(42, 'guardar empleado', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(43, 'actualizar empleado', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(44, 'eliminar empleado', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(45, 'ver productos', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(46, 'ver formulario crear producto', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(47, 'guardar producto', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(48, 'ver detalle producto', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(49, 'ver formulario editar producto', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(50, 'actualizar producto', 'web', '2026-06-17 19:38:11', '2026-06-17 19:38:11'),
(51, 'eliminar producto', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(52, 'ver proveedores', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(53, 'guardar proveedor', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(54, 'actualizar proveedor', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(55, 'eliminar proveedor', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(56, 'ver clientes', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(57, 'buscar clientes select2', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(58, 'guardar cliente', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(59, 'actualizar cliente', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(60, 'eliminar cliente', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(61, 'ver lotes', 'web', '2026-06-17 19:38:12', '2026-06-17 19:38:12'),
(62, 'ver detalle lote', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(63, 'ver ordenes compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(64, 'ver formulario crear orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(65, 'guardar orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(66, 'ver detalle orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(67, 'ver formulario editar orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(68, 'actualizar orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(69, 'eliminar orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(70, 'agregar item orden compra', 'web', '2026-06-17 19:38:13', '2026-06-17 19:38:13'),
(71, 'actualizar item orden compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(72, 'eliminar item orden compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(73, 'limpiar items orden compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(74, 'enviar email orden compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(75, 'enviar whatsapp orden compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(76, 'ver compras', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(77, 'ver formulario crear compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(78, 'guardar compra', 'web', '2026-06-17 19:38:14', '2026-06-17 19:38:14'),
(79, 'guardar lote desde compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(80, 'ver detalle compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(81, 'ver formulario editar compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(82, 'actualizar compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(83, 'eliminar compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(84, 'agregar item compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(85, 'actualizar item compra', 'web', '2026-06-17 19:38:15', '2026-06-17 19:38:15'),
(86, 'eliminar item compra', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(87, 'limpiar items compra', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(88, 'buscar productos select2', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(89, 'buscar inventarios select2', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(90, 'ver inventario panel', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(91, 'ver inventario resumen', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(92, 'ver inventario existencias', 'web', '2026-06-17 19:38:16', '2026-06-17 19:38:16'),
(93, 'ver inventario movimientos', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(94, 'ver inventario ajustes', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(95, 'ver formulario crear ajuste inventario', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(96, 'guardar ajuste inventario', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(97, 'eliminar ajuste inventario', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(98, 'ver inventario kardex', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(99, 'ver inventario lotes vencimiento', 'web', '2026-06-17 19:38:17', '2026-06-17 19:38:17'),
(100, 'ver inventario traslados', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(101, 'ver formulario crear traslado inventario', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(102, 'guardar traslado inventario', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(103, 'ver detalle traslado inventario', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(104, 'recibir traslado inventario', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(105, 'cancelar traslado inventario', 'web', '2026-06-17 19:38:18', '2026-06-17 19:38:18'),
(106, 'ver inventario reportes', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(107, 'ver cajas', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(108, 'guardar caja', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(109, 'actualizar caja', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(110, 'eliminar caja', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(111, 'ver arqueos', 'web', '2026-06-17 19:38:19', '2026-06-17 19:38:19'),
(112, 'ver formulario crear arqueo', 'web', '2026-06-17 19:38:20', '2026-06-17 19:38:20'),
(113, 'guardar arqueo', 'web', '2026-06-17 19:38:20', '2026-06-17 19:38:20'),
(114, 'ver detalle arqueo', 'web', '2026-06-17 19:38:20', '2026-06-17 19:38:20'),
(115, 'ver formulario cerrar arqueo', 'web', '2026-06-17 19:38:20', '2026-06-17 19:38:20'),
(116, 'cerrar arqueo', 'web', '2026-06-17 19:38:20', '2026-06-17 19:38:20'),
(117, 'ver formulario editar arqueo', 'web', '2026-06-17 19:38:21', '2026-06-17 19:38:21'),
(118, 'actualizar arqueo', 'web', '2026-06-17 19:38:21', '2026-06-17 19:38:21'),
(119, 'eliminar arqueo', 'web', '2026-06-17 19:38:21', '2026-06-17 19:38:21'),
(120, 'guardar detalle arqueo', 'web', '2026-06-17 19:38:21', '2026-06-17 19:38:21'),
(121, 'actualizar detalle arqueo', 'web', '2026-06-17 19:38:22', '2026-06-17 19:38:22'),
(122, 'eliminar detalle arqueo', 'web', '2026-06-17 19:38:22', '2026-06-17 19:38:22'),
(123, 'ver formulario crear venta', 'web', '2026-06-17 19:38:22', '2026-06-17 19:38:22'),
(124, 'ver checkout venta', 'web', '2026-06-17 19:38:22', '2026-06-17 19:38:22'),
(125, 'guardar venta', 'web', '2026-06-17 19:38:22', '2026-06-17 19:38:22'),
(126, 'agregar item venta', 'web', '2026-06-17 19:38:23', '2026-06-17 19:38:23'),
(127, 'actualizar item venta', 'web', '2026-06-17 19:38:23', '2026-06-17 19:38:23'),
(128, 'limpiar items venta', 'web', '2026-06-17 19:38:23', '2026-06-17 19:38:23'),
(129, 'eliminar item venta', 'web', '2026-06-17 19:38:24', '2026-06-17 19:38:24'),
(130, 'ver formulario editar venta', 'web', '2026-06-17 19:38:25', '2026-06-17 19:38:25'),
(131, 'actualizar venta', 'web', '2026-06-17 19:38:25', '2026-06-17 19:38:25'),
(132, 'ver ventas', 'web', '2026-06-17 19:38:25', '2026-06-17 19:38:25'),
(133, 'ver historial ventas', 'web', '2026-06-17 19:38:25', '2026-06-17 19:38:25'),
(134, 'exportar ventas', 'web', '2026-06-17 19:38:26', '2026-06-17 19:38:26'),
(135, 'ver reportes ventas', 'web', '2026-06-17 19:38:26', '2026-06-17 19:38:26'),
(136, 'ver reporte ventas', 'web', '2026-06-17 19:38:26', '2026-06-17 19:38:26'),
(137, 'ver detalle venta', 'web', '2026-06-17 19:38:26', '2026-06-17 19:38:26'),
(138, 'cancelar venta', 'web', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(139, 'imprimir venta', 'web', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(140, 'imprimir ticket venta', 'web', '2026-06-17 19:38:27', '2026-06-17 19:38:27');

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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presentacions`
--

INSERT INTO `presentacions` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'SOBRE', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(2, 'EMULSIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(3, 'PASTA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(4, 'GEL', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(5, 'FRASCO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(6, 'POLVO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(7, 'UNIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(8, 'AMPOLLA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(9, 'SOLUCIÓN', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(10, 'BOLSITA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(11, 'CREMA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(12, 'LOCION', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(13, 'BLÍSTER', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(14, 'COLIRIO', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(15, 'PARCHES', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(16, 'BARRA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(17, 'PAQUETE', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(18, 'NÁDULA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(19, 'CAJA', '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(20, 'COMPRIMIDO', '2026-06-17 19:38:30', '2026-06-17 19:38:30');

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
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `laboratorio_id`, `forma_farmaceutica_id`, `presentacion_id`, `codigo_producto`, `codigo_barra`, `nombre_comercial`, `nombre_generico`, `concentracion`, `accion_terapeutica`, `unidad_medida`, `usa_receta`, `imagen`, `created_at`, `updated_at`) VALUES
(1, 8, 15, 15, 17, 'PRD-52010', '5660644761246', 'PREDNISOL', 'PREDNISONA', NULL, 'ANTIPIRETICO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(2, 8, 16, 15, 4, 'PRD-61574', NULL, 'IBUREL', 'IBUPROFENO', '10', 'ANTISEPTICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(3, 1, 12, NULL, NULL, 'PRD-54065', '3016129069909', 'RANITID', 'RANITIDINA', NULL, 'HIPOLIPEMICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(4, 8, 11, NULL, 15, 'PRD-76311', '8364090929380', 'LORATEX', 'LORATADINA', '250', 'ANTIPIRETICO', NULL, 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(5, 4, 14, 18, NULL, 'PRD-36506', '1567053037003', 'OMEPRAL', 'OMEPRAZOL', '250', 'HORMONAL', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(6, 5, 20, NULL, 7, 'PRD-50276', '6089905405204', 'CLORINOL', 'CLORHEXIDINA', '50', NULL, 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(7, 7, 9, 3, 4, 'PRD-34148', '4019035612982', 'PARACET PLUS', 'PARACETAMOL', '500', 'REHIDRATANTE', 'g', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(8, 6, 12, 4, 20, 'PRD-76099', '5079689614485', 'PREDNISOL', 'PREDNISONA', '1', 'HORMONAL', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(9, 8, 11, 20, 19, 'PRD-12440', '9343489895644', 'LORATEX', 'LORATADINA', '2', 'ANALGESICO', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(10, 3, 4, 8, 15, 'PRD-09765', NULL, 'CALCIOR', 'CARBONATO DE CALCIO', '50', 'INMUNOMODULADOR', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(11, 9, 4, 8, NULL, 'PRD-06640', NULL, 'VITAMAX D', 'VITAMINA D', '50', 'ANTISEPTICO', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(12, 4, 19, 16, 11, 'PRD-24516', '6370086480443', 'IBUREL', 'IBUPROFENO', NULL, 'ANTIINFLAMATORIO', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(13, 1, 3, 1, 17, 'PRD-58414', '5960744645341', 'ANEXAL', 'CICLOFERON', '250', 'INMUNOMODULADOR', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(14, 9, 19, 6, 1, 'PRD-80834', NULL, 'RANITID', 'RANITIDINA', '2', 'REHIDRATANTE', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(15, 10, 2, 1, 9, 'PRD-55823', '2874305252113', 'PROBIOLAC', 'LACTOBACILLUS', '5', NULL, 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(16, 5, 7, 16, 18, 'PRD-79301', '0241308787384', 'LIDOCARE', 'LIDOCAINA', '250', 'ANALGESICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(17, 10, 11, NULL, NULL, 'PRD-53974', '2309087429562', 'RANITID', 'RANITIDINA', '5', 'BRONCODILATADOR', NULL, 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(18, 9, 15, 4, NULL, 'PRD-79575', '0931773159453', 'LIDOCARE', 'LIDOCAINA', '500', NULL, 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(19, 1, 5, 14, 8, 'PRD-85640', NULL, 'METFORMEX', 'METFORMINA', '50', 'BRONCODILATADOR', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(20, 6, 14, 11, 16, 'PRD-73499', NULL, 'PREDNISOL', 'PREDNISONA', '50', 'ANTIGRIPAL', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(21, 9, 4, 4, 3, 'PRD-33663', '3596683766913', 'AMOXILIN', 'AMOXICILINA', '5', 'BRONCODILATADOR', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(22, 8, 3, 16, NULL, 'PRD-66181', '4169218837754', 'RANITID', 'RANITIDINA', '500', 'ANTIGRIPAL', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(23, 3, 10, 4, 10, 'PRD-76063', '4006687456894', 'PREDNISOL', 'PREDNISONA', '10', 'ANALGESICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(24, 5, NULL, 16, 17, 'PRD-36923', '7653399118125', 'CLORINOL', 'CLORHEXIDINA', '50', 'ANTIALERGICO', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(25, 5, 15, 17, 10, 'PRD-41137', '6091795085334', 'CLARITRON', 'CLARITROMICINA', '1', NULL, 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(26, 3, 1, 5, 12, 'PRD-73019', NULL, 'LORATEX', 'LORATADINA', '0.5', 'ANTIALERGICO', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(27, 4, 1, 6, 6, 'PRD-44734', '6510464482631', 'PREDNISOL', 'PREDNISONA', '100', 'VITAMINICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(28, 1, 8, 15, 15, 'PRD-58101', '4196592716108', 'AZITROMAX', 'AZITROMICINA', '500', 'INMUNOMODULADOR', 'g', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(29, 3, 20, 19, 4, 'PRD-21647', '6046935984901', 'RANITID', 'RANITIDINA', '50', 'REHIDRATANTE', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(30, 4, 16, 2, 18, 'PRD-33851', '5058182827656', 'CLORINOL', 'CLORHEXIDINA', '50', 'ANTIDIABETICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(31, 10, 11, 7, 10, 'PRD-62033', NULL, 'ATORVAST', 'ATORVASTATINA', '50', 'BRONCODILATADOR', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(32, 7, 14, 20, 19, 'PRD-92003', '2312061288533', 'CLARITRON', 'CLARITROMICINA', '50', 'ANTIPIRETICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(33, 6, 16, NULL, 11, 'PRD-61007', '2525434998869', 'CALCIOR', 'CARBONATO DE CALCIO', '500', 'SUPLEMENTO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(34, 3, 3, 5, 13, 'PRD-31839', NULL, 'OMEPRAL', 'OMEPRAZOL', '0.5', 'ANALGESICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(35, 4, NULL, 19, 15, 'PRD-92318', '5875272834041', 'PARACET PLUS', 'PARACETAMOL', '20', 'ANTISEPTICO', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(36, 10, 18, 19, 14, 'PRD-73976', NULL, 'OMEPRAL', 'OMEPRAZOL', '0.5', 'ANTIALERGICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(37, 5, 14, 19, 9, 'PRD-33259', NULL, 'CLORINOL', 'CLORHEXIDINA', '1', 'ANTIPIRETICO', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(38, 8, 17, 10, 5, 'PRD-78695', NULL, 'LIDOCARE', 'LIDOCAINA', '500', 'HIPOLIPEMICO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(39, 2, 8, 14, 6, 'PRD-71801', '8004122359356', 'CALCIOR', 'CARBONATO DE CALCIO', '10', 'VITAMINICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(40, 8, 15, 15, 3, 'PRD-94171', '3364945966850', 'PARACET PLUS', 'PARACETAMOL', '20', 'HORMONAL', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(41, 3, 20, NULL, 2, 'PRD-57672', '2590563327061', 'AMOXILIN', 'AMOXICILINA', '20', 'ANTIINFLAMATORIO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(42, 10, NULL, NULL, 16, 'PRD-83810', '7225951199791', 'PARACET PLUS', 'PARACETAMOL', '250', 'ANTIALERGICO', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(43, 2, 8, NULL, 11, 'PRD-33116', '2339931529199', 'PREDNISOL', 'PREDNISONA', '0.5', 'CORTICOIDE', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(44, 9, 11, 2, 4, 'PRD-21222', '3109183265888', 'PARACET PLUS', 'PARACETAMOL', '250', NULL, 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(45, 4, 11, 7, 7, 'PRD-70340', NULL, 'IBUREL', 'IBUPROFENO', '0.5', 'VITAMINICO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(46, 6, 19, 16, 20, 'PRD-89504', '8634585064086', 'CLORINOL', 'CLORHEXIDINA', '100', 'VITAMINICO', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(47, 1, 16, 9, 19, 'PRD-04208', '5949456049419', 'METFORMEX', 'METFORMINA', '250', 'ANTIGRIPAL', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(48, 1, 13, 3, 17, 'PRD-48892', '1171039669424', 'RENOXIN', 'LEVOTIROXINA', '2', 'INMUNOMODULADOR', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(49, 10, 2, 15, 3, 'PRD-06324', '6295303905784', 'RANITID', 'RANITIDINA', '50', 'ANTIPIRETICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(50, 6, 16, NULL, NULL, 'PRD-63859', '1188582392796', 'CLARITRON', 'CLARITROMICINA', '2', 'HIPOLIPEMICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(51, 2, NULL, 17, 12, 'PRD-54587', '5570297490505', 'PROBIOLAC', 'LACTOBACILLUS', '0.5', 'ANTIGRIPAL', NULL, 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(52, 7, 17, 2, 20, 'PRD-03336', '0477309339896', 'PREDNISOL', 'PREDNISONA', '500', 'ANTIALERGICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(53, 7, 9, 3, 18, 'PRD-52606', '4250886061774', 'LORATEX', 'LORATADINA', '50', 'HORMONAL', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(54, 1, 13, 16, 10, 'PRD-22307', NULL, 'CLORINOL', 'CLORHEXIDINA', '20', 'SUPLEMENTO', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(55, 5, 16, 8, 16, 'PRD-19355', '7448205876925', 'AZITROMAX', 'AZITROMICINA', '500', 'ANTIDIABETICO', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(56, 9, 2, 5, 13, 'PRD-40653', '5334543787560', 'RENOXIN', 'LEVOTIROXINA', '2', 'ANTIGRIPAL', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(57, 8, 12, 14, 17, 'PRD-25266', '6592698570113', 'LIDOCARE', 'LIDOCAINA', NULL, 'ANTIINFLAMATORIO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(58, 8, NULL, 1, 10, 'PRD-66704', '2237008584885', 'ANEXAL', 'CICLOFERON', '5', 'INMUNOMODULADOR', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(59, 3, 5, 14, 10, 'PRD-66172', '0107584031895', 'LORATEX', 'LORATADINA', '5', 'ANALGESICO', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(60, 5, 10, 6, 18, 'PRD-95807', '1028980356699', 'VITAMAX D', 'VITAMINA D', '5', 'BRONCODILATADOR', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(61, 3, 18, 14, 17, 'PRD-43268', '9641152351290', 'DICLOFEN', 'DICLOFENACO', '250', 'HORMONAL', 'g', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(62, 8, NULL, 3, 8, 'PRD-56711', '8861915405742', 'AZITROMAX', 'AZITROMICINA', '50', 'ANALGESICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(63, 5, 1, NULL, 1, 'PRD-74547', '6321212237064', 'RENOXIN', 'LEVOTIROXINA', '20', 'INMUNOMODULADOR', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(64, 1, 15, 2, 7, 'PRD-27836', '0153442496225', 'LIDOCARE', 'LIDOCAINA', '2', 'ANTIALERGICO', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(65, 1, 8, NULL, NULL, 'PRD-58293', '7071254852907', 'CLARITRON', 'CLARITROMICINA', '20', 'ANALGESICO', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(66, 9, 7, 18, 7, 'PRD-89405', '2872402241562', 'CLORINOL', 'CLORHEXIDINA', '10', 'HIPOLIPEMICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(67, 6, 7, 11, NULL, 'PRD-97491', NULL, 'OMEPRAL', 'OMEPRAZOL', '250', 'ANTIBIOTICO', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(68, 4, 5, 2, 12, 'PRD-04187', '5547792819360', 'RENOXIN', 'LEVOTIROXINA', '100', 'ANTIPIRETICO', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(69, 5, 5, 6, 1, 'PRD-39102', NULL, 'ANEXAL', 'CICLOFERON', '10', 'HIPOLIPEMICO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(70, 8, 7, 19, 18, 'PRD-58937', '0680528848660', 'LORATEX', 'LORATADINA', '20', 'BRONCODILATADOR', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(71, 6, 12, 13, 10, 'PRD-90009', '2481774916586', 'AZITROMAX', 'AZITROMICINA', '250', 'ANTIDIABETICO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(72, 1, 4, 4, NULL, 'PRD-79112', '1740119043551', 'RENOXIN', 'LEVOTIROXINA', '2', 'VITAMINICO', 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(73, 2, 12, 8, 18, 'PRD-70065', '5427321523244', 'AZITROMAX', 'AZITROMICINA', '1', 'INMUNOMODULADOR', NULL, 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(74, 9, 1, 1, 4, 'PRD-91138', '4404697184545', 'RANITID', 'RANITIDINA', '5', 'SUPLEMENTO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(75, 9, 5, 1, 11, 'PRD-73603', NULL, 'LIDOCARE', 'LIDOCAINA', '500', 'ANTIALERGICO', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(76, 5, 14, 11, NULL, 'PRD-42202', '3935140188621', 'ANEXAL', 'CICLOFERON', '50', 'REHIDRATANTE', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(77, 9, 8, 5, 18, 'PRD-90069', NULL, 'AZITROMAX', 'AZITROMICINA', '1', NULL, 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(78, 1, 3, 5, 9, 'PRD-75042', '6056141182720', 'PARACET PLUS', 'PARACETAMOL', '5', 'CORTICOIDE', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(79, 8, 5, 7, 5, 'PRD-06448', '4508439366740', 'PREDNISOL', 'PREDNISONA', '100', 'CORTICOIDE', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(80, 5, 11, 12, 8, 'PRD-10720', '6410692276315', 'RANITID', 'RANITIDINA', '0.5', NULL, 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(81, 8, 17, 4, 12, 'PRD-72184', '3257736142988', 'VITAMAX D', 'VITAMINA D', '20', 'ANTIALERGICO', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(82, 5, 9, 1, 1, 'PRD-08793', '5965284336292', 'IBUREL', 'IBUPROFENO', '100', 'BRONCODILATADOR', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(83, 10, 3, 2, NULL, 'PRD-71082', NULL, 'METFORMEX', 'METFORMINA', '20', 'CORTICOIDE', 'mcg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(84, 7, 1, NULL, 14, 'PRD-83833', '2236026062045', 'AZITROMAX', 'AZITROMICINA', '20', 'INMUNOMODULADOR', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(85, 9, 6, 4, 11, 'PRD-78735', '9655846308204', 'PROBIOLAC', 'LACTOBACILLUS', NULL, NULL, 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(86, 5, 8, 8, 18, 'PRD-97869', '6939598063073', 'IBUREL', 'IBUPROFENO', '500', 'ANTIBIOTICO', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(87, 4, 17, 8, 3, 'PRD-99214', '3005961502199', 'PARACET PLUS', 'PARACETAMOL', '2', 'BRONCODILATADOR', 'g', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(88, 8, 11, 5, NULL, 'PRD-05543', '9194339059562', 'SALBUVENT', 'SALBUTAMOL', '250', NULL, 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(89, 7, 11, 1, 17, 'PRD-87126', '8742279268867', 'RANITID', 'RANITIDINA', NULL, 'ANALGESICO', 'g', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(90, 9, NULL, 9, 8, 'PRD-07513', '9103099688511', 'CLARITRON', 'CLARITROMICINA', '500', 'SUPLEMENTO', 'UI', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(91, 2, 16, 12, NULL, 'PRD-57015', NULL, 'IBUREL', 'IBUPROFENO', '0.5', 'HORMONAL', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(92, 8, 11, 9, 12, 'PRD-52724', '8930724579691', 'ATORVAST', 'ATORVASTATINA', '5', 'HIPOLIPEMICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(93, 3, 7, 13, 7, 'PRD-65412', '3515941395020', 'PARACET PLUS', 'PARACETAMOL', '50', 'ANALGESICO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(94, 1, 19, 7, 13, 'PRD-84019', '0682457998837', 'LORATEX', 'LORATADINA', NULL, 'BRONCODILATADOR', 'ml', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(95, 1, 18, 9, 20, 'PRD-26614', '0111351703299', 'DICLOFEN', 'DICLOFENACO', '100', 'ANTIALERGICO', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(96, 3, 5, 15, 5, 'PRD-09327', '9717116835923', 'PROBIOLAC', 'LACTOBACILLUS', NULL, 'ANTISEPTICO', 'UI', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(97, 10, 3, 16, 1, 'PRD-42673', '7038749923362', 'PROBIOLAC', 'LACTOBACILLUS', '0.5', NULL, 'mg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(98, 4, 6, NULL, 19, 'PRD-46011', '8549918692876', 'VITAMAX D', 'VITAMINA D', '100', 'INMUNOMODULADOR', 'mcg', 0, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(99, 5, 15, 6, 1, 'PRD-27793', '8359945075103', 'AZITROMAX', 'AZITROMICINA', '5', 'ANTIDIABETICO', 'ml', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30'),
(100, 10, 18, 19, 4, 'PRD-32293', '5055277330479', 'CLARITRON', 'CLARITROMICINA', '1', 'ANTIINFLAMATORIO', 'mg', 1, NULL, '2026-06-17 19:38:30', '2026-06-17 19:38:30');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `telefono`, `email`, `direccion`, `empresa`, `notas`) VALUES
(1, 'Sra. Nuria Chacón', '+34 947-872453', 'marin.teresa@example.com', 'Avenida Herrera, 83, Ático 6º, 12425, Soto Medio', 'Viajes Paz y Asoc.', 'Animi quis rerum et debitis et sapiente maiores.'),
(2, 'Dr. Ángeles Corrales Hijo', '+34 959-17-8344', 'zcrespo@example.com', 'Plaça Yago, 7, 2º 9º, 22762, L\' Elizondo del Vallès', 'Briones, Rubio y Calvillo S. de H.', NULL),
(3, 'Nerea Raya', '+34 909 041195', 'ignacio.montero@example.org', 'Plaça Muñiz, 24, 7º A, 40216, Lebrón del Vallès', 'Pedraza, Simón y Delacrúz y Asoc.', 'Dolorem laudantium aliquid nulla incidunt illum.'),
(4, 'Dr. Alonso Plaza Hijo', '+34 939 384818', 'josemanuel.barrera@example.com', 'Calle Óscar, 589, 0º D, 38779, Los Vera', 'Gálvez de Arroyo S. de H.', 'Consequatur laborum consequatur ea ut velit.'),
(5, 'Jesús Castro', '+34 972 72 4230', 'gaytan.izan@example.com', 'Plaça Álvaro, 997, 9º C, 48465, Vall Madera', 'Viajes Caro SA', NULL),
(6, 'Juan Vela', '996 98 8904', 'eduardo.gurule@example.org', 'Camino Patiño, 39, 7º 3º, 63647, O Varela', 'Beltrán y Gálvez y Flia.', 'Corporis quo sit harum quas illum ipsa facilis.'),
(7, 'Aitor Uribe Tercero', '+34 930-815756', 'pina.francisco@example.com', 'Travesía Mondragón, 783, Bajos, 06751, O Almonte', 'Global Armijo-Sierra', 'Occaecati maiores sapiente sit ullam.'),
(8, 'Cristian Cantú', '928 999016', 'rodriguez.ariadna@example.org', 'Travessera Marcos, 4, 6º F, 87824, Vázquez del Vallès', 'Ocasio-Serrato y Asoc.', 'Doloremque recusandae ut consequuntur at sit.'),
(9, 'Ana Isabel Serrato', '964 919966', 'nil.mena@example.org', 'Avinguda Manzano, 51, 0º D, 47237, El Botello Medio', 'Alonzo, Duran y Jáquez SA', 'Provident veniam aliquid et consequuntur veritatis.'),
(10, 'Asier Salazar Hijo', '+34 967021590', 'nrueda@example.org', 'Camiño Madera, 35, 4º D, 80181, La Roca Baja', 'Centro Oliva', 'Sit ipsam nesciunt suscipit maxime assumenda qui.');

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'SUPER ADMIN', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(2, 'ADMINISTRADOR', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(3, 'CONTADOR', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(4, 'VENDEDOR', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(5, 'EMPLEADO', 'web', '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(6, 'FACTURADOR', 'web', '2026-06-17 23:14:21', '2026-06-17 23:14:21');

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
(45, 5),
(48, 5),
(52, 5),
(56, 5),
(57, 5),
(58, 5),
(59, 5),
(60, 5),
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
('A0AAnMQkJr0rnyNRjKL2bQqh4FxOfj3g4lS9WMLC', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJzTUxLcm9ZYjVhYzFKeEtYeThjMVJxaXdNVk9HUG1FbnNIaURIbVVyIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvZmFybWFjaWFcL3B1YmxpY1wvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJhdXRoIjp7InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI6MTc4MTcyMTI4NX19', 1781721286),
('HsvsbtEoUmvzKvqFhxylyXaNh4n14aemne139oIk', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMc2FNNUlpMG51Qk9wUjFDbTZneFQxVEo4MVlHYnBhcXpjaTl4Z3cxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9mYXJtYWNpYVwvcHVibGljXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9mYXJtYWNpYVwvcHVibGljXC9wYXNzd29yZFwvcmVzZXRcLzQ4YmZkZjg2MWMxN2RiZjg4ZjcyMjA0YzE0YTFkNzAwZWFmYmViOTg2YzllODgxY2MwZDFmMzJkZDM0Njg5NWE/ZW1haWw9YWRtaW4lNDBhZG1pbi5jb20ifX0=', 1781726923),
('YeTp8W11qUzn5jeOEJAF4SzNhymAyDbreAJxlVmh', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIyeVpUQXR6eVNpWE9hcW8ycXptU3VnM3lPMG5Rb2xvaFdEOHVoT0IxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9mYXJtYWNpYVwvcHVibGljXC9ob21lIiwicm91dGUiOiJob21lIn0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyLCJhdXRoIjp7InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI6MTc4MTcyMzQyMX19', 1781724470);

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sucursals`
--

INSERT INTO `sucursals` (`id`, `nombre`, `direccion`, `telefono`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'CASA MATRIZ', 'Av. Principal 123 - Centro', '987654321', 1, '2026-06-17 19:38:09', '2026-06-17 19:38:09'),
(2, 'Fernández y Salvador SRL Oficina', 'Plaça Gaona, 68, 5º A, 75781, Las Del Río de Lemos', '954-78-6210', 1, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(3, 'Maestas de Pedroza Filial', 'Camino Zepeda, 3, 96º A, 02121, San Sauceda de Arriba', '993-24-0919', 1, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(4, 'Escribano de Pelayo Filial', 'Plaza Pau, 887, 89º F, 85860, As Orellana de las Torres', '990-71-9765', 1, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(5, 'Velásquez de Manzano Filial', 'Camino Ander, 8, Bajo 8º, 54598, Barrientos Alta', '+34 971-86-3718', 1, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(6, 'Corporación Salcido Oficina', 'Plaça Ariadna, 4, 5º D, 22256, Zúñiga Medio', '+34 929444986', 1, '2026-06-17 19:38:27', '2026-06-17 19:38:27');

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ubicacion_fisicas`
--

INSERT INTO `ubicacion_fisicas` (`id`, `sucursal_id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 3, 'Stock Auxiliar', NULL, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(2, 6, 'Zona de Preparación', NULL, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(3, 2, 'Depósito 2', 'Zona con control de temperatura y humedad.', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(4, 1, 'Almacén de Reservas', NULL, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(5, 4, 'Pasillo 2 - Anaquel C', 'Área secundaria para transferencias entre sucursales.', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(6, 5, 'Sección Fría', 'Cerca de la entrada principal, junto a recibo de mercadería.', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(7, 6, 'Área de Envíos', NULL, '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(8, 4, 'Bodega Central', 'Zona con control de temperatura y humedad.', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(9, 4, 'Pasillo 1 - Anaquel A', 'Área secundaria para transferencias entre sucursales.', '2026-06-17 19:38:27', '2026-06-17 19:38:27'),
(10, 6, 'Pasillo 1 - Anaquel B', 'Ubicación principal de inventario interno.', '2026-06-17 19:38:27', '2026-06-17 19:38:27');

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Paola Lorente', 'eric.ortega@example.net', '2026-06-17 19:38:27', '$2y$12$gNHC8fMBg4DwBMO2SlMei.rpOsteNZBlr/pqRnqqV3L5FbPruElsS', '25kG04sEQV', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(2, 'María Dolores Escobar', 'silvia.alfaro@example.org', '2026-06-17 19:38:28', '$2y$12$s5L0iIoqmRFiZyXG4ZRt5OKqAF7k4giktY.Zv80JgcmC9oqjiTW1q', 'WR9PZn7DtyaqGUEOYlosWGNHWaoMpj34Zlr63zlk9duZyaSUr0A3KzZFQnLx', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(3, 'Mar Adame', 'duenas.javier@example.net', '2026-06-17 19:38:28', '$2y$12$7Fhp0ki5BuAqfh0W7VzbCuYRm15IegXAe1sl2FlMWWi.fRZrAQQqW', 'DDYeWrqOPt', '2026-06-17 19:38:28', '2026-06-17 19:38:28'),
(4, 'Dña Esther De la Torre', 'juanjose63@example.com', '2026-06-17 19:38:28', '$2y$12$Y5QDUjrrDky7kkiVP6ik8.fxpWKVE/E2a8uagpOwWbl4mzL0MeAZ2', 'GJMXyb8Dj9', '2026-06-17 19:38:28', '2026-06-17 19:38:29'),
(5, 'Juan José Viera Hijo', 'mar.ozuna@example.org', '2026-06-17 19:38:28', '$2y$12$0ua1KU3De0ECz2rI89rvpe8emEaybA4menjgdz2zc3cuGIBiw9Ium', 'eLQAgL3c3Z', '2026-06-17 19:38:28', '2026-06-17 19:38:29'),
(6, 'Dña Mara Escudero', 'torrez.unai@example.org', '2026-06-17 19:38:28', '$2y$12$F2EV/H2emmpi0OTxBz1YNuoIRRLaJ3GofgmMZft03MfUtoNUoZnD.', '5jukptEOLi', '2026-06-17 19:38:28', '2026-06-17 19:38:29'),
(7, 'Gabriel Galarza', 'gaitan.santiago@example.org', '2026-06-17 19:38:28', '$2y$12$KW4JHOSbk9ErHdSTpdfNi.DjnfRoXdBVdz5LgyYd07c6wyKZKeWXC', 'D9FiRucKGt', '2026-06-17 19:38:28', '2026-06-17 19:38:29'),
(8, 'Samuel Quiñones', 'cesar28@example.com', '2026-06-17 19:38:28', '$2y$12$4d2jifYC99G/4CsjQjMt1u/hM1EFxT3lTbJsg36IY9NBTIt/Bvnay', 'F8CJ1yrfkM', '2026-06-17 19:38:28', '2026-06-17 19:38:30'),
(9, 'Esther Portillo', 'anamaria.soriano@example.org', '2026-06-17 19:38:28', '$2y$12$Gk9tJb0iZg/lEIEjitWMSuOb5Eami5H648u00HtkoWLiPgUT4IUei', 'dMNs54Ms7P', '2026-06-17 19:38:28', '2026-06-17 19:38:30'),
(10, 'Rosario Alcaráz', 'cristian.bustamante@example.org', '2026-06-17 19:38:28', '$2y$12$PuD1WAowe0fz4iDcYxfuEuhxVzM2wI2.Z4.CcxRxpL3dGF8R9d9Ui', '5ETnrWzzzC', '2026-06-17 19:38:28', '2026-06-17 19:38:30'),
(11, 'Freddy Hilari', 'admin@admin.com', NULL, '$2y$12$mp0KmXkwO/Q1zmXB8UxSUeGZkL4HIewolWjnV0sug7m2zPSk7WWGG', NULL, '2026-06-17 19:38:31', '2026-06-17 19:38:31');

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
