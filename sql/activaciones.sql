-- Tabla de activación/desactivación de funcionalidades por página
-- Usada para controlar si las preinscripciones están habilitadas para los alumnos en el perfil
--
-- page: identifica la funcionalidad (ej: preinscripciones)
-- onoff: 1 = activado, 0 = desactivado

CREATE TABLE IF NOT EXISTS `activaciones` (
  `id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT,
  `page` varchar(50) NOT NULL,
  `onoff` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page` (`page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- Registro inicial para preinscripciones (0 = desactivado por defecto)
INSERT IGNORE INTO `activaciones` (`page`, `onoff`) VALUES ('preinscripciones', 0);
