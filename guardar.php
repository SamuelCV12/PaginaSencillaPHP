<?php
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre === '') {
        // Nombre vacío: volver al formulario con un error simple
        header('Location: index.php?error=1');
        exit;
    }

    // Validar que solo contenga letras y espacios (sin números ni caracteres especiales)
    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $nombre)) {
        header('Location: index.php?error=2');
        exit;
    }

    // Insertar de forma segura usando sentencias preparadas (evita inyección SQL)
    $stmt = $pdo->prepare("INSERT INTO nombres (nombre) VALUES (:nombre)");
    $stmt->execute(['nombre' => $nombre]);

    header('Location: index.php?ok=1');
    exit;
}

// Si alguien entra directo sin enviar el formulario, lo mandamos al inicio
header('Location: index.php');
exit;
