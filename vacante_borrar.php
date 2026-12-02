<?php
/*
 * Borrar vacante en dos pasos:
 *   GET  → muestra la confirmación (no borra nada).
 *   POST → borra, solo si es de esta empresa y no tiene postulaciones.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$empresa_id = $_SESSION['usuario_id'];

// Trae la vacante (de esta empresa) y cuántas postulaciones tiene.
$consulta = $conexion->prepare(
    'SELECT v.id, v.titulo, COUNT(p.id) AS postulaciones
     FROM vacantes v
     LEFT JOIN postulaciones p ON p.vacante_id = v.id
     WHERE v.id = ? AND v.empresa_id = ?
     GROUP BY v.id, v.titulo'
);
$consulta->bind_param('ii', $id, $empresa_id);
$consulta->execute();
$vacante = $consulta->get_result()->fetch_assoc();
$consulta->close();

if ($vacante === null) {
    mensaje('error', 'La vacante no existe.');
    redirigir('mis_vacantes.php');
}

// La llave foránea es ON DELETE RESTRICT: no se borra el historial de los candidatos.
$tiene_postulaciones = (int) $vacante['postulaciones'] > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tiene_postulaciones) {
        mensaje('error', 'No se puede borrar una vacante con postulaciones. Desactívala desde Editar.');
        redirigir('mis_vacantes.php');
    }

    $consulta = $conexion->prepare('DELETE FROM vacantes WHERE id = ? AND empresa_id = ?');
    $consulta->bind_param('ii', $id, $empresa_id);
    $consulta->execute();
    $consulta->close();

    mensaje('exito', 'Vacante borrada.');
    redirigir('mis_vacantes.php');
}

$titulo_pagina = 'Borrar vacante | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta tarjeta--angosta">
    <h1>Borrar vacante</h1>
    <?php if ($tiene_postulaciones): ?>
        <p class="aviso aviso--error">
            “<?php echo e($vacante['titulo']); ?>” tiene <?php echo e($vacante['postulaciones']); ?> postulación(es)
            y no se puede borrar. Puedes desactivarla para que ya no aparezca en las búsquedas.
        </p>
        <div class="acciones">
            <a class="boton" href="vacante_editar.php?id=<?php echo e($vacante['id']); ?>">Ir a editar</a>
            <a class="boton boton--secundario" href="mis_vacantes.php">Volver</a>
        </div>
    <?php else: ?>
        <p>¿Seguro que quieres borrar “<strong><?php echo e($vacante['titulo']); ?></strong>”? Esta acción no se puede deshacer.</p>
        <form method="post" class="acciones">
            <input type="hidden" name="id" value="<?php echo e($vacante['id']); ?>">
            <button type="submit" class="boton boton--peligro">Sí, borrar</button>
            <a class="boton boton--secundario" href="mis_vacantes.php">Cancelar</a>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
