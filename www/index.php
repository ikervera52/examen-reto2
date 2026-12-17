<?php
$env = parse_ini_file(__DIR__ . '/.env');

$host = $env['DB_HOST'] ?? 'db';
$db   = $env['DB_NAME'] ?? '';
$user = $env['DB_USER'] ?? '';
$pass = $env['DB_PASS'] ?? '';

try {
    new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "Iker Vera Magro, conexión correcta a la base de datos.";
} catch (PDOException $e) {
    echo "Error de conexión a la base de datos: " . $e->getMessage();
}

?>