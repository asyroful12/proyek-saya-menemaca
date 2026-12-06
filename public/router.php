<?php
/**
 * PHP Built-in Web Server Router
 */
$filePath = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (is_file($filePath)) {
    return false; // Serve requested file directly
}

require_once __DIR__ . '/index.php';
