<?php
require_once __DIR__ . '/partes/sesion.php';

// Vacía la sesión, borra la cookie y destruye la sesión en el servidor.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Se abre una sesión nueva solo para el mensaje de despedida.
session_start();
mensaje('exito', 'Cerraste sesión.');
redirigir('login.php');
