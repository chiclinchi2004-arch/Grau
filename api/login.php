<?php
// Grau Bike - inicio de sesión del administrador (POST: clave, csrf)
ini_set('display_errors', '0');
require_once __DIR__ . '/../includes/sesion.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        responder_error('Método no permitido.', 405);
    }
    if (!admin_configurado()) {
        responder_error('El acceso de administrador todavía no está configurado.', 503);
    }
    if (!verificar_csrf(post_texto('csrf'))) {
        responder_error('La página venció. Recargala e intentá de nuevo.', 403);
    }
    $clave = post_texto('clave');
    if ($clave === '') {
        responder_error('Ingresá la clave.', 400);
    }

    $intento = reservar_intento();
    $minutos = (int) ceil($intento['espera'] / 60);
    if (!$intento['permitido']) {
        header('Retry-After: ' . $intento['espera']);
        responder_error("Demasiados intentos. Probá de nuevo en $minutos minuto(s).", 429);
    }

    // bcrypt ignora lo que pase de 72 bytes: se rechaza
    if (strlen($clave) > 72 || !password_verify($clave, GRAU_ADMIN_HASH)) {
        responder_error($intento['restantes'] > 0
            ? "Clave incorrecta. Te quedan {$intento['restantes']} intento(s)."
            : "Clave incorrecta. Acceso bloqueado por $minutos minuto(s).", 401);
    }

    borrar_intentos();
    abrir_sesion_admin();
    responder_json(['ok' => true, 'csrf' => token_csrf()]);
} catch (Throwable $e) {
    error_log('admin_login: ' . $e->getMessage());
    responder_error('Error interno. Intentá más tarde.', 500);
}
