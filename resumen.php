<?php
/*
 * Resumen de la empresa: totales con COUNT, SUM y GROUP BY.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';

$empresa_id = $_SESSION['usuario_id'];

// Por vacante: cuántas postulaciones hay en cada estado.
// SUM(condición) suma 1 por cada fila donde la condición es verdadera.
$consulta = $conexion->prepare(
    "SELECT v.titulo, v.activa,
            COUNT(p.id) AS total,
            COALESCE(SUM(p.estado = 'pendiente'), 0) AS pendientes,
            COALESCE(SUM(p.estado = 'revisada'), 0)  AS revisadas,
            COALESCE(SUM(p.estado = 'aceptada'), 0)  AS aceptadas,
            COALESCE(SUM(p.estado = 'rechazada'), 0) AS rechazadas
     FROM vacantes v
     LEFT JOIN postulaciones p ON p.vacante_id = v.id
     WHERE v.empresa_id = ?
     GROUP BY v.id, v.titulo, v.activa
     ORDER BY total DESC, v.titulo"
);
$consulta->bind_param('i', $empresa_id);
$consulta->execute();
$por_vacante = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

// Por área: vacantes publicadas y postulaciones recibidas.
$consulta = $conexion->prepare(
    'SELECT a.nombre AS area,
            COUNT(DISTINCT v.id) AS vacantes,
            COUNT(p.id) AS postulaciones
     FROM vacantes v
     JOIN areas a ON a.id = v.area_id
     LEFT JOIN postulaciones p ON p.vacante_id = v.id
     WHERE v.empresa_id = ?
     GROUP BY a.id, a.nombre
     ORDER BY postulaciones DESC'
);
$consulta->bind_param('i', $empresa_id);
$consulta->execute();
$por_area = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$total_vacantes = count($por_vacante);
$total_activas = count(array_filter($por_vacante, fn($v) => (int) $v['activa'] === 1));
$total_postulaciones = array_sum(array_column($por_vacante, 'total'));
$total_pendientes = array_sum(array_column($por_vacante, 'pendientes'));

$titulo_pagina = 'Resumen | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <h1>Resumen</h1>
    <div class="contadores">
        <div class="contador"><strong><?php echo e($total_vacantes); ?></strong><span>Vacantes</span></div>
        <div class="contador contador--aceptada"><strong><?php echo e($total_activas); ?></strong><span>Activas</span></div>
        <div class="contador"><strong><?php echo e($total_postulaciones); ?></strong><span>Postulaciones</span></div>
        <div class="contador contador--pendiente"><strong><?php echo e($total_pendientes); ?></strong><span>Por revisar</span></div>
    </div>

    <?php if ($total_vacantes === 0): ?>
        <p class="vacio">Publica tu primera vacante para ver aquí sus números.</p>
    <?php else: ?>
        <h2>Postulaciones por vacante</h2>
        <div class="tabla-desplazable">
            <table class="tabla">
                <thead>
                    <tr><th>Vacante</th><th>Total</th><th>Pendientes</th><th>Revisadas</th><th>Aceptadas</th><th>Rechazadas</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($por_vacante as $fila): ?>
                        <tr>
                            <td data-etiqueta="Vacante"><?php echo e($fila['titulo']); ?><?php echo $fila['activa'] ? '' : ' <small>(inactiva)</small>'; ?></td>
                            <td data-etiqueta="Total"><strong><?php echo e($fila['total']); ?></strong></td>
                            <td data-etiqueta="Pendientes"><?php echo e($fila['pendientes']); ?></td>
                            <td data-etiqueta="Revisadas"><?php echo e($fila['revisadas']); ?></td>
                            <td data-etiqueta="Aceptadas"><?php echo e($fila['aceptadas']); ?></td>
                            <td data-etiqueta="Rechazadas"><?php echo e($fila['rechazadas']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2>Por área</h2>
        <div class="tabla-desplazable">
            <table class="tabla">
                <thead><tr><th>Área</th><th>Vacantes</th><th>Postulaciones</th></tr></thead>
                <tbody>
                    <?php foreach ($por_area as $fila): ?>
                        <tr>
                            <td data-etiqueta="Área"><?php echo e($fila['area']); ?></td>
                            <td data-etiqueta="Vacantes"><?php echo e($fila['vacantes']); ?></td>
                            <td data-etiqueta="Postulaciones"><?php echo e($fila['postulaciones']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
