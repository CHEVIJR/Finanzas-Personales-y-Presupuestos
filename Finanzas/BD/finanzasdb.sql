-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-07-2026 a las 00:26:51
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
-- Base de datos: `finanzasdb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `tipo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `tipo`) VALUES
(1, 'Salario', 'Ingreso'),
(2, 'Alimentación', 'Gasto'),
(3, 'Transporte', 'Gasto'),
(4, 'Entretenimiento', 'Gasto'),
(5, 'Servicios', 'Gasto'),
(6, 'Salud', 'Gasto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_contacto`
--

CREATE TABLE `mensajes_contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `motivo` varchar(50) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id_movimiento` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id_movimiento`, `id_usuario`, `id_categoria`, `monto`, `fecha`, `descripcion`) VALUES
(1, 1, 1, 15200.00, '2025-05-01', 'Quincena inicial'),
(2, 1, 2, 250.00, '2025-05-15', 'Despensa quincenal Walmart'),
(3, 1, 3, 100.00, '2025-05-16', 'Recarga tarjeta de transporte'),
(4, 1, 4, 400.00, '2025-05-17', 'Cine con amigos'),
(5, 1, 5, 800.00, '2025-05-18', 'Pago de luz e internet'),
(6, 1, 2, 120.00, '2025-05-19', 'Comida fonda'),
(7, 1, 6, 450.00, '2025-05-20', 'Consulta médica'),
(8, 1, 3, 150.00, '2025-05-21', 'Gasolina'),
(9, 1, 2, 85.00, '2025-05-22', 'Café y pan'),
(10, 1, 1, 15200.00, '2025-05-15', 'Segunda quincena'),
(11, 1, 4, 500.00, '2025-05-25', 'Videojuego nuevo'),
(12, 1, 1, 1250.00, '2026-07-17', 'Bono por desempeño laboral'),
(13, 1, 1, 1000.00, '2026-07-17', 'ninguna'),
(14, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(15, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(17, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(18, 1, 1, 10.00, '2026-07-17', 'ninguna'),
(19, 1, 1, 10.00, '2026-07-17', 'ninguna'),
(21, 1, 1, 99.00, '2026-07-17', 'ninguna'),
(22, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(23, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(24, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(25, 1, 1, 100.00, '2026-07-17', 'ninguna'),
(26, 1, 1, 100.00, '2026-07-17', 'ninguno'),
(28, 2, 1, 1000.00, '2026-07-17', 'ninguno'),
(29, 2, 2, 15.00, '2026-07-17', 'pan'),
(30, 2, 4, 100.00, '2026-07-17', 'ninguno'),
(31, 2, 6, 200.00, '2026-07-17', 'medicina'),
(32, 2, 5, 300.00, '2026-07-17', 'internet'),
(33, 2, 3, 50.00, '2026-07-17', 'trasnporte'),
(34, 2, 1, 500.00, '2026-07-18', 'ninguno'),
(36, 2, 1, 1000.00, '2026-07-18', 'ninguno'),
(39, 2, 1, 200.00, '2026-07-22', 'ninguno'),
(40, 2, 2, 50.00, '2026-07-22', 'ninguno'),
(41, 2, 1, 777.00, '2026-07-23', 'sueldo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `presupuesto_limite` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `password`, `presupuesto_limite`) VALUES
(1, 'Juan Perez', 'juan.perez@gmail.com', '$2y$10$xg3NEioz6yhpJrAIgrWkduxdHLF5hSOYKjnCRNFxpwcmB7vQi8o4.', 0.00),
(2, 'Luis Enrique Servín Charco', 'luis.enrique.charco@gmail.com', '$2y$10$ShlefWFSbmMbTbcJufV57eLPq7u6tRgOGz2RO9ucVzx50Ck6GREYS', 6000.00),
(3, 'Armando Casas Rodriguez', 'armandocrz@gmail.com', '$2y$10$R6zge6DNNWHggblDfOasteE9Ef57AlWglX2PJn/9bdjyLG4qwIdP6', 0.00),
(5, 'Alan fernandez', 'alanfndz@gmail.com', '$2y$10$Y10vnVZhjVNcjljkRQGs6uRKUN6tpOElwk7K2jt.ABEzkuuC9kxlG', 0.00),
(6, 'Ian Martinez', 'ianmtz@gmail.com', '$2y$10$7BHX5dB2/7DXCsrH07puQeakWRB6IILwHwPZ60zAKrjOwTDGa1vnq', 0.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id_movimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `movimientos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `movimientos_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
