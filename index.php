<?php
session_start();
include("conexion.php");

// Traer 6 productos aleatorios
$sql_aleatorios = "SELECT id, nombre, precio, imagen FROM productos ORDER BY RAND() LIMIT 6";
$result_aleatorios = $conexion->query($sql_aleatorios);

$productos_populares = [];
$productos_recomendados = [];

$i = 0;
while ($producto = $result_aleatorios->fetch_assoc()) {
    if ($i < 3) {
        $productos_populares[] = $producto;
    } else {
        $productos_recomendados[] = $producto;
    }
    $i++;
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>StepElite - Inicio</title>
    <link rel="stylesheet" href="estilos.css" />
    <style>
        /* Reset y base */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #111;
            color: #f0c14b;
            -webkit-font-smoothing: antialiased;
        }
        header {
            background-color: #222;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 15px #ddb843;
            flex-wrap: wrap;
        }
        header h1 {
            color: #f0c14b;
            font-weight: 900;
            font-size: 28px;
            letter-spacing: 2px;
            margin: 0;
            user-select: none;
            text-shadow: 0 0 10px #ddb843;
        }
        nav {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        nav a, nav span.user {
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            user-select: none;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 0 6px transparent;
            background-color: #111;       /* Fondo negro */
            color: #f0c14b !important;    /* Texto dorado */
            border: 2px solid #f0c14b;    /* Borde dorado */
            position: relative; /* para posicionar contador */
        }
        nav a:hover, nav span.user:hover {
            box-shadow: 0 0 12px #ddb843;
            background-color: #1a1a1a;
        }

        /* Botones específicos con estilo dorado/negro */
        .productos-btn,
        .perfil-btn,
        .btn-login,
        .btn-register,
        .user {
            background-color: #111 !important;
            color: #f0c14b !important;
            border: 2px solid #f0c14b !important;
        }
        .productos-btn:hover,
        .perfil-btn:hover,
        .btn-login:hover,
        .btn-register:hover,
        .user:hover {
            background-color: #1a1a1a !important;
            box-shadow: 0 0 14px #f0c14b !important;
        }

        /* Mantener Contacto y Cerrar sesión con colores originales */
        .contacto-btn {
            background-color: #3498db;
            color: white !important;
        }
        .contacto-btn:hover {
            background-color: #2980b9;
        }
        .logout-btn {
            background-color: #d9534f;
            color: white !important;
        }
        .logout-btn:hover {
            background-color: #c9302c;
        }

      

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 60px 20px 40px 20px;
            background: linear-gradient(135deg, #f0c14b 0%, #ddb843 100%);
            color: #111;
            box-shadow: 0 4px 10px rgba(221, 184, 67, 0.8);
            user-select: none;
        }
        .hero h2 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 0 0 8px #a07400;
        }
        .hero p {
            font-size: 1.4rem;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .btn-catalogo {
            background-color: #111;
            color: #f0c14b;
            font-weight: 700;
            padding: 14px 36px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 1.25rem;
            box-shadow: 0 0 14px #ddb843;
            transition: all 0.3s ease;
            display: inline-block;
            user-select: none;
        }
        .btn-catalogo:hover {
            background-color: #333;
            box-shadow: 0 0 24px #f0c14b;
            color: #fff;
        }

        /* Barra búsqueda */
        #searchInput {
            display: block;
            margin: 30px auto 15px auto;
            padding: 14px 20px;
            width: 320px;
            border-radius: 12px;
            border: 2px solid #ddb843;
            font-size: 18px;
            font-weight: 600;
            color: #111;
            box-shadow: 0 0 8px #ddb843 inset;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            user-select: text;
        }
        #searchInput:focus {
            border-color: #f0c14b;
            box-shadow: 0 0 12px #f0c14b inset;
        }

        /* Resultados búsqueda */
        #searchResults {
            max-width: 1000px;
            margin: 0 auto 40px auto;
            min-height: 60px;
        }
        #searchResults > div {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        #searchResults .producto {
            width: 200px !important;
            background-color: white !important;
            border: 1px solid #ddd !important;
            padding: 10px !important;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
            color: #111 !important;
        }

        /* Productos secciones */
        .productos-populares, .productos-recomendados {
            max-width: 1000px;
            margin: 0 auto 40px auto;
            padding: 30px 20px;
            border-radius: 14px;
            box-shadow: 0 0 24px #ddb843;
            background: #222;
            user-select: none;
        }
        .productos-populares h2,
        .productos-recomendados h2 {
            color: #f0c14b;
            font-size: 2.5rem;
            margin-bottom: 25px;
            text-align: center;
            text-shadow: 0 0 10px #ddb843;
        }
        .productos-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .producto {
            background-color: #333;
            border-radius: 14px;
            padding: 15px;
            width: 280px;
            text-align: center;
            box-shadow: 0 0 18px rgba(221, 184, 67, 0.8);
            color: #f0c14b;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .producto:hover {
            transform: translateY(-8px);
            box-shadow: 0 0 28px #f0c14b;
            cursor: pointer;
        }
        .producto img {
            max-width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 12px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ddb843;
            transition: transform 0.3s ease;
        }
        .producto img:hover {
            transform: scale(1.1);
        }
        .producto h3 {
            margin: 10px 0 8px 0;
            font-size: 22px;
            font-weight: 800;
            color: #f0c14b;
            text-shadow: 0 0 8px #ddb843;
        }
        .producto p {
            font-size: 18px;
            color: #ddb843;
            font-weight: 700;
            margin: 0;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px 0;
            background: #222;
            color: #f0c14b;
            font-weight: 700;
            text-shadow: 0 0 10px #ddb843;
            user-select: none;
            margin-top: 40px;
        }
        .producto .precio {
            font-size: 1.2rem;
            margin-bottom: 12px;
        }

        .tallas {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 14px;
        }
        .tallas button {
            background: #111;
            color: #f0c14b;
            border: 2px solid #f0c14b;
            border-radius: 6px;
            padding: 6px 12px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .tallas button:hover {
            background: #1a1a1a;
            box-shadow: 0 0 10px #ddb843;
        }

        .acciones {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .acciones a {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-ver {
            background: #eee;
            color: #111;
        }
        .btn-ver:hover {
            background: #ddd;
        }
        .btn-comprar {
            background: #ddb843;
            color: #111;
        }
        .btn-comprar:hover {
            background: #f0c14b;
            box-shadow: 0 0 10px #f0c14b;
        }
    </style>
</head>
<body>
    <header>
        <h1>StepElite</h1>
        <nav>
            <a href="productos.php" class="productos-btn">Productos</a>
            <a href="contacto.php" class="contacto-btn">Contacto</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user">👋 Hola, <?= htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="perfil.php?id=<?= $_SESSION['user_id'] ?>" class="perfil-btn">Mi perfil</a>
                <a href="logout.php" class="logout-btn">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Iniciar sesión</a>
                <a href="register.php" class="btn-register">Registrarse</a>
            <?php endif; ?>

           
        </nav>
    </header>

    <section class="hero" role="banner" aria-label="Sección principal con llamada a la acción">
        <h2>Encuentra tu calzado ideal</h2>
        <p>Compra online o reserva en tienda fácilmente.</p>
        <a href="productos.php" class="btn-catalogo" role="button">Ver catálogo</a>
    </section>

    <!-- Barra de búsqueda en tiempo real -->
    <input type="text" id="searchInput" placeholder="Buscar productos..." autocomplete="off" aria-label="Buscar productos" />
    <div id="searchResults" aria-live="polite"></div>

    <!-- Productos Populares -->
    <section class="productos-populares" aria-label="Productos populares">
        <h2>Productos Populares</h2>
        <div class="productos-grid">
            <?php foreach ($productos_populares as $producto): ?>
                <div class="producto" tabindex="0">
                    <img src="imagenes/<?= htmlspecialchars($producto['imagen']); ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>" />
                    <h3><?= htmlspecialchars($producto['nombre']); ?></h3>
                    <p class="precio">$<?= number_format($producto['precio'], 2); ?></p>

                    <div class="tallas">
                        <button>9</button>
                        <button>10</button>
                        <button>11</button>
                    </div>

                    <div class="acciones">
                        <a href="detalle_producto.php?id=<?= $producto['id']; ?>" class="btn-ver">Ver</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Productos Recomendados -->
    <section class="productos-recomendados" aria-label="Productos recomendados">
        <h2>Recomendado para ti</h2>
        <div class="productos-grid">
            <?php foreach ($productos_recomendados as $producto): ?>
                <div class="producto" tabindex="0">
                    <img src="imagenes/<?= htmlspecialchars($producto['imagen']); ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>" />
                    <h3><?= htmlspecialchars($producto['nombre']); ?></h3>
                    <p class="precio">$<?= number_format($producto['precio'], 2); ?></p>

                    <div class="tallas">
                        <button>9</button>
                        <button>10</button>
                        <button>11</button>
                    </div>

                    <div class="acciones">
                        <a href="detalle_producto.php?id=<?= $producto['id']; ?>" class="btn-ver">Ver</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer>
        <p>&copy; <?= date("Y"); ?> StepElite</p>
    </footer>

    <script>
        const input = document.getElementById('searchInput');
        const resultsDiv = document.getElementById('searchResults');

        input.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length < 2) {
                resultsDiv.innerHTML = '';
                return;
            }

            fetch('buscar.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        resultsDiv.innerHTML = '<p>No se encontraron productos.</p>';
                        return;
                    }

                    const productosHtml = data.map(producto => 
                        `<div class="producto" tabindex="0">
                            <img src="imagenes/${producto.imagen}" alt="${producto.nombre}" />
                            <h3>${producto.nombre}</h3>
                            <p class="precio">$${parseFloat(producto.precio).toFixed(2)}</p>
                            <div class="acciones">
                                <a href="detalle_producto.php?id=${producto.id}" class="btn-ver">Ver</a>
                            </div>
                        </div>`
                    ).join('');
                    resultsDiv.innerHTML = `<div>${productosHtml}</div>`;
                })
                .catch(error => {
                    resultsDiv.innerHTML = '<p>Error al buscar productos.</p>';
                    console.error('Error en la búsqueda:', error);
                });
        });
    </script>
</body>
</html>
