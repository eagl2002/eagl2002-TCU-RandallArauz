<?php
$pdo = require __DIR__ . '/../config/db.php';
$u = 'admin';
$p = 'admin123'; // cámbiala luego
$hash = password_hash($p, PASSWORD_BCRYPT);
$pdo->prepare('INSERT IGNORE INTO users (username, password_hash, role) VALUES (?,?, "admin")')
    ->execute([$u, $hash]);
echo "Admin creado: {$u} / {$p}\n";
