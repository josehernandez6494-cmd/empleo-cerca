<?php
/*
 * Entrega el PDF de una postulación SOLO a:
 *   - el candidato que la envió, o
 *   - la empresa dueña de la vacante.
 * Los archivos viven fuera de la carpeta pública; esta es la única puerta.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/archivos.php';

$id = (int) ($_GET['id'] ?? 0);
$usuario_id = $_SESSION['usuario_id'];

$consulta = $conexion->prepare(
    'SELECT p.cv_nombre, p.cv_ruta
     FROM postulaciones p
     JOIN vacantes v ON v.id = p.vacante_id
     WHERE p.id = ? AND (p.candidato_id = ? OR v.empresa_id = ?)'
);
$consulta->bind_param('iii', $id, $usuario_id, $usuario_id);
$consulta->execute();
$cv = $consulta->get_result()->fetch_assoc();
$consulta->close();

$ruta = $cv !== null ? CARPETA_CV . '/' . basename($cv['cv_ruta']) : '';

if ($cv === null || !is_file($ruta)) {
    http_response_code(404);
    exit('El archivo no existe.');
}

// Nombre de descarga sin caracteres raros.
$nombre_descarga = preg_replace('/[^A-Za-z0-9._-]/', '_', $cv['cv_nombre']);

header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($ruta));
header('Content-Disposition: inline; filename="' . $nombre_descarga . '"');
header('X-Content-Type-Options: nosniff');
readfile($ruta);
