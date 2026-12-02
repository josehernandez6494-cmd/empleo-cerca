<?php
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/funciones_vacantes.php';

$id = (int) ($_GET['id'] ?? 0);
$empresa_id = $_SESSION['usuario_id'];

// AISLAMIENTO: la vacante debe ser de esta empresa (AND empresa_id = ?).
$consulta = $conexion->prepare(
    'SELECT id, titulo, descripcion, area_id, modalidad_id, activa
     FROM vacantes WHERE id = ? AND empresa_id = ?'
);
$consulta->bind_param('ii', $id, $empresa_id);
$consulta->execute();
$vacante = $consulta->get_result()->fetch_assoc();
$consulta->close();

if ($vacante === null) {
    mensaje('error', 'La vacante no existe.');
    redirigir('mis_vacantes.php');
}

$areas = leer_catalogo($conexion, 'areas');
$modalidades = leer_catalogo($conexion, 'modalidades');
$datos = $vacante;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$datos, $errores] = validar_vacante($_POST, $areas, $modalidades);

    if (empty($errores)) {
        $consulta = $conexion->prepare(
            'UPDATE vacantes
             SET titulo = ?, descripcion = ?, area_id = ?, modalidad_id = ?, activa = ?
             WHERE id = ? AND empresa_id = ?'
        );
        $consulta->bind_param(
            'ssiiiii',
            $datos['titulo'],
            $datos['descripcion'],
            $datos['area_id'],
            $datos['modalidad_id'],
            $datos['activa'],
            $id,
            $empresa_id
        );
        $consulta->execute();
        $consulta->close();

        mensaje('exito', 'Vacante actualizada.');
        redirigir('mis_vacantes.php');
    }
}

$titulo_pagina = 'Editar vacante | EmpleoCerca México';
$texto_boton = 'Guardar cambios';
$mostrar_activa = true;
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <h1>Editar vacante</h1>
    <?php require __DIR__ . '/partes/form_vacante.php'; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
