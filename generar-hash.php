<?php
// =========================================================
// Grau Bike - Generador de hash (EJECUTAR UNA SOLA VEZ)
// =========================================================
// 1. Subí este archivo a C:/xampp/htdocs/Grau/
// 2. Abrí en el navegador: http://localhost/Grau/generar-hash.php
// 3. Copiá el hash que aparece y pegalo en C:/xampp/config/config.php
//    en la línea: define('GRAU_ADMIN_HASH', 'AQUI_EL_HASH');
// 4. BORRA ESTE ARCHIVO inmediatamente después. No lo dejes en el servidor.

require_once __DIR__ . '/config/config.php';

$clave = 'graubike2026'; // <-- CAMBIÁ ESTA CLAVE por la que quieras usar
$hash = password_hash($clave, PASSWORD_DEFAULT);

echo "<h2>Hash generado</h2>";
echo "<p>Copiá este valor y pegalo en <strong>C:/xampp/config/config.php</strong>:</p>";
echo "<textarea style='width:100%;height:80px;font-family:monospace;'>" . $hash . "</textarea>";
echo "<p><strong>IMPORTANTE:</strong> Borrá este archivo (generar-hash.php) después de copiar el hash.</p>";
?>
