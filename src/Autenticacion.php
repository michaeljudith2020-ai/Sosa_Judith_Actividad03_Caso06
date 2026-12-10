<?php
declare(strict_types=1);

function autenticar(PDO $db, string $usuario, string $clave): ?array
{
    $consulta = $db->prepare(
        'SELECT id, nombre, usuario, clave_hash, rol FROM usuarios WHERE usuario = ?'
    );
    $consulta->execute([$usuario]);
    $cuenta = $consulta->fetch();

    if (!$cuenta || !password_verify($clave, $cuenta['clave_hash'])) {
        return null;
    }

    unset($cuenta['clave_hash']);
    return $cuenta;
}
