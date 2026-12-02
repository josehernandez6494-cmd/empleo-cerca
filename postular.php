<?php
/*
 * Recibe la postulación: valida la vacante, que no exista otra postulación
 * del mismo candidato y el PDF; guarda el archivo fuera de la carpeta pública.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('candidato');
requiere_post();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/archivos.php';

$vacante_id = (int) ($_POST['vacante_id'] ?? 0);
$candidato_id = $_SESSION['usuario_id'];
$volver = 'vacante.php?id=' . $vacante_id;

// Si el archivo rebasa post_max_size, PHP deja $_POST vacío.
if ($vacante_id === 0) {
    mensaje('error', 'No se recibió la postulación. Revisa que el CV pese menos de 2 MB.');
    redirigir('vacantes.php');
}

// 1. La vacante existe y está activa.
$consulta = $conexion->prepare('SELECT id FROM vacantes WHERE id = ? AND activa = 1');
$consulta->bind_param('i', $vacante_id);
$consulta->execute();
$existe = $consulta->get_result()->fetch_assoc() !== null;
$consulta->close();

if (!$existe) {
    mensaje('error', 'La vacante ya no está disponible.');
    redirigir('vacantes.php');
}

// 2. Una sola postulación por vacante (además lo garantiza la llave UNIQUE de la tabla).
$consulta = $conexion->prepare('SELECT id FROM postulaciones WHERE vacante_id = ? AND candidato_id = ?');
$consulta->bind_param('ii', $vacante_id, $candidato_id);
$consulta->execute();
$ya_postulado = $consulta->get_result()->fetch_assoc() !== null;
$consulta->close();

if ($ya_postulado) {
    mensaje('error', 'Ya te habías postulado a esta vacante.');
    redirigir($volver);
}

// 3. El CV: PDF real, máximo 2 MB.
[$cv_ruta, $error] = guardar_cv($_FILES['cv'] ?? []);
if ($error !== null) {
    mensaje('error', $error);
    redirigir($volver);
}

// El nombre original solo se guarda para mostrarlo (siempre escapado).
$cv_nombre = mb_substr(basename($_FILES['cv']['name']), 0, 255);

$consulta = $conexion->prepare(
    'INSERT INTO postulaciones (vacante_id, candidato_id, cv_nombre, cv_ruta) VALUES (?, ?, ?, ?)'
);
$consulta->bind_param('iiss', $vacante_id, $candidato_id, $cv_nombre, $cv_ruta);

try {
    $consulta->execute();
} catch (mysqli_sql_exception $excepcion) {
    // Doble clic o dos pestañas: la llave UNIQUE rechaza el duplicado. Se borra el PDF sobrante.
    unlink(CARPETA_CV . '/' . $cv_ruta);
    mensaje('error', 'Ya te habías postulado a esta vacante.');
    redirigir($volver);
}
$consulta->close();

mensaje('exito', 'Postulación enviada. La empresa verá tu CV.');
redirigir('mis_postulaciones.php');
