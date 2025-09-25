<?php
include("conexion.php");

if (!isset($_GET['id']) || !isset($_GET['tipo'])) {
    die("Datos incompletos.");
}

$idProducto = intval($_GET['id']);
$tipo = $_GET['tipo']; // 'envio' o 'recoger'

// Obtener datos del producto
$sql = "SELECT nombre, precio FROM productos WHERE id = $idProducto";
$result = $conexion->query($sql);

if ($result->num_rows == 0) {
    die("Producto no encontrado.");
}

$producto = $result->fetch_assoc();

// Obtener tallas disponibles para este producto
$sqlTallas = "SELECT talla FROM producto_tallas WHERE id_producto = $idProducto";
$resultTallas = $conexion->query($sqlTallas);

$tallas = [];
if ($resultTallas->num_rows > 0) {
    while ($filaTalla = $resultTallas->fetch_assoc()) {
        $tallas[] = $filaTalla['talla'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Formulario de <?= ($tipo == 'envio') ? 'Compra con Envío' : 'Reserva para recoger' ?> - StepElite</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #111;
            color: #f0c14b;
            padding: 30px;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            align-items: center;
        }
        form {
            background: #222;
            padding: 30px 40px;
            max-width: 520px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(240, 193, 75, 0.8);
            color: #f0c14b;
        }
        h2, h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #f0c14b;
        }
        input[type=text],
        input[type=email],
        input[type=tel],
        input[type=number],
        input[type=password],
        select {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 18px;
            border-radius: 8px;
            border: 1.5px solid #f0c14b;
            background: #111;
            color: #f0c14b;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input[type=text]:focus,
        input[type=email]:focus,
        input[type=tel]:focus,
        input[type=number]:focus,
        input[type=password]:focus,
        select:focus {
            border-color: #ddb843;
            outline: none;
            box-shadow: 0 0 8px #ddb843;
            background: #222;
        }
        button {
            width: 100%;
            padding: 14px 0;
            font-size: 18px;
            font-weight: 700;
            background: #f0c14b;
            color: #222;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 0 15px rgba(240, 193, 75, 0.9);
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #ddb843;
        }
        /* Placeholder color */
        ::placeholder {
            color: #bbb;
        }
    </style>
</head>
<body>

    <form action="procesar_formulario.php" method="post">
        <h2><?= ($tipo == 'envio') ? 'Formulario de Compra con Envío' : 'Formulario de Reserva para recoger en tienda' ?></h2>
        <h3>Producto: <?= htmlspecialchars($producto['nombre']) ?> - $<?= number_format($producto['precio'], 2) ?></h3>

        <input type="hidden" name="idProducto" value="<?= $idProducto ?>" />
        <input type="hidden" name="tipo" value="<?= $tipo ?>" />

        <label for="talla">Seleccione talla:</label>
        <select name="talla" id="talla" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($tallas as $t): ?>
                <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="nombre">Nombre completo:</label>
        <input type="text" name="nombre" id="nombre" required />

        <label for="telefono">Número de teléfono:</label>
        <input type="tel" name="telefono" id="telefono" pattern="[0-9+ ]{7,15}" placeholder="Ej: +503 71234567" required />

        <label for="email">Correo electrónico:</label>
        <input type="email" name="email" id="email" required />

        <?php if ($tipo == 'envio'): ?>
            <label for="direccion">Dirección (calle, número, colonia):</label>
            <input type="text" name="direccion" id="direccion" required />

            <label for="ciudad">Ciudad:</label>
            <input type="text" name="ciudad" id="ciudad" required />

            <label for="codigo_postal">Código postal:</label>
            <input type="text" name="codigo_postal" id="codigo_postal" required />
        <?php endif; ?>

        <h3>Datos de la tarjeta</h3>

        <label for="num_tarjeta">Número de tarjeta:</label>
        <input type="text" name="num_tarjeta" id="num_tarjeta" pattern="[0-9]{13,19}" maxlength="19" placeholder="Sin espacios" required />

        <label for="fecha_vencimiento">Fecha de vencimiento (MM/AA):</label>
        <input type="text" name="fecha_vencimiento" id="fecha_vencimiento" pattern="^(0[1-9]|1[0-2])\/?([0-9]{2})$" placeholder="MM/AA" required />

        <label for="cvv">CVV:</label>
        <input type="password" name="cvv" id="cvv" pattern="[0-9]{3,4}" maxlength="4" required />

        <label for="nombre_titular">Nombre del titular:</label>
        <input type="text" name="nombre_titular" id="nombre_titular" required />

        <button type="submit">Enviar <?= ($tipo == 'envio') ? 'Compra' : 'Reserva' ?></button>
    </form>

</body>
</html>
