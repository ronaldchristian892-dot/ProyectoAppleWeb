-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2025 a las 01:03:45
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `productos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion_principal` text DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_orden`
--

CREATE TABLE `detalles_orden` (
  `id_detalle` int(11) NOT NULL,
  `id_orden` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `cantidad` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `detalles_orden`
--

INSERT INTO `detalles_orden` (`id_detalle`, `id_orden`, `id_producto`, `nombre_producto`, `precio_unitario`, `cantidad`) VALUES
(1, 1, 2, 'iPhone 15 Pro Max', 1299.00, 1),
(2, 1, 10, 'AirPods Pro 2', 1099.00, 1),
(3, 2, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(4, 3, 12, 'AirPods Pro 2', 249.00, 1),
(5, 4, 14, 'MacBook Pro M3', 1999.00, 1),
(6, 5, 15, 'iPad Pro 12.9\"', 1099.00, 1),
(7, 6, 14, 'MacBook Pro M3', 1999.00, 2),
(8, 6, 13, 'Apple Watch Ultra', 755.00, 1),
(9, 6, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(10, 7, 14, 'MacBook Pro M3', 1999.00, 1),
(11, 8, 15, 'iPad Pro 12.9\"', 1099.00, 1),
(12, 8, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(13, 8, 13, 'Apple Watch Ultra', 755.00, 2),
(14, 8, 18, 'iPhone 12 Pro', 3700.00, 1),
(15, 9, 14, 'MacBook Pro M3', 1999.00, 1),
(16, 9, 13, 'Apple Watch Ultra', 755.00, 1),
(17, 9, 15, 'iPad Pro 12.9&quot;', 1099.00, 1),
(18, 9, 18, 'iPhone 12 Pro', 3700.00, 1),
(19, 10, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(20, 11, 12, 'AirPods Pro 2', 249.00, 1),
(21, 11, 14, 'MacBook Pro M3', 1999.00, 1),
(22, 12, 19, 'iPhone 16 Pro', 6800.00, 1),
(23, 12, 15, 'iPad Pro 12.9\"', 1099.00, 1),
(24, 13, 20, 'iPhone 13 Pro', 4600.00, 1),
(25, 13, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(26, 13, 13, 'Apple Watch Ultra', 755.00, 1),
(27, 14, 20, 'iPhone 13 Pro', 4600.00, 1),
(28, 14, 11, 'iPhone 15 Pro Max', 1299.00, 1),
(29, 15, 11, 'iPhone 15 Pro Max', 1299.00, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favorito` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `fecha_guardado` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes`
--

CREATE TABLE `ordenes` (
  `id_orden` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `correo_cliente` varchar(255) NOT NULL,
  `telefono_cliente` varchar(50) DEFAULT NULL,
  `direccion_entrega` varchar(500) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `total_orden` decimal(10,2) NOT NULL,
  `fecha_orden` datetime NOT NULL,
  `estado_orden` varchar(50) NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `ordenes`
--

INSERT INTO `ordenes` (`id_orden`, `id_cliente`, `nombre_cliente`, `correo_cliente`, `telefono_cliente`, `direccion_entrega`, `metodo_pago`, `total_orden`, `fecha_orden`, `estado_orden`) VALUES
(1, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '987 456 321', 'Av. Los Olivos 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Yape', 2829.64, '2025-11-11 20:21:37', 'Pendiente'),
(2, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '987 456 321', 'Av. Los Achancas 245, Urb. Pro, Distrito de Los olmos, Lima.', 'Yape', 1532.82, '2025-12-07 16:57:26', 'Pendiente'),
(3, NULL, 'Christian castro', 'Castroch55@gamil.com', '987 456 346', 'Av. Los Olivos 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Contraentrega', 293.82, '2025-12-07 16:59:10', 'Pendiente'),
(4, NULL, 'Christian castro', 'Castroch55@gamil.com', '987 456 346', 'Av. Los Olivos 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Yape', 2358.82, '2025-12-07 19:04:55', 'Completada'),
(5, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '987 456 370', 'Av. Los Olivos 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Plin', 1296.82, '2025-12-07 19:47:52', 'Pendiente'),
(6, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '987 456 346', 'Av. Los Achancas 245, Urb. Pro, Distrito de Los olmos, Lima.', 'Yape', 7141.36, '2025-12-12 17:14:01', 'Pendiente'),
(7, NULL, 'marcos darwin', 'Cashtom55@gamil.com', '456 890 664', 'Av. Los Oldrive 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Plin', 2358.82, '2025-12-12 20:22:47', 'Pendiente'),
(8, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '456 899 788', 'Av. Los Achancas 245, Urb. Pro, Distrito de Los olmos, Lima.', 'Tarjeta', 8977.44, '2025-12-12 21:01:06', 'Pendiente'),
(9, NULL, 'andy garzon', 'Castroch55@gamil.com', '455 667 334', 'Av. Los Achancas 245, Urb. Pro, Distrito de Los olmos, Lima.', 'Plin', 8912.54, '2025-12-12 21:59:13', 'Pendiente'),
(10, NULL, 'marcos darwin', 'Castroch55@gamil.com', '345 789 996', 'Av. Los Oldrive 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Tarjeta', 1532.82, '2025-12-13 00:11:15', 'Pendiente'),
(11, NULL, 'Christian castro', 'Chino55@gamil.com', '344 566 889', 'Av. Los Achancas 245, Urb. Pro, Distrito de Los olmos, Lima.', 'Plin', 2652.64, '2025-12-13 00:25:16', 'Pendiente'),
(12, NULL, 'marcos darwin', 'Cashtom55@gamil.com', '899 654 987', 'Av. Los Oldrive 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Yape', 9320.82, '2025-12-13 00:57:09', 'Completada'),
(13, NULL, 'Luis Fernández Ruiz', 'lfernandez.ruiz@hotmail.com', '+51 987 654 321', 'Av. Universitaria 890, Urb. Palao, Distrito de San Martín de Porres, Lima – Perú', 'Contraentrega', 7851.72, '2025-12-14 12:08:56', 'Enviado'),
(14, NULL, 'Christian Chino Urrutia', 'Chino55@gamil.com', '+51 987 654 321', 'Av. Los Olivos 245, Urb. Pro, Distrito de Los Olivos, Lima.', 'Contraentrega', 6960.82, '2025-12-14 12:36:51', 'Pendiente'),
(15, NULL, 'marcos darwin', 'lfernandez.ruiz@hotmail.com', '+51 987 654 321', 'Av. La mar 735, Urb. Pro, Distrito La Gran Manzana, Lima.', 'Plin', 1532.82, '2025-12-14 13:37:48', 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `store`
--

CREATE TABLE `store` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `store`
--

INSERT INTO `store` (`id`, `nombre`, `descripcion`, `precio`, `imagen`) VALUES
(11, 'iPhone 15 Pro Max', 'Chip A17 Pro y cámara avanzada.', 1299.00, 'upload/product-1.jpg'),
(12, 'AirPods Pro 2', 'Cancelación de ruido activa.', 249.00, 'upload/product-2.jpg'),
(13, 'Apple Watch Ultra', 'Diseñado para la aventura', 755.00, 'upload/product-3.jpg'),
(14, 'MacBook Pro M3', 'Chip M3 Pro y pantalla XDR.', 1999.00, 'upload/product-4.jpg'),
(15, 'iPad Pro 12.9\"', 'Pantalla XDR Y Chip M2. ', 1099.00, 'upload/product-5.jpg'),
(16, 'HomePod 2', 'Sonido inversivo con reconocimiento de habitaciones. ', 399.00, 'upload/product-6.jpg'),
(19, 'iPhone 16 Pro', 'ofrece potencia de última generación, cámaras avanzadas y un diseño premium con tecnología de alto rendimiento.', 6800.00, 'upload/693cff8ac88211765605258.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`) VALUES
(4, 'admin', 'admin123');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `detalles_orden`
--
ALTER TABLE `detalles_orden`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_orden` (`id_orden`);

--
-- Indices de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD UNIQUE KEY `idx_cliente_producto` (`id_cliente`,`id_producto`);

--
-- Indices de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  ADD PRIMARY KEY (`id_orden`),
  ADD KEY `id_cliente_idx` (`id_cliente`);

--
-- Indices de la tabla `store`
--
ALTER TABLE `store`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalles_orden`
--
ALTER TABLE `detalles_orden`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favorito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  MODIFY `id_orden` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `store`
--
ALTER TABLE `store`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_orden`
--
ALTER TABLE `detalles_orden`
  ADD CONSTRAINT `detalles_orden_ibfk_1` FOREIGN KEY (`id_orden`) REFERENCES `ordenes` (`id_orden`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
