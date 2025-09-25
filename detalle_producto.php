<?php
include("conexion.php");

// Obtener ID del producto de la URL
$id_producto = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_producto <= 0) {
    die("ID de producto no válido.");
}

// Consultar datos del producto
$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}

// Obtener tallas disponibles
$sqlTallas = "SELECT talla FROM producto_tallas WHERE id_producto = ?";
$stmtTallas = $conexion->prepare($sqlTallas);
$stmtTallas->bind_param("i", $id_producto);
$stmtTallas->execute();
$resultTallas = $stmtTallas->get_result();
$tallas = [];
while ($row = $resultTallas->fetch_assoc()) {
    $tallas[] = $row['talla'];
}

// Leer imágenes extras de la carpeta productos_extra/{id}/
$img_dir = "imagenes/productos_extra/" . $id_producto . "/";
$imagenes_extra = [];
if (is_dir($img_dir)) {
    $files = scandir($img_dir);
    foreach ($files as $file) {
        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif'])) {
            $imagenes_extra[] = $img_dir . $file;
        }
    }
}

// Comentarios de ejemplo
$comentarios = [
    ["usuario" => "Ana", "mensaje" => "Excelente calidad y muy cómodo."],
    ["usuario" => "Carlos", "mensaje" => "Llegó rápido y el servicio fue muy bueno."],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Detalle del producto - <?= htmlspecialchars($producto['nombre']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            color: white;
            max-width: 900px;
            margin: 20px auto;
            padding: 10px;
        }
        a.volver {
            display: inline-block;
            margin-bottom: 20px;
            color: #f0c14b;
            text-decoration: none;
            font-weight: bold;
            background-color: #222;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        a.volver:hover {
            background-color: #444;
        }
        h1 {
            color: #f0c14b;
            margin-bottom: 10px;
            text-align: center;
        }
        .producto-info {
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }
        .imagenes-detalle {
            display: flex;
            gap: 15px;
            align-items: flex-start;
            margin-bottom: 20px;
            justify-content: center;
        }
        #imagen-principal {
            width: 400px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 0 10px rgba(240,193,75,0.8);
            cursor: default;
        }
        .miniaturas {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
        }
        .miniatura {
            width: 80px;
            cursor: pointer;
            border-radius: 5px;
            object-fit: cover;
            border: 2px solid transparent;
            transition: border-color 0.2s;
            box-shadow: 0 0 6px rgba(240,193,75,0.6);
        }
        .miniatura:hover {
            border-color: #f0c14b;
        }
        p {
            line-height: 1.5;
            white-space: pre-line;
        }
        .precio {
            font-size: 1.6em;
            font-weight: bold;
            margin-bottom: 15px;
            color: #f0c14b;
            text-align: center;
        }
        .tallas {
            margin-bottom: 20px;
            text-align: center;
        }
        .tallas span {
            display: inline-block;
            background: #f0c14b;
            color: #222;
            padding: 6px 12px;
            border-radius: 20px;
            margin: 0 8px 8px 0;
            font-weight: bold;
            cursor: default;
            user-select: none;
        }
        .botones {
            margin-top: 20px;
            text-align: center;
        }
        .boton {
            background-color: #f0c14b;
            border: none;
            padding: 12px 30px;
            margin: 0 10px 15px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            color: #222;
            text-decoration: none;
            box-shadow: 0 0 10px rgba(240,193,75,0.8);
            transition: background-color 0.3s ease;
            display: inline-block;
        }
        .boton:hover {
            background-color: #ddb843;
        }
        .boton:disabled, .boton[disabled] {
            background-color: #999 !important;
            cursor: not-allowed;
            box-shadow: none;
            color: #555 !important;
        }
        .comentarios {
            margin-top: 40px;
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }
        .comentarios h2 {
            color: #f0c14b;
            margin-bottom: 15px;
            text-align: center;
        }
        .comentario {
            background-color: #333;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .comentario strong {
            color: #f0c14b;
        }
    </style>
</head>
<body>
    <a href="productos.php" class="volver">← Volver al catálogo</a>

    <h1><?= htmlspecialchars($producto['nombre']); ?></h1>

    <div class="producto-info">
        <div class="imagenes-detalle">
            <img id="imagen-principal" src="imagenes/<?= htmlspecialchars($producto['imagen']); ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>" />

            <?php if (count($imagenes_extra) > 0): ?>
                <div class="miniaturas">
                    <?php foreach ($imagenes_extra as $img): ?>
                        <img class="miniatura" src="<?= htmlspecialchars($img); ?>" alt="Imagen adicional" />
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <p><?= nl2br(htmlspecialchars($producto['descripcion'])); ?></p>
        <p class="precio">Precio: $<?= number_format($producto['precio'], 2); ?></p>

        <?php if (count($tallas) > 0): ?>
            <div class="tallas">
                <strong>Tallas disponibles:</strong><br />
                <?php foreach ($tallas as $talla): ?>
                    <span><?= htmlspecialchars($talla); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="botones">
            <?php if ($producto['stock'] > 0): ?>
                <a href="formulario.php?id=<?= $id_producto ?>&tipo=recoger" class="boton">Reservar para recoger</a>
                <a href="formulario.php?id=<?= $id_producto ?>&tipo=envio" class="boton">Comprar en línea</a>
            <?php else: ?>
                <button class="boton" disabled>Agotado</button>
            <?php endif; ?>
        </div>
    </div>

    <div class="comentarios">
        <h2>Comentarios</h2>
        <?php if (count($comentarios) > 0): ?>
            <?php foreach ($comentarios as $comentario): ?>
                <div class="comentario">
                    <strong><?= htmlspecialchars($comentario['usuario']); ?>:</strong> <?= htmlspecialchars($comentario['mensaje']); ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay comentarios aún.</p>
        <?php endif; ?>
    </div>

<script>
    const imagenPrincipal = document.getElementById('imagen-principal');
    const miniaturas = document.querySelectorAll('.miniatura');

    miniaturas.forEach(miniatura => {
        miniatura.addEventListener('click', () => {
            const srcPrincipal = imagenPrincipal.src;
            imagenPrincipal.src = miniatura.src;
            miniatura.src = srcPrincipal;
        });
    });
</script>

</body>
</html>

