<?php
/*
 * API privada de búsqueda de vacantes. Responde SIEMPRE JSON.
 *   GET api.php?q=texto&area=1&modalidad=2
 * Sin sesión responde 401 (no redirige: quien la llama es JavaScript, no una persona).
 */
require_once __DIR__ . '/partes/sesion.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['usuario_id'])) {
    responder(401, ['error' => 'Inicia sesión para usar la API.']);
}
if ($_SESSION['rol'] !== 'candidato') {
    responder(403, ['error' => 'Solo los candidatos pueden buscar vacantes.']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(405, ['error' => 'Método no permitido.']);
}

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/funciones_vacantes.php';

$texto = trim($_GET['q'] ?? '');
$area_id = (int) ($_GET['area'] ?? 0);
$modalidad_id = (int) ($_GET['modalidad'] ?? 0);

$vacantes = buscar_vacantes($conexion, $texto, $area_id, $modalidad_id);

$consulta = $conexion->prepare('SELECT vacante_id FROM postulaciones WHERE candidato_id = ?');
$consulta->bind_param('i', $_SESSION['usuario_id']);
$consulta->execute();
$postuladas = array_column($consulta->get_result()->fetch_all(MYSQLI_ASSOC), 'vacante_id');
$consulta->close();

// Solo se envían los campos que la página necesita.
$respuesta = [];
foreach ($vacantes as $vacante) {
    $respuesta[] = [
        'id'          => (int) $vacante['id'],
        'titulo'      => $vacante['titulo'],
        'empresa'     => $vacante['empresa'],
        'area'        => $vacante['area'],
        'modalidad'   => $vacante['modalidad'],
        'postulado'   => in_array($vacante['id'], $postuladas),
    ];
}

responder(200, [
    'total_activas' => contar_vacantes_activas($conexion),
    'vacantes'      => $respuesta,
]);
