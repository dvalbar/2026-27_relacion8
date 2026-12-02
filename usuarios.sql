-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 02-12-2026 a las 20:19:14
-- Versión del servidor: 26.10.0
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `practica9`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `cod_usuario` int NOT NULL,
  `nick` varchar(50) COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `nif` varchar(10) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `direccion` varchar(50) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `poblacion` varchar(30) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `provincia` varchar(30) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `cp` varchar(5) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '00000',
  `fecha_nacimiento` date DEFAULT NULL,
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `foto` varchar(50) COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nick`, `nombre`, `nif`, `direccion`, `poblacion`, `provincia`, `cp`, `fecha_nacimiento`, `borrado`, `foto`) VALUES
(3, 'mgarcia', 'María García Ruiz', '11223344A', 'Calle Larios 12', 'Málaga', 'Málaga', '29005', '1990-03-14', 0, ''),
(4, 'jmartinez', 'José Martínez Soto', '22334455B', 'Avenida de Andalucía 45', 'Málaga', 'Málaga', '29006', '1985-07-22', 0, ''),
(5, 'lfernandez', 'Laura Fernández Gil', '33445566C', 'Calle Sierpes 8', 'Sevilla', 'Sevilla', '41004', '1992-11-05', 0, ''),
(6, 'cruiz', 'Carlos Ruiz Navarro', '44556677D', 'Calle Betis 23', 'Sevilla', 'Sevilla', '41010', '1988-01-30', 1, ''),
(7, 'asanchez', 'Ana Sánchez Molina', '55667788E', 'Paseo de la Alameda 3', 'Cádiz', 'Cádiz', '11003', '1995-09-18', 0, ''),
(8, 'pdiaz', 'Pablo Díaz Romero', '66778899F', 'Calle Ancha 17', 'Jerez', 'Cádiz', '11403', '1983-05-02', 0, ''),
(9, 'elopez', 'Elena López Vargas', '77889900G', 'Calle Mayor 9', 'Granada', 'Granada', '18001', '1998-12-25', 0, ''),
(10, 'dalvarez', 'David Álvarez Ortega', '88990011H', 'Camino de Ronda 61', 'Granada', 'Granada', '18004', NULL, 1, ''),
(11, 'smoreno', 'Sara Moreno Castillo', '99001122J', 'Calle Cervantes 5', 'Córdoba', 'Córdoba', '14001', '1991-04-09', 0, ''),
(12, 'rjimenez', 'Raúl Jiménez Prieto', '10203040K', 'Avenida del Aeropuerto 30', 'Córdoba', 'Córdoba', '14004', '1980-08-16', 0, ''),
(13, 'nromero', 'Nuria Romero Campos', '20304050L', 'Calle Real 14', 'Marbella', 'Málaga', '29601', '1996-02-27', 1, ''),
(14, 'ihernandez', 'Iván Hernández Cano', '30405060M', 'Plaza de la Merced 2', 'Almería', 'Almería', '04002', '1987-06-11', 0, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`cod_usuario`),
  ADD UNIQUE KEY `nick` (`nick`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
