-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 11-12-2026 a las 09:12:24
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `mvc_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `produccion_pacs`
--

DROP TABLE IF EXISTS `produccion_pacs`;
CREATE TABLE IF NOT EXISTS `produccion_pacs` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `Lote` varchar(50) DEFAULT NULL,
  `Mezclador_id` varchar(20) NOT NULL,
  `Fecha` date NOT NULL DEFAULT (curdate()),
  `Operador` varchar(100) DEFAULT NULL,
  `kg_hcl` decimal(12,2) NOT NULL,
  `kg_hidrato` decimal(12,2) NOT NULL,
  `peso_final_mezclador` decimal(12,2) DEFAULT NULL,
  `Reactor_id` varchar(20) DEFAULT NULL,
  `peso_inicial_reactor` decimal(12,2) DEFAULT NULL,
  `peso_final_reactor` decimal(12,2) DEFAULT NULL,
  `Estado` enum('MATERIAS_PRIMAS','MEZCLADO','TRANSFERIDO') NOT NULL DEFAULT 'MATERIAS_PRIMAS',
  `Observaciones` text,
  `Creado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `Lote` (`Lote`),
  KEY `fk_prod_mezclador` (`Mezclador_id`),
  KEY `fk_prod_reactor` (`Reactor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `produccion_pacs`
--
ALTER TABLE `produccion_pacs`
  ADD CONSTRAINT `fk_prod_mezclador` FOREIGN KEY (`Mezclador_id`) REFERENCES `equipos` (`Equipo_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prod_reactor` FOREIGN KEY (`Reactor_id`) REFERENCES `equipos` (`Equipo_id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
