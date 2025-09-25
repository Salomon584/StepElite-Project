<?php
include("conexion.php");

// Obtener ID desde la URL
$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : null;

// Validar que se envió un ID
if (!$id_usuario) {
    die("ID de usuario no especificado.");
}

// Obtener datos del usuario
$sql_usuario = "SELECT nombre, email FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql_usuario);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result_usuario = $stmt->get_result();
$usuario = $result_usuario->fetch_assoc();

// Si no se encuentra el usuario
if (!$usuario) {
    die("Usuario no encontrado.");
}

// Obtener historial de compras por email
$sql_historial = "
    SELECT o.id AS id_orden, o.fecha_pedido, p.nombre AS producto, o.talla, o.tipo, o.ciudad
    FROM ordenes o
    INNER JOIN productos p ON o.id_producto = p.id
    WHERE o.email = ?
    ORDER BY o.fecha_pedido DESC
";
$stmt2 = $conexion->prepare($sql_historial);
$stmt2->bind_param("s", $usuario["email"]);
$stmt2->execute();
$result_historial = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil - StepElite</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            color: white;
            padding: 20px;
        }
        .perfil {
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
        }
        h1, h2 {
            color: #f0c14b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #444;
            text-align: left;
        }
        th {
            background-color: #333;
        }
        .cerrar-sesion {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background-color: crimson;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .cerrar-sesion:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
    <div class="perfil">


    <a href="index.php" style="
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #f0c14b;
    color: #111;
    font-weight: bold;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    z-index: 1000;
">Volver al Inicio</a>


        <h1>Perfil de Usuario</h1>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']); ?></p>
        <p><strong>Correo electrónico:</strong> <?= htmlspecialchars($usuario['email']); ?></p>

        <h2>Historial de Compras</h2>
        <?php if ($result_historial->num_rows > 0): ?>
            <table>
                <tr>
                    <th>ID Orden</th>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Talla</th>
                    <th>Tipo de Pago</th>
                    <th>Ciudad</th>
                </tr>
                <?php while ($row = $result_historial->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_orden']; ?></td>
                        <td><?= $row['fecha_pedido']; ?></td>
                        <td><?= $row['producto']; ?></td>
                        <td><?= $row['talla'] ?: 'N/A'; ?></td>
                        <td><?= $row['tipo']; ?></td>
                        <td><?= $row['ciudad'] ?: 'N/A'; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No tienes compras registradas.</p>
        <?php endif; ?>


    </div>
</body>
</html>

