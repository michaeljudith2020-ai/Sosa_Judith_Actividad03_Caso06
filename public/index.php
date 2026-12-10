<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/../src/Conexion.php';
require __DIR__ . '/../src/Autenticacion.php';
require __DIR__ . '/../src/Donaciones.php';

function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? $valor : '';
}

function enteroPositivo(string $valor): int
{
    $valor = ltrim(trim($valor), '0');
    if (!preg_match('/^[0-9]{1,10}$/D', $valor) || (float) $valor > 2147483647) {
        return 0;
    }
    return (int) $valor;
}

function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function volver(): never
{
    header('Location: index.php', true, 303);
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$usuario = $_SESSION['usuario'] ?? null;
$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$errorSistema = null;
$campanas = $tipos = $historial = $acumulados = [];
$configLocal = __DIR__ . '/../config/database.php';

try {
    if (!is_file($configLocal)) {
        throw new RuntimeException('Falta el archivo local config/database.php');
    }
    $db = conectar(require $configLocal);
    $donaciones = new Donaciones($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (!hash_equals($_SESSION['csrf'], campo('csrf'))) {
                throw new DomainException('El formulario venció. Intenta de nuevo desde esta página.');
            }

            $accion = campo('accion');
            if ($accion === 'entrar' && $usuario === null) {
                $cuenta = autenticar($db, trim(campo('usuario')), campo('clave'));
                if ($cuenta === null) {
                    throw new DomainException('Usuario o contraseña incorrectos.');
                }
                session_regenerate_id(true);
                $_SESSION['usuario'] = $cuenta;
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
            } elseif ($accion === 'salir') {
                $_SESSION = [];
                session_regenerate_id(true);
            } elseif ($usuario === null) {
                throw new DomainException('Inicia sesión para continuar.');
            } elseif ($accion === 'registrar') {
                $resultado = $donaciones->registrar(
                    $usuario,
                    enteroPositivo(campo('campana_id')),
                    enteroPositivo(campo('tipo_id')),
                    enteroPositivo(campo('cantidad'))
                );
                $_SESSION['mensaje'] = ['clase' => 'exito', 'texto' => 'Ingreso guardado.', 'ingreso' => $resultado];
            } elseif (in_array($accion, ['abrir', 'cerrar'], true)) {
                $texto = $donaciones->cambiarEstado($usuario, enteroPositivo(campo('campana_id')), $accion === 'abrir');
                $_SESSION['mensaje'] = ['clase' => 'exito', 'texto' => $texto];
            } else {
                throw new DomainException('La operación solicitada no está disponible.');
            }
        } catch (DomainException $error) {
            $_SESSION['mensaje'] = ['clase' => 'error', 'texto' => $error->getMessage()];
        }
        volver();
    }

    if ($usuario !== null) {
        $campanas = $donaciones->campanas();
        $tipos = $donaciones->tipos();
        $historial = $donaciones->historial();
        $acumulados = $donaciones->acumulados();
    }
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(503);
    $errorSistema = 'Revisa que MySQL esté iniciado, que los SQL estén importados y que config/database.php tenga los datos correctos.';
}

require __DIR__ . '/../vistas/inicio.php';
