<?php
require_once __DIR__ . '/partes/sesion.php';
require_once __DIR__ . '/conexion.php';

if (isset($_SESSION['usuario_id'])) {
    redirigir('index.php');
}

$datos = ['nombre' => '', 'correo' => '', 'rol' => 'candidato', 'nombre_empresa' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre'         => trim($_POST['nombre'] ?? ''),
        'correo'         => mb_strtolower(trim($_POST['correo'] ?? '')),
        'rol'            => $_POST['rol'] ?? '',
        'nombre_empresa' => trim($_POST['nombre_empresa'] ?? ''),
    ];
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Validación en el servidor (la del navegador se puede saltar).
    if (mb_strlen($datos['nombre']) < 3 || mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
    }
    if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Escribe un correo válido.';
    }
    if (!in_array($datos['rol'], ['empresa', 'candidato'], true)) {
        $errores[] = 'Elige el tipo de cuenta.';
    }
    if ($datos['rol'] === 'empresa' && mb_strlen($datos['nombre_empresa']) < 2) {
        $errores[] = 'Escribe el nombre de tu negocio.';
    }
    if (strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($password !== $password2) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $consulta = $conexion->prepare('SELECT id FROM usuarios WHERE correo = ?');
        $consulta->bind_param('s', $datos['correo']);
        $consulta->execute();
        $ya_existe = $consulta->get_result()->fetch_assoc() !== null;
        $consulta->close();

        if ($ya_existe) {
            $errores[] = 'Ese correo ya tiene una cuenta. Inicia sesión.';
        }
    }

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $empresa = $datos['rol'] === 'empresa' ? $datos['nombre_empresa'] : null;

        $consulta = $conexion->prepare(
            'INSERT INTO usuarios (nombre, nombre_empresa, correo, password, rol) VALUES (?, ?, ?, ?, ?)'
        );
        $consulta->bind_param('sssss', $datos['nombre'], $empresa, $datos['correo'], $hash, $datos['rol']);
        $consulta->execute();
        $nuevo_id = $consulta->insert_id;
        $consulta->close();

        // Inicia sesión de inmediato.
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $nuevo_id;
        $_SESSION['nombre'] = $datos['nombre'];
        $_SESSION['rol'] = $datos['rol'];

        mensaje('exito', 'Cuenta creada. ¡Bienvenido(a)!');
        redirigir($datos['rol'] === 'empresa' ? 'mis_vacantes.php' : 'vacantes.php');
    }
}

$titulo_pagina = 'Crear cuenta | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta tarjeta--angosta">
    <h1>Crear cuenta</h1>

    <?php if (!empty($errores)): ?>
        <div class="aviso aviso--error" role="alert">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" class="formulario">
        <fieldset class="opciones-rol">
            <legend>Quiero…</legend>
            <label class="casilla">
                <input type="radio" name="rol" value="candidato" <?php echo $datos['rol'] === 'candidato' ? 'checked' : ''; ?>>
                Buscar empleo (candidato)
            </label>
            <label class="casilla">
                <input type="radio" name="rol" value="empresa" <?php echo $datos['rol'] === 'empresa' ? 'checked' : ''; ?>>
                Publicar vacantes (empresa)
            </label>
        </fieldset>

        <label for="nombre">Tu nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="100" required value="<?php echo e($datos['nombre']); ?>">

        <label for="nombre_empresa">Nombre del negocio <small>(solo empresas)</small></label>
        <input type="text" id="nombre_empresa" name="nombre_empresa" maxlength="150" value="<?php echo e($datos['nombre_empresa']); ?>">

        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" maxlength="150" required value="<?php echo e($datos['correo']); ?>">

        <label for="password">Contraseña <small>(mínimo 8 caracteres)</small></label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="password2">Repite la contraseña</label>
        <input type="password" id="password2" name="password2" minlength="8" required>

        <button type="submit" class="boton">Crear cuenta</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
