-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 12, 2025 at 04:06 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `liga_voleibol`
--

-- --------------------------------------------------------

--
-- Table structure for table `arbitros`
--

DROP TABLE IF EXISTS `arbitros`;
CREATE TABLE IF NOT EXISTS `arbitros` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `id_usuario` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `arbitros`
--

INSERT INTO `arbitros` (`id`, `nombre`, `apellido`, `id_usuario`) VALUES
(1, 'Juan Carlos', 'Lara', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `asistencias`
--

DROP TABLE IF EXISTS `asistencias`;
CREATE TABLE IF NOT EXISTS `asistencias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_partido` int DEFAULT NULL,
  `id_jugador` int DEFAULT NULL,
  `asistio` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `id_partido` (`id_partido`),
  KEY `id_jugador` (`id_jugador`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `canchas`
--

DROP TABLE IF EXISTS `canchas`;
CREATE TABLE IF NOT EXISTS `canchas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_cancha` varchar(100) NOT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `canchas`
--

INSERT INTO `canchas` (`id`, `nombre_cancha`, `ubicacion`) VALUES
(1, 'Cancha duela', 'Unidad deportiva, Actopan');

-- --------------------------------------------------------

--
-- Table structure for table `equipos`
--

DROP TABLE IF EXISTS `equipos`;
CREATE TABLE IF NOT EXISTS `equipos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_equipo` varchar(100) NOT NULL,
  `id_torneo` int DEFAULT NULL,
  `id_usuario_capitan` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_usuario_capitan` (`id_usuario_capitan`),
  KEY `idx_torneo` (`id_torneo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `equipos`
--

INSERT INTO `equipos` (`id`, `nombre_equipo`, `id_torneo`, `id_usuario_capitan`) VALUES
(1, 'Piolines', 2, NULL),
(2, 'THE CHAMPPIONS', 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `fotos`
--

DROP TABLE IF EXISTS `fotos`;
CREATE TABLE IF NOT EXISTS `fotos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `descripcion` text,
  `ruta_archivo` varchar(255) NOT NULL,
  `tipo` enum('jornada','equipo','torneo','general') DEFAULT 'general',
  `id_referencia` int DEFAULT NULL COMMENT 'ID de jornada o equipo según el tipo',
  `fecha_subida` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tipo` (`tipo`),
  KEY `idx_referencia` (`id_referencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jornadas`
--

DROP TABLE IF EXISTS `jornadas`;
CREATE TABLE IF NOT EXISTS `jornadas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_torneo` int DEFAULT NULL,
  `nombre_jornada` varchar(100) NOT NULL,
  `numero_jornada` int DEFAULT '1',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_torneo` (`id_torneo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jornadas`
--

INSERT INTO `jornadas` (`id`, `id_torneo`, `nombre_jornada`, `numero_jornada`, `fecha_inicio`, `fecha_fin`) VALUES
(1, 2, 'Jornada 1', 1, '2025-11-14', '2025-11-14');

-- --------------------------------------------------------

--
-- Table structure for table `jugadores`
--

DROP TABLE IF EXISTS `jugadores`;
CREATE TABLE IF NOT EXISTS `jugadores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `id_equipo` int DEFAULT NULL,
  `numero_camiseta` int DEFAULT NULL,
  `posicion` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_equipo` (`id_equipo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jugadores`
--

INSERT INTO `jugadores` (`id`, `nombre`, `apellido`, `id_equipo`, `numero_camiseta`, `posicion`) VALUES
(1, 'Juan Carlos', 'Lara', 2, 11, 'COMPLETO'),
(2, 'Carlos Alberto', 'Lara', 1, 17, 'Armador');

-- --------------------------------------------------------

--
-- Table structure for table `partidos`
--

DROP TABLE IF EXISTS `partidos`;
CREATE TABLE IF NOT EXISTS `partidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jornada` int DEFAULT NULL,
  `id_equipo_local` int DEFAULT NULL,
  `id_equipo_visitante` int DEFAULT NULL,
  `id_arbitro` int DEFAULT NULL,
  `id_cancha` int DEFAULT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `puntos_local` int DEFAULT '0',
  `puntos_visitante` int DEFAULT '0',
  `sets_local` int DEFAULT '0',
  `sets_visitante` int DEFAULT '0',
  `estado` enum('programado','en_juego','finalizado') DEFAULT 'programado',
  PRIMARY KEY (`id`),
  KEY `id_jornada` (`id_jornada`),
  KEY `id_equipo_local` (`id_equipo_local`),
  KEY `id_equipo_visitante` (`id_equipo_visitante`),
  KEY `id_arbitro` (`id_arbitro`),
  KEY `id_cancha` (`id_cancha`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `partidos`
--

INSERT INTO `partidos` (`id`, `id_jornada`, `id_equipo_local`, `id_equipo_visitante`, `id_arbitro`, `id_cancha`, `fecha_hora`, `puntos_local`, `puntos_visitante`, `sets_local`, `sets_visitante`, `estado`) VALUES
(1, 1, 1, 2, 1, 1, '2025-11-14 12:33:00', 0, 0, 0, 0, 'programado'),
(2, 1, 1, 2, 1, 1, '2025-11-27 13:27:00', 0, 0, 0, 0, 'programado');

-- --------------------------------------------------------

--
-- Table structure for table `torneos`
--

DROP TABLE IF EXISTS `torneos`;
CREATE TABLE IF NOT EXISTS `torneos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `tipo` enum('femenil','varonil','mixto_familiar','mixto_libre','relampago') NOT NULL,
  `descripcion` text,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` enum('planificado','en_curso','finalizado') DEFAULT 'planificado',
  `max_equipos` int DEFAULT '16',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tipo` (`tipo`),
  KEY `idx_estado` (`estado`),
  KEY `idx_torneo_estado` (`estado`,`fecha_inicio`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `torneos`
--

INSERT INTO `torneos` (`id`, `nombre`, `tipo`, `descripcion`, `fecha_inicio`, `fecha_fin`, `estado`, `max_equipos`, `fecha_creacion`) VALUES
(2, 'Torneo Mixto 2025', 'mixto_familiar', '', '2025-11-01', '2025-11-16', 'planificado', 16, '2025-11-11 18:35:41'),
(3, 'TORNEO MIXTO DEL PAVO 2025', 'mixto_libre', 'Maximo 3 jugadores foraneos o de primera, un minimo de 2 mujeres en cancha o menores de 15 años, sistema de competencia todos vs todos a realizarse en los 3 primeros viernes del mes de diciembre', '2025-12-05', '2025-12-19', 'planificado', 16, '2025-11-11 19:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','equipo','arbitro') NOT NULL DEFAULT 'equipo',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre_usuario` (`nombre_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_usuario`, `password_hash`, `rol`, `fecha_creacion`) VALUES
(1, 'admin', '$2y$10$yCvem0rRLDOs3rcaoRGo4OKftDyomjNLTYaKStddWQdEFJtqds1Ri', 'admin', '2025-11-11 18:23:23'),
(2, 'JuanLara', '$2y$10$CXAVf405V/GgkBCivx8jcOTsa7MGnEU.zTofCIhkMqMdeFodEB1pq', 'equipo', '2025-11-11 18:53:32');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `arbitros`
--
ALTER TABLE `arbitros`
  ADD CONSTRAINT `arbitros_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`id_partido`) REFERENCES `partidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asistencias_ibfk_2` FOREIGN KEY (`id_jugador`) REFERENCES `jugadores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `equipos`
--
ALTER TABLE `equipos`
  ADD CONSTRAINT `equipos_ibfk_1` FOREIGN KEY (`id_usuario_capitan`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `equipos_ibfk_2` FOREIGN KEY (`id_torneo`) REFERENCES `torneos` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `jornadas`
--
ALTER TABLE `jornadas`
  ADD CONSTRAINT `jornadas_ibfk_1` FOREIGN KEY (`id_torneo`) REFERENCES `torneos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jugadores`
--
ALTER TABLE `jugadores`
  ADD CONSTRAINT `jugadores_ibfk_1` FOREIGN KEY (`id_equipo`) REFERENCES `equipos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `partidos`
--
ALTER TABLE `partidos`
  ADD CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`id_jornada`) REFERENCES `jornadas` (`id`),
  ADD CONSTRAINT `partidos_ibfk_2` FOREIGN KEY (`id_equipo_local`) REFERENCES `equipos` (`id`),
  ADD CONSTRAINT `partidos_ibfk_3` FOREIGN KEY (`id_equipo_visitante`) REFERENCES `equipos` (`id`),
  ADD CONSTRAINT `partidos_ibfk_4` FOREIGN KEY (`id_arbitro`) REFERENCES `arbitros` (`id`),
  ADD CONSTRAINT `partidos_ibfk_5` FOREIGN KEY (`id_cancha`) REFERENCES `canchas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
