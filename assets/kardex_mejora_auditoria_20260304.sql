-- Mejora de trazabilidad para kardex (MySQL/MariaDB compatible)
-- Agrega tipo de movimiento (I/S/A), usuario y motivo de ajuste.

SET @db_name := DATABASE();

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND COLUMN_NAME = 'k_movimiento') = 0,
  "ALTER TABLE kardex ADD COLUMN k_movimiento CHAR(1) NOT NULL DEFAULT 'A' COMMENT 'I=Ingreso, S=Salida, A=Ajuste' AFTER k_tipo",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND COLUMN_NAME = 'k_usuario_id') = 0,
  "ALTER TABLE kardex ADD COLUMN k_usuario_id INT NULL COMMENT 'ID empleado que genera el movimiento' AFTER k_producto",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND COLUMN_NAME = 'k_motivo') = 0,
  "ALTER TABLE kardex ADD COLUMN k_motivo VARCHAR(255) NULL COMMENT 'Motivo u observación del movimiento' AFTER k_concepto",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND INDEX_NAME = 'idx_kardex_movimiento') = 0,
  "ALTER TABLE kardex ADD INDEX idx_kardex_movimiento (k_movimiento)",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
   WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND INDEX_NAME = 'idx_kardex_usuario') = 0,
  "ALTER TABLE kardex ADD INDEX idx_kardex_usuario (k_usuario_id)",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Clasificación inicial de históricos.
UPDATE kardex
SET k_movimiento = 'I'
WHERE IFNULL(k_ecantidad,0) > 0
  AND IFNULL(k_scantidad,0) = 0;

UPDATE kardex
SET k_movimiento = 'S'
WHERE IFNULL(k_scantidad,0) > 0
  AND IFNULL(k_ecantidad,0) = 0;

-- Todo tipo 0 (stock inicial / modificacion stock) debe ser ajuste.
UPDATE kardex
SET k_movimiento = 'A'
WHERE k_tipo = 0;

-- Todo tipo de salida debe ser salida, aunque el historico tenga inconsistencias.
UPDATE kardex
SET k_movimiento = 'S'
WHERE k_tipo IN (2,5);

-- Si ambos son 0 o ambos > 0, se mantiene como 'A' (ajuste).
