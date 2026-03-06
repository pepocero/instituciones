-- Migración Multi-Institución
-- Ejecutar en orden. Los datos existentes se asignan a institucion_id = 1.
-- Varios usuarios pueden compartir el mismo institucion_id.
-- Idempotente: si la columna ya existe, se omite sin error.

SET FOREIGN_KEY_CHECKS = 0;

-- Procedimiento para añadir institucion_id solo si no existe
DROP PROCEDURE IF EXISTS sp_add_institucion_id;
DELIMITER //
CREATE PROCEDURE sp_add_institucion_id(IN p_tabla VARCHAR(64), IN p_despues VARCHAR(64))
BEGIN
  IF (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
      WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tabla AND COLUMN_NAME = 'institucion_id') = 0 THEN
    SET @sql = CONCAT('ALTER TABLE `', p_tabla, '` ADD COLUMN institucion_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER `', p_despues, '`');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END //
DELIMITER ;

-- Procedimiento para crear índice solo si no existe
DROP PROCEDURE IF EXISTS sp_add_idx_institucion;
DELIMITER //
CREATE PROCEDURE sp_add_idx_institucion(IN p_tabla VARCHAR(64))
BEGIN
  IF (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
      WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tabla AND INDEX_NAME = 'idx_institucion_id') = 0 THEN
    SET @sql = CONCAT('CREATE INDEX idx_institucion_id ON `', p_tabla, '`(institucion_id)');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END //
DELIMITER ;

-- 0. Tabla users
CALL sp_add_institucion_id('users', 'id');
UPDATE users SET institucion_id = 1;
CALL sp_add_idx_institucion('users');

-- 1. Tablas aa_ - catálogos y entidades base
CALL sp_add_institucion_id('aa_carreras', 'id');
UPDATE aa_carreras SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_carreras');

CALL sp_add_institucion_id('aa_condiciones', 'id');
UPDATE aa_condiciones SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_condiciones');

CALL sp_add_institucion_id('aa_campos_extras', 'id');
UPDATE aa_campos_extras SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_campos_extras');

CALL sp_add_institucion_id('aa_materias', 'id');
UPDATE aa_materias SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_materias');

CALL sp_add_institucion_id('aa_profesores', 'id');
UPDATE aa_profesores SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_profesores');

CALL sp_add_institucion_id('aa_alumnos', 'id');
UPDATE aa_alumnos SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_alumnos');

-- 2. Tablas de relaciones
CALL sp_add_institucion_id('aa_correlativas', 'id');
UPDATE aa_correlativas SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_correlativas');

CALL sp_add_institucion_id('aa_cuatrimestres', 'id');
UPDATE aa_cuatrimestres SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_cuatrimestres');

CALL sp_add_institucion_id('aa_acreditacion', 'id');
UPDATE aa_acreditacion SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_acreditacion');

CALL sp_add_institucion_id('aa_equivalencias', 'id');
UPDATE aa_equivalencias SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_equivalencias');

CALL sp_add_institucion_id('aa_preinscripcion', 'id');
UPDATE aa_preinscripcion SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_preinscripcion');

CALL sp_add_institucion_id('aa_notas_finales', 'id');
UPDATE aa_notas_finales SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_notas_finales');

CALL sp_add_institucion_id('aa_profesor_materia', 'id');
UPDATE aa_profesor_materia SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_profesor_materia');

CALL sp_add_institucion_id('aa_sustitucion_profesor', 'id');
UPDATE aa_sustitucion_profesor SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_sustitucion_profesor');

CALL sp_add_institucion_id('aa_extras_alumnos', 'id');
UPDATE aa_extras_alumnos SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_extras_alumnos');

CALL sp_add_institucion_id('aa_blog', 'id');
UPDATE aa_blog SET institucion_id = 1;
CALL sp_add_idx_institucion('aa_blog');

-- Opcional: si existen estas tablas
-- ALTER TABLE aa_actas_volantes ADD COLUMN institucion_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id;
-- UPDATE aa_actas_volantes SET institucion_id = 1;
-- CREATE INDEX idx_institucion_id ON aa_actas_volantes(institucion_id);

-- Opcional: si existen estas tablas, descomenta y adapta:
-- CALL sp_add_institucion_id('aa_actas_volantes', 'id');
-- UPDATE aa_actas_volantes SET institucion_id = 1;
-- CALL sp_add_idx_institucion('aa_actas_volantes');

-- Limpieza de procedimientos
DROP PROCEDURE IF EXISTS sp_add_institucion_id;
DROP PROCEDURE IF EXISTS sp_add_idx_institucion;

SET FOREIGN_KEY_CHECKS = 1;
