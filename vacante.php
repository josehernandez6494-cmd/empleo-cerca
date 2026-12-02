<?php
/*
 * Detalle de una vacante para el candidato, con el formulario para postularse.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('candidato');
require_once __DIR__ . '/conexion.php';

$id = (int) ($_GET['id'] ?? 0);
$candidato_id = $_SESSION['usuario_id'];

$consulta = $conexion->prepare(
    'SELECT v.id, v.titulo, v.descripcion, v.activa, v.creada_en,
            a.nombre AS area, m.nombre AS modalidad, u.nombre_empresa AS empresa
     FROM vacantes v
     JOIN areas a ON a.id = v.area_id
     JOIN modalidades m ON m.id = v.modalidad_id
     JOIN usuarios u ON u.id = v.empresa_id
     WHERE v.id = ?'
);
$consulta->bind_param('i', $id);
$consulta->execute();
$vacante = $consulta->get_result()->fetch_assoc();
$consulta->close();

// ¿Ya se postuló? (para mostrar su estado en vez del formulario)
$consulta = $conexion->prepare('SELECT estado, creada_en FROM postulaciones WHERE vacante_id = ? AND candidato_id = ?');
$consulta->bind_param('ii', $id, $candidato_id);
$consulta->execute();
$postulacion = $consulta->get_result()->fetch_assoc();
$consulta->close();

// Una vacante inactiva solo la ve quien ya se había postulado.
if ($vacante === null || (!$vacante['activa'] && $postulacion === null)) {
    mensaje('error', 'La vacante no existe o ya no está disponible.');
    redirigir('vacantes.php');
}

$titulo_pagina = $vacante['titulo'] . ' | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<p><a href="vacantes.php">← Volver a la búsqueda</a></p>
<article class="tarjeta">
    <h1><?php echo e($vacante['titulo']); ?></h1>
    <p class="vacante__empresa"><?php echo e($vacante['empresa']); ?></p>
    <p class="vacante__datos">
        <span class="etiqueta"><?php echo e($vacante['area']); ?></span>
        <span class="etiqueta"><?php echo e($vacante['modalidad']); ?></span>
        <small>Publicada el <?php echo e(date('d/m/Y', strtotime($vacante['creada_en']))); ?></small>
    </p>
    <!-- nl2br después de escapar: respeta los saltos de línea sin permitir HTML. -->
    <div class="vacante__descripcion"><?php echo nl2br(e($vacante['descripcion'])); ?></div>
</article>

<section class="tarjeta tarjeta--angosta">
    <?php if ($postulacion !== null): ?>
        <h2>Ya te postulaste</h2>
        <p>
            Enviaste tu CV el <?php echo e(date('d/m/Y', strtotime($postulacion['creada_en']))); ?>.
            Estado: <span class="etiqueta etiqueta--<?php echo e($postulacion['estado']); ?>"><?php echo e(ucfirst($postulacion['estado'])); ?></span>
        </p>
        <a href="mis_postulaciones.php">Ver todas mis postulaciones</a>
    <?php else: ?>
        <h2>Postularme</h2>
        <form method="post" action="postular.php" enctype="multipart/form-data" class="formulario">
            <input type="hidden" name="vacante_id" value="<?php echo e($vacante['id']); ?>">
            <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
            <label for="cv">Tu CV en PDF (máximo 2 MB)</label>
            <input type="file" id="cv" name="cv" accept="application/pdf,.pdf" required>
            <button type="submit" class="boton">Enviar postulación</button>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
