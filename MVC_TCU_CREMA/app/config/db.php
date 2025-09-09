<?php
$host = '127.0.0.1';
$port = '3306';
$db   = 'TCU_CREMA';
$user = 'root';
$pass = '1234';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

error_log("[db.php] Intentando conectar: host={$host}; port={$port}; dbname={$db}");
try {
  $pdo = new PDO($dsn, $user, $pass, $options);
  error_log("[db.php] ✅ Conectado. driver=" . $pdo->getAttribute(PDO::ATTR_DRIVER_NAME));
  return $pdo;
} catch (PDOException $e) {
  error_log("[db.php][ERROR] " . $e->getMessage());
  throw $e; // deja que lo capture index.php
}
