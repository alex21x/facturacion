-- Agregar tipos de pago Plin y Culqui si no existen

INSERT INTO `tipo_pagos` (`tipo_pago`, `comentario`, `activo`, `estado`)
SELECT 'Plin', '', 0, 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tipo_pagos` WHERE `tipo_pago` = 'Plin');

INSERT INTO `tipo_pagos` (`tipo_pago`, `comentario`, `activo`, `estado`)
SELECT 'Culqui', '', 0, 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tipo_pagos` WHERE `tipo_pago` = 'Culqui');
