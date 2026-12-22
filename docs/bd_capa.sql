-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-10-2023 a las 22:48:56
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_capa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_tema_personal`
--

CREATE TABLE `td_tema_personal` (
  `temd_id` int(11) NOT NULL,
  `tem_id` int(11) NOT NULL,
  `pers_id` int(11) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_cargo`
--

CREATE TABLE `tm_cargo` (
  `carg_id` int(11) NOT NULL,
  `carg_det` varchar(100) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_cargo`
--

INSERT INTO `tm_cargo` (`carg_id`, `carg_det`, `fech_crea`, `est`) VALUES
(1, 'Enfermera', '2023-10-11 09:25:29', 1),
(2, 'Ingeniero', '2023-10-11 09:26:55', 1),
(3, 'Cirujano', '2023-10-11 09:27:01', 1),
(4, 'Medico', '2023-10-11 09:27:07', 1),
(5, 'Obstetricia', '2023-10-11 09:27:17', 1),
(6, 'Dentista', '2023-10-11 09:27:26', 1),
(7, 'Secretario', '2023-10-11 09:27:36', 1),
(8, 'Técnico Administrativo', '2023-10-11 09:27:57', 1),
(9, 'Auxiliar Administrativo', '2023-10-11 09:28:14', 1),
(10, 'Chofer', '2023-10-11 09:28:31', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_colaborador`
--

CREATE TABLE `tm_colaborador` (
  `col_id` int(11) NOT NULL,
  `col_nom` varchar(50) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_colaborador`
--

INSERT INTO `tm_colaborador` (`col_id`, `col_nom`, `fech_crea`, `est`) VALUES
(1, 'Recursos Humanos', '2023-10-11 10:05:54', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_funcional`
--

CREATE TABLE `tm_funcional` (
  `uf_id` int(11) NOT NULL,
  `uf_nom` varchar(80) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_funcional`
--

INSERT INTO `tm_funcional` (`uf_id`, `uf_nom`, `fech_crea`, `est`) VALUES
(1, 'Unidad de Medicina Física y Rehabilitación', '2023-10-11 12:15:11', 1),
(3, 'Unidad de Recursos Humanos', '2023-10-11 12:15:41', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_jefatura`
--

CREATE TABLE `tm_jefatura` (
  `jef_id` int(11) NOT NULL,
  `jef_nom` int(11) NOT NULL,
  `uni_id` int(11) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_modalidad`
--

CREATE TABLE `tm_modalidad` (
  `mod_id` int(11) NOT NULL,
  `mod_nom` varchar(50) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_modalidad`
--

INSERT INTO `tm_modalidad` (`mod_id`, `mod_nom`, `fech_crea`, `est`) VALUES
(1, 'Tercero', '2023-10-11 10:41:14', 1),
(2, 'Cas regular', '2023-10-11 10:41:22', 1),
(3, 'Nombrado', '2023-10-11 10:41:29', 1),
(4, 'Nombrado Destacado', '2023-10-11 10:41:42', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_personal`
--

CREATE TABLE `tm_personal` (
  `pers_id` int(11) NOT NULL,
  `pers_dni` int(15) NOT NULL,
  `pers_nom` varchar(50) NOT NULL,
  `pers_ape` varchar(50) NOT NULL,
  `uni_id` int(11) NOT NULL,
  `uf_id` int(11) NOT NULL,
  `serv_id` int(11) NOT NULL,
  `mod_id` int(11) NOT NULL,
  `carg_id` int(11) NOT NULL,
  `pers_sex` varchar(7) NOT NULL,
  `pers_nac` date DEFAULT NULL,
  `pers_cel` int(9) DEFAULT NULL,
  `pers_tel` int(15) DEFAULT NULL,
  `pers_correo` varchar(150) DEFAULT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_personal`
--

INSERT INTO `tm_personal` (`pers_id`, `pers_dni`, `pers_nom`, `pers_ape`, `uni_id`, `uf_id`, `serv_id`, `mod_id`, `carg_id`, `pers_sex`, `pers_nac`, `pers_cel`, `pers_tel`, `pers_correo`, `fech_crea`, `est`) VALUES
(1, 75496494, 'Jesús Alberto', 'Quispe Huamani', 1, 3, 2, 1, 2, '2023-10', '0000-00-00', 993474121, 993474121, 'tqh_122@hotmail.com', '2023-10-11 16:37:02', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_servicio`
--

CREATE TABLE `tm_servicio` (
  `serv_id` int(11) NOT NULL,
  `serv_nom` varchar(80) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_servicio`
--

INSERT INTO `tm_servicio` (`serv_id`, `serv_nom`, `fech_crea`, `est`) VALUES
(2, 'Equipo de Capacitación', '2023-10-11 12:14:40', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_tema`
--

CREATE TABLE `tm_tema` (
  `tem_id` int(11) NOT NULL,
  `tem_nom` varchar(150) NOT NULL,
  `tem_tip` varchar(25) NOT NULL,
  `cred_cant` int(5) NOT NULL,
  `ausp_acad` varchar(30) NOT NULL,
  `uni_id` int(11) NOT NULL,
  `col_id` int(11) NOT NULL,
  `jef_id` int(11) NOT NULL,
  `tem_ds` varchar(30) NOT NULL,
  `tem_hrs` varchar(20) NOT NULL,
  `tem_ems` varchar(50) NOT NULL,
  `tem_ifr` varchar(250) NOT NULL,
  `tem_pst` varchar(250) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_unidad`
--

CREATE TABLE `tm_unidad` (
  `uni_id` int(11) NOT NULL,
  `uni_nom` varchar(50) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_unidad`
--

INSERT INTO `tm_unidad` (`uni_id`, `uni_nom`, `fech_crea`, `est`) VALUES
(1, 'Recursos Humanos', '2023-10-11 09:30:11', 1),
(2, 'Administración', '2023-10-11 09:30:22', 1),
(3, 'Economía', '2023-10-11 09:30:36', 1),
(4, 'Planeamiento Estratégico', '2023-10-11 09:30:50', 1),
(5, 'Logística', '2023-10-11 09:31:21', 1),
(6, 'Asesoría Jurídica', '2023-10-11 09:31:46', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `usu_nom` varchar(100) NOT NULL,
  `usu_correo` varchar(100) NOT NULL,
  `usu_pass` varchar(25) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_usuario`
--

INSERT INTO `tm_usuario` (`usu_id`, `rol_id`, `usu_nom`, `usu_correo`, `usu_pass`, `fech_crea`, `est`) VALUES
(1, 2, 'Jesús Alberto', 'jesus@hotmail.com', 'capa0322', '2023-10-10 15:07:36', 1),
(2, 1, 'Pablo Reyes', 'Reyes@hotmail.com', 'greenred', '2023-10-12 08:50:02', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `td_tema_personal`
--
ALTER TABLE `td_tema_personal`
  ADD PRIMARY KEY (`temd_id`),
  ADD KEY `tem_id` (`tem_id`,`pers_id`),
  ADD KEY `pers_id` (`pers_id`);

--
-- Indices de la tabla `tm_cargo`
--
ALTER TABLE `tm_cargo`
  ADD PRIMARY KEY (`carg_id`);

--
-- Indices de la tabla `tm_colaborador`
--
ALTER TABLE `tm_colaborador`
  ADD PRIMARY KEY (`col_id`);

--
-- Indices de la tabla `tm_funcional`
--
ALTER TABLE `tm_funcional`
  ADD PRIMARY KEY (`uf_id`);

--
-- Indices de la tabla `tm_jefatura`
--
ALTER TABLE `tm_jefatura`
  ADD PRIMARY KEY (`jef_id`),
  ADD KEY `uni_id` (`uni_id`);

--
-- Indices de la tabla `tm_modalidad`
--
ALTER TABLE `tm_modalidad`
  ADD PRIMARY KEY (`mod_id`);

--
-- Indices de la tabla `tm_personal`
--
ALTER TABLE `tm_personal`
  ADD PRIMARY KEY (`pers_id`),
  ADD KEY `uni_id` (`uni_id`,`uf_id`,`serv_id`,`mod_id`,`carg_id`),
  ADD KEY `carg_id` (`carg_id`),
  ADD KEY `serv_id` (`serv_id`),
  ADD KEY `mod_id` (`mod_id`),
  ADD KEY `uf_id` (`uf_id`);

--
-- Indices de la tabla `tm_servicio`
--
ALTER TABLE `tm_servicio`
  ADD PRIMARY KEY (`serv_id`);

--
-- Indices de la tabla `tm_tema`
--
ALTER TABLE `tm_tema`
  ADD PRIMARY KEY (`tem_id`),
  ADD KEY `uni_id` (`uni_id`,`col_id`,`jef_id`),
  ADD KEY `col_id` (`col_id`),
  ADD KEY `jef_id` (`jef_id`);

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
-- AUTO_INCREMENT de la tabla `td_tema_personal`
--
ALTER TABLE `td_tema_personal`
  MODIFY `temd_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tm_cargo`
--
ALTER TABLE `tm_cargo`
  MODIFY `carg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tm_colaborador`
--
ALTER TABLE `tm_colaborador`
  MODIFY `col_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tm_funcional`
--
ALTER TABLE `tm_funcional`
  MODIFY `uf_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tm_jefatura`
--
ALTER TABLE `tm_jefatura`
  MODIFY `jef_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tm_modalidad`
--
ALTER TABLE `tm_modalidad`
  MODIFY `mod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tm_personal`
--
ALTER TABLE `tm_personal`
  MODIFY `pers_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tm_servicio`
--
ALTER TABLE `tm_servicio`
  MODIFY `serv_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tm_tema`
--
ALTER TABLE `tm_tema`
  MODIFY `tem_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tm_unidad`
--
ALTER TABLE `tm_unidad`
  MODIFY `uni_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `td_tema_personal`
--
ALTER TABLE `td_tema_personal`
  ADD CONSTRAINT `td_tema_personal_ibfk_1` FOREIGN KEY (`tem_id`) REFERENCES `tm_tema` (`tem_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `td_tema_personal_ibfk_2` FOREIGN KEY (`pers_id`) REFERENCES `tm_personal` (`pers_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_jefatura`
--
ALTER TABLE `tm_jefatura`
  ADD CONSTRAINT `tm_jefatura_ibfk_1` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_personal`
--
ALTER TABLE `tm_personal`
  ADD CONSTRAINT `tm_personal_ibfk_1` FOREIGN KEY (`carg_id`) REFERENCES `tm_cargo` (`carg_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_personal_ibfk_2` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_personal_ibfk_3` FOREIGN KEY (`serv_id`) REFERENCES `tm_servicio` (`serv_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_personal_ibfk_4` FOREIGN KEY (`mod_id`) REFERENCES `tm_modalidad` (`mod_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_personal_ibfk_5` FOREIGN KEY (`uf_id`) REFERENCES `tm_funcional` (`uf_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_tema`
--
ALTER TABLE `tm_tema`
  ADD CONSTRAINT `tm_tema_ibfk_1` FOREIGN KEY (`col_id`) REFERENCES `tm_colaborador` (`col_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_tema_ibfk_2` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_tema_ibfk_3` FOREIGN KEY (`jef_id`) REFERENCES `tm_jefatura` (`jef_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
