<?php
/*
 * Búsqueda de vacantes (texto + área + modalidad).
 * Funciona sin JavaScript (formulario GET). Con JavaScript, js/app.js
 * consulta api.php con fetch y actualiza los resultados sin recargar.
 */
require_once __DIR__ . '/partes/sesion.php';
requiere_login('candidato');
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/partes/funciones_vacantes.php';

$texto = trim($_GET['q'] ?? '');
$area_id = (int) ($_GET['area'] ?? 0);
$modalidad_id = (int) ($_GET['modalidad'] ?? 0);

$areas = leer_catalogo($conexion, 'areas');
$modalidades = leer_catalogo($conexion, 'modalidades');
$total_activas = contar_vacantes_activas($conexion);
$vacantes = buscar_vacantes($conexion, $texto, $area_id, $modalidad_id);

// Ids de las vacantes a las que este candidato ya se postuló (para marcarlas).
$consulta = $conexion->prepare('SELECT vacante_id FROM postulaciones WHERE candidato_id = ?');
$consulta->bind_param('i', $_SESSION['usuario_id']);
$consulta->execute();
$postuladas = array_column($consulta->get_result()->fetch_all(MYSQLI_ASSOC), 'vacante_id');
$consulta->close();

$titulo_pagina = 'Buscar vacantes | EmpleoCerca México';
$usa_javascript = true;
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta">
    <h1>Buscar vacantes</h1>
    <form method="get" class="buscador" id="buscador">
        <div class="buscador__texto">
            <label for="q">Puesto, palabra clave o negocio</label>
            <input type="search" id="q" name="q" maxlength="80" value="<?php echo e($texto); ?>" placeholder="Ej. soporte, PHP, papelería">
        </div>
        <div>
            <label for="area">Área</label>
            <select id="area" name="area">
                <option value="0">Todas</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?php echo e($area['id']); ?>" <?php echo (int) $area['id'] === $area_id ? 'selected' : ''; ?>>
                        <?php echo e($area['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="modalidad">Modalidad</label>
            <select id="modalidad" name="modalidad">
                <option value="0">Todas</option>
                <?php foreach ($modalidades as $modalidad): ?>
                    <option value="<?php echo e($modalidad['id']); ?>" <?php echo (int) $modalidad['id'] === $modalidad_id ? 'selected' : ''; ?>>
                        <?php echo e($modalidad['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="boton">Buscar</button>
    </form>
</section>

<p id="estado-busqueda" class="estado-busqueda" aria-live="polite">
    <?php if ($total_activas === 0): ?>
        Todavía no hay vacantes publicadas. Vuelve pronto.
    <?php elseif (empty($vacantes)): ?>
        Sin resultados para tu búsqueda. Prueba con otras palabras o quita algún filtro.
    <?php else: ?>
        <?php echo e(count($vacantes)); ?> vacante(s) encontrada(s).
    <?php endif; ?>
</p>

<div id="resultados" class="rejilla-vacantes">
    <?php foreach ($vacantes as $vacante): ?>
        <article class="tarjeta vacante">
            <h2 class="vacante__titulo"><?php echo e($vacante['titulo']); ?></h2>
            <p class="vacante__empresa"><?php echo e($vacante['empresa']); ?></p>
            <p class="vacante__datos">
                <span class="etiqueta"><?php echo e($vacante['area']); ?></span>
                <span class="etiqueta"><?php echo e($vacante['modalidad']); ?></span>
                <?php if (in_array($vacante['id'], $postuladas)): ?>
                    <span class="etiqueta etiqueta--aceptada">Ya te postulaste</span>
                <?php endif; ?>
            </p>
            <a class="boton boton--secundario" href="vacante.php?id=<?php echo e($vacante['id']); ?>">Ver detalle</a>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/partes/pie.php'; ?>
