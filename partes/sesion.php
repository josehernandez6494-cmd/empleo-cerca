<?php
/*
 * Funciones comunes de sesión, seguridad y mensajes.
 * Todas las páginas lo cargan al inicio (antes de enviar HTML).
 */

session_start();

// Escapa cualquier texto antes de imprimirlo en HTML (evita XSS).
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Guarda un mensaje para mostrarlo en la siguiente página (después de redirigir).
function mensaje(string $tipo, string $texto): void
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Devuelve el mensaje pendiente y lo borra para que salga una sola vez.
function tomar_mensaje(): ?array
{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $mensaje;
}

function redirigir(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

// Guardia: detiene la página si no hay sesión o si el rol no corresponde.
function requiere_login(?string $rol = null): void
{
    if (!isset($_SESSION['usuario_id'])) {
        mensaje('error', 'Inicia sesión para continuar.');
        redirigir('login.php');
    }

    if ($rol !== null && $_SESSION['rol'] !== $rol) {
        mensaje('error', 'Esa página no corresponde a tu tipo de cuenta.');
        redirigir('index.php');
    }
}

// Guardia para formularios que modifican datos: solo se aceptan por POST.
function requiere_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Método no permitido.');
    }
}
