<?php
/*
 * Cambia el estado de una postulación. Solo por POST y solo si la vacante es de esta empresa.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
requiere_post();
require_once __DIR__ . '/conexion.php';

$id = (int) ($_POST['id'] ?? 0);
$estado = $_POST['estado'] ?? '';
$empresa_id = $_SESSION['usuario_id'];

if (!in_array($estado, ['pendiente', 'revisada', 'aceptada', 'rechazada'], true)) {
    mensaje('error', 'Estado no válido.');
    redirigir('mis_vacantes.php');
}

// AISLAMIENTO: se busca la postulación a través de una vacante de esta empresa.
$consulta = $conexion->prepare(
    'SELECT p.vacante_id
     FROM postulaciones p
     JOIN vacantes v ON v.id = p.vacante_id
     WHERE p.id = ? AND v.empresa_id = ?'
);
$consulta->bind_param('ii', $id, $empresa_id);
$consulta->execute();
$postulacion = $consulta->get_result()->fetch_assoc();
$consulta->close();

if ($postulacion === null) {
    mensaje('error', 'La postulación no existe.');
    redirigir('mis_vacantes.php');
}

$consulta = $conexion->prepare('UPDATE postulaciones SET estado = ? WHERE id = ?');
$consulta->bind_param('si', $estado, $id);
$consulta->execute();
$consulta->close();

mensaje('exito', 'Estado actualizado a “' . $estado . '”.');
redirigir('postulantes.php?vacante=' . $postulacion['vacante_id']);
