-- Correccion historica de kardex para facturas/boletas registradas como ajuste
-- Objetivo:
-- 1) Marcar como salida (k_movimiento='S') los movimientos de comprobantes (boleta/factura)
-- 2) Completar k_usuario_id con el vendedor del comprobante cuando este vacio
-- 3) Reclasificar compras historicas guardadas como ajuste a ingreso (k_movimiento='I')

SET @db_name := DATABASE();

SET @has_mov := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND COLUMN_NAME = 'k_movimiento'
);

SET @has_usr := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = @db_name AND TABLE_NAME = 'kardex' AND COLUMN_NAME = 'k_usuario_id'
);

-- Reclasifica como salida los kardex ligados a boletas/facturas.
SET @sql := IF(
  @has_mov = 1,
  "UPDATE kardex k
   INNER JOIN comprobantes c ON c.id = k.k_operacion_id
   SET k.k_movimiento = 'S'
   WHERE c.tipo_documento_id IN (1,3)
     AND (IFNULL(k.k_tipo,0) IN (2,5) OR UPPER(IFNULL(k.k_concepto,'')) LIKE 'VENTA%')
     AND IFNULL(k.k_movimiento,'A') <> 'S'",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Reclasifica como ingreso los kardex de compras que quedaron como ajuste.
SET @sql := IF(
  @has_mov = 1,
  "UPDATE kardex k
   INNER JOIN comprobantes_compras cc ON cc.id = k.k_operacion_id
   SET k.k_movimiento = 'I'
   WHERE IFNULL(k.k_movimiento,'A') = 'A'
     AND (
       IFNULL(k.k_ecantidad,0) > 0
       OR IFNULL(k.k_tipo,0) IN (1,4)
       OR UPPER(IFNULL(k.k_concepto,'')) LIKE 'COMPRA%'
     )",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Completa usuario del kardex segun vendedor del comprobante.
SET @sql := IF(
  @has_usr = 1,
  "UPDATE kardex k
   INNER JOIN comprobantes c ON c.id = k.k_operacion_id
   SET k.k_usuario_id = c.empleado_select
   WHERE c.tipo_documento_id IN (1,3)
     AND IFNULL(c.empleado_select,0) > 0
     AND (k.k_usuario_id IS NULL OR k.k_usuario_id = 0)",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Completa usuario del kardex segun usuario de comprobante de compra.
SET @sql := IF(
  @has_usr = 1,
  "UPDATE kardex k
   INNER JOIN comprobantes_compras cc ON cc.id = k.k_operacion_id
   SET k.k_usuario_id = cc.empleado_select
   WHERE IFNULL(cc.empleado_select,0) > 0
     AND (k.k_usuario_id IS NULL OR k.k_usuario_id = 0)
     AND (
       IFNULL(k.k_movimiento,'A') = 'I'
       OR IFNULL(k.k_ecantidad,0) > 0
       OR UPPER(IFNULL(k.k_concepto,'')) LIKE 'COMPRA%'
     )",
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Intenta completar hora en k_fecha usando la hora de emision del comprobante.
UPDATE kardex k
INNER JOIN comprobantes c ON c.id = k.k_operacion_id
SET k.k_fecha = CONCAT(DATE(k.k_fecha), ' ', TIME(c.fecha_de_emision))
WHERE c.tipo_documento_id IN (1,3)
  AND TIME(IFNULL(c.fecha_de_emision, '00:00:00')) <> '00:00:00'
  AND TIME(k.k_fecha) = '00:00:00';

-- Intenta completar hora en k_fecha usando la hora de emision de compras.
UPDATE kardex k
INNER JOIN comprobantes_compras cc ON cc.id = k.k_operacion_id
SET k.k_fecha = CONCAT(DATE(k.k_fecha), ' ', TIME(cc.fecha_de_emision))
WHERE TIME(IFNULL(cc.fecha_de_emision, '00:00:00')) <> '00:00:00'
  AND TIME(k.k_fecha) = '00:00:00'
  AND (
    IFNULL(k.k_movimiento,'A') = 'I'
    OR IFNULL(k.k_ecantidad,0) > 0
    OR UPPER(IFNULL(k.k_concepto,'')) LIKE 'COMPRA%'
  );

-- Nota:
-- La hora historica exacta de registros antiguos en 00:00:00 no siempre se puede reconstruir.
-- Para nuevos registros, usar junto con: kardex_fecha_hora_20260306.sql + cambios de codigo.
