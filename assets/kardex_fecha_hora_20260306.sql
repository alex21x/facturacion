-- Migracion: kardex con fecha y hora (MySQL/MariaDB compatible)
-- Convierte k_fecha a DATETIME para guardar trazabilidad completa.

SET @db_name := DATABASE();

SET @tipo_k_fecha := (
  SELECT DATA_TYPE
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'kardex'
    AND COLUMN_NAME = 'k_fecha'
  LIMIT 1
);

SET @sql := IF(
  @tipo_k_fecha = 'date',
  'ALTER TABLE kardex MODIFY COLUMN k_fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
  'ALTER TABLE kardex MODIFY COLUMN k_fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Si ya era DATETIME/TIMESTAMP no realiza cambios.
-- Los datos historicos DATE pasan a DATETIME con hora 00:00:00.
