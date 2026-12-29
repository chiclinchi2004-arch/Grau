<?php
// =========================================================
// Grau Bike - Login de administrador (backend, invisible al cliente)
// =========================================================
// Todo el control de acceso ocurre aquí. El navegador nunca ve
// el hash de la contraseña ni la lógica de bloqueo.

require_once __DIR__ . '/config/config.php';

header('Content-Type: application/json');
session_name(GRAU_SESSION_NAME);
session_start();

// Si se llama por GET, devolver solo el estado de sesión (sin recibir clave)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['logueado' => (isset($_SESSION['admin_logueado']) && $_SESSION['admin_logueado'] === true)]);
    exit;
}

$respuesta = ['exito' => false, 'mensaje' => ''];

// 1. Verificar bloqueo persistente (sesión del servidor)
if (isset($_SESSION['bloqueo_hasta']) && $_SESSION['bloqueo_hasta'] > time()) {
    $restantes = ceil(($_SESSION['bloqueo_hasta'] - time()) / 60);
    echo json_encode(['exito' => false, 'mensaje' => 'Demasiados intentos. Bloqueado por ' . $restantes . ' minutos más.', 'bloqueado' => true]);
    exit;
}

// 2. Inicializar contador de intentos
if (!isset($_SESSION['intentos_admin'])) {
    $_SESSION['intentos_admin'] = 0;
}

// 3. Verificar si ya se superó el límite (doble chequeo)
if ($_SESSION['intentos_admin'] >= GRAU_MAX_INTENTOS) {
    $_SESSION['bloqueo_hasta'] = time() + (GRAU_BLOQUEO_MINUTOS * 60);
    $_SESSION['intentos_admin'] = 0;
    echo json_encode(['exito' => false, 'mensaje' => 'Límite de intentos alcanzado. Bloqueado por ' . GRAU_BLOQUEO_MINUTOS . ' minutos.', 'bloqueo' => true]);
    exit;
}

// 4. Validar contraseña contra el hash guardado en config.php (fuera de htdocs)
$clave_ingresada = $_POST['clave'] ?? '';

if (empty($clave_ingresada)) {
    echo json_encode(['exito' => false, 'mensaje' => 'Ingresá la clave.']);
    exit;
}

if (empty(GRAU_ADMIN_HASH)) {
    echo json_encode(['exito' => false, 'mensaje' => 'El sistema no está configurado. Ejecutá generar-hash.php una vez.']);
    exit;
}

if (password_verify($clave_ingresada, GRAU_ADMIN_HASH)) {
    // Éxito: crear sesión de administrador
    $_SESSION['admin_logueado'] = true;
    $_SESSION['admin_tiempo'] = time();
    $_SESSION['intentos_admin'] = 0;
    echo json_encode(['exito' => true, 'mensaje' => 'Acceso concedido.']);
    exit;
}

// 5. Clave incorrecta: incrementar intentos
$_SESSION['intentos_admin']++;
$restantes = GRAU_MAX_INTENTOS - $_SESSION['intentos_admin'];

echo json_encode([
    'exito' => false,
    'mensaje' => 'Clave incorrecta. Te quedan ' . max(0, $restantes) . ' intento(s) antes del bloqueo.',
    'intentos' => $_SESSION['intentos_admin']
]);
exit;
?>
