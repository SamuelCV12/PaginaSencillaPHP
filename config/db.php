<?php
// Datos de conexión a la base de datos
// Ajusta estos valores según tu entorno (XAMPP, servidor propio, etc.)
$host = "127.0.0.1";
$port = "8889";
$db = "app_nombre";
$user = "root";
$pass = "root";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // En producción no mostrar el error real al usuario
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
