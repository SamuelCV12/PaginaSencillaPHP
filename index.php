<?php
require_once __DIR__ . '/config/db.php';

$mensaje = "";
$tipoMensaje = ""; // "exito" o "error"

if (isset($_GET['ok'])) {
    $mensaje = "¡Nombre guardado con éxito!";
    $tipoMensaje = "exito";
} elseif (isset($_GET['error'])) {
    $tipoMensaje = "error";
    if ($_GET['error'] == '1') {
        $mensaje = "El nombre no puede estar vacío.";
    } elseif ($_GET['error'] == '2') {
        $mensaje = "El nombre solo puede contener letras y espacios (sin números).";
    } else {
        $mensaje = "Ocurrió un error al guardar.";
    }
}

// Traer los últimos nombres guardados (opcional, para verlo funcionando)
$stmt = $pdo->query("SELECT id, nombre, fecha_creacion FROM nombres ORDER BY id DESC LIMIT 10");
$nombres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Guardar Nombre - PHP + MySQL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 0 20px;
        }

        h1 {
            color: #333;
        }

        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            flex: 1;
            padding: 8px;
            font-size: 16px;
        }

        button {
            padding: 8px 16px;
            font-size: 16px;
            cursor: pointer;
        }

        .exito {
            color: green;
        }

        .error {
            color: red;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Ingresa tu nombre</h1>

    <?php if ($mensaje): ?>
        <p class="<?= $tipoMensaje ?>"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form action="guardar.php" method="POST">
        <input type="text" name="nombre" placeholder="Escribe tu nombre" required pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$" title="Solo se permiten letras y espacios (sin números)">
        <button type="submit">Guardar</button>
    </form>

    <?php if ($nombres): ?>
        <h2>Últimos nombres guardados</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Fecha</th>
            </tr>
            <?php foreach ($nombres as $fila): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($fila['id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($fila['nombre']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($fila['fecha_creacion']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>