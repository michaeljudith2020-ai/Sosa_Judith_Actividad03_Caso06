<?php
declare(strict_types=1);

final class Donaciones
{
    public function __construct(private PDO $db)
    {
    }

    public function campanas(): array
    {
        return $this->db->query(
            "SELECT c.id, c.codigo, c.nombre, c.estado,
                    GROUP_CONCAT(t.nombre ORDER BY t.nombre SEPARATOR ', ') AS aceptados
             FROM campanas c
             LEFT JOIN tipos_aceptados a ON a.campana_id = c.id
             LEFT JOIN tipos_articulo t ON t.id = a.tipo_id
             GROUP BY c.id, c.codigo, c.nombre, c.estado
             ORDER BY c.codigo"
        )->fetchAll();
    }

    public function tipos(): array
    {
        return $this->db->query('SELECT id, nombre FROM tipos_articulo ORDER BY id')->fetchAll();
    }

    public function historial(): array
    {
        return $this->db->query(
            'SELECT i.id, c.codigo, t.nombre AS tipo, i.cantidad, u.nombre AS atendio
             FROM ingresos i
             JOIN campanas c ON c.id = i.campana_id
             JOIN tipos_articulo t ON t.id = i.tipo_id
             JOIN usuarios u ON u.id = i.usuario_id
             ORDER BY i.id DESC'
        )->fetchAll();
    }

    public function acumulados(): array
    {
        return $this->db->query(
            'SELECT c.codigo, t.nombre AS tipo, COALESCE(SUM(i.cantidad), 0) AS total
             FROM tipos_aceptados a
             JOIN campanas c ON c.id = a.campana_id
             JOIN tipos_articulo t ON t.id = a.tipo_id
             LEFT JOIN ingresos i ON i.campana_id = a.campana_id AND i.tipo_id = a.tipo_id
             GROUP BY c.codigo, t.nombre
             ORDER BY c.codigo, t.nombre'
        )->fetchAll();
    }

    public function registrar(array $usuario, int $campanaId, int $tipoId, int $cantidad): array
    {
        if ($usuario['rol'] !== 'recepcion') {
            throw new DomainException('Solo Recepción puede registrar ingresos.');
        }

        if ($campanaId < 1 || $tipoId < 1) {
            throw new DomainException('Selecciona una campaña y un tipo de artículo.');
        }

        if ($cantidad < 1 || $cantidad > 2147483647) {
            throw new DomainException('La cantidad debe ser un entero positivo de hasta 2147483647.');
        }

        $this->db->beginTransaction();

        try {
            $consulta = $this->db->prepare('SELECT codigo, estado FROM campanas WHERE id = ? FOR UPDATE');
            $consulta->execute([$campanaId]);
            $campana = $consulta->fetch();

            if (!$campana || $campana['estado'] !== 'abierta') {
                throw new DomainException('Selecciona una campaña abierta.');
            }

            $consulta = $this->db->prepare(
                'SELECT t.nombre FROM tipos_aceptados a
                 JOIN tipos_articulo t ON t.id = a.tipo_id
                 WHERE a.campana_id = ? AND a.tipo_id = ?'
            );
            $consulta->execute([$campanaId, $tipoId]);
            $tipo = $consulta->fetchColumn();

            if ($tipo === false) {
                throw new DomainException('Ese tipo de artículo no está admitido en esta campaña.');
            }

            $consulta = $this->db->prepare(
                'INSERT INTO ingresos (campana_id, tipo_id, usuario_id, cantidad) VALUES (?, ?, ?, ?)'
            );
            $consulta->execute([$campanaId, $tipoId, $usuario['id'], $cantidad]);
            $id = $this->db->lastInsertId();

            $consulta = $this->db->prepare(
                'SELECT SUM(cantidad) FROM ingresos WHERE campana_id = ? AND tipo_id = ?'
            );
            $consulta->execute([$campanaId, $tipoId]);
            $acumulado = $consulta->fetchColumn();

            $this->db->commit();
            return ['id' => $id, 'codigo' => $campana['codigo'], 'tipo' => $tipo,
                'cantidad' => $cantidad, 'acumulado' => $acumulado];
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function cambiarEstado(array $usuario, int $campanaId, bool $abrir): string
    {
        if ($usuario['rol'] !== 'coordinacion') {
            throw new DomainException('Solo Coordinación puede abrir o cerrar campañas.');
        }

        $nuevo = $abrir ? 'abierta' : 'cerrada';
        $anterior = $abrir ? 'cerrada' : 'abierta';
        $consulta = $this->db->prepare('UPDATE campanas SET estado = ? WHERE id = ? AND estado = ?');
        $consulta->execute([$nuevo, $campanaId, $anterior]);

        if ($consulta->rowCount() !== 1) {
            throw new DomainException('La campaña no existe o su estado ya cambió.');
        }

        return $abrir ? 'Campaña abierta.' : 'Campaña cerrada. El historial se conservó.';
    }
}
