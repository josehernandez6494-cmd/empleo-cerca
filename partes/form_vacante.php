<?php
/*
 * Formulario compartido por vacante_nueva.php y vacante_editar.php.
 * Variables esperadas: $datos, $errores, $areas, $modalidades, $texto_boton, $mostrar_activa.
 */
?>
<?php if (!empty($errores)): ?>
    <div class="aviso aviso--error" role="alert">
        <p>Revisa lo siguiente:</p>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="formulario">
    <label for="titulo">Título del puesto</label>
    <input type="text" id="titulo" name="titulo" maxlength="150" required
           value="<?php echo e($datos['titulo']); ?>">

    <div class="formulario__fila">
        <div>
            <label for="area_id">Área</label>
            <select id="area_id" name="area_id" required>
                <option value="">Elige…</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?php echo e($area['id']); ?>"
                        <?php echo (int) $area['id'] === (int) $datos['area_id'] ? 'selected' : ''; ?>>
                        <?php echo e($area['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="modalidad_id">Modalidad</label>
            <select id="modalidad_id" name="modalidad_id" required>
                <option value="">Elige…</option>
                <?php foreach ($modalidades as $modalidad): ?>
                    <option value="<?php echo e($modalidad['id']); ?>"
                        <?php echo (int) $modalidad['id'] === (int) $datos['modalidad_id'] ? 'selected' : ''; ?>>
                        <?php echo e($modalidad['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <label for="descripcion">Descripción (funciones, requisitos, horario, sueldo)</label>
    <textarea id="descripcion" name="descripcion" rows="7" required><?php echo e($datos['descripcion']); ?></textarea>

    <?php if ($mostrar_activa): ?>
        <label class="casilla">
            <input type="checkbox" name="activa" value="1" <?php echo $datos['activa'] ? 'checked' : ''; ?>>
            Vacante activa (visible para los candidatos)
        </label>
    <?php endif; ?>

    <div class="acciones">
        <button type="submit" class="boton"><?php echo e($texto_boton); ?></button>
        <a href="mis_vacantes.php" class="boton boton--secundario">Cancelar</a>
    </div>
</form>
