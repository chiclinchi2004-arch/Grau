<?php
// Grau Bike - sesión de administrador, CSRF, intentos fallidos y respuestas JSON

if (is_file(__DIR__ . '/../config/config.php')) {
    require_once __DIR__ . '/../config/config.php';
}
// Valores por defecto si falta config.php o alguna constante
defined('GRAU_ADMIN_HASH')      || define('GRAU_ADMIN_HASH', '');
defined('GRAU_SESSION_NAME')    || define('GRAU_SESSION_NAME', 'grau_admin');
defined('GRAU_MAX_INTENTOS')    || define('GRAU_MAX_INTENTOS', 5);
defined('GRAU_BLOQUEO_MINUTOS') || define('GRAU_BLOQUEO_MINUTOS', 15);
defined('GRAU_SESION_MINUTOS')  || define('GRAU_SESION_MINUTOS', 120);
defined('GRAU_DATA_DIR')        || define('GRAU_DATA_DIR', __DIR__ . '/../data');

function admin_configurado(): bool
{
    return GRAU_ADMIN_HASH !== '';
}

// Llamar antes de imprimir cualquier salida
function iniciar_sesion(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) (GRAU_SESION_MINUTOS * 60));

    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    // La cookie vale para todo el sitio, también cuando responde un archivo de api/
    $dir = preg_replace('#/api$#', '', $dir);
    session_name(GRAU_SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => rtrim($dir, '/.') . '/',
        'httponly' => true,
        'samesite' => 'Strict',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Marca la sesión como administrador (tras verificar la clave)
function abrir_sesion_admin(): void
{
    iniciar_sesion();
    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['admin_hash'] = hash('sha256', GRAU_ADMIN_HASH);
    $_SESSION['admin_actividad'] = time();
}

function esta_logueado(): bool
{
    iniciar_sesion();
    if (!admin_configurado() || !isset($_SESSION['admin_hash'], $_SESSION['admin_actividad'])) {
        return false;
    }
    // Vence por inactividad o si cambió la clave
    if (time() - $_SESSION['admin_actividad'] > GRAU_SESION_MINUTOS * 60
        || !hash_equals(hash('sha256', GRAU_ADMIN_HASH), $_SESSION['admin_hash'])) {
        unset($_SESSION['admin_hash'], $_SESSION['admin_actividad']);
        return false;
    }
    $_SESSION['admin_actividad'] = time();
    return true;
}

function cerrar_sesion(): void
{
    iniciar_sesion();
    $_SESSION = [];
    $p = session_get_cookie_params();
    unset($p['lifetime']);
    setcookie(session_name(), '', ['expires' => time() - 3600] + $p);
    session_destroy();
}

function token_csrf(): string
{
    iniciar_sesion();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function verificar_csrf(?string $token): bool
{
    iniciar_sesion();
    return !empty($_SESSION['csrf']) && $token !== null && hash_equals($_SESSION['csrf'], $token);
}

// Campo de $_POST como texto ('' si falta o si llega como array)
function post_texto(string $campo): string
{
    return is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
}

function responder_json(array $datos, int $codigo = 200): never
{
    // Descarta avisos de PHP que hayan quedado en el búfer
    while (ob_get_level() > 0 && @ob_end_clean()) {
    }
    if (!headers_sent()) {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function responder_error(string $mensaje, int $codigo): never
{
    responder_json(['ok' => false, 'error' => $mensaje], $codigo);
}

// Lee, modifica y guarda data/intentos.json bajo candado
function modificar_intentos(callable $cambio): mixed
{
    $f = fopen(GRAU_DATA_DIR . '/intentos.json', 'c+');
    if (!$f || !flock($f, LOCK_EX)) {
        throw new RuntimeException('No se puede abrir el registro de intentos');
    }
    try {
        $lista = json_decode((string) stream_get_contents($f), true);
        $ahora = time();
        // Limpia las entradas vencidas
        $lista = array_filter(is_array($lista) ? $lista : [], fn($e) => ($e['hasta'] ?? 0) > $ahora);
        $resultado = $cambio($lista);
        $json = json_encode((object) $lista);
        if (!ftruncate($f, 0) || !rewind($f) || fwrite($f, $json) !== strlen($json) || !fflush($f)) {
            throw new RuntimeException('No se puede guardar el registro de intentos');
        }
        return $resultado;
    } finally {
        flock($f, LOCK_UN);
        fclose($f);
    }
}

// Cuenta el intento ANTES de verificar la clave (atómico ante pedidos paralelos)
function reservar_intento(): array
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
    return modificar_intentos(function (array &$lista) use ($ip) {
        $n = $lista[$ip]['n'] ?? 0;
        if ($n >= GRAU_MAX_INTENTOS) {
            return ['permitido' => false, 'restantes' => 0, 'espera' => $lista[$ip]['hasta'] - time()];
        }
        $espera = GRAU_BLOQUEO_MINUTOS * 60;
        $lista[$ip] = ['n' => $n + 1, 'hasta' => time() + $espera];
        return ['permitido' => true, 'restantes' => GRAU_MAX_INTENTOS - $n - 1, 'espera' => $espera];
    });
}

function borrar_intentos(): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
    modificar_intentos(function (array &$lista) use ($ip) {
        unset($lista[$ip]);
    });
}
