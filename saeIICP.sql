-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 28-11-2026 a las 01:44:58
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `saeIICP`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id`, `usuario`, `password`, `nombre`) VALUES
(1, 'admin', '1234', 'Administrador General');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL,
  `nocontrol` varchar(50) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apaterno` varchar(100) DEFAULT NULL,
  `amaterno` varchar(100) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `domicilio` varchar(255) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `id_grupo` int(11) DEFAULT NULL,
  `estatus` varchar(10) DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id`, `nocontrol`, `nombre`, `apaterno`, `amaterno`, `usuario`, `password`, `domicilio`, `correo`, `telefono`, `id_grupo`, `estatus`) VALUES
(3, '00001', 'Isaaac', 'Cortés', 'Pérez', '00001', '1234', 'Florecitasss', 'irving@hotmail.com', '5562782991', 2, 'ALTA'),
(4, '00002', 'Daniel', 'Patlan', 'Medrano', '00002', '1234', 'mauricio gomez', 'dani@hotmail.com', '559392048', 1, 'ALTA'),
(5, '00003', 'Carlos', 'Gómez', 'Hernández', '00003', '1234', 'Av. Insurgentes Sur 120', 'carlos.gomez@gmail.com', '5512345678', 3, 'ALTA'),
(6, '00004', 'Ana Valeria', 'Ríos', 'Mendoza', '00004', '1234', 'Calle Vallejo 45', 'ana.rios@hotmail.com', '5587654321', 3, 'ALTA'),
(7, '00005', 'Fernando', 'Martínez', 'Suárez', '00005', '1234', 'Col. Lindavista 310', 'fer.martinez@gmail.com', '5544332211', 4, 'ALTA'),
(8, '00006', 'Sofía Isabel', 'López', 'Castillo', '00006', '1234', 'Av. Central 89', 'sofia.lopez@gmail.com', '5599887766', 4, 'ALTA'),
(9, '00007', 'Mateo', 'Hernández', 'Ramírez', '00007', '1234', 'Eje Central 512', 'mateo.hr@outlook.com', '5566778899', 5, 'ALTA'),
(10, '00008', 'Valeria', 'Torres', 'Vargas', '00008', '1234', 'Av. Juárez 78', 'vale.torres@gmail.com', '55000000', 3, 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones`
--

CREATE TABLE `asignaciones` (
  `id` int(11) NOT NULL,
  `id_materia` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_profesor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignaciones`
--

INSERT INTO `asignaciones` (`id`, `id_materia`, `id_alumno`, `id_profesor`) VALUES
(1, 1, 4, 2),
(2, 2, 3, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_unidad` int(11) NOT NULL,
  `calificacion` decimal(4,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`id`, `id_alumno`, `id_unidad`, `calificacion`) VALUES
(1, 4, 2, 9.00),
(2, 3, 1, 8.50),
(3, 10, 7, 8.70),
(4, 9, 7, 10.00),
(5, 3, 2, 9.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupo`
--

CREATE TABLE `grupo` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `estatus` varchar(10) DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupo`
--

INSERT INTO `grupo` (`id`, `nombre`, `estatus`) VALUES
(1, '4T1', 'ALTA'),
(2, '2T1', 'ALTA'),
(3, '1T1', 'ALTA'),
(4, '3T1', 'ALTA'),
(5, '5T1', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estatus` varchar(10) DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id`, `nombre`, `estatus`) VALUES
(1, 'Matemáticas para la toma de decisiones', 'ALTA'),
(2, 'Programación II', 'ALTA'),
(3, 'Base de Datos Avanzada', 'ALTA'),
(4, 'Redes de Computadoras', 'ALTA'),
(5, 'Ingeniería de Software', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` int(11) NOT NULL,
  `nocontrol` varchar(50) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apaterno` varchar(100) DEFAULT NULL,
  `amaterno` varchar(100) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `domicilio` varchar(255) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `estatus` varchar(10) DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `nocontrol`, `nombre`, `apaterno`, `amaterno`, `usuario`, `password`, `domicilio`, `correo`, `telefono`, `estatus`) VALUES
(1, '00001', 'Edgar', 'Lopez', 'Pérez', '00001', '1234', 'Culiacan', 'edgar@hotmail.comm', '773829377', 'alta'),
(2, '00002', 'Aaron', 'Islas', 'Rodrigues', '00002', '1234', 'temoluco', 'aaron@gmail.com', '4493028403', 'ALTA'),
(3, '00003', 'Martha', 'Sánchez', 'García', '00003', '1234', 'Av. Cuitláhuac 450', 'martha.sanchez@gmail.com', '5551239876', 'ALTA'),
(4, '00004', 'Roberto', 'Ramírez', 'Mendoza', '00004', '1234', 'Calle Vallejo 102', 'roberto.ramirez@hotmail.com', '5541987234', 'ALTA'),
(5, '00005', 'Laura', 'Gómez', 'Fernández', '00005', '1234', 'Col. Lindavista 88', 'laura.gomez@gmail.com', '5567891234', 'ALTA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades`
--

CREATE TABLE `unidades` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(150) NOT NULL,
  `estatus` varchar(10) DEFAULT 'ALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `unidades`
--

INSERT INTO `unidades` (`id`, `descripcion`, `estatus`) VALUES
(1, 'Introducción a las bases de datos', 'ALTA'),
(2, 'introducción a las redes', 'ALTA'),
(5, 'nada', 'ALTA'),
(6, 'Unidad 1: Modelado Relacional y Normalización', 'ALTA'),
(7, 'Unidad 2: Álgrebra Relacional y SQL Avanzado', 'ALTA'),
(8, 'Unidad 3: Arquitectura de Capas y Protocolos', 'ALTA');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_nocontrol` (`nocontrol`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `id_grupo` (`id_grupo`);

--
-- Indices de la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_materia` (`id_materia`),
  ADD KEY `id_alumno` (`id_alumno`),
  ADD KEY `id_profesor` (`id_profesor`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_alumno` (`id_alumno`),
  ADD KEY `id_unidad` (`id_unidad`);

--
-- Indices de la tabla `grupo`
--
ALTER TABLE `grupo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `unidades`
--
ALTER TABLE `unidades`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `grupo`
--
ALTER TABLE `grupo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `unidades`
--
ALTER TABLE `unidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`id_grupo`) REFERENCES `grupo` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  ADD CONSTRAINT `asignaciones_ibfk_1` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asignaciones_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asignaciones_ibfk_3` FOREIGN KEY (`id_profesor`) REFERENCES `profesores` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`id_unidad`) REFERENCES `unidades` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
