-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 18:25:34
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `encuestas_moviles`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aplicaciones`
--

CREATE TABLE `aplicaciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `aplicaciones`
--

INSERT INTO `aplicaciones` (`id`, `nombre`, `tipo`, `descripcion`) VALUES
(5, 'TikTok', 'Productiva', 'Aplicacion para ver videos cortos'),
(6, 'Duolingo', 'Productiva', 'Aprende idiomas'),
(7, 'Twitter', 'No productiva', 'Red social'),
(8, 'TikTok', 'Productiva', ''),
(9, 'TikTok', 'Productiva', 'Prueba descripcion'),
(10, 'Facebook', 'Productiva', 'Red social'),
(11, 'Free fire', 'No productiva', 'Videojuego battle royal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas`
--

CREATE TABLE `respuestas` (
  `id` int(11) NOT NULL,
  `edad` int(11) NOT NULL,
  `horas` int(11) NOT NULL,
  `aplicacion` varchar(50) NOT NULL,
  `uso` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas`
--

INSERT INTO `respuestas` (`id`, `edad`, `horas`, `aplicacion`, `uso`) VALUES
(1, 17, 5, 'TikTok', 'Entretenimiento'),
(2, 17, 5, 'TikTok', 'Entretenimiento'),
(3, 17, 5, 'TikTok', 'Entretenimiento'),
(4, 18, 7, 'YouTube', 'Entretenimiento'),
(5, 18, 7, 'YouTube', 'Entretenimiento'),
(6, 18, 7, 'YouTube', 'Entretenimiento'),
(7, 18, 7, 'YouTube', 'Entretenimiento'),
(8, 18, 12, 'Instagram', 'Entretenimiento'),
(9, 18, 12, 'Instagram', 'Entretenimiento'),
(10, 34, 3, 'Facebook', 'Estudios'),
(11, 18, 5, 'TikTok', 'Entretenimiento'),
(12, 100, 0, 'TikTok', 'Estudios'),
(13, 20, 4, 'Duolingo', 'Comunicacion'),
(14, 20, 7, 'Instagram', 'Comunicacion'),
(15, 24, 5, 'Facebook', 'Entretenimiento'),
(16, 18, 6, 'Twitter', 'Comunicacion'),
(17, 22, 12, 'Free Fire', 'Entretenimiento');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `rol`) VALUES
(1, 'vic_456', '$2y$10$3bpFye5pMaEpC2OMdHZzyuX7gDLBmSguOspEan0xCLGq9L/QETnvW', 'admin'),
(2, 'prueba', '$2y$10$3FSlOA.gvq2A6tBaWrCh7O3ZpcIYRo2XDTUkZQySsfoClHkY5cdva', 'usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `aplicaciones`
--
ALTER TABLE `aplicaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `aplicaciones`
--
ALTER TABLE `aplicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
