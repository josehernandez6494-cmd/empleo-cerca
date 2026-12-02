<?php
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';

// Solo las vacantes de esta empresa, con su número de postulaciones.
$consulta = $conexion->prepare(
    'SELECT v.id, v.titulo, v.activa, v.creada_en,
            a.nombre AS area, m.nombre AS modalidad,
            COUNT(p.id) AS postulaciones
     FROM vacantes v
     JOIN areas a ON a.id = v.area_id
     JOIN modalidades m ON m.id = v.modalidad_id
     LEFT JOIN postulaciones p ON p.vacante_id = v.id
     WHERE v.empresa_id = ?
     GROUP BY v.id, v.titulo, v.activa, v.creada_en, a.nombre, m.nombre
     ORDER BY v.creada_en DESC'
);
$consulta->bind_param('i', $_SESSION['usuario_id']);
$consulta->execute();
$vacantes = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
$consulta->close();

$titulo_pagina = 'Mis vacantes | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <div class="titulo-con-accion">
        <h1>Mis vacantes</h1>
        <a class="boton" href="vacante_nueva.php">+ Publicar vacante</a>
    </div>

    <?php if (empty($vacantes)): ?>
        <p class="vacio">Aún no publicas vacantes. Empieza con “Publicar vacante”.</p>
    <?php else: ?>
        <div class="tabla-desplazable">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Vacante</th>
                        <th>Área · Modalidad</th>
                        <th>Estado</th>
                        <th>Postulantes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vacantes as $vacante): ?>
                        <tr>
                            <td data-etiqueta="Vacante">
                                <strong><?php echo e($vacante['titulo']); ?></strong><br>
                                <small>Publicada el <?php echo e(date('d/m/Y', strtotime($vacante['creada_en']))); ?></small>
                            </td>
                            <td data-etiqueta="Área · Modalidad"><?php echo e($vacante['area'] . ' · ' . $vacante['modalidad']); ?></td>
                            <td data-etiqueta="Estado">
                                <span class="etiqueta <?php echo $vacante['activa'] ? 'etiqueta--aceptada' : 'etiqueta--rechazada'; ?>">
                                    <?php echo $vacante['activa'] ? 'Activa' : 'Inactiva'; ?>
                                </span>
                            </td>
                            <td data-etiqueta="Postulantes">
                                <a href="postulantes.php?vacante=<?php echo e($vacante['id']); ?>">
                                    <?php echo e($vacante['postulaciones']); ?> ver
                                </a>
                            </td>
                            <td data-etiqueta="Acciones" class="tabla__acciones">
                                <a href="vacante_editar.php?id=<?php echo e($vacante['id']); ?>">Editar</a>
                                <a href="vacante_borrar.php?id=<?php echo e($vacante['id']); ?>" class="enlace-peligro">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
