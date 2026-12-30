<?php
// Grau Bike - cierre de sesión del administrador (POST: csrf)
ini_set('display_errors', '0');
require_once __DIR__ . '/../includes/sesion.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        responder_error('Método no permitido.', 405);
    }
    if (!verificar_csrf(post_texto('csrf'))) {
        responder_error('La página venció. Recargala e intentá de nuevo.', 403);
    }
    cerrar_sesion();
    responder_json(['ok' => true]);
} catch (Throwable $e) {
    error_log('admin_logout: ' . $e->getMessage());
    responder_error('Error interno. Intentá más tarde.', 500);
}
