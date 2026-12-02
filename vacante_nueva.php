<?php
require_once __DIR__ . '/partes/sesion.php';
requiere_login('empresa');
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/funciones_vacantes.php';

$areas = leer_catalogo($conexion, 'areas');
$modalidades = leer_catalogo($conexion, 'modalidades');
$datos = ['titulo' => '', 'descripcion' => '', 'area_id' => 0, 'modalidad_id' => 0, 'activa' => 1];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$datos, $errores] = validar_vacante($_POST, $areas, $modalidades);
    $datos['activa'] = 1; // Toda vacante nueva se publica activa.

    if (empty($errores)) {
        // empresa_id sale de la sesión, nunca del formulario.
        $consulta = $conexion->prepare(
            'INSERT INTO vacantes (empresa_id, area_id, modalidad_id, titulo, descripcion)
             VALUES (?, ?, ?, ?, ?)'
        );
        $consulta->bind_param(
            'iiiss',
            $_SESSION['usuario_id'],
            $datos['area_id'],
            $datos['modalidad_id'],
            $datos['titulo'],
            $datos['descripcion']
        );
        $consulta->execute();
        $consulta->close();

        mensaje('exito', 'Vacante publicada.');
        redirigir('mis_vacantes.php');
    }
}

$titulo_pagina = 'Publicar vacante | EmpleoCerca México';
$texto_boton = 'Publicar vacante';
$mostrar_activa = false;
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <h1>Publicar vacante</h1>
    <?php require __DIR__ . '/partes/form_vacante.php'; ?>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
