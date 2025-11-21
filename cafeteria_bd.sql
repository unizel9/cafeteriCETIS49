-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 18-11-2025 a las 16:26:14
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cafeteria_bd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

DROP TABLE IF EXISTS `detalle_pedido`;
CREATE TABLE IF NOT EXISTS `detalle_pedido` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `nombre` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id`, `pedido_id`, `producto_id`, `nombre`, `precio`, `cantidad`, `subtotal`) VALUES
(1, 1, 7, 'Churros', 15.00, 1, 15.00),
(2, 1, 1, 'Café Americano', 30.00, 1, 30.00),
(3, 2, 1, 'Café Americano', 30.00, 1, 30.00),
(4, 2, 7, 'Churros', 15.00, 1, 15.00),
(7, 4, 7, 'Churros', 15.00, 1, 15.00),
(8, 4, 3, 'Frappe de Café', 55.00, 1, 55.00),
(9, 5, 7, 'Churros', 15.00, 1, 15.00),
(17, 9, 5, 'Sandwich Jamón y Queso', 45.00, 1, 45.00),
(18, 10, 5, 'Sandwich Jamón y Queso', 45.00, 1, 45.00),
(19, 11, 8, 'Papas locas', 35.00, 1, 35.00),
(20, 12, 8, 'Papas locas', 35.00, 1, 35.00),
(21, 13, 9, 'Fresas con crema', 30.00, 1, 30.00),
(22, 13, 5, 'Sandwich Jamón y Queso', 45.00, 1, 45.00),
(23, 13, 2, 'Latte', 42.00, 1, 42.00),
(24, 14, 1, 'Café Americano', 30.00, 1, 30.00),
(25, 15, 7, 'Churros', 15.00, 1, 15.00),
(26, 16, 7, 'Churros', 15.00, 1, 15.00),
(30, 18, 7, 'Churros', 15.00, 1, 15.00),
(31, 19, 9, 'Fresas con crema', 30.00, 1, 30.00),
(32, 20, 7, 'Churros', 15.00, 1, 15.00),
(33, 20, 8, 'Papas locas', 35.00, 1, 35.00),
(34, 21, 7, 'Churros', 15.00, 1, 15.00),
(35, 22, 22, 'Hot Cackes', 50.00, 1, 50.00),
(36, 22, 18, 'Nuggets con papas', 40.00, 1, 40.00),
(37, 23, 22, 'Hot Cackes', 50.00, 1, 50.00),
(38, 24, 21, 'Flan', 20.00, 1, 20.00),
(39, 25, 22, 'Hot Cackes', 50.00, 1, 50.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_cliente` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('nuevo','preparacion','listo','entregado','cancelado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nuevo',
  `surtido` tinyint(1) NOT NULL DEFAULT '0',
  `numero_control` varchar(14) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `nombre_cliente`, `email`, `telefono`, `total`, `creado_en`, `estado`, `surtido`, `numero_control`) VALUES
(1, 'Daniel Castro Chávez', 'dc9798312@gmail.com', '4431196562', 45.00, '2025-10-16 02:07:25', 'entregado', 0, ''),
(2, 'Daniel Castro Chávez', 'dan@incan', '4431196562', 45.00, '2025-10-16 02:28:05', 'listo', 0, ''),
(4, 'Daniel Castro Chávez', 'dc9798312@gmail.com', '4431196562', 70.00, '2025-10-16 16:24:37', 'preparacion', 0, ''),
(5, 'Daniel Castro Chávez', 'dan@incan', '', 15.00, '2025-10-16 16:33:47', 'nuevo', 0, ''),
(9, 'ssdd', 'hh@gmail', '77', 45.00, '2025-11-06 23:49:48', 'nuevo', 0, ''),
(10, 'ssdd', 'hh@gmail', '77', 45.00, '2025-11-07 00:46:38', 'nuevo', 0, ''),
(11, 'ssdd', 'hh@gmail', '77', 35.00, '2025-11-07 01:32:30', 'preparacion', 0, ''),
(12, 'ssdd', 'hh@gmail', '77', 35.00, '2025-11-07 20:26:06', 'nuevo', 0, ''),
(13, 'ssdd', 'hh@gmail', '77', 117.00, '2025-11-07 21:03:12', 'nuevo', 0, ''),
(14, 'ssdd', 'hh@gmail', '77', 30.00, '2025-11-07 21:04:29', 'nuevo', 0, ''),
(15, 'ssdd', 'hh@gmail', '77', 15.00, '2025-11-08 03:24:24', 'nuevo', 0, ''),
(16, 'ssdd', 'hh@gmail', '77', 15.00, '2025-11-08 03:28:28', 'nuevo', 0, ''),
(18, 'Unizel', 'hh@gmail', '77', 15.00, '2025-11-11 14:31:50', 'nuevo', 0, ''),
(19, 'Unizel', 'hh@gmail', '77', 30.00, '2025-11-11 14:59:55', 'nuevo', 0, ''),
(20, 'unizel', 'hh@gmail', '77', 50.00, '2025-11-12 23:57:59', 'listo', 0, ''),
(21, 'unizel', 'hh@gmail', '77', 15.00, '2025-11-13 15:28:19', 'nuevo', 0, ''),
(22, 'Papas locas', 'fils4remydavon@gmail.com', '5515370364', 90.00, '2025-11-14 17:00:03', 'nuevo', 0, ''),
(23, 'Papas locas', 'fils4r@gmail.com', '5515370364', 50.00, '2025-11-14 18:37:40', 'nuevo', 0, ''),
(24, 'Alan', 'alan@gmail.com', '552332099', 20.00, '2025-11-17 22:26:05', 'nuevo', 0, ''),
(25, 'izel', 'alexei@cafeteria.com', '5515370364', 50.00, '2025-11-17 22:26:45', 'nuevo', 0, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

DROP TABLE IF EXISTS `productos`;
CREATE TABLE IF NOT EXISTS `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categoria` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT '0.00',
  `imagen_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `cantidad` int NOT NULL DEFAULT '0',
  `stock` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `categoria`, `precio`, `imagen_url`, `activo`, `creado_en`, `cantidad`, `stock`) VALUES
(37, 'wsfd', 'sfds', 'esr', 34.00, '', 1, '2025-11-18 04:55:08', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('admin','empleado') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'empleado',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password_hash`, `rol`, `creado_en`) VALUES
(1, 'Daniel Castro Chávez', 'dan@incan', '$2y$10$SQEVVv0F0gNm3xLgsiwGv.E0tvU68nmmobofZiFYUegrWOr6tYHGi', 'empleado', '2025-10-15 18:37:19'),
(3, 'izel', 'donkeraceite2134@gmail.com', '$2y$10$06Ix4t7fmUBF6mIPRtGHdeKvr844ohOVfN19XxOrnqlBXYBuNIBji', 'empleado', '2025-11-05 17:01:49'),
(6, 'alexei', 'alexei@cafeteria.com', '$2y$10$UI5XEhQWc4SKiuVXAstIueuqJBxrUbLeYMxpvy5ySvZIXYQyvQHDa', 'admin', '2025-11-13 15:24:48'),
(7, 'nava', 'nava@cafeteria.com', '$2y$10$YHwZp1ltmrIaTHiAMtd2lurN.7B8fHwavls7KeloFlKtk5KqAGyK6', 'empleado', '2025-11-13 15:26:27'),
(8, 'luis', 'luis@gmail.com', '$2y$10$X3rk1b/ahwGMUKSxHWM4dOS1p7gUfS2fVg3ilgOlurdedCkHb6GLi', 'admin', '2025-11-13 17:03:01');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
