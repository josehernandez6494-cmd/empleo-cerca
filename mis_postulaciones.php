<?php
require_once __DIR__ . '/partes/sesion.php';
requiere_login('candidato');
require_once __DIR__ . '/conexion.php';

$candidato_id = $_SESSION['usuario_id'];

// Conteo por estado (GROUP BY) para el resumen del candidato.
$consulta = $conexion->prepare(
    'SELECT estado, COUNT(*) AS total FROM postulaciones WHERE candidato_id = ? GROUP BY estado'
);
$consulta->bind_param('i', $candidato_id);
$consulta->execute();
$conteo = ['pendiente' => 0, 'revisada' => 0, 'aceptada' => 0, 'rechazada' => 0];
foreach ($consulta->get_result()->fetch_all(MYSQLI_ASSOC) as $fila) {
    $conteo[$fila['estado']] = (int) $fila['total'];
}
$consulta->close();

$consulta = $conexion->prepare(
    'SELECT p.id, p.estado, p.creada_en, p.cv_nombre,
            v.id AS vacante_id, v.titulo, v.activa, u.nombre_empresa AS empresa
     FROM postulaciones p
     JOIN vacantes v ON v.id = p.vacante_id
     JOIN usuarios u ON u.id = v.empresa_id
     WHERE p.candidato_id = ?
     ORDER BY p.creada_en DESC'
);
$consulta->bind_param('i', $candidato_id);
$consulta->execute();
$postulaciones = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$titulo_pagina = 'Mis postulaciones | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <h1>Mis postulaciones</h1>

    <div class="contadores">
        <?php foreach ($conteo as $estado => $total): ?>
            <div class="contador contador--<?php echo e($estado); ?>">
                <strong><?php echo e($total); ?></strong>
                <span><?php echo e(ucfirst($estado)); ?>s</span>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($postulaciones)): ?>
        <p class="vacio">Aún no te postulas a ninguna vacante. <a href="vacantes.php">Busca vacantes</a>.</p>
    <?php else: ?>
        <div class="tabla-desplazable">
            <table class="tabla">
                <thead>
                    <tr><th>Vacante</th><th>Negocio</th><th>Enviada</th><th>CV</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($postulaciones as $p): ?>
                        <tr>
                            <td data-etiqueta="Vacante">
                                <a href="vacante.php?id=<?php echo e($p['vacante_id']); ?>"><?php echo e($p['titulo']); ?></a>
                                <?php if (!$p['activa']): ?><small>(cerrada)</small><?php endif; ?>
                            </td>
                            <td data-etiqueta="Negocio"><?php echo e($p['empresa']); ?></td>
                            <td data-etiqueta="Enviada"><?php echo e(date('d/m/Y', strtotime($p['creada_en']))); ?></td>
                            <td data-etiqueta="CV"><a href="cv.php?id=<?php echo e($p['id']); ?>" target="_blank" rel="noopener"><?php echo e($p['cv_nombre']); ?></a></td>
                            <td data-etiqueta="Estado"><span class="etiqueta etiqueta--<?php echo e($p['estado']); ?>"><?php echo e(ucfirst($p['estado'])); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
