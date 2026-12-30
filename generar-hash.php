<?php
// Grau Bike - crea o actualiza la clave de administrador (solo por consola)
// Uso: C:\xampp\php\php.exe generar-hash.php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function fallar(string $mensaje): never
{
    fwrite(STDERR, "ERROR: $mensaje" . PHP_EOL);
    exit(1);
}

function pedir(string $texto): string
{
    echo $texto;
    $linea = fgets(STDIN);
    if ($linea === false) {
        fallar('No se pudo leer la clave.');
    }
    // Quita el BOM (entrada por tubería) y el salto de línea \r\n
    return rtrim(preg_replace('/^\xEF\xBB\xBF/', '', $linea), "\r\n");
}

if ($argc > 1) {
    fallar('La clave no se pasa como argumento. Ejecutá el script sin parámetros.');
}

echo "Aviso: la clave se verá en pantalla mientras la escribís." . PHP_EOL;
$clave = pedir('Nueva clave: ');

// Solo ASCII: la consola de Windows usa otra codificación que el navegador
if (!preg_match('/^[\x20-\x7E]*$/D', $clave)) {
    fallar('Usá solo letras sin tilde ni ñ, números y símbolos comunes.');
}
if ($clave !== trim($clave)) {
    fallar('La clave no puede empezar ni terminar con espacios.');
}
if (strlen($clave) < 10 || strlen($clave) > 72) {
    fallar('La clave debe tener entre 10 y 72 caracteres.');
}
if ($clave !== pedir('Repetí la clave: ')) {
    fallar('Las claves no coinciden.');
}

$destino = __DIR__ . '/config/config.php';
$antes = get_defined_constants(true)['user'] ?? [];

try {
    if (is_file($destino)) {
        require $destino;
    }
    // Completa lo que falte; las constantes ya definidas no se pisan
    @require __DIR__ . '/config/config.example.php';
} catch (Throwable $e) {
    fallar('No se pudo leer la configuración: ' . $e->getMessage());
}

$constantes = array_diff_key(get_defined_constants(true)['user'], $antes);
$constantes['GRAU_ADMIN_HASH'] = password_hash($clave, PASSWORD_DEFAULT);

$php = "<?php\n// Grau Bike - configuración generada por generar-hash.php. No subir a git.\n\n";
foreach ($constantes as $nombre => $valor) {
    $php .= 'define(' . var_export($nombre, true) . ', ' . var_export($valor, true) . ");\n";
}

$temporal = $destino . '.tmp';
if (file_put_contents($temporal, $php, LOCK_EX) !== strlen($php) || !rename($temporal, $destino)) {
    @unlink($temporal);
    fallar('No se pudo escribir config/config.php (revisá permisos).');
}

echo "Listo: clave guardada en config/config.php" . PHP_EOL;
