<?php
/*
 * La empresa ve a los postulantes de UNA de sus vacantes y cambia su estado.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';

$vacante_id = (int) ($_GET['vacante'] ?? 0);
$empresa_id = $_SESSION['usuario_id'];

// AISLAMIENTO: la vacante debe ser de esta empresa.
$consulta = $conexion->prepare('SELECT id, titulo, activa FROM vacantes WHERE id = ? AND empresa_id = ?');
$consulta->bind_param('ii', $vacante_id, $empresa_id);
$consulta->execute();
$vacante = $consulta->get_result()->fetch_assoc();
$consulta->close();

if ($vacante === null) {
    mensaje('error', 'La vacante no existe.');
    redirigir('mis_vacantes.php');
}

$consulta = $conexion->prepare(
    'SELECT p.id, p.estado, p.creada_en, p.cv_nombre, u.nombre, u.correo
     FROM postulaciones p
     JOIN usuarios u ON u.id = p.candidato_id
     WHERE p.vacante_id = ?
     ORDER BY p.creada_en'
);
$consulta->bind_param('i', $vacante_id);
$consulta->execute();
$postulantes = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$estados = ['pendiente', 'revisada', 'aceptada', 'rechazada'];

$titulo_pagina = 'Postulantes | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<p><a href="mis_vacantes.php">← Mis vacantes</a></p>
<section class="tarjeta">
    <h1>Postulantes</h1>
    <p class="vacante__empresa"><?php echo e($vacante['titulo']); ?><?php echo $vacante['activa'] ? '' : ' (inactiva)'; ?></p>

    <?php if (empty($postulantes)): ?>
        <p class="vacio">Nadie se ha postulado todavía.</p>
    <?php else: ?>
        <div class="tabla-desplazable">
            <table class="tabla">
                <thead>
                    <tr><th>Candidato</th><th>Fecha</th><th>CV</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($postulantes as $p): ?>
                        <tr>
                            <td data-etiqueta="Candidato">
                                <strong><?php echo e($p['nombre']); ?></strong><br>
                                <a href="mailto:<?php echo e($p['correo']); ?>"><?php echo e($p['correo']); ?></a>
                            </td>
                            <td data-etiqueta="Fecha"><?php echo e(date('d/m/Y', strtotime($p['creada_en']))); ?></td>
                            <td data-etiqueta="CV"><a href="cv.php?id=<?php echo e($p['id']); ?>" target="_blank" rel="noopener">Abrir PDF</a></td>
                            <td data-etiqueta="Estado">
                                <form method="post" action="postulacion_estado.php" class="cambio-estado">
                                    <input type="hidden" name="id" value="<?php echo e($p['id']); ?>">
                                    <select name="estado" aria-label="Estado de <?php echo e($p['nombre']); ?>">
                                        <?php foreach ($estados as $estado): ?>
                                            <option value="<?php echo e($estado); ?>" <?php echo $estado === $p['estado'] ? 'selected' : ''; ?>>
                                                <?php echo e(ucfirst($estado)); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="boton boton--chico">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
