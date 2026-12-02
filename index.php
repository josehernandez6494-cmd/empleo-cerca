<?php
require_once __DIR__ . '/partes/sesion.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/funciones_vacantes.php';

// Con sesión, cada rol va directo a su página principal.
if (isset($_SESSION['rol'])) {
    redirigir($_SESSION['rol'] === 'empresa' ? 'mis_vacantes.php' : 'vacantes.php');
}

// Dato público y no privado: cuántas vacantes activas hay en la plataforma.
$total_activas = contar_vacantes_activas($conexion);

$titulo_pagina = 'Inicio | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta portada">
    <h1>Empleo cerca de ti</h1>
    <p>Negocios del municipio publican sus vacantes y estudiantes se postulan con su CV, sin intermediarios.</p>
    <p class="portada__dato"><strong><?php echo e($total_activas); ?></strong> vacantes activas en este momento.</p>
    <div class="acciones">
        <a class="boton" href="registro.php">Crear cuenta</a>
        <a class="boton boton--secundario" href="login.php">Ya tengo cuenta</a>
    </div>
</section>

<section class="tarjetas-columnas">
    <article class="tarjeta">
        <h2>Si buscas empleo</h2>
        <p>Busca por puesto, área o modalidad y postúlate con tu CV en PDF. Sigue el estado de cada postulación.</p>
    </article>
    <article class="tarjeta">
        <h2>Si tienes un negocio</h2>
        <p>Publica tus vacantes, revisa a los postulantes y márcalos como revisados, aceptados o rechazados.</p>
    </article>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
