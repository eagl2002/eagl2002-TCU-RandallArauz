<?php
// public/router.php
// Router para `php -S 127.0.0.1:3000 -t public public/router.php`
//
// - Sirve ficheros estáticos directamente (assets, imágenes, etc.)
// - Reescribe todo lo demás a index.php (SPA / rutas limpias)
// - Normaliza y evita traversal fuera de /public

$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Quita query string y decodifica
$path = urldecode(parse_url($uri, PHP_URL_PATH) ?: '/');

// Normaliza: evita .. y separadores de Windows
$normalized = str_replace(['..', '\\'], ['', '/'], $path);

// Ruta absoluta en /public
$docroot = __DIR__;
$target  = $docroot . $normalized;

// Si apunta a un archivo real dentro de /public, deja que el servidor lo sirva
if ($normalized !== '/' && is_file($target)) {
    return false; // php -S sirve el archivo tal cual (CSS, JS, imágenes, etc.)
}

// Para cualquier otra ruta, pasa por el front controller
require $docroot . '/index.php';
