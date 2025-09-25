<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Catálogo - StepElite</title>
    <link rel="stylesheet" href="estilos.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #111;
            color: #f0c14b;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #222;
            padding: 15px 30px;
            text-align: center;
            color: #f0c14b;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: 2px;
            text-shadow: 0 0 8px #ddb843;
        }
        nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            background-color: #1a1a1a;
            padding: 12px 0;
            box-shadow: 0 0 10px #ddb843;
            margin-bottom: 25px;
        }
        nav a {
            color: #f0c14b;
            font-weight: 600;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 8px;
            transition: background-color 0.3s ease, color 0.3s ease;
            box-shadow: 0 0 8px transparent;
        }
        nav a:hover {
            background-color: #ddb843;
            color: #111;
            box-shadow: 0 0 12px #ddb843;
        }
        .catalogo {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            max-width: 1000px;
            margin: auto;
            padding-bottom: 50px;
        }
        .producto {
            background-color: #222;
            border: 2px solid #f0c14b;
            border-radius: 15px;
            padding: 20px;
            max-width: 320px;
            color: #f0c14b;
            box-shadow: 0 0 20px rgba(240, 193, 75, 0.7);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* 👇 Para poder posicionar el icono sin mover tu layout */
            position: relative;
        }
        .producto:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(240, 193, 75, 1);
        }
        .producto img {
            max-width: 100%;
            border-radius: 12px;
            cursor: pointer;
            margin-bottom: 15px;
            box-shadow: 0 0 10px #ddb843;
            transition: transform 0.2s ease;
        }
        .producto img:hover {
            transform: scale(1.1);
        }
        .producto-nombre {
            font-size: 22px;
            font-weight: 800;
            color: #f0c14b;
            margin: 0 0 12px 0;
            cursor: pointer;
            text-decoration: underline;
            text-align: center;
        }
        .producto-nombre:hover {
            color: #ddb843;
        }
        p {
            font-size: 15px;
            line-height: 1.4;
            margin: 5px 0 12px 0;
            text-align: center;
        }
        .precio {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        ul.tallas {
            list-style: none;
            padding-left: 0;
            margin: 0 0 15px 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }
        ul.tallas li {
            background: #f0c14b;
            color: #222;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
            user-select: none;
        }
        .disponible {
            color: #a3e635;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
            text-shadow: 0 0 4px #a3e635;
        }
        .agotado {
            color: #ef4444;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
            text-shadow: 0 0 4px #ef4444;
        }
        .stock-numero {
            font-size: 13px;
            color: #ddd;
            margin-bottom: 15px;
            text-align: center;
        }
        .boton {
            background-color: #f0c14b;
            color: #111;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
            margin: 5px 8px;
            display: inline-block;
            box-shadow: 0 0 15px rgba(240, 193, 75, 0.9);
            transition: background-color 0.3s ease;
            cursor: pointer;
            user-select: none;
            text-align: center;
        }
        .boton:hover {
            background-color: #ddb843;
            box-shadow: 0 0 20px rgba(221, 184, 67, 1);
            color: #111;
        }
        .boton:disabled {
            background-color: #555;
            cursor: not-allowed;
            box-shadow: none;
            color: #ccc;
        }
        footer {
            text-align: center;
            color: #f0c14b;
            padding: 20px 0;
            font-weight: 600;
            text-shadow: 0 0 4px #ddb843;
            background-color: #111;
            margin-top: 40px;
            user-select: none;
        }

        /* 👇 Icono sutil del carrito (no deforma nada) */
        .cart-icon-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid #f0c14b;
            background: #111;
            color: #f0c14b;
            font-size: 18px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(240,193,75,0.6);
            transition: transform .15s ease, box-shadow .2s ease;
            z-index: 2;
        }
        .cart-icon-btn:hover { 
            transform: scale(1.07);
            box-shadow: 0 0 14px rgba(240,193,75,0.9);
        }

        /* Mensaje flotante */
        .toast-carrito {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #f0c14b;
            color: #111;
            padding: 12px 16px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(240,193,75,0.9);
            font-weight: 700;
            display: none;
            z-index: 9999;
        }
    </style>
</head>
<body>
    <header>
        <h1>Catálogo StepElite</h1>
        <nav>
            <a href="index.php" class="home-btn">Inicio</a>
            <a href="contacto.php">Contacto</a>
        </nav>
    </header>

    <section class="catalogo">
        <?php
        $sql = "SELECT * FROM productos";
        $resultado = $conexion->query($sql);

        while ($fila = $resultado->fetch_assoc()) {
            $disponible = $fila['stock'] > 0;
            $id_producto = $fila['id'];
            $nombre_producto = htmlspecialchars($fila['nombre']);
            $descripcion = htmlspecialchars($fila['descripcion']);
            $precio = $fila['precio'];
            $imagen = htmlspecialchars($fila['imagen']);

            echo "<div class='producto'>";

            // Icono sutil de carrito (no afecta el layout)
            if ($disponible) {
                echo "<button class='cart-icon-btn' title='Añadir al carrito' aria-label='Añadir al carrito' onclick='agregarCarrito({$id_producto})'>🛒</button>";
            }

            // Imagen con enlace al detalle
            echo "<a href='detalle_producto.php?id={$id_producto}'>";
            echo "<img src='imagenes/{$imagen}' alt='{$nombre_producto}' />";
            echo "</a>";

            // Nombre con enlace al detalle
            echo "<a href='detalle_producto.php?id={$id_producto}' class='producto-nombre'>{$nombre_producto}</a>";

            echo "<p>{$descripcion}</p>";
            echo "<p class='precio'>$ {$precio}</p>";

            // Mostrar tallas disponibles
            $sqlTallas = "SELECT talla FROM producto_tallas WHERE id_producto = {$id_producto}";
            $resultadoTallas = $conexion->query($sqlTallas);

            if ($resultadoTallas->num_rows > 0) {
                echo "<ul class='tallas'>";
                while ($tallaFila = $resultadoTallas->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($tallaFila['talla']) . "</li>";
                }
                echo "</ul>";
            }

            // Mostrar stock y botones principales (sin cambios)
            if ($disponible) {
                echo "<p class='disponible'>Disponible</p>";
                echo "<p class='stock-numero'>Quedan <strong>{$fila['stock']}</strong> unidades disponibles.</p>";
                echo "<a href='formulario.php?id={$id_producto}&tipo=recoger' class='boton'>Reservar para recoger</a>";
                echo "<a href='formulario.php?id={$id_producto}&tipo=envio' class='boton'>Comprar en línea</a>";
            } else {
                echo "<p class='agotado'>Agotado</p>";
                echo "<button class='boton' disabled>Reservar</button>";
                echo "<button class='boton' disabled>Comprar</button>";
            }

            echo "</div>";
        }
        ?>
    </section>

    <div id="toastCarrito" class="toast-carrito"></div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> StepElite</p>
    </footer>

    <script>
        function toast(msg) {
            const t = document.getElementById('toastCarrito');
            t.textContent = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 2200);
        }
        function agregarCarrito(idProducto, talla = '') {
            const body = new URLSearchParams();
            body.append('id', idProducto);
            if (talla) body.append('talla', talla);

            fetch('agregar_carrito.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: body.toString()
            })
            .then(async r => {
                try { return await r.json(); } catch(e){ return {ok:false,msg:'Error inesperado'}; }
            })
            .then(res => toast(res.msg || (res.ok ? 'Añadido al carrito' : 'No se pudo añadir')))
            .catch(() => toast('Error de red'));
        }
    </script>
</body>
</html>
