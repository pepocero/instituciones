-- Añadir columna fecha_asignacion a aa_profesor_materia
-- Registra mes y año en que se asignó la materia al profesor (se guarda día 1 del mes)
-- Ejecutar una vez para actualizar la tabla existente.

ALTER TABLE aa_profesor_materia
ADD COLUMN fecha_asignacion DATE NULL DEFAULT NULL COMMENT 'Mes/año de asignación (día 1)' AFTER profesor;
