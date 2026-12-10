<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donaciones para una colecta</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <div class="contenedor">
        <p>IESTP Benjamín Franklin · Caso 06</p>
        <h1>Donaciones para una colecta</h1>
    </div>
</header>
<main class="contenedor">
    <?php if ($errorSistema !== null): ?>
        <p class="aviso error" role="alert"><?= e($errorSistema) ?></p>
    <?php else: ?>
        <?php if ($mensaje !== null): ?>
            <section class="aviso <?= e($mensaje['clase']) ?>" role="status">
                <strong><?= e($mensaje['texto']) ?></strong>
                <?php if (isset($mensaje['ingreso'])): $ingreso = $mensaje['ingreso']; ?>
                    <p>Ingreso #<?= e($ingreso['id']) ?> · <?= e($ingreso['codigo']) ?> ·
                        <?= e($ingreso['tipo']) ?> · Cantidad registrada: <b><?= e($ingreso['cantidad']) ?></b></p>
                    <p>Acumulado de <?= e($ingreso['tipo']) ?>: <b><?= e($ingreso['acumulado']) ?> unidades</b>.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if ($usuario === null): ?>
            <section class="tarjeta acceso">
                <h2>Iniciar sesión</h2>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="accion" value="entrar">
                    <label>Usuario <input name="usuario" autocomplete="username" required></label>
                    <label>Contraseña <input type="password" name="clave" autocomplete="current-password" required></label>
                    <button type="submit">Ingresar</button>
                </form>
            </section>
        <?php else: ?>
            <section class="tarjeta sesion">
                <p><b><?= e($usuario['nombre']) ?></b> · Cuenta <?= e($usuario['usuario']) ?> ·
                    <?= $usuario['rol'] === 'recepcion' ? 'Recepción' : 'Coordinación' ?></p>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button class="secundario" name="accion" value="salir">Cerrar sesión</button>
                </form>
            </section>

            <section class="tarjeta">
                <h2>RF1 · Campañas y artículos aceptados</h2>
                <div class="tabla">
                    <table>
                        <thead><tr><th>Código</th><th>Campaña</th><th>Estado</th><th>Artículos aceptados</th>
                            <?php if ($usuario['rol'] === 'coordinacion'): ?><th>Acción</th><?php endif; ?></tr></thead>
                        <tbody>
                        <?php foreach ($campanas as $campana): ?>
                            <tr>
                                <td><?= e($campana['codigo']) ?></td>
                                <td><?= e($campana['nombre']) ?></td>
                                <td><span class="estado"><?= e(ucfirst($campana['estado'])) ?></span></td>
                                <td><?= e($campana['aceptados'] ?? 'Sin artículos asignados') ?></td>
                                <?php if ($usuario['rol'] === 'coordinacion'): ?>
                                    <td>
                                        <form method="post">
                                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                            <input type="hidden" name="campana_id" value="<?= e($campana['id']) ?>">
                                            <?php if ($campana['estado'] === 'abierta'): ?>
                                                <button name="accion" value="cerrar">Cerrar campaña</button>
                                            <?php else: ?>
                                                <button name="accion" value="abrir">Abrir campaña</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($usuario['rol'] === 'recepcion'): ?>
                <section class="tarjeta">
                    <h2>RF2 · Registrar ingreso</h2>
                    <p>Consulta los artículos aceptados de la campaña antes de guardar.</p>
                    <form method="post" class="registro">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                        <input type="hidden" name="accion" value="registrar">
                        <label>Campaña
                            <select name="campana_id" required>
                                <option value="">Selecciona una campaña</option>
                                <?php foreach ($campanas as $campana): ?>
                                    <option value="<?= e($campana['id']) ?>">
                                        <?= e($campana['codigo']) ?> · <?= e($campana['estado']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>Tipo de artículo
                            <select name="tipo_id" required>
                                <option value="">Selecciona un artículo</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?= e($tipo['id']) ?>"><?= e($tipo['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>Cantidad <input type="number" name="cantidad" min="1" max="2147483647" step="1" required></label>
                        <button type="submit">Guardar ingreso</button>
                    </form>
                </section>
            <?php endif; ?>

            <section class="tarjeta">
                <h2>RF3 · Acumulado por tipo</h2>
                <div class="tabla">
                    <table>
                        <thead><tr><th>Campaña</th><th>Artículo</th><th>Unidades acumuladas</th></tr></thead>
                        <tbody>
                        <?php foreach ($acumulados as $fila): ?>
                            <tr><td><?= e($fila['codigo']) ?></td><td><?= e($fila['tipo']) ?></td><td><?= e($fila['total']) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="tarjeta">
                <h2>Historial de ingresos</h2>
                <div class="tabla">
                    <table>
                        <thead><tr><th>Ingreso</th><th>Campaña</th><th>Artículo</th><th>Cantidad</th><th>Atendió</th></tr></thead>
                        <tbody>
                        <?php foreach ($historial as $fila): ?>
                            <tr>
                                <td><?= e($fila['id']) ?></td><td><?= e($fila['codigo']) ?></td>
                                <td><?= e($fila['tipo']) ?></td><td><?= e($fila['cantidad']) ?></td><td><?= e($fila['atendio']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>
