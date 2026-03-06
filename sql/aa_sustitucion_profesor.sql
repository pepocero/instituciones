-- Tabla de sustituciones temporales de profesores
-- Permite registrar cuando un profesor titular es sustituido (vacaciones, baja médica, etc.)
-- y consultar el historial de sustituciones.
--
-- NOTA: Si aa_cuatrimestres no tiene la columna ano_lectivo, ejecutar antes:
-- ALTER TABLE aa_cuatrimestres ADD COLUMN ano_lectivo VARCHAR(20) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS `aa_sustitucion_profesor` (
  `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `materia` smallint(5) UNSIGNED NOT NULL,
  `carrera` smallint(5) UNSIGNED NOT NULL,
  `ano_lectivo` varchar(20) DEFAULT NULL COMMENT 'Ej: 2024, 2024-2025. NULL = cualquier año',
  `division` varchar(5) DEFAULT NULL COMMENT 'a, b, u. NULL = cualquier división',
  `profesor_titular` smallint(5) UNSIGNED NOT NULL,
  `profesor_sustituto` smallint(5) UNSIGNED NOT NULL,
  `fecha_desde` date NOT NULL,
  `fecha_hasta` date DEFAULT NULL COMMENT 'NULL = sustitución activa (sin fecha fin)',
  `observaciones` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sust_vigente` (`materia`, `carrera`, `fecha_desde`, `fecha_hasta`),
  CONSTRAINT `aa_sustitucion_profesor_ibfk_1` FOREIGN KEY (`materia`) REFERENCES `aa_materias` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aa_sustitucion_profesor_ibfk_2` FOREIGN KEY (`carrera`) REFERENCES `aa_carreras` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aa_sustitucion_profesor_ibfk_3` FOREIGN KEY (`profesor_titular`) REFERENCES `aa_profesores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aa_sustitucion_profesor_ibfk_4` FOREIGN KEY (`profesor_sustituto`) REFERENCES `aa_profesores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;
