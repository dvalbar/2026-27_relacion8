-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 15-12-2026 a las 17:48:12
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
  `nick` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `nif` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `direccion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `poblacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `provincia` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `cp` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '00000',
  `fecha_nacimiento` date DEFAULT NULL,
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `foto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nick`, `nombre`, `nif`, `direccion`, `poblacion`, `provincia`, `cp`, `fecha_nacimiento`, `borrado`, `foto`) VALUES
(1, 'mgarcia', 'Vicente Tejero Trueba', '11223344A', 'Calle Archidona 1', 'Archidona', 'Málaga', '29345', '1992-07-20', 0, 'S7JFfv467kN58Q8eGvYh.jpg'),
(2, 'jmartinez', 'José Martínez Soto', '22334455B', 'Avenida de Andalucía 45', 'Málaga', 'Málaga', '29006', '1985-07-22', 0, ''),
(3, 'lfernandez', 'Laura Fernández Gil', '33445566C', 'Calle Sierpes 8', 'Sevilla', 'Sevilla', '41004', '1992-11-05', 0, ''),
(4, 'cruiz', 'Carlos Ruiz Navarro', '44556677D', 'Calle Betis 23', 'Sevilla', 'Sevilla', '41010', '1988-01-30', 1, ''),
(5, 'asanchez', 'Ana Sánchez Molina', '55667788E', 'Paseo de la Alameda 3', 'Cádiz', 'Cádiz', '11003', '1995-09-18', 0, ''),
(6, 'pdiaz', 'Pablo Díaz Romero', '66778899F', 'Calle Ancha 17', 'Jerez', 'Cádiz', '11403', '1983-05-02', 0, ''),
(7, 'elopez', 'Elena López Vargas', '77889900G', 'Calle Mayor 9', 'Granada', 'Granada', '18001', '1998-12-25', 0, ''),
(8, 'dalvarez', 'David Álvarez Ortega', '88990011H', 'Camino de Ronda 61', 'Granada', 'Granada', '18004', NULL, 1, ''),
(9, 'smoreno', 'Sara Moreno Castillo', '99001122J', 'Calle Cervantes 5', 'Córdoba', 'Córdoba', '14001', '1991-04-09', 0, ''),
(10, 'rjimenez', 'Raúl Jiménez Prieto', '10203040K', 'Avenida del Aeropuerto 30', 'Córdoba', 'Córdoba', '14004', '1980-08-16', 0, ''),
(11, 'nromero', 'Nuria Romero Campos', '20304050L', 'Calle Real 14', 'Marbella', 'Málaga', '29601', '1996-02-27', 1, ''),
(12, 'ihernandez', 'Iván Hernández Cano', '30405060M', 'Plaza de la Merced 2', 'Almería', 'Almería', '04002', '1987-06-11', 0, ''),
(13, 'user', 'Usuario', '44556677D', 'Mi calle 45', 'Cuevas de San Marcos', 'Málaga', '29210', '2026-12-15', 0, '9b57ymHRgjQDA8fPHEBz.jpg'),
(14, 'admin', 'Admin', '12345678Z', 'Calle Carrera 12', 'Antequera', 'Málaga', '29200', '2000-11-08', 1, 'iaH9ZHPjs5EqEotdfrLC.png');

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
