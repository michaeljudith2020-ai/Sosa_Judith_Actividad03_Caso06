USE caso06_donaciones;

-- Historial de DO-05. Después de las dos pruebas aparecen 8 y 4 cuadernos.
SELECT i.id, c.codigo AS campana, t.nombre AS articulo, i.cantidad, u.usuario
FROM ingresos i
JOIN campanas c ON c.id = i.campana_id
JOIN tipos_articulo t ON t.id = i.tipo_id
JOIN usuarios u ON u.id = i.usuario_id
WHERE c.codigo = 'DO-05'
ORDER BY i.id;

-- Muestra el total y número de ingresos, incluso para tipos con cero ingresos.
SELECT t.nombre AS articulo, COUNT(i.id) AS ingresos,
       COALESCE(SUM(i.cantidad), 0) AS acumulado
FROM campanas c
CROSS JOIN tipos_articulo t
LEFT JOIN ingresos i ON i.campana_id = c.id AND i.tipo_id = t.id
WHERE c.codigo = 'DO-05'
GROUP BY t.id, t.nombre
ORDER BY t.id;
