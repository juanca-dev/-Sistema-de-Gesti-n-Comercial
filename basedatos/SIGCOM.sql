-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Tiempo de generación: 16-03-2026 a las 17:45:59
-- Versión del servidor: 8.0.41
-- Versión de PHP: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_a8c157_erpdev`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `area`
--

CREATE TABLE `area` (
  `nAreaID` int NOT NULL,
  `cAreaNombre` varchar(30) NOT NULL,
  `cAreaAbreviacion` varchar(4) NOT NULL,
  `bAreaEstado` bit(1) NOT NULL DEFAULT b'1',
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cAreaTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `area`
--

INSERT INTO `area` (`nAreaID`, `cAreaNombre`, `cAreaAbreviacion`, `bAreaEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cAreaTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'RECURSOS HUMANOS', 'RH', b'1', '2019-06-07 03:00:00', 1, 'MODIFICO', '2025-07-09 21:23:49', 1),
(2, 'TRANSPORTE', 'T', b'1', '2019-06-09 17:20:10', 1, 'INSERTO', NULL, NULL),
(3, 'RENTAS', 'R', b'1', '2019-06-09 17:51:58', 1, 'INSERTO', NULL, NULL),
(4, 'COMERCIALIZACIÓN', 'C', b'1', '2019-06-09 18:26:37', 1, 'MODIFICO', '2023-12-24 19:44:02', 1),
(5, 'REGISTRO CIVIL', 'RC', b'1', '2019-06-09 18:33:05', 1, 'INSERTO', NULL, NULL),
(6, 'DESARROLLO URBANO', 'O', b'1', '2019-06-09 18:43:07', 1, 'MODIFICO', '2019-06-10 00:20:37', 1),
(7, 'CAJA GENERAL', 'CG', b'1', '2019-06-09 18:49:06', 1, 'MODIFICO', '2023-12-24 19:43:51', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artcategoria`
--

CREATE TABLE `artcategoria` (
  `nCategoriaID` int NOT NULL,
  `cCatNombre` varchar(100) DEFAULT NULL,
  `nCatEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cCatTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artcategoria`
--

INSERT INTO `artcategoria` (`nCategoriaID`, `cCatNombre`, `nCatEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cCatTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'BEBIDAS Y COMESTIBLES', 1, '2020-11-04 17:54:12', 1, 'INSERTO', NULL, NULL),
(2, 'MATERIAL DE ASEO', 1, '2020-11-04 17:54:22', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artmasprecio`
--

CREATE TABLE `artmasprecio` (
  `nArtMasPrecioID` int NOT NULL,
  `nEstablecimientoID` int NOT NULL,
  `nMasPresentacionID` int NOT NULL,
  `nArtMasPreVenta` decimal(12,6) NOT NULL,
  `nArtMasPreEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cArtMasPreTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artmasprecio`
--

INSERT INTO `artmasprecio` (`nArtMasPrecioID`, `nEstablecimientoID`, `nMasPresentacionID`, `nArtMasPreVenta`, `nArtMasPreEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cArtMasPreTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 1, 1.000000, 1, '2021-02-15 00:32:26', 1, 'MODIFICO', '2021-02-17 02:24:29', 1),
(2, 1, 2, 24.000000, 1, '2021-02-15 00:33:13', 1, 'INSERTO', NULL, NULL),
(3, 1, 3, 13.000000, 1, '2021-02-15 10:39:22', 1, 'MODIFICO', '2026-02-10 23:10:16', 1),
(4, 1, 4, 144.000000, 1, '2021-02-18 19:54:40', 1, 'MODIFICO', '2023-12-24 11:54:59', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artmaspresentacion`
--

CREATE TABLE `artmaspresentacion` (
  `nMasPresentacionID` int NOT NULL,
  `nMasterID` int DEFAULT NULL,
  `nUnidadMedidaID` smallint DEFAULT NULL,
  `cMasPresAbreviacion` varchar(20) DEFAULT NULL,
  `nMasPresEquivalencia` decimal(6,2) NOT NULL DEFAULT '1.00',
  `cMasPresCodigoBarra` varchar(10) DEFAULT NULL,
  `nMasPresEstado` smallint NOT NULL DEFAULT '1',
  `bMasPresDefecto` tinyint(1) NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cMasPresTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artmaspresentacion`
--

INSERT INTO `artmaspresentacion` (`nMasPresentacionID`, `nMasterID`, `nUnidadMedidaID`, `cMasPresAbreviacion`, `nMasPresEquivalencia`, `cMasPresCodigoBarra`, `nMasPresEstado`, `bMasPresDefecto`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cMasPresTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 1, 'UNI', 1.00, NULL, 1, 1, '2021-02-15 00:32:26', 1, 'ACTIVO', '2023-12-13 13:47:11', 1),
(2, 1, 16, 'D0CX12', 12.00, NULL, 1, 0, '2021-02-15 00:33:13', NULL, 'INSERTO', '2021-02-15 00:33:13', 1),
(3, 2, 1, 'UNID', 2.00, '2212121222', 1, 1, '2021-02-15 10:39:22', 1, 'MODIFICO', '2026-02-10 23:10:16', 1),
(4, 2, 8, 'CAJX12', 12.00, NULL, 1, 0, '2021-02-18 19:54:40', NULL, 'MODIFICO', '2023-12-24 11:54:59', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artmasstock`
--

CREATE TABLE `artmasstock` (
  `nArtMasStockID` int NOT NULL,
  `nEstablecimientoID` int NOT NULL,
  `nMasterID` int NOT NULL,
  `nTipoMonedaID` smallint NOT NULL DEFAULT '1',
  `bArtMasStockIgv` tinyint(1) NOT NULL DEFAULT '1',
  `bArtMasStockIsc` tinyint(1) NOT NULL DEFAULT '0',
  `bArtMasStockAfecto` tinyint(1) NOT NULL DEFAULT '1',
  `nArtMasStockAct` decimal(12,6) NOT NULL DEFAULT '0.000000',
  `nArtMasStockIni` decimal(12,6) DEFAULT NULL,
  `nArtMasStockMin` decimal(12,6) DEFAULT NULL,
  `nArtMasStockMax` decimal(12,6) DEFAULT NULL,
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cArtMasStockTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artmasstock`
--

INSERT INTO `artmasstock` (`nArtMasStockID`, `nEstablecimientoID`, `nMasterID`, `nTipoMonedaID`, `bArtMasStockIgv`, `bArtMasStockIsc`, `bArtMasStockAfecto`, `nArtMasStockAct`, `nArtMasStockIni`, `nArtMasStockMin`, `nArtMasStockMax`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cArtMasStockTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 1, 1, 1, 0, 1, -471.000000, NULL, NULL, NULL, '2021-02-16 12:21:55', 1, 'MODIFICO', '2026-03-01 22:31:31', 1),
(2, 1, 2, 1, 1, 0, 0, -490.000000, NULL, NULL, NULL, '2021-02-16 12:21:55', 1, 'MODIFICO', '2026-03-01 22:33:39', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artmaster`
--

CREATE TABLE `artmaster` (
  `nMasterID` int NOT NULL,
  `nTipoID` smallint NOT NULL DEFAULT '1',
  `cMasNombre` varchar(150) NOT NULL,
  `cArtUNSPSCCodigo` varchar(8) DEFAULT NULL,
  `nCategoriaID` int DEFAULT NULL,
  `nMasEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cMasTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artmaster`
--

INSERT INTO `artmaster` (`nMasterID`, `nTipoID`, `cMasNombre`, `cArtUNSPSCCodigo`, `nCategoriaID`, `nMasEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cMasTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 'CUADERNO RAYADO 50  SURCO', NULL, 1, 1, '2021-02-15 00:32:26', 1, 'MODIFICO', '2021-02-17 02:24:29', 1),
(2, 1, 'COCACOLA 1 L RETORNABLE', NULL, 1, 1, '2021-02-15 10:39:22', 1, 'MODIFICO', '2026-02-10 23:10:16', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arttipo`
--

CREATE TABLE `arttipo` (
  `nTipoID` smallint NOT NULL,
  `cTipoNombre` varchar(50) DEFAULT NULL,
  `nTipoEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `arttipo`
--

INSERT INTO `arttipo` (`nTipoID`, `cTipoNombre`, `nTipoEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'Servicio', 1, '2021-02-14 12:22:05', 1, 'INSERTO', NULL, NULL),
(2, 'Artículo', 1, '2021-02-14 12:22:28', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `artunidadmedida`
--

CREATE TABLE `artunidadmedida` (
  `nUnidadMedidaID` smallint NOT NULL,
  `cUnidMedAbreviacion` varchar(4) NOT NULL,
  `cUnidMedNombre` varchar(50) NOT NULL,
  `nUnidMedEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cUnidMedTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `artunidadmedida`
--

INSERT INTO `artunidadmedida` (`nUnidadMedidaID`, `cUnidMedAbreviacion`, `cUnidMedNombre`, `nUnidMedEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cUnidMedTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'NIU', 'UNIDAD', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(2, 'ZZ', 'UNIDAD (SERVICIOS)', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(3, '4A', 'BOBINAS', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(4, 'BJ', 'BALDE', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(5, 'BLL', 'BARRILES', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(6, 'BG', 'BOLSA', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(7, 'BO', 'BOTELLAS', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(8, 'BX', 'CAJA', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(9, 'CT', 'CARTONES', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(10, 'CMK', 'CENTIMETRO CUADRADO ', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(11, 'CMQ', 'CENTIMETRO CUBICO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(12, 'CMT', 'CENTIMETRO LINEAL', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(13, 'CEN', 'CIENTO DE UNIDADES', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(14, 'CY', 'CILINDRO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(15, 'CJ', 'CONOS', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(16, 'DZN', 'DOCENA', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(17, 'DZP', 'DOCENA POR 10**6', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(18, 'BE', 'FARDO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(19, 'GLI', 'GALON INGLES (4,545956L)', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(20, 'NG', 'NINGUNO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(21, 'GRM', 'GRAMO', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(22, 'GRO', 'GRUESA', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(23, 'HLT', 'HECTOLITRO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(24, 'LEFT', 'HOJA', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(25, 'SET', 'JUEGO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(26, 'KGM', 'KILOGRAMO', 1, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(27, 'KTM', 'KILOMETRO', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(28, 'KWH', 'KILOVATIO HORA', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(29, 'KT', 'KIT', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(30, 'CA', 'LATAS', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(31, 'LBR', 'LIBRAS', 0, '2020-10-29 00:00:00', 1, 'INSERTO', NULL, NULL),
(32, 'LTR', 'LITRO', 1, '2020-10-29 21:18:39', 1, 'INSERTO', NULL, NULL),
(33, 'MWH', 'MEGAWATT HORA', 0, '2020-10-29 21:18:57', 1, 'INSERTO', NULL, NULL),
(34, 'METR', 'METRO', 1, '2020-10-29 21:19:09', 1, 'INSERTO', NULL, NULL),
(35, 'MTK', 'METRO CUADRADO', 1, '2020-10-29 21:19:41', NULL, 'INSERTO', NULL, NULL),
(36, 'MTQ', 'METRO CUBICO', 0, '2020-10-29 21:19:56', 1, 'INSERTO', NULL, NULL),
(37, 'MGM', 'MILIGRAMOS', 0, '2020-10-29 21:20:11', 1, 'INSERTO', NULL, NULL),
(38, 'MLT', 'MILILITRO', 0, '2020-10-29 21:20:28', 1, 'INSERTO', NULL, NULL),
(39, 'MMT', 'MILIMETRO', 0, '2020-10-29 21:20:45', 1, 'INSERTO', NULL, NULL),
(40, 'MMK', 'MILIMETRO CUADRADO', 0, '2020-10-29 21:21:02', 1, 'INSERTO', NULL, NULL),
(41, 'MMQ', 'MILIMETRO CUBICO', 0, '2020-10-29 21:21:34', 1, 'INSERTO', NULL, NULL),
(42, 'MLL', 'MILLARES', 0, '2020-10-29 21:21:50', 1, 'INSERTO', NULL, NULL),
(43, 'UM', 'MILLON DE UNIDADES', 0, '2020-10-29 21:22:11', 1, 'INSERTO', NULL, NULL),
(44, 'ONZ', 'ONZAS', 0, '2020-10-29 21:22:25', 1, 'INSERTO', NULL, NULL),
(45, 'PF', 'PALETAS', 0, '2020-10-29 21:22:39', 1, 'INSERTO', NULL, NULL),
(46, 'PK', 'PAQUETE', 1, '2020-10-29 21:22:54', 1, 'INSERTO', NULL, NULL),
(47, 'PR', 'PAR', 0, '2020-10-29 21:23:07', 1, 'INSERTO', NULL, NULL),
(48, 'FOT', 'PIES', 0, '2020-10-29 21:23:23', 1, 'INSERTO', NULL, NULL),
(49, 'FTK', 'PIES CUADRADOS', 0, '2020-10-29 21:23:42', 1, 'INSERTO', NULL, NULL),
(50, 'FTQ', 'PIES CUBICOS', 0, '2020-10-29 21:23:55', 1, 'INSERTO', NULL, NULL),
(51, 'C62', 'PIEZAS', 0, '2020-10-29 21:24:11', 1, 'INSERTO', NULL, NULL),
(52, 'PG', 'PLACAS', 0, '2020-10-29 21:24:27', 1, 'INSERTO', NULL, NULL),
(53, 'ST', 'PLIEGO', 0, '2020-10-29 21:24:42', 1, 'INSERTO', NULL, NULL),
(54, 'INH', 'PULGADAS', 0, '2020-10-29 21:24:56', 1, 'INSERTO', NULL, NULL),
(55, 'RM', 'RESMA', 0, '2020-10-29 21:25:09', 1, 'INSERTO', NULL, NULL),
(56, 'DR', 'TAMBOR', 0, '2020-10-29 21:25:22', 1, 'INSERTO', NULL, NULL),
(57, 'STN', 'TONELADA CORTA', 0, '2020-10-29 21:25:36', 1, 'INSERTO', NULL, NULL),
(58, 'LTN', 'TONELADA LARGA', 0, '2020-10-29 21:25:48', 1, 'INSERTO', NULL, NULL),
(59, 'TNE', 'TONELADAS', 0, '2020-10-29 21:26:07', 1, 'INSERTO', NULL, NULL),
(60, 'TU', 'TUBOS', 0, '2020-10-29 21:26:17', 1, 'INSERTO', NULL, NULL),
(61, 'GLL', 'US GALON (3,7843 L)', 0, '2020-10-29 21:26:39', 1, 'INSERTO', NULL, NULL),
(62, 'YRD', 'YARDA', 0, '2020-10-29 21:26:50', 1, 'INSERTO', NULL, NULL),
(63, 'YDK', 'YARDA CUADRADA', 0, '2020-10-29 21:27:05', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `nCargoID` int NOT NULL,
  `cCargoNombre` varchar(30) NOT NULL,
  `bCargoEstado` tinyint(1) NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cCargoTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`nCargoID`, `cCargoNombre`, `bCargoEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cCargoTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'GERENTE', 1, '2019-06-07 00:00:00', 1, 'MODIFICO', '2023-06-23 01:03:53', 1),
(2, 'PRACTICANTE', 1, '2019-06-07 09:00:00', 1, 'MODIFICO', '2022-04-05 12:37:25', 1),
(3, 'EMPLEADO ESTABLE', 1, '2019-06-09 17:21:24', 1, 'INSERTO', NULL, NULL),
(4, 'CONTRATO LOCADOR', 1, '2019-06-09 17:52:24', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comcomprobante`
--

CREATE TABLE `comcomprobante` (
  `nComComprobanteID` int NOT NULL,
  `nProveedorID` int DEFAULT NULL,
  `nEstablecimientoID` int DEFAULT NULL,
  `nTipoComprobanteID` smallint NOT NULL,
  `cComComNroSerie` varchar(4) NOT NULL,
  `cComComNroCorrelativo` varchar(8) NOT NULL,
  `nTipoEmisionID` smallint NOT NULL,
  `dComComFecEmision` date NOT NULL,
  `nClaseMotivo` int DEFAULT NULL,
  `nValorMotivoID` smallint DEFAULT NULL,
  `nCondicionPagoID` smallint DEFAULT NULL,
  `dComComFecVencimiento` date DEFAULT NULL,
  `nTipoCalculoIgvID` smallint NOT NULL,
  `nTipoMonedaID` smallint NOT NULL DEFAULT '1',
  `nComComImporte` decimal(18,6) NOT NULL,
  `nComComTasa` decimal(4,3) NOT NULL DEFAULT '1.000',
  `nComComEquivalente` decimal(18,6) NOT NULL,
  `cComComObservacion` varchar(150) DEFAULT NULL,
  `nComComEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cComComTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `comcomprobante`
--

INSERT INTO `comcomprobante` (`nComComprobanteID`, `nProveedorID`, `nEstablecimientoID`, `nTipoComprobanteID`, `cComComNroSerie`, `cComComNroCorrelativo`, `nTipoEmisionID`, `dComComFecEmision`, `nClaseMotivo`, `nValorMotivoID`, `nCondicionPagoID`, `dComComFecVencimiento`, `nTipoCalculoIgvID`, `nTipoMonedaID`, `nComComImporte`, `nComComTasa`, `nComComEquivalente`, `cComComObservacion`, `nComComEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cComComTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 548, 1, 1, 'F001', '00000001', 1, '2021-02-21', 1042, 1, 1, NULL, 2, 1, 53.100000, 1.000, 53.100000, 'COMPRA DE PRODUCTOS', 1, '2021-02-21 02:17:10', 1, 'INSERTO', NULL, NULL),
(2, 549, 1, 1, 'F001', '00000002', 1, '2021-02-21', 1042, 1, 1, NULL, 2, 1, 84.960000, 1.000, 84.960000, 'COMPRAS DE MERCADERIAS', 1, '2021-02-21 02:18:39', 1, 'INSERTO', NULL, NULL),
(3, 551, 1, 1, 'F001', '00000003', 1, '2021-03-01', 1042, 1, 1, NULL, 2, 1, 283.200000, 1.000, 283.200000, '', 1, '2021-03-01 19:19:56', 1, 'MODIFICO', '2023-12-25 12:21:17', 1),
(4, 548, 1, 1, 'F001', '00000004', 1, '2021-09-21', 1042, 1, 1, NULL, 2, 1, 42.480000, 1.000, 42.480000, '', 0, '2021-09-21 13:12:48', 1, 'DESACTIVO', '2023-10-01 21:21:04', 1),
(5, 546, 1, 1, 'F001', '1', 1, '2021-12-31', 1042, 1, 1, NULL, 1, 1, 12.000000, 1.000, 12.000000, '', 0, '2021-12-31 23:45:02', 1, 'DESACTIVO', '2024-06-29 00:04:30', 1),
(6, 546, 1, 1, 'F001', '5', 1, '2022-02-28', 1042, 1, 1, NULL, 1, 1, 48.000000, 1.000, 48.000000, '', 1, '2022-02-28 00:38:00', 1, 'MODIFICO', '2026-03-01 22:31:31', 1),
(7, 546, 1, 3, 'B001', '00000001', 1, '2022-02-28', 1042, 1, 2, NULL, 3, 1, 26.000000, 1.000, 26.000000, '', 1, '2026-03-01 22:33:39', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comcomprobantelinea`
--

CREATE TABLE `comcomprobantelinea` (
  `nComComprobanteID` int NOT NULL,
  `nComComLineItem` smallint NOT NULL,
  `nMasPresentacionID` int DEFAULT NULL,
  `nMasterID` int DEFAULT NULL,
  `nTipoID` smallint NOT NULL,
  `nComComLinePrecio` decimal(12,6) NOT NULL,
  `nComComLineCantidad` decimal(12,4) NOT NULL,
  `nComComLinePeso` decimal(10,2) DEFAULT NULL,
  `nComComLineImporte` decimal(18,6) NOT NULL,
  `nComComLineIGV` decimal(12,6) DEFAULT NULL,
  `nComComLinePorcentajeIGV` decimal(5,2) DEFAULT NULL,
  `nComComLineISC` decimal(12,6) DEFAULT NULL,
  `nComComLinePorcentajeISC` decimal(5,2) DEFAULT NULL,
  `nComComLineTotal` decimal(18,6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `comcomprobantelinea`
--

INSERT INTO `comcomprobantelinea` (`nComComprobanteID`, `nComComLineItem`, `nMasPresentacionID`, `nMasterID`, `nTipoID`, `nComComLinePrecio`, `nComComLineCantidad`, `nComComLinePeso`, `nComComLineImporte`, `nComComLineIGV`, `nComComLinePorcentajeIGV`, `nComComLineISC`, `nComComLinePorcentajeISC`, `nComComLineTotal`) VALUES
(1, 1, 1, 1, 1, 1.000000, 21.0000, NULL, 21.000000, 3.780000, 18.00, NULL, NULL, 24.780000),
(1, 2, 2, 1, 1, 12.000000, 2.0000, NULL, 24.000000, 4.320000, 18.00, NULL, NULL, 28.320000),
(2, 1, 3, 2, 1, 12.000000, 2.0000, NULL, 24.000000, 4.320000, 18.00, NULL, NULL, 28.320000),
(2, 2, 4, 2, 1, 24.000000, 2.0000, NULL, 48.000000, 8.640000, 18.00, NULL, NULL, 56.640000),
(3, 1, 3, 2, 1, 120.000000, 2.0000, NULL, 240.000000, 43.200000, 18.00, NULL, NULL, 283.200000),
(4, 1, 4, 2, 1, 12.000000, 1.0000, NULL, 12.000000, 2.160000, 18.00, NULL, NULL, 14.160000),
(4, 2, 3, 2, 1, 12.000000, 2.0000, NULL, 24.000000, 4.320000, 18.00, NULL, NULL, 28.320000),
(5, 1, 3, 2, 1, 12.000000, 1.0000, NULL, 12.000000, 1.830508, 18.00, NULL, NULL, 10.169492),
(6, 1, 2, 1, 1, 12.000000, 2.0000, NULL, 24.000000, 3.661017, 18.00, NULL, NULL, 20.338983),
(6, 2, 3, 2, 1, 12.000000, 2.0000, NULL, 24.000000, 3.661017, 18.00, NULL, NULL, 20.338983),
(7, 1, 4, 2, 1, 13.000000, 2.0000, NULL, 26.000000, 0.000000, 18.00, NULL, NULL, 26.000000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `constante`
--

CREATE TABLE `constante` (
  `nConCodigo` int NOT NULL,
  `nConValor` int NOT NULL,
  `cConAbreviacion` varchar(20) DEFAULT NULL,
  `cConDescripcion` varchar(200) NOT NULL,
  `nConEstado` smallint NOT NULL,
  `dConFecRegistro` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `constante`
--

INSERT INTO `constante` (`nConCodigo`, `nConValor`, `cConAbreviacion`, `cConDescripcion`, `nConEstado`, `dConFecRegistro`) VALUES
(0, 1015, 'TA', 'TIPO DE ACTIVIDAD', 1, '2020-10-26 00:00:00'),
(0, 1070, NULL, 'TIPO INFRACCION', 1, '2019-12-07 00:00:00'),
(0, 1071, NULL, 'CATEGORIA VEHICULO', 1, '2019-12-07 00:00:00'),
(0, 1072, NULL, 'TIPO TRANSPORTE', 1, '2019-12-07 00:00:00'),
(0, 1073, NULL, 'TIPO AUTORIDAD', 1, '2019-12-07 00:00:00'),
(1001, 0, 'SP', 'SEXO PERSONA', 1, '2019-04-27 19:30:18'),
(1001, 1, 'M', 'Masculino', 1, '2019-04-27 19:30:18'),
(1001, 2, 'F', 'Femenino', 1, '2019-04-27 19:30:18'),
(1002, 0, 'ECPN', 'ESTADO CIVIL PERSONA NATURAL', 1, '2019-04-27 19:15:18'),
(1002, 1, 'S', 'Soltero(a)', 1, '2019-04-27 19:15:18'),
(1002, 2, 'C', 'Casado(a)', 1, '2019-04-27 19:15:18'),
(1002, 3, 'V', 'Viudo(a)', 1, '2019-04-27 19:15:18'),
(1002, 4, 'D', 'Divorciado(a)', 1, '2019-04-27 19:15:18'),
(1002, 5, 'CV', 'Conviviente', 1, '2019-04-27 19:15:18'),
(1013, 0, '', 'TIPO DOCUMENTO NATURAL-JURIDICA', 1, NULL),
(1013, 11, '6', 'RUC - REG.UNICO DE CONTRIBUYENTES', 1, NULL),
(1013, 18, '0', 'DOC.TRIB.NO.DOM.SIN.RUC', 1, NULL),
(1013, 19, '', 'DOC .PROVISIONAL DE IDENTIDAD', 1, NULL),
(1013, 20, '', 'AUTOGENERADO', 1, NULL),
(1013, 21, '', 'BOLETA MILITAR', 1, NULL),
(1013, 22, '4', 'CARNET DE EXTRANGERIA', 1, NULL),
(1013, 23, '', 'CARNET FFAA', 1, NULL),
(1013, 24, '', 'CARNET FFPP', 1, NULL),
(1013, 25, '1', 'DNI - DOC.NACIONAL DE IDENTIDAD', 1, NULL),
(1013, 26, '', 'LIBRETA MILITAR', 1, NULL),
(1013, 27, '', 'PARTIDA DE NACIMIENTO', 1, NULL),
(1013, 28, '7', 'PASAPORTE', 1, NULL),
(1013, 29, '', 'CODIGO CARNET COLEGIADO', 1, NULL),
(1013, 30, '', 'CARNET DISCAMEC', 1, NULL),
(1013, 31, '', 'LICENCIA ARMA', 1, NULL),
(1013, 32, '', 'CARNET VIGILANTE', 1, NULL),
(1013, 33, '', 'LICENCIA DE CONDUCIR', 1, NULL),
(1013, 34, '', 'POLIZA SCTR', 1, NULL),
(1013, 35, 'A', 'A:CED.DIPLOMATICA DE IDENTIDAD', 1, NULL),
(1013, 36, 'B', 'B:DOC.IDENT.PAIS.RESIDENCIA-NO.D', 1, NULL),
(1015, 0, 'TA', ' TIPO DE ACTIVIDAD', 1, '2020-10-26 00:00:00'),
(1015, 7, 'PROVE', 'PROVEEDOR', 1, '2020-10-26 00:00:00'),
(1015, 13, 'EMP', 'EMPLEADO', 1, '2020-10-26 00:00:00'),
(1015, 16, 'CLI', 'CLIENTE', 1, '2020-10-26 00:00:00'),
(1030, 0, NULL, 'TABLA TIPO CONTRIBUYENTE (para el campo nPerJurTipo en PerJuridica)', 1, '2019-05-05 21:18:46'),
(1030, 1, NULL, 'PERSONA NATURAL SIN NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 2, NULL, 'PERSONA NATURAL CON NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 3, NULL, 'SOCIEDAD CONYUGAL SIN NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 4, NULL, 'SOCIEDAD CONYUGAL CON NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 5, NULL, 'SUCESION INDIVISA SIN NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 6, NULL, 'SUCESION INDIVISA CON NEGOCIO', 1, '2019-05-05 21:18:46'),
(1030, 7, NULL, 'EMPRESA INDIVIDUAL DE RESP. LTDA', 1, '2019-05-05 21:18:46'),
(1030, 8, NULL, 'SOCIEDAD CIVIL', 1, '2019-05-05 21:18:46'),
(1030, 9, NULL, 'SOCIEDAD IRREGULAR', 1, '2019-05-05 21:18:46'),
(1030, 10, NULL, 'ASOCIACION EN PARTICIPACION', 1, '2019-05-05 21:18:46'),
(1030, 11, NULL, 'ASOCIACION', 1, '2019-05-05 21:18:46'),
(1030, 12, NULL, 'FUNDACION', 1, '2019-05-05 21:18:46'),
(1030, 13, NULL, 'SOCIEDAD EN COMANDITA SIMPLE', 1, '2019-05-05 21:18:46'),
(1030, 14, NULL, 'SOCIEDAD COLECTIVA', 1, '2019-05-05 21:18:46'),
(1030, 15, NULL, 'INSTITUCIONES PUBLICAS', 1, '2019-05-05 21:18:46'),
(1030, 16, NULL, 'INSTITUCIONES RELIGIOSAS', 1, '2019-05-05 21:18:46'),
(1030, 17, NULL, 'SOCIEDAD DE BENEFICIENCIA', 1, '2019-05-05 21:18:46'),
(1030, 18, NULL, 'ENTIDADES DE AUXILIO MUTUO', 1, '2019-05-05 21:18:46'),
(1030, 19, NULL, 'UNIVERS. CENTROS EDUCAT. Y CULT.', 1, '2019-05-05 21:18:46'),
(1030, 20, NULL, 'GOBIERNO REGIONAL, LOCAL', 1, '2019-05-05 21:18:46'),
(1030, 21, NULL, 'GOBIERNO CENTRAL', 1, '2019-05-05 21:18:46'),
(1030, 22, NULL, 'COMUNIDAD LABORAL', 1, '2019-05-05 21:18:46'),
(1030, 23, NULL, 'COMUNIDAD CAMPESINA,NATIVA,COMUNAL', 1, '2019-05-05 21:18:46'),
(1030, 24, NULL, 'COOPERATIVAS, SAIS, CAPS', 1, '2019-05-05 21:18:46'),
(1030, 25, NULL, 'EMPRESA DE PROPIEDAD SOCIAL', 1, '2019-05-05 21:18:46'),
(1030, 26, NULL, 'SOCIEDAD ANONIMA', 1, '2019-05-05 21:18:46'),
(1030, 27, NULL, 'SOCIEDAD EN COMANDITA POR ACCIONES', 1, '2019-05-05 21:18:46'),
(1030, 28, NULL, 'SOC.COM.RESPONS. LTDA', 1, '2019-05-05 21:18:46'),
(1030, 29, NULL, 'SUC,AG.EMP.EXTRANJ,EST.PERM NO DOM.', 1, '2019-05-05 21:18:46'),
(1030, 30, NULL, 'EMPRESA DE DERECHO PUBLICO', 1, '2019-05-05 21:18:46'),
(1030, 31, NULL, 'EMPRESA ESTATAL DE DERECHO PRIVADO', 1, '2019-05-05 21:18:46'),
(1030, 32, NULL, 'EMPRESA DE ECONOMIA MIXTA', 1, '2019-05-05 21:18:46'),
(1030, 33, NULL, 'ACCIONARIADO DEL ESTADO', 1, '2019-05-05 21:18:46'),
(1030, 34, NULL, 'MISIONES DIPLOMATICAS Y ORG. INTER.', 1, '2019-05-05 21:18:46'),
(1030, 35, NULL, 'JUNTA DE PROPIETARIOS', 1, '2019-05-05 21:18:46'),
(1030, 36, NULL, 'OF.REPRESENTACION DE NO DOMICILIADO', 1, '2019-05-05 21:18:46'),
(1030, 37, NULL, 'FONDOS MUTUOS DE INVERSION', 1, '2019-05-05 21:18:46'),
(1030, 38, NULL, 'SOCIEDAD ANONIMA ABIERTA', 1, '2019-05-05 21:18:46'),
(1030, 39, NULL, 'SOCIEDAD ANONIMA CERRADA', 1, '2019-05-05 21:18:46'),
(1030, 40, NULL, 'CONTRATOS COLABORACION EMPRESARIAL', 1, '2019-05-05 21:18:46'),
(1030, 41, NULL, 'ENT.INST.COOPERAC.TECNICA - ENIEX', 1, '2019-05-05 21:18:46'),
(1030, 42, NULL, 'COMUNIDAD DE BIENES', 1, '2019-05-05 21:18:46'),
(1030, 43, NULL, 'SOCIEDAD MINERA DE RESP.LIMITADA', 1, '2019-05-05 21:18:46'),
(1030, 44, NULL, 'ASOC. FUNDAC. Y COMITE NO INSCRITOS', 1, '2019-05-05 21:18:46'),
(1030, 45, NULL, 'PARTIDOS,MOVIM, ALIANZAS POLITICAS', 1, '2019-05-05 21:18:46'),
(1030, 46, NULL, 'ASOC. DE HECHO DE PROFESIONALES', 1, '2019-05-05 21:18:46'),
(1030, 47, NULL, 'CAFAES Y SUBCAFAES', 1, '2019-05-05 21:18:46'),
(1030, 48, NULL, 'SINDICATOS Y FEDERACIONES', 1, '2019-05-05 21:18:46'),
(1030, 49, NULL, 'COLEGIOS PROFESIONALES', 1, '2019-05-05 21:18:46'),
(1030, 50, NULL, 'COMITES INSCRITOS', 1, '2019-05-05 21:18:46'),
(1030, 51, NULL, 'ORGANIZACIONES SOCIALES DE BASE', 1, '2019-05-05 21:18:46'),
(1031, 0, 'T.E.C', 'TABLA ESTADO CONTRIBUYENTE (para el campo nPerJurEstado en PerJuridica)', 1, '2019-05-05 21:19:24'),
(1031, 1, '', 'ACTIVO', 1, '2019-05-05 21:19:24'),
(1031, 2, '', 'ANUL.PROVI.-ACTO ILI', 1, '2019-05-05 21:19:24'),
(1031, 3, '', 'ANULACION - ACTO ILI', 1, '2019-05-05 21:19:24'),
(1031, 4, '', 'ANUL.PROVI.-ACTO ILI', 1, '2019-05-05 21:19:24'),
(1031, 5, '', 'BAJA DE OFICIO', 1, '2019-05-05 21:19:24'),
(1031, 6, '', 'BAJA DEFINITIVA', 1, '2019-05-05 21:19:24'),
(1031, 7, '', 'BAJA MULT.INSCR. Y O', 1, '2019-05-05 21:19:24'),
(1031, 8, '', 'ABAJA PROV. POR OFICI', 1, '2019-05-05 21:19:24'),
(1031, 9, '', 'BAJA PROVISIONAL', 1, '2019-05-05 21:19:24'),
(1031, 10, '', 'INHABILITADO-VENT.UN', 1, '2019-05-05 21:19:24'),
(1031, 11, '', 'NUM. INTERNO IDENTIF', 1, '2019-05-05 21:19:24'),
(1031, 12, '', 'OTROS OBLIGADOS', 1, '2019-05-05 21:19:24'),
(1031, 13, '', 'SUSPENSION TEMPORAL', 1, '2019-05-05 21:19:24'),
(1039, 0, 'T.S.R', 'TIPO DE SOLICITUD y RECEPCION', 1, NULL),
(1039, 1, '', 'Artículos Almacenables', 1, NULL),
(1039, 2, '', 'Categoría de Servicios', 1, NULL),
(1039, 3, '', 'Categoría de Activo Fijo', 1, NULL),
(1039, 4, '', 'Categoría no Almacenables', 1, NULL),
(1040, 0, 'T.T.M', 'TIPO DE MONEDA)', 1, NULL),
(1040, 1, 'PEN', 'Soles', 1, NULL),
(1040, 2, 'USD', 'Dolares', 1, NULL),
(1040, 3, '', 'Euros', 0, NULL),
(1041, 0, 'T.C.P', 'CONDICION DE PAGO', 1, NULL),
(1041, 1, NULL, 'Al contado', 1, NULL),
(1041, 2, NULL, 'Al credito', 1, NULL),
(1041, 15, NULL, 'En 15 días', 1, NULL),
(1041, 30, NULL, 'En 30 días', 1, NULL),
(1041, 45, NULL, 'En 45 días', 1, NULL),
(1041, 60, NULL, 'En 60 días', 1, NULL),
(1041, 90, NULL, 'En 90 días', 1, NULL),
(1042, 0, NULL, 'TIPO FINALIDAD', 1, '2020-11-06 07:24:33'),
(1042, 1, NULL, 'Mercaderia', 1, NULL),
(1042, 2, NULL, 'Mat. Aux y Suministros', 1, NULL),
(1042, 3, NULL, 'Materias Primas', 1, NULL),
(1042, 4, NULL, 'Envases y Embalajes', 1, NULL),
(1042, 5, NULL, 'Existencias por Recibir', 1, '2020-11-06 00:00:00'),
(1042, 6, NULL, 'Mercadería en Consignación', 1, '2020-11-06 03:32:38'),
(1043, 0, 'T.T.D', 'TIPOS DE DOCUMENTOS', 1, NULL),
(1043, 1, '01', 'Factura', 1, NULL),
(1043, 2, '02', 'Recibo por Honorarios', 1, NULL),
(1043, 3, '03', 'Boleta de Venta', 1, NULL),
(1043, 4, '', 'Liquidación de compra', 1, NULL),
(1043, 5, '05', 'Bol. de comp. de aviación com', 1, NULL),
(1043, 6, '', 'Serv de transp de carga aérea', 1, NULL),
(1043, 7, '07', 'Nota de crédito', 1, NULL),
(1043, 8, '08', 'Nota de débito', 1, NULL),
(1043, 9, '09', 'Guía de remisión - Remitente', 1, NULL),
(1043, 10, '', 'Recibo por Arrendamiento', 1, NULL),
(1043, 11, '', 'Póliza em.Bolsas de Valores', 1, NULL),
(1043, 12, '12', 'Ticket o cinta EMR', 1, NULL),
(1043, 13, '13', 'Doc. instituciones financieras', 1, NULL),
(1043, 14, '14', 'Recibo por servicios públicos', 1, NULL),
(1043, 15, '', 'Bol de emp. transp. Púb. Urb.', 1, NULL),
(1043, 16, '16', 'Boleto de viaje', 1, NULL),
(1043, 17, '', 'Doc. de la Iglesia Católica', 1, NULL),
(1043, 18, '18', 'Doc. emitido por las AFPs', 1, NULL),
(1043, 19, '', 'Boleto espectáculos públicos', 1, NULL),
(1043, 20, '20', 'Comprobante de Retención', 1, NULL),
(1043, 21, '', 'Serv de transp de carga marít.', 1, NULL),
(1043, 22, '', 'Comp. por Oper. No Habituales', 1, NULL),
(1043, 23, '', 'Pólizas de Adjudicación', 1, NULL),
(1043, 24, '', 'Certif.e pago de regalías', 1, NULL),
(1043, 25, '', 'Documento de Atribución', 1, NULL),
(1043, 26, '', 'Tarifa por Uso de Agua Superf.', 1, NULL),
(1043, 27, '', 'SCTR', 1, NULL),
(1043, 28, '', 'Tarifa Unif. de Uso de Aerop.', 1, NULL),
(1043, 29, '', 'Doc. emitidos por la COFOPRI', 1, NULL),
(1043, 30, '', 'Doc. Em. emp. Desemp. rol adq.', 1, NULL),
(1043, 31, '31', 'Guía de Rem. - Transportista', 1, NULL),
(1043, 32, '', 'Doc. emitidos emp recaudadoras', 1, NULL),
(1043, 34, '', 'Documento del Operador', 1, NULL),
(1043, 35, '', 'Documento del Partícipe', 1, NULL),
(1043, 36, '', 'Recibo de Distrib.Gas Natural', 1, NULL),
(1043, 37, '', 'Doc. emitan los concesionarios', 1, NULL),
(1043, 40, '', 'Constancia de Depósito - IVAP', 1, NULL),
(1043, 41, '41', 'Comp. de Percepción - Venta Interna.', 1, NULL),
(1043, 50, '', 'DUA - Imp. definitiva', 1, NULL),
(1043, 52, '', 'Desp. Simp - Imp. Simplificada', 1, NULL),
(1043, 53, '', 'Declaración de Mens. o Courier', 1, NULL),
(1043, 54, '', 'Liquidación de Cobranza', 1, NULL),
(1043, 55, '', 'BVME para transp. Ferroviario', 1, NULL),
(1043, 56, '', 'Comprobante de pago SEAE', 1, NULL),
(1043, 87, '', 'Nota de Crédito Especial', 1, NULL),
(1043, 88, '', 'Nota de Débito Especial', 1, NULL),
(1043, 91, '91', 'Comprobante de No Domiciliado', 1, NULL),
(1043, 96, '', 'Exceso de crédito fiscal', 1, NULL),
(1043, 97, '97', 'Nota de Crédito - No Domiciliado', 1, NULL),
(1043, 98, '98', 'Nota de Débito - No Domiciliado', 1, NULL),
(1043, 99, '', 'Otros - Consol de Bol de Venta', 1, NULL),
(1043, 100, '00', 'Otros', 1, NULL),
(1043, 101, '', 'Recibo de Ingreso', 1, NULL),
(1043, 102, '07', 'Nota de Crédito Factura', 1, NULL),
(1043, 103, '07', 'Nota de Crédito Boleta de Venta', 1, NULL),
(1059, 0, 'TIPO.OPE', 'SUNAT:TIPO OPERACION', 1, NULL),
(1059, 1, '0101', '01:Venta lnterna', 1, NULL),
(1059, 2, '0102', '02:Exportación', 1, NULL),
(1059, 3, '0103', '03:No Domiciliados', 1, NULL),
(1059, 4, '0104', '04:Venta Interna – Anticipos', 1, NULL),
(1059, 5, '0105', '05:Venta Itinerante', 1, NULL),
(1059, 6, '0106', '06:Factura Guía', 1, NULL),
(1059, 7, '0107', '07:Venta Arroz Pilado', 1, NULL),
(1059, 8, '0108', '08:Factura - Comprobante de Percepción', 1, NULL),
(1068, 0, NULL, 'TIPO DE BENEFICIARIOS', 1, NULL),
(1068, 1, 'PUE', 'PUEBLO', 1, NULL),
(1068, 2, 'AH', 'AA.HH', 1, NULL),
(1068, 3, 'PEN', 'PENSIONISTA', 1, NULL),
(1068, 4, 'ANEX', 'ANEXOS', 1, NULL),
(1068, 5, 'GRAJ', 'GRANJA', 1, NULL),
(1068, 6, 'CS', 'CASO SOCIAL', 1, NULL),
(1068, 7, 'ESS', 'ESSALUD', 1, NULL),
(1068, 8, 'JURS', 'JURISDICCIÓN', 1, NULL),
(1068, 9, 'COM', 'COMERCIAL', 1, NULL),
(1069, 0, NULL, 'TIPO DE SERVICIOS PUBLICOS', 1, NULL),
(1069, 1, 'AG', 'AGUA', 1, NULL),
(1069, 2, 'ALC', 'ALCANTARILLADO', 1, NULL),
(1069, 3, 'BP', 'BAJA POLICIA', 1, NULL),
(1069, 4, 'AREV', 'AREAS VERDES', 1, NULL),
(1069, 5, 'LIMP', 'LIMPIEZA PÚBLICA', 1, NULL),
(1070, 0, NULL, 'TIPO INFRACCION', 1, NULL),
(1070, 1, 'P', 'PAPELETA', 1, '2019-12-07 19:17:16'),
(1070, 2, 'AS', 'ACTA DE SANCIÓN', 1, '2019-12-07 23:12:18'),
(1071, 0, NULL, 'CATEGORIA VEHICULO', 1, NULL),
(1071, 1, 'VMEN', 'VEHÍCULO MENOR', 1, '2025-02-21 13:31:24'),
(1071, 2, 'VMAY', 'VEHÍCULO MAYOR', 1, '2019-12-07 19:18:51'),
(1072, 0, NULL, 'TIPO TRANSPORTE', 1, '2019-12-07 00:00:00'),
(1072, 1, 'PUBL', 'PUBLICO', 1, '2019-12-07 23:13:10'),
(1072, 2, 'PRIV', 'PRIVADO', 1, '2019-12-07 19:19:36'),
(1073, 1, 'INSP', 'INSPECTOR', 1, '2019-12-07 23:13:29'),
(1073, 2, 'OFI.PNP', 'OFICIAL PNP', 1, '2019-12-07 23:04:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `establecimiento`
--

CREATE TABLE `establecimiento` (
  `nEstablecimientoID` int NOT NULL,
  `nEstTipo` smallint NOT NULL,
  `cEstKeyCode` varchar(15) NOT NULL,
  `cEstNombre` varchar(50) NOT NULL,
  `cEstDescripcion` varchar(150) DEFAULT NULL,
  `nEstEstado` smallint NOT NULL DEFAULT '1',
  `nUsuCodigoRegister` int NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `cEstTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `establecimiento`
--

INSERT INTO `establecimiento` (`nEstablecimientoID`, `nEstTipo`, `cEstKeyCode`, `cEstNombre`, `cEstDescripcion`, `nEstEstado`, `nUsuCodigoRegister`, `dUsuFechaRegister`, `cEstTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, '0101', '0101 - LOCAL PRINCIPAL ', 'AV ANTENOR ORREGO MZ L 25 TRUPAL', 1, 1, '2021-02-10 14:53:57', 'INSERTO', NULL, NULL),
(2, 1, '0102', '0102 - TIENDA MARI', 'CALLE LIMA 501', 0, 1, '2021-02-18 15:19:04', 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagina`
--

CREATE TABLE `pagina` (
  `nPaginaID` int NOT NULL,
  `cPagNombre` varchar(30) NOT NULL,
  `cPagUrl` varchar(45) NOT NULL,
  `cPagDescripcion` varchar(100) DEFAULT NULL,
  `nPagPadre` int NOT NULL,
  `bPagEstado` bit(1) NOT NULL DEFAULT b'1',
  `nPagOrden` smallint NOT NULL,
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cPagTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `pagina`
--

INSERT INTO `pagina` (`nPaginaID`, `cPagNombre`, `cPagUrl`, `cPagDescripcion`, `nPagPadre`, `bPagEstado`, `nPagOrden`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cPagTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'Comercial y Venta', '#', 'Comercial y Venta', 0, b'1', 1, '2018-06-28 18:35:49', 1, 'MODIFICO', '2019-04-30 00:34:36', 1),
(2, 'Gestion  de Venta', '#', 'Aula Virtual', 1, b'1', 1, '2018-06-28 18:35:49', 1, 'MODIFICO', '2025-09-15 10:56:17', 1),
(3, 'Cliente Juridico', 'venta/cliente/juridico', '', 2, b'1', 2, '2018-06-28 18:35:49', 1, 'ACTIVO', '2023-06-15 02:06:26', 1),
(4, 'Serie', 'venta/serie', '', 2, b'1', 3, '2018-06-28 18:35:49', 1, 'MODIFICO', '2020-11-18 18:40:42', 1),
(5, 'Cliente Natural', 'venta/cliente/natural', '', 2, b'1', 1, '2018-06-28 18:35:49', 1, 'MODIFICO', '2022-06-29 19:02:24', 1),
(6, 'Panel Administración', '#', 'Panel para administración de usuarios', 0, b'1', 3, '2018-06-28 18:35:49', 1, 'MODIFICO', '2018-07-15 15:13:15', 1),
(7, 'Seguridad', '#', 'Administración de paginas', 6, b'1', 1, '2018-06-28 18:35:49', 1, 'MODIFICO', '2018-07-08 19:38:58', 1),
(8, 'Usuario', 'seguridad/usuario', '', 7, b'1', 2, '2018-06-28 18:35:49', 1, 'MODIFICO', '2019-04-27 14:06:59', 1),
(9, 'Pagina', 'seguridad/pagina', '', 7, b'1', 1, '2018-06-28 18:35:49', 1, 'MODIFICO', '2019-04-27 14:06:49', 1),
(10, 'Comprobante', 'venta/comprobante', '', 2, b'1', 4, '2018-06-30 12:32:35', 1, 'MODIFICO', '2020-11-19 19:32:58', 1),
(11, 'Reporte0', 'venta/reporte/Reporte0', '', 2, b'0', 5, '2018-07-01 17:12:39', 1, 'DESACTIVO', '2023-06-03 01:32:36', 1),
(12, 'Recursos Humanos', '#', 'Modulo recursos humanos', 0, b'1', 2, '2018-07-15 15:12:48', 1, 'MODIFICO', '2019-04-27 14:03:45', 1),
(13, 'Gestión Personal', '#', 'Módulo de Personal', 12, b'1', 1, '2018-07-15 15:14:57', 1, 'MODIFICO', '2019-04-27 14:04:19', 1),
(14, 'Area', 'persona/area', '', 13, b'1', 1, '2018-07-15 15:15:40', 1, 'MODIFICO', '2023-04-19 00:14:16', 1),
(15, 'Datos personal', 'persona/datospersonal', '', 13, b'1', 3, '2018-07-15 15:19:01', 1, 'MODIFICO', '2019-05-02 22:48:27', 1),
(16, 'Cargo', 'persona/cargo', '', 13, b'1', 2, '2018-07-15 15:24:44', 1, 'ACTIVO', '2023-04-19 00:14:32', 1),
(17, 'Reportes1', 'venta/reporte/Reporte1', 'Pagina para consulta del cliente', 2, b'0', 6, '2018-08-12 23:32:43', 1, 'DESACTIVO', '2020-10-22 23:34:45', 1),
(18, 'Contrato', 'persona/contrato', 'permite registrar los contratos del personal', 13, b'1', 4, '2019-04-28 23:41:27', 1, 'MODIFICO', '2019-05-02 22:48:34', 1),
(19, 'Reporte 2', 'venta/reporte/Reporte2', '', 2, b'0', 7, '2019-05-29 22:38:43', 1, 'DESACTIVO', '2020-10-22 23:34:48', 1),
(20, 'Anular pagos', 'venta/pago/anular', '', 2, b'1', 5, '2019-06-05 00:58:26', 1, 'MODIFICO', '2019-06-05 00:58:49', 1),
(21, 'Gestión de Compras', '#', '', 1, b'1', 2, '2019-08-12 23:04:03', 1, 'MODIFICO', '2020-11-19 19:33:45', 1),
(22, 'Proveedor', 'compra/proveedor', '', 21, b'1', 1, '2019-08-12 23:04:24', 1, 'MODIFICO', '2020-10-26 21:02:44', 1),
(23, 'Artículo', 'compra/articulo', '', 21, b'1', 2, '2019-08-12 23:04:51', 1, 'MODIFICO', '2020-10-26 22:13:57', 1),
(24, 'Comprobante', 'compra/comprobante', '', 21, b'1', 3, '2019-08-12 23:05:31', 1, 'MODIFICO', '2020-11-04 01:06:00', 1),
(25, 'Reporte2', 'compra/reporte/Reporte2', '', 21, b'0', 4, '2019-08-12 23:05:53', 1, 'DESACTIVO', '2020-10-22 23:37:23', 1),
(26, 'Reportes3', 'compra/reporte/reporte3', '', 21, b'0', 5, '2019-08-12 23:06:28', 1, 'DESACTIVO', '2020-10-22 23:37:20', 1),
(27, 'Reporte3', 'venta/reporte/Reporte3', '', 2, b'0', 9, '2019-10-20 01:07:22', 1, 'DESACTIVO', '2020-10-22 23:34:53', 1),
(28, 'Constante', 'seguridad/constante', 'Gestor de tablas', 7, b'1', 3, '2019-10-20 19:27:07', 1, 'MODIFICO', '2021-12-26 09:52:33', 1),
(29, 'Reportes4', 'compra/reporte/reporte4', '', 21, b'0', 6, '2019-10-20 19:34:40', 1, 'DESACTIVO', '2020-10-22 23:37:17', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `percontrato`
--

CREATE TABLE `percontrato` (
  `nPerContratoID` int NOT NULL,
  `nPersonaID` int NOT NULL,
  `nAreaID` int NOT NULL,
  `nCargoID` int NOT NULL,
  `dPerConFecIngreso` date NOT NULL,
  `dPerConFecTermino` date DEFAULT NULL,
  `nPerConEstado` smallint NOT NULL,
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cPerConTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `percontrato`
--

INSERT INTO `percontrato` (`nPerContratoID`, `nPersonaID`, `nAreaID`, `nCargoID`, `dPerConFecIngreso`, `dPerConFecTermino`, `nPerConEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cPerConTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 2, 1, '2019-06-07', '2024-03-16', 0, '2019-06-07 08:00:00', 1, 'DESACTIVO', '2024-03-16 23:48:33', 1),
(2, 2, 2, 3, '2019-06-07', '2020-06-09', 1, '2019-06-09 17:25:28', 1, 'MODIFICO', '2019-06-09 17:26:59', 1),
(3, 3, 3, 4, '2019-06-07', '2020-06-07', 1, '2019-06-09 17:54:10', 1, 'INSERTO', NULL, NULL),
(4, 4, 4, 4, '2019-06-07', '2020-07-31', 1, '2019-06-09 18:28:22', 1, 'INSERTO', NULL, NULL),
(5, 5, 5, 3, '2019-06-07', '2020-07-31', 1, '2019-06-09 18:38:38', 1, 'INSERTO', NULL, NULL),
(6, 6, 6, 3, '2019-06-07', '2020-07-31', 1, '2019-06-09 18:44:31', 1, 'INSERTO', NULL, NULL),
(7, 7, 7, 3, '2019-06-07', '2020-07-31', 1, '2019-06-09 18:51:47', 1, 'MODIFICO', '2019-06-09 18:52:36', 1),
(8, 539, 1, 1, '2019-08-18', '2019-12-26', 1, '2019-08-18 02:00:54', 1, 'INSERTO', NULL, NULL),
(9, 1, 1, 1, '2024-01-01', '2024-12-12', 1, '2024-03-16 23:49:24', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perjuridica`
--

CREATE TABLE `perjuridica` (
  `nPerJuridicaID` int NOT NULL,
  `nRepresentanteID` int DEFAULT NULL,
  `nPerJurTipo` smallint DEFAULT NULL,
  `nPerJurEstado` smallint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `perjuridica`
--

INSERT INTO `perjuridica` (`nPerJuridicaID`, `nRepresentanteID`, `nPerJurTipo`, `nPerJurEstado`) VALUES
(94, NULL, 15, 1),
(166, NULL, 26, 1),
(192, NULL, 11, 1),
(248, NULL, 11, 1),
(304, NULL, 19, 1),
(389, NULL, 45, 1),
(430, NULL, 17, 1),
(469, NULL, 39, 1),
(541, NULL, 1, 1),
(546, NULL, 39, 1),
(547, NULL, 28, 1),
(548, NULL, 39, 1),
(549, NULL, 26, 1),
(550, NULL, 36, 1),
(551, NULL, 7, 13),
(552, NULL, 39, 5),
(553, NULL, 1, 1),
(554, NULL, 7, 5),
(555, NULL, 1, 1),
(556, NULL, 1, 1),
(557, NULL, 1, 1),
(559, NULL, 26, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `nUsuarioID` int NOT NULL,
  `nPaginaID` int NOT NULL,
  `dPermFecRegistro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`nUsuarioID`, `nPaginaID`, `dPermFecRegistro`) VALUES
(1, 1, '2023-12-16 09:10:30'),
(1, 2, '2023-12-16 09:10:30'),
(1, 3, '2023-12-16 09:10:30'),
(1, 4, '2023-12-16 09:10:30'),
(1, 5, '2023-12-16 09:10:30'),
(1, 6, '2023-12-16 09:10:30'),
(1, 7, '2023-12-16 09:10:30'),
(1, 8, '2023-12-16 09:10:30'),
(1, 9, '2023-12-16 09:10:30'),
(1, 10, '2023-12-16 09:10:30'),
(1, 12, '2023-12-16 09:10:30'),
(1, 13, '2023-12-16 09:10:30'),
(1, 14, '2023-12-16 09:10:30'),
(1, 15, '2023-12-16 09:10:30'),
(1, 16, '2023-12-16 09:10:30'),
(1, 18, '2023-12-16 09:10:30'),
(1, 21, '2023-12-16 09:10:30'),
(1, 22, '2023-12-16 09:10:30'),
(1, 23, '2023-12-16 09:10:30'),
(1, 24, '2023-12-16 09:10:30'),
(1, 28, '2023-12-16 09:10:30'),
(3, 1, '2021-04-10 16:16:21'),
(3, 2, '2021-04-10 16:16:21'),
(3, 3, '2021-04-10 16:16:21'),
(3, 4, '2021-04-10 16:16:21'),
(3, 5, '2021-04-10 16:16:21'),
(4, 1, '2019-06-09 18:24:50'),
(4, 2, '2019-06-09 18:24:50'),
(4, 3, '2019-06-09 18:24:50'),
(4, 4, '2019-06-09 18:24:50'),
(4, 5, '2019-06-09 18:24:50'),
(4, 11, '2019-06-09 18:24:50'),
(4, 17, '2019-06-09 18:24:50'),
(5, 1, '2019-06-09 18:32:15'),
(5, 2, '2019-06-09 18:32:15'),
(5, 3, '2019-06-09 18:32:15'),
(5, 4, '2019-06-09 18:32:15'),
(5, 5, '2019-06-09 18:32:15'),
(5, 11, '2019-06-09 18:32:15'),
(5, 17, '2019-06-09 18:32:15'),
(6, 1, '2019-06-09 18:42:43'),
(6, 2, '2019-06-09 18:42:43'),
(6, 3, '2019-06-09 18:42:43'),
(6, 4, '2019-06-09 18:42:43'),
(6, 5, '2019-06-09 18:42:43'),
(6, 11, '2019-06-09 18:42:43'),
(6, 17, '2019-06-09 18:42:43'),
(7, 1, '2019-06-09 18:53:32'),
(7, 2, '2019-06-09 18:53:32'),
(7, 10, '2019-06-09 18:53:32'),
(7, 17, '2019-06-09 18:53:32'),
(7, 19, '2019-06-09 18:53:32'),
(542, 1, '2022-03-13 00:53:02'),
(542, 2, '2022-03-13 00:53:02'),
(542, 3, '2022-03-13 00:53:02'),
(542, 4, '2022-03-13 00:53:02'),
(542, 5, '2022-03-13 00:53:02'),
(542, 10, '2022-03-13 00:53:02'),
(542, 20, '2022-03-13 00:53:02'),
(542, 21, '2022-03-13 00:53:02'),
(542, 22, '2022-03-13 00:53:02'),
(542, 23, '2022-03-13 00:53:02'),
(542, 24, '2022-03-13 00:53:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pernatural`
--

CREATE TABLE `pernatural` (
  `nPersonaID` int NOT NULL DEFAULT '0',
  `cPerNatApePaterno` varchar(20) NOT NULL,
  `cPerNatApeMaterno` varchar(20) NOT NULL,
  `nPerNatSexo` smallint DEFAULT NULL,
  `nPerNatEstadoCivil` smallint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `pernatural`
--

INSERT INTO `pernatural` (`nPersonaID`, `cPerNatApePaterno`, `cPerNatApeMaterno`, `nPerNatSexo`, `nPerNatEstadoCivil`) VALUES
(1, 'ALTAMIRANO', 'CARRASCO', 1, 1),
(2, 'GAMARRA', 'TANTALEAN', 1, 2),
(3, 'PEÑA', 'SANCHEZ', 1, 1),
(4, 'CARUAJULCA', 'CHUSHO', 2, 1),
(5, 'ALZA', 'CHAVEZ', 2, 2),
(6, 'GUEVARA', 'CASTRO', 2, 2),
(7, 'PADILLA', 'MORALES', 2, 2),
(8, 'QUIROZ', 'CHAVEZ', 1, 1),
(9, 'BACON', 'SARACHAGA', 1, 2),
(10, 'MELENDEZ', 'RAMOS', 1, 2),
(11, 'MALCA', 'CERCADO', 1, 1),
(12, 'MURILLO', 'MORENO', 2, 2),
(13, 'AVALOS', 'VEGA', 1, 1),
(14, 'FERMIN', 'CARBAJAL', 1, 2),
(15, 'REAÑO', 'ARANA', 1, 1),
(16, 'VASQUEZ', 'CERQUIN', 1, 1),
(17, 'REYES', 'ROJAS', 1, 1),
(18, 'BAZAN', 'CASTILLO', 1, 2),
(19, 'CRUZ', 'DIONICIO', 2, 1),
(20, 'LUJAN', 'RODRIGUEZ', 1, 1),
(21, 'ALEGRIA', 'BRINGAS', 1, 1),
(22, 'RODRIGUEZ', 'ACOSTA', 2, 1),
(23, 'GUZMAN', 'ALDANA', 1, 5),
(24, 'VIGO', 'VDA DE CHAVEZ', 2, 3),
(25, 'CASTILLO', 'ROJAS', 1, 1),
(26, 'ALCANTARA', 'YENGLE', 1, 1),
(27, 'ROJAS', 'MONDRAGON', 2, 1),
(28, 'VARGAS', 'NAKAMURA', 2, 3),
(29, 'SANTA CRUZ', 'CHAVEZ', 1, 1),
(30, 'CABRERA', 'MARIÑOS', 1, 2),
(31, 'NUREÑA', 'DIAZ', 1, 2),
(32, 'NUREÑA', 'NAVARRETE', 1, 1),
(33, 'MUÑOZ', 'GUARNIZ', 1, 2),
(34, 'ARQUEROS', 'VIDAL', 1, 1),
(35, 'CHALAN', 'VASQUEZ', 1, 1),
(36, 'PRETEL', 'LEON', 2, 1),
(37, 'VALLEJOS', 'ZAVALETA', 1, 2),
(38, 'PRETEL', 'GOMEZ', 1, 2),
(39, 'ANGASPILCO', 'PLASENCIA', 2, 1),
(40, 'QUISPE', 'SALAZAR', 1, 2),
(41, 'BACA', 'RODRIGUEZ', 1, 2),
(42, 'PEREZ', 'HERNANDEZ', 2, 1),
(43, 'SANCHEZ', 'DIAZ', 1, 2),
(44, 'CANTERA', 'CARO', 1, 1),
(45, 'CHUQUIPA', 'GOICOCHEA', 1, 1),
(46, 'CACERES', 'ULLON', 2, 1),
(47, 'SICHE', 'RAMIREZ', 1, 1),
(48, 'vasquez', 'miranda', 1, 1),
(49, 'MUÑOZ', 'PRADO', 2, 1),
(50, 'SANCHEZ', 'VIGO', 1, 2),
(51, 'TERRONES', 'VDA DE ALVAREZ', 2, 3),
(52, 'ANGULO', 'MONTOYA', 1, 1),
(53, 'JACINTO', 'REYES DE OLANO', 2, 2),
(54, 'VASQUEZ', 'GONZALES', 1, 2),
(55, 'CAMPOS', 'VEGA', 2, 2),
(56, 'RODRIGUEZ', 'JACINTO', 1, 2),
(57, 'CALVANAPON', 'MOSTACERO', 1, 4),
(58, 'BELTRAN', 'LEON', 1, 1),
(59, 'ZAPATA', 'TICONA', 2, 1),
(60, 'ZAPATA', 'TICONA', 2, 1),
(61, 'CARRASCO', 'PLASENCIA', 2, 1),
(62, 'MISAHUAMAN', 'MORENO', 2, 1),
(63, 'PAREDES', 'CHIC LAYO', 2, 1),
(64, 'COSANATAN', 'PAREDES', 2, 1),
(65, 'AGUILAR', 'SALAZAR', 1, 1),
(66, 'ARANA', 'MARREROS', 1, 1),
(67, 'ACEVEDO', 'CHOLAN', 1, 2),
(68, 'GONZALES', 'PERALTA', 2, 1),
(69, 'BOCANEGRA', 'MELENDEZ', 1, 1),
(70, 'HUARIPATA', 'CABRERA', 2, 1),
(71, 'CABANILLAS', 'MANTILLA', 2, 1),
(72, 'MUÑOZ', 'DE GUEVARA', 2, 1),
(73, 'CHUQUIPOMA', 'RAMIREZ', 2, 2),
(74, 'CASTILLO', 'ALVA', 1, 2),
(75, 'CASTILLO', 'MONCADA', 1, 2),
(76, 'MINES', 'LLATAS', 1, 1),
(77, 'ORTIZ', 'BUENO', 1, 1),
(78, 'CORDOVA', 'AVALOS', 1, 1),
(79, 'PEREZ', 'BRIGAS', 2, 1),
(80, 'FERNANDEZ', 'RAMOS', 1, 2),
(81, 'SOTO', 'VILLANUEVA', 2, 1),
(82, 'RODRIGUEZ', 'RODRIGUEZ', 1, 1),
(83, 'CABRERA', 'QUERZOLA', 1, 2),
(84, 'CABANILLAS', 'ROSARIO', 1, 1),
(85, 'BRICEÑO', 'CARRANZA', 1, 1),
(86, 'RUIZ', 'OLIVARES', 1, 2),
(87, 'ARANA', 'CHAVARRI', 1, 2),
(88, 'TOMAS', 'SANCHEZ', 1, 1),
(89, 'ALTAMIRANO', 'GOMEZ', 1, 1),
(90, 'RUMAY', 'CHUQUIPOMA', 1, 1),
(91, 'CHAVARRY', 'VARGAS', 1, 1),
(92, 'BAZAURI', 'MIRANDA', 2, 1),
(93, 'JULCA', 'VARGAS', 2, 1),
(95, 'FERNANDEZ', 'MONCADA', 1, 1),
(96, 'PLASENCIA', 'BUENO', 1, 1),
(97, 'CAMPOS', 'VARGAS', 1, 2),
(98, 'GUTIERREZ', 'MUÑOZ', 1, 1),
(99, 'ZAVALETA', 'CUEVA', 1, 1),
(100, 'GUTIERREZ', 'CHICLAYO', 2, 1),
(101, 'FUENTES', 'MERA', 2, 2),
(102, 'CASTRO', 'GONZALES', 1, 1),
(103, 'CASTILLO', 'TELLO', 1, 2),
(104, 'COSANATAN', 'PAREDES', 1, 2),
(105, 'COSTILLA', 'ALCANTARA', 2, 1),
(106, 'MIMBELA', 'VILLENA', 2, 1),
(107, 'GUTIERRERZ', 'VELASQUEZ', 1, 1),
(108, 'CASTILLO', 'MALON', 2, 1),
(109, 'BAZAN', 'DE PINEDA', 2, 2),
(110, 'TANTALEAN', 'VDA DE GUZMAN', 2, 3),
(111, 'MENDOZA', 'VARGAS', 1, 2),
(112, 'ALVARADO', 'TEATINO', 1, 1),
(113, 'UCEDA', 'PICHEN', 1, 1),
(114, 'DE LA CRUZ', 'NARRO', 1, 1),
(115, 'ESCOBEDO', 'BRICEÑO', 1, 1),
(116, 'URIARTE', 'YEPEZ', 1, 1),
(117, 'VARGAS', 'SALAZAR', 2, 2),
(118, 'SEGURA', 'VASQUEZ', 1, 1),
(119, 'TANDAIPAN', 'CHAVEZ', 1, 1),
(120, 'VASQUEZ', 'REYES', 1, 1),
(121, 'SAAVEDRA', 'ARTEAGA', 1, 2),
(122, 'TICONA', 'GIRON', 2, 1),
(123, 'SOTERO', 'COSAVALENTE', 1, 1),
(124, 'FLORES', 'VIDAL', 1, 1),
(125, 'ROJAS', 'GIL', 1, 2),
(126, 'ESPINOLA', 'BARRIOS', 1, 1),
(127, 'GUZMAN', 'LOPEZ', 2, 1),
(128, 'LEON', 'FLORIAN', 1, 3),
(129, 'CULQUICHICON', 'SAGASTEGUI', 1, 2),
(130, 'DOMINGUEZ', 'CASTAÑEDA', 1, 1),
(131, 'ULCO', 'ZAVALETA', 1, 1),
(132, 'GARCIA', 'CARRANZA', 1, 2),
(133, 'VILLALOBOS', 'TRIGOSO', 1, 1),
(134, 'VARGAS', 'RUIZ', 1, 1),
(135, 'VILLALOBOS', 'GUTIERREZ', 1, 1),
(136, 'ZAVALETA', 'CASTRO', 1, 1),
(137, 'LEYVA', 'LLANOS', 2, 1),
(138, 'VILCA', 'RODRIGUEZ', 1, 1),
(139, 'NICOLAS', 'RODRIGUEZ', 1, 1),
(140, 'ROSAS', 'URREAGA', 1, 1),
(141, 'ORE', 'BAUTISTA', 1, 1),
(142, 'AVILA', 'VARAS', 1, 1),
(143, 'SANCHEZ', 'LEON', 1, 2),
(144, 'MIRANDA', 'CASTILLO', 2, 2),
(145, 'HURTADO', 'OLIVARES', 1, 1),
(146, 'OTINIANO', 'CRUZADO', 1, 1),
(147, 'RAICO', 'SANTILLAN', 1, 1),
(148, 'MARTINEZ', 'MARIÑO', 2, 1),
(149, 'PONCE', 'TAMAY', 1, 1),
(150, 'ACEVEDO', 'RAMOS', 1, 1),
(151, 'PEREZ', 'CARRION', 1, 1),
(152, 'PEÑA', 'QUISPE', 1, 1),
(153, 'CASTRO', 'LAMATTA', 1, 1),
(154, 'ORTIZ', 'CRUZ', 2, 1),
(155, 'GUEVARA', 'ARRIBASPLATA', 1, 1),
(156, 'ASTO', 'CHILON', 1, 2),
(157, 'CHAPARRO', 'JARA', 1, 1),
(158, 'SANCHEZ', 'DIAZ', 1, 2),
(159, 'HUAYHUA', 'HANCCO', 2, 2),
(160, 'PRETELL', 'LEON', 1, 2),
(161, 'QUIROZ', 'ALCANTARA', 1, 1),
(162, 'VARGAS', 'VALLES', 1, 1),
(163, 'HUACCHA', 'IDRUGO', 1, 1),
(164, 'LEZAMA', 'ZARE', 1, 2),
(165, 'VEJARANO', 'OTINIANO', 1, 1),
(167, 'CARRION', 'LLAVE DE ASMAT', 2, 2),
(168, 'RAMOS', 'CHUMPITAZI', 1, 2),
(169, 'ARQUEROS', 'LOYOLA', 1, 1),
(170, 'CARMONA', 'GOICOCHEA', 1, 2),
(171, 'CABANILLAS', 'SAGASTEGUI', 1, 4),
(172, 'MEGO', 'RIVASPLATA', 1, 1),
(173, 'AVALOS', 'GUZMAN', 2, 1),
(174, 'CABRERA', 'ANGULO', 2, 1),
(175, 'SANCHEZ', 'DEZA VDA. DE BOBADIL', 2, 3),
(176, 'AGUILAR', 'LUJAN', 1, 1),
(177, 'CHICLAYO', 'ABANTO', 1, 1),
(178, 'ACEVEDO', 'LEZAMA', 2, 1),
(179, 'ACEVEDO', 'LEZAMA', 1, 1),
(180, 'ACEVEDO', 'CHALAN', 2, 1),
(181, 'ACEVEDO', 'LOAYZA', 2, 1),
(182, 'ALFARO', 'COSAVALENTE', 2, 1),
(183, 'QUINTANA', 'GUARNIZ', 1, 2),
(184, 'ALTAMIRANO', 'ALVAREZ', 1, 2),
(185, 'PAREDES', 'ANGULO', 1, 5),
(186, 'ALVA', 'CASAS', 1, 1),
(187, 'ALVARADO', 'DIAZ DE MIRANDA', 2, 2),
(188, 'VASQUEZ', 'TANTALEAN', 2, 1),
(189, 'ALVAREZ', 'MIRANDAD', 2, 1),
(190, 'MOSTACERO', 'SALDAÑA', 1, 1),
(191, 'ANTICONA', 'FLORES DE SAAVEDRA', 2, 1),
(193, 'SANCHEZ', 'MONTOYA', 1, 4),
(194, 'GARCIA', 'GUTIERREZ', 2, 1),
(195, 'RUIZ', 'HUATANGARI', 1, 1),
(196, 'REQUELME', 'SANCHEZ', 2, 1),
(197, 'SANCHEZ', 'SEGURA', 1, 1),
(198, 'RUIZ', 'ALVARADO', 1, 1),
(199, 'AMADOR', 'VARGAS', 1, 1),
(200, 'CIEZA', 'SILVA', 1, 1),
(201, 'HORNA', 'ASMAT', 1, 1),
(202, 'HERAS', 'CHUNQUE', 1, 1),
(203, 'QUITO', 'MENDEZ', 1, 1),
(204, 'ARRIBASPLATA', 'QUINTANA', 1, 1),
(205, 'ARIAS', 'SAAVEDRA', 1, 1),
(206, 'ARTEAGA', 'RIOS', 2, 1),
(207, 'AVALOS', 'ROMERO', 1, 1),
(208, 'GUTIERREZ', 'CHICLAYO', 1, 1),
(209, 'DIAZ', 'AZAÑEDO', 1, 1),
(210, 'AZAÑEDO', 'SALDAÑA', 2, 1),
(211, 'DIAZ', 'YOPLA', 1, 1),
(212, 'CALDERON', 'JAVE', 1, 1),
(213, 'MAURICIO', 'MALAVER', 1, 1),
(214, 'ALARCON', 'LEON', 1, 1),
(215, 'AZAÑEDO', 'SALDAÑA', 1, 1),
(216, 'CARRANZA', 'CRUZ', 2, 1),
(217, 'BACILIO', 'FABIAN', 1, 1),
(218, 'BAZAN', 'VDA DE DAVILA', 2, 1),
(219, 'DELGADO', 'GONZALES', 1, 1),
(220, 'PLASENCIA', 'CASTILLO', 1, 1),
(221, 'CALDERON', 'GAMEZ', 1, 1),
(222, 'NINAQUISPE', 'LAUREANO', 1, 1),
(223, 'CALDERON', 'VEGA', 1, 2),
(224, 'ALTAMIRANO', 'ORTIZ', 2, 2),
(225, 'RAMIREZ', 'CHAVEZ', 1, 1),
(226, 'VELASQUEZ', 'AVALOS', 1, 1),
(227, 'BRAVO', 'GUEVARA', 1, 1),
(228, 'BOY', 'SAAVEDRA', 2, 1),
(229, 'CASANATAN', 'MENDOZA', 1, 2),
(230, 'GALVEZ', 'CASANOVA', 1, 2),
(231, 'CASANATAN', 'MENDOZA DE VELEZMORO', 2, 2),
(232, 'BUENO', 'RUIZ', 1, 1),
(233, 'CASAS', 'LEON', 2, 1),
(234, 'VIGO', 'SANCHEZ', 1, 1),
(235, 'MORILLO', 'LEIVA', 1, 2),
(236, 'CASTAÑEDA', 'DE PINEDO', 2, 2),
(237, 'CASTAÑEDA', 'ROMERO', 2, 1),
(238, 'RUIZ', 'MANTILLA', 2, 1),
(239, 'CABRERA', 'QUERZOLA', 1, 2),
(240, 'CASTILLO', 'ALVA', 1, 2),
(241, 'LEIVA', 'DE DANGELO', 2, 2),
(242, 'ARANDA', 'GARCIA', 2, 1),
(243, 'CASTILLO', 'FUENTES', 1, 1),
(244, 'CASTILLO', 'MANTILLA', 2, 1),
(245, 'RODRIGUEZ', 'AGUILAR', 1, 1),
(246, 'CASTILLO', 'PAREDES', 1, 2),
(247, 'CASTILLO', 'ROJAS', 1, 1),
(249, 'CASTILLO', 'ALVARES', 2, 1),
(250, 'CONCEPCION', 'PEREZ', 1, 1),
(251, 'GUARNIZ', 'COTRINA', 1, 1),
(252, 'CASTRO', 'RUIZ', 2, 1),
(253, 'CORDOVA', 'MENDEZ', 1, 1),
(254, 'CORREA', 'ARANA', 2, 1),
(255, 'COSAMALON', 'AMAYA', 2, 1),
(256, 'VALDIVIEZO', 'MELENDEZ', 1, 1),
(257, 'RUIZ', 'SANCHEZ', 2, 2),
(258, 'COTRINA', 'VASQUEZ', 1, 1),
(259, 'PEREZ', 'REQUENA', 1, 1),
(260, 'HOLGUIN', 'NUREÑA', 2, 1),
(261, 'LEON', 'MARQUINA', 2, 1),
(262, 'CRUZADO', 'VELASQUEZ', 2, 1),
(263, 'CAMPOS', 'LEON', 2, 2),
(264, 'DESCALZI', 'CARRANZA', 1, 1),
(265, 'CRUZADO', 'VELASQUEZ', 2, 1),
(266, 'CHALAN', 'DE ANGULO', 2, 1),
(267, 'DIAZ', 'DIAZ', 2, 1),
(268, 'CHAVEZ', 'CHAVEZ', 2, 1),
(269, 'DIAZ', 'LOJE', 1, 2),
(270, 'CHUQUIPOMA', 'VIGO', 2, 1),
(271, 'DURAND', 'ACEVEDO', 1, 1),
(272, 'CHUNQUE', 'CHUQUIRUNA', 2, 1),
(273, 'GARCIA', 'DE RUIZ', 2, 1),
(274, 'PACHERRES', 'ESTRAVER', 1, 1),
(275, 'FLORES', 'CORTEZ', 2, 1),
(276, 'GALLARDO', 'MELENDEZ', 1, 1),
(277, 'FLORES', 'CRUZ', 1, 1),
(278, 'BARRANTES', 'CROSBY', 1, 1),
(279, 'PELAEZ', 'PRETELL', 2, 1),
(280, 'FLORES', 'DEVERA', 2, 1),
(281, 'FULGENCIO', 'JULIAN', 1, 1),
(282, 'RODRIGUEZ', 'FLORES', 2, 1),
(283, 'FLORES', 'ESPEJO', 2, 1),
(284, 'COSANATAN', 'VDA. DE GARCIA', 2, 3),
(285, 'FUENTES', 'SUAREZ', 1, 1),
(286, 'GARCIA', 'SANCHEZ', 2, 1),
(287, 'FUENTES', 'QUEVEDO', 1, 1),
(288, 'FLORIAN', 'CASTILLO', 1, 1),
(289, 'GONZALEZ', 'MORENO', 1, 2),
(290, 'PITA', 'SALDAÑA', 1, 1),
(291, 'GONZALEZ', 'ROJAS', 2, 1),
(292, 'FLORES', 'VIGO', 1, 1),
(293, 'TORRES', 'CORDOVA', 1, 2),
(294, 'FLORES', 'TORRES', 2, 1),
(295, 'FLORES', 'SAAVEDRA', 2, 1),
(296, 'MEDINA', 'FLORIAN', 1, 1),
(297, 'FLORES', 'GONZALES', 2, 1),
(298, 'GUEVARA', 'GAMBOA', 1, 1),
(299, 'GUEVARA', 'LEZAMA', 1, 1),
(300, 'CORNEJO', 'CACERES', 1, 1),
(301, 'ALVARADO', 'MONCADA', 1, 2),
(302, 'PAZ', 'VIGO', 1, 1),
(303, 'EVANGELISTA', 'SAAVEDRA', 1, 2),
(305, 'HERAS', 'GUEVARA', 2, 1),
(306, 'TORRES', 'SOLIS', 1, 2),
(307, 'YSHIKAWA', 'CHAVEZ', 2, 4),
(308, 'VASQUEZ', 'CONDOR', 1, 1),
(309, 'JAVE', 'DE RODRIGUEZ', 2, 3),
(310, 'SAAVEDRA', 'TIMANA', 2, 1),
(311, 'CHAVEZ', 'VARGAS', 2, 1),
(312, 'HERAS', 'CHUNQUE', 1, 1),
(313, 'GARCIA', 'SIFUENTES', 1, 1),
(314, 'ESPINOZA', 'VILLANUEVA', 1, 1),
(315, 'RODRIGUEZ', 'ALEGRE', 1, 1),
(316, 'VARAS', 'MARTINEZ', 1, 1),
(317, 'LEIVA', 'VELEZMORO', 2, 1),
(318, 'TRUJILLO', 'LEYVA', 2, 1),
(319, 'ORBEGOSO', 'GALLARDO', 1, 4),
(320, 'SANDOVAL', 'RUIZ', 1, 2),
(321, 'LEZAMA', 'PRETEL', 2, 3),
(322, 'DE LA CRUZ', 'TANTA DE CORTEZ', 2, 2),
(323, 'JIMENEZ', 'OBANDO', 1, 2),
(324, 'SAENZ', 'TUFINIO', 1, 1),
(325, 'DIAZ', 'VILCA', 2, 4),
(326, 'JULCA', 'PICHEN', 2, 1),
(327, 'HORNA', 'SOLANO', 1, 1),
(328, 'CASTILLO', 'VASQUEZ', 1, 1),
(329, 'COELLO', 'GARCIA', 2, 1),
(330, 'POLO', 'CORCUERA', 2, 1),
(331, 'MEDINA', 'PAREDES', 1, 1),
(332, 'ATARAMA', 'ASNARAN', 1, 1),
(333, 'LOZADA', 'MOSTACERO', 1, 1),
(334, 'CUEVA', 'RIOS', 1, 1),
(335, 'LEON', 'ABANTO', 1, 1),
(336, 'SANCHEZ', 'CUEVA', 1, 1),
(337, 'LUJAN', 'ALONSO', 1, 2),
(338, 'GALLARDO', 'BAUTISTA', 1, 1),
(339, 'LEON', 'ARBAIZA', 1, 5),
(340, 'MANTILLA', 'LEON', 1, 1),
(341, 'GARCIA', 'GUARNIZ', 1, 1),
(342, 'VELA', 'CUESTA', 1, 1),
(343, 'VALENCIA', 'SANCHEZ', 2, 1),
(344, 'INFANTE', 'MESTANZA', 1, 1),
(345, 'LEON', 'LEON', 1, 2),
(346, 'MANTILLA', 'VILLUANUEVA', 2, 1),
(347, 'MANTILLA', 'TANTA', 1, 1),
(348, 'IBAÑEZ', 'OLIVARES', 1, 1),
(349, 'MEDINA', 'MENDO', 1, 2),
(350, 'CIPRIANO', 'EUSTAQUIO', 1, 1),
(351, 'MEZA', 'MIGUEL', 1, 2),
(352, 'LAYZA', 'VALDEZ', 2, 1),
(353, 'MARIN', 'SANCHEZ', 1, 1),
(354, 'MARIN', 'VARGAS', 2, 1),
(355, 'NAMOC', 'CUESTAS', 1, 1),
(356, 'ZEVALLOS', 'VARGAS', 1, 1),
(357, 'MARTINEZ', 'ZERPA', 2, 1),
(358, 'MENDEZ', 'GONZALES', 1, 1),
(359, 'MENDO', 'GUTIERREZ', 1, 1),
(360, 'MOYA', 'RODRIGUEZ', 1, 1),
(361, 'MENDOZA', 'MORALES', 1, 2),
(362, 'MEDINA', 'VIGO', 1, 2),
(363, 'MEDINA', 'CUZCO', 1, 2),
(364, 'MEDINA', 'CRUZ', 1, 1),
(365, 'MIRANDA', 'CACERES', 2, 1),
(366, 'MIRANDA', 'FLORES', 1, 2),
(367, 'MEDINA', 'PLASENCIA', 1, 2),
(368, 'CUEVA', 'PIZAN', 1, 1),
(369, 'MELENDEZ', 'CABELLOS', 2, 1),
(370, 'MELENDEZ', 'MESIAS', 1, 2),
(371, 'DAVILA', 'BAZAN', 2, 1),
(372, 'SANDOVAL', 'LESCANO', 1, 2),
(373, 'MUÑOZ', 'ARANA', 1, 2),
(374, 'LUJAN', 'NAVARRETE', 2, 1),
(375, 'QUEVEDO', 'PLASENCIA', 1, 1),
(376, 'MURRUGARRA', 'CABRERA', 1, 1),
(377, 'LOYOLA', 'BRICEÑO', 2, 1),
(378, 'NECIOSUP', 'ALCANTARA', 2, 4),
(379, 'NUÑEZ', 'NUREÑA', 2, 1),
(380, 'MOSTACERO', 'SOTO', 1, 1),
(381, 'MOSTACERO', 'DAVALOS', 1, 1),
(382, 'PALOMINO', 'NAKAMURA', 2, 2),
(383, 'MENDEZ', 'ALBARRACIN', 1, 1),
(384, 'PAREDES', 'MURO', 2, 1),
(385, 'PRETEL', 'MIRANDA', 2, 1),
(386, 'GONZALES', 'DE LA CRUZ', 2, 1),
(387, 'MORENO', 'HURTADO', 1, 1),
(388, 'RUIZ', 'AMAYA', 1, 1),
(390, 'SAENZ', 'QUIROZ', 2, 1),
(391, 'SAENZ', 'DE BAZAN', 2, 1),
(392, 'TIRADO', 'VDA DE PEREZ', 2, 3),
(393, 'PEREZ', 'LOJE', 1, 2),
(394, 'JULIAN', 'CORDOVA', 1, 1),
(395, 'PEREZ', 'PAREDES', 2, 1),
(396, 'ALFARO', 'SANCHEZ', 1, 1),
(397, 'PEREZ', 'PAREDES', 1, 2),
(398, 'PEREZ', 'TELLO', 1, 1),
(399, 'PLASENCIA', 'DE RODRIGUEZ', 2, 2),
(400, 'PLASENCIA', 'UGAZ', 1, 1),
(401, 'RABANAL', 'ALIAGA', 1, 1),
(402, 'RAICO', 'ALVITRES', 2, 1),
(403, 'RAMIREZ', 'VILLAR', 1, 1),
(404, 'REQUELME', 'RUIZ', 2, 1),
(405, 'REQUELME', 'RUIZ', 2, 1),
(406, 'ANGULO', 'DE RIOS', 2, 2),
(407, 'VIGO', 'PEREZ', 1, 1),
(408, 'RIOS', 'MARIN', 1, 1),
(409, 'RIVERO', 'VDA DE ROMERO', 2, 3),
(410, 'RODRIGUEZ', 'ABANTO', 1, 1),
(411, 'ROJAS', 'ARRELUCEA', 1, 2),
(412, 'PLASENCIA', 'COSME', 1, 1),
(413, 'RODRIGUEZ', 'VIGO', 1, 1),
(414, 'ULLOA', 'PINILLOS', 1, 1),
(415, 'ROMERO', 'RIVERO', 2, 2),
(416, 'PORTILLA', 'LEON DE ALVA', 2, 2),
(417, 'ROQUE', 'ANGULO VDA DE PRADO', 2, 3),
(418, 'PRETEL', 'ANGULO', 1, 2),
(419, 'MEDINA', 'VARGAS', 1, 1),
(420, 'CASTILLO', 'FLORES', 1, 2),
(421, 'TORRES', 'SILVA', 1, 1),
(422, 'RODRIGUEZ', 'RODRIGUEZ', 2, 1),
(423, 'ROMERO', 'PAREDES DE MANTILLA', 1, 2),
(424, 'VALDIVIA', 'CHAUCA', 1, 1),
(425, 'NIETO', 'CONTRERAS', 1, 1),
(426, 'MUÑOZ', 'SANTISTEBAN', 1, 1),
(427, 'MEDINA', 'VIGO', 2, 1),
(428, 'CALDERON', 'RABINES', 1, 1),
(429, 'ROQUE', 'ANGULO', 2, 1),
(431, 'RUIZ', 'CERDAN', 2, 1),
(432, 'RODRIGUEZ', 'VACA', 1, 1),
(433, 'TAFUR', 'SORIA', 1, 2),
(434, 'RUIZ', 'MALCA', 2, 1),
(435, 'MELGAREJO', 'BRICEÑO', 1, 1),
(436, 'HUACCHA', 'CARRANZA', 1, 1),
(437, 'SAAVEDRA', 'MARREROS', 1, 2),
(438, 'SANCHEZ', 'RUIZ', 2, 2),
(439, 'TELLO', 'CORREA', 1, 1),
(440, 'SANCHEZ', 'DE RIOS', 2, 1),
(441, 'VALDERRAMA', 'HUINGO', 1, 1),
(442, 'GARCIA', 'ALVARADO', 1, 1),
(443, 'PLASENCIA', 'SAAVEDRA', 2, 1),
(444, 'VASQUEZ', 'BUENO', 2, 1),
(445, 'SAENZ', 'GUTIERREZ', 2, 1),
(446, 'SALAS', 'CAMPOS', 1, 1),
(447, 'RUIZ', 'MEDINA DE ALARCON', 2, 2),
(448, 'CHACON', 'GONZALES', 1, 2),
(449, 'FULGENCIO', 'SACRAMENTO', 2, 1),
(450, 'COBEÑAS', 'OJEDA', 1, 1),
(451, 'NICASIO', 'GARCIA', 1, 1),
(452, 'URTEAGA', 'CACHAY', 1, 1),
(453, 'SALAZAR', 'GAMBOA', 2, 1),
(454, 'MUÑOZ', 'RIOS', 1, 1),
(455, 'SALDAÑA', 'CAIGUARAY', 1, 2),
(456, 'SOLANO', 'TERRONES', 2, 1),
(457, 'PORTAL', 'CHILON', 2, 1),
(458, 'SANCHEZ', 'RIOS', 2, 1),
(459, 'CASTILLO', 'HERRERA', 1, 1),
(460, 'CAICEDO', 'MONTENEGRO', 1, 1),
(461, 'SOTO', 'RUIZ', 1, 1),
(462, 'RUIZ', 'CERDAN', 2, 1),
(463, 'OLGUIN', 'CARRANZA', 1, 2),
(464, 'CARRASCO', 'LABRIN', 1, 1),
(465, 'TERRONES', 'LUCANO', 1, 1),
(466, 'PEREZ', 'VALLADARES', 2, 1),
(467, 'PINILLOS', 'GARCIA', 1, 2),
(468, 'CHAUCA', 'FERNANDEZ', 1, 2),
(470, 'CHIGNE', 'ROSAS', 1, 1),
(471, 'VITTERI', 'RODRIGUEZ', 2, 2),
(472, 'CORREO', 'MENDOZA', 1, 1),
(473, 'PRETEL', 'PAREDES', 2, 1),
(474, 'SALDAÑA', 'DIAZ', 1, 1),
(475, 'CUEVA', 'TERAN', 1, 1),
(476, 'ACEVEDO', 'RODRIGUEZ', 2, 1),
(477, 'REYES', 'CRISOLOGO', 1, 1),
(478, 'ROMERO', 'MIÑANO', 1, 1),
(479, 'VILLANUEVA', 'MONTOYA', 1, 2),
(480, 'MENA', 'SULLCA', 1, 1),
(481, 'MUÑOZ', 'NARRO', 1, 1),
(482, 'QUIROZ', 'VILLANUEVA', 2, 1),
(483, 'DANGELO', 'LEYVA', 1, 1),
(484, 'ARTEAGA', 'RIOS', 2, 2),
(485, 'MARIN', 'NECIOSUP', 2, 2),
(486, 'MEDINA', 'RODRIGUEZ', 1, 1),
(487, 'SANCHEZ', 'AHUILAR', 1, 2),
(488, 'TISNADO', 'NUÑEZ', 1, 1),
(489, 'FLORES', 'CALDERON', 1, 2),
(490, 'TORRES', 'CORDOVA', 2, 1),
(491, 'VALERA', 'DURAND', 1, 1),
(492, 'VALLEJOS', 'INGA', 1, 1),
(493, 'ALVAREZ', 'BALVIN', 1, 1),
(494, 'VARGAS', 'ALFARO', 2, 1),
(495, 'VARGAS', 'VIGO', 1, 1),
(496, 'MERCADO', 'CHOMBA', 1, 1),
(497, 'VARGAS', 'VILLANUEVA DE TERRON', 2, 1),
(498, 'ALVA', 'SALAZAR DE MENDOZA', 2, 1),
(499, 'VIGO', 'FUENTES VDA DE MEDIN', 2, 1),
(500, 'OREZZOLI', 'AICARDI', 2, 2),
(501, 'AVALOS', 'HUACCHA', 2, 1),
(502, 'ALVARADO', 'PANTOJA', 1, 1),
(503, 'YEPEZ', 'VDA. DE GUTIERREZ', 2, 3),
(504, 'VILCHEZ', 'CENIZARIO', 1, 1),
(505, 'BOBADILLA', 'NUREÑA', 1, 1),
(506, 'FLORIAN', 'GARCIA', 2, 1),
(507, 'CUBA', 'GOMEZ', 1, 1),
(508, 'RAVELO', 'LEON', 1, 1),
(509, 'DELGADO', 'BOBADILLA', 1, 1),
(510, 'YZU', 'PLASENCIA', 1, 2),
(511, 'LOPEZ', 'DE LA CRUZ', 1, 1),
(512, 'OLIVEIRA', 'LOPEZ', 1, 1),
(513, 'SAENZ', 'AZAÑERO', 1, 3),
(514, 'SALINAS', 'GAMBOA', 1, 1),
(515, 'QUITO', 'SANCHEZ', 1, 1),
(516, 'SALAZAR', 'VASQUEZ', 1, 2),
(517, 'RIOS', 'VACON', 1, 1),
(518, 'FLORES', 'CALDERON', 1, 2),
(519, 'VILLAR', 'VERA', 1, 1),
(520, 'LLAVE', 'IGLESIAS', 1, 2),
(521, 'TORRES', 'GUARNIZ', 1, 1),
(522, 'VILLAR', 'HUALTIBAMBA', 1, 2),
(523, 'SEVILLA', 'REYES', 1, 1),
(524, 'SACRAMENTO', 'PICHEN', 1, 1),
(525, 'BACON', 'REYES', 1, 1),
(526, 'ASCOY', 'CASTRO', 1, 1),
(527, 'CARRANZA', 'CARRION', 1, 1),
(528, 'MENDOZA', 'RAMIREZ', 2, 1),
(529, 'PLASENCIA', 'RISCO', 1, 1),
(530, 'PLASENCIA', 'CASTILLO', 1, 1),
(531, 'RIOS', 'RUIZ', 2, 1),
(532, 'RIVERO', 'DE ROMERO', 2, 1),
(533, 'QUINTANA', 'BASILIO', 2, 2),
(534, 'ROJAS', 'VITTERI', 1, 1),
(535, 'ROMERO', 'HUATAY', 1, 1),
(536, 'RUIZ', 'VALDIVIESO', 2, 1),
(537, 'TABOADA', 'DANGELO', 1, 1),
(538, 'DANGELO', 'SILVA', 1, 1),
(539, 'GUERREROS', 'HUISA', 1, 1),
(540, 'RUIZ', 'TORRES', 1, 1),
(542, 'CASTILLO', 'ROJAS', 1, 1),
(543, 'PEREZ', 'TAQUIO', 0, 0),
(544, 'CARRILLO', 'NAPUCHI', 0, 0),
(545, 'CASTILLO', 'OTINIANO', NULL, NULL),
(558, 'QUINTE', 'OBREGON', NULL, NULL),
(560, 'Burgos', 'Medina', 2, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perrelacion`
--

CREATE TABLE `perrelacion` (
  `nPersonaID` int NOT NULL DEFAULT '0',
  `nPerRelTipo` smallint NOT NULL DEFAULT '0',
  `nPerRelEstado` smallint NOT NULL,
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `perrelacion`
--

INSERT INTO `perrelacion` (`nPersonaID`, `nPerRelTipo`, `nPerRelEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`) VALUES
(1, 13, 1, '2019-06-07 04:00:00', 1),
(2, 13, 1, '2019-06-09 17:23:59', 1),
(2, 16, 0, '2019-06-09 17:29:18', 1),
(2, 30, 1, '2019-12-08 17:44:53', 1),
(2, 31, 1, '2019-12-08 17:45:12', 1),
(3, 13, 1, '2019-06-09 17:52:51', 1),
(3, 16, 0, '2019-06-09 17:51:27', 1),
(3, 30, 1, '2019-12-08 01:36:58', 1),
(3, 31, 1, '2019-12-08 01:38:33', 1),
(4, 13, 1, '2019-06-09 18:27:24', 1),
(4, 16, 0, '2019-06-10 10:11:28', 4),
(4, 30, 1, '2019-12-08 10:57:59', 1),
(4, 31, 1, '2019-12-08 11:04:15', 1),
(5, 13, 1, '2019-06-09 18:33:36', 1),
(6, 13, 1, '2019-06-09 18:43:51', 1),
(7, 13, 1, '2019-06-09 18:49:48', 1),
(7, 16, 1, '2020-10-24 23:56:36', 1),
(8, 16, 1, '2019-06-10 08:30:20', 2),
(8, 30, 1, '2019-12-08 23:18:49', 1),
(8, 31, 1, '2019-12-08 23:19:19', 1),
(9, 16, 1, '2019-06-10 08:34:00', 2),
(9, 30, 1, '2019-12-08 23:12:17', 1),
(9, 31, 1, '2019-12-08 23:12:47', 1),
(10, 16, 1, '2019-06-10 08:37:13', 2),
(11, 16, 0, '2019-06-10 08:54:43', 2),
(11, 31, 1, '2019-12-09 00:27:18', 1),
(12, 16, 1, '2019-06-10 08:55:39', 5),
(13, 16, 1, '2019-06-10 08:58:16', 2),
(14, 16, 1, '2019-06-10 09:03:28', 2),
(15, 16, 0, '2019-06-10 09:11:12', 2),
(16, 16, 1, '2019-06-10 09:13:51', 2),
(17, 16, 1, '2019-06-10 09:17:16', 2),
(18, 16, 1, '2019-06-10 09:19:45', 5),
(19, 16, 1, '2019-06-10 09:28:31', 2),
(20, 16, 1, '2019-06-10 09:34:01', 2),
(21, 16, 1, '2019-06-10 09:46:33', 2),
(22, 16, 1, '2019-06-10 09:47:13', 5),
(23, 16, 1, '2019-06-10 09:48:38', 3),
(24, 16, 1, '2019-06-10 09:53:30', 3),
(25, 16, 1, '2019-06-10 10:04:24', 2),
(26, 16, 1, '2019-06-10 10:30:29', 2),
(27, 16, 1, '2019-06-10 10:36:06', 5),
(28, 16, 1, '2019-06-10 10:38:37', 5),
(29, 16, 1, '2019-06-10 10:39:13', 2),
(30, 16, 1, '2019-06-10 10:44:16', 2),
(31, 16, 1, '2019-06-10 10:45:40', 5),
(32, 16, 1, '2019-06-10 10:46:20', 2),
(33, 16, 1, '2019-06-10 10:49:35', 4),
(34, 16, 1, '2019-06-10 10:51:58', 2),
(35, 16, 1, '2019-06-10 10:57:44', 2),
(36, 16, 1, '2019-06-10 11:06:26', 2),
(37, 16, 1, '2019-06-10 11:07:28', 5),
(38, 16, 1, '2019-06-10 11:09:37', 2),
(39, 16, 1, '2019-06-10 11:12:05', 5),
(40, 16, 1, '2019-06-10 11:12:13', 2),
(41, 16, 1, '2019-06-10 11:16:11', 2),
(42, 16, 1, '2019-06-10 11:27:05', 2),
(43, 16, 1, '2019-06-10 11:30:05', 5),
(44, 16, 1, '2019-06-10 11:35:05', 2),
(45, 16, 1, '2019-06-10 11:38:10', 2),
(46, 16, 1, '2019-06-10 12:14:52', 6),
(47, 16, 1, '2019-06-10 12:18:45', 2),
(48, 16, 1, '2019-06-10 12:28:20', 6),
(49, 16, 1, '2019-06-10 12:40:47', 6),
(50, 16, 1, '2019-06-10 12:53:43', 6),
(51, 16, 1, '2019-06-10 12:57:48', 6),
(52, 16, 1, '2019-06-10 12:59:32', 6),
(53, 16, 1, '2019-06-10 13:01:25', 6),
(54, 16, 1, '2019-06-10 14:22:30', 6),
(55, 16, 1, '2019-06-10 14:24:39', 5),
(56, 16, 1, '2019-06-10 14:25:38', 6),
(57, 16, 1, '2019-06-10 14:55:47', 6),
(58, 16, 1, '2019-06-10 15:04:42', 2),
(59, 16, 1, '2019-06-10 15:20:00', 3),
(60, 16, 1, '2019-06-10 15:23:05', 3),
(61, 16, 1, '2019-06-10 15:40:57', 5),
(62, 16, 1, '2019-06-10 15:41:51', 3),
(63, 16, 1, '2019-06-10 16:01:48', 6),
(64, 16, 1, '2019-06-10 16:03:45', 6),
(65, 16, 1, '2019-06-11 07:44:12', 2),
(66, 16, 1, '2019-06-11 07:46:48', 2),
(67, 16, 1, '2019-06-11 08:03:50', 4),
(68, 16, 1, '2019-06-11 08:06:24', 6),
(69, 16, 1, '2019-06-11 08:09:46', 6),
(70, 16, 1, '2019-06-11 08:11:23', 4),
(71, 16, 1, '2019-06-11 08:14:25', 4),
(72, 16, 1, '2019-06-11 08:16:26', 4),
(73, 16, 1, '2019-06-11 08:18:26', 4),
(74, 16, 1, '2019-06-11 08:21:56', 4),
(75, 16, 1, '2019-06-11 08:26:29', 2),
(76, 16, 1, '2019-06-11 08:29:53', 2),
(77, 16, 1, '2019-06-11 08:34:00', 2),
(78, 16, 1, '2019-06-11 08:37:11', 2),
(79, 16, 1, '2019-06-11 08:40:32', 5),
(80, 16, 1, '2019-06-11 08:42:07', 2),
(81, 16, 1, '2019-06-11 08:50:06', 2),
(82, 16, 1, '2019-06-11 08:52:04', 2),
(83, 16, 1, '2019-06-11 08:55:05', 4),
(84, 16, 1, '2019-06-11 08:56:36', 2),
(85, 16, 1, '2019-06-11 08:58:28', 2),
(86, 16, 1, '2019-06-11 09:02:58', 2),
(87, 16, 1, '2019-06-11 09:07:05', 2),
(88, 16, 1, '2019-06-11 09:09:52', 2),
(89, 16, 1, '2019-06-11 09:16:08', 2),
(90, 16, 1, '2019-06-11 09:21:07', 2),
(91, 16, 1, '2019-06-11 09:24:32', 2),
(92, 16, 1, '2019-06-11 09:27:39', 2),
(93, 16, 1, '2019-06-11 09:45:54', 2),
(94, 16, 1, '2019-06-11 09:56:08', 4),
(95, 16, 1, '2019-06-11 10:08:18', 2),
(96, 16, 1, '2019-06-11 10:36:36', 6),
(97, 16, 1, '2019-06-11 10:38:43', 6),
(98, 16, 1, '2019-06-11 10:40:19', 6),
(99, 16, 1, '2019-06-11 10:41:33', 2),
(100, 16, 1, '2019-06-11 10:42:15', 6),
(101, 16, 1, '2019-06-11 10:42:17', 5),
(102, 16, 1, '2019-06-11 10:43:40', 6),
(103, 16, 1, '2019-06-11 10:45:17', 6),
(104, 16, 1, '2019-06-11 10:46:58', 6),
(105, 16, 1, '2019-06-11 10:49:14', 6),
(106, 16, 1, '2019-06-11 10:49:55', 2),
(107, 16, 1, '2019-06-11 10:50:47', 6),
(108, 16, 1, '2019-06-11 10:52:25', 6),
(109, 16, 1, '2019-06-11 10:53:28', 5),
(110, 16, 1, '2019-06-11 10:54:12', 6),
(111, 16, 1, '2019-06-11 10:56:12', 6),
(112, 16, 1, '2019-06-11 11:00:53', 2),
(113, 16, 1, '2019-06-11 11:20:34', 2),
(114, 16, 1, '2019-06-11 11:23:24', 3),
(115, 16, 1, '2019-06-11 11:27:01', 2),
(116, 16, 1, '2019-06-11 11:36:28', 4),
(117, 16, 1, '2019-06-11 11:45:02', 4),
(118, 16, 1, '2019-06-11 12:38:22', 6),
(119, 16, 1, '2019-06-11 14:00:17', 2),
(120, 16, 1, '2019-06-11 14:03:58', 2),
(121, 16, 1, '2019-06-11 14:14:42', 5),
(122, 16, 1, '2019-06-11 14:24:31', 3),
(123, 16, 1, '2019-06-11 15:20:28', 2),
(124, 16, 1, '2019-06-12 07:44:09', 2),
(125, 16, 1, '2019-06-12 07:46:40', 2),
(126, 16, 1, '2019-06-12 07:48:58', 2),
(127, 16, 1, '2019-06-12 07:53:12', 2),
(128, 16, 1, '2019-06-12 08:02:58', 2),
(129, 16, 1, '2019-06-12 08:06:00', 4),
(130, 16, 1, '2019-06-12 08:12:50', 2),
(131, 16, 1, '2019-06-12 08:19:53', 2),
(132, 16, 1, '2019-06-12 08:23:49', 2),
(133, 16, 1, '2019-06-12 08:32:42', 6),
(134, 16, 1, '2019-06-12 08:32:56', 2),
(135, 16, 1, '2019-06-12 08:34:46', 6),
(136, 16, 1, '2019-06-12 08:39:02', 2),
(137, 16, 1, '2019-06-12 08:53:15', 2),
(138, 16, 1, '2019-06-12 08:58:22', 2),
(139, 16, 1, '2019-06-12 09:00:41', 2),
(140, 16, 1, '2019-06-12 09:03:16', 2),
(141, 16, 1, '2019-06-12 09:05:01', 2),
(142, 16, 1, '2019-06-12 09:07:08', 2),
(143, 16, 1, '2019-06-12 09:08:30', 3),
(144, 16, 1, '2019-06-12 09:18:23', 5),
(145, 16, 1, '2019-06-12 09:20:19', 2),
(146, 16, 1, '2019-06-12 09:22:20', 2),
(147, 16, 1, '2019-06-12 09:24:02', 2),
(148, 16, 1, '2019-06-12 09:27:45', 2),
(149, 16, 1, '2019-06-12 09:32:06', 2),
(150, 16, 1, '2019-06-12 09:35:06', 2),
(151, 16, 1, '2019-06-12 09:38:05', 2),
(152, 16, 1, '2019-06-12 09:46:38', 2),
(153, 16, 1, '2019-06-12 09:52:43', 2),
(154, 16, 1, '2019-06-12 09:55:51', 2),
(155, 16, 1, '2019-06-12 09:58:30', 2),
(156, 16, 1, '2019-06-12 09:59:26', 3),
(157, 16, 1, '2019-06-12 10:07:52', 2),
(158, 16, 0, '2019-06-12 10:08:54', 5),
(159, 16, 1, '2019-06-12 10:11:22', 2),
(160, 16, 1, '2019-06-12 10:16:44', 2),
(161, 16, 1, '2019-06-12 10:19:16', 2),
(162, 16, 1, '2019-06-12 10:22:12', 2),
(163, 16, 1, '2019-06-12 10:24:25', 2),
(164, 16, 1, '2019-06-12 10:32:04', 2),
(165, 16, 1, '2019-06-12 10:42:24', 2),
(166, 16, 1, '2019-06-12 10:54:14', 3),
(167, 16, 1, '2019-06-12 11:33:36', 3),
(168, 16, 1, '2019-06-12 11:34:43', 2),
(169, 16, 1, '2019-06-12 11:43:02', 2),
(170, 16, 1, '2019-06-12 11:49:51', 3),
(171, 16, 1, '2019-06-12 12:02:02', 3),
(172, 16, 1, '2019-06-12 12:04:06', 2),
(173, 16, 1, '2019-06-12 12:18:32', 5),
(174, 16, 1, '2019-06-12 12:41:21', 5),
(175, 16, 1, '2019-06-12 13:58:35', 5),
(176, 16, 1, '2019-06-12 14:02:23', 2),
(177, 16, 1, '2019-06-12 14:46:57', 3),
(178, 16, 1, '2019-06-12 14:51:54', 3),
(179, 16, 1, '2019-06-12 14:54:51', 3),
(180, 16, 1, '2019-06-12 14:57:18', 3),
(181, 16, 1, '2019-06-12 15:02:57', 3),
(182, 16, 1, '2019-06-12 15:12:15', 4),
(183, 16, 1, '2019-06-12 15:12:42', 3),
(184, 16, 1, '2019-06-12 15:56:06', 3),
(185, 16, 1, '2019-06-12 16:01:28', 3),
(186, 16, 1, '2019-06-13 08:00:33', 3),
(187, 16, 1, '2019-06-13 08:02:53', 3),
(188, 16, 1, '2019-06-13 08:20:15', 5),
(189, 16, 1, '2019-06-13 08:26:55', 3),
(190, 16, 1, '2019-06-13 08:30:47', 3),
(191, 16, 1, '2019-06-13 08:45:02', 3),
(192, 16, 1, '2019-06-13 08:56:43', 3),
(193, 16, 1, '2019-06-13 08:56:47', 2),
(194, 16, 1, '2019-06-13 09:02:30', 2),
(195, 16, 1, '2019-06-13 09:05:46', 2),
(196, 16, 1, '2019-06-13 09:11:16', 6),
(197, 16, 1, '2019-06-13 09:16:37', 2),
(198, 16, 1, '2019-06-13 09:18:39', 2),
(199, 16, 1, '2019-06-13 09:22:37', 2),
(200, 16, 1, '2019-06-13 09:26:35', 3),
(201, 16, 1, '2019-06-13 09:26:47', 2),
(202, 16, 1, '2019-06-13 09:31:25', 3),
(203, 16, 1, '2019-06-13 09:38:54', 2),
(204, 16, 1, '2019-06-13 09:56:39', 2),
(205, 16, 1, '2019-06-13 10:00:38', 3),
(206, 16, 1, '2019-06-13 10:04:13', 3),
(207, 16, 1, '2019-06-13 10:05:40', 3),
(208, 16, 1, '2019-06-13 10:15:09', 6),
(209, 16, 1, '2019-06-13 10:23:10', 3),
(210, 16, 1, '2019-06-13 10:25:27', 3),
(211, 16, 1, '2019-06-13 10:27:35', 2),
(212, 16, 1, '2019-06-13 10:28:36', 3),
(213, 16, 1, '2019-06-13 10:31:12', 2),
(214, 16, 1, '2019-06-13 10:33:30', 3),
(215, 16, 1, '2019-06-13 10:35:49', 3),
(216, 16, 1, '2019-06-13 10:36:45', 3),
(217, 16, 1, '2019-06-13 10:37:12', 3),
(218, 16, 1, '2019-06-13 10:39:30', 3),
(219, 16, 1, '2019-06-13 10:40:53', 2),
(220, 16, 1, '2019-06-13 10:41:34', 3),
(221, 16, 1, '2019-06-13 10:45:51', 2),
(222, 16, 1, '2019-06-13 10:48:13', 2),
(223, 16, 1, '2019-06-13 10:50:05', 3),
(224, 16, 1, '2019-06-13 10:52:03', 5),
(225, 16, 1, '2019-06-13 10:54:08', 2),
(226, 16, 1, '2019-06-13 10:56:40', 2),
(227, 16, 1, '2019-06-13 11:00:03', 2),
(228, 16, 1, '2019-06-13 11:04:17', 3),
(229, 16, 1, '2019-06-13 11:04:25', 3),
(230, 16, 1, '2019-06-13 11:07:15', 3),
(231, 16, 1, '2019-06-13 11:12:29', 3),
(232, 16, 1, '2019-06-13 11:13:29', 2),
(233, 16, 1, '2019-06-13 11:15:10', 3),
(234, 16, 1, '2019-06-13 11:21:37', 2),
(235, 16, 1, '2019-06-13 11:22:38', 3),
(236, 16, 1, '2019-06-13 11:22:39', 3),
(237, 16, 1, '2019-06-13 11:25:28', 3),
(238, 16, 1, '2019-06-13 11:25:47', 4),
(239, 16, 1, '2019-06-13 11:29:43', 3),
(240, 16, 1, '2019-06-13 11:32:32', 3),
(241, 16, 1, '2019-06-13 11:35:26', 3),
(242, 16, 1, '2019-06-13 11:39:39', 2),
(243, 16, 1, '2019-06-13 11:41:36', 3),
(244, 16, 1, '2019-06-13 11:45:25', 3),
(245, 16, 1, '2019-06-13 11:51:25', 2),
(246, 16, 1, '2019-06-13 11:52:40', 3),
(247, 16, 1, '2019-06-13 12:01:14', 3),
(248, 16, 1, '2019-06-13 12:03:36', 3),
(249, 16, 1, '2019-06-13 12:08:12', 3),
(250, 16, 1, '2019-06-13 12:12:40', 3),
(251, 16, 1, '2019-06-13 12:32:54', 6),
(252, 16, 1, '2019-06-13 12:44:35', 3),
(253, 16, 1, '2019-06-13 12:47:41', 3),
(254, 16, 1, '2019-06-13 12:50:54', 3),
(255, 16, 1, '2019-06-13 12:53:35', 3),
(256, 16, 1, '2019-06-13 12:54:41', 2),
(257, 16, 1, '2019-06-13 14:05:48', 5),
(258, 16, 1, '2019-06-13 14:12:34', 3),
(259, 16, 1, '2019-06-13 14:16:08', 3),
(260, 16, 1, '2019-06-13 14:19:51', 3),
(261, 16, 1, '2019-06-13 14:20:05', 3),
(262, 16, 1, '2019-06-13 14:21:24', 3),
(263, 16, 1, '2019-06-13 14:21:51', 3),
(264, 16, 1, '2019-06-13 14:26:44', 3),
(265, 16, 1, '2019-06-13 14:27:04', 3),
(266, 16, 1, '2019-06-13 14:29:42', 3),
(267, 16, 1, '2019-06-13 14:30:41', 3),
(268, 16, 1, '2019-06-13 14:33:36', 3),
(269, 16, 1, '2019-06-13 14:36:19', 3),
(270, 16, 1, '2019-06-13 14:51:28', 3),
(271, 16, 1, '2019-06-13 14:51:42', 3),
(272, 16, 1, '2019-06-13 15:05:44', 3),
(273, 16, 1, '2019-06-13 15:10:26', 3),
(274, 16, 1, '2019-06-13 15:12:41', 3),
(275, 16, 1, '2019-06-13 15:17:49', 3),
(276, 16, 1, '2019-06-13 15:19:24', 3),
(277, 16, 1, '2019-06-13 15:20:08', 3),
(278, 16, 1, '2019-06-13 15:22:27', 2),
(279, 16, 1, '2019-06-13 15:23:03', 3),
(280, 16, 1, '2019-06-13 15:25:19', 3),
(281, 16, 1, '2019-06-13 15:26:17', 3),
(282, 16, 1, '2019-06-13 15:28:38', 3),
(283, 16, 1, '2019-06-13 15:31:35', 3),
(284, 16, 1, '2019-06-13 15:38:40', 3),
(285, 16, 1, '2019-06-13 15:41:52', 3),
(286, 16, 1, '2019-06-13 15:43:33', 3),
(287, 16, 1, '2019-06-13 15:48:14', 3),
(288, 16, 1, '2019-06-13 15:52:43', 3),
(289, 16, 1, '2019-06-13 15:53:57', 3),
(290, 16, 1, '2019-06-13 15:54:59', 3),
(291, 16, 1, '2019-06-13 15:57:08', 3),
(292, 16, 1, '2019-06-13 16:02:26', 3),
(293, 16, 1, '2019-06-13 16:03:38', 3),
(294, 16, 1, '2019-06-13 16:03:41', 3),
(295, 16, 1, '2019-06-13 16:06:13', 3),
(296, 16, 1, '2019-06-13 16:07:44', 3),
(297, 16, 1, '2019-06-13 16:09:03', 3),
(298, 16, 1, '2019-06-13 16:10:34', 3),
(299, 16, 1, '2019-06-13 16:14:30', 3),
(300, 16, 1, '2019-06-14 07:46:10', 2),
(301, 16, 1, '2019-06-14 08:05:26', 2),
(302, 16, 1, '2019-06-14 08:15:27', 2),
(303, 16, 1, '2019-06-14 08:18:09', 2),
(304, 16, 1, '2019-06-14 08:21:57', 3),
(305, 16, 1, '2019-06-14 08:24:44', 3),
(306, 16, 1, '2019-06-14 08:25:26', 2),
(307, 16, 1, '2019-06-14 08:26:02', 3),
(308, 16, 1, '2019-06-14 08:27:56', 2),
(309, 16, 1, '2019-06-14 08:28:09', 3),
(310, 16, 1, '2019-06-14 08:29:50', 3),
(311, 16, 1, '2019-06-14 08:31:42', 3),
(312, 16, 1, '2019-06-14 08:38:56', 3),
(313, 16, 1, '2019-06-14 08:42:32', 2),
(314, 16, 1, '2019-06-14 08:44:14', 2),
(315, 16, 1, '2019-06-14 08:46:39', 2),
(316, 16, 1, '2019-06-14 08:48:32', 2),
(317, 16, 1, '2019-06-14 08:52:05', 3),
(318, 16, 1, '2019-06-14 08:56:26', 3),
(319, 16, 1, '2019-06-14 08:56:56', 5),
(320, 16, 1, '2019-06-14 09:12:12', 2),
(321, 16, 1, '2019-06-14 09:13:35', 3),
(322, 16, 1, '2019-06-14 09:15:31', 5),
(323, 16, 1, '2019-06-14 09:16:20', 3),
(324, 16, 1, '2019-06-14 09:17:11', 2),
(325, 16, 1, '2019-06-14 09:17:49', 3),
(326, 16, 1, '2019-06-14 09:23:53', 3),
(327, 16, 1, '2019-06-14 09:24:45', 2),
(328, 16, 1, '2019-06-14 09:27:13', 2),
(329, 16, 1, '2019-06-14 09:28:50', 3),
(330, 16, 1, '2019-06-14 09:29:42', 2),
(331, 16, 1, '2019-06-14 09:30:39', 4),
(332, 16, 1, '2019-06-14 09:32:42', 3),
(333, 16, 1, '2019-06-14 09:34:24', 3),
(334, 16, 1, '2019-06-14 09:35:56', 2),
(335, 16, 1, '2019-06-14 09:36:35', 3),
(336, 16, 1, '2019-06-14 09:37:40', 2),
(337, 16, 1, '2019-06-14 09:37:44', 3),
(338, 16, 1, '2019-06-14 09:39:29', 2),
(339, 16, 1, '2019-06-14 09:40:57', 3),
(340, 16, 1, '2019-06-14 09:41:29', 3),
(341, 16, 1, '2019-06-14 09:42:18', 2),
(342, 16, 1, '2019-06-14 09:43:43', 2),
(343, 16, 1, '2019-06-14 09:45:35', 2),
(344, 16, 1, '2019-06-14 09:47:10', 2),
(345, 16, 1, '2019-06-14 09:48:12', 3),
(346, 16, 1, '2019-06-14 09:48:24', 3),
(347, 16, 1, '2019-06-14 09:49:00', 2),
(348, 16, 1, '2019-06-14 09:51:15', 2),
(349, 16, 1, '2019-06-14 09:53:51', 3),
(350, 16, 1, '2019-06-14 09:54:24', 2),
(351, 16, 1, '2019-06-14 09:56:08', 2),
(352, 16, 1, '2019-06-14 09:58:26', 5),
(353, 16, 1, '2019-06-14 10:01:16', 3),
(354, 16, 1, '2019-06-14 10:05:48', 3),
(355, 16, 1, '2019-06-14 10:08:54', 3),
(356, 16, 1, '2019-06-14 10:13:20', 3),
(357, 16, 1, '2019-06-14 10:16:23', 3),
(358, 16, 1, '2019-06-14 10:16:55', 3),
(359, 16, 1, '2019-06-14 10:19:09', 3),
(360, 16, 1, '2019-06-14 10:22:00', 2),
(361, 16, 1, '2019-06-14 10:22:31', 3),
(362, 16, 1, '2019-06-14 10:26:10', 3),
(363, 16, 1, '2019-06-14 10:28:18', 3),
(364, 16, 1, '2019-06-14 10:31:22', 6),
(365, 16, 1, '2019-06-14 10:32:56', 3),
(366, 16, 1, '2019-06-14 10:36:55', 3),
(367, 16, 1, '2019-06-14 10:42:03', 3),
(368, 16, 1, '2019-06-14 10:50:53', 2),
(369, 16, 1, '2019-06-14 10:53:38', 3),
(370, 16, 1, '2019-06-14 11:06:52', 3),
(371, 16, 1, '2019-06-14 11:09:27', 5),
(372, 16, 1, '2019-06-14 11:13:02', 5),
(373, 16, 1, '2019-06-14 11:24:38', 3),
(374, 16, 1, '2019-06-14 11:24:43', 5),
(375, 16, 1, '2019-06-14 11:25:45', 2),
(376, 16, 1, '2019-06-14 11:34:08', 3),
(377, 16, 1, '2019-06-14 11:39:12', 5),
(378, 16, 1, '2019-06-14 12:03:01', 3),
(379, 16, 1, '2019-06-14 12:10:30', 3),
(380, 16, 1, '2019-06-14 12:12:15', 3),
(381, 16, 1, '2019-06-14 12:13:51', 3),
(382, 16, 1, '2019-06-14 12:14:22', 3),
(383, 16, 1, '2019-06-14 12:17:24', 2),
(384, 16, 1, '2019-06-14 12:19:34', 3),
(385, 16, 1, '2019-06-14 12:19:58', 3),
(386, 16, 1, '2019-06-14 12:20:11', 2),
(387, 16, 1, '2019-06-14 12:22:01', 2),
(388, 16, 1, '2019-06-14 12:22:54', 3),
(389, 16, 1, '2019-06-14 12:24:30', 3),
(390, 16, 1, '2019-06-14 12:25:22', 3),
(391, 16, 1, '2019-06-14 12:26:57', 3),
(392, 16, 1, '2019-06-14 12:27:20', 3),
(393, 16, 1, '2019-06-14 12:31:15', 3),
(394, 16, 1, '2019-06-14 12:31:51', 2),
(395, 16, 1, '2019-06-14 12:36:19', 3),
(396, 16, 1, '2019-06-14 12:36:24', 2),
(397, 16, 1, '2019-06-14 12:38:56', 3),
(398, 16, 1, '2019-06-14 12:42:44', 3),
(399, 16, 1, '2019-06-14 12:57:15', 3),
(400, 16, 1, '2019-06-14 12:59:43', 3),
(401, 16, 1, '2019-06-14 14:09:08', 3),
(402, 16, 1, '2019-06-14 14:11:25', 3),
(403, 16, 1, '2019-06-14 14:12:51', 3),
(404, 16, 1, '2019-06-14 14:14:23', 3),
(405, 16, 1, '2019-06-14 14:17:13', 3),
(406, 16, 1, '2019-06-14 14:19:36', 3),
(407, 16, 1, '2019-06-14 14:21:01', 2),
(408, 16, 1, '2019-06-14 14:23:20', 3),
(409, 16, 1, '2019-06-14 14:25:47', 3),
(410, 16, 1, '2019-06-14 14:30:12', 3),
(411, 16, 1, '2019-06-14 14:33:17', 3),
(412, 16, 1, '2019-06-14 14:37:17', 2),
(413, 16, 1, '2019-06-14 14:40:23', 3),
(414, 16, 1, '2019-06-14 14:57:34', 2),
(415, 16, 1, '2019-06-14 15:28:32', 4),
(416, 16, 1, '2019-06-14 15:28:47', 3),
(417, 16, 1, '2019-06-14 15:32:31', 3),
(418, 16, 1, '2019-06-14 15:35:20', 3),
(419, 16, 1, '2019-06-14 15:54:43', 2),
(420, 16, 1, '2019-06-17 07:46:54', 2),
(421, 16, 1, '2019-06-17 08:20:16', 2),
(422, 16, 1, '2019-06-17 08:31:09', 3),
(423, 16, 1, '2019-06-17 08:39:53', 3),
(424, 16, 1, '2019-06-17 08:40:16', 2),
(425, 16, 1, '2019-06-17 08:42:09', 2),
(426, 16, 1, '2019-06-17 08:43:32', 3),
(427, 16, 1, '2019-06-17 08:55:15', 3),
(428, 16, 1, '2019-06-17 09:01:00', 2),
(429, 16, 1, '2019-06-17 09:01:27', 3),
(430, 16, 1, '2019-06-17 09:06:59', 3),
(431, 16, 1, '2019-06-17 09:13:24', 3),
(432, 16, 1, '2019-06-17 09:14:30', 2),
(433, 16, 1, '2019-06-17 09:16:23', 2),
(434, 16, 1, '2019-06-17 09:18:21', 3),
(435, 16, 1, '2019-06-17 09:19:11', 2),
(436, 16, 1, '2019-06-17 09:24:32', 2),
(437, 16, 1, '2019-06-17 09:29:02', 3),
(438, 16, 1, '2019-06-17 09:30:10', 3),
(439, 16, 1, '2019-06-17 09:32:06', 3),
(440, 16, 1, '2019-06-17 09:32:59', 3),
(441, 16, 1, '2019-06-17 09:39:15', 2),
(442, 16, 1, '2019-06-17 09:41:05', 2),
(443, 16, 1, '2019-06-17 09:45:51', 3),
(444, 16, 1, '2019-06-17 09:49:36', 5),
(445, 16, 1, '2019-06-17 09:58:24', 3),
(446, 16, 1, '2019-06-17 10:03:51', 3),
(447, 16, 1, '2019-06-17 10:04:18', 3),
(448, 16, 1, '2019-06-17 10:04:37', 2),
(449, 16, 1, '2019-06-17 10:07:18', 5),
(450, 16, 1, '2019-06-17 10:08:25', 2),
(451, 16, 1, '2019-06-17 10:17:41', 2),
(452, 16, 1, '2019-06-17 10:22:47', 5),
(453, 16, 1, '2019-06-17 10:24:24', 3),
(454, 16, 1, '2019-06-17 10:28:47', 2),
(455, 16, 1, '2019-06-17 10:29:55', 3),
(456, 16, 1, '2019-06-17 10:45:24', 3),
(457, 16, 1, '2019-06-17 10:49:35', 5),
(458, 16, 1, '2019-06-17 10:52:48', 3),
(459, 16, 1, '2019-06-17 10:53:09', 2),
(460, 16, 1, '2019-06-17 11:01:08', 2),
(461, 16, 1, '2019-06-17 11:01:41', 3),
(462, 16, 1, '2019-06-17 11:13:40', 3),
(463, 16, 1, '2019-06-17 11:13:59', 2),
(464, 16, 1, '2019-06-17 11:20:26', 4),
(465, 16, 1, '2019-06-17 11:22:21', 2),
(466, 16, 1, '2019-06-17 11:50:17', 2),
(467, 16, 1, '2019-06-17 11:52:04', 2),
(468, 16, 1, '2019-06-17 12:04:49', 4),
(469, 16, 1, '2019-06-17 12:17:58', 3),
(470, 16, 1, '2019-06-17 12:20:57', 2),
(471, 16, 1, '2019-06-17 12:39:38', 5),
(472, 16, 1, '2019-06-17 12:40:41', 3),
(473, 16, 1, '2019-06-17 12:42:24', 3),
(474, 16, 1, '2019-06-17 12:43:39', 3),
(475, 16, 1, '2019-06-17 12:45:16', 2),
(476, 16, 1, '2019-06-17 12:45:51', 3),
(477, 16, 1, '2019-06-17 12:51:12', 2),
(478, 16, 1, '2019-06-17 12:55:21', 2),
(479, 16, 1, '2019-06-17 12:57:15', 3),
(480, 16, 1, '2019-06-17 12:59:40', 2),
(481, 16, 1, '2019-06-17 13:02:05', 2),
(482, 16, 1, '2019-06-17 14:05:10', 2),
(483, 16, 1, '2019-06-17 14:14:24', 3),
(484, 16, 1, '2019-06-17 14:23:42', 5),
(485, 16, 1, '2019-06-17 14:24:15', 3),
(486, 16, 1, '2019-06-17 14:24:28', 2),
(487, 16, 1, '2019-06-17 14:25:51', 5),
(488, 16, 1, '2019-06-17 14:35:39', 3),
(489, 16, 1, '2019-06-17 14:38:07', 4),
(490, 16, 1, '2019-06-17 14:45:44', 3),
(491, 16, 1, '2019-06-17 14:56:23', 3),
(492, 16, 1, '2019-06-17 15:03:02', 3),
(493, 16, 1, '2019-06-17 15:05:01', 2),
(494, 16, 1, '2019-06-17 15:09:46', 3),
(495, 16, 1, '2019-06-17 15:18:38', 3),
(496, 16, 1, '2019-06-17 15:18:56', 3),
(497, 16, 1, '2019-06-17 15:23:42', 3),
(498, 16, 1, '2019-06-17 15:32:43', 3),
(499, 16, 1, '2019-06-17 15:51:43', 3),
(500, 16, 1, '2019-06-17 15:59:05', 5),
(501, 16, 1, '2019-06-17 16:13:43', 3),
(502, 16, 1, '2019-06-18 07:58:50', 2),
(503, 16, 1, '2019-06-18 08:51:58', 5),
(504, 16, 1, '2019-06-18 09:20:19', 2),
(505, 16, 1, '2019-06-18 09:27:41', 5),
(506, 16, 1, '2019-06-18 09:37:35', 5),
(507, 16, 1, '2019-06-18 09:42:45', 2),
(508, 16, 1, '2019-06-18 10:27:57', 2),
(509, 16, 1, '2019-06-18 10:38:36', 2),
(510, 16, 1, '2019-06-18 10:46:42', 2),
(511, 16, 1, '2019-06-18 10:51:18', 5),
(512, 16, 1, '2019-06-18 10:59:00', 2),
(513, 16, 1, '2019-06-18 11:03:54', 5),
(514, 16, 1, '2019-06-18 11:27:02', 2),
(515, 16, 1, '2019-06-18 11:38:40', 2),
(516, 16, 1, '2019-06-18 11:40:31', 2),
(517, 16, 1, '2019-06-18 11:44:43', 2),
(518, 16, 1, '2019-06-18 12:03:09', 4),
(519, 16, 1, '2019-06-18 12:17:00', 2),
(520, 16, 1, '2019-06-18 12:18:21', 5),
(521, 16, 1, '2019-06-18 14:05:18', 5),
(522, 16, 1, '2019-06-18 14:10:59', 2),
(523, 16, 1, '2019-06-18 14:15:24', 2),
(524, 16, 1, '2019-06-18 14:24:11', 5),
(525, 16, 1, '2019-06-18 14:38:14', 2),
(525, 30, 1, '2019-12-12 22:06:32', 1),
(526, 16, 1, '2019-06-18 14:57:40', 3),
(527, 16, 1, '2019-06-18 14:59:28', 3),
(528, 16, 1, '2019-06-18 15:01:26', 3),
(529, 16, 1, '2019-06-18 15:19:02', 3),
(530, 16, 1, '2019-06-18 15:20:14', 3),
(531, 16, 1, '2019-06-18 15:40:20', 3),
(532, 16, 1, '2019-06-18 15:52:05', 3),
(533, 16, 1, '2019-06-18 16:00:37', 3),
(534, 16, 1, '2019-06-18 16:03:33', 3),
(535, 16, 1, '2019-06-18 16:06:21', 3),
(536, 16, 1, '2019-06-18 16:14:05', 3),
(537, 16, 1, '2019-08-17 18:23:25', 1),
(538, 16, 1, '2019-08-17 18:37:42', 1),
(539, 13, 1, '2019-08-18 01:40:57', 1),
(539, 16, 1, '2019-08-18 02:08:32', 1),
(540, 16, 1, '2019-08-18 02:09:55', 1),
(541, 7, 1, '2020-10-26 21:39:46', 1),
(541, 16, 1, '2020-02-24 21:42:05', 1),
(542, 13, 1, '2021-12-02 14:53:54', 1),
(542, 16, 1, '2020-03-07 01:36:45', 1),
(543, 16, 1, '2020-10-24 23:37:30', 1),
(544, 16, 1, '2020-10-25 00:00:30', 1),
(545, 16, 1, '2020-10-25 00:12:42', 1),
(546, 7, 1, '2020-10-26 21:50:52', 1),
(547, 16, 1, '2020-10-26 21:51:44', 1),
(548, 7, 1, '2020-10-26 21:57:46', 1),
(549, 7, 1, '2020-11-08 17:30:49', 1),
(549, 16, 1, '2020-11-08 17:30:25', 1),
(550, 7, 1, '2020-11-08 17:35:56', 1),
(550, 16, 1, '2020-11-08 17:35:25', 1),
(551, 7, 1, '2020-11-08 17:40:14', 1),
(551, 16, 1, '2020-11-08 17:40:03', 1),
(552, 7, 1, '2020-11-08 17:44:12', 1),
(552, 16, 1, '2020-11-08 17:44:00', 1),
(553, 7, 1, '2020-11-08 17:52:34', 1),
(553, 16, 1, '2020-11-08 17:52:26', 1),
(554, 16, 1, '2020-11-08 21:44:29', 1),
(555, 16, 1, '2020-11-08 21:53:14', 1),
(556, 7, 1, '2020-11-08 21:54:53', 1),
(557, 7, 1, '2020-11-11 01:08:55', 1),
(558, 16, 1, '2020-11-27 15:35:25', 1),
(559, 16, 1, '2021-02-18 12:22:31', 1),
(560, 16, 1, '2021-03-01 19:19:07', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `nPersonaID` int NOT NULL,
  `nPerTipo` smallint DEFAULT NULL,
  `cPerApellido` varchar(150) NOT NULL,
  `cPerNombre` varchar(100) NOT NULL,
  `dPerFecNacimiento` date DEFAULT NULL,
  `cPerDocTipo` varchar(2) DEFAULT NULL,
  `cPerDocNro` varchar(11) DEFAULT NULL,
  `cPerDireccion` varchar(200) DEFAULT NULL,
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cPerTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`nPersonaID`, `nPerTipo`, `cPerApellido`, `cPerNombre`, `dPerFecNacimiento`, `cPerDocTipo`, `cPerDocNro`, `cPerDireccion`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cPerTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 'ALTAMIRANO CARRASCO', 'FELIPE', '1988-12-12', '1', '46171990', 'TRUJILLO', '2019-06-07 04:00:00', 1, 'MODIFICO', '2025-08-16 13:02:16', 1),
(2, 1, 'GAMARRA TANTALEAN', 'SEGUNDO', NULL, '1', '18822518', 'SIN INFORMACION p lote 24 p', '2019-06-09 17:17:40', 1, 'DESACTIVO', '2024-07-14 17:17:48', 1),
(3, 1, 'PEÑA SANCHEZ', 'JOSE JONHATAN', '0000-00-00', '1', '41883001', 'CALLE ITALIA 23 - CHICLIN', '2019-06-09 17:51:27', 1, 'DESACTIVO', '2024-07-14 17:17:53', 1),
(4, 1, 'CARUAJULCA CHUSHO', 'MARIA JANET', NULL, '1', '43710770', 'SIN DATO', '2019-06-09 18:24:50', 1, 'DESACTIVO', '2024-07-14 17:17:51', 1),
(5, 1, 'ALZA CHAVEZ', 'GLORIA DEL CARMEN', '0000-00-00', '1', '17821649', 'SIN DATO', '2019-06-09 18:32:15', 1, 'MODIFICO', '2019-06-09 18:36:38', 1),
(6, 1, 'GUEVARA CASTRO', 'LUCI', '0000-00-00', '1', '12345678', 'SIN DATO', '2019-06-09 18:42:43', 1, 'MODIFICO', '2019-06-09 18:44:04', 1),
(7, 1, 'PADILLA MORALES', 'MARGARITA', NULL, '1', '18824096', 'SAN DATO', '2019-06-09 18:48:28', 1, 'MODIFICO', '2026-03-01 22:31:16', 1),
(8, 1, 'QUIROZ CHAVEZ', 'WILLIAM RICARDO', '1980-08-03', '1', '44057783', 'AV ANTENOR ORREGO MG LOTE  25', '2019-06-10 08:30:20', 2, 'MODIFICO', '2019-08-17 18:17:05', 1),
(9, 1, 'BACON SARACHAGA', 'ERNESTO JIN', '1971-01-29', '1', '18890922', 'CALLE LIBERTAD S/N SEC. LICAPA', '2019-06-10 08:34:00', 2, 'INSERTO', NULL, NULL),
(10, 1, 'MELENDEZ RAMOS', 'CARLOS ALFREDO', '1975-07-14', '1', '18163376', 'SAN LUCAS N° 920 TRUJILLO', '2019-06-10 08:37:13', 2, 'INSERTO', NULL, NULL),
(11, 1, 'MALCA CERCADO', 'JORGE LUIS', '1972-09-08', '1', '26646055', 'CALLE BENITO JUAREZ 1655', '2019-06-10 08:54:43', 2, 'DESACTIVO', '2024-07-14 17:17:56', 1),
(12, 1, 'MURILLO MORENO', 'ANA YSABEL', '1967-06-13', '1', '18827590', 'MZ C LT 4 SECTOR NUEVA URBANIZACION ROMA-CASA GRANDE', '2019-06-10 08:55:39', 5, 'INSERTO', NULL, NULL),
(13, 1, 'AVALOS VEGA', 'JUAN JULIO', '1949-05-24', '1', '17811892', 'AV. AMERICA 250', '2019-06-10 08:58:16', 2, 'MODIFICO', '2019-06-10 09:01:43', 2),
(14, 1, 'FERMIN CARBAJAL', 'PABLO', '1945-06-20', '1', '18826377', 'CALLE MIGUEL GRAU 621 ASCOPE', '2019-06-10 09:03:28', 2, 'INSERTO', NULL, NULL),
(15, 1, 'REAÑO ARANA', 'VICTOR CARLOS', '2000-07-16', '1', '71381261', 'URB. MANUEL AREVALOS ETAPA II MZ. A19 LT. 14 LA ESPERANZA', '2019-06-10 09:11:12', 2, 'DESACTIVO', '2024-07-14 17:18:01', 1),
(16, 1, 'VASQUEZ CERQUIN', 'JORGE ANTONIO', '1965-11-26', '1', '18844361', 'URB. MIGUEL GRAU ETAPA I MZ F. LT. 18 CASA GRANDE', '2019-06-10 09:13:51', 2, 'INSERTO', NULL, NULL),
(17, 1, 'REYES ROJAS', 'RONALD ROGGER', '1994-04-19', '1', '48334189', 'CALLE JOSE ARTIGAS 1368 LA ESPERANZA', '2019-06-10 09:17:16', 2, 'INSERTO', NULL, NULL),
(18, 1, 'BAZAN CASTILLO', 'NALDO NOE', '1958-12-16', '1', '18824474', 'JR.ATAHUALPA 356-ASCOPE', '2019-06-10 09:19:45', 5, 'MODIFICO', '2021-11-24 11:45:22', 1),
(19, 1, 'CRUZ DIONICIO', 'ROSARIO DEL PILAR', '1980-06-25', '1', '40573099', 'ASENT. H CLEMENTINA PERALTA DE ACUÑA ETAPA I MZ. N LT. 04 LA ESPERANZA', '2019-06-10 09:28:31', 2, 'INSERTO', NULL, NULL),
(20, 1, 'LUJAN RODRIGUEZ', 'ROLANDO MILCIADES', '1994-01-20', '1', '73855395', 'ASENT. H. VICTOR RAUL ETAPA III A LT. 7 EL PORVENIR', '2019-06-10 09:34:01', 2, 'INSERTO', NULL, NULL),
(21, 1, 'ALEGRIA BRINGAS', 'JOSE VELIT', '1986-02-15', '1', '43964811', 'MZ. E. LY. 05 COVICORTI', '2019-06-10 09:46:33', 2, 'INSERTO', NULL, NULL),
(22, 1, 'RODRIGUEZ ACOSTA', 'VANESSA ESMERALDA', '1987-08-11', '1', '44709701', 'JR. TAHUANTINSUYO 1153-LA ESPERANZA', '2019-06-10 09:47:13', 5, 'INSERTO', NULL, NULL),
(23, 1, 'GUZMAN ALDANA', 'CARLOS JAVIER', '1990-06-11', '1', '46624891', 'MZ. 11 LOTE 8 SECTOR SANTA ROSA - CARTAVIO', '2019-06-10 09:48:38', 3, 'INSERTO', NULL, NULL),
(24, 1, 'VIGO VDA DE CHAVEZ', 'LIVIA ROSA', '0000-00-00', '1', '18826001', 'BOLOGNESI 801 - ASCOPE', '2019-06-10 09:53:30', 3, 'INSERTO', NULL, NULL),
(25, 1, 'CASTILLO ROJAS', 'JOSE ENRIQUE', '1995-12-27', '1', '77173459', 'CAMPIÑA S/N NEPEN SANTIAGO DE CAO', '2019-06-10 10:04:24', 2, 'INSERTO', NULL, NULL),
(26, 1, 'ALCANTARA YENGLE', 'IRVIN IVAN', '1989-06-26', '1', '46364700', 'CALLE JUAN DELEPIANI RB. EL BOSQUE MZ.O LT. 17 TRUJILLO', '2019-06-10 10:30:29', 2, 'INSERTO', NULL, NULL),
(27, 1, 'ROJAS MONDRAGON', 'NAYDA FIORELLA CAROLINA', '1985-05-18', '1', '43028480', 'MZ. PM LT. 14 ANEXO ROMA-CASA GRANDE', '2019-06-10 10:36:06', 5, 'INSERTO', NULL, NULL),
(28, 1, 'VARGAS NAKAMURA', 'CARMEN ROSA', '1967-02-14', '1', '18891546', 'PJ. MADRID S/N PBLO. CHOCOPE', '2019-06-10 10:38:37', 5, 'INSERTO', NULL, NULL),
(29, 1, 'SANTA CRUZ CHAVEZ', 'DIEGO SEBASTIAN', '1999-02-25', '1', '70519700', 'CALLE HERMANOS PINZON 179 BALN. BUENOS AIRES SUR VICTOR LARCO HERRERA', '2019-06-10 10:39:13', 2, 'INSERTO', NULL, NULL),
(30, 1, 'CABRERA MARIÑOS', 'JOSE BENIGNO', '1944-12-29', '1', '17973925', 'AV. GRAN CHIMU 2028 LA ESPERANZA', '2019-06-10 10:44:16', 2, 'INSERTO', NULL, NULL),
(31, 1, 'NUREÑA DIAZ', 'CARLOS EDUARDO', '1967-05-19', '1', '18110862', 'CALLE LOS CISNES 238-URB. LOS PINOS-TRUJILLO', '2019-06-10 10:45:40', 5, 'INSERTO', NULL, NULL),
(32, 1, 'NUREÑA NAVARRETE', 'OCTAVIO DANIEL', '1988-01-08', '1', '44806523', 'CALLE MIGUEL GRAU 1400 ASCOPE', '2019-06-10 10:46:20', 2, 'INSERTO', NULL, NULL),
(33, 1, 'MUÑOZ GUARNIZ', 'LIZARDO WILLIAM', '1947-06-27', '1', '18826130', 'CALLE AYACUCHO N° 318-ASCOPE', '2019-06-10 10:49:35', 4, 'INSERTO', NULL, NULL),
(34, 1, 'ARQUEROS VIDAL', 'DIEGO MARTIN', '1997-11-24', '1', '76503755', 'C. POBLADO ALTO TRUJILLO BARRIOZA ETAPA 3A MZ I LT. 18 EL PORVENIR', '2019-06-10 10:51:58', 2, 'MODIFICO', '2023-11-16 10:35:45', 1),
(35, 1, 'CHALAN VASQUEZ', 'JOSE ADOLFO', '1969-03-15', '1', '18858962', 'LIBERTAD 46 CASA GRANDE', '2019-06-10 10:57:44', 2, 'INSERTO', NULL, NULL),
(36, 1, 'PRETEL LEON', 'ELVA SOCORRO', '1973-11-11', '1', '18136864', 'AV. NICOLAS DE PIEROLA 1360 URB. SAN FERNANDO TRUJILLO', '2019-06-10 11:06:26', 2, 'INSERTO', NULL, NULL),
(37, 1, 'VALLEJOS ZAVALETA', 'ASUNCION VIRGILIO', '1944-03-25', '1', '18820593', 'GRAU 500-ASCOPE', '2019-06-10 11:07:28', 5, 'INSERTO', NULL, NULL),
(38, 1, 'PRETEL GOMEZ', 'GANDY CESAR', '1990-01-06', '1', '46166152', 'ANEXO SANTA CLARA CASA GRANDE', '2019-06-10 11:09:37', 2, 'INSERTO', NULL, NULL),
(39, 1, 'ANGASPILCO PLASENCIA', 'ROXANA', '1965-11-01', '1', '18833064', 'URB. SEMIRUSTICA EL BOSQUE W-5-1-TRUJILLO', '2019-06-10 11:12:05', 5, 'INSERTO', NULL, NULL),
(40, 1, 'QUISPE SALAZAR', 'CESAR ALBERTO', '0000-00-00', '1', '18085731', 'SAN LIZARDO MZ. E LT. 3 TERRAPLEN A CHOCOPE', '2019-06-10 11:12:13', 2, 'INSERTO', NULL, NULL),
(41, 1, 'BACA RODRIGUEZ', 'ANTONIO MARCIAL', '1968-08-22', '1', '18861465', 'CAMPAMENTO NUEVO 21 MAGDALENA DE CAO', '2019-06-10 11:16:11', 2, 'INSERTO', NULL, NULL),
(42, 1, 'PEREZ HERNANDEZ', 'ALEYDA YUDIT', '1995-10-03', '1', '76948215', 'CASERIO EL CERCADO ANEXO LIMONCARRO UNION AGUA BLANCA', '2019-06-10 11:27:05', 2, 'INSERTO', NULL, NULL),
(43, 1, 'SANCHEZ DIAZ', 'JOSE WILFREDO', '1961-07-17', '1', '43331720', 'C.V. ROSA DE AMERICA A-4-TRUJILLO', '2019-06-10 11:30:05', 5, 'INSERTO', NULL, NULL),
(44, 1, 'CANTERA CARO', 'HONTER SMAYKEL', '2000-12-24', '1', '75111047', 'CALLE VICENTE MORALES 525 ASNT. H. LA MERCED EL PORVENIR', '2019-06-10 11:35:05', 2, 'INSERTO', NULL, NULL),
(45, 1, 'CHUQUIPA GOICOCHEA', 'JORGE HERNAN', '1995-11-10', '1', '75195658', 'CALLE CASUARINAS MZ 18 LT. 22 TRUJILLO', '2019-06-10 11:38:10', 2, 'INSERTO', NULL, NULL),
(46, 1, 'CACERES ULLON', 'MARIA ISABEL', '1938-09-17', '1', '17924508', 'C.H.A. UGARTE I ETAPA  MZ M LT. 35', '2019-06-10 12:14:52', 6, 'INSERTO', NULL, NULL),
(47, 1, 'SICHE RAMIREZ', 'JUAN EDUARDO', '1988-08-22', '1', '45331576', 'CALLE FRANCISCO BOLOGNESI 4 ANEXO MONCADA', '2019-06-10 12:18:45', 2, 'INSERTO', NULL, NULL),
(48, 1, 'vasquez miranda', 'hugo macial', '1962-04-06', '1', '18824771', 'calle leoncio prado n° 325', '2019-06-10 12:28:20', 6, 'INSERTO', NULL, NULL),
(49, 1, 'MUÑOZ PRADO', 'LIDIA ANGELICA', '1947-12-07', '1', '00010922', 'ROJAS TROCHE MZ 48 LOTE 09 - ASCOPE', '2019-06-10 12:40:47', 6, 'INSERTO', NULL, NULL),
(50, 1, 'SANCHEZ VIGO', 'ARNALDO SIGIFREDO', '1951-11-09', '1', '06154781', 'POTRERO DE LOS PISCOS   MZ. D LOTE 8 - ASCOPE', '2019-06-10 12:53:43', 6, 'INSERTO', NULL, NULL),
(51, 1, 'TERRONES VDA DE ALVAREZ', 'JUANA', '1950-06-12', '1', '18844198', 'POTRERO PISCOS MZ.H LOTE 2 - ASCOPE', '2019-06-10 12:57:48', 6, 'INSERTO', NULL, NULL),
(52, 1, 'ANGULO MONTOYA', 'EDUARDO WILSON', '1949-07-10', '1', '18892799', 'POTRERO PISCOS MZH LOTE 7 - ASCOPE', '2019-06-10 12:59:32', 6, 'INSERTO', NULL, NULL),
(53, 1, 'JACINTO REYES DE OLANO', 'MERCEDES ALICIA', '1965-09-24', '1', '18823757', 'POTRERO PISCOS MZ. H LOTE 12 ASCOPE', '2019-06-10 13:01:25', 6, 'INSERTO', NULL, NULL),
(54, 1, 'VASQUEZ GONZALES', 'ERASMO OMAR', '1980-06-09', '1', '41271318', 'POTRERO PISCOS MZ.  LOTE  - ASCOPE', '2019-06-10 14:22:30', 6, 'INSERTO', NULL, NULL),
(55, 1, 'CAMPOS VEGA', 'MARIA LUCILA', '1968-10-31', '1', '28310149', 'CALLE LOS CIPRES  MZ.3LT.10-LA ESPERANZA', '2019-06-10 14:24:39', 5, 'INSERTO', NULL, NULL),
(56, 1, 'RODRIGUEZ JACINTO', 'ALEJANDRO', '1947-05-18', '1', '18882261', 'AA.HH. LEONCIO PRADO - STGO CAO', '2019-06-10 14:25:38', 6, 'INSERTO', NULL, NULL),
(57, 1, 'CALVANAPON MOSTACERO', 'JUAN MIGUEL', '1955-10-24', '1', '27158833', 'A.H.V.R.H.T. MZJ, LOTE 10 - ASCOPE', '2019-06-10 14:55:47', 6, 'INSERTO', NULL, NULL),
(58, 1, 'BELTRAN LEON', 'GIANCARLO MANUEL', '1991-03-30', '1', '70656221', 'TERRAPLEN A. MZ B 3 CHOCOPE', '2019-06-10 15:04:42', 2, 'INSERTO', NULL, NULL),
(59, 1, 'ZAPATA TICONA', 'DIANA CAROLINA', '1996-08-01', '1', '70334720', 'MZ.C 18 LT 33 MANUEL AREVALO -LA ESPERANZA', '2019-06-10 15:20:00', 3, 'INSERTO', NULL, NULL),
(60, 1, 'ZAPATA TICONA', 'DIANA CAROLINA', '1996-08-01', '1', '70334729', 'MZ.C 18 LT 33 MANUEL AREVALO - LA ESPERANZA', '2019-06-10 15:23:05', 3, 'INSERTO', NULL, NULL),
(61, 1, 'CARRASCO PLASENCIA', 'MERYLIN ELENA', '1992-06-05', '1', '48475812', 'CALLE HUAMACHUCO  78-BARRIO BAJO-CASA GRANDE', '2019-06-10 15:40:57', 5, 'INSERTO', NULL, NULL),
(62, 1, 'MISAHUAMAN MORENO', 'JESSICA ROCIO', '0000-00-00', '1', '41993243', 'AREQUIPA 49 - ROMA', '2019-06-10 15:41:51', 3, 'INSERTO', NULL, NULL),
(63, 1, 'PAREDES CHIC LAYO', 'LIDIA BARTOLA', '1959-03-26', '1', '18826757', 'POTRERO DE LOS PISCOS -ASCOPE', '2019-06-10 16:01:48', 6, 'INSERTO', NULL, NULL),
(64, 1, 'COSANATAN PAREDES', 'MARIA DORA', '1977-11-01', '1', '18893038', 'POTRERO PISCOS - ASCOPE', '2019-06-10 16:03:45', 6, 'INSERTO', NULL, NULL),
(65, 1, 'AGUILAR SALAZAR', 'JOEL MISAEL', '1989-10-30', '1', '46020946', 'CASERIO MONTE CRUZ LAGUNAS', '2019-06-11 07:44:12', 2, 'INSERTO', NULL, NULL),
(66, 1, 'ARANA MARREROS', 'JORGE GILBER', '1986-07-24', '1', '43708933', 'SECTOR LA PASCONA MZ. G LT. 03 CHICAMA', '2019-06-11 07:46:48', 2, 'INSERTO', NULL, NULL),
(67, 1, 'ACEVEDO CHOLAN', 'ENRIQUE CANCIO', '1946-10-20', '1', '18825784', 'CALLE LIBERTAD N° 224', '2019-06-11 08:03:50', 4, 'INSERTO', NULL, NULL),
(68, 1, 'GONZALES PERALTA', 'MARIA VERONICA', '1990-01-13', '1', '46141471', 'SECTOR LA CAPILLA ASCOPE', '2019-06-11 08:06:24', 6, 'INSERTO', NULL, NULL),
(69, 1, 'BOCANEGRA MELENDEZ', 'JOSE MANUEL', '1991-09-16', '1', '47492515', 'CALLE TACNA ASCOPE', '2019-06-11 08:09:46', 6, 'INSERTO', NULL, NULL),
(70, 1, 'HUARIPATA CABRERA', 'JULIA', '1980-02-15', '1', '40473434', 'CALLE PROGRESO S/N', '2019-06-11 08:11:23', 4, 'INSERTO', NULL, NULL),
(71, 1, 'CABANILLAS MANTILLA', 'CARMEN RITA', '1979-11-15', '1', '40340946', 'CALLE GRAU N° 1424', '2019-06-11 08:14:25', 4, 'INSERTO', NULL, NULL),
(72, 1, 'MUÑOZ DE GUEVARA', 'MARIA DELMA', '1971-08-02', '1', '18890635', 'CALLE GRAU N° 213', '2019-06-11 08:16:26', 4, 'INSERTO', NULL, NULL),
(73, 1, 'CHUQUIPOMA RAMIREZ', 'FELICIDAD', '1969-10-08', '1', '18828508', 'PSJE. MERCADO N° 200 - ASCOPE', '2019-06-11 08:18:26', 4, 'INSERTO', NULL, NULL),
(74, 1, 'CASTILLO ALVA', 'OSWALDO', '1960-05-10', '1', '18827459', 'CALLE LIBERTAD N°  277 - ASCOPE', '2019-06-11 08:21:56', 4, 'INSERTO', NULL, NULL),
(75, 1, 'CASTILLO MONCADA', 'CARLOS ANGEL', '1970-09-03', '1', '18857753', 'MARISCAL CACERES 340 CHOCOPE', '2019-06-11 08:26:29', 2, 'INSERTO', NULL, NULL),
(76, 1, 'MINES LLATAS', 'ABRAHAM', '1988-12-08', '1', '45447242', 'CALLE TULIPANES 1008 PAIJAN', '2019-06-11 08:29:53', 2, 'INSERTO', NULL, NULL),
(77, 1, 'ORTIZ BUENO', 'RONALD NOE', '1973-12-25', '1', '18131836', 'URB. LOS JARDINES JULIO GUTIERREZ 124 TRUJILLO', '2019-06-11 08:34:00', 2, 'INSERTO', NULL, NULL),
(78, 1, 'CORDOVA AVALOS', 'MILTON LUIS', '2001-03-16', '1', '72887258', 'ASENT. H. VICTOR RAUL HAYA DE LA TORRE MZ.86 LT. 09A HUANCHACO', '2019-06-11 08:37:11', 2, 'MODIFICO', '2023-04-19 00:00:34', 1),
(79, 1, 'PEREZ BRIGAS', 'YESENIA MARIANELLA', '1993-11-10', '1', '48095203', 'CALLE LOS ROSALES 125 URB', '2019-06-11 08:40:32', 5, 'INSERTO', NULL, NULL),
(80, 1, 'FERNANDEZ RAMOS', 'PASCUAL', '1954-04-18', '1', '18003770', 'MZ.F LT. 04 ASENT. H. NUEVO FLORENCIA', '2019-06-11 08:42:07', 2, 'INSERTO', NULL, NULL),
(81, 1, 'SOTO VILLANUEVA', 'JUDITH ABIGAIL', '2000-08-24', '1', '73966402', 'CPME. ALTO TRUJILLO BARRIO 3A MZ. D LT. 17 EL PORVENIR', '2019-06-11 08:50:06', 2, 'INSERTO', NULL, NULL),
(82, 1, 'RODRIGUEZ RODRIGUEZ', 'EDWIN ANDERSON', '1998-04-21', '1', '76408674', 'CASERIO DE QUIRIHUAC LAREDO', '2019-06-11 08:52:04', 2, 'INSERTO', NULL, NULL),
(83, 1, 'CABRERA QUERZOLA', 'JOSE ANTONIO', '1945-08-22', '1', '11824752', 'CALLE GRAU N° 648', '2019-06-11 08:55:05', 4, 'INSERTO', NULL, NULL),
(84, 1, 'CABANILLAS ROSARIO', 'ALVARO  CALED', '1992-10-16', '1', '48000177', 'AA.HH. FRATERNIDAD ETAPA II MZ. 8 LT. 14 LA ESPERANZA', '2019-06-11 08:56:36', 2, 'INSERTO', NULL, NULL),
(85, 1, 'BRICEÑO CARRANZA', 'PABLO', '1968-03-04', '1', '19563310', '10DE JULIO 151 FLORENCIA DE MORA', '2019-06-11 08:58:28', 2, 'INSERTO', NULL, NULL),
(86, 1, 'RUIZ OLIVARES', 'FORTUNATO', '1951-10-22', '1', '18848443', 'TUPAC AMARU 70 SINTUCO CHOCOPE', '2019-06-11 09:02:58', 2, 'INSERTO', NULL, NULL),
(87, 1, 'ARANA CHAVARRI', 'ALEJANDRO SILVINO', '1966-02-17', '1', '17889715', 'AV. PABLO CASALS MZ A LTE. 4 URB. LOS CEDROS TRUJILLO', '2019-06-11 09:07:05', 2, 'INSERTO', NULL, NULL),
(88, 1, 'TOMAS SANCHEZ', 'CRISTIAN MICHELLE', '2000-10-15', '1', '72883656', 'SECTOR VILLAGARCIA MZ. H LT. 19 LAREDO', '2019-06-11 09:09:52', 2, 'INSERTO', NULL, NULL),
(89, 1, 'ALTAMIRANO GOMEZ', 'NOE BALTAZAR', '1981-07-18', '1', '41151118', 'JOSE LLONTOP 10 ROMA', '2019-06-11 09:16:08', 2, 'INSERTO', NULL, NULL),
(90, 1, 'RUMAY CHUQUIPOMA', 'RUBEN LUCAS', '1994-08-15', '1', '71054385', 'CASERIO HUAYAN NAMORA', '2019-06-11 09:21:07', 2, 'INSERTO', NULL, NULL),
(91, 1, 'CHAVARRY VARGAS', 'MARCO ANTONIO', '1991-05-08', '1', '46718008', 'URB. LOS CEDROS MZ. K LT. 2 TRUJILLO', '2019-06-11 09:24:32', 2, 'INSERTO', NULL, NULL),
(92, 1, 'BAZAURI MIRANDA', 'ALESSANDRA BEATRIZ', '1994-04-02', '1', '70054335', 'JR. LOS BRILLANTES 641 INT. C204 URB. SANTA INES TRUJILLO', '2019-06-11 09:27:39', 2, 'INSERTO', NULL, NULL),
(93, 1, 'JULCA VARGAS', 'YULY JANETH', '1997-04-22', '1', '72285023', 'CASERIO PAMPA DEL VALLE USQUIL', '2019-06-11 09:45:54', 2, 'INSERTO', NULL, NULL),
(94, 2, 'SUB CAFAE UGEL ASCOPE', 'INSTITUCIONES PUBLICAS', '0000-00-00', '6', '20230555622', 'CAL.MANCO CAPAC NRO. 18 (FRENTE A COLEGIO CASA GRANDE) LA LIBERTAD - ASCOPE - CASA GRANDE', '2019-06-11 09:56:08', 4, 'MODIFICO', '2023-08-20 00:56:51', 1),
(95, 1, 'FERNANDEZ MONCADA', 'OSCAR HERIBERTO', '1981-09-07', '1', '41381529', 'ANEXO TICMAR 20 MAGDALENA DE CAO', '2019-06-11 10:08:18', 2, 'INSERTO', NULL, NULL),
(96, 1, 'PLASENCIA BUENO', 'SEGUNDO FRANCISCO', '1975-10-10', '1', '18892002', 'C .P. POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:36:36', 6, 'INSERTO', NULL, NULL),
(97, 1, 'CAMPOS VARGAS', 'SANTOS MANUEL', '1952-03-10', '1', '18824585', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:38:43', 6, 'INSERTO', NULL, NULL),
(98, 1, 'GUTIERREZ MUÑOZ', 'JOSE FRANCISCO', '1960-06-06', '1', '18825110', 'POTRERO DE LOS PISCOS', '2019-06-11 10:40:19', 6, 'INSERTO', NULL, NULL),
(99, 1, 'ZAVALETA CUEVA', 'GERARDO SAUL', '1990-12-10', '1', '46653223', 'MANUEL AREVALO II ETAPA MZ B31 LT 10 LA ESPERANZA', '2019-06-11 10:41:33', 2, 'INSERTO', NULL, NULL),
(100, 1, 'GUTIERREZ CHICLAYO', 'ROSA JUANA', '1974-08-19', '1', '18891661', 'POTRERO DE LOS PISCOS', '2019-06-11 10:42:15', 6, 'INSERTO', NULL, NULL),
(101, 1, 'FUENTES MERA', 'TERESA ELVIRA', '1943-04-20', '1', '17814401', 'REPUBLICA GUATEMALA 356 URB TORRES ARAUJO', '2019-06-11 10:42:17', 5, 'INSERTO', NULL, NULL),
(102, 1, 'CASTRO GONZALES', 'AGUSTIN', '0000-00-00', '1', '18821807', 'POTRERO PISCOS-ASCOPE', '2019-06-11 10:43:40', 6, 'INSERTO', NULL, NULL),
(103, 1, 'CASTILLO TELLO', 'VENANCIO BENJAMIN', '1958-08-12', '1', '18826096', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:45:17', 6, 'INSERTO', NULL, NULL),
(104, 1, 'COSANATAN PAREDES', 'LIZANDRO AGUSTIN', '1976-06-17', '1', '18892809', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:46:58', 6, 'INSERTO', NULL, NULL),
(105, 1, 'COSTILLA ALCANTARA', 'CRISTINA VIOLETA', '1948-12-15', '1', '17902994', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:49:14', 6, 'INSERTO', NULL, NULL),
(106, 1, 'MIMBELA VILLENA', 'PATRICIA ELIZABETH', '1976-01-23', '1', '18892158', 'JR. SALAVERRY 209 ASCOPE', '2019-06-11 10:49:55', 2, 'INSERTO', NULL, NULL),
(107, 1, 'GUTIERRERZ VELASQUEZ', 'GREGORIO', '1948-03-01', '1', '18822370', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:50:47', 6, 'INSERTO', NULL, NULL),
(108, 1, 'CASTILLO MALON', 'HILDA', '1946-07-26', '1', '18825148', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-11 10:52:25', 6, 'INSERTO', NULL, NULL),
(109, 1, 'BAZAN DE PINEDA', 'FANY', '1963-06-04', '1', '18824334', 'BOLOGNESI 799 - ASCOPE', '2019-06-11 10:53:28', 5, 'INSERTO', NULL, NULL),
(110, 1, 'TANTALEAN VDA DE GUZMAN', 'MAURA CECILIA', '1952-11-22', '1', '18822319', 'POTRERO DE LOS PISCOS ASCOPE', '2019-06-11 10:54:12', 6, 'INSERTO', NULL, NULL),
(111, 1, 'MENDOZA VARGAS', 'MATIAS', '1943-12-21', '1', '18821252', 'POTRERO DE LOS PISCOS ASCOPE', '2019-06-11 10:56:12', 6, 'INSERTO', NULL, NULL),
(112, 1, 'ALVARADO TEATINO', 'JOSE ANDER', '1995-10-30', '1', '76197191', 'CALLE BUENOS AIRES 1101 PAIJAN', '2019-06-11 11:00:53', 2, 'INSERTO', NULL, NULL),
(113, 1, 'UCEDA PICHEN', 'LUMPER NILO', '1975-09-14', '1', '27161002', 'CALLE DOS DE MAYO S/N ASCOPE', '2019-06-11 11:20:34', 2, 'INSERTO', NULL, NULL),
(114, 1, 'DE LA CRUZ NARRO', 'JOSE', '1948-07-20', '1', '18825501', 'JOSE ROJAS TROCHE 399 - ASCOPE', '2019-06-11 11:23:24', 3, 'INSERTO', NULL, NULL),
(115, 1, 'ESCOBEDO BRICEÑO', 'ANDY GIOVANY', '1995-11-20', '1', '74707931', 'ASENT. H. TUPAC AMARU MZ. K LT. 05 EL PORVENIR', '2019-06-11 11:27:01', 2, 'INSERTO', NULL, NULL),
(116, 1, 'URIARTE YEPEZ', 'ROBERTO', '1963-06-11', '1', '18825854', 'CALLE ALFONSO UGARTE N° 613-ASCOPE', '2019-06-11 11:36:28', 4, 'INSERTO', NULL, NULL),
(117, 1, 'VARGAS SALAZAR', 'LUZ ANGELICA', '1967-01-02', '1', '18827660', 'CALLE GRAU N| 257 - ASCOPE', '2019-06-11 11:45:02', 4, 'INSERTO', NULL, NULL),
(118, 1, 'SEGURA VASQUEZ', 'RUSBERT PAUL', '1987-08-30', '1', '44829083', 'AV. CHICLAYO    S/N ASCOPE', '2019-06-11 12:38:22', 6, 'INSERTO', NULL, NULL),
(119, 1, 'TANDAIPAN CHAVEZ', 'BRYAN PAUL', '1999-01-11', '1', '70279721', 'TUPAC YUPANQUI MZ. A5 LT 01. A FLORENCIA DE MORA', '2019-06-11 14:00:17', 2, 'INSERTO', NULL, NULL),
(120, 1, 'VASQUEZ REYES', 'JOSE RAMON', '1990-08-31', '1', '46528127', 'AV. MIRAFLORES 2086 MONPUESTOS', '2019-06-11 14:03:58', 2, 'INSERTO', NULL, NULL),
(121, 1, 'SAAVEDRA ARTEAGA', 'MARIA JULIA', '1954-06-21', '1', '18823554', 'LEONCIO PRADO 173', '2019-06-11 14:14:42', 5, 'INSERTO', NULL, NULL),
(122, 1, 'TICONA GIRON', 'ALISON MARIBEL', '1974-12-28', '1', '18224146', 'MZ.C 18 LT 33 MANUEL AREVALO -LA ESPERANZA', '2019-06-11 14:24:31', 3, 'INSERTO', NULL, NULL),
(123, 1, 'SOTERO COSAVALENTE', 'VICTOR FRANK', '1982-11-06', '1', '41840796', 'CALLE CUZCO 289 PUERTO MALABRIGO', '2019-06-11 15:20:28', 2, 'INSERTO', NULL, NULL),
(124, 1, 'FLORES VIDAL', 'DANTE IVAN', '1987-04-29', '1', '44524321', 'MZ. 2 LT. 16 SENT. H. ALAN GARCIA PEREZ LA ESPERANZA', '2019-06-12 07:44:09', 2, 'INSERTO', NULL, NULL),
(125, 1, 'ROJAS GIL', 'JOSE ALADINO', '1956-11-04', '1', '17989444', 'MZ. 19 LT. 13 EL MILAGRO SECTOR III  HUANCHACO', '2019-06-12 07:46:40', 2, 'INSERTO', NULL, NULL),
(126, 1, 'ESPINOLA BARRIOS', 'FREDDILI FRANK', '2000-05-23', '1', '70840542', 'CASERIO CRUZ PAMPA JULCAN', '2019-06-12 07:48:58', 2, 'INSERTO', NULL, NULL),
(127, 1, 'GUZMAN LOPEZ', 'FATIMA CAROLINA', '1989-05-13', '1', '46023071', 'CALLE VICTOR FONSECA 208 URB. PRIMAVERA CHICLAYO', '2019-06-12 07:53:12', 2, 'INSERTO', NULL, NULL),
(128, 1, 'LEON FLORIAN', 'WASHINGTON MARINO', '1941-09-25', '1', '18821288', 'SANTA ROSA 34 ASCOPE', '2019-06-12 08:02:58', 2, 'INSERTO', NULL, NULL),
(129, 1, 'CULQUICHICON SAGASTEGUI', 'ANDRES ORLANDO', '1959-11-10', '1', '27160076', 'PASAJE SANTA ROSA S/N - ASCOPE', '2019-06-12 08:06:00', 4, 'MODIFICO', '2019-06-12 08:15:49', 4),
(130, 1, 'DOMINGUEZ CASTAÑEDA', 'ALEXSANDER JESUS', '1998-12-15', '1', '70323817', 'JOSE ARTIGAS 1497 LA ESPERANZA', '2019-06-12 08:12:50', 2, 'INSERTO', NULL, NULL),
(131, 1, 'ULCO ZAVALETA', 'MARCO ANTONIO', '1977-06-16', '1', '80177206', 'CALLE MARIA JULIA 306 EL PORVENIR', '2019-06-12 08:19:53', 2, 'INSERTO', NULL, NULL),
(132, 1, 'GARCIA CARRANZA', 'PORFIRIO', '1947-03-01', '1', '17942739', 'CALLE MARIA JULIA 223 RIO SECO EL PORVENIR', '2019-06-12 08:23:49', 2, 'INSERTO', NULL, NULL),
(133, 1, 'VILLALOBOS TRIGOSO', 'ALVARO', '1980-09-14', '1', '40680141', 'POTRERO PISCOS - ASCOPE', '2019-06-12 08:32:42', 6, 'INSERTO', NULL, NULL),
(134, 1, 'VARGAS RUIZ', 'JHONY FAVIO', '1999-01-29', '1', '73685156', 'CALLE MANUEL AREVALO CHICAMA', '2019-06-12 08:32:56', 2, 'INSERTO', NULL, NULL),
(135, 1, 'VILLALOBOS GUTIERREZ', 'SEGUNDO MANUEL TOMAS', '1947-12-21', '1', '18821814', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-12 08:34:46', 6, 'INSERTO', NULL, NULL),
(136, 1, 'ZAVALETA CASTRO', 'LUIS ANTONIO', '1973-06-11', '1', '18890339', 'HECTOR RIVERA 1444 URB. MOCHICA TRUJILLO', '2019-06-12 08:39:02', 2, 'INSERTO', NULL, NULL),
(137, 1, 'LEYVA LLANOS', 'ROSITA ESTHER', '1976-09-28', '1', '40564447', 'QUINTA AMADEO FUNDO LA GRISELDA ASCOPE', '2019-06-12 08:53:15', 2, 'INSERTO', NULL, NULL),
(138, 1, 'VILCA RODRIGUEZ', 'MANUEL LEONCIO', '1955-07-27', '1', '18877756', 'CA. BUENOS AIRES 500 SEC. SGO. DE CAO', '2019-06-12 08:58:22', 2, 'INSERTO', NULL, NULL),
(139, 1, 'NICOLAS RODRIGUEZ', 'LUIS FERNANDO', '1968-07-20', '1', '18103305', 'MZ. A 43 MANUEL AREVALO III ETAPA LA ESPERANZA', '2019-06-12 09:00:41', 2, 'INSERTO', NULL, NULL),
(140, 1, 'ROSAS URREAGA', 'YORDAN EDGAR', '1999-10-18', '1', '81278079', 'C. POBLADO SANTA ELENA VIRU', '2019-06-12 09:03:16', 2, 'INSERTO', NULL, NULL),
(141, 1, 'ORE BAUTISTA', 'SAMUEL FERNANDO', '1992-09-26', '1', '47301472', 'SECTOR SAN VICENTE S/N HUANCANO', '2019-06-12 09:05:01', 2, 'INSERTO', NULL, NULL),
(142, 1, 'AVILA VARAS', 'ANGEL DANIEL', '1998-07-05', '1', '70279663', 'MZ. D2 LT. 4 ALTO TRUJILLO BARRIO 1A FLORENCIA DE MORA', '2019-06-12 09:07:08', 2, 'INSERTO', NULL, NULL),
(143, 1, 'SANCHEZ LEON', 'CARLOS ENRIQUE', '1972-08-18', '1', '18889471', 'AV. LAS TUNAS 833 - ASENT. H. RAMON CASTILLA - HUANCHACO', '2019-06-12 09:08:30', 3, 'INSERTO', NULL, NULL),
(144, 1, 'MIRANDA CASTILLO', 'DEYSI MARILU', '1957-10-20', '1', '18821363', 'ARICA 187 - ASCOPE', '2019-06-12 09:18:23', 5, 'INSERTO', NULL, NULL),
(145, 1, 'HURTADO OLIVARES', 'JOSE WALTER', '1962-08-30', '1', '33959553', 'CALLE 28 DE JULIO 1824 SECTOR SAN SALVADOR PAIJAN', '2019-06-12 09:20:19', 2, 'INSERTO', NULL, NULL),
(146, 1, 'OTINIANO CRUZADO', 'WILLIAM', '1980-11-13', '1', '47102940', 'AST. H. VICTOR RAUL HAYA DE LA TORRE MZ. 11 LT. 22 FLORENCIA DE MORA', '2019-06-12 09:22:20', 2, 'INSERTO', NULL, NULL),
(147, 1, 'RAICO SANTILLAN', 'PEDRO DANIEL', '1985-07-29', '1', '43354457', 'JAZMINES 101 CASA GRANDE', '2019-06-12 09:24:02', 2, 'INSERTO', NULL, NULL),
(148, 1, 'MARTINEZ MARIÑO', 'JOSELIN YOLIMAR', '1991-06-23', '1', '00185829', 'MZ. M15 LOTE 1 URB. SAN PEDRO TRUJILLO', '2019-06-12 09:27:45', 2, 'INSERTO', NULL, NULL),
(149, 1, 'PONCE TAMAY', 'JHENNRI FREDDY', '1986-05-01', '1', '47929497', 'CALLE ATAHUALPA 872 EL PORVENIR', '2019-06-12 09:32:06', 2, 'INSERTO', NULL, NULL),
(150, 1, 'ACEVEDO RAMOS', 'ERASMO', '1957-11-28', '1', '17963536', 'RAMON CASTILLA 309 EL PORVENIR', '2019-06-12 09:35:06', 2, 'INSERTO', NULL, NULL),
(151, 1, 'PEREZ CARRION', 'MOISES ISAAC', '1998-04-19', '1', '75453861', 'CALLE LIMA 26 CHIQUITOY', '2019-06-12 09:38:05', 2, 'INSERTO', NULL, NULL),
(152, 1, 'PEÑA QUISPE', 'CHRISTIAN RICARDO', '1986-02-27', '1', '44495620', 'CALLE SAN VICENTE DE CAÑETE CARLOS W SUTON MZ.T LT.4A', '2019-06-12 09:46:38', 2, 'INSERTO', NULL, NULL),
(153, 1, 'CASTRO LAMATTA', 'FREDDY IVAN', '1987-07-14', '1', '44453312', 'MZ. P LT. 18 INT. B ASENT H. LOS LAURELES FLORENCIA DE MORA', '2019-06-12 09:52:43', 2, 'INSERTO', NULL, NULL),
(154, 1, 'ORTIZ CRUZ', 'MIRIAM ALICIA', '1975-12-15', '1', '18897004', 'CALLE DIEGO DE MORA 371 CHOCOPE', '2019-06-12 09:55:51', 2, 'INSERTO', NULL, NULL),
(155, 1, 'GUEVARA ARRIBASPLATA', 'SEGUNDO TEOFILO', '1975-08-13', '1', '27057730', 'CALLE LAS TERRAZAS SEC. SAN CARLOS HUANCHAQUITO ALTO ETAPA 2 HUANCHACO', '2019-06-12 09:58:30', 2, 'INSERTO', NULL, NULL),
(156, 1, 'ASTO CHILON', 'FRANCISCO NICOLAS', '1951-09-14', '1', '28062315', 'SAN BERNARDINO - CAJAMARCA', '2019-06-12 09:59:26', 3, 'INSERTO', NULL, NULL),
(157, 1, 'CHAPARRO JARA', 'RONAL', '1985-12-02', '1', '48693598', 'ASENT. H MANUEL SEDANE C. MZ 1 LT. C CHOCOPE', '2019-06-12 10:07:52', 2, 'INSERTO', NULL, NULL),
(158, 1, 'SANCHEZ DIAZ', 'WILLIAN ENRIQUE', '1963-09-20', '1', '18838694', 'MANUEL CEDEÑO 1233-LA ESPERANZA', '2019-06-12 10:08:54', 5, 'DESACTIVO', '2019-06-12 11:38:55', 5),
(159, 1, 'HUAYHUA HANCCO', 'VILMA', '1960-12-11', '1', '29265978', 'SECTOR CONSA HUAYCO', '2019-06-12 10:11:22', 2, 'INSERTO', NULL, NULL),
(160, 1, 'PRETELL LEON', 'LUIS ALBERTO', '1977-01-20', '1', '18907274', 'PANAMERICA 1112 PAIJAN', '2019-06-12 10:16:44', 2, 'INSERTO', NULL, NULL),
(161, 1, 'QUIROZ ALCANTARA', 'GILMER WILSON', '1982-01-17', '1', '43546524', 'CARRETERA PANAMERICA 2700 SEC. MONTEREY PAIJAN', '2019-06-12 10:19:16', 2, 'INSERTO', NULL, NULL),
(162, 1, 'VARGAS VALLES', 'LUIS', '1994-06-09', '1', '72685192', 'MZ. B25 LT. 4 URB. MANUEL AREVALO ETAPA III LA ESPERANZA', '2019-06-12 10:22:12', 2, 'INSERTO', NULL, NULL),
(163, 1, 'HUACCHA IDRUGO', 'JHONNY IRVING', '1994-02-17', '1', '73539894', 'CALLE SAN LUCAS 503 SECTOR JERUSALEM LA ESPERANZA', '2019-06-12 10:24:25', 2, 'INSERTO', NULL, NULL),
(164, 1, 'LEZAMA ZARE', 'JESUS OSCAR', '1985-07-05', '1', '43041736', 'COMITE 4 LA UNION MZ. F LT. 1 PARAMONGA', '2019-06-12 10:32:04', 2, 'INSERTO', NULL, NULL),
(165, 1, 'VEJARANO OTINIANO', 'IVAN JORGE', '1996-05-29', '1', '62707875', 'BARRIO 3-A CP. ALTO TRUJILLO MZ. M LT. 18 EL PORVENIR', '2019-06-12 10:42:24', 2, 'INSERTO', NULL, NULL),
(166, 2, 'CASA GRANDE S.A.A.', '', '1993-05-06', '6', '20131823020', 'AV. PARQUE FABRICA NRO. S/N LA LIBERTAD - ASCOPE - CASA GRANDE', '2019-06-12 10:54:14', 3, 'MODIFICO', '2021-08-01 16:13:48', 1),
(167, 1, 'CARRION LLAVE DE ASMAT', 'FLOR MARINA', '1965-10-23', '1', '18823739', 'BOLOGNESI 584 - ASCOPE', '2019-06-12 11:33:36', 3, 'INSERTO', NULL, NULL),
(168, 1, 'RAMOS CHUMPITAZI', 'MAX PAUL', '1970-01-05', '1', '18906810', 'CALLE LIBERTAD 207 PAIJAN', '2019-06-12 11:34:43', 2, 'INSERTO', NULL, NULL),
(169, 1, 'ARQUEROS LOYOLA', 'JUAN VICTOR', '1990-04-06', '1', '46316685', 'CALLE LIBERTAD S/N SIMBAL', '2019-06-12 11:43:02', 2, 'INSERTO', NULL, NULL),
(170, 1, 'CARMONA GOICOCHEA', 'SEGUNDO FRANCISCO', '1953-10-10', '1', '18827769', 'JR. GRAU NRO. 436 - ASCOPE', '2019-06-12 11:49:51', 3, 'INSERTO', NULL, NULL),
(171, 1, 'CABANILLAS SAGASTEGUI', 'ESTUARDO FELIPE', '1946-06-17', '1', '18821066', 'MIGUEL GRAU 1199 - ASCOPE', '2019-06-12 12:02:02', 3, 'MODIFICO', '2019-06-12 12:05:18', 3),
(172, 1, 'MEGO RIVASPLATA', 'MAURO FRANCISCO', '1966-01-29', '1', '18827268', 'ASENT. H. CATAN S/N ASCOPE', '2019-06-12 12:04:06', 2, 'INSERTO', NULL, NULL),
(173, 1, 'AVALOS GUZMAN', 'LUZ CRISTINA', '1969-01-16', '1', '18828077', 'MZ.IO LT.5 ANEXO ROMA-CASA GRANDE', '2019-06-12 12:18:32', 5, 'INSERTO', NULL, NULL),
(174, 1, 'CABRERA ANGULO', 'ROSA ESMERALDA', '1981-12-02', '1', '42335997', 'MIGUEL GRAU 505-ASCOPE', '2019-06-12 12:41:21', 5, 'INSERTO', NULL, NULL),
(175, 1, 'SANCHEZ DEZA VDA. DE BOBADIL', 'ROSSANA MARGOT', '1953-07-01', '1', '06897085', 'AV.GRAU 1285 SECTOR PORTADA DE LA SIERRA MZ.24 LT.9-ASCOPE', '2019-06-12 13:58:35', 5, 'INSERTO', NULL, NULL),
(176, 1, 'AGUILAR LUJAN', 'MILLER', '1998-08-13', '1', '70843743', 'CASERIO CARATA AGALLPAMPA', '2019-06-12 14:02:23', 2, 'INSERTO', NULL, NULL),
(177, 1, 'CHICLAYO ABANTO', 'ALBERTO URIVE', '0000-00-00', '1', '18890832', 'MIGUEL GRAU 611-MZ.36 LT.2- ASCOPE', '2019-06-12 14:46:57', 3, 'INSERTO', NULL, NULL),
(178, 1, 'ACEVEDO LEZAMA', 'GLORIA MAXIMINA', '0000-00-00', '1', '18824968', 'MIGUEL GRAU 375, MZ.   LT 10', '2019-06-12 14:51:54', 3, 'INSERTO', NULL, NULL),
(179, 1, 'ACEVEDO LEZAMA', 'MIGUEL MODESTO', '0000-00-00', '1', '18824364', 'MIGUEL GRAU 442 MZ.    LT', '2019-06-12 14:54:51', 3, 'INSERTO', NULL, NULL),
(180, 1, 'ACEVEDO CHALAN', 'CAROLINA AMALIA', '0000-00-00', '1', '18824706', 'MIGUEL GRAU 319 MZ.  LT.4', '2019-06-12 14:57:18', 3, 'INSERTO', NULL, NULL),
(181, 1, 'ACEVEDO LOAYZA', 'LUCIA Y HNOS', '0000-00-00', '1', '0001', 'MIGUEL GRAU 354 MZ. 40 LT.8-ASCOPE', '2019-06-12 15:02:57', 3, 'INSERTO', NULL, NULL),
(182, 1, 'ALFARO COSAVALENTE', 'EDITH', '1964-10-14', '1', '18826257', 'CALLE LA MAR S/N - ASCOPE', '2019-06-12 15:12:15', 4, 'INSERTO', NULL, NULL),
(183, 1, 'QUINTANA GUARNIZ', 'EDUARDO LUCIO', '1944-05-03', '1', '18823007', 'CALLE GRAU 861 - ASCOPE', '2019-06-12 15:12:42', 3, 'INSERTO', NULL, NULL),
(184, 1, 'ALTAMIRANO ALVAREZ', 'WILMAR', '0000-00-00', '1', '43323384', 'MIGUEL GRAU 101 MZ. F LT. 16', '2019-06-12 15:56:06', 3, 'INSERTO', NULL, NULL),
(185, 1, 'PAREDES ANGULO', 'WALTER VALDEMAR', '0000-00-00', '1', '18827150', 'MIGUEL GRAU 265 MZ.F LT. 7-ASCOPE', '2019-06-12 16:01:28', 3, 'INSERTO', NULL, NULL),
(186, 1, 'ALVA CASAS', 'SANTOS ELEUTERIO', '0000-00-00', '1', '18822209', 'MIGUEL GRAU 1273 MZ .24 LT. 8', '2019-06-13 08:00:33', 3, 'INSERTO', NULL, NULL),
(187, 1, 'ALVARADO DIAZ DE MIRANDA', 'ROSA ELENA', '0000-00-00', '1', '18827058', 'MIGUEL GRAU 849 MZ.24 LT.6', '2019-06-13 08:02:53', 3, 'INSERTO', NULL, NULL),
(188, 1, 'VASQUEZ TANTALEAN', 'ELIANA JANETH', '1979-07-07', '1', '40286234', 'CALLE BUENOS AIRES NRO.312-ASCOPE', '2019-06-13 08:20:15', 5, 'INSERTO', NULL, NULL),
(189, 1, 'ALVAREZ MIRANDAD', 'NELLY ELIZABETH', '0000-00-00', '1', '18010793', 'MIGUEL GRAU 885 MZ.33 LT.2', '2019-06-13 08:26:55', 3, 'INSERTO', NULL, NULL),
(190, 1, 'MOSTACERO SALDAÑA', 'WILSON AMADO', '0000-00-00', '1', '27161166', 'MIGUEL GRAU 453 MZ.38 LT. 11', '2019-06-13 08:30:47', 3, 'INSERTO', NULL, NULL),
(191, 1, 'ANTICONA FLORES DE SAAVEDRA', 'MARIA CARMEN', '0000-00-00', '1', '18826047', 'MIGUEL GRAU 342 MZ.40 LT 7', '2019-06-13 08:45:02', 3, 'INSERTO', NULL, NULL),
(192, 2, 'ASOCIACION PERUANA DE LA IGLESIA DE JESUCRISTO DE LOS SANTOS DE LOS ULTIMOS DIAS', '', '1993-06-30', '6', '20145915164', 'PROGRESO 421 MZ.69 LT.2  SECTOR ESTACION -ASCOPE', '2019-06-13 08:56:43', 3, 'MODIFICO', '2021-02-01 11:13:19', 1),
(193, 1, 'SANCHEZ MONTOYA', 'SEGUNDO SALOME', '1944-12-05', '1', '18826965', 'MZ. M 4 ASENT. VICTOR RAUL', '2019-06-13 08:56:47', 2, 'INSERTO', NULL, NULL),
(194, 1, 'GARCIA GUTIERREZ', 'LAURA', '1969-08-18', '1', '18147998', 'URB. ALAN GARCIA MZ. O LT. 14 LA ESPERANZA', '2019-06-13 09:02:30', 2, 'INSERTO', NULL, NULL),
(195, 1, 'RUIZ HUATANGARI', 'SHON YONY', '1979-06-20', '1', '80620066', 'CALLE CAMINO REAL S/N SECTOR CHONGOYAPE PAIJAN', '2019-06-13 09:05:46', 2, 'INSERTO', NULL, NULL),
(196, 1, 'REQUELME SANCHEZ', 'ERNAN', '1955-12-15', '1', '26643037', 'AA.HH. MACABI BAJO III - PAIJAN', '2019-06-13 09:11:16', 6, 'INSERTO', NULL, NULL),
(197, 1, 'SANCHEZ SEGURA', 'JHOJAN JOSE', '2001-04-28', '1', '70764562', 'PSJ. INDEPENDENCIA 340 INT. 4 URB. 22 DE FEBRERO LAREDO', '2019-06-13 09:16:37', 2, 'INSERTO', NULL, NULL),
(198, 1, 'RUIZ ALVARADO', 'DARWIN GERMAN', '1997-06-14', '1', '77063052', 'NUEVO SAN CARLOS MZ. O LT. 09 LAREDO', '2019-06-13 09:18:39', 2, 'INSERTO', NULL, NULL),
(199, 1, 'AMADOR VARGAS', 'ELIAS ALEXANDER', '1983-02-14', '1', '45774829', 'CALLE TUPAC AMARU S/N ASENT. H. TUPAC AMARU STGO DE CAO', '2019-06-13 09:22:37', 2, 'INSERTO', NULL, NULL),
(200, 1, 'CIEZA SILVA', 'LARRY ORLANDO', '1992-10-29', '1', '70771035', 'JR.LADISLAO ESPINAR 116-LA LIBERTAD', '2019-06-13 09:26:35', 3, 'INSERTO', NULL, NULL),
(201, 1, 'HORNA ASMAT', 'VICTOR ARTURO', '1998-07-09', '1', '70153761', 'MAC GREGOR 317 SECTOR BELLAVISTA LA ESPERANZA', '2019-06-13 09:26:47', 2, 'INSERTO', NULL, NULL),
(202, 1, 'HERAS CHUNQUE', 'SEGUNDO EVARISTO', '1949-10-23', '1', '18822290', 'SECTOR GRISELDA - ASCOPE', '2019-06-13 09:31:25', 3, 'INSERTO', NULL, NULL),
(203, 1, 'QUITO MENDEZ', 'GUSTAVO', '1986-08-11', '1', '43782678', '22 DE ENERO 12 ANEXO GARRAPON CASA GRANDE', '2019-06-13 09:38:54', 2, 'INSERTO', NULL, NULL),
(204, 1, 'ARRIBASPLATA QUINTANA', 'CARLOS ENRIQUE', '1999-01-28', '1', '74950294', 'ASENT. H. VIRGEN DEL SOCORRO MZ. P16 LT 05 LA ESPERANZA', '2019-06-13 09:56:39', 2, 'INSERTO', NULL, NULL),
(205, 1, 'ARIAS SAAVEDRA', 'RUBEN', '0000-00-00', '1', '18845761', 'MIGUEL GRAU 167 MZ.27 LT.12 - ASCOPE', '2019-06-13 10:00:38', 3, 'INSERTO', NULL, NULL),
(206, 1, 'ARTEAGA RIOS', 'TERESA PILAR', '0000-00-00', '1', '18820606', 'MIGUEL GRAU 691 MZ .27  LT. 13', '2019-06-13 10:04:13', 3, 'INSERTO', NULL, NULL),
(207, 1, 'AVALOS ROMERO', 'SEGUNDO ERIBERTO', '0000-00-00', '1', '18824400', 'MIGUEL GRAU496 MZ.38 LT.14', '2019-06-13 10:05:40', 3, 'INSERTO', NULL, NULL),
(208, 1, 'GUTIERREZ CHICLAYO', 'SEGUNDO CAMILO', '1979-03-22', '1', '80196737', 'POTRERO DE LOS PISCOS - ASCOPE', '2019-06-13 10:15:09', 6, 'INSERTO', NULL, NULL),
(209, 1, 'DIAZ AZAÑEDO', 'ANTONY ALBERTO', '0000-00-00', '1', '40497762', 'GRAU 1243 MZ 24 LT03', '2019-06-13 10:23:10', 3, 'INSERTO', NULL, NULL),
(210, 1, 'AZAÑEDO SALDAÑA', 'LUZ ELENA', '0000-00-00', '1', '18824768', 'MIGUEL GRAU 1243 MZ.27 LT 1', '2019-06-13 10:25:27', 3, 'INSERTO', NULL, NULL),
(211, 1, 'DIAZ YOPLA', 'ISAIAS YOEL', '1991-11-20', '1', '47494147', 'CALLE SIN NOMBRE MZ. C-9 ASENT. H SUSANA HIGUCHI CHOCOPE', '2019-06-13 10:27:35', 2, 'INSERTO', NULL, NULL),
(212, 1, 'CALDERON JAVE', 'LUIS ERNESTO', '0000-00-00', '1', '06301395', 'MIGUEL GRAU 301 MZ 39 LT.1A - ASCOPE', '2019-06-13 10:28:36', 3, 'INSERTO', NULL, NULL),
(213, 1, 'MAURICIO MALAVER', 'LANDER SANTIAGO', '1981-04-10', '1', '43098713', 'CALLE C BACA FLOR URB. STO DOMINGUITO MZ. J LT 17 TRUJILLO', '2019-06-13 10:31:12', 2, 'INSERTO', NULL, NULL),
(214, 1, 'ALARCON LEON', 'ALEJANDRO LORGIO', '1977-08-08', '1', '18893252', 'AV GRAU #736 MZ 46 LT. 4 SECTOR SERCADO - ASCOPE', '2019-06-13 10:33:30', 3, 'INSERTO', NULL, NULL),
(215, 1, 'AZAÑEDO SALDAÑA', 'OSCAR GONZALO', '1946-12-22', '1', '18826495', 'MIGUEL GRAU 1424 MZ.27 LT .1', '2019-06-13 10:35:49', 3, 'INSERTO', NULL, NULL),
(216, 1, 'CARRANZA CRUZ', 'CAROLA JUSTINA', '1946-05-14', '1', '17820525', 'AV GRAU #1022 Mz. 50 Lt.6 SECTOR CERCADO - ASCOPE', '2019-06-13 10:36:45', 3, 'INSERTO', NULL, NULL),
(217, 1, 'BACILIO FABIAN', 'LUIS ALBERTO', '0000-00-00', '1', '18826737', 'MIGUEL GRAU 904 MZ.49  LT.2', '2019-06-13 10:37:12', 3, 'INSERTO', NULL, NULL),
(218, 1, 'BAZAN VDA DE DAVILA', 'NORMA ESPERANZA', '0000-00-00', '1', '18825106', 'MIGUEL GRAU 1044  MZ.50 LT.1', '2019-06-13 10:39:30', 3, 'INSERTO', NULL, NULL),
(219, 1, 'DELGADO GONZALES', 'RULY KENVI', '2001-03-21', '1', '73793923', 'ALTO TRUJILLO BARRIO 4 MZ. LL LT. 30 EL PORVENIR', '2019-06-13 10:40:53', 2, 'INSERTO', NULL, NULL),
(220, 1, 'PLASENCIA CASTILLO', 'JULIO ISAAC', '1960-05-11', '1', '18823765', 'MIGUEL GRAU 1448 MZ.53 LT.2', '2019-06-13 10:41:34', 3, 'INSERTO', NULL, NULL),
(221, 1, 'CALDERON GAMEZ', 'SANTOS JIMMY', '1982-01-09', '1', '43235376', 'MZ. 73 LT 05 V RAUL VALDIVIA ALTA LA ESPERANZA', '2019-06-13 10:45:51', 2, 'INSERTO', NULL, NULL),
(222, 1, 'NINAQUISPE LAUREANO', 'PELAGIO', '1963-07-11', '1', '17850744', 'MZ. 2 LT 1 PESQUEDA SECTOR 3 TRUJILLO', '2019-06-13 10:48:13', 2, 'INSERTO', NULL, NULL),
(223, 1, 'CALDERON VEGA', 'LUIS ALBERTO', '0000-00-00', '1', '18827060', 'PROLONGACION GRAU #241 Mz. 241 Lt. 13A ASCOPE', '2019-06-13 10:50:05', 3, 'INSERTO', NULL, NULL),
(224, 1, 'ALTAMIRANO ORTIZ', 'ELIZABETH CARMEN', '1966-05-19', '1', '18841922', 'CR.PANAMERICANA KM 604 MZ. L LT.6-CHOCOPE', '2019-06-13 10:52:03', 5, 'INSERTO', NULL, NULL),
(225, 1, 'RAMIREZ CHAVEZ', 'JAIMITO', '1989-04-29', '1', '45678337', 'BARRIO TUPAC AMARU MZ. J LT 1-A EL PORVENIR', '2019-06-13 10:54:08', 2, 'INSERTO', NULL, NULL),
(226, 1, 'VELASQUEZ AVALOS', 'SERGIO ALBERTO', '1973-04-27', '1', '19090292', 'CALLE LIMA 506 OTUZCO', '2019-06-13 10:56:40', 2, 'INSERTO', NULL, NULL),
(227, 1, 'BRAVO GUEVARA', 'JANICK ENRIQUE', '1992-01-10', '1', '48168756', 'MZ. E LT 19 STO DOMINGO CARABAYLLO', '2019-06-13 11:00:03', 2, 'INSERTO', NULL, NULL),
(228, 1, 'BOY SAAVEDRA', 'MIRIAN LUZ', '0000-00-00', '1', '18825109', 'MIGUEL GRAU 848 MZ.29 LT6- ASCOPE', '2019-06-13 11:04:17', 3, 'INSERTO', NULL, NULL),
(229, 1, 'CASANATAN MENDOZA', 'ALFONSO ALEJANDRO', '0000-00-00', '1', '18822666', 'MIGUEL GRAU #490 Mz. 33 Lt.16 SECTOR PAMPAS CARRERA - ASCOPE', '2019-06-13 11:04:25', 3, 'INSERTO', NULL, NULL),
(230, 1, 'GALVEZ CASANOVA', 'ROBERTO GUSTAVO', '1939-11-18', '1', '18824073', 'MIGUEL GRAU 577 MZ 37 LT10', '2019-06-13 11:07:15', 3, 'INSERTO', NULL, NULL),
(231, 1, 'CASANATAN MENDOZA DE VELEZMORO', 'MIRIAN DORIS', '1956-10-22', '1', '18825610', 'AV. GRAU #466 Mz. 41 Lt 14 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-13 11:12:29', 3, 'INSERTO', NULL, NULL),
(232, 1, 'BUENO RUIZ', 'FRANK JHORDY', '1994-11-06', '1', '73597991', 'BARRIOS ALTOS MZ. 1 LT. 91', '2019-06-13 11:13:29', 2, 'INSERTO', NULL, NULL),
(233, 1, 'CASAS LEON', 'LIDIA ADOLFINA', '1958-09-01', '1', '18826557', 'AV. GRAU #541 Mz. 37 Lt. 6 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-13 11:15:10', 3, 'INSERTO', NULL, NULL),
(234, 1, 'VIGO SANCHEZ', 'LUIS ESBERTO', '1981-02-27', '1', '41399661', 'CM. CARROZABLE L S/N CAS. MONTE SECO RAZURI', '2019-06-13 11:21:37', 2, 'INSERTO', NULL, NULL),
(235, 1, 'MORILLO LEIVA', 'MAURO ENRRIQUE', '1942-02-22', '1', '17882897', 'MIGUEL GRAU 998 MZ 33 LT 6 - ASCOPE', '2019-06-13 11:22:38', 3, 'INSERTO', NULL, NULL),
(236, 1, 'CASTAÑEDA DE PINEDO', 'NORA LINA', '1950-09-23', '1', '17915547', 'MIGUEL GRAU #276 Mz. 276 Lt. 6 SECTOR AA. HH ARROSPIDE MEJIA - ASCOPE', '2019-06-13 11:22:39', 3, 'INSERTO', NULL, NULL),
(237, 1, 'CASTAÑEDA ROMERO', 'TERESA AMELIA', '1941-10-15', '1', '18826546', 'MIGUEL GRAU #272 Mz. 35 Lt. 4 SECTOR AA.HH ARROSPIDE MEJIA', '2019-06-13 11:25:28', 3, 'INSERTO', NULL, NULL),
(238, 1, 'RUIZ MANTILLA', 'JESUS', '1973-10-11', '1', '18890984', 'CALLE LIBERTAD N° 208 - ASCOPE', '2019-06-13 11:25:47', 4, 'INSERTO', NULL, NULL),
(239, 1, 'CABRERA QUERZOLA', 'JOSE ANTONIO', '0000-00-00', '1', '18824752', 'MIGUEL GRAU 666 MZ .33 LT 10', '2019-06-13 11:29:43', 3, 'INSERTO', NULL, NULL),
(240, 1, 'CASTILLO ALVA', 'LUIS ENRIQUE', '0000-00-00', '1', '18826435', 'AV. GRAU #1014 Mz 50 Lt. 4A SECTOR CERCADO - ASCOPE', '2019-06-13 11:32:32', 3, 'INSERTO', NULL, NULL),
(241, 1, 'LEIVA DE DANGELO', 'VIOLETA VIRGINIA', '0000-00-00', '1', '18824320', 'MIGUEL GRAU 469 MZ.38 LT.14 A', '2019-06-13 11:35:26', 3, 'INSERTO', NULL, NULL),
(242, 1, 'ARANDA GARCIA', 'DEYSI EBELYN', '1982-11-30', '1', '41616108', 'C. POBLADO ALTO TRUJILLO BARRIO III MZ. N LT. 37', '2019-06-13 11:39:39', 2, 'INSERTO', NULL, NULL),
(243, 1, 'CASTILLO FUENTES', 'OSWALDO VALDEMAR', '0000-00-00', '1', '18825161', 'MIGUEL GRAU  Mz. 50 Lt. 4 SECTOR CENTRO - ASCOPE', '2019-06-13 11:41:36', 3, 'INSERTO', NULL, NULL),
(244, 1, 'CASTILLO MANTILLA', 'MARIANELA CRUZ', '1950-05-03', '1', '18820477', 'AV. GRAU #830 Mz. 47 Lt. 4 SECTOR CERCADO - ASCOPE', '2019-06-13 11:45:25', 3, 'INSERTO', NULL, NULL),
(245, 1, 'RODRIGUEZ AGUILAR', 'NESTOR BERLY', '1972-05-14', '1', '18117730', '20 DE JUNIO 1025 FLORENCIA DE MORA', '2019-06-13 11:51:25', 2, 'INSERTO', NULL, NULL),
(246, 1, 'CASTILLO PAREDES', 'PABLO GABRIEL', '1944-05-18', '1', '18824252', 'AV GRAU. #1399 Mz. 23 Lt. 7B SECTOR PORTADA DE LA SIERRA - ASCOPE', '2019-06-13 11:52:40', 3, 'INSERTO', NULL, NULL),
(247, 1, 'CASTILLO ROJAS', 'EDWIN CRISTIAN', '0000-00-00', '1', '08168144', 'AV. GRAU Mz.36 Lt. 00 SECTOR AA.HH ARROSPIDE MEJIA -ASCOPE', '2019-06-13 12:01:14', 3, 'INSERTO', NULL, NULL),
(248, 2, 'COMISION DE USUARIOS DE ASCOPE - CU ASCOPE', '', '1994-03-29', '6', '20216182091', 'MIGUEL GRAU 391 MZ 39 LT 13', '2019-06-13 12:03:36', 3, 'INSERTO', NULL, NULL),
(249, 1, 'CASTILLO ALVARES', 'ELCIA BETINA', '1923-06-10', '1', '80197130', 'MIGUEL GRAU # 505 Mz. 37 Lt. 2 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-13 12:08:12', 3, 'INSERTO', NULL, NULL),
(250, 1, 'CONCEPCION PEREZ', 'VICTOR ALFONSO', '0000-00-00', '1', '18849770', 'MIGUEL GRAU 100 MZ.H LT. 1', '2019-06-13 12:12:40', 3, 'INSERTO', NULL, NULL),
(251, 1, 'GUARNIZ COTRINA', 'MOHASIL', '1975-01-15', '1', '44166431', 'FUNDO EL VOLADERO-SAUSAL-CHICAMA', '2019-06-13 12:32:54', 6, 'INSERTO', NULL, NULL),
(252, 1, 'CASTRO RUIZ', 'MARIA NELIDA', '1939-05-25', '1', '18824886', 'MIGUEL GRAU #1124 Mz. 36 Lt. 14 SECTOR CENTRO', '2019-06-13 12:44:35', 3, 'INSERTO', NULL, NULL),
(253, 1, 'CORDOVA MENDEZ', 'LUIS ALBERTO', '1961-04-05', '1', '18825654', 'MIGUEL GRAU 278 MZ.43 LT.12', '2019-06-13 12:47:41', 3, 'INSERTO', NULL, NULL),
(254, 1, 'CORREA ARANA', 'MARIA ELENA', '0000-00-00', '1', '18827904', 'MIGUEL GRAU 58 MZ.37 LT.7 AAHH ARROSPIDE MEJIA -ASCOPE', '2019-06-13 12:50:54', 3, 'INSERTO', NULL, NULL),
(255, 1, 'COSAMALON AMAYA', 'RITA ERCILA', '1949-08-03', '1', '18825667', 'MIGUEL GRAU 64 MZ.37 LT.8', '2019-06-13 12:53:35', 3, 'INSERTO', NULL, NULL),
(256, 1, 'VALDIVIEZO MELENDEZ', 'JAIMITO VICENTE', '1994-09-21', '1', '48648619', 'MZ. 25 LT. 2C AA.HH. NUEVO PORVENIR', '2019-06-13 12:54:41', 2, 'INSERTO', NULL, NULL),
(257, 1, 'RUIZ SANCHEZ', 'FELIPA', '1963-09-20', '1', '18825388', 'CALLE 66 475-LA PLATA ARGENTINA', '2019-06-13 14:05:48', 5, 'INSERTO', NULL, NULL),
(258, 1, 'COTRINA VASQUEZ', 'ISAAC', '0000-00-00', '1', '18821554', 'MIGUEL GRAU 425 MZ.37 LT.6', '2019-06-13 14:12:34', 3, 'INSERTO', NULL, NULL),
(259, 1, 'PEREZ REQUENA', 'JOEL', '0000-00-00', '1', '26958780', 'MIGUEL GRAU 359 MZ.37 LT.7', '2019-06-13 14:16:08', 3, 'INSERTO', NULL, NULL),
(260, 1, 'HOLGUIN NUREÑA', 'BERTHA MAGDALENA', '1963-03-11', '1', '18823192', 'MIGUEL GRAU 498 MZ,41 LT.17  SECTOR PAMPAS DE VENTURA', '2019-06-13 14:19:51', 3, 'INSERTO', NULL, NULL),
(261, 1, 'LEON MARQUINA', 'OLIVIA LUZMILA', '1945-02-03', '1', '17823327', 'CARLOS VACA FLOR 316 - STO. DOMINGUITO - TRUJILLO', '2019-06-13 14:20:05', 3, 'INSERTO', NULL, NULL),
(262, 1, 'CRUZADO VELASQUEZ', 'NORA VIOLETA', '0000-00-00', '1', '18827348', 'MIGUEL GRAU  1081-1461 MZ.37 LT-7 PORTADAS DE LA SIERRA -ASCOPE', '2019-06-13 14:21:24', 3, 'INSERTO', NULL, NULL),
(263, 1, 'CAMPOS LEON', 'SARITA VIRGINIA', '1982-05-18', '1', '41309685', 'PROLONG. NAVARRETE - CAMANA - AREQUIPA', '2019-06-13 14:21:51', 3, 'INSERTO', NULL, NULL),
(264, 1, 'DESCALZI CARRANZA', 'ENRIQUE', '0000-00-00', '1', '17816496', 'MIGUEL GRAU 1117 MZ38 LT02 SECTOR CENTRO', '2019-06-13 14:26:44', 3, 'INSERTO', NULL, NULL),
(265, 1, 'CRUZADO VELASQUEZ', 'VILMA ALICIA', '0000-00-00', '1', '18827230', 'MIGUEL GRAU 1313 MZ.37 LT.2', '2019-06-13 14:27:04', 3, 'INSERTO', NULL, NULL),
(266, 1, 'CHALAN DE ANGULO', 'FLOR DE MARIA', '0000-00-00', '1', '18826683', 'MIGUEL GRAU 175 MZ.37.11', '2019-06-13 14:29:42', 3, 'INSERTO', NULL, NULL),
(267, 1, 'DIAZ DIAZ', 'AGUEDITA HORMECINDA', '0000-00-00', '1', '18835840', 'MIGUEL GRAU S/N MZ38 LT 00 SECTOR PORTADA DE LA SIERRA', '2019-06-13 14:30:41', 3, 'INSERTO', NULL, NULL),
(268, 1, 'CHAVEZ CHAVEZ', 'LUZ DEL CARMEN', '0000-00-00', '1', '18823616', 'MIGUEL GRAU 1299 MZ.24 LT.11', '2019-06-13 14:33:36', 3, 'INSERTO', NULL, NULL),
(269, 1, 'DIAZ LOJE', 'VICTOR MANUEL', '1942-06-28', '1', '18823631', 'MIGUEL GRAU 426 MZ38 LT07', '2019-06-13 14:36:19', 3, 'INSERTO', NULL, NULL),
(270, 1, 'CHUQUIPOMA VIGO', 'VICTOR MANUEL', '0000-00-00', '1', '18822270', 'MIGUEL GRAU 145 MZ.E LT.14', '2019-06-13 14:51:28', 3, 'INSERTO', NULL, NULL),
(271, 1, 'DURAND ACEVEDO', 'LUPO ALEJANDRO', '1954-07-29', '1', '18821387', 'MIGUEL GRAU 398 MZ40 LT15 SECTOR PAMPAS DE CARRERA', '2019-06-13 14:51:42', 3, 'INSERTO', NULL, NULL),
(272, 1, 'CHUNQUE CHUQUIRUNA', 'LUZ ISABEL', '0000-00-00', '1', '40673372', 'MIGUEL GRAU 698 MZ.43 LT .15', '2019-06-13 15:05:44', 3, 'INSERTO', NULL, NULL),
(273, 1, 'GARCIA DE RUIZ', 'SONIA BERTHA', '0000-00-00', '1', '18824738', 'MIGUEL GRAU 1236 MZ51 LT.4', '2019-06-13 15:10:26', 3, 'INSERTO', NULL, NULL),
(274, 1, 'PACHERRES ESTRAVER', 'JUAN MIGUEL', '0000-00-00', '1', '18891433', 'MIGUEL GRAU MZ.43 LT.14', '2019-06-13 15:12:41', 3, 'INSERTO', NULL, NULL),
(275, 1, 'FLORES CORTEZ', 'ANGELICA', '0000-00-00', '1', '18826535', 'MIGUEL GRAU 395 MZ.C-2 LT.15 ASCOPE', '2019-06-13 15:17:49', 3, 'INSERTO', NULL, NULL),
(276, 1, 'GALLARDO MELENDEZ', 'JESUS GUILLERMO', '0000-00-00', '1', '17805894', 'MIGUEL GRAU 634 MZ.43 LT.5A', '2019-06-13 15:19:24', 3, 'INSERTO', NULL, NULL),
(277, 1, 'FLORES CRUZ', 'MARIO', '0000-00-00', '1', '18824709', 'MIGUEL GRAU 1040 MZ.38 LT,10 SECTOR CENTRO ASCOPE', '2019-06-13 15:20:08', 3, 'INSERTO', NULL, NULL),
(278, 1, 'BARRANTES CROSBY', 'CARLOS EDUARDO', '1974-08-25', '1', '10263885', 'ELIAS AGUIRRE 141 MIRAFLORES LIMA', '2019-06-13 15:22:27', 2, 'INSERTO', NULL, NULL),
(279, 1, 'PELAEZ PRETELL', 'NILDA IRENE', '0000-00-00', '1', '18825346', 'MIGUEL GRAU 369 MZ.39 LT.9 SECTOR PAMPAS DE CARRERA-ASCOPE', '2019-06-13 15:23:03', 3, 'INSERTO', NULL, NULL),
(280, 1, 'FLORES DEVERA', 'MARIA REGINA', '0000-00-00', '1', '18823642', 'MIGUEL GRAU 410 MZ41 LT.03 ASCOPE', '2019-06-13 15:25:19', 3, 'INSERTO', NULL, NULL),
(281, 1, 'FULGENCIO JULIAN', 'LEOPOLDO', '0000-00-00', '1', '17989720', 'MIGUEL GRAU 1249 MZ.24 LT.5', '2019-06-13 15:26:17', 3, 'INSERTO', NULL, NULL),
(282, 1, 'RODRIGUEZ FLORES', 'HAYDEE GLADIS', '0000-00-00', '1', '06289545', 'MIGUEL GRAU 655 MZ.36 LT.08 SECTOR CENTRO -  ASCOPE', '2019-06-13 15:28:38', 3, 'INSERTO', NULL, NULL),
(283, 1, 'FLORES ESPEJO', 'ANA TERESA', '1933-07-30', '1', '18820621', 'MIGUEL GRAU 930 MZ.38 LT.4 SECTOR CENTRO - ASCOPE', '2019-06-13 15:31:35', 3, 'INSERTO', NULL, NULL),
(284, 1, 'COSANATAN VDA. DE GARCIA', 'GRISELDA', '1931-02-23', '1', '18824304', 'MIGUEL GRAU 1131 MZ.27 LT.04 SECTOR CENTRO - ASCOPE', '2019-06-13 15:38:40', 3, 'INSERTO', NULL, NULL),
(285, 1, 'FUENTES SUAREZ', 'LUIS GERMAN', '0000-00-00', '1', '18824230', 'MIGUEL GRAU 1337 MZ.23 LT.4', '2019-06-13 15:41:52', 3, 'INSERTO', NULL, NULL),
(286, 1, 'GARCIA SANCHEZ', 'JOSEFINA', '0000-00-00', '1', '18822019', 'MIGUEL GRAU 429 MZ B-2 LT.-07 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-13 15:43:33', 3, 'INSERTO', NULL, NULL),
(287, 1, 'FUENTES QUEVEDO', 'MAXIMO REYBEL', '0000-00-00', '1', '18821080', 'MIGUEL GRAU 1512 MZ.53 LT.5', '2019-06-13 15:48:14', 3, 'INSERTO', NULL, NULL),
(288, 1, 'FLORIAN CASTILLO', 'VICTOR HUMBERTO', '0000-00-00', '1', '18825808', 'MIGUEL GRAU 405 MZ. 38 LT.2', '2019-06-13 15:52:43', 3, 'INSERTO', NULL, NULL),
(289, 1, 'GONZALEZ MORENO', 'WILL FRANCISCO', '0000-00-00', '1', '18822664', 'MIGUEL GRAU 461 MZ. 39 LT.12 - ASCOPE', '2019-06-13 15:53:57', 3, 'INSERTO', NULL, NULL),
(290, 1, 'PITA SALDAÑA', 'EBER ALFREDO', '0000-00-00', '1', '18891583', 'MIGUEL GRAU 401 MZ.39 LT.1', '2019-06-13 15:54:59', 3, 'INSERTO', NULL, NULL),
(291, 1, 'GONZALEZ ROJAS', 'LUZ FRANCISCA', '0000-00-00', '1', '08178637', 'MIGUEL GRAU 290 MZ.I LT.7 SECTOR  AA.HH. ARROSPIDE MEJIA - ASCOPE', '2019-06-13 15:57:08', 3, 'INSERTO', NULL, NULL),
(292, 1, 'FLORES VIGO', 'MANUEL SANTOS', '0000-00-00', '1', '18822068', 'MIGUEL GRAU 347 MZ.39 LT 6B -ASCOPE', '2019-06-13 16:02:26', 3, 'INSERTO', NULL, NULL),
(293, 1, 'TORRES CORDOVA', 'ELIAS LUCAS', '1968-02-12', '1', '16001663', 'MIGUEL GRAU 347 MZ.C02 LT.07 - ASCOPE', '2019-06-13 16:03:38', 3, 'INSERTO', NULL, NULL),
(294, 1, 'FLORES TORRES', 'MARINA', '0000-00-00', '1', '18851450', 'MIGUEL GRAU 440 MZ.15 LT.37-ASCOPE', '2019-06-13 16:03:41', 3, 'INSERTO', NULL, NULL),
(295, 1, 'FLORES SAAVEDRA', 'INES', '0000-00-00', '1', '4494997', 'MIGUEL GRAU 552 MZ. 39 LT8-ASCOPE', '2019-06-13 16:06:13', 3, 'INSERTO', NULL, NULL),
(296, 1, 'MEDINA FLORIAN', 'ROGER ROLANDO', '1977-07-10', '1', '18893003', 'MIGUEL GRAU 818 MZ.47 LT.03 SECTOR CENTRO - ASCOPE', '2019-06-13 16:07:44', 3, 'INSERTO', NULL, NULL),
(297, 1, 'FLORES GONZALES', 'ANTONIO FILOGENES', '0000-00-00', '1', '18824173', 'MIGUEL GRAU 264 MZ.1 LT.5 -ASCOPE', '2019-06-13 16:09:03', 3, 'INSERTO', NULL, NULL),
(298, 1, 'GUEVARA GAMBOA', 'LUIS', '0000-00-00', '1', '18826253', 'MIGUEL GRAU 1073 MZ.39 LT.6 SECTOR CENTRO - ASCOPE', '2019-06-13 16:10:34', 3, 'INSERTO', NULL, NULL),
(299, 1, 'GUEVARA LEZAMA', 'SEBASTIAN ANTENOR', '1970-07-04', '1', '18890675', 'MIGUEL GRAU 213 MZ.F LT.17  SECTOR ARROSPIDE MEJIA - ASOPE', '2019-06-13 16:14:30', 3, 'INSERTO', NULL, NULL),
(300, 1, 'CORNEJO CACERES', 'SANDRO JOSE', '1998-11-12', '1', '74948626', 'CALLE LLOQUE YUPANQUI 255 URB. SANTA MARIA I  II', '2019-06-14 07:46:10', 2, 'INSERTO', NULL, NULL),
(301, 1, 'ALVARADO MONCADA', 'LUIS PRINCIPE', '1967-05-19', '1', '07682315', 'CALLE MIGUEL GRAU 585 CHOCOPE', '2019-06-14 08:05:26', 2, 'INSERTO', NULL, NULL),
(302, 1, 'PAZ VIGO', 'ROBERTO CARLOS', '1984-07-17', '1', '42523969', 'MZ. G LT. 10 C.P. SAMANCA', '2019-06-14 08:15:27', 2, 'INSERTO', NULL, NULL),
(303, 1, 'EVANGELISTA SAAVEDRA', 'ELVIX ALEXANDER', '1977-09-17', '1', '80183340', 'AV. 5 DE ABRIL MZ. 9 LT. 10 PESQUEDA TRUJILLO', '2019-06-14 08:18:09', 2, 'INSERTO', NULL, NULL);
INSERT INTO `persona` (`nPersonaID`, `nPerTipo`, `cPerApellido`, `cPerNombre`, `dPerFecNacimiento`, `cPerDocTipo`, `cPerDocNro`, `cPerDireccion`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cPerTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(304, 2, 'INSTITUTO DE EDUCACION SUPERIOR TECNOLOGICO PUBLICO ASCOPE', '', '2005-05-13', '6', '20481115567', 'AV. MIGUEL GRAU NRO. 1575 (CDRA 15) LA LIBERTAD - ASCOPE - ASCOPE', '2019-06-14 08:21:57', 3, 'MODIFICO', '2020-10-26 21:52:31', 1),
(305, 1, 'HERAS GUEVARA', 'CARMENYULI', '1976-07-16', '1', '18892482', 'AV. GRAU #701 Mz. 35 Lt. 1 SECTOR CERCADO - ASCOPE', '2019-06-14 08:24:44', 3, 'INSERTO', NULL, NULL),
(306, 1, 'TORRES SOLIS', 'ELDER EDWARD', '1985-10-05', '1', '43252583', 'CALLE PACHITEA MZ. E-3 LT. 27A SECTOR PARTE ALTA CASA GRANDE', '2019-06-14 08:25:26', 2, 'INSERTO', NULL, NULL),
(307, 1, 'YSHIKAWA CHAVEZ', 'BEATRIZ VICTORIA Y HERMANA', '0000-00-00', '1', '0002', 'MIGUEL GRAU 1000 MZ.40 LT 1', '2019-06-14 08:26:02', 3, 'INSERTO', NULL, NULL),
(308, 1, 'VASQUEZ CONDOR', 'JEFERSON DAVID', '2001-04-01', '1', '73745875', 'URB. MANUEL AREVALO ETAPA III MZ. C27 LT. 33 LA ESPERANZA', '2019-06-14 08:27:56', 2, 'INSERTO', NULL, NULL),
(309, 1, 'JAVE DE RODRIGUEZ', 'ROSA NOLBERTA', '0000-00-00', '1', '18824034', 'MIGUEL GRAU 306 MZ.C 3  LT 1B', '2019-06-14 08:28:09', 3, 'INSERTO', NULL, NULL),
(310, 1, 'SAAVEDRA TIMANA', 'RAISSA IDELSA ISAIRICK', '0000-00-00', '1', '70678166', 'AV. GRAU #1 Mz. 40 Lt. 1D SECTOR PAMPAS DE CARRERA', '2019-06-14 08:29:50', 3, 'INSERTO', NULL, NULL),
(311, 1, 'CHAVEZ VARGAS', 'LILIANA ELIZABETH', '1974-04-01', '1', '18891456', 'MIGUEL GRAU 326 MZ.40 LT.5', '2019-06-14 08:31:42', 3, 'INSERTO', NULL, NULL),
(312, 1, 'HERAS CHUNQUE', 'JULIO CESAR', '0000-00-00', '1', '18823707', 'PROLONGACION MIGUEL GRAU #50 Mz. G Lt. 6 SECTOR   AA.HH ARROSPIDE MEJIA', '2019-06-14 08:38:56', 3, 'INSERTO', NULL, NULL),
(313, 1, 'GARCIA SIFUENTES', 'LUIS JOSE', '1978-03-07', '1', '40357746', 'AV. CARRION NRO 357-359 TRUJILLO', '2019-06-14 08:42:32', 2, 'INSERTO', NULL, NULL),
(314, 1, 'ESPINOZA VILLANUEVA', 'ANGEL MANUEL', '1995-02-07', '1', '71802451', 'CALLE LOS ANGELES 807 EL PORVENIR', '2019-06-14 08:44:14', 2, 'INSERTO', NULL, NULL),
(315, 1, 'RODRIGUEZ ALEGRE', 'HENRY ADRIAN', '2001-06-07', '1', '77088325', 'SECTOR SAN CARLOS ETAPA II MZ. C LT. 18 LAREDO', '2019-06-14 08:46:39', 2, 'INSERTO', NULL, NULL),
(316, 1, 'VARAS MARTINEZ', 'QUINER VIDAL', '1976-02-06', '1', '19038129', 'CPM ALTO TRUJILLO BARRIO 1A MZ. S LT. 19 EL PORVENIR', '2019-06-14 08:48:32', 2, 'INSERTO', NULL, NULL),
(317, 1, 'LEIVA VELEZMORO', 'LUCY DOLORES', '1959-08-07', '1', '18823101', 'MIGUEL GRAU #587 Mz.37 Lt. 13', '2019-06-14 08:52:05', 3, 'INSERTO', NULL, NULL),
(318, 1, 'TRUJILLO LEYVA', 'SONIA ELISABETH', '1978-02-06', '1', '42053813', 'AV. GRAU # 585 Mz. 13 lT. 37 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 08:56:26', 3, 'INSERTO', NULL, NULL),
(319, 1, 'ORBEGOSO GALLARDO', 'JULIO ENRIQUE', '1961-01-31', '1', '18820486', 'MZ.36-19-URB. WINCHANZAO SECTOR 02-LA ESPERANZA', '2019-06-14 08:56:56', 5, 'INSERTO', NULL, NULL),
(320, 1, 'SANDOVAL RUIZ', 'HERNAN', '1968-12-09', '1', '18856749', 'MZ B LT. 3 COCOLLOPE', '2019-06-14 09:12:12', 2, 'INSERTO', NULL, NULL),
(321, 1, 'LEZAMA PRETEL', 'MARCIANA', '1938-07-12', '1', '18822379', 'MIGUEL GRAU #172 Mz. H Lt.6 SECTOR AA.HH ARROSPIDE MEJIA- ASCOPE', '2019-06-14 09:13:35', 3, 'INSERTO', NULL, NULL),
(322, 1, 'DE LA CRUZ TANTA DE CORTEZ', 'SARA MARIA', '1969-03-11', '1', '18828335', 'CALLE DELICIAS 21 CP ROMA-CASA GRANDE', '2019-06-14 09:15:31', 5, 'INSERTO', NULL, NULL),
(323, 1, 'JIMENEZ OBANDO', 'LUIS TRINIDAD', '1941-06-24', '1', '18847037', 'MIGUEL GRAU 571 MZ.41 LT .9', '2019-06-14 09:16:20', 3, 'INSERTO', NULL, NULL),
(324, 1, 'SAENZ TUFINIO', 'WALTER GUZMARO', '1962-03-20', '1', '07420004', 'CALLE 24 DE JUNIO S/N SECTOR ALTO PERU CHICAMA', '2019-06-14 09:17:11', 2, 'INSERTO', NULL, NULL),
(325, 1, 'DIAZ VILCA', 'ELKE MAGDALENA', '1968-10-04', '1', '18827951', 'MIGUEL GRAU 199 MZ.E LT.9', '2019-06-14 09:17:49', 3, 'INSERTO', NULL, NULL),
(326, 1, 'JULCA PICHEN', 'NORA', '1950-05-24', '1', '18823701', 'MIGUEL GRAU 18 MZ 41 LT 2 SEC ARROSPÌDE MEJIA - ASCOPE', '2019-06-14 09:23:53', 3, 'INSERTO', NULL, NULL),
(327, 1, 'HORNA SOLANO', 'CRISTO ARMANDO', '1980-03-28', '1', '42220954', 'JR. SALAVERRY 230 CHEPEN', '2019-06-14 09:24:45', 2, 'INSERTO', NULL, NULL),
(328, 1, 'CASTILLO VASQUEZ', 'JOSE LUIS', '1967-08-21', '1', '44997448', 'MA 4 LT 22 EL MILAGRO V ETAPA HUANCHACO', '2019-06-14 09:27:13', 2, 'INSERTO', NULL, NULL),
(329, 1, 'COELLO GARCIA', 'JUANA', '1972-03-29', '1', '05616162', 'MIGUEL GRAU 445 MZ.41 LT 10-ASCOPE', '2019-06-14 09:28:50', 3, 'INSERTO', NULL, NULL),
(330, 1, 'POLO CORCUERA', 'LINDA FIORELLA', '1991-04-28', '1', '47278938', 'CALLE URB. WINCHINZAO SECT. 03 MZ 14 LT. 3 LA ESPERANZA', '2019-06-14 09:29:42', 2, 'INSERTO', NULL, NULL),
(331, 1, 'MEDINA PAREDES', 'JAIME GONZALO', '1982-04-18', '1', '42135886', 'FUNDO LA VICTORIA S/N - ASCOPE', '2019-06-14 09:30:39', 4, 'INSERTO', NULL, NULL),
(332, 1, 'ATARAMA ASNARAN', 'MIGUEL HERACLIO', '1968-03-14', '1', '18828072', 'MIGUEL GRAU 724 MZ.46 LT.3 -ASCOPE', '2019-06-14 09:32:42', 3, 'INSERTO', NULL, NULL),
(333, 1, 'LOZADA MOSTACERO', 'TITO ALBERTO', '1943-01-04', '1', '0742592', 'AV GRAU #565 Mz. A3 Lt. 22 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 09:34:24', 3, 'INSERTO', NULL, NULL),
(334, 1, 'CUEVA RIOS', 'MIKEY GALO', '1996-05-08', '1', '76090453', 'CALLE JORGE BASADRE - SECTOR TUPAC AMARU MZ1 LT. 2 EL PORVENIR', '2019-06-14 09:35:56', 2, 'INSERTO', NULL, NULL),
(335, 1, 'LEON ABANTO', 'GERARDO ALFREDO', '1965-09-17', '1', '18822486', 'MIGUEL GRAU 1086 MZ. F6 LT.19', '2019-06-14 09:36:35', 3, 'INSERTO', NULL, NULL),
(336, 1, 'SANCHEZ CUEVA', 'LUIS ALBERTO', '1996-10-13', '1', '77244476', 'CAPIRONA MZ. 26 LT. 09 EL PORVENIR', '2019-06-14 09:37:40', 2, 'INSERTO', NULL, NULL),
(337, 1, 'LUJAN ALONSO', 'SANTOS', '1938-05-04', '1', '1882680', 'MIGUEL GRAU # 812 Mz. 47 Lt. 2 SECTOR CENTRO - ASCOPE', '2019-06-14 09:37:44', 3, 'INSERTO', NULL, NULL),
(338, 1, 'GALLARDO BAUTISTA', 'ENRIQUE', '1965-06-20', '1', '18841969', 'CASERIO RODACOCHA ENCAÑADA CAJANARCA', '2019-06-14 09:39:29', 2, 'INSERTO', NULL, NULL),
(339, 1, 'LEON ARBAIZA', 'GENARO FELIX Y ESPOSA', '0000-00-00', '1', '0003', 'MIGUEL GRAU 530 MZ.37 LT .4', '2019-06-14 09:40:57', 3, 'INSERTO', NULL, NULL),
(340, 1, 'MANTILLA LEON', 'VICTOR', '0000-00-00', '1', '18823904', 'AV GRAU # 1325 Mz. 23 Lt. 3 SECTOR PORTADA DE LA SIERRA - ASCOPE', '2019-06-14 09:41:29', 3, 'INSERTO', NULL, NULL),
(341, 1, 'GARCIA GUARNIZ', 'LUIS GUSTAVO', '1991-06-29', '1', '72132929', 'CL. NEMECIO CACEDA 0067 SECTOR PARTE ALTA CASA GRANDE', '2019-06-14 09:42:18', 2, 'INSERTO', NULL, NULL),
(342, 1, 'VELA CUESTA', 'DAVID ARTURO', '1991-03-24', '1', '47096680', 'CAP. SANTA ROSA MZ. C LT. 03 TRUJILLO', '2019-06-14 09:43:43', 2, 'INSERTO', NULL, NULL),
(343, 1, 'VALENCIA SANCHEZ', 'SUZANNE LISETT', '1984-04-21', '1', '42479096', 'CALLE CAJABAMBA 114  CASA GRANDE', '2019-06-14 09:45:35', 2, 'INSERTO', NULL, NULL),
(344, 1, 'INFANTE MESTANZA', 'RONAL', '1993-03-30', '1', '48015170', 'PP. JJ. EL MILAGRO SEC. 05 MZ I LT. 13', '2019-06-14 09:47:10', 2, 'INSERTO', NULL, NULL),
(345, 1, 'LEON LEON', 'WILSON EMILIO', '1953-06-13', '1', '18088085', 'MIGUEL GRAU 394 MZ.4 LT.14', '2019-06-14 09:48:12', 3, 'INSERTO', NULL, NULL),
(346, 1, 'MANTILLA VILLUANUEVA', 'MAXIMINA', '0000-00-00', '1', '18825337', 'PROLONGACION GRAU Mz. C Lt. 3 - ASCOPE', '2019-06-14 09:48:24', 3, 'INSERTO', NULL, NULL),
(347, 1, 'MANTILLA TANTA', 'LUIS ALEXIS', '1986-05-15', '1', '46488333', 'BQ. MERCADILLO S/N URB. MARISCAL CASTILLA  CASA GRANDE', '2019-06-14 09:49:00', 2, 'INSERTO', NULL, NULL),
(348, 1, 'IBAÑEZ OLIVARES', 'VICTOR HERMES', '1981-03-10', '1', '41628449', 'MZ. 17 LT. 24 ASENT. H. VICTOR RAUL EL PORVENIR', '2019-06-14 09:51:15', 2, 'INSERTO', NULL, NULL),
(349, 1, 'MEDINA MENDO', 'ROMEL HOMERO', '1970-10-02', '1', '1885782', 'MIGUEL GRAU #1255 Mz. 24 Lt.6 SECTOR PORTADA DE LA SIERRA - ASCOPE', '2019-06-14 09:53:51', 3, 'INSERTO', NULL, NULL),
(350, 1, 'CIPRIANO EUSTAQUIO', 'ANGEL', '1956-05-31', '1', '19053406', 'MICAELA DE BASTIDA 2123 EL PORVENIR', '2019-06-14 09:54:24', 2, 'INSERTO', NULL, NULL),
(351, 1, 'MEZA MIGUEL', 'JULIO CESAR', '1984-09-18', '1', '42685969', 'JOSE CRESPO 1795 - A  EL PORVENIR', '2019-06-14 09:56:08', 2, 'INSERTO', NULL, NULL),
(352, 1, 'LAYZA VALDEZ', 'SONIA', '1983-03-23', '1', '41299206', 'BENITO JUAREZ 750-LA ESPERANZA', '2019-06-14 09:58:26', 5, 'INSERTO', NULL, NULL),
(353, 1, 'MARIN SANCHEZ', 'PEDRO EDUARDO', '1947-05-19', '1', '05392283', 'MIGUEL GRAU #233 Mz. F Lt. 14 SECTOR AA.HH ARROSPIDE MEJIA - ASCOPE', '2019-06-14 10:01:16', 3, 'INSERTO', NULL, NULL),
(354, 1, 'MARIN VARGAS', 'SANTOS ADRIANA', '1967-08-26', '1', '18827690', 'MIGUEL GRAU # 465 Mz. 38 Lt. 13 SECTOR PAMPAS DE CARRERA', '2019-06-14 10:05:48', 3, 'INSERTO', NULL, NULL),
(355, 1, 'NAMOC CUESTAS', 'SEGUNDO MATEO', '1971-06-01', '1', '10567433', 'AV. GRAU #424 Mz.41 Lt. 6 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 10:08:54', 3, 'INSERTO', NULL, NULL),
(356, 1, 'ZEVALLOS VARGAS', 'RODOLFO ELI', '1975-02-10', '1', '18892753', 'CALLE DELICIAS 50 - ANEXO ROMA', '2019-06-14 10:13:20', 3, 'INSERTO', NULL, NULL),
(357, 1, 'MARTINEZ ZERPA', 'LIDIA ROSA', '1924-05-08', '1', '1882308', 'MIGUEL GRAU # 416 Mz. 425 Lt. 4 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 10:16:23', 3, 'INSERTO', NULL, NULL),
(358, 1, 'MENDEZ GONZALES', 'HERMOGENES PRESBICTERO', '1962-03-26', '1', '18821325', 'MIGUEL GRAU 387 MZ.39 LT .12', '2019-06-14 10:16:55', 3, 'INSERTO', NULL, NULL),
(359, 1, 'MENDO GUTIERREZ', 'JAIME', '0000-00-00', '1', '32869745', 'MIGUEL GRAU 608 MZ.43 LT .2 - ASCOPE', '2019-06-14 10:19:09', 3, 'INSERTO', NULL, NULL),
(360, 1, 'MOYA RODRIGUEZ', 'LUIS MIGUEL', '1985-10-30', '1', '44718598', 'CALLE JUAN VELASCO 718 SECTOR MIRAFLORES PAIJAN', '2019-06-14 10:22:00', 2, 'INSERTO', NULL, NULL),
(361, 1, 'MENDOZA MORALES', 'WILIANS EDMUNDO', '1960-11-16', '1', '32784337', 'MIGUEL GRAU # 420 Mz. 42 lT. 5 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 10:22:31', 3, 'INSERTO', NULL, NULL),
(362, 1, 'MEDINA VIGO', 'SEGUNDO DELFIN', '1965-03-29', '1', '07839281', 'MIGUEL GRAU # 672 Mz. 43 Lt. 11 SECTOR CENTRO - ASCOPE', '2019-06-14 10:26:10', 3, 'INSERTO', NULL, NULL),
(363, 1, 'MEDINA CUZCO', 'FLORO VALDEMAR', '1928-01-28', '1', '18820263', 'MIGUEL GRAU # 883 Mz. 33 Lt 4 SECTOR CENTRO - ASCOPE', '2019-06-14 10:28:18', 3, 'INSERTO', NULL, NULL),
(364, 1, 'MEDINA CRUZ', 'ROGER ORESTES', '1965-01-25', '1', '18821341', 'CALLE ARICA N°224-ASCOPE', '2019-06-14 10:31:22', 6, 'INSERTO', NULL, NULL),
(365, 1, 'MIRANDA CACERES', 'NELIDA GEORGINA', '0000-00-00', '1', '18825418', 'MIGUEL GRAU 535 MZ.37 LT.5- ASCOPE', '2019-06-14 10:32:56', 3, 'INSERTO', NULL, NULL),
(366, 1, 'MIRANDA FLORES', 'PEDRO', '0000-00-00', '1', '18825925', 'MIGUEL GRAU 1349 MZ.23 LT. 6', '2019-06-14 10:36:55', 3, 'INSERTO', NULL, NULL),
(367, 1, 'MEDINA PLASENCIA', 'SANTOS NOLBERTO', '1939-01-02', '1', '18825364', 'MIGUEL GRAU #857 Mz. 33 Lt. 8 SECTOR CENTRO - ASCOPE', '2019-06-14 10:42:03', 3, 'INSERTO', NULL, NULL),
(368, 1, 'CUEVA PIZAN', 'ISIDORO RICARDINO', '1994-03-10', '1', '48630182', 'ASENT. H. NUEVO JERUSALEM MZ. C LT. 9 LA ESPERANZA', '2019-06-14 10:50:53', 2, 'INSERTO', NULL, NULL),
(369, 1, 'MELENDEZ CABELLOS', 'MARINA FREDESVINDA', '0000-00-00', '1', '18824962', 'AV. GRAU #307 Mz. 39 Lt. 2 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 10:53:38', 3, 'INSERTO', NULL, NULL),
(370, 1, 'MELENDEZ MESIAS', 'VICTOR MARCELINO', '0000-00-00', '1', '06147265', 'PROLONGACION MIGUEL GRAU # 10 Mz. 43 Lt. 1 SECTOR AA.HH ARROSPIDE MEJIA', '2019-06-14 11:06:52', 3, 'INSERTO', NULL, NULL),
(371, 1, 'DAVILA BAZAN', 'IMELDA JANET', '1963-07-08', '1', '18822492', 'GRAU 1137-ASCOPE', '2019-06-14 11:09:27', 5, 'INSERTO', NULL, NULL),
(372, 1, 'SANDOVAL LESCANO', 'MILAGROS SUJEY', '1978-05-20', '1', '18899110', 'CL URUBAMBA 0021 SEC PARTE ALTA-CASA GRANDE', '2019-06-14 11:13:02', 5, 'INSERTO', NULL, NULL),
(373, 1, 'MUÑOZ ARANA', 'HILDELBRANDO JUBENCIO', '0000-00-00', '1', '18849849', 'PROLONGACION GRAU Mz.G Lt. 4 SECTOR AA.HH ARROSPIDE MEJIA', '2019-06-14 11:24:38', 3, 'INSERTO', NULL, NULL),
(374, 1, 'LUJAN NAVARRETE', 'SUSY ROXANA', '1993-08-14', '1', '47994752', 'AA.HH.CATAN N-1-ASCOPE', '2019-06-14 11:24:43', 5, 'INSERTO', NULL, NULL),
(375, 1, 'QUEVEDO PLASENCIA', 'JOSE WILDOR', '1971-11-22', '1', '18081349', 'CALLE 06 DE MARZO NRO 65 CASA GRANDE', '2019-06-14 11:25:45', 2, 'INSERTO', NULL, NULL),
(376, 1, 'MURRUGARRA CABRERA', 'CESAR AGUSTIN', '1945-12-15', '1', '18823853', 'AV. GRAU #1244 Mz.51 Lt. 5 SECTOR PORTADA DE LA SIERRA - ASCOPE', '2019-06-14 11:34:08', 3, 'MODIFICO', '2019-06-17 08:09:34', 3),
(377, 1, 'LOYOLA BRICEÑO', 'ARACELI DEL ROSARIO', '2000-07-15', '1', '49005423', 'AA.HH. CATAN S/N-ASCOPE', '2019-06-14 11:39:12', 5, 'INSERTO', NULL, NULL),
(378, 1, 'NECIOSUP ALCANTARA', 'ROSA', '1945-08-30', '1', '17912132', 'AV. GRAU #1018 Mz. 50 Lt. 5 SECTOR CERCADO - ASCOPE', '2019-06-14 12:03:01', 3, 'INSERTO', NULL, NULL),
(379, 1, 'NUÑEZ NUREÑA', 'LETICIA ANDREA', '1969-11-30', '1', '18891077', 'AV. GRAU #637 Mz. 36 Lt. 06 SECTOR CERCADO - ASCOPE', '2019-06-14 12:10:30', 3, 'INSERTO', NULL, NULL),
(380, 1, 'MOSTACERO SOTO', 'JORGE', '0000-00-00', '1', '18823763', 'MIGUEL GRAU 1098 MZ.50 LT.24', '2019-06-14 12:12:15', 3, 'INSERTO', NULL, NULL),
(381, 1, 'MOSTACERO DAVALOS', 'AUSBERTO', '1964-09-16', '1', '06679923', 'MIGUEL GRAU 297 MZ.F LT 10 - ASCOPE', '2019-06-14 12:13:51', 3, 'INSERTO', NULL, NULL),
(382, 1, 'PALOMINO NAKAMURA', 'MARTHA', '1945-08-28', '1', '18825487', 'MIGUEL GRAU #1010 Mz.50 Lt. 3 SECTOR CENTRO', '2019-06-14 12:14:22', 3, 'INSERTO', NULL, NULL),
(383, 1, 'MENDEZ ALBARRACIN', 'BRUNO LEININ', '1985-03-04', '1', '44395218', 'CALLE ALFONSO UGARTE 137 ASCOPE', '2019-06-14 12:17:24', 2, 'INSERTO', NULL, NULL),
(384, 1, 'PAREDES MURO', 'AURORA SOLEDAD', '0000-00-00', '1', '18989236', 'AV. GRAU #331 Mz. 39 Lt.5 SECTOR PAMPAS DE CARRERA', '2019-06-14 12:19:34', 3, 'INSERTO', NULL, NULL),
(385, 1, 'PRETEL MIRANDA', 'MONICA NOELIA', '0000-00-00', '1', '18891310', 'MIGUEL GRAU 861 MZ.I LOTE 7A', '2019-06-14 12:19:58', 3, 'INSERTO', NULL, NULL),
(386, 1, 'GONZALES DE LA CRUZ', 'KATIA ELIZABETH', '1992-11-22', '1', '72636005', 'CALLE ANDRES MARTELL 0009 INT. A ANEXO ROMA', '2019-06-14 12:20:11', 2, 'INSERTO', NULL, NULL),
(387, 1, 'MORENO HURTADO', 'JHON PETER', '1993-09-09', '1', '47930667', 'JR. MARAÑON ASENT. H. CESAR VALLEJAOS MZ. M LT. 10 CHIMBOTE', '2019-06-14 12:22:01', 2, 'INSERTO', NULL, NULL),
(388, 1, 'RUIZ AMAYA', 'VICTOR FELIX', '0000-00-00', '1', '18823820', 'MIGUEL GRAU 1104 MZ 50 LT.9', '2019-06-14 12:22:54', 3, 'INSERTO', NULL, NULL),
(389, 2, 'PARTIDO APRISTA PERUANO', '', '2001-02-20', '6', '20501723844', 'MIGUEL GRAU #614 Mz.43 Lt. 3 SECTOR CENTRO - ASCOPE', '2019-06-14 12:24:30', 3, 'INSERTO', NULL, NULL),
(390, 1, 'SAENZ QUIROZ', 'ELENA GEORGINA', '0000-00-00', '1', '07236705', 'MIGUEL GRAU 918 MZ. 19 LT.3A', '2019-06-14 12:25:22', 3, 'INSERTO', NULL, NULL),
(391, 1, 'SAENZ DE BAZAN', 'ELSA MAGDALENA', '0000-00-00', '1', '18825752', 'MIGUEL GRAU 918 MZ.49 LT 3B', '2019-06-14 12:26:57', 3, 'INSERTO', NULL, NULL),
(392, 1, 'TIRADO VDA DE PEREZ', 'ANGELICA', '1931-10-19', '1', '18052462', 'MIGUEL GRAU # 1472 Mz 47 Lt 3 SECTOR PORTADA DE LA SIERRA - ASCOPE', '2019-06-14 12:27:20', 3, 'INSERTO', NULL, NULL),
(393, 1, 'PEREZ LOJE', 'WILSON', '1936-06-02', '1', '18825688', 'MIGUEL GRAU # 1062 Mz 29 Lt 9 SECTOR CENTRO - ASCOPE', '2019-06-14 12:31:15', 3, 'INSERTO', NULL, NULL),
(394, 1, 'JULIAN CORDOVA', 'DEYVI ERICK', '1998-10-22', '1', '71278937', 'CASERIO CARATA ANGALLPAMPA', '2019-06-14 12:31:51', 2, 'INSERTO', NULL, NULL),
(395, 1, 'PEREZ PAREDES', 'ROSARIO DEL PILAR', '1966-07-05', '1', '18825093', 'AV. GRAU #772 Mz. 46 Lt. 7 SECTOR CERCADO - ASCOPE', '2019-06-14 12:36:19', 3, 'INSERTO', NULL, NULL),
(396, 1, 'ALFARO SANCHEZ', 'DARWIN ALAIN', '0000-00-00', '1', '47660496', 'URB. LA RINCONADA MZ. 17 LT. 36 TRUJILLO', '2019-06-14 12:36:24', 2, 'INSERTO', NULL, NULL),
(397, 1, 'PEREZ PAREDES', 'VICTOR HUMBERTO', '1964-04-06', '1', '18827197', 'AV. GRAU # 760 Mz. 35 Lt.4  SECTOR CERCADO - ASCOPE', '2019-06-14 12:38:56', 3, 'INSERTO', NULL, NULL),
(398, 1, 'PEREZ TELLO', 'WILFREDO', '1934-04-12', '1', '18820204', 'MIGUEL GRAU#760 Mz B2 Lt. 14 SECTOR CENTRO - ASCOPE', '2019-06-14 12:42:44', 3, 'INSERTO', NULL, NULL),
(399, 1, 'PLASENCIA DE RODRIGUEZ', 'JUANA ROSA', '1958-04-18', '1', '18827031', 'MIGUEL GRAU #365 Mz, 39 Lt. 8 SECTOR PAMPAS DE CARRERA', '2019-06-14 12:57:15', 3, 'INSERTO', NULL, NULL),
(400, 1, 'PLASENCIA UGAZ', 'JOSE ROSARIO', '1962-12-08', '1', '18825483', 'MIGUEL GRAU #494 Mz. 49 Lt17 SECTOR PAMPAS DE CARRERA - ASCOPE', '2019-06-14 12:59:43', 3, 'INSERTO', NULL, NULL),
(401, 1, 'RABANAL ALIAGA', 'SALOMON', '0000-00-00', '1', '18823630', 'MIGUEL GRAU 80  MZ.G LT.10', '2019-06-14 14:09:08', 3, 'INSERTO', NULL, NULL),
(402, 1, 'RAICO ALVITRES', 'ALICIA GIOVANA', '0000-00-00', '1', '18825716', 'MIGUEL GRAU 316 MZ40 LT.3', '2019-06-14 14:11:25', 3, 'INSERTO', NULL, NULL),
(403, 1, 'RAMIREZ VILLAR', 'ELIO MARINO', '0000-00-00', '1', '09228171', 'MIGUEL GRAU 912 MZ49 LT2B', '2019-06-14 14:12:51', 3, 'INSERTO', NULL, NULL),
(404, 1, 'REQUELME RUIZ', 'CECILIA ELIANA', '0000-00-00', '1', '42725082', 'MIGUEL GRAU 1030 MZ.50 LT.8', '2019-06-14 14:14:23', 3, 'INSERTO', NULL, NULL),
(405, 1, 'REQUELME RUIZ', 'GUADALUPE TEONILA', '0000-00-00', '1', '40371329', 'MIGUEL GRAU 912 MZ.49 LT.2B', '2019-06-14 14:17:13', 3, 'INSERTO', NULL, NULL),
(406, 1, 'ANGULO DE RIOS', 'ELVIRA', '0000-00-00', '1', '18160805', 'MIGUEL GRAU 481 MZ.50 LT.15', '2019-06-14 14:19:36', 3, 'INSERTO', NULL, NULL),
(407, 1, 'VIGO PEREZ', 'MARLON JAIR', '1996-02-18', '1', '76992011', 'CALLE SAN MARTIN 300 SECTOR MIRAFLORES PAIJAN', '2019-06-14 14:21:01', 2, 'INSERTO', NULL, NULL),
(408, 1, 'RIOS MARIN', 'ALFREDO AUGUSTO', '0000-00-00', '1', '18827123', 'MIGUEL GRAU 872-860 MZ.47 LT.7', '2019-06-14 14:23:20', 3, 'INSERTO', NULL, NULL),
(409, 1, 'RIVERO VDA DE ROMERO', 'ARMIDA PERPETUA', '0000-00-00', '1', '18825860', 'MIGUEL GRAU 493 MZ.38 LT.16A', '2019-06-14 14:25:47', 3, 'INSERTO', NULL, NULL),
(410, 1, 'RODRIGUEZ ABANTO', 'VICTOR MANUEL', '0000-00-00', '1', '80179143', 'MIGUEL GRAU 118 MZ.H LT.16', '2019-06-14 14:30:12', 3, 'INSERTO', NULL, NULL),
(411, 1, 'ROJAS ARRELUCEA', 'MANUEL ADOLFO', '0000-00-00', '1', '19215315', 'MIGUEL GRAU 1026 MZ .50 LT .7-ASCOPE', '2019-06-14 14:33:17', 3, 'MODIFICO', '2019-06-17 08:19:32', 3),
(412, 1, 'PLASENCIA COSME', 'GUILLERMO ARNALDO', '1987-03-31', '1', '44512804', 'CALLE BOLOGNESI 313 CHOCOPE', '2019-06-14 14:37:17', 2, 'INSERTO', NULL, NULL),
(413, 1, 'RODRIGUEZ VIGO', 'HUMBERTO RAMIRO', '1965-01-08', '1', '18892752', 'MIGUEL GRAU 115 MZ. C2 LT. 15A', '2019-06-14 14:40:23', 3, 'INSERTO', NULL, NULL),
(414, 1, 'ULLOA PINILLOS', 'LUIS FERNANDO', '1997-01-04', '1', '70569595', 'URB. EL PARAISO MZ. G LT. 10 TRUJILLO', '2019-06-14 14:57:34', 2, 'INSERTO', NULL, NULL),
(415, 1, 'ROMERO RIVERO', 'EDITH YOVANNI', '1967-09-21', '1', '18825861', 'CALLE GRAU N° 1301- ASCOPE - PORTADA DE LA SIERRA', '2019-06-14 15:28:32', 4, 'MODIFICO', '2019-06-17 08:47:32', 3),
(416, 1, 'PORTILLA LEON DE ALVA', 'YSABEL', '1929-04-28', '1', '18820268', 'MIGUEL GRAU 1082 MZ.50 LT.20', '2019-06-14 15:28:47', 3, 'INSERTO', NULL, NULL),
(417, 1, 'ROQUE ANGULO VDA DE PRADO', 'MARIA ISABEL', '1935-09-14', '1', '18853697', 'MIGUEL GRAU 437 MZ.38 LT.9', '2019-06-14 15:32:31', 3, 'INSERTO', NULL, NULL),
(418, 1, 'PRETEL ANGULO', 'FELIX EDILBERTO', '0000-00-00', '1', '18826463', 'MIGUEL GRAU 1155 MZ.27 LT.7', '2019-06-14 15:35:20', 3, 'INSERTO', NULL, NULL),
(419, 1, 'MEDINA VARGAS', 'ROLLY JOSE', '1984-08-14', '1', '42705370', 'CALLE MIGUEL GRAU 615 ASCOPE', '2019-06-14 15:54:43', 2, 'INSERTO', NULL, NULL),
(420, 1, 'CASTILLO FLORES', 'EDWUAR', '1988-02-22', '1', '44946244', 'AV. SANTA 454 LA INTENDENCIA TRUJILLO', '2019-06-17 07:46:54', 2, 'INSERTO', NULL, NULL),
(421, 1, 'TORRES SILVA', 'RUBEN OCTAVIO', '1986-05-20', '1', '43749901', 'ALFONSO UGARTE S/N MAGDALENA DE CAO', '2019-06-17 08:20:16', 2, 'INSERTO', NULL, NULL),
(422, 1, 'RODRIGUEZ RODRIGUEZ', 'ROSA MARGARITA', '0000-00-00', '1', '18021838', 'MIGUEL GRAU 596 MZ. 37 LT. 16', '2019-06-17 08:31:09', 3, 'INSERTO', NULL, NULL),
(423, 1, 'ROMERO PAREDES DE MANTILLA', 'BRIGIDA BELGICA', '1962-01-02', '1', '18892638', 'MIGUEL GRAU MZ.F LT.10A  AA.HH. ARROSPIDE MEJIA', '2019-06-17 08:39:53', 3, 'INSERTO', NULL, NULL),
(424, 1, 'VALDIVIA CHAUCA', 'ERLIN WILLIAM', '2001-06-10', '1', '75696436', 'CA JOSE BEJAR 640 EL PORVENIR', '2019-06-17 08:40:16', 2, 'INSERTO', NULL, NULL),
(425, 1, 'NIETO CONTRERAS', 'CARLOS DAVID', '1998-07-19', '1', '70677443', 'MZ. PAULA DEL CARPIO 23 URB. LAS GARDENIAS', '2019-06-17 08:42:09', 2, 'INSERTO', NULL, NULL),
(426, 1, 'MUÑOZ SANTISTEBAN', 'VICTOR PACIFICO', '0000-00-00', '1', '27678004', 'MIGUEL GRAU 700 MZ .46 LT 1', '2019-06-17 08:43:32', 3, 'INSERTO', NULL, NULL),
(427, 1, 'MEDINA VIGO', 'ISELA LUZ', '0000-00-00', '1', '07848989', 'MIGUEL GRAU 679 MZ.36 LT.11', '2019-06-17 08:55:15', 3, 'INSERTO', NULL, NULL),
(428, 1, 'CALDERON RABINES', 'RONALL JORGE', '1981-09-14', '1', '42098781', 'ALEXANDER PETTION 475 LA ESPERANZA', '2019-06-17 09:01:00', 2, 'INSERTO', NULL, NULL),
(429, 1, 'ROQUE ANGULO', 'CARMEN PERPETUA', '0000-00-00', '1', '18825481', 'MIGUEL GRAU 684 MZ.51 LT.13 SECTOR CENTRO', '2019-06-17 09:01:27', 3, 'INSERTO', NULL, NULL),
(430, 2, 'SOCIEDAD DE BENEFICENCIA DE TRUJILLO', '', '1993-05-06', '6', '20132067831', 'MIGUEL GRAU 1137 MZ E LT 5- ASCOPE', '2019-06-17 09:06:59', 3, 'INSERTO', NULL, NULL),
(431, 1, 'RUIZ CERDAN', 'GLADYS HAYDEE Y HERMANOS', '0000-00-00', '1', '003', 'AV. GRAU 1230 MZ.51  LT. 03 SECTOR CERCADO', '2019-06-17 09:13:24', 3, 'INSERTO', NULL, NULL),
(432, 1, 'RODRIGUEZ VACA', 'ALAN JOSELITO', '1995-04-30', '1', '48712258', 'URB. 8 DE SETIEMBRE MZ. 3 LT. 02 CASA GRANDE', '2019-06-17 09:14:30', 2, 'INSERTO', NULL, NULL),
(433, 1, 'TAFUR SORIA', 'SANTOS FRANCISCO', '1959-12-03', '1', '18854219', 'MOCHE 261 ASCOPE', '2019-06-17 09:16:23', 2, 'INSERTO', NULL, NULL),
(434, 1, 'RUIZ MALCA', 'ROSA ELVIRA', '0000-00-00', '1', '18827350', 'MIGUEL GRAU 1089 MZ. 29 LT.08 SECTOR CENTRO', '2019-06-17 09:18:21', 3, 'INSERTO', NULL, NULL),
(435, 1, 'MELGAREJO BRICEÑO', 'JUAN', '1991-09-09', '1', '47024728', 'MZ. M LT. 07 ASENT. H. JESUS OROPESA CHONTA', '2019-06-17 09:19:11', 2, 'INSERTO', NULL, NULL),
(436, 1, 'HUACCHA CARRANZA', 'JULIO CESAR', '1987-10-21', '1', '44633915', 'CALLE SANTA CLARA 2 ANEXO SANTA CLARA', '2019-06-17 09:24:32', 2, 'INSERTO', NULL, NULL),
(437, 1, 'SAAVEDRA MARREROS', 'BENITO BUENAVENTURA', '0000-00-00', '1', '18854028', 'MIGUEL GRAU 381  MZ.51  LT. 11 - PAMPAS DE CARRERA', '2019-06-17 09:29:02', 3, 'INSERTO', NULL, NULL),
(438, 1, 'SANCHEZ RUIZ', 'ROSA ELENA', '0000-00-00', '1', '18827156', 'MIGUEL GRAU 126 MZ 24 LT 7A', '2019-06-17 09:30:10', 3, 'INSERTO', NULL, NULL),
(439, 1, 'TELLO CORREA', 'MILTON ARNALDO', '0000-00-00', '1', '80300032', 'MIGUEL GRAU 341 MZ.39 LT.6A  - PAMPAS DE CARRERA', '2019-06-17 09:32:06', 3, 'INSERTO', NULL, NULL),
(440, 1, 'SANCHEZ DE RIOS', 'HILDA VICTORIA', '0000-00-00', '1', '18826073', 'MIGUEL GRAU 873 MZ 33 LT 10', '2019-06-17 09:32:59', 3, 'INSERTO', NULL, NULL),
(441, 1, 'VALDERRAMA HUINGO', 'JERSON ENRIQUE', '1993-05-09', '1', '70678104', 'CALLE LIMA 34 ANEXO ROMA CASA GRANDE', '2019-06-17 09:39:15', 2, 'INSERTO', NULL, NULL),
(442, 1, 'GARCIA ALVARADO', 'JOHNATAN DEMETRIO', '1992-01-25', '1', '70017416', 'ALFONSO UAGARTE 646 TAYABAMBA', '2019-06-17 09:41:05', 2, 'INSERTO', NULL, NULL),
(443, 1, 'PLASENCIA SAAVEDRA', 'MILAGROS BRIGITH', '0000-00-00', '1', '72687256', 'MIGUEL GRAU 300 MZ.40 LT.1A', '2019-06-17 09:45:51', 3, 'INSERTO', NULL, NULL),
(444, 1, 'VASQUEZ BUENO', 'ROSA ISABEL', '1971-04-05', '1', '18890687', 'FRANCISCO BOLOGNESI 480-ASCOPE', '2019-06-17 09:49:36', 5, 'INSERTO', NULL, NULL),
(445, 1, 'SAENZ GUTIERREZ', 'SUSANA', '0000-00-00', '1', '18826567', 'MIGUEL GRAU 557 MZ. 52 LT. 8B', '2019-06-17 09:58:24', 3, 'INSERTO', NULL, NULL),
(446, 1, 'SALAS CAMPOS', 'WALTER EVERSY', '1976-09-04', '1', '18861791', 'MIGUEL GRAU 325 - MAGDALENA DE CAO', '2019-06-17 10:03:51', 3, 'MODIFICO', '2019-06-17 10:04:33', 3),
(447, 1, 'RUIZ MEDINA DE ALARCON', 'LIDA LEOVINA', '1960-09-07', '1', '18825437', 'TACNA S/N MZ.64 LT.15A -ASCOPE', '2019-06-17 10:04:18', 3, 'INSERTO', NULL, NULL),
(448, 1, 'CHACON GONZALES', 'TEOFILO ROSELL', '1950-03-05', '1', '18839967', 'CALLE LIBERTAD 65 BARRIO BAJO CASA GRANDE', '2019-06-17 10:04:37', 2, 'INSERTO', NULL, NULL),
(449, 1, 'FULGENCIO SACRAMENTO', 'ANELIDA', '1961-04-15', '1', '18191076', 'MZ. F LT.2 EL MILAGRO SECTOR 6A-HUANCHACO', '2019-06-17 10:07:18', 5, 'INSERTO', NULL, NULL),
(450, 1, 'COBEÑAS OJEDA', 'MIGUEL ANGEL', '1993-08-28', '1', '72537032', 'URB. VILLA HUAMACHUCO MZ. LL LT. 4 LA ESPERANZA', '2019-06-17 10:08:25', 2, 'INSERTO', NULL, NULL),
(451, 1, 'NICASIO GARCIA', 'LUIS JOEL', '1996-10-19', '1', '73703608', 'CALLE SALAVERRY 415 SECTOR JORGE CHAVEZ TRUJILLO', '2019-06-17 10:17:41', 2, 'INSERTO', NULL, NULL),
(452, 1, 'URTEAGA CACHAY', 'MARIO ROBERTO', '1997-08-25', '1', '75061810', 'ASENT.H. VICTOR RAUL S/N (ASCOPE)', '2019-06-17 10:22:47', 5, 'INSERTO', NULL, NULL),
(453, 1, 'SALAZAR GAMBOA', 'SANTOS VICTORIA', '0000-00-00', '1', '18824847', 'MIGUEL GRAU 257 MZ.F LT.12 A.A.HH. ARROSPIDE MEJIA', '2019-06-17 10:24:24', 3, 'INSERTO', NULL, NULL),
(454, 1, 'MUÑOZ RIOS', 'JOHNY ALBERTO', '1992-03-14', '1', '46921010', 'CALLE SANJON S/N C.PM. PUENTE VIRU', '2019-06-17 10:28:47', 2, 'INSERTO', NULL, NULL),
(455, 1, 'SALDAÑA CAIGUARAY', 'JOSE OSWALDO', '0000-00-00', '1', '18892396', 'MIGUEL GRAU 837 MZ.33 LT.5 - SECTOR CENTRO', '2019-06-17 10:29:55', 3, 'INSERTO', NULL, NULL),
(456, 1, 'SOLANO TERRONES', 'SUSANA NEREYDA', '0000-00-00', '1', '18820613', 'MIGUEL GRAU 712 MZ.46 LT.2 SECTOR CENTRO', '2019-06-17 10:45:24', 3, 'MODIFICO', '2019-06-17 10:51:11', 3),
(457, 1, 'PORTAL CHILON', 'MARIA IRENE', '1967-03-25', '1', '18855504', 'CALLE RAMON CASTILLA S/N POSTE BLANCO-PAIJAN', '2019-06-17 10:49:35', 5, 'INSERTO', NULL, NULL),
(458, 1, 'SANCHEZ RIOS', 'HILDA VICTORIA', '0000-00-00', '1', '18828670', 'MIGUEL GRAU 898 MZ. 53 A LT.9', '2019-06-17 10:52:48', 3, 'INSERTO', NULL, NULL),
(459, 1, 'CASTILLO HERRERA', 'JOSE ALBERTO', '1982-08-02', '1', '41363010', 'JR. JOSE CASTELLI 1420 LA ESPERANZA', '2019-06-17 10:53:09', 2, 'INSERTO', NULL, NULL),
(460, 1, 'CAICEDO MONTENEGRO', 'JOSIAS ABEL', '1990-10-25', '1', '46603077', 'BLOCK B 121 URB. MERCADO LA LIBERTAD TRUJILLO', '2019-06-17 11:01:08', 2, 'INSERTO', NULL, NULL),
(461, 1, 'SOTO RUIZ', 'JULIO DANIEL', '0000-00-00', '1', '18891683', 'MIGUEL GRAU 529 MZ.42 LT.7', '2019-06-17 11:01:41', 3, 'INSERTO', NULL, NULL),
(462, 1, 'RUIZ CERDAN', 'FLOR DE MARÍA Y HERMANOS', '0000-00-00', '1', '004', 'MIGUEL GRAU 1132 MZ. F LT. 16 SECTOR CENTRO', '2019-06-17 11:13:40', 3, 'INSERTO', NULL, NULL),
(463, 1, 'OLGUIN CARRANZA', 'HERIBERTO', '1954-04-20', '1', '18861150', 'BOLOGNESI 500 MAGDALENA DE CAO', '2019-06-17 11:13:59', 2, 'INSERTO', NULL, NULL),
(464, 1, 'CARRASCO LABRIN', 'JIMMY RONALD', '1981-04-25', '1', '41141918', 'CALLE INDEPENDENCIA N° 302 - CHICLAYO', '2019-06-17 11:20:26', 4, 'INSERTO', NULL, NULL),
(465, 1, 'TERRONES LUCANO', 'MARCO POLO', '1998-03-03', '1', '77032581', 'CALLE SANTIAGO DE CHUCO 123 CASA GRANDE', '2019-06-17 11:22:21', 2, 'INSERTO', NULL, NULL),
(466, 1, 'PEREZ VALLADARES', 'MICAL JAEL', '1987-10-23', '1', '47251658', 'JR. BAZAR 91 SECTOR CARTAVIO SANTIAGO DE CAO', '2019-06-17 11:50:17', 2, 'INSERTO', NULL, NULL),
(467, 1, 'PINILLOS GARCIA', 'LUIS GUSTAVO', '1990-01-15', '1', '46141066', 'CALLE 08 DE SETIEMBRE 376 FLORENCIA DE MORA', '2019-06-17 11:52:04', 2, 'INSERTO', NULL, NULL),
(468, 1, 'CHAUCA FERNANDEZ', 'PEDRO GREGORIO', '1946-09-03', '1', '18893682', 'AA. HH. LUIS ALBERTO SANCHEZ - ASCOPE', '2019-06-17 12:04:49', 4, 'INSERTO', NULL, NULL),
(469, 2, 'COMERCIO Y TRANSPORTES DA-MON-ING- S.A.C.', '', '2013-03-20', '6', '20552109938', 'MIGUEL GRAU 372 MZ. 47 LT.11- ASCOPE', '2019-06-17 12:17:58', 3, 'INSERTO', NULL, NULL),
(470, 1, 'CHIGNE ROSAS', 'FREDDY JHONATAN', '1988-07-07', '1', '45335214', 'D PUESTO 7 MDO LA HERMELINDA 1ER NIVEL TRUJILLO', '2019-06-17 12:20:57', 2, 'INSERTO', NULL, NULL),
(471, 1, 'VITTERI RODRIGUEZ', 'HILDA SUSANA', '1961-12-26', '1', '17908944', 'AGUAMARINA 122 DPTO.302 URB. SANTA INES-TRUJILLO', '2019-06-17 12:39:38', 5, 'INSERTO', NULL, NULL),
(472, 1, 'CORREO MENDOZA', 'JOSE LORENZO', '0000-00-00', '1', '18823837', 'MIGUEL GRAU 454 MZ.41 LT.12', '2019-06-17 12:40:41', 3, 'INSERTO', NULL, NULL),
(473, 1, 'PRETEL PAREDES', 'KATHERINE LISBET', '1982-08-10', '1', '73126907', 'MIGUEL GRAU  1401 MZ.15 LT.25B - PORTADA DE LA SIERRA', '2019-06-17 12:42:24', 3, 'INSERTO', NULL, NULL),
(474, 1, 'SALDAÑA DIAZ', 'SEGUNDO BALTAZAR', '0000-00-00', '1', '18823052', 'MIGUEL GRAU 1125 MZ.27 LT.3', '2019-06-17 12:43:39', 3, 'INSERTO', NULL, NULL),
(475, 1, 'CUEVA TERAN', 'AUGUSTO MIGUEL', '1960-09-29', '1', '05715221', 'MZ. B 31 LOTE 10 M.  AREVALO II ATAPA LA ESPERANZA', '2019-06-17 12:45:16', 2, 'INSERTO', NULL, NULL),
(476, 1, 'ACEVEDO RODRIGUEZ', 'MARIA DEL ROSARIO', '1981-05-31', '1', '40967800', 'MIGUEL GRAU 460 MZ.G LT.13 - PAMPAS DE CARRERA', '2019-06-17 12:45:51', 3, 'INSERTO', NULL, NULL),
(477, 1, 'REYES CRISOLOGO', 'RONEL', '1972-11-23', '1', '26955539', 'MZ. J LT. 27 RAMON CASTILLA HUANCHACO TRUJILLO', '2019-06-17 12:51:12', 2, 'INSERTO', NULL, NULL),
(478, 1, 'ROMERO MIÑANO', 'CARLOS EDUARDO', '1983-04-26', '1', '41692146', 'MZ. T3 LT. 25 URB. SAN ANDRES 5TA ETAPA VICTOR LARCO HERRERA', '2019-06-17 12:55:21', 2, 'INSERTO', NULL, NULL),
(479, 1, 'VILLANUEVA MONTOYA', 'EDGAR SAUL', '1991-07-14', '1', '70833216', 'MIGUEL GRAU 390 MZ. F. LT.13', '2019-06-17 12:57:15', 3, 'INSERTO', NULL, NULL),
(480, 1, 'MENA SULLCA', 'HILARIO RAUL', '1948-01-14', '1', '18196845', 'PJE. HOYOS RUBIO 130 TUPAC CAMARU LARCO HERRERA', '2019-06-17 12:59:40', 2, 'INSERTO', NULL, NULL),
(481, 1, 'MUÑOZ NARRO', 'ECKESON MERARDO', '1992-10-17', '1', '47399597', 'CASERIO PROGRESO COLON CASCAS', '2019-06-17 13:02:05', 2, 'MODIFICO', '2019-06-17 14:16:26', 2),
(482, 1, 'QUIROZ VILLANUEVA', 'AZUCENA MARIA MAGDALENA', '1988-02-04', '1', '44983963', 'MZ. 29 LT 5 MANUEL AREVALO II ETAPA LA ESPERANZA', '2019-06-17 14:05:10', 2, 'INSERTO', NULL, NULL),
(483, 1, 'DANGELO LEYVA', 'FRANCISCO GIOVANNI', '0000-00-00', '1', '41159811', 'MIGUEL GRAU 576 MZ.F LT.11 - PAMPAS DE CARRERA', '2019-06-17 14:14:24', 3, 'INSERTO', NULL, NULL),
(484, 1, 'ARTEAGA RIOS', 'LUISA JULIA', '1954-10-11', '1', '18820218', 'AYACUCHO 425-ASCOPE', '2019-06-17 14:23:42', 5, 'INSERTO', NULL, NULL),
(485, 1, 'MARIN NECIOSUP', 'MABEL ELENA', '1978-07-21', '1', '18893353', 'MIGUEL GRAU 1065 MZ.50 LT.5 SECTOR CENTRO', '2019-06-17 14:24:15', 3, 'INSERTO', NULL, NULL),
(486, 1, 'MEDINA RODRIGUEZ', 'SALUSTIANO', '1987-04-16', '1', '44359663', 'CA. SAN ANDRES 272 SEC. ALTO MOCHE', '2019-06-17 14:24:28', 2, 'INSERTO', NULL, NULL),
(487, 1, 'SANCHEZ AHUILAR', 'MIGUEL VALERIO', '1945-12-09', '1', '18827327', 'BOLOGNESI 845-ASCOPE', '2019-06-17 14:25:51', 5, 'INSERTO', NULL, NULL),
(488, 1, 'TISNADO NUÑEZ', 'PABLO ISIDRO', '0000-00-00', '1', '18825045', 'MIGUEL GRAU 517 MZ.37 LT.3 - PAMPAS DE CARRERA', '2019-06-17 14:35:39', 3, 'INSERTO', NULL, NULL),
(489, 1, 'FLORES CALDERON', 'JOSE LUIS', '1983-07-15', '1', '42076422', 'CALLE GRAU N° 930 - ASCOPE', '2019-06-17 14:38:07', 4, 'INSERTO', NULL, NULL),
(490, 1, 'TORRES CORDOVA', 'LUISA', '0000-00-00', '1', '18824237', 'MIGUEL  GRAU 1078-1170 MZ. H LT.15 SECTOR CENTRO', '2019-06-17 14:45:44', 3, 'INSERTO', NULL, NULL),
(491, 1, 'VALERA DURAND', 'CESAR HUMBERTO', '1974-09-24', '1', '18891844', 'MIGUEL GRAU 430 MZ.41 LT.8 - PAMPAS DE CARRERA', '2019-06-17 14:56:23', 3, 'INSERTO', NULL, NULL),
(492, 1, 'VALLEJOS INGA', 'JOSE MARIA', '0000-00-00', '1', '18820011', 'MIGUEL GRAU 813 MZ.33 H LT. 2 - SECTOR CENTRO', '2019-06-17 15:03:02', 3, 'INSERTO', NULL, NULL),
(493, 1, 'ALVAREZ BALVIN', 'LUIS ALBERTO', '1994-01-19', '1', '48520874', 'URB. MIGUEL GRAU ETAOA I MZ. E LT. 17 CASA GRANDE', '2019-06-17 15:05:01', 2, 'INSERTO', NULL, NULL),
(494, 1, 'VARGAS ALFARO', 'ELSA SOFIA', '0000-00-00', '1', '18822386', 'MIGUEL GRAU 478 MZ. 41 LT.15B', '2019-06-17 15:09:46', 3, 'INSERTO', NULL, NULL),
(495, 1, 'VARGAS VIGO', '18826715', '0000-00-00', '1', '18826715', 'MIGUEL GRAU 409 MZ. I LT. 3', '2019-06-17 15:18:38', 3, 'INSERTO', NULL, NULL),
(496, 1, 'MERCADO CHOMBA', 'GIANCARLO', '0000-00-00', '1', '46109092', 'LA PERLA SAN JOSE DE SANTA INES  MZ C LT .18', '2019-06-17 15:18:56', 3, 'INSERTO', NULL, NULL),
(497, 1, 'VARGAS VILLANUEVA DE TERRON', 'BETTY MARCELA', '0000-00-00', '1', '18826721', 'MIGUEL GRAU 378 MZ. 40 LT.12 PAMPAS DE CARRERA', '2019-06-17 15:23:42', 3, 'MODIFICO', '2019-06-17 15:24:21', 3),
(498, 1, 'ALVA SALAZAR DE MENDOZA', 'NORMA ALICIA', '0000-00-00', '1', '18826876', 'MIGUEL GRAU 800-806 MZ.47I LT.1 - SECTOR CENTRO', '2019-06-17 15:32:43', 3, 'INSERTO', NULL, NULL),
(499, 1, 'VIGO FUENTES VDA DE MEDIN', 'OLGA CONSUELO', '0000-00-00', '1', '18825650', 'MIGUEL GRAU 673 MZ.0 LT.10', '2019-06-17 15:51:43', 3, 'INSERTO', NULL, NULL),
(500, 1, 'OREZZOLI AICARDI', 'GIOVANNA MARIA', '1971-11-11', '1', '09339560', 'SANTA MARGARITA 285 DPTO 501-SAN ISIDRO-LIMA', '2019-06-17 15:59:05', 5, 'INSERTO', NULL, NULL),
(501, 1, 'AVALOS HUACCHA', 'LUCIA MELVA', '0000-00-00', '1', '18827956', 'BOLOGNESI 249 MZ. D LT.14', '2019-06-17 16:13:43', 3, 'INSERTO', NULL, NULL),
(502, 1, 'ALVARADO PANTOJA', 'DAVID', '1988-10-20', '1', '45965657', 'CALLE AYACUCHO 424 A URB VISTA ALEGRA VICTOR LARCO HERRERA', '2019-06-18 07:58:50', 2, 'INSERTO', NULL, NULL),
(503, 1, 'YEPEZ VDA. DE GUTIERREZ', 'GRACIELA', '1948-09-21', '1', '18826397', 'FRANCISCO BOLOGNESI - 421-ASCOPE', '2019-06-18 08:51:58', 5, 'INSERTO', NULL, NULL),
(504, 1, 'VILCHEZ CENIZARIO', 'WILLIAN DEL SOLAR', '1988-05-15', '1', '45036715', 'JULIA CODEZIDO MZ. R LT. 24A URB. SANTO DOMINGUITO TRUJILLO', '2019-06-18 09:20:19', 2, 'INSERTO', NULL, NULL),
(505, 1, 'BOBADILLA NUREÑA', 'CARLOS ANTONIO', '1985-01-20', '1', '42826414', 'CALLE INDEPENDENCIA 323-ASCOPE', '2019-06-18 09:27:41', 5, 'INSERTO', NULL, NULL),
(506, 1, 'FLORIAN GARCIA', 'ROSA ELVIRA', '1951-10-08', '1', '06576138', 'URB.LOS ANGELES DE VITARTE MZ L LT 23 SECTOR F-ATE-LIMA', '2019-06-18 09:37:35', 5, 'INSERTO', NULL, NULL),
(507, 1, 'CUBA GOMEZ', 'PEDRO JUNIOR', '1999-08-03', '1', '60632977', 'MZ. D LT. 00013 SEC. TERRAPLEN A CHOCOPE', '2019-06-18 09:42:45', 2, 'INSERTO', NULL, NULL),
(508, 1, 'RAVELO LEON', 'LUIS OSWALDO', '1999-01-11', '1', '70135881', 'AV. ROMA S/N ALTO PERU SAUSAL', '2019-06-18 10:27:57', 2, 'INSERTO', NULL, NULL),
(509, 1, 'DELGADO BOBADILLA', 'ROYER ESCACIANI', '1993-12-27', '1', '71531085', 'CASERIO CONODEN CASCAS', '2019-06-18 10:38:36', 2, 'INSERTO', NULL, NULL),
(510, 1, 'YZU PLASENCIA', 'PEDRO COSME', '1955-04-29', '1', '17840766', 'HUACA EL SOL LT. 147 CAMPIÑA DE MOCHE', '2019-06-18 10:46:42', 2, 'INSERTO', NULL, NULL),
(511, 1, 'LOPEZ DE LA CRUZ', 'QUINCINIO KAE', '1984-01-26', '1', '42398354', 'LAMBAYEQUE 13 ROMA-CASA GRANDE', '2019-06-18 10:51:18', 5, 'INSERTO', NULL, NULL),
(512, 1, 'OLIVEIRA LOPEZ', 'CARLOS CRISTHIAN ADONIS', '1996-05-21', '1', '70269772', 'TRUJILLO 532-540 SALAVERRY', '2019-06-18 10:59:00', 2, 'INSERTO', NULL, NULL),
(513, 1, 'SAENZ AZAÑERO', 'WALTER JOSE', '1946-06-04', '1', '18849434', 'CALLE SAN MARTIN 866-TRUJILLO', '2019-06-18 11:03:54', 5, 'INSERTO', NULL, NULL),
(514, 1, 'SALINAS GAMBOA', 'ANTONY BRAYAN', '1994-03-25', '1', '70283641', 'AV. CESAR VALLEJOS 1015 PP.JJ. FLORENCIA DE MORA', '2019-06-18 11:27:02', 2, 'INSERTO', NULL, NULL),
(515, 1, 'QUITO SANCHEZ', 'NOLAN WUALAS', '1988-05-25', '1', '45250886', 'CALLE CALLAO 74 BARRIO BAJO CASA GRANDE', '2019-06-18 11:38:40', 2, 'INSERTO', NULL, NULL),
(516, 1, 'SALAZAR VASQUEZ', 'CARLOS', '1957-11-07', '1', '18841873', 'MZ. 9 LT. 6 URB. VICTOR RAUL CASA GRANDE', '2019-06-18 11:40:31', 2, 'INSERTO', NULL, NULL),
(517, 1, 'RIOS VACON', 'SANTOS ARCADIO', '1956-08-18', '1', '18867779', 'MACABI BAJO PAIJAN', '2019-06-18 11:44:43', 2, 'INSERTO', NULL, NULL),
(518, 1, 'FLORES CALDERON', 'JOSE LUIS', '1983-07-15', '1', '42077422', 'AV. GRAU N° 930 - ASCOPE', '2019-06-18 12:03:09', 4, 'INSERTO', NULL, NULL),
(519, 1, 'VILLAR VERA', 'JIMI MANUEL', '1980-12-23', '1', '40708259', 'CALLE BOLOGNESI 281 MAGDALENA DE CAO', '2019-06-18 12:17:00', 2, 'INSERTO', NULL, NULL),
(520, 1, 'LLAVE IGLESIAS', 'HUMBERTO ALCIDES', '1941-03-30', '1', '18025282', 'CALLE LA MAR 92-SALAVERRY', '2019-06-18 12:18:21', 5, 'INSERTO', NULL, NULL),
(521, 1, 'TORRES GUARNIZ', 'CESAR EDUARDO', '2002-06-06', '1', '75022040', 'CALLE BOLOGNESI 872-ASCOPE', '2019-06-18 14:05:18', 5, 'INSERTO', NULL, NULL),
(522, 1, 'VILLAR HUALTIBAMBA', 'SEBASTIAN', '1955-09-10', '1', '18860110', 'URB. LOS ROSALES S/N MAGDALENA DE CAO', '2019-06-18 14:10:59', 2, 'INSERTO', NULL, NULL),
(523, 1, 'SEVILLA REYES', 'DIRILO ALEJANDRO', '1976-06-27', '1', '40235327', 'CALLE RICARDO PALMA S/N PUEBLO MACHE OTUZCO', '2019-06-18 14:15:24', 2, 'INSERTO', NULL, NULL),
(524, 1, 'SACRAMENTO PICHEN', 'JOSE ORLANDO', '1967-03-08', '1', '18890727', 'CALLE LIBERTAD 152-ASCOPE', '2019-06-18 14:24:11', 5, 'INSERTO', NULL, NULL),
(525, 1, 'BACON REYES', 'SANTOS DANIEL', '1981-04-10', '1', '40847781', 'CALLE CESAR VALLEJOS 316 SECTOR MIRAFLORES PAIJAN', '2019-06-18 14:38:14', 2, 'INSERTO', NULL, NULL),
(526, 1, 'ASCOY CASTRO', 'NINON MAPI', '0000-00-00', '1', '18845899', 'MIGUEL GRAU S/N MZ.39 LT.3C', '2019-06-18 14:57:40', 3, 'INSERTO', NULL, NULL),
(527, 1, 'CARRANZA CARRION', 'JOSE CELSIO', '0000-00-00', '1', '18826756', 'MIGUEL GRAU 478 MZ.41 LT.15A', '2019-06-18 14:59:28', 3, 'INSERTO', NULL, NULL),
(528, 1, 'MENDOZA RAMIREZ', 'MARTHA PAMELA', '0000-00-00', '1', '18824710', 'MIGUEL GRAU S/N MZ.15 LT.25A', '2019-06-18 15:01:26', 3, 'INSERTO', NULL, NULL),
(529, 1, 'PLASENCIA RISCO', 'JOSE LUIS', '1984-03-01', '1', '42310743', 'MIGUEL GRAU 1448 MZ.53 LT.2B', '2019-06-18 15:19:02', 3, 'INSERTO', NULL, NULL),
(530, 1, 'PLASENCIA CASTILLO', 'JOSE MARCELO', '0000-00-00', '1', '18820508', 'MIGUEL GRAU 1448 MZ.53 LT.2C', '2019-06-18 15:20:14', 3, 'INSERTO', NULL, NULL),
(531, 1, 'RIOS RUIZ', 'KAREN  OFELIA', '1995-12-17', '1', '70415805', 'BOLOGNESI 582  MZ.34 LT. 16 SECTOR CENTRO', '2019-06-18 15:40:20', 3, 'INSERTO', NULL, NULL),
(532, 1, 'RIVERO DE ROMERO', 'ARMIDA PERPETUA', '1935-04-08', '1', '18825850', 'BOLOGNESI 274 MZ.38 LT.13A - PAMPAS DE CARRERA', '2019-06-18 15:52:05', 3, 'INSERTO', NULL, NULL),
(533, 1, 'QUINTANA BASILIO', 'MYRIAM AURORA', '1956-11-13', '1', '18825751', 'MIGUEL GRAU 999 MZ. 17 LT. 03', '2019-06-18 16:00:37', 3, 'INSERTO', NULL, NULL),
(534, 1, 'ROJAS VITTERI', 'SEGUNDO WALTER', '0000-00-00', '1', '40942695', 'MIGUEL GRAU 841 MZ. 20 LT.08', '2019-06-18 16:03:33', 3, 'INSERTO', NULL, NULL),
(535, 1, 'ROMERO HUATAY', 'SANTOS', '1966-11-24', '1', '18827970', 'MIGUEL GRAU 169 MZ. C LT.04 ARROSPIDE MEJIA', '2019-06-18 16:06:21', 3, 'INSERTO', NULL, NULL),
(536, 1, 'RUIZ VALDIVIESO', 'NEREIDA MARGARITA', '0000-00-00', '1', '43487442', 'AV. BOLOGNESI 1012 MZ.22 LT.9 SECTOR PORTADA DE LA SIERRA', '2019-06-18 16:14:05', 3, 'INSERTO', NULL, NULL),
(537, 1, 'TABOADA DANGELO', 'MANUEL ERNESTO', NULL, '1', '17859260', 'AV LOS ANGELES 23LORE 34 MZH2', '2019-08-17 18:23:25', 1, 'MODIFICO', '2025-07-09 21:22:16', 1),
(538, 1, 'DANGELO SILVA', 'AUGUSTO FRANCISCO', '0000-00-00', '1', '18820501', 'AV LOS INCAS M Z LOTE 25 URB TRUPAL', '2019-08-17 18:37:42', 1, 'INSERTO', NULL, NULL),
(539, 1, 'GUERREROS HUISA', 'MARY CRUZ KARLA', '0000-00-00', '1', '45333333', 'AV LARCO', '2019-08-18 01:40:57', 1, 'MODIFICO', '2019-08-18 02:05:58', 1),
(540, 1, 'RUIZ TORRES', 'CESAR GILBERTO', '0000-00-00', '1', '41111111', 'AA', '2019-08-18 02:08:02', 1, 'MODIFICO', '2019-08-18 02:10:11', 1),
(541, 2, 'CASTILLO ROJAS JOEL ROLANDO', '-', '2013-12-04', '6', '10404358087', '-', '2020-02-24 21:42:05', 1, 'MODIFICO', '2023-12-11 09:47:57', 1),
(542, 1, 'CASTILLO ROJAS', 'JOEL', NULL, '1', '40435808', 'AA', '2020-03-07 01:36:45', 1, 'MODIFICO', '2023-12-24 19:57:09', 1),
(543, 1, 'PEREZ TAQUIO', 'ADOLFO ARTURO', '0000-00-00', '1', '47385443', NULL, '2020-10-24 23:37:30', 1, 'MODIFICO', '2020-10-24 23:38:46', 1),
(544, 1, 'CARRILLO NAPUCHI', 'LUZ JAKELYN', '0000-00-00', '1', '47385448', '', '2020-10-25 00:00:30', 1, 'INSERTO', NULL, NULL),
(545, 1, 'CASTILLO OTINIANO', 'MAYKA SOLANGE', NULL, '1', '47385447', NULL, '2020-10-25 00:12:42', 1, 'MODIFICO', '2023-10-01 20:57:45', 1),
(546, 2, 'E. PARTNERS AUDITORES & CONSULTORES BUSINESS S.A.C.- BUSINESS AUDITORES & CONSULTORES S.A.C.', '-', '2013-09-13', '6', '20559683061', 'MZA. A LOTE. 11 URB.  LAS FLORES  (A ESPALDAS DE UNIVERSIDAD CESAR VALLEJO)  LA LIBERTAD - TRUJILLO - VICTOR LARCO HERRERA', '2020-10-26 21:50:52', 1, 'MODIFICO', '2025-11-30 01:22:01', 1),
(547, 2, 'MULTISERVICIOS VARELA SRL', '-', '2014-02-01', '6', '20570692284', 'JR. JOSE BALTA NRO. 513 CAJAMARCA - CAJABAMBA - CAJABAMBA', '2020-10-26 21:51:44', 1, 'INSERTO', NULL, NULL),
(548, 2, 'MATT SEGURIDAD SAC', '-', '2008-07-19', '6', '20481906262', 'CAL.DANIEL HERNANDEZ NRO. 254 LIMA - LIMA - MAGDALENA DEL MAR', '2020-10-26 21:57:46', 1, 'INSERTO', NULL, NULL),
(549, 2, 'BANCO AGROPECUARIO', 'BANCO AGROPECUARIO', '2002-06-24', '6', '20504565794', 'AV. REPUBLICA DE PANAMA NRO. 3531 DPTO. 901 URB.  LIMATAMBO  LIMA - LIMA - SAN ISIDRO', '2020-11-08 17:30:25', 1, 'INSERTO', NULL, NULL),
(550, 2, 'BANCO DE CREDITO E INVERSIONES', '-', '2000-01-04', '6', '20460972621', 'CAL.LOS TULIPANES NRO. 147 DPTO. 1201 LIMA - LIMA - SANTIAGO DE SURCO', '2020-11-08 17:35:25', 1, 'INSERTO', NULL, NULL),
(551, 2, 'CASTI CONSTRUCTORA & CONSULTORA E.I.R.L.', '-', '2014-06-11', '6', '20533770925', 'CAL.SHANCAYAN BAJO NRO. S.N BR SHANCAYAN  (A FRTE DE LA IGLESIA DE SHANCAYAN)  ANCASH - HUARAZ - INDEPENDENCIA', '2020-11-08 17:40:03', 1, 'INSERTO', NULL, NULL),
(552, 2, 'SERVICIOS GENERALES CASTIVALD F & C S.A.C.', '-', '2018-07-06', '6', '20603360878', 'CAL.ALTA GRACIA NRO. 250 PUEBLO HUAMACHUCO  (UNA CDRA DE JARDIN NI�OS SAGRADO CORAZON)  LA LIBERTAD - SANCHEZ CARRION - HUAMACHUCO', '2020-11-08 17:44:00', 1, 'INSERTO', NULL, NULL),
(553, 2, 'CASTIBLANCO LOAIZA MAICOL', '-', '2015-05-06', '6', '15558363379', '-', '2020-11-08 17:52:26', 1, 'INSERTO', NULL, NULL),
(554, 2, 'BANCO DE NEGOCIOS & PROYECTOS E.I.R.L.', 'BANEPRO', '2012-05-08', '6', '20546693130', 'BL. CALLE CENTENARIO NRO. A4 DPTO. 101 C.H.  FOVIPOL  (A UN COSTADO DE AGENCIA PRINCIPAL BCP)  LIMA - LIMA - LA MOLINA', '2020-11-08 21:44:29', 1, 'MODIFICO', '2024-09-03 11:38:13', 1),
(555, 2, 'BANCOVICH CASTREJON INES ZOILA', '-', '2005-06-16', '6', '10411637226', '-', '2020-11-08 21:53:14', 1, 'INSERTO', NULL, NULL),
(556, 2, 'CERNA ROMERO ABEL ELIAS', '-', '2017-12-05', '6', '10739459732', '-', '2020-11-08 21:54:53', 1, 'MODIFICO', '2021-09-23 11:47:51', 1),
(557, 2, 'QUISPE LAZARO ABACUP', '-', '2013-02-11', '6', '10434254855', '-', '2020-11-11 01:08:55', 1, 'INSERTO', NULL, NULL),
(558, 1, 'QUINTE OBREGON', 'JARDY PEETER', NULL, '1', '10682309', NULL, '2020-11-27 15:35:25', 1, 'INSERTO', NULL, NULL),
(559, 2, 'BANCO DE COMERCIO', '', '2004-09-27', '6', '20509507199', 'AV. CANAVAL Y MOREYRA NRO. 452 (454 PISOS 1,2,6 Y MEZZANINE) LIMA - LIMA - SAN ISIDRO', '2021-02-18 12:22:31', 1, 'MODIFICO', '2023-06-23 00:42:11', 1),
(560, 1, 'Burgos Medina', 'Jos', NULL, '1', '74096011', NULL, '2021-03-01 19:19:07', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `nUsuarioID` int NOT NULL,
  `cUsuUsuario` varchar(15) NOT NULL,
  `cUsuClave` varchar(10) NOT NULL,
  `bUsuEstado` bit(1) NOT NULL DEFAULT b'1',
  `dUsuFechaRegister` datetime NOT NULL,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cUsuTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`nUsuarioID`, `cUsuUsuario`, `cUsuClave`, `bUsuEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cUsuTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 'administrador', '123456', b'1', '2019-06-07 04:00:00', 1, 'MODIFICO', '2023-12-16 09:10:30', 1),
(2, 'sgamarra', 'sgamarra', b'1', '2019-06-09 17:17:40', 1, 'MODIFICO', '2019-08-18 01:35:46', 1),
(3, 'jpenas', 'Munipena19', b'1', '2019-06-28 12:00:00', 1, 'MODIFICO', '2021-04-10 16:16:21', 1),
(4, 'jcaruajulca', 'Municchu19', b'1', '2019-06-09 18:24:50', 1, 'INSERTO', NULL, NULL),
(5, 'galzac', 'MuNialz19', b'1', '2019-06-09 18:32:15', 1, 'INSERTO', NULL, NULL),
(6, 'lguevarac', 'Muncastr19', b'1', '2019-06-09 18:42:43', 1, 'INSERTO', NULL, NULL),
(7, 'mpadillam', 'AMuNipad19', b'1', '2019-06-09 18:48:28', 1, 'MODIFICO', '2019-06-09 18:53:32', 1),
(539, 'MARYCRUZ', '123456', b'1', '2019-08-18 02:02:57', 1, 'MODIFICO', '2019-08-18 02:05:58', 1),
(540, 'RUIZTORRES', '123456', b'1', '2019-08-18 02:08:02', 1, 'INSERTO', NULL, NULL),
(542, 'prueba', 'prueba', b'1', '2022-03-13 00:53:02', 1, 'ACTIVO', '2022-03-13 00:53:16', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vencaja`
--

CREATE TABLE `vencaja` (
  `nVenCajaID` int NOT NULL,
  `nEstablecimientoID` int NOT NULL,
  `cVenCajKeyCode` varchar(10) NOT NULL,
  `cVenCajDescripcion` varchar(100) NOT NULL,
  `nVenCajEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int NOT NULL DEFAULT '1',
  `cVenCajTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `vencaja`
--

INSERT INTO `vencaja` (`nVenCajaID`, `nEstablecimientoID`, `cVenCajKeyCode`, `cVenCajDescripcion`, `nVenCajEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cVenCajTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 'CAJ-001', 'CAJA VENTA', 1, '2021-02-18 22:13:41', 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vencajaserie`
--

CREATE TABLE `vencajaserie` (
  `nVenCajaID` int NOT NULL,
  `nVenSerieID` int NOT NULL,
  `nVenCajSerieEstado` smallint NOT NULL DEFAULT '1',
  `nUsuCodigoRegister` int NOT NULL DEFAULT '1',
  `cVenCajSerieTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `vencajaserie`
--

INSERT INTO `vencajaserie` (`nVenCajaID`, `nVenSerieID`, `nVenCajSerieEstado`, `nUsuCodigoRegister`, `cVenCajSerieTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 1, 1, 'INSERTO', NULL, NULL),
(1, 2, 1, 1, 'INSERTO', NULL, NULL),
(1, 3, 1, 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vencajauser`
--

CREATE TABLE `vencajauser` (
  `nVenCajaID` int NOT NULL,
  `nPersonaID` int NOT NULL,
  `nVenCajUserEstado` smallint NOT NULL DEFAULT '1',
  `nUsuCodigoRegister` int NOT NULL DEFAULT '1',
  `cVenCajUserTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `vencajauser`
--

INSERT INTO `vencajauser` (`nVenCajaID`, `nPersonaID`, `nVenCajUserEstado`, `nUsuCodigoRegister`, `cVenCajUserTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 1, 1, 1, 'INSERTO', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vencomprobante`
--

CREATE TABLE `vencomprobante` (
  `nVenComprobanteID` int NOT NULL,
  `nEstablecimientoID` int DEFAULT NULL,
  `nVenCajaID` int DEFAULT NULL,
  `cVenComAsiCode` varchar(10) NOT NULL,
  `nClienteID` int NOT NULL,
  `cClieDocTipoCodeSunat` varchar(2) DEFAULT NULL,
  `cClieFullName` varchar(150) NOT NULL,
  `cClieDireccion` varchar(150) DEFAULT NULL,
  `nVenComOrigen` int NOT NULL,
  `nTipoOperacionID` smallint DEFAULT NULL,
  `cTipoOperacionCodeSunat` varchar(4) DEFAULT NULL,
  `dVenComFecEmision` date NOT NULL,
  `nClaseMotivo` int DEFAULT NULL,
  `nValorMotivoID` smallint DEFAULT NULL,
  `cVenComObservacion` varchar(150) NOT NULL,
  `nTipoComprobanteID` smallint NOT NULL,
  `cTipoComprobanteCodeSunat` varchar(2) NOT NULL,
  `nTipoEmisionID` smallint NOT NULL,
  `cVenComNroSerie` varchar(4) NOT NULL,
  `cVenComNroCorrelativo` varchar(8) NOT NULL,
  `nCondicionPagoID` smallint DEFAULT NULL,
  `dVenComFecVencimiento` date DEFAULT NULL,
  `nTipoMonedaID` smallint NOT NULL,
  `cTipoMonedaCodeSunat` varchar(3) NOT NULL,
  `nVenComImporte` decimal(18,6) NOT NULL,
  `nVenComTasa` decimal(4,3) NOT NULL,
  `nVenComImporteEquiv` decimal(18,6) NOT NULL,
  `nVenComEstado` smallint NOT NULL DEFAULT '1',
  `bVenComAsiProcesado` bit(1) NOT NULL DEFAULT b'0',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int DEFAULT NULL,
  `cVenComTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL,
  `nTipoCalculoIgvID` smallint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `vencomprobante`
--

INSERT INTO `vencomprobante` (`nVenComprobanteID`, `nEstablecimientoID`, `nVenCajaID`, `cVenComAsiCode`, `nClienteID`, `cClieDocTipoCodeSunat`, `cClieFullName`, `cClieDireccion`, `nVenComOrigen`, `nTipoOperacionID`, `cTipoOperacionCodeSunat`, `dVenComFecEmision`, `nClaseMotivo`, `nValorMotivoID`, `cVenComObservacion`, `nTipoComprobanteID`, `cTipoComprobanteCodeSunat`, `nTipoEmisionID`, `cVenComNroSerie`, `cVenComNroCorrelativo`, `nCondicionPagoID`, `dVenComFecVencimiento`, `nTipoMonedaID`, `cTipoMonedaCodeSunat`, `nVenComImporte`, `nVenComTasa`, `nVenComImporteEquiv`, `nVenComEstado`, `bVenComAsiProcesado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cVenComTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`, `nTipoCalculoIgvID`) VALUES
(1, 1, 1, '', 192, '6', 'ASOCIACION PERUANA DE LA IGLESIA DE JESUCRISTO DE LOS SANTOS DE LOS ULTIMOS DIAS', 'PROGRESO 421 MZ.69 LT.2  SECTOR ESTACION -ASCOPE', 1001, 1, '0101', '2021-02-21', NULL, NULL, '', 1, '01', 2, 'F001', '1', 1, '2023-11-28', 1, 'PEN', 24.780000, 1.000, 24.780000, 1, b'0', '2021-02-21 02:19:26', 1, 'MODIFICO', '2023-11-28 19:53:47', 1, 2),
(2, 1, 1, '', 550, '6', 'BANCO DE CREDITO E INVERSIONES', 'CAL.LOS TULIPANES NRO. 147 DPTO. 1201 LIMA - LIMA - SANTIAGO DE SURCO', 1001, 1, '0101', '2021-02-21', NULL, NULL, '', 1, '01', 2, 'F001', '2', 1, '2021-02-21', 1, 'PEN', 55.460000, 1.000, 55.460000, 1, b'0', '2021-02-21 02:20:13', 1, 'MODIFICO', '2021-02-21 02:21:25', 1, 2),
(3, 1, 1, '', 542, '6', 'CASTILLO ROJAS JOEL', '', 1001, 1, '0101', '2021-02-21', NULL, NULL, '', 3, '03', 2, 'B001', '1', 1, '2021-05-14', 1, 'PEN', 47.000000, 1.000, 47.000000, 1, b'0', '2021-02-21 12:08:00', 1, 'MODIFICO', '2021-05-14 23:04:04', 1, 1),
(4, 1, 1, '', 166, '6', 'CASA GRANDE S.A.A.', 'AV. PARQUE FABRICA NRO. S/N LA LIBERTAD - ASCOPE - CASA GRANDE', 1001, 1, '0101', '2021-05-17', NULL, NULL, '', 1, '01', 2, 'F001', '3', 1, '2021-05-17', 1, 'PEN', 2507.000000, 1.000, 2507.000000, 1, b'0', '2021-05-17 02:03:26', 1, 'INSERTO', NULL, NULL, 1),
(5, 1, 1, '', 248, '6', 'COMISION DE USUARIOS DE ASCOPE - CU ASCOPE', 'MIGUEL GRAU 391 MZ 39 LT 13', 1001, 1, '0101', '2021-08-01', NULL, NULL, '', 1, '01', 2, 'F001', '4', 1, '2021-08-01', 1, 'PEN', 4.720000, 1.000, 4.720000, 1, b'0', '2021-08-01 16:07:28', 1, 'INSERTO', NULL, NULL, 2),
(6, 1, 1, '', 519, '1', 'VILLAR VERA JIMI MANUEL', 'CALLE BOLOGNESI 281 MAGDALENA DE CAO', 1001, 1, '0101', '2021-08-01', NULL, NULL, '', 3, '03', 2, 'B001', '2', 1, '2021-08-01', 1, 'PEN', 2.000000, 1.000, 2.000000, 1, b'0', '2021-08-01 16:16:34', 1, 'INSERTO', NULL, NULL, 1),
(7, 1, 1, '', 166, '6', 'CASA GRANDE S.A.A.', 'AV. PARQUE FABRICA NRO. S/N LA LIBERTAD - ASCOPE - CASA GRANDE', 1001, 1, '0101', '2021-11-17', NULL, NULL, '', 1, '01', 2, 'F001', '5', 1, '2021-11-17', 1, 'PEN', 23.000000, 1.000, 23.000000, 1, b'0', '2021-11-17 00:06:41', 1, 'INSERTO', NULL, NULL, 1),
(8, 1, 1, '', 389, '6', 'PARTIDO APRISTA PERUANO', 'MIGUEL GRAU #614 Mz.43 Lt. 3 SECTOR CENTRO - ASCOPE', 1001, 1, '0101', '2021-11-23', NULL, NULL, '', 1, '01', 2, 'F001', '6', 1, '2023-04-19', 1, 'PEN', 42.000000, 1.000, 42.000000, 1, b'0', '2021-11-23 13:15:33', 1, 'MODIFICO', '2023-04-19 00:20:31', 1, 1),
(9, 1, 1, '', 94, '6', 'SUB CAFAE UGEL ASCOPE', 'CAL.MANCO CAPAC NRO. 18 (FRENTE A COLEGIO CASA GRANDE) LA LIBERTAD - ASCOPE - CASA GRANDE', 1001, 1, '0101', '2023-07-27', NULL, NULL, '', 1, '01', 2, 'F001', '7', 1, '2025-11-30', 1, 'PEN', 22.420000, 1.000, 22.420000, 1, b'0', '2023-07-27 01:41:25', 1, 'MODIFICO', '2025-11-30 01:19:34', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vencomprobantelinea`
--

CREATE TABLE `vencomprobantelinea` (
  `nVenComprobanteID` int NOT NULL,
  `nVenComLineItem` smallint NOT NULL,
  `nMasPresentacionID` int DEFAULT NULL,
  `nMasterID` int DEFAULT NULL,
  `nTipoID` smallint NOT NULL DEFAULT '1',
  `cVenComLineInfoAdicional` varchar(150) DEFAULT NULL,
  `nTipoPrecioID` smallint DEFAULT NULL,
  `cTipoPrecioCodeSunat` varchar(2) DEFAULT NULL,
  `nVenComLinePrecio` decimal(12,6) NOT NULL,
  `nVenComLineCantidad` decimal(12,4) NOT NULL,
  `nVenComLinePeso` decimal(10,2) DEFAULT NULL,
  `nVenComLineImporte` decimal(18,6) DEFAULT NULL,
  `nTipoAfectacionID` smallint DEFAULT NULL,
  `cTipoAfectacionCodeSunat` varchar(2) DEFAULT NULL,
  `nVenComLineIGV` decimal(12,6) DEFAULT NULL,
  `nVenComLinePorcentajeIGV` decimal(5,2) DEFAULT NULL,
  `nVenComLineISC` decimal(12,6) DEFAULT NULL,
  `nVenComLinePorcentajeISC` decimal(5,2) DEFAULT NULL,
  `nVenComLineTotal` decimal(18,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `vencomprobantelinea`
--

INSERT INTO `vencomprobantelinea` (`nVenComprobanteID`, `nVenComLineItem`, `nMasPresentacionID`, `nMasterID`, `nTipoID`, `cVenComLineInfoAdicional`, `nTipoPrecioID`, `cTipoPrecioCodeSunat`, `nVenComLinePrecio`, `nVenComLineCantidad`, `nVenComLinePeso`, `nVenComLineImporte`, `nTipoAfectacionID`, `cTipoAfectacionCodeSunat`, `nVenComLineIGV`, `nVenComLinePorcentajeIGV`, `nVenComLineISC`, `nVenComLinePorcentajeISC`, `nVenComLineTotal`) VALUES
(1, 1, 1, 1, 1, NULL, 2, '02', 1.000000, 1.0000, NULL, 1.000000, NULL, NULL, 0.180000, 18.00, NULL, NULL, 1.180000),
(1, 2, 4, 2, 1, NULL, 2, '02', 20.000000, 1.0000, NULL, 20.000000, NULL, NULL, 3.600000, 18.00, NULL, NULL, 23.600000),
(2, 1, 3, 2, 1, NULL, 2, '02', 2.000000, 1.0000, NULL, 2.000000, NULL, NULL, 0.360000, 18.00, NULL, NULL, 2.360000),
(2, 2, 4, 2, 1, NULL, 2, '02', 20.000000, 1.0000, NULL, 20.000000, NULL, NULL, 3.600000, 18.00, NULL, NULL, 23.600000),
(2, 3, 1, 1, 1, NULL, 2, '02', 1.000000, 1.0000, NULL, 1.000000, NULL, NULL, 0.180000, 18.00, NULL, NULL, 1.180000),
(2, 4, 2, 1, 1, NULL, 2, '02', 24.000000, 1.0000, NULL, 24.000000, NULL, NULL, 4.320000, 18.00, NULL, NULL, 28.320000),
(3, 1, 1, 1, 1, NULL, 1, '01', 1.000000, 1.0000, NULL, 1.000000, NULL, NULL, 0.152542, 18.00, NULL, NULL, 0.847458),
(3, 2, 2, 1, 1, NULL, 1, '01', 24.000000, 1.0000, NULL, 24.000000, NULL, NULL, 3.661017, 18.00, NULL, NULL, 20.338983),
(3, 3, 3, 2, 1, NULL, 1, '01', 2.000000, 1.0000, NULL, 2.000000, NULL, NULL, 0.305085, 18.00, NULL, NULL, 1.694915),
(3, 4, 4, 2, 1, NULL, 1, '01', 20.000000, 1.0000, NULL, 20.000000, NULL, NULL, 3.050847, 18.00, NULL, NULL, 16.949153),
(4, 1, 1, 1, 1, NULL, 1, '01', 40.500000, 30.0000, NULL, 1215.000000, NULL, NULL, 185.338983, 18.00, NULL, NULL, 1029.661017),
(4, 2, 2, 1, 1, NULL, 1, '01', 9.800000, 40.0000, NULL, 392.000000, NULL, NULL, 59.796610, 18.00, NULL, NULL, 332.203390),
(4, 3, 4, 2, 1, NULL, 1, '01', 22.500000, 40.0000, NULL, 900.000000, NULL, NULL, 137.288136, 18.00, NULL, NULL, 762.711864),
(5, 1, 3, 2, 1, NULL, 2, '02', 2.000000, 2.0000, NULL, 4.000000, NULL, NULL, 0.720000, 18.00, NULL, NULL, 4.720000),
(6, 1, 3, 2, 1, NULL, 1, '01', 2.000000, 1.0000, NULL, 2.000000, NULL, NULL, 0.305085, 18.00, NULL, NULL, 1.694915),
(7, 1, 1, 1, 1, NULL, 1, '01', 1.000000, 1.0000, NULL, 1.000000, NULL, NULL, 0.152542, 18.00, NULL, NULL, 0.847458),
(7, 2, 3, 2, 1, NULL, 1, '01', 2.000000, 1.0000, NULL, 2.000000, NULL, NULL, 0.305085, 18.00, NULL, NULL, 1.694915),
(7, 3, 4, 2, 1, NULL, 1, '01', 20.000000, 1.0000, NULL, 20.000000, NULL, NULL, 3.050847, 18.00, NULL, NULL, 16.949153),
(8, 1, 1, 1, 1, NULL, 1, '01', 1.000000, 2.0000, NULL, 2.000000, NULL, NULL, 0.305085, 18.00, NULL, NULL, 1.694915),
(8, 2, 4, 2, 1, NULL, 1, '01', 20.000000, 2.0000, NULL, 40.000000, NULL, NULL, 6.101695, 18.00, NULL, NULL, 33.898305),
(9, 1, 3, 2, 1, NULL, 2, '02', 19.000000, 1.0000, NULL, 19.000000, NULL, NULL, 3.420000, 18.00, NULL, NULL, 22.420000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venserie`
--

CREATE TABLE `venserie` (
  `nVenSerieID` int NOT NULL,
  `nTipoEmisionID` smallint NOT NULL,
  `nTipoComprobanteID` smallint NOT NULL,
  `cVenSerieNumero` varchar(4) NOT NULL,
  `nVenSerieInicia` int NOT NULL DEFAULT '1',
  `nVenSerieCorrelativo` int NOT NULL DEFAULT '0',
  `cVenSerieFormatoCorrelativo` varchar(10) DEFAULT '00000000',
  `nVenSerieTermina` int NOT NULL DEFAULT '99999999',
  `nVenSerieEstado` smallint NOT NULL DEFAULT '1',
  `dUsuFechaRegister` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `nUsuCodigoRegister` int NOT NULL DEFAULT '1',
  `cVenSerieTipoTransaccion` varchar(10) NOT NULL DEFAULT 'INSERTO',
  `dUsuFechaModify` datetime DEFAULT NULL,
  `nUsuCodigoModify` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `venserie`
--

INSERT INTO `venserie` (`nVenSerieID`, `nTipoEmisionID`, `nTipoComprobanteID`, `cVenSerieNumero`, `nVenSerieInicia`, `nVenSerieCorrelativo`, `cVenSerieFormatoCorrelativo`, `nVenSerieTermina`, `nVenSerieEstado`, `dUsuFechaRegister`, `nUsuCodigoRegister`, `cVenSerieTipoTransaccion`, `dUsuFechaModify`, `nUsuCodigoModify`) VALUES
(1, 2, 3, 'B001', 1, 3, '00000000', 99999999, 1, '2021-02-18 22:09:45', 1, 'MODIFICO', '2025-07-09 21:22:26', 1),
(2, 2, 1, 'F001', 1, 8, '00000000', 99999999, 1, '2021-02-18 22:12:07', 1, 'MODIFICO', '2023-11-16 10:56:58', 1),
(3, 2, 101, 'R001', 1, 1, '00000000', 99999999, 1, '2021-02-19 18:56:29', 1, 'MODIFICO', '2024-03-31 12:03:04', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`nAreaID`);

--
-- Indices de la tabla `artcategoria`
--
ALTER TABLE `artcategoria`
  ADD PRIMARY KEY (`nCategoriaID`);

--
-- Indices de la tabla `artmasprecio`
--
ALTER TABLE `artmasprecio`
  ADD PRIMARY KEY (`nArtMasPrecioID`),
  ADD KEY `artmasprecio_nEstablecimientoID_FK` (`nEstablecimientoID`),
  ADD KEY `artmasprecio_nMasPresentacionID_FK` (`nMasPresentacionID`);

--
-- Indices de la tabla `artmaspresentacion`
--
ALTER TABLE `artmaspresentacion`
  ADD PRIMARY KEY (`nMasPresentacionID`),
  ADD KEY `artmaspresentacion_nMasterID_FK` (`nMasterID`),
  ADD KEY `artmaspresentacion_nUnidadMedidaID_FK` (`nUnidadMedidaID`);

--
-- Indices de la tabla `artmasstock`
--
ALTER TABLE `artmasstock`
  ADD PRIMARY KEY (`nArtMasStockID`),
  ADD KEY `artmasstock_nEstablecimientoID_FK` (`nEstablecimientoID`),
  ADD KEY `artmasstock_nMasterID_FK` (`nMasterID`);

--
-- Indices de la tabla `artmaster`
--
ALTER TABLE `artmaster`
  ADD PRIMARY KEY (`nMasterID`),
  ADD KEY `artmaster_nCategoriaID_FK` (`nCategoriaID`),
  ADD KEY `artmaster_nTipoID_FK` (`nTipoID`);

--
-- Indices de la tabla `arttipo`
--
ALTER TABLE `arttipo`
  ADD PRIMARY KEY (`nTipoID`);

--
-- Indices de la tabla `artunidadmedida`
--
ALTER TABLE `artunidadmedida`
  ADD PRIMARY KEY (`nUnidadMedidaID`);

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`nCargoID`);

--
-- Indices de la tabla `comcomprobante`
--
ALTER TABLE `comcomprobante`
  ADD PRIMARY KEY (`nComComprobanteID`),
  ADD KEY `comcomprobante_nProveedorID_FK` (`nProveedorID`),
  ADD KEY `comcomprobante_nEstablecimientoID_FK` (`nEstablecimientoID`);

--
-- Indices de la tabla `comcomprobantelinea`
--
ALTER TABLE `comcomprobantelinea`
  ADD PRIMARY KEY (`nComComprobanteID`,`nComComLineItem`),
  ADD KEY `comcomprobantelinea_nMasPresentacionID_FK` (`nMasPresentacionID`),
  ADD KEY `comcomprobantelinea_nMasterID_FK` (`nMasterID`);

--
-- Indices de la tabla `constante`
--
ALTER TABLE `constante`
  ADD PRIMARY KEY (`nConCodigo`,`nConValor`);

--
-- Indices de la tabla `establecimiento`
--
ALTER TABLE `establecimiento`
  ADD PRIMARY KEY (`nEstablecimientoID`);

--
-- Indices de la tabla `pagina`
--
ALTER TABLE `pagina`
  ADD PRIMARY KEY (`nPaginaID`);

--
-- Indices de la tabla `percontrato`
--
ALTER TABLE `percontrato`
  ADD PRIMARY KEY (`nPerContratoID`),
  ADD KEY `percontrato_nPersonaID_FK` (`nPersonaID`),
  ADD KEY `percontrato_nAreaID_FK` (`nAreaID`),
  ADD KEY `percontrato_nCargo_FK` (`nCargoID`);

--
-- Indices de la tabla `perjuridica`
--
ALTER TABLE `perjuridica`
  ADD PRIMARY KEY (`nPerJuridicaID`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`nUsuarioID`,`nPaginaID`),
  ADD KEY `permiso_nPaginaID_FK` (`nPaginaID`);

--
-- Indices de la tabla `pernatural`
--
ALTER TABLE `pernatural`
  ADD PRIMARY KEY (`nPersonaID`);

--
-- Indices de la tabla `perrelacion`
--
ALTER TABLE `perrelacion`
  ADD PRIMARY KEY (`nPersonaID`,`nPerRelTipo`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`nPersonaID`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`nUsuarioID`);

--
-- Indices de la tabla `vencaja`
--
ALTER TABLE `vencaja`
  ADD PRIMARY KEY (`nVenCajaID`),
  ADD KEY `vencaja_nEstablecimientoID_FK` (`nEstablecimientoID`);

--
-- Indices de la tabla `vencajaserie`
--
ALTER TABLE `vencajaserie`
  ADD PRIMARY KEY (`nVenCajaID`,`nVenSerieID`),
  ADD KEY `vencajaserie_nVenSerieID_FK` (`nVenSerieID`);

--
-- Indices de la tabla `vencajauser`
--
ALTER TABLE `vencajauser`
  ADD PRIMARY KEY (`nVenCajaID`,`nPersonaID`),
  ADD KEY `vencajauser_nPersonaID_FK` (`nPersonaID`);

--
-- Indices de la tabla `vencomprobante`
--
ALTER TABLE `vencomprobante`
  ADD PRIMARY KEY (`nVenComprobanteID`),
  ADD KEY `vencomprobante_nEstablecimientoID_FK` (`nEstablecimientoID`),
  ADD KEY `vencomprobante_nClienteID_FK` (`nClienteID`);

--
-- Indices de la tabla `vencomprobantelinea`
--
ALTER TABLE `vencomprobantelinea`
  ADD PRIMARY KEY (`nVenComprobanteID`,`nVenComLineItem`),
  ADD KEY `vencomprobantelinea_nMasPresentacionID_FK` (`nMasPresentacionID`),
  ADD KEY `vencomprobantelinea_nMasterID_FK` (`nMasterID`);

--
-- Indices de la tabla `venserie`
--
ALTER TABLE `venserie`
  ADD PRIMARY KEY (`nVenSerieID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `area`
--
ALTER TABLE `area`
  MODIFY `nAreaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `artcategoria`
--
ALTER TABLE `artcategoria`
  MODIFY `nCategoriaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `artmasprecio`
--
ALTER TABLE `artmasprecio`
  MODIFY `nArtMasPrecioID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `artmaspresentacion`
--
ALTER TABLE `artmaspresentacion`
  MODIFY `nMasPresentacionID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `artmasstock`
--
ALTER TABLE `artmasstock`
  MODIFY `nArtMasStockID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `artmaster`
--
ALTER TABLE `artmaster`
  MODIFY `nMasterID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `artunidadmedida`
--
ALTER TABLE `artunidadmedida`
  MODIFY `nUnidadMedidaID` smallint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `nCargoID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comcomprobante`
--
ALTER TABLE `comcomprobante`
  MODIFY `nComComprobanteID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `establecimiento`
--
ALTER TABLE `establecimiento`
  MODIFY `nEstablecimientoID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pagina`
--
ALTER TABLE `pagina`
  MODIFY `nPaginaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `percontrato`
--
ALTER TABLE `percontrato`
  MODIFY `nPerContratoID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `nPersonaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=561;

--
-- AUTO_INCREMENT de la tabla `vencaja`
--
ALTER TABLE `vencaja`
  MODIFY `nVenCajaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `vencomprobante`
--
ALTER TABLE `vencomprobante`
  MODIFY `nVenComprobanteID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `venserie`
--
ALTER TABLE `venserie`
  MODIFY `nVenSerieID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `artmasprecio`
--
ALTER TABLE `artmasprecio`
  ADD CONSTRAINT `artmasprecio_nEstablecimientoID_FK` FOREIGN KEY (`nEstablecimientoID`) REFERENCES `establecimiento` (`nEstablecimientoID`),
  ADD CONSTRAINT `artmasprecio_nMasPresentacionID_FK` FOREIGN KEY (`nMasPresentacionID`) REFERENCES `artmaspresentacion` (`nMasPresentacionID`);

--
-- Filtros para la tabla `artmasstock`
--
ALTER TABLE `artmasstock`
  ADD CONSTRAINT `artmasstock_nEstablecimientoID_FK` FOREIGN KEY (`nEstablecimientoID`) REFERENCES `establecimiento` (`nEstablecimientoID`),
  ADD CONSTRAINT `artmasstock_nMasterID_FK` FOREIGN KEY (`nMasterID`) REFERENCES `artmaster` (`nMasterID`);

--
-- Filtros para la tabla `artmaster`
--
ALTER TABLE `artmaster`
  ADD CONSTRAINT `artmaster_nTipoID_FK` FOREIGN KEY (`nTipoID`) REFERENCES `arttipo` (`nTipoID`);

--
-- Filtros para la tabla `comcomprobante`
--
ALTER TABLE `comcomprobante`
  ADD CONSTRAINT `comcomprobante_nEstablecimientoID_FK` FOREIGN KEY (`nEstablecimientoID`) REFERENCES `establecimiento` (`nEstablecimientoID`),
  ADD CONSTRAINT `comcomprobante_nProveedorID_FK` FOREIGN KEY (`nProveedorID`) REFERENCES `persona` (`nPersonaID`);

--
-- Filtros para la tabla `comcomprobantelinea`
--
ALTER TABLE `comcomprobantelinea`
  ADD CONSTRAINT `comcomprobantelinea_nComComprobanteID_FK` FOREIGN KEY (`nComComprobanteID`) REFERENCES `comcomprobante` (`nComComprobanteID`),
  ADD CONSTRAINT `comcomprobantelinea_nMasPresentacionID_FK` FOREIGN KEY (`nMasPresentacionID`) REFERENCES `artmaspresentacion` (`nMasPresentacionID`),
  ADD CONSTRAINT `comcomprobantelinea_nMasterID_FK` FOREIGN KEY (`nMasterID`) REFERENCES `artmaster` (`nMasterID`);

--
-- Filtros para la tabla `vencaja`
--
ALTER TABLE `vencaja`
  ADD CONSTRAINT `vencaja_nEstablecimientoID_FK` FOREIGN KEY (`nEstablecimientoID`) REFERENCES `establecimiento` (`nEstablecimientoID`);

--
-- Filtros para la tabla `vencajaserie`
--
ALTER TABLE `vencajaserie`
  ADD CONSTRAINT `vencajaserie_nVenCajaID_FK` FOREIGN KEY (`nVenCajaID`) REFERENCES `vencaja` (`nVenCajaID`),
  ADD CONSTRAINT `vencajaserie_nVenSerieID_FK` FOREIGN KEY (`nVenSerieID`) REFERENCES `venserie` (`nVenSerieID`);

--
-- Filtros para la tabla `vencajauser`
--
ALTER TABLE `vencajauser`
  ADD CONSTRAINT `vencajauser_nPersonaID_FK` FOREIGN KEY (`nPersonaID`) REFERENCES `persona` (`nPersonaID`),
  ADD CONSTRAINT `vencajauser_nVenCajaID_FK` FOREIGN KEY (`nVenCajaID`) REFERENCES `vencaja` (`nVenCajaID`);

--
-- Filtros para la tabla `vencomprobante`
--
ALTER TABLE `vencomprobante`
  ADD CONSTRAINT `vencomprobante_nClienteID_FK` FOREIGN KEY (`nClienteID`) REFERENCES `persona` (`nPersonaID`),
  ADD CONSTRAINT `vencomprobante_nEstablecimientoID_FK` FOREIGN KEY (`nEstablecimientoID`) REFERENCES `establecimiento` (`nEstablecimientoID`);

--
-- Filtros para la tabla `vencomprobantelinea`
--
ALTER TABLE `vencomprobantelinea`
  ADD CONSTRAINT `vencomprobantelinea_nMasPresentacionID_FK` FOREIGN KEY (`nMasPresentacionID`) REFERENCES `artmaspresentacion` (`nMasPresentacionID`),
  ADD CONSTRAINT `vencomprobantelinea_nMasterID_FK` FOREIGN KEY (`nMasterID`) REFERENCES `artmaster` (`nMasterID`),
  ADD CONSTRAINT `vencomprobantelinea_nVenComprobanteID_FK` FOREIGN KEY (`nVenComprobanteID`) REFERENCES `vencomprobante` (`nVenComprobanteID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
