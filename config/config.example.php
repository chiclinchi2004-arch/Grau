<?php
// Grau Bike - ejemplo de configuración.
// No copiar a mano: ejecutar "php generar-hash.php" para crear config/config.php

define('GRAU_ADMIN_HASH', '');          // hash de la clave de administrador
define('GRAU_SESSION_NAME', 'grau_admin');
define('GRAU_MAX_INTENTOS', 5);         // intentos fallidos antes del bloqueo
define('GRAU_BLOQUEO_MINUTOS', 15);
define('GRAU_SESION_MINUTOS', 120);     // cierre por inactividad
