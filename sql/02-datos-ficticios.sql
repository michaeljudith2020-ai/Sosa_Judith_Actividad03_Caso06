SET NAMES utf8mb4;
USE caso06_donaciones;

-- Datos de demostración. Ejecutar en una base recién creada.
START TRANSACTION;

INSERT INTO usuarios (nombre, usuario, clave_hash, rol) VALUES
    ('Ana', 'ana', '$2y$10$Yvsh1Da4kpMU4GzTDQCtwund82rdBKa.xxX/z036YeY/0BavUEWhq', 'recepcion'),
    ('Coordinación', 'coordinacion', '$2y$10$9uZvj9O7cb53eNDb9u9rOetCn6WQMZ1IzHz.EipJ2mlKm9i7BQrrS', 'coordinacion');

INSERT INTO campanas (codigo, nombre, estado)
VALUES ('DO-05', 'Colecta de útiles escolares', 'abierta');

INSERT INTO tipos_articulo (nombre) VALUES ('Cuadernos'), ('Lápices'), ('Ropa');

INSERT INTO tipos_aceptados (campana_id, tipo_id)
SELECT c.id, t.id FROM campanas c CROSS JOIN tipos_articulo t
WHERE c.codigo = 'DO-05' AND t.nombre IN ('Cuadernos', 'Lápices');

INSERT INTO ingresos (campana_id, tipo_id, usuario_id, cantidad)
SELECT c.id, t.id, u.id, 8
FROM campanas c CROSS JOIN tipos_articulo t CROSS JOIN usuarios u
WHERE c.codigo = 'DO-05' AND t.nombre = 'Cuadernos' AND u.usuario = 'ana';

COMMIT;
