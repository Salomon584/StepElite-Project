<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    die("Producto no especificado.");
}

$idProducto = intval($_GET['id']);

$sql = "SELECT stock, nombre FROM productos WHERE id = $idProducto";
$result = $conexion->query($sql);

if ($result->num_rows == 0) {
    die("Producto no encontrado.");
}

$producto = $result->fetch_assoc();

if ($producto['stock'] <= 0) {
    die("Lo sentimos, el producto '{$producto['nombre']}' está agotado.");
}

$nuevoStock = $producto['stock'] - 1;
$sqlUpdate = "UPDATE productos SET stock = $nuevoStock WHERE id = $idProducto";

if ($conexion->query($sqlUpdate) === TRUE) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8" />
        <title>Compra Exitosa - StepElite</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #111;
                color: #f0c14b;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
                padding: 20px;
            }
            .mensaje {
                background-color: #222;
                border: 2px solid #f0c14b;
                padding: 30px 40px;
                border-radius: 15px;
                max-width: 420px;
                text-align: center;
                box-shadow: 0 0 20px rgba(240, 193, 75, 0.8);
            }
            .mensaje h2 {
                margin-bottom: 20px;
                font-weight: 700;
            }
            .mensaje p {
                font-size: 18px;
                margin: 10px 0;
            }
            a {
                display: inline-block;
                margin-top: 25px;
                padding: 12px 30px;
                background-color: #f0c14b;
                color: #111;
                font-weight: 700;
                text-decoration: none;
                border-radius: 12px;
                box-shadow: 0 0 15px rgba(240, 193, 75, 0.9);
                transition: background-color 0.3s ease;
            }
            a:hover {
                background-color: #ddb843;
            }
        </style>
    </head>
    <body>
        <div class="mensaje">
            <h2>¡Gracias por tu compra!</h2>
            <p>Has comprado el producto <strong><?= htmlspecialchars($producto['nombre']) ?></strong>.</p>
            <p>Pronto nos pondremos en contacto contigo para coordinar el envío.</p>
            <a href="productos.php">Volver al catálogo</a>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "Error al actualizar el stock: " . $conexion->error;
}
?>
