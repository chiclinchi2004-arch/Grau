<?php
// Grau Bike - lista pública de productos (JSON)
ini_set('display_errors', '0');
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__ . '/../includes/almacen.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    header('Allow: GET');
    responder_error('Método no permitido.', 405);
}

try {
    responder_json(array_map('producto_publico', productos_listar()));
} catch (Throwable $e) {
    error_log('get_productos: ' . $e->getMessage());
    responder_json(['error' => 'No se pudieron cargar los productos.'], 500);
}
