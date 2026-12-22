-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-10-2022 a las 03:38:18
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `base_capa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_curso_usuario`
--

CREATE TABLE `td_curso_usuario` (
  `curd_id` int(11) NOT NULL,
  `cur_id` int(11) NOT NULL,
  `usu_id` int(11) NOT NULL,
  `fech_crea` datetime NOT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_curso_usuario`
--

INSERT INTO `td_curso_usuario` (`curd_id`, `cur_id`, `usu_id`, `fech_crea`, `est`) VALUES
(229, 29, 27, '2022-07-06 19:06:15', 1),
(230, 30, 15, '2022-07-07 00:43:50', 1),
(231, 30, 27, '2022-07-07 00:43:50', 1),
(232, 30, 168, '2022-07-08 01:13:17', 1),
(233, 31, 167, '2022-07-08 01:31:59', 0),
(234, 31, 161, '2022-07-08 01:35:39', 1),
(235, 30, 163, '2022-07-08 13:40:48', 1),
(236, 30, 164, '2022-07-08 13:40:48', 1),
(237, 0, 166, '2022-09-22 14:04:54', 1),
(238, 30, 190, '2022-10-10 13:36:51', 1),
(239, 29, 190, '2022-10-10 13:37:07', 1),
(240, 29, 162, '2022-10-10 13:41:58', 1),
(241, 32, 27, '2022-10-10 21:48:12', 1),
(242, 32, 162, '2022-10-10 21:48:12', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_personal`
--

CREATE TABLE `td_personal` (
  `id_p` int(11) NOT NULL,
  `dni` int(9) NOT NULL,
  `datos` varchar(250) COLLATE utf8_spanish_ci NOT NULL,
  `uo` varchar(120) COLLATE utf8_spanish_ci NOT NULL,
  `uf` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `servicio` varchar(70) COLLATE utf8_spanish_ci NOT NULL,
  `condicion` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `cargo` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `correo` varchar(100) COLLATE utf8_spanish_ci DEFAULT NULL,
  `telefono` varchar(9) COLLATE utf8_spanish_ci DEFAULT NULL,
  `fecha_ini` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_personal`
--

INSERT INTO `td_personal` (`id_p`, `dni`, `datos`, `uo`, `uf`, `servicio`, `condicion`, `cargo`, `correo`, `telefono`, `fecha_ini`, `fecha_fin`, `est`) VALUES
(1, 754946494, 'Quispe Huamani Jesús Alberto', 'Unidad de Recursos Humanos', 'Equipo de Capacitaciones', 'Equipo de Capacitaciones', 'Cas', '', NULL, NULL, '2022-10-05', '2022-10-31', 0),
(3, 54313145, 'Cesar Augusto Castañeda', 'Unidad de Recursos Humanos', 'Equipo de capacitaciones', 'capacitaciones', 'Nombrado Destacado', '', NULL, NULL, '2022-10-17', '2022-10-28', 0),
(4, 545, 'jesus a', 'Dirección Ejecutiva', 'dasdas', 'sadfds', 'Nombrado Destacado', 'dsfsdf', 'sdfdsf', 'dsfsdf', '2022-09-26', '2022-10-28', 0),
(5, 545, 'jesus a', 'Dirección Ejecutiva', 'dasdas', 'sadfds', 'Nombrado Destacado', 'dsfsdf', 'sdfdsf', 'dsfsdf', '2022-09-26', '2022-10-28', 0),
(6, 1, '2', '1', '1', '1', '1', '1', '1', '1', '0000-00-00', '0000-00-00', 0),
(7, 75496494, 'Quispe Huamani Jesus Alberto', 'Unidad de Estadistica e Informatica', 'Equipo de Capacitacion', 'Programación web', 'Cas', 'Ingeniero de Sistemas', 'tqh_122@hotmail.com', '993474121', '2020-12-29', '2022-12-31', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_cargo`
--

CREATE TABLE `tm_cargo` (
  `carg_id` int(11) NOT NULL,
  `carg_det` varchar(100) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_cargo`
--

INSERT INTO `tm_cargo` (`carg_id`, `carg_det`, `fech_crea`, `est`) VALUES
(2, 'Medico', '2022-10-08 19:03:25', 1),
(3, 'Tecnico Administrativo', '2022-10-08 19:03:36', 1),
(4, 'Jefatura', '2022-10-08 19:03:45', 1),
(5, 'Enfermero', '2022-10-08 19:04:06', 1),
(6, 'Cirujano', '2022-10-08 19:04:12', 1),
(7, 'Ingeniero', '2022-10-09 17:24:05', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_categoria`
--

CREATE TABLE `tm_categoria` (
  `cat_id` int(11) NOT NULL,
  `cat_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_categoria`
--

INSERT INTO `tm_categoria` (`cat_id`, `cat_nom`, `fech_crea`, `est`) VALUES
(10, 'Unidad de Estadística e Informática', '2022-06-27 21:55:43', 1),
(11, 'Unidad de Recursos Humanos', '2022-06-28 01:35:20', 1),
(12, 'Unidad de Logistica', '2022-06-28 01:35:31', 1),
(13, 'Unidad de Servicios Generales y Mantenimiento', '2022-06-28 01:36:05', 1),
(14, 'Unidad de Economia', '2022-07-06 14:38:15', 1),
(15, 'Departamento de Medicina', '2022-07-06 14:39:00', 1),
(16, 'Departamento de Cirugia', '2022-07-06 14:39:14', 1),
(17, 'Departamento de Pediatria', '2022-07-06 14:39:25', 1),
(18, 'Departamento de Gineco-Obstetricia', '2022-07-06 14:39:52', 1),
(19, 'Departamento de Emergencia y Cuidados Criticos', '2022-07-06 14:40:19', 1),
(20, 'Departamento de Cirugia', '2022-07-06 14:40:39', 1),
(21, 'Departamento de Anestesiologia y Centro Quirurgico', '2022-07-06 14:41:10', 1),
(22, 'Departamento de Apoyo al Tratamiento', '2022-07-06 14:41:36', 1),
(23, 'Unidad de Gestion de la Calidad', '2022-07-06 14:42:19', 1),
(24, 'Oficina de Planeamiento Estrategico', '2022-07-06 14:42:39', 1),
(25, 'Dirección Ejecutiva', '2022-07-06 14:44:09', 1),
(26, 'Unidad de Apoyo a la Docencia e Investigación', '2022-07-06 14:44:56', 1),
(27, 'Unidad de Seguros', '2022-07-06 14:45:08', 1),
(28, 'Unidad de Epidemiologia y Salud Ambiental', '2022-07-06 14:45:29', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_curso`
--

CREATE TABLE `tm_curso` (
  `cur_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `cur_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `cur_descrip` varchar(1000) COLLATE utf8_spanish_ci DEFAULT NULL,
  `cur_fechini` varchar(300) COLLATE utf8_spanish_ci DEFAULT NULL,
  `cur_fechfin` varchar(100) COLLATE utf8_spanish_ci DEFAULT NULL,
  `inst_id` int(11) NOT NULL,
  `cur_img` varchar(250) COLLATE utf8_spanish_ci DEFAULT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_curso`
--

INSERT INTO `tm_curso` (`cur_id`, `cat_id`, `cur_nom`, `cur_descrip`, `cur_fechini`, `cur_fechfin`, `inst_id`, `cur_img`, `fech_crea`, `est`) VALUES
(29, 10, '\"Aprendizaje del sistema de historial clinicas Egalens\"', 'Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto. Lorem Ipsum ha sido el texto de relleno estándar de las industrias desde el año 1500, cuando un impresor (N. del T. persona que se dedica a la imprenta) desconocido usó una galería de textos y los mezcló de tal manera que logró hacer un libro de textos especimen.', '09,10,11,12 de septiembre del 2022', '05 (horas)', 7, '../../public/73064024.png', '2022-06-27 21:57:21', 1),
(30, 21, '\"ACTUALIZACION EN EL MANEJO, DIAGNOSTICO Y TRATAMIENTO DE VIH Y OTRAS ITS\"', 'ACTUALIZACION EN EL MANEJO, DIAGNOSTICO Y TRATAMIENTO DE VIH Y OTRAS ITS (EXPERIENCIAS SOBRE MANEJO DE COVID DE COVID EN LA REGION LORETO Y AUDITORIA', '1,2,3,4 de julio de 2022', '(4) horas', 8, '../../public/1247382973.png', '2022-07-07 00:40:50', 1),
(31, 21, '\"CURSO DE ACTUALIZACION CONTINUA EN MEDICINA DE REHABILITACION\"', 'II CURSO DE ACTUALIZACION CONTINUA EN MEDICINA DE REHABILITACION 2020 - REHABILITACION HOSPITALARIA EN ADULTOS - MOVILIZACION INSTRUMENTAL EN REHABILITACION', '03,04,05 de julio ', '04 (horas)', 8, '../../public/1015153548.png', '2022-07-08 01:31:49', 1),
(32, 28, 'Viruela del Mono', '', '01,03,04 de Septiembre del 2022', '05 (horas)', 9, '../../public/2011291122.png', '2022-10-10 21:39:28', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_instructor`
--

CREATE TABLE `tm_instructor` (
  `inst_id` int(11) NOT NULL,
  `inst_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `inst_apep` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `inst_apem` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `inst_correo` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `inst_sex` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `inst_telf` varchar(30) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_instructor`
--

INSERT INTO `tm_instructor` (`inst_id`, `inst_nom`, `inst_apep`, `inst_apem`, `inst_correo`, `inst_sex`, `inst_telf`, `fech_crea`, `est`) VALUES
(7, 'Wilber Coronado Loayza', 'Unidad de Estadistica e Informatica', 'Unidad de Recursos Humanos', 'Si', 'M', '2022-10-14', '2022-06-27 21:56:33', 1),
(8, 'ALARCON ISIDRO EDITH ELIACHIN', 'Departamento de Medicina', 'Recursos Humanos', 'Si', 'M', '2022-10-21', '2022-07-07 00:38:48', 1),
(9, 'Gladys Luque', 'Unidad de Recursos Humanos', 'Unidad de Recursos Humanos', 'Si', 'F', '2022-10-27', '2022-10-10 21:31:07', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_modal`
--

CREATE TABLE `tm_modal` (
  `mod_id` int(11) NOT NULL,
  `mod_nom` varchar(45) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_modal`
--

INSERT INTO `tm_modal` (`mod_id`, `mod_nom`, `fech_crea`, `est`) VALUES
(1, 'Cas', '2022-08-23 00:48:48', 1),
(2, 'Nombrado', '2022-08-23 01:43:59', 0),
(3, 'Tercero', '2022-08-23 02:03:32', 1),
(4, 'Cas covid', '2022-08-23 02:03:39', 1),
(5, 'Cas minsa', '2022-08-23 02:03:46', 1),
(6, 'Nombrado', '2022-08-23 02:03:53', 1),
(7, 'Nombrado Destacado', '2022-08-23 02:04:08', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_servicio`
--

CREATE TABLE `tm_servicio` (
  `serv_id` int(11) NOT NULL,
  `serv_nom` varchar(250) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_servicio`
--

INSERT INTO `tm_servicio` (`serv_id`, `serv_nom`, `fech_crea`, `est`) VALUES
(1, 'Equipo Tecnico de Control de Asistencia', '2022-08-23 01:38:24', 1),
(2, 'Equipo de Remuneraciones', '2022-08-23 02:02:59', 1),
(3, 'Equipo de Capacitaciones', '2022-08-23 02:03:07', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_unidad`
--

CREATE TABLE `tm_unidad` (
  `uni_id` int(11) NOT NULL,
  `uni_nom` varchar(250) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime NOT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_unidad`
--

INSERT INTO `tm_unidad` (`uni_id`, `uni_nom`, `fech_crea`, `est`) VALUES
(1, 'OCI', '2022-08-23 01:46:23', 1),
(2, 'OCE', '2022-10-17 07:39:41', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL,
  `usu_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `usu_apep` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `usu_apem` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `uni_id` int(11) NOT NULL,
  `serv_id` int(11) NOT NULL,
  `carg_id` int(11) NOT NULL,
  `mod_id` int(11) NOT NULL,
  `usu_correo` varchar(150) COLLATE utf8_spanish_ci DEFAULT NULL,
  `usu_pass` varchar(10) COLLATE utf8_spanish_ci DEFAULT NULL,
  `usu_sex` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `usu_telf` varchar(12) COLLATE utf8_spanish_ci DEFAULT NULL,
  `rol_id` int(11) NOT NULL,
  `usu_dni` int(11) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_usuario`
--

INSERT INTO `tm_usuario` (`usu_id`, `usu_nom`, `usu_apep`, `usu_apem`, `uni_id`, `serv_id`, `carg_id`, `mod_id`, `usu_correo`, `usu_pass`, `usu_sex`, `usu_telf`, `rol_id`, `usu_dni`, `fech_crea`, `est`) VALUES
(27, 'Jesus Alberto Quispe Huamani', 'Unidad de Estadistica e Informatica', 'Ponente', 0, 0, 0, 0, 'tqh_122@hotmail.com', 'capa0322', 'M', 'EH-URH0047', 2, 75496494, '2022-07-06 12:39:14', 1),
(161, 'CALERO HIJAR ALDO HUGO', 'Unidad de Apoyo a la Docencia e Investigación', 'Asistente', 0, 0, 0, 0, '*', '*', 'F', 'EH-URH0002', 1, 45789575, '2022-07-07 12:07:57', 1),
(162, 'Cesar Llactas Castañeda', 'Dirección Ejecutiva', 'Ponente', 0, 0, 0, 0, NULL, NULL, 'M', 'EH-URH0001', 2, 45789574, '2022-07-07 12:07:57', 1),
(164, 'CUEVA LLACSAHUANGA ZOILA VICTORIA   ', 'Unidad de Seguros', 'Asistente', 0, 0, 0, 0, '*', '*', 'F', 'EH-URH0004', 1, 45789577, '2022-07-07 12:07:57', 1),
(185, 'CUSQUE PEÑA XAVIER EDUARDO   ', 'Oficina de Planeamiento Estrategico', 'Asistente', 0, 0, 0, 0, '*', '*', 'M', 'EH-URH0025', 1, 45789598, '2022-07-07 12:07:57', 1),
(186, 'MALLQUI CELESTINO JENY', 'Oficina de Planeamiento Estrategico', 'Asistente', 0, 0, 0, 0, '*', '*', 'F', 'EH-URH0026', 1, 45789599, '2022-07-07 12:07:57', 1),
(187, 'MENDOZA MENDOZA EDITH LIDIA   ', 'Oficina de Planeamiento Estrategico', 'Asistente', 0, 0, 0, 0, '*', '*', 'M', 'EH-URH0027', 1, 45789600, '2022-07-07 12:07:57', 1),
(188, 'TTITO HUARHUA GIOVANNA    ', 'Unidad de Epidemiologia', 'P', 0, 0, 0, 0, '', '', 'F', 'EH-URH0028', 1, 45789601, '2022-07-07 12:07:57', 1),
(189, 'VEGA VIVANCO EDINSON', 'Unidad de Estadistica e Informatica', 'Ponente', 0, 0, 0, 0, NULL, NULL, 'M', 'EH-URH0029', 1, 45789602, '2022-07-07 12:07:57', 1),
(191, 'Reyes Perez', 'Unidad de Recursos Humanos', 'Ponente', 0, 0, 0, 0, NULL, NULL, 'M', 'EC-URH001', 1, 789456123, '2022-10-10 20:04:06', 0),
(192, '545', 'jesus a', 'Dirección Ejecutiva', 0, 0, 0, 0, 'dasdas', 'sadfds', 'N', 'dsfsdf', 0, 0, '2022-10-17 19:34:21', 1),
(193, '1', '2', '1', 0, 0, 0, 0, '1', '1', '1', '1', 1, 1, '2022-10-17 19:34:21', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `td_curso_usuario`
--
ALTER TABLE `td_curso_usuario`
  ADD PRIMARY KEY (`curd_id`);

--
-- Indices de la tabla `td_personal`
--
ALTER TABLE `td_personal`
  ADD PRIMARY KEY (`id_p`);

--
-- Indices de la tabla `tm_cargo`
--
ALTER TABLE `tm_cargo`
  ADD PRIMARY KEY (`carg_id`);

--
-- Indices de la tabla `tm_categoria`
--
ALTER TABLE `tm_categoria`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indices de la tabla `tm_curso`
--
ALTER TABLE `tm_curso`
  ADD PRIMARY KEY (`cur_id`);

--
-- Indices de la tabla `tm_instructor`
--
ALTER TABLE `tm_instructor`
  ADD PRIMARY KEY (`inst_id`);

--
-- Indices de la tabla `tm_modal`
--
ALTER TABLE `tm_modal`
  ADD PRIMARY KEY (`mod_id`);

--
-- Indices de la tabla `tm_servicio`
--
ALTER TABLE `tm_servicio`
  ADD PRIMARY KEY (`serv_id`);

--
-- Indices de la tabla `tm_unidad`
--
ALTER TABLE `tm_unidad`
  ADD PRIMARY KEY (`uni_id`);

--
-- Indices de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  ADD PRIMARY KEY (`usu_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `td_curso_usuario`
--
ALTER TABLE `td_curso_usuario`
  MODIFY `curd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;

--
-- AUTO_INCREMENT de la tabla `td_personal`
--
ALTER TABLE `td_personal`
  MODIFY `id_p` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tm_cargo`
--
ALTER TABLE `tm_cargo`
  MODIFY `carg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tm_categoria`
--
ALTER TABLE `tm_categoria`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `tm_curso`
--
ALTER TABLE `tm_curso`
  MODIFY `cur_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `tm_instructor`
--
ALTER TABLE `tm_instructor`
  MODIFY `inst_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `tm_modal`
--
ALTER TABLE `tm_modal`
  MODIFY `mod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tm_servicio`
--
ALTER TABLE `tm_servicio`
  MODIFY `serv_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tm_unidad`
--
ALTER TABLE `tm_unidad`
  MODIFY `uni_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
