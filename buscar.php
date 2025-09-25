<?php
include("conexion.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q === '') {
    echo '';
    exit;
}

$q = "%$q%";

// Consulta productos que contengan el texto en el nombre
$stmt = $conexion->prepare("SELECT id, nombre, precio, imagen FROM productos WHERE nombre LIKE ? LIMIT 10");
$stmt->bind_param("s", $q);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No se encontraron productos.</p>";
    exit;
}

echo '<div style="display:flex; flex-wrap: wrap; gap: 20px; justify-content:center;">';
while ($producto = $result->fetch_assoc()) {
    echo '<div style="width: 200px; border: 1px solid #ddd; border-radius:8px; padding:10px; text-align:center; background:#fff;">';
    echo '<img src="imagenes/' . htmlspecialchars($producto['imagen']) . '" alt="' . htmlspecialchars($producto['nombre']) . '" style="width:100%; height:150px; object-fit: contain; border-radius:5px; margin-bottom:8px;">';
    echo '<h4 style="margin: 0 0 5px 0; color:#333;">' . htmlspecialchars($producto['nombre']) . '</h4>';
    echo '<p style="color:#f39c12; font-weight:700; margin:0;">$' . number_format($producto['precio'], 2) . '</p>';
    echo '</div>';
}
echo '</div>';
?>
