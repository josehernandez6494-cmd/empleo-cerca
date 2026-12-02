<?php
// Este archivo contiene el inicio común de las páginas del sitio.
// Cada página carga antes partes/sesion.php.
$titulo_pagina = $titulo_pagina ?? 'EmpleoCerca México';
$rol_actual = $_SESSION['rol'] ?? null;
$aviso = tomar_mensaje();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titulo_pagina); ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="contenedor encabezado__contenido">
            <a class="logo" href="index.php">empleo<span>•</span>cerca</a>
            <nav class="navegacion" aria-label="Navegación principal">
                <?php if ($rol_actual === 'empresa'): ?>
                    <a href="mis_vacantes.php">Mis vacantes</a>
                    <a href="vacante_nueva.php">Publicar vacante</a>
                    <a href="resumen.php">Resumen</a>
                <?php elseif ($rol_actual === 'candidato'): ?>
                    <a href="vacantes.php">Buscar vacantes</a>
                    <a href="mis_postulaciones.php">Mis postulaciones</a>
                <?php else: ?>
                    <a href="index.php">Inicio</a>
                    <a href="login.php">Iniciar sesión</a>
                    <a href="registro.php">Crear cuenta</a>
                <?php endif; ?>
                <?php if ($rol_actual !== null): ?>
                    <a href="salir.php" class="navegacion__salir">Salir (<?php echo e($_SESSION['nombre']); ?>)</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="contenedor contenido-principal">
        <?php if ($aviso !== null): ?>
            <p class="aviso aviso--<?php echo e($aviso['tipo']); ?>" role="status"><?php echo e($aviso['texto']); ?></p>
        <?php endif; ?>
