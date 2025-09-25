<?php
include("conexion.php");

// Recoger y sanitizar datos
$idProducto = intval($_POST['idProducto'] ?? 0);
$tipo = $_POST['tipo'] ?? '';
$talla = $_POST['talla'] ?? '';
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$email = trim($_POST['email'] ?? '');
$direccion = $tipo === 'envio' ? trim($_POST['direccion'] ?? '') : null;
$ciudad = $tipo === 'envio' ? trim($_POST['ciudad'] ?? '') : null;
$codigo_postal = $tipo === 'envio' ? trim($_POST['codigo_postal'] ?? '') : null;
$num_tarjeta = preg_replace('/\s+/', '', $_POST['num_tarjeta'] ?? '');
$fecha_vencimiento = trim($_POST['fecha_vencimiento'] ?? '');
$cvv = trim($_POST['cvv'] ?? '');
$nombre_titular = trim($_POST['nombre_titular'] ?? '');

// Validaciones básicas (puedes ampliar según necesidad)
if (!$idProducto || !$tipo || !$talla || !$nombre || !$telefono || !$email || !$num_tarjeta || !$fecha_vencimiento || !$cvv || !$nombre_titular) {
    die("Faltan datos obligatorios.");
}

if ($tipo === 'envio' && (!$direccion || !$ciudad || !$codigo_postal)) {
    die("Faltan datos de envío.");
}

// Verificar stock disponible para la talla
$sqlStock = "SELECT stock FROM producto_tallas WHERE id_producto = ? AND talla = ? LIMIT 1";
$stmtStock = $conexion->prepare($sqlStock);
$stmtStock->bind_param("is", $idProducto, $talla);
$stmtStock->execute();
$resultStock = $stmtStock->get_result();

if ($resultStock->num_rows === 0) {
    die("Talla no válida.");
}

$stockData = $resultStock->fetch_assoc();

if ($stockData['stock'] < 1) {
    die("La talla seleccionada está agotada.");
}

// Insertar orden
$sqlInsert = "INSERT INTO ordenes (id_producto, talla, tipo, nombre_cliente, telefono, email, direccion, ciudad, codigo_postal, num_tarjeta, fecha_vencimiento, cvv, nombre_titular) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmtInsert = $conexion->prepare($sqlInsert);

$stmtInsert->bind_param(
    "issssssssssss",
    $idProducto,
    $talla,
    $tipo,
    $nombre,
    $telefono,
    $email,
    $direccion,
    $ciudad,
    $codigo_postal,
    $num_tarjeta,
    $fecha_vencimiento,
    $cvv,
    $nombre_titular
);

if ($stmtInsert->execute()) {
    // Restar stock
    $sqlUpdateStock = "UPDATE producto_tallas SET stock = stock - 1 WHERE id_producto = ? AND talla = ?";
    $stmtUpdate = $conexion->prepare($sqlUpdateStock);
    $stmtUpdate->bind_param("is", $idProducto, $talla);
    $stmtUpdate->execute();

    // Redirigir según tipo
    if ($tipo === 'envio') {
        header("Location: comprar.php?id=$idProducto&tipo=$tipo");
    } else {
        header("Location: reservar.php?id=$idProducto&tipo=$tipo");
    }
    exit;
} else {
    die("Error al guardar la orden. Inténtalo nuevamente.");
}
