<?php
require_once __DIR__ . '/partes/sesion.php';
require_once __DIR__ . '/conexion.php';

if (isset($_SESSION['usuario_id'])) {
    redirigir('index.php');
}

$correo = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = mb_strtolower(trim($_POST['correo'] ?? ''));
    $password = $_POST['password'] ?? '';

    $consulta = $conexion->prepare('SELECT id, nombre, password, rol FROM usuarios WHERE correo = ?');
    $consulta->bind_param('s', $correo);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    // password_verify compara la contraseña escrita con el hash guardado.
    if ($usuario !== null && password_verify($password, $usuario['password'])) {
        // Nuevo id de sesión: evita que alguien reutilice uno anterior (fijación de sesión).
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        redirigir($usuario['rol'] === 'empresa' ? 'mis_vacantes.php' : 'vacantes.php');
    }

    // Mensaje genérico: no revela si el correo existe.
    $error = 'Correo o contraseña incorrectos.';
}

$titulo_pagina = 'Iniciar sesión | EmpleoCerca México';
require __DIR__ . '/partes/cabecera.php';
?>
<section class="tarjeta tarjeta--angosta">
    <h1>Iniciar sesión</h1>
    <?php if ($error !== ''): ?>
        <p class="aviso aviso--error" role="alert"><?php echo e($error); ?></p>
    <?php endif; ?>
    <form method="post" class="formulario">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" required value="<?php echo e($correo); ?>">

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="boton">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Créala aquí</a></p>
</section>
<?php require __DIR__ . '/partes/pie.php'; ?>
