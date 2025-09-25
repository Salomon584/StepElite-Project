-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-08-2025 a las 06:58:48
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

CREATE DATABASE IF NOT EXISTS stepe_db;
USE stepe_db;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `stepe_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes`
--

CREATE TABLE `ordenes` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `talla` varchar(10) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `nombre_cliente` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `codigo_postal` varchar(20) DEFAULT NULL,
  `num_tarjeta` varchar(20) NOT NULL,
  `fecha_vencimiento` varchar(5) NOT NULL,
  `cvv` varchar(4) NOT NULL,
  `nombre_titular` varchar(100) NOT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ordenes`
--

INSERT INTO `ordenes` (`id`, `id_producto`, `talla`, `tipo`, `nombre_cliente`, `telefono`, `email`, `direccion`, `ciudad`, `codigo_postal`, `num_tarjeta`, `fecha_vencimiento`, `cvv`, `nombre_titular`, `fecha_pedido`) VALUES
(1, 1, '8', 'envio', 'Josué Salomón Salvador Lara', '72070722', 'salo@gmail.com', 'San Francisco Gotera, Barrio el centro,  Avenida norte, casa número 6', 'San Francisco Gotera, Morazán', '03201', '098124567898765', '04/29', '597', 'Josué Salomón Salvador Lara', '2025-08-14 13:16:38'),
(2, 2, '8', 'envio', 'Josué Salomón Salvador Lara', '72070722', 'salvadorsalomon584@gmail.com', 'San Francisco Gotera, Barrio el centro,  Avenida norte, casa número 6', 'San Francisco Gotera, Morazán', '03201', '098712467890987', '04/30', '381', 'Josué Salomón Salvador Lara', '2025-08-25 12:25:18'),
(3, 1, '8', 'recoger', 'Josué Salomón Salvador Lara', '72070722', 'salo@gmail.com', NULL, NULL, NULL, '0987124509876542', '04/30', '381', 'Josué Salomón Salvador Lara', '2025-08-25 12:27:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `talla` varchar(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `stock`, `talla`) VALUES
(1, 'Nike Air Force 1', 'Zapatillas deportivas para running', 120.00, 'Nike_Air_Force_1.PNG', 98, ''),
(2, 'Adidas Ultraboost', 'Zapatillas ultra cómodas para entrenar', 150.00, 'Adidas_Ultraboost_5.PNG', 99, ''),
(3, 'Puma RS-X', 'Sneakers urbanos con estilo retro', 110.00, 'Puma_RS_X.PNG', 100, ''),
(4, 'Nike Joyride', 'Las Nike Joyride son zapatillas diseñadas para ofrecer una experiencia de amortiguación personalizada. Incorporan cápsulas llenas de pequeñas esferas de elastómero termoplástico (TPE) que se adaptan a la forma de tu pie, proporcionando una sensación de suavidad y rebote en cada paso. Son ideales para corredores que buscan comodidad y estilo en su calzado.', 75.00, 'NIKE_JOYRIDE.PNG', 100, '8,9,10,11'),
(5, 'VANS SK8 HI', NULL, 100.00, 'VANS_SK8_HI.PNG', 100, '8,9,10,11'),
(6, 'Converse Star Player 76', NULL, 150.00, 'Converse_Star_Player_76.PNG', 100, '8,9,10,11'),
(9, 'Nike Jordan 1', NULL, 170.00, 'nike_jordan_1.PNG', 100, '8,9,10,11'),
(10, 'VANS CLASSIC SLIP ON', NULL, 100.00, 'VANS_CLASSIC_SLIP__ON.PNG', 100, '8,9,10,11'),
(11, 'Converse All Star Lift High', NULL, 140.00, 'Converse_All_Star_Lift_High.PNG', 140, '8,9,10,11'),
(12, 'Crocs Rayo Mcqueen', NULL, 50.00, 'crocs_rayo_mcqueen.PNG', 100, '8,9,10,11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_tallas`
--

CREATE TABLE `producto_tallas` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `talla` varchar(20) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_tallas`
--

INSERT INTO `producto_tallas` (`id`, `id_producto`, `talla`, `stock`) VALUES
(1, 1, '8', 98),
(2, 2, '8', 99),
(3, 3, '8', 100);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','vendedor') NOT NULL DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Salo', 'salo@gmail.com', '$2y$10$R3.QjHW5yrS797IAxhAIBevqYaCbynTG47CO/LMMwsWTg64zjyOEq', 'cliente', '2025-08-14 12:42:03');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `producto_tallas`
--
ALTER TABLE `producto_tallas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ordenes`
--
ALTER TABLE `ordenes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `producto_tallas`
--
ALTER TABLE `producto_tallas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `producto_tallas`
--
ALTER TABLE `producto_tallas`
  ADD CONSTRAINT `producto_tallas_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
