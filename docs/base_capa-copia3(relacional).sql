-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2022 a las 02:57:03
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
(11, 1, 1, '2022-11-20 11:21:34', 0),
(12, 1, 1, '2022-11-20 12:12:11', 1),
(13, 3, 1, '2022-11-27 20:30:26', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `td_personal`
--

CREATE TABLE `td_personal` (
  `id_p` int(11) NOT NULL,
  `dni` int(15) NOT NULL,
  `datos` varchar(350) COLLATE utf8_spanish_ci NOT NULL,
  `fech_nac` date DEFAULT NULL,
  `sex_p` varchar(15) COLLATE utf8_spanish_ci DEFAULT NULL,
  `celular` varchar(15) COLLATE utf8_spanish_ci DEFAULT NULL,
  `telefono` varchar(15) COLLATE utf8_spanish_ci DEFAULT NULL,
  `correo` varchar(150) COLLATE utf8_spanish_ci DEFAULT NULL,
  `email_p` varchar(150) COLLATE utf8_spanish_ci DEFAULT NULL,
  `plaza` varchar(30) COLLATE utf8_spanish_ci NOT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `td_personal`
--

INSERT INTO `td_personal` (`id_p`, `dni`, `datos`, `fech_nac`, `sex_p`, `celular`, `telefono`, `correo`, `email_p`, `plaza`, `est`) VALUES
(2777, 75496494, 'QUISPE HUAMANI JESUS', '2022-09-27', 'f', '993474121', '993474121', 'TQH_122@HOTMAIL.COM', 'TQH_122@HOTMAIL.COM', 'NOMBRADO DESTACADO', 1),
(2778, 16656595, 'ABARCA SALAZAR TULIO ENRIQUE', '1967-09-14', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2779, 40965036, 'ACU¥A MONTALVO MARINA BETSABE', '1981-05-16', 'F', '987522093', '0', 'marinabetsi@yahoo.es', 'null', 'NOMBRADO', 1),
(2780, 41443760, 'AGUILAR CUBA SANDRA MILENA', '1982-07-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2781, 40672123, 'AGUILAR PALOMINO GROVER EDUARDO', '1980-05-08', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2782, 10606280, 'AGUIRRE CALDERON ESTHER JESUS', '1978-01-17', 'F', '975425282', '0', 'estheragui15@hotmail.com', 'null', 'NOMBRADO', 1),
(2783, 6884519, 'AGURTO VALDIVIEZO DE ALVAREZ MARIA MAGDALENA', '1950-05-16', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2784, 40909232, 'ALAMO VILLAYZAN DINA ROSARIO', '1980-04-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2785, 9887438, 'ALARCON ISIDRO EDITH ELIACHIN', '1973-04-14', 'F', '950947340', '0', 'alarconreuma@gmail.com', 'null', 'NOMBRADO', 1),
(2786, 6194350, 'ALATRISTA MOSCOL ELIZABETH CIRILA', '1960-02-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2787, 42286350, 'ALEJANDRO MENDOZA DORIS MARJORIE', '1984-03-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2788, 40732136, 'ALFARO BARZOLA NANCY YESSICA', '1980-09-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2789, 43703076, 'ALFARO CANCINO JONATHAN ENRIQUE', '1986-06-09', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2790, 8161587, 'ALFARO CASA¥O ERIKA ZARELA', '1974-12-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2791, 9327332, 'ALIAGA CARHUANCHOT VICTOR', '1967-05-15', 'M', 'null', '999462663', 'null', 'null', 'NOMBRADO', 1),
(2792, 43916096, 'ALTAMIRANO BERNAL MELISSA HAYDEE', '1986-09-22', 'F', '982116684', '0', 'altamirano.22@hotmail.com', 'null', 'NOMBRADO', 1),
(2793, 7228054, 'ALVA FONSECA LUIS ADOLFO', '1950-11-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2794, 7407234, 'ALVARADO JARAMILLO JULIO CESAR', '1966-07-28', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2795, 20722139, 'ALVARADO LEON BIANCA MIREYA', '1973-11-22', 'F', 'null', '972963456', 'null', 'biancamireya@hotmail.com', 'NOMBRADO', 1),
(2796, 40846706, 'ALVAREZ FLORES KATTY ROCIO', '1981-01-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2797, 42426636, 'AMAYA RODRIGUEZ DEYCI KENI', '1983-08-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2798, 42378510, 'AMBROCIO AGUILAR YUDID YOVANA', '1984-04-18', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2799, 41987762, 'ANGULO BENAVIDES ROSMERY', '1983-07-22', 'F', '987371918', '0', 'rosmery_ab@hotmail.com', 'null', 'NOMBRADO', 1),
(2800, 21509643, 'ANGULO REJAS LEONOR', '1961-07-01', 'F', '964242216', '964242216', 'leonoranguloporsiempre@gmail.com', 'leonoranguloporsiempre@gmail.com', 'NOMBRADO', 1),
(2801, 41045840, 'AQUINO HINOSTROZA YEYSON PAHOLO', '1981-08-04', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2802, 20715716, 'AQUINO YARINGA¥O NANCY GLADYS', '1971-07-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2803, 28261190, 'ARAMBURU SULCA ELBA SOCORRO', '1963-07-06', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2804, 10370005, 'ARANGO GARAYAR JOYCE JORINA', '1976-09-05', 'F', '998030717', '0', 'jorina.arango@gmail.com', 'null', 'NOMBRADO', 1),
(2805, 6139484, 'ARBAIZA MARQUEZ VIOLETA QUELE', '1962-07-23', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2806, 9194522, 'ARBA¥IL MURO MARINA', '1956-04-23', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2807, 6942551, 'ARCE RAMOS MARIA ZARAGOSA', '1966-03-25', 'F', '996667825', '0', 'mariaarce25031966@gmail.com', 'null', 'NOMBRADO', 1),
(2808, 21289205, 'ARELLANO LEON CARMEN', '1976-10-17', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2809, 15694362, 'ARELLANO MELENDEZ ELSA CECILIA', '1970-05-15', 'F', 'null', '968405393', 'null', 'ceciliaarellano2012@gmail.com', 'NOMBRADO', 1),
(2810, 15689196, 'ARELLANO MELENDEZ VICTORIA CECILIA', '1964-08-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2811, 10719671, 'ARENAS DAVILA PAUL DAVID', '1977-03-27', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2812, 7963294, 'AREVALO RODRIGUEZ SUSANA', '1962-10-22', 'F', '988997788', '988997788', 'susan_libra2@hotmail.com', 'susan_libra2@hotmail.com', 'NOMBRADO', 1),
(2813, 43440087, 'ARQQUE NAVARRETE INES', '1986-01-19', 'F', 'null', '944901952', 'null', 'ines.arqque@gmail.com', 'NOMBRADO', 1),
(2814, 41304699, 'ARRIETA BLANCO HUBER JOEL', '1982-03-29', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2815, 28575565, 'ARROYO MEDINA ALEJANDRO', '1967-04-25', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2816, 40734299, 'ARROYO ROJAS GISELE ALINE', '1980-10-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2817, 6809503, 'ARTEAGA CASTRO KOKAN KARINA', '1976-08-22', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2818, 43619670, 'ASENCIOS PALOMINO ELIZABETH', '1986-05-22', 'F', '991850570', '0', 'elyap2205@gmail.com', 'null', 'NOMBRADO', 1),
(2819, 8285020, 'ASENCIOS TRUJILLO SANYO EFRAIN', '1964-04-18', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2820, 9950744, 'AYLAS CARRASCO NORA ANGELICA', '1963-04-15', 'F', '997330825', '0', 'noraaylas15@gmail.com', 'null', 'NOMBRADO', 1),
(2821, 41933437, 'AYTE CANTE¥O VERONICA ISABEL', '1983-06-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2822, 9084310, 'AYTE HUAMAN BERNARDO', '1952-08-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2823, 9088911, 'BAEZ ROLDAN DE ROJAS VICTORIA', '1960-06-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2824, 42987449, 'BALBIN ARCHI CLARA CECILIA', '1985-05-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2825, 9091426, 'BALDEON VALENTIN DE RAFAELE CANDELARIA', '1955-02-02', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2826, 20596118, 'BALDOCEDA ORTIZ CLARA YOVANA', '1978-10-29', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2827, 9216869, 'BALMACEDA CERDA GLADYS ERNESTINA', '1963-12-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2828, 7518102, 'BARBOZA BUENO JULIO FERNANDO', '1959-07-06', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2829, 7306242, 'BARRETO MAYURI CESAR AUGUSTO', '1961-03-10', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2830, 8530202, 'BASAURI QUIROZ JORGE LUIS', '1964-12-04', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2831, 9327303, 'BASURTO NOLASCO MIRTHA ESPERANZA', '1967-07-31', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2832, 511214, 'BECERRA AREVALO GLEDY', '1969-08-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2833, 8480862, 'BECERRA FLORES JUAN CARLOS', '1960-01-13', 'M', '982738188', '0', 'jcbeflo@yahoo.es', 'null', 'NOMBRADO', 1),
(2834, 6927874, 'BELTRAN GALLARDO EMILIA ISIDORA', '1955-04-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2835, 41183467, 'BENDEZU URBANO MELISSA', '1981-12-24', 'F', '986733829', '986733829', 'melybu81@outlook.es', 'melybu81@outlook.es', 'NOMBRADO', 1),
(2836, 8305670, 'BERNALES ANTONIO MAGNA GERTRUDIS', '1959-11-16', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2837, 42292403, 'BERNARDO ZARATE GISELLA EDITH', '1984-03-18', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2838, 42734759, 'BERROCAL NAVARRO ROSA EMILIA', '1984-10-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2839, 44444886, 'BERROSPI QUINTO GLADYS EDDYT', '1986-09-14', 'F', '991602036', '0', 'gladyseddytb@gmail.com', 'null', 'NOMBRADO', 1),
(2840, 10122911, 'BLAS ALFARO OLGA LIZ', '1974-09-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2841, 40584107, 'BLAS BERGARA FLOR DE JEANETTE', '1980-09-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2842, 46660361, 'BOADO LIMAYLLA KAREN ARLLEN', '1988-09-10', 'F', 'null', '935358040', 'null', 'lucero-1047@hotmail.com', 'NOMBRADO', 1),
(2843, 10193932, 'BOLO JAQUE GUADALUPE TERESA', '1974-05-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2844, 31302122, 'BRAVO QUISPE MERCEDES ESTELA', '1977-06-01', 'F', '948076851', '0', 'mercedes_enf005@hotmail.com', 'null', 'NOMBRADO', 1),
(2845, 27990624, 'BRICE¥O CABANILLAS SANTOS ELIZABET', '1977-11-01', 'F', '997283280', '0', 'saelibri111@hotmail.com', 'null', 'NOMBRADO', 1),
(2846, 40189942, 'BRINGAS VILLARREAL MICHEL RICHARD', '1979-05-17', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2847, 29426678, 'BUSTINZA OVIEDO LUIS ENRIQUE', '1971-02-02', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2848, 41168789, 'CABANILLAS FLORES EVELYN MILUSKA', '1981-11-20', 'F', '980808649', '0', 'lupesouqon@gmail.com', 'null', 'NOMBRADO', 1),
(2849, 10683491, 'CABANILLAS PEREZ ROSEMARIE MILAGROS', '1977-04-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2850, 45165058, 'CABRERA GONZALES LIZETTE ALDI', '1988-05-10', 'F', '944822173', '0', 'lizette_1503@hotmail.com', 'null', 'NOMBRADO', 1),
(2851, 42146364, 'CACCHA COLONIA SARA MERCEDES', '1983-11-16', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2852, 42171621, 'CACERES DAVILA CYNTHIA', '1983-10-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2853, 31007050, 'CACERES VALENZUELA ZONIA JULIETA', '1965-09-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2854, 25693906, 'CACERES VELASCO JUAN PEDRO', '1960-06-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2855, 40100894, 'CACHICATARI QUISPE YENNY MILAGROS', '1978-07-07', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2856, 40591669, 'CAHUANA SURQUISLLA JENNY', '1980-11-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2857, 8078174, 'CAIRO ARELLANO JUAN ALBERTO', '1962-12-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2858, 40421786, 'CALDERON CANGALAYA ROBERTO MARCOS', '1979-02-03', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2859, 4072609, 'CALDERON GRIJALVA ELIZABETH LIBERATA', '1973-01-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2860, 42172057, 'CALDERON HUAMAN ROSARIO DEL PILAR', '1983-07-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2861, 8497154, 'CALERO HIJAR ALDO HUGO', '1958-04-15', 'M', '999000394', '999000394', 'aldocalero@gmail.com', 'aldocaleroh@hotmail.com', 'NOMBRADO', 1),
(2862, 10201176, 'CALISAYA RUIZ MARTHA JACQUELINE', '1972-03-21', 'F', '999003573', '0', 'jcr-03@hotmail.com', 'null', 'NOMBRADO', 1),
(2863, 41530223, 'CALIXTO AIRA MARIA ISABEL', '1982-07-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2864, 40453133, 'CAMACHO CALDERON IVAN MARCOS', '1979-07-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2865, 9776851, 'CAMAYO MALPARTIDA JORGE LUIS', '1974-02-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2866, 9863144, 'CAMPOBLANCO GOMERO LEIF YALEM', '1976-11-04', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2867, 10723596, 'CAMPOS BRICE¥O DANIEL NEPTALI', '1969-06-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2868, 7433349, 'CAMPOS VELARDE ARACELY MILENE', '1967-05-26', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2869, 6722436, 'CANCHIS DE LA CRUZ MARCOS LEONARDO', '1954-04-25', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2870, 41017140, 'CANCHO VILLANUEVA EVELYN ROSARIO', '1981-09-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2871, 6567546, 'CANORIO ONOFRIO ISABEL CRISTINA', '1965-11-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2872, 41970583, 'CANTO LOAYZA JESSICA JESUS', '1982-12-28', 'F', '944982859', '0', 'jessicacantoloayza@gmail.com', 'null', 'NOMBRADO', 1),
(2873, 40463067, 'CAPCHA CUPE ANIKA', '1979-12-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2874, 41186082, 'CARDENAS CAMARENA GIOVANNA ELBIA', '1982-03-17', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2875, 9886391, 'CARDENAS CHAVEZ MILENA', '1973-03-11', 'F', '993008094', '0', 'emaen90@hotmail.com', 'null', 'NOMBRADO', 1),
(2876, 9808170, 'CARDENAS MALDONADO EDILBERTA', '1969-02-25', 'F', '912621576', '0', 'edilbertacardenasmaldonado@gimail.com', 'null', 'NOMBRADO', 1),
(2877, 10579858, 'CARHUATANTA MENESES FIDELA', '1966-06-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2878, 8108272, 'CASA¥O CHAVEZ JOSE MANUEL', '1957-01-09', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2879, 8099717, 'CASA¥O CHAVEZ ROLANDO', '1952-07-05', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2880, 9914925, 'CASTA¥EDA CASAS VICTOR DAVID', '1975-05-11', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2881, 6139580, 'CASTILLO JAQUE DONAIRE', '1961-08-14', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2882, 32609129, 'CASTILLO JAQUE ELENA', '1969-04-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2883, 6226650, 'CASTILLO PITMAN CONSUELO CRISTINA', '1963-03-12', 'F', '999964103', '0', 'cristinapitman28@gmail.com', 'null', 'NOMBRADO', 1),
(2884, 43300452, 'CASTRO AVILA KATHERINNE PATRICIA', '1985-12-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2885, 8520427, 'CASTRO TITO JESUS HUMBERTO', '1965-03-03', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2886, 10863034, 'CASTRO TUTAYA NELLY MILAGROS', '1978-06-24', 'F', '980493209', '0', 'milagrosc372@hotmail.com', 'null', 'NOMBRADO', 1),
(2887, 8286873, 'CAYCHO ORUNA NATIVIDAD DALILA', '1963-09-08', 'F', '936275439', '0', 'caycholila@hotmail.com', 'null', 'NOMBRADO', 1),
(2888, 10684776, 'CAYTUIRO SOTO ELIZABETH', '1977-11-23', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2889, 4005872, 'CELIS ROJAS RAYDA', '1964-04-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2890, 10367850, 'CENTENO TARDILLO ROSA CENIA', '1970-12-17', 'F', '936082431', '0', 'rocenita@gmail.com', 'null', 'NOMBRADO', 1),
(2891, 41330799, 'CERDAN CUEVA HUGO JAVIER', '1981-12-16', 'M', '+51 941 4', '0', 'fisioterapeutahjcc@gmail.com', 'null', 'NOMBRADO', 1),
(2892, 10667879, 'CERDAN CUEVA IRIS ROXANA', '1978-02-05', 'F', 'null', '943441217', 'null', 'roxanairis87@hotmail.com', 'NOMBRADO', 1),
(2893, 10659073, 'CHAFIO HERRERA MARTA', '1977-03-18', 'F', 'null', '947906292', 'null', 'marta123_456@hotmail.com', 'NOMBRADO', 1),
(2894, 9652996, 'CHAMBI CONDORI VICTORIA', '1950-03-06', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2895, 42361964, 'CHAMBILLA PACASE LUZ ELIZABETH', '1984-02-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2896, 10121157, 'CHAMORRO FLORES ADRIANA', '1972-01-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2897, 8134470, 'CHAMPI HUAMAN CONCEPCION', '1969-12-08', 'F', '979423381', '0', 'concepcionchampi323@gmail.com', 'concepcionchampi@323gmail.com', 'NOMBRADO', 1),
(2898, 16688848, 'CHANAME TRUJILLANO OSWALDO', '1970-03-26', 'M', '991424804', '0', 'oswaldochaname5@gmail.com', 'null', 'NOMBRADO', 1),
(2899, 7514878, 'CHANGA CAMPOS PORFIRIO FORTUNATO', '1955-09-06', 'M', '987313947', '0', 'pchanga9@yahoo.es', 'null', 'NOMBRADO', 1),
(2900, 33734017, 'CHASQUIBOL CHACON RUTH CELIA', '1972-06-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2901, 8221105, 'CHATE HUACAUSE ELENA', '1960-08-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2902, 10358242, 'CHAVEZ GUEVARA MARIA LAURA', '1968-12-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2903, 16663977, 'CHAVEZ TENORIO MARIA TERESA', '1972-10-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2904, 10365546, 'CHOQUE CUYA JULIA', '1967-11-01', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2905, 40292735, 'CHOQUEHUANCA CONDORI VIRGINIA LORENZA', '1976-08-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2906, 43254741, 'CHUGNAS ARCE REINA MILAGROS', '1985-09-13', 'F', '962329122', '0', 'smile_0985@hotmail.com', 'null', 'NOMBRADO', 1),
(2907, 10353046, 'CHUQUICHANCA SAN MIGUEL JOSE LIFE', '1952-03-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2908, 10120179, 'CHUQUIVILCA DE LA CRUZ RAUL', '1974-06-09', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2909, 10104052, 'CILLONIZ PORTOCARRERO EDITH CONSUELO', '1968-11-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2910, 9664487, 'CONDEZO SALAZAR NANCY VICTORIA', '1972-10-24', 'F', '980034449', '0', 'ncondezosalazar@gmail.com', 'null', 'NOMBRADO', 1),
(2911, 9731365, 'CONDOR MEDRANO EDGARDO ERASMO', '1969-04-22', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2912, 1341668, 'CONDORI ALEJO LILIAN MIROPE', '1977-07-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2913, 10126905, 'CONTRERAS LEIVA LILIA DEISY', '1975-06-11', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2914, 40403975, 'CONTRERAS RAMIREZ FANNY ESTHER', '1980-01-05', 'F', '843983125', '0', 'fannycontreras5180@gmail.com', 'null', 'NOMBRADO', 1),
(2915, 10664622, 'CORDOVA BOMBILLA FLOR DE MARIA MENCIA', '1977-02-17', 'F', '989087632', '0', 'florymi78@gmail.com', 'null', 'NOMBRADO', 1),
(2916, 6238523, 'CORDOVA HUERTAS ROSA ELENA', '1960-09-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2917, 40382814, 'CORDOVA RODRIGUEZ JOSE LUIS', '1975-07-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2918, 15740448, 'CORDOVA UZURIAGA JAQUELINA GRACIELA', '1973-04-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2919, 10582831, 'CORNEJO TOVAR YOBEL', '1975-01-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2920, 10251533, 'CORONADO LOAYZA WILBER EDILSON', '1976-04-10', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2921, 44548303, 'CRUZ CHAVEZ ERICKA ELIZABETH', '1984-12-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2922, 42845356, 'CRUZ ENCISO MONICA', '1984-12-23', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2923, 46628415, 'CRUZ SANDOVAL GESIBETH', '1990-08-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2924, 8042115, 'CRUZALEGUI LARA WALTER ROBERTO', '1963-02-23', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2925, 41500750, 'CUBA AGUILAR KELLY LILIANA', '1982-09-17', 'F', '996393881', '996393881', 'kellycuba@hotmail.com', 'kellycuba@hotmail.com', 'NOMBRADO', 1),
(2926, 41479561, 'CUBA RAMOS CARLOS ENRIQUE', '1981-11-18', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2927, 40989600, 'CUBAS FERNANDEZ BEIMER', '1980-06-06', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2928, 6730549, 'CUEVA LLACSAHUANGA ZOILA VICTORIA', '1962-02-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2929, 25638842, 'CUEVAS GARCIA JESUS MANUELA', '1960-01-01', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2930, 19899768, 'CURISINCHE OSORIO TEDDY NELSON', '1969-08-27', 'M', '992233881', '0', 'teddycurisincheo@gmail.com', 'null', 'NOMBRADO', 1),
(2931, 44000019, 'CUSI DELGADO LIBIA', '1986-03-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2932, 21540003, 'CUYA CHAVEZ DORA MARLENI', '1973-11-09', 'F', '953797875', '0', 'doracuya83@gmail.com', 'null', 'NOMBRADO', 1),
(2933, 8305401, 'DAVILA GIL JESUS PILAR', '1955-05-30', 'F', 'null', '986050217', 'null', 'pilarjpdg@hotmail.com', 'NOMBRADO', 1),
(2934, 21463058, 'DE LA CRUZ CAVERO MARIA DEL PILAR', '1968-05-04', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2935, 10697813, 'DE LA CRUZ PECEROS SOLEDAD', '1977-09-28', 'F', '949658225', '0', 'soledcp@gmail.com', 'null', 'NOMBRADO', 1),
(2936, 46337792, 'DE LA CRUZ RETUERTO PAUL ANTONY', '1990-03-16', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2937, 21263907, 'DE LA CRUZ TORRES EDWIN ALFREDO', '1973-05-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2938, 8042404, 'DE LA CRUZ YANASUPO SANTIAGO', '1954-05-03', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2939, 41716481, 'DEL PIELAGO FERNANDEZ KRYPTO', '1983-02-09', 'M', '937514572', '0', 'krypto803@gmail.com', 'null', 'NOMBRADO', 1),
(2940, 27072997, 'DELGADO MARI¥AS MANUEL GILBERTO', '1955-06-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2941, 6731336, 'DEPAZ CERNA GILBERTA TIMOTEA', '1954-08-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2942, 7997526, 'DIAZ CERVANTES CONSUELO GENOVEVA', '1957-01-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2943, 10279894, 'DIAZ HUAMANI JUAN ROBERTO', '1975-12-13', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2944, 41522569, 'DIAZ RAMOS DEYSI', '1982-04-14', 'F', '987523646', '0', 'alessiadiazramos@gmail.com', 'alessiadiazramos@gmail.com', 'NOMBRADO', 1),
(2945, 41863783, 'DIESTRO PEREZ MARYURI SARA', '1983-07-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2946, 46524341, 'DURAND VEGA SUSAN ANGELA DEL PILAR', '1990-09-22', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2947, 4006555, 'ECHEVARRIA ALIAGA REGINA', '1951-09-07', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2948, 8442893, 'ENRIQUEZ ALVAREZ JORGE LUIS', '1963-02-25', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2949, 21457840, 'ESCATE VARGAS NERIDA VICTORIA', '1959-02-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2950, 10131531, 'ESPADIN GRANADOS JORGE LUIS', '1975-08-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2951, 43115522, 'ESPINOZA CHANGA NORMA LIZ', '1985-04-27', 'F', '996374346', '0', 'liz_27_1@hotmail.com', 'null', 'NOMBRADO', 1),
(2952, 10284396, 'ESPINOZA DEL RIO GLORIA FORTUNATA', '1969-07-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2953, 6159043, 'ESPINOZA RIVERA LILIA NELLY', '1956-03-06', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2954, 9319000, 'ESPINOZA ROJAS NICOLAZA', '1957-09-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2955, 42470768, 'ESPINOZA TIMOTEO CECILIA', '1980-12-01', 'F', '981825963', '0', 'ceciliaespinoza802@gmail.com', 'null', 'NOMBRADO', 1),
(2956, 21577091, 'ESPINOZA TIPTE CARMEN CECILIA', '1978-02-06', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2957, 21579130, 'ESTELA HERNANDEZ ROSNELLY', '1978-07-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2958, 10113430, 'EUSEBIO NIEVES NOEMI', '1974-01-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2959, 42338565, 'FANEGAS ZARATE MARIBEL CLARIZA', '1984-02-16', 'F', '979921097', '979921097', 'clarizafanegas_enf@hotmail.com', 'clarizafanegas_enf@hotmail.com', 'NOMBRADO', 1),
(2960, 28293408, 'FARFAN CASTRO HILDA ROSANNA', '1973-09-02', 'F', '982621094', '0', 'rochi_fc0209@hotmail.com', 'null', 'NOMBRADO', 1),
(2961, 9359225, 'FERNANDEZ BALBIN ELADIO', '1968-01-08', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2962, 10290846, 'FERNANDEZ OBREGON HANS OMAR', '1976-08-14', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2963, 29618647, 'FERNANDEZ SALAS FREMY EDWARD', '1970-01-02', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2964, 21524728, 'FLORES GARCIA ROSARIO ELIZABETH', '1969-09-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2965, 40601343, 'FLORES GONZALES AMY ROXANA', '1980-08-18', 'F', 'null', '931840622', 'null', 'roxi_amy22@hotmail.com', 'NOMBRADO', 1),
(2966, 41025639, 'FLORES MOLLO MARIA ELIZABETH', '1981-07-25', 'F', '977183428', '0', 'mariafloresm@hotmail.es', 'null', 'NOMBRADO', 1),
(2967, 42035617, 'FLORES MONTALVO ERIKA NOEMI', '1983-09-22', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2968, 42604831, 'FLORES MONTALVO MARIA DEL ROSARIO', '1984-08-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2969, 10668088, 'FLORES OSORIO YENI', '1977-07-15', 'F', '972019810', '972019710', 'yenni.flores07oso@gmail.com', 'yenni.flores07@gmail.com', 'NOMBRADO', 1),
(2970, 1223436, 'FLORES PAUCAR AGUSTINA', '1960-05-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2971, 10511382, 'FLORES ZANABRIA DE RIOS YOLANDA', '1957-11-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2972, 10577740, 'FUENTES BERNABLE JANETH', '1976-09-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2973, 10626288, 'FUSTER MONTES EDITH JENNY', '1977-07-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2974, 41000502, 'GALDO LAVADO PATRICIA LISSET', '1981-08-14', 'F', '980546320', '0', 'Pagalavado@gmail.com', 'null', 'NOMBRADO', 1),
(2975, 28848075, 'GALVAN MEDINA LUIS HERBERT', '1967-04-26', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2976, 10191487, 'GALVEZ CARRILLO KARIN NARDA', '1974-04-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2977, 8581556, 'GAMARRA CHOQUE PILAR MARIA', '1960-10-07', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2978, 42745235, 'GAMBOA BARRENECHEA ROSA EDITH', '1984-12-05', 'F', '916668205', '0', 'rosegamboab@hotmail.com', 'null', 'NOMBRADO', 1),
(2979, 45948982, 'GARAY ESPINOZA JOSUE RUDY', '1989-08-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2980, 10116420, 'GARCIA DURAND MERY MARLENY', '1974-07-06', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2981, 21414791, 'GARCIA GARCIA EUSTACIA', '1954-03-29', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2982, 41969466, 'GARCIA LANDA SUSY', '1983-06-17', 'F', '941457384', '0', 'ysus14@hotmail.com', 'null', 'NOMBRADO', 1),
(2983, 8061883, 'GARCIA MILLAN MARIA VICTORIA', '1962-08-11', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2984, 46953824, 'GARCIA PEREZ PAUL RENATO', '1991-03-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2985, 8345228, 'GARCIA RODRIGUEZ MARLENE', '1961-09-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2986, 25422182, 'GARRO JIMENEZ LUPE VIRGINIA', '1959-08-15', 'F', '998615075', '0', 'garrojimenez@gmail.com', 'null', 'NOMBRADO', 1),
(2987, 41706397, 'GERONIMO SALAS KELLY MILAGRITOS', '1980-03-31', 'F', '951497988', '0', 'kelly1831@hotmail.com', 'null', 'NOMBRADO', 1),
(2988, 10110024, 'GESTRO SANCHEZ FANNY URSULA', '1973-10-25', 'F', '988479203', '0', 'fannylugestro@gmail.com', 'null', 'NOMBRADO', 1),
(2989, 42069136, 'GOMEZ ISIDRO LIRA', '1983-09-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2990, 40748969, 'GOMEZ OQUENDO SARITA ROSARIO', '1980-12-24', 'F', 'null', '950042444', 'null', 'sar_2412@outlook.com', 'NOMBRADO', 1),
(2991, 6435237, 'GOMEZ RAMIREZ SUSANA LOURDES', '1966-01-30', 'F', '998931130', '0', 'susangobs@hotmail.com', 'null', 'NOMBRADO', 1),
(2992, 29658544, 'GOMEZ ZEGARRA JOSE LUIS', '1975-01-18', 'M', 'null', '951708677', 'null', 'jgomezzegarra@gmail.com', 'NOMBRADO', 1),
(2993, 42227165, 'GONZALES CONTRERAS MARIA PILAR', '1984-02-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2994, 40078871, 'GONZALES FALCON MILAGROS ELIZABETH', '1978-11-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2995, 22503326, 'GONZALES MIRANDA MICK LEIVER', '1971-06-17', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2996, 10371522, 'GONZALES REYNOSO GAUDENCIA DINA', '1959-01-22', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2997, 6230049, 'GONZALES YANTAS MARIA ESTHER', '1958-12-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2998, 43740704, 'GONZALEZ BUSTAMANTE MARIA ANILDA', '1980-12-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(2999, 28251189, 'GRANADOS APAICO TANIA MARLENY', '1968-10-29', 'F', '962264558', '0', 'tania291068@hotmail.com', 'null', 'NOMBRADO', 1),
(3000, 7966821, 'GUARDAMINO MANTILLA JUAN EDDIE', '1967-11-29', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3001, 42333726, 'GUARDIA MU¥OZ MARIA DEL PILAR', '1984-02-21', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3002, 33940379, 'GUERRERO DE MELENDEZ MARLE¥IA ESTEFANIA', '1963-08-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3003, 21566119, 'GUILLEN MARTINEZ ROSMERY MILAGROS', '1976-12-05', 'F', '940157695', '0', 'guillenmartinezrosmeri@gmail.com', 'null', 'NOMBRADO', 1),
(3004, 40498828, 'GUTIERREZ AYALA LIZ KATHERINE', '1980-02-25', 'F', '980524528', '980524528', 'lizgutierrezayala@gmail.com', 'lizgutierrezayala@gmail.com', 'NOMBRADO', 1),
(3005, 9368580, 'GUTIERREZ MATIAS ELVA LUZ', '1970-12-23', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3006, 42547711, 'GUTIERREZ MENDOZA KARINA MARLIT', '1984-08-05', 'F', '991903308', '0', 'karinnguti10@gmail.com', 'null', 'NOMBRADO', 1),
(3007, 40112870, 'GUTIERREZ PRIETO YOLANDA SONIA', '1979-02-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3008, 48296047, 'GUTIERREZ TRIGO MIRNA SDENKA', '1979-02-04', 'F', '998522159', '998522159', 'mirnasdenka@hotmail.com', 'mirnasdenka@hotmail.com', 'NOMBRADO', 1),
(3009, 7479095, 'GUZMAN LAZARO JULIA MICAELA', '1971-11-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3010, 41865302, 'HAGEI RICAPA LUIS ANGEL', '1983-01-17', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3011, 21416040, 'HERNANDEZ HUARANGA DIONICIA FAUSTINA', '1962-10-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3012, 21434325, 'HERNANDEZ NAPA ROSARIO VICTORIA', '1961-03-29', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3013, 10127807, 'HERRERA RAMOS MISAEL CONCORDIO', '1974-09-30', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3014, 41635473, 'HILARES CHARAGUA LISETH MARIVEL', '1982-12-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3015, 43531664, 'HUAHUACHAMPI QQUELCCA SONIA', '1985-01-22', 'F', '961511059', '0', 'soniashq29@gmail.com', 'soniashq29@gmail.com', 'NOMBRADO', 1),
(3016, 10133275, 'HUALLPA PONCE YSABEL FIDELIA', '1975-11-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3017, 40513660, 'HUAMAN GODOY SANDRA', '1973-05-07', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3018, 9644741, 'HUAMANI DE LA CRUZ ROSA ELENA', '1970-09-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3019, 10116134, 'HUAMANI PEREZ MARIA ANDREA', '1967-04-18', 'F', '950500047', '0', 'mariaandreahuamaniperez@gmail.com', 'mariaandreahuamaniperez@gmail.com', 'NOMBRADO', 1),
(3020, 9321157, 'HUARCAYA CHILET DE TORRES ZOILA ESPERANZA', '1956-06-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3021, 42735213, 'HUARINGA VILA SILVIA INES', '1983-07-02', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3022, 21566097, 'HUAROTO JIMENEZ ANA MARIA', '1976-07-06', 'F', '954808966', '0', 'huarotomaria6@gmail.com', 'null', 'NOMBRADO', 1),
(3023, 40575644, 'HUAROTO QUISPE BLANCA JOSAFAT', '1979-11-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3024, 21490348, 'HUAROTO QUISPE REYNA RENE', '1966-11-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3025, 10049436, 'HUATUCO ESPEJO LIZ DORIS', '1974-07-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3026, 10668421, 'HUAYHUA DE LA TORRE GINA SADITH', '1977-07-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3027, 10676506, 'HUAYLLA DIAZ JANETT CECILIA', '1978-06-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3028, 29709359, 'HUAYNA DELGADILLO JUDILT DORA', '1977-08-02', 'F', '993565300', '0', 'judilthuaynad@gmail.com', 'null', 'NOMBRADO', 1),
(3029, 44797645, 'HUERTAS LUDE¥A ATENAS', '1987-06-04', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3030, 6253482, 'HUERTO REYES FREDDY ANTONIO', '1966-04-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3031, 7263376, 'HURTADO RUBIO CARLOS ALBERTO', '1971-05-31', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3032, 10524860, 'HUYHUA ACAPANA ALEX', '1976-12-26', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3033, 44811805, 'IDME RAMOS MARTHA', '1986-04-22', 'F', '952105629', '0', 'midmeramos@gmail.com', 'null', 'NOMBRADO', 1),
(3034, 41011347, 'ILLA SANDOVAL DARCY JOSE', '1981-07-09', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3035, 40458932, 'INGA INGA JANETH NANCY', '1979-01-08', 'F', '931209084', '0', 'janeth_nancy79@hotmail.com', 'null', 'NOMBRADO', 1),
(3036, 41683689, 'INO¥AN LOPEZ LUCY CAROL', '1983-02-05', 'F', '950410286', '0', 'linonan34@gmail.com', 'lucainlo@hotmail.com', 'NOMBRADO', 1),
(3037, 10106978, 'ISLA CORREA YENNY ESMERALDA', '1973-09-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3038, 40445063, 'JAHUANCAMA VILLAGARAY OLGA LIZ', '1980-01-10', 'F', '962225437', '0', 'lizolga010@gmail.com', 'null', 'NOMBRADO', 1),
(3039, 70404298, 'JAMANCA LUYO EVELYN ANGELICA', '1988-07-02', 'F', '955053276', '0', 'evelyn-jamancal@hotmail.com', 'null', 'NOMBRADO', 1),
(3040, 40457434, 'JARAMILLO DIAZ MARITZA ELENA', '1980-03-09', 'F', '991083080', '0', 'maritzajadi@hotmail.com', 'null', 'NOMBRADO', 1),
(3041, 43578703, 'JARAMILLO NAVARRO FLOR MARGARITA', '1986-04-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3042, 10671831, 'JAVIER TORRES SOLEDAD', '1978-02-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3043, 7706128, 'JIMENEZ GAMARRA MARIA DEL PILAR', '1959-02-12', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3044, 372954, 'JIMENEZ SAAVEDRA AURORA', '1959-12-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3045, 40916720, 'JOACHIN DEL CARPIO MERY MARGOT', '1981-05-06', 'F', '998844787', '0', 'joachinto007@gmail.com', 'lic.meryjoachin@gmail.com', 'NOMBRADO', 1),
(3046, 8007993, 'JORGE VALVERDE JOAQUIN FRANCISCO', '1960-07-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3047, 9041373, 'JORGE ZANABRIA BADIMILO IGNACIO', '1963-06-05', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3048, 6135352, 'JUMPA ALVARADO ELOY NATALICIO', '1954-12-01', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3049, 43543288, 'KAJIHUARA RIOS ROXANA AKEMI', '1986-05-01', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3050, 7443607, 'LA ROSA ACOSTA DE SALAS MARTHA ROSARIO', '1963-02-23', 'F', '992322733', '0', 'marthalarosadesalas@gmail.com', 'null', 'NOMBRADO', 1),
(3051, 9654753, 'LANDA MATURRANO BERTHA AURORA', '1972-01-04', 'F', '980035553', '980035553', 'blandam@unmsm.edu.pe', 'berlama72hsjl@gmail.com', 'NOMBRADO', 1),
(3052, 9339906, 'LASTRES BARRIOS BERTHA CAROLINA', '1972-06-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3053, 43656326, 'LAURA VALERIO CELESTINA', '1986-05-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3054, 10679847, 'LAYME ARONE EDITH SOLEDAD', '1976-05-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3055, 20058299, 'LEON CARDENAS MILCA', '1973-11-28', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3056, 44394830, 'LEON LLOCLLE FREDDY AGUSTIN', '1987-05-28', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3057, 43166851, 'LEON SILVA ELENA AMELIA', '1985-08-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3058, 10108633, 'LEVANO TIPE LUZ MABEL', '1973-09-18', 'F', '967744455', '0', 'luz_levano@yahoo.es', 'luz_levano@yahoo.es', 'NOMBRADO', 1),
(3059, 8001183, 'LI CORDOVA MARINA ELVIRA', '1960-08-29', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3060, 10220469, 'LIMAYMANTA BALDEON BETZABE DORIS', '1975-05-25', 'F', '952524348', '0', 'batydlb2010@live.com', 'null', 'NOMBRADO', 1),
(3061, 10617963, 'LIVIA AGUIRRE MARCO ANTONIO', '1963-12-05', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3062, 4214184, 'LIVIA SOTO SONIA SOLEDAD', '1976-10-31', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3063, 43354107, 'LLACTA HERRERA EDITH MARIVELLA', '1985-10-19', 'F', 'null', '940286036', 'null', 'edithllacta@gmail.com', 'NOMBRADO', 1),
(3064, 28286210, 'LLACZA MUCHARI MERCEDES SONIA', '1971-07-21', 'F', '968679522', '0', 'mllaczamuchari@gmail.com', 'null', 'NOMBRADO', 1),
(3065, 6076996, 'LLERENA BAZAN JESUS ALCIDES', '1960-12-25', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3066, 10696219, 'LOME CHIHUA LISSETA LOURDES', '1977-02-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3067, 41281233, 'LOPEZ BUSTINZA TANIA', '1980-04-04', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3068, 41740035, 'LOPEZ ESCRIBAS MARIA ANGELICA', '1983-05-07', 'F', '920134861', '0', 'angelicalopezescribas@gmail.com', 'null', 'NOMBRADO', 1),
(3069, 40106413, 'LOPEZ LAPA WILLIAM ELMER', '1979-01-19', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3070, 6734344, 'LOPEZ MENACHO ASTERIA ALEJANDRINA', '1956-08-10', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3071, 10652380, 'LOZANO BULEJE OSCAR', '1978-06-18', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3072, 10106221, 'LUCEN TEJEDA ROSARIO MILAGROS', '1973-08-27', 'F', '902807886', '0', 'joseph1234520171@gmail.com', 'null', 'NOMBRADO', 1),
(3073, 9742719, 'LUDE¥A PEREZ MILENE EUFEMIA', '1971-05-25', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3074, 21574127, 'LUYO VALERA ELVER', '1977-09-29', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3075, 42183476, 'MALPARTIDA MARTINEZ JANETH', '1983-12-11', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3076, 10368168, 'MALQUI VILCA DE CALDAS ROCIO DEL PILAR', '1967-11-05', 'F', '999604040', '0', 'rociomalquiv@yahoo.com', 'null', 'NOMBRADO', 1),
(3077, 44753900, 'MAMANI MANZANO EMELI', '1988-01-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3078, 40560113, 'MAMANI ROMERO EDITH YESSICA', '1980-04-22', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3079, 40757400, 'MANCHEGO SALAS BETTY MARIBEL', '1980-12-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3080, 41087600, 'MANCHEGO YALLE MAGDA GLADYS', '1980-12-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3081, 41565099, 'MARAVI INGA RAQUEL MILENA', '1982-09-13', 'F', 'null', '954164412', 'null', 'milena.astrea@gmail.com', 'NOMBRADO', 1),
(3082, 40037916, 'MARCHENA PAREDES MONICA ROSARIO', '1977-12-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3083, 40725478, 'MARCOS QUISPE HENRY ARMANDO', '1980-10-16', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3084, 18015409, 'MARRUFO ASMAT JUAN JOFFRE', '1966-07-23', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3085, 10679859, 'MARTINEZ FERNANDEZ MILAGROS ROCIO', '1978-10-14', 'F', '991191053', '0', 'milita88yayi@gmail.com', 'null', 'NOMBRADO', 1),
(3086, 28306017, 'MARTINEZ MENDIVIL MAGDA', '1971-12-30', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3087, 9387465, 'MARTINEZ RIOS HUGO ENRIQUE', '1953-09-14', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3088, 44322260, 'MARTINEZ VELAPATI¥O ROCIO', '1987-06-05', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3089, 10762432, 'MARTINEZ YACTAYO FRANKLIN YVAN', '1977-03-10', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3090, 23167846, 'MASGO VILLOGAS FELISA LUZ', '1977-10-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3091, 7466386, 'MATEO ESPINOZA FRESCIA RUFINA', '1970-01-14', 'F', 'null', '995008602', 'null', 'frescia-30@hotmail.com', 'NOMBRADO', 1),
(3092, 40063742, 'MATEO RAMIREZ NELIDA MARIA', '1977-06-10', 'F', '954408841', '0', 'kellymateo77@hotmail.com', 'null', 'NOMBRADO', 1),
(3093, 40083106, 'MATOS PONCE GIOVANNA', '1978-11-26', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3094, 41869767, 'MAYHUASCA FLORES ANGELA LILIANA', '1983-01-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3095, 45441774, 'MAYLLE JAVIER LUCY MIRIAM', '1988-08-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3096, 21533247, 'MAYORGA MONTOYA IVAN NESTOR', '1969-03-15', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3097, 41346709, 'MEDEROS AVALOS GIOVANNA ERIKA', '1982-02-08', 'F', '984537556', '0', 'gemaluz2@hotmail.com', 'null', 'NOMBRADO', 1),
(3098, 41230225, 'MEDINA AMBROSIO LADY', '1982-02-24', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3099, 10560896, 'MEDINA ANTACABANA RICHARD', '1976-06-27', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3100, 20044820, 'MEDINA DAMIAN JESUS ABELARDO', '1974-10-04', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3101, 41901080, 'MEGO ARBIETO ALEXANDER NAZARIO', '1982-11-24', 'M', '980788697', '0', 'alex_mego@hotmail.com', 'null', 'NOMBRADO', 1),
(3102, 1163805, 'MEJIA HIDALGO JESSIKA ELIZABETH', '1978-10-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3103, 9370030, 'MELCHOR VIVANCO MIRIAM MIRTHA', '1970-12-11', 'F', '955770757', '0', 'mimimel1211@gmail.com', 'null', 'NOMBRADO', 1),
(3104, 10358109, 'MENDIVIL MENDIVIL MANUEL', '1976-02-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3105, 9138267, 'MENDOZA ALEJANDRO EDUARDA CELIA', '1955-10-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3106, 10662719, 'MENDOZA SUAREZ GLADYS ELSA', '1977-10-14', 'F', '994556372', '994556372', 'mendozamh97@hotmail.com', 'mendozamh97@hotmail.com', 'NOMBRADO', 1),
(3107, 10860879, 'MENDOZA VERGARAY VIVIAN MICHELL', '1978-05-01', 'F', '941949548', '941949548', 'vivita-5@hotmail.com', 'vivita-5@hotmail.com', 'NOMBRADO', 1),
(3108, 10680791, 'MENESES FLORES GIOVANNI GIUSEPPE SIMON', '1977-03-24', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3109, 7965017, 'MERCADO HERRERA MARIA ISABEL', '1967-03-27', 'F', '999870999', '999870999', 'isabelmercadoh@yahoo.com', 'isabelmercadoh@yahoo.com', 'NOMBRADO', 1),
(3110, 7942815, 'MILLA BAUTISTA SEGUNDO HERMOGENES', '1961-06-04', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3111, 7942892, 'MIRANDA ZU¥IGA MARISA HORTENSIA', '1955-12-02', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3112, 9882270, 'MITACC PARIONA DORIS IRENE', '1952-10-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3113, 16133639, 'MOLINA BAUTISTA JULIA', '1965-12-10', 'F', '992201430', '0', 'yuliamolina100@gmail.com', 'null', 'NOMBRADO', 1),
(3114, 9092529, 'MONDRAGON MORAN DE FERNANDEZ ELENA', '1957-05-03', 'F', '996017333', '996017333', 'elenamondragon353@gmail.com', 'elenamondragon353@gmail.com', 'NOMBRADO', 1),
(3115, 44116914, 'MONGE AMANZO MAGDA CARMEN ROSA', '1986-04-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3116, 44528640, 'MONROY HERRERA MARTHA GISELLA', '1987-09-09', 'F', '993689301', '0', 'sihara_117@outlook.com', 'null', 'NOMBRADO', 1),
(3117, 40989593, 'MONTALVO ARMAS ALDO ADRIEL', '1980-03-11', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3118, 7048282, 'MONTOYA MORI VDA DE DEL CAMPO SANTOS YSABEL', '1955-04-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3119, 9243704, 'MORALES AGURTO ALIPIA ARNALDA', '1963-08-16', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3120, 41545213, 'MORAN MONTANO ILYA', '1982-08-25', 'F', '971132907', '0', 'ilyamoran@gmail.com', 'null', 'NOMBRADO', 1),
(3121, 10129081, 'MORAN RODRIGUEZ VERONICA GIANNINA', '1975-08-15', 'F', '990327511', '0', 'veronicamorann@hotmail.com', 'null', 'NOMBRADO', 1),
(3122, 21029, 'MORI MONTES ESTRELLA', '1951-02-19', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3123, 10663947, 'MU¥ICO ENCARNACION CRISTIAN ALEJANDRO', '1977-02-28', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3124, 9669571, 'MU¥ICO ENCARNACION GISELA ISABEL', '1973-04-28', 'F', '989057560', '0', 'gigi.munico.28@gmail.com', 'null', 'NOMBRADO', 1),
(3125, 4044074, 'MU¥OZ BUSTILLOS INES', '1960-07-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3126, 8505098, 'MU¥OZ CALIXTO DE ENRIQUEZ FANNY BEATRIZ', '1963-09-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3127, 10658648, 'MU¥OZ CISNEROS EDWIN JOHN', '1977-01-07', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3128, 9248153, 'MU¥OZ FRANCO MARTHA MARIA', '1955-08-02', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3129, 44090814, 'MU¥OZ MIRANDA GUISELA NATALI', '1986-12-06', 'F', '992418783', '0', 'guimumi@gmail.com', 'null', 'NOMBRADO', 1),
(3130, 41652022, 'MU¥OZ NAJARRO MILAGROS ELENA', '1982-02-28', 'F', 'null', '923104867', 'null', 'munoznajarromilagros@gmail.com', 'NOMBRADO', 1),
(3131, 41347202, 'NARVAEZ MILLAN NIDIAN', '1982-01-07', 'F', '951687899', '0', 'ninami7512@hotmail.com', 'null', 'NOMBRADO', 1),
(3132, 41752682, 'NAUPARI ZEGARRA ALAN', '1983-01-22', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3133, 9650940, 'NAVARRO GARCIA INES DEL PILAR', '1970-09-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3134, 8280324, 'NAVARRO GARCIA MERCEDES', '1956-10-09', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3135, 41672259, 'NAVARRO TENORIO EUSEBIA', '1983-04-15', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3136, 9983965, 'NAVARRO VEGA JESUS ROLANDO', '1975-05-07', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3137, 43431799, 'NIETO NARCISO KETTY ELVIRA', '1985-12-11', 'F', '970896897', '0', 'ketty85_1@hotmail.com', 'null', 'NOMBRADO', 1),
(3138, 40390362, 'NINAYA QUISPE JUANA', '1979-01-31', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3139, 7249057, 'NONALAYA TORALVA EPIFANIA LEONA', '1953-05-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3140, 41910684, 'NORIEGA RAMOS LUCINDA YULIANA', '1982-07-15', 'F', '993083032', '0', 'lucinda.noriega1507@gmail.com', 'null', 'NOMBRADO', 1),
(3141, 16783368, 'NU¥EZ COLLANTES PEDRO', '1975-02-21', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3142, 7239082, 'OBREGON ROJAS CARMEN ROSA', '1960-03-03', 'F', '970480203', '0', 'carmenrojas0303@gmail.com', 'carmenrojas0303@gmail.com', 'NOMBRADO', 1),
(3143, 40921625, 'OCHOA CARPIO DORA VICTORIA', '1981-05-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3144, 40075256, 'OCHOA LAZO OLIVIA', '1978-11-11', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3145, 43357601, 'ODRIA SAAVEDRA MARIA ELENA', '1985-12-18', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3146, 25572851, 'OLIVO YNGA YUSSI ALEJA', '1970-02-17', 'F', 'null', '996770958', 'null', 'yussiolivo@yahoo.es', 'NOMBRADO', 1),
(3147, 41435441, 'ORDO¥EZ ORE DANNY FREDY', '1982-08-07', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3148, 41525030, 'ORE ESCRIBA ESTHER ELENA', '1982-10-23', 'F', '931029058', '0', 'kroestherelena@gmail.com', 'null', 'NOMBRADO', 1),
(3149, 22308938, 'ORE REYES OLGA JACINTA', '1956-09-11', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3150, 8322731, 'ORTIZ BOZA MANUEL ENRIQUE', '1955-12-30', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3151, 7468394, 'OTAROLA DE LA TORRE RUTH NILDA', '1970-06-02', 'F', '948184921', '0', 'ruthdocencia@gmail.com', 'null', 'NOMBRADO', 1),
(3152, 9856472, 'OTOYA FERNANDEZ JUAN MANUEL', '1960-10-06', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3153, 9664175, 'OZAMBELA RENGIFO ELIZABETH MARCEBI', '1972-11-17', 'F', '993357246', '0', 'emor72@yahoo.com', 'null', 'NOMBRADO', 1),
(3154, 9884478, 'PALMA YANAC HIPOLITO DANIEL', '1971-08-13', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3155, 9128105, 'PAMO RAMOS GLICERIA SUSANA', '1966-09-20', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3156, 41222715, 'PAMPA YLLACONZA VICTORIA', '1980-10-26', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3157, 9949013, 'PANDURO GONZALES ELENA PATRICIA', '1975-05-22', 'F', '986820679', '0', 'epandurog@hotmail.com', 'null', 'NOMBRADO', 1),
(3158, 4082501, 'PANEZ AYALA DORIS ERICA', '1976-12-17', 'F', '990304577', '0', 'panezayalaerica@gmail.com', 'null', 'NOMBRADO', 1),
(3159, 25528417, 'PIZARRO NAVARRO ALEJANDRO JOSE', '1950-10-30', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3160, 8310737, 'PRUDENCIO CARDENAS JUAN CARMELO', '1960-05-07', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3161, 9019745, 'PUMA NINA ROLANDO DAVID', '1962-11-29', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3162, 7670224, 'QUINTANA BARRIOS MARIA AZUCENA', '1964-12-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3163, 43365616, 'QUISPE RAMIREZ IVON MARVELY', '1985-11-03', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3164, 43600389, 'QUISPE ROLDAN ANGELA MELISSA', '1986-02-27', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3165, 4637661, 'RAFAEL AGUILERA JULIO CESAR', '1951-07-25', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3166, 8525068, 'RAMOS LEON DE MONTERO JULIANA MARIA', '1962-11-16', 'f', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3167, 10673401, 'ROMAN CLEMENTE LIZ YANET', '1978-02-20', 'M', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3168, 8339690, 'ROSAS ANTACABANA MARISOL ANTONIETA', '1963-01-17', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3169, 40598301, 'SALAZAR VENEGAS ROCIO ALVINA', '1980-05-08', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3170, 10202567, 'SAN MIGUEL LOPEZ NANCY', '1971-01-13', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3171, 31191640, 'SANCHEZ DEL POZO OLINDA', '1978-01-14', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3172, 41378628, 'SIFUENTES ORTEGA LIGIA NANDA', '1982-05-21', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3173, 9862868, 'TORIBIO PALIZA MARIA ELENA', '1975-11-18', 'F', 'null', '0', 'null', 'null', 'NOMBRADO', 1),
(3174, 43773446, 'URBANO TORPOCO MARIANELLA MITCHAEL', '1986-09-15', 'f', '936189798', '0', 'urbanotorpoco@gmail.com', 'null', 'NOMBRADO', 1),
(3175, 75496494, 'asd', '2022-11-11', 'f', '123123', '123132', 'asd', 'sad', 'NOMBRADO DESTACADO', 1),
(3176, 123, '123', '2022-11-08', 'M', '123', '123', '123', '123', 'CAS COVID', 1);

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
-- Estructura de tabla para la tabla `tm_colaborador`
--

CREATE TABLE `tm_colaborador` (
  `col_id` int(11) NOT NULL,
  `col_nom` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_colaborador`
--

INSERT INTO `tm_colaborador` (`col_id`, `col_nom`, `fech_crea`, `est`) VALUES
(1, 'Unidad de Recursos Humanos', '2022-11-25 21:26:52', 1),
(2, 'Unidad de Logistica', '2022-11-25 21:26:52', 1),
(3, 'Unidad de Economia', '2022-11-25 21:26:52', 1),
(4, 'Unidad de Gestión de Calidad', '2022-11-25 21:26:52', 1),
(5, 'Unidad de Estadística e Informática', '2022-11-25 21:26:52', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_curso`
--

CREATE TABLE `tm_curso` (
  `cur_id` int(11) NOT NULL,
  `uni_id` int(11) NOT NULL,
  `col_id` int(11) NOT NULL,
  `cur_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `cur_descrip` varchar(1500) COLLATE utf8_spanish_ci NOT NULL,
  `cur_dia` varchar(120) COLLATE utf8_spanish_ci DEFAULT NULL,
  `cur_horas` varchar(50) COLLATE utf8_spanish_ci DEFAULT NULL,
  `jef_id` int(11) NOT NULL,
  `emision` varchar(120) COLLATE utf8_spanish_ci NOT NULL,
  `cur_img` varchar(250) COLLATE utf8_spanish_ci DEFAULT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_curso`
--

INSERT INTO `tm_curso` (`cur_id`, `uni_id`, `col_id`, `cur_nom`, `cur_descrip`, `cur_dia`, `cur_horas`, `jef_id`, `emision`, `cur_img`, `fech_crea`, `est`) VALUES
(1, 11, 3, 'Etica Moral', 'Temario\r\n1. asda\r\n2. asd\r\n3. adsad\r\n4. asdad\r\n5. asdd\r\n6. asdda\r\n', '10 de diciembre', '04', 10, '11 de diciembre del 2022', '../../public/829439032.jpg', '2022-11-20 10:49:01', 1),
(2, 10, 1, 'Sisgalen', 'Sisgalen', '11,12,13 de abril', '08', 10, '12 de enero del 2022', '../../public/1282865930.png', '2022-11-27 17:23:31', 0),
(3, 10, 1, 'Sisgalen', 'Uso de Sisgalen', '09,10 de julio', '05', 10, '12 de diciembre del 2021', '../../public/1.png', '2022-11-27 18:29:23', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_jefe`
--

CREATE TABLE `tm_jefe` (
  `jef_id` int(11) NOT NULL,
  `jef_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `uni_id` int(11) NOT NULL,
  `jef_pdp` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `jef_sex` varchar(1) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_jefe`
--

INSERT INTO `tm_jefe` (`jef_id`, `jef_nom`, `uni_id`, `jef_pdp`, `jef_sex`, `fech_crea`, `est`) VALUES
(10, 'Wilber Coronado Loayza', 11, 'SI', 'M', '2022-11-20 01:40:00', 1),
(11, 'Cesar Llactas Castañeda', 11, 'NO', 'M', '2022-11-26 15:27:31', 1),
(12, 'Gladys Luque', 11, 'SI', 'F', '2022-11-27 17:38:50', 1),
(13, 'Julio Alvarado', 15, 'SI', 'M', '2022-11-27 17:41:59', 1);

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
  `uni_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tm_unidad`
--

INSERT INTO `tm_unidad` (`uni_id`, `uni_nom`, `fech_crea`, `est`) VALUES
(10, 'Unidad de Estadística e Informática', '2022-06-27 21:55:43', 1),
(11, 'Unidad de Recursos Humanos', '2022-06-28 01:35:20', 1),
(12, 'Unidad de Logistica', '2022-06-28 01:35:31', 1),
(13, 'Unidad de Servicios Generales y Mantenimiento', '2022-06-28 01:36:05', 1),
(14, 'Unidad de Economia', '2022-07-06 14:38:15', 0),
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
(28, 'Unidad de Epidemiologia y Salud Ambiental', '2022-07-06 14:45:29', 1),
(29, 'Unidad de Economia', '2022-11-26 12:20:19', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL,
  `usu_nom` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `uni_id` int(11) NOT NULL,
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

INSERT INTO `tm_usuario` (`usu_id`, `usu_nom`, `uni_id`, `usu_correo`, `usu_pass`, `usu_sex`, `usu_telf`, `rol_id`, `usu_dni`, `fech_crea`, `est`) VALUES
(1, 'Quispe Huamani Jesus Alberto', 11, 'tqh_122@hotmail.com', 'capa0322', 'M', '993474121', 2, 75496494, NULL, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `td_curso_usuario`
--
ALTER TABLE `td_curso_usuario`
  ADD PRIMARY KEY (`curd_id`),
  ADD KEY `cur_id` (`cur_id`,`usu_id`),
  ADD KEY `usu_id` (`usu_id`);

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
-- Indices de la tabla `tm_colaborador`
--
ALTER TABLE `tm_colaborador`
  ADD PRIMARY KEY (`col_id`);

--
-- Indices de la tabla `tm_curso`
--
ALTER TABLE `tm_curso`
  ADD PRIMARY KEY (`cur_id`),
  ADD KEY `uni_id` (`uni_id`,`col_id`,`jef_id`),
  ADD KEY `col_id` (`col_id`),
  ADD KEY `jef_id` (`jef_id`);

--
-- Indices de la tabla `tm_jefe`
--
ALTER TABLE `tm_jefe`
  ADD PRIMARY KEY (`jef_id`),
  ADD KEY `uni_id` (`uni_id`);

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
  ADD PRIMARY KEY (`usu_id`),
  ADD KEY `uni_id` (`uni_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `td_curso_usuario`
--
ALTER TABLE `td_curso_usuario`
  MODIFY `curd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `td_personal`
--
ALTER TABLE `td_personal`
  MODIFY `id_p` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3177;

--
-- AUTO_INCREMENT de la tabla `tm_cargo`
--
ALTER TABLE `tm_cargo`
  MODIFY `carg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tm_colaborador`
--
ALTER TABLE `tm_colaborador`
  MODIFY `col_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tm_curso`
--
ALTER TABLE `tm_curso`
  MODIFY `cur_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tm_jefe`
--
ALTER TABLE `tm_jefe`
  MODIFY `jef_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `uni_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1567;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `td_curso_usuario`
--
ALTER TABLE `td_curso_usuario`
  ADD CONSTRAINT `td_curso_usuario_ibfk_1` FOREIGN KEY (`usu_id`) REFERENCES `tm_usuario` (`usu_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `td_curso_usuario_ibfk_2` FOREIGN KEY (`cur_id`) REFERENCES `tm_curso` (`cur_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_curso`
--
ALTER TABLE `tm_curso`
  ADD CONSTRAINT `tm_curso_ibfk_1` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_curso_ibfk_2` FOREIGN KEY (`col_id`) REFERENCES `tm_colaborador` (`col_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tm_curso_ibfk_3` FOREIGN KEY (`jef_id`) REFERENCES `tm_jefe` (`jef_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_jefe`
--
ALTER TABLE `tm_jefe`
  ADD CONSTRAINT `tm_jefe_ibfk_1` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  ADD CONSTRAINT `tm_usuario_ibfk_1` FOREIGN KEY (`uni_id`) REFERENCES `tm_unidad` (`uni_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
