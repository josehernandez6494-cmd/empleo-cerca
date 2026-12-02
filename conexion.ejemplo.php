<?php
/*
 * Copia este archivo como conexion.php y completa tus datos locales.
 * conexion.php no se sube a Git porque contiene la contraseña de MySQL.
 */

$servidor = 'localhost';
$usuario_bd = 'root';
$contrasena_bd = '';
$base_datos = 'empleocerca';

$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $base_datos);

if ($conexion->connect_error) {
    die('No fue posible conectar con la base de datos.');
}

$conexion->set_charset('utf8mb4');

