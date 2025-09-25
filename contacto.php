<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contacto - StepElite</title>
    <style>
        /* Reset y base */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #111;
            color: #f0c14b;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            user-select: none;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #222;
            padding: 20px 30px;
            box-shadow: 0 0 15px #ddb843;
            text-align: center;
            user-select: none;
        }
        header h1 {
            margin: 0;
            font-size: 2.4rem;
            font-weight: 900;
            color: #f0c14b;
            text-shadow: 0 0 12px #ddb843;
            letter-spacing: 2px;
        }
        nav {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        nav a {
            padding: 12px 24px;
            background-color: #f0c14b;
            color: #111;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 0 16px #ddb843;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
        }
        nav a:hover {
            background-color: #ddb843;
            box-shadow: 0 0 24px #f0c14b;
        }

        .formulario {
            flex-grow: 1;
            max-width: 480px;
            margin: 40px auto 60px auto;
            background-color: #222;
            padding: 30px 30px 40px 30px;
            border-radius: 16px;
            box-shadow: 0 0 24px #ddb843;
            color: #f0c14b;
            user-select: text;
        }
        .formulario h2 {
            font-weight: 900;
            font-size: 2rem;
            margin-bottom: 24px;
            text-align: center;
            text-shadow: 0 0 10px #ddb843;
            user-select: none;
        }
        .formulario input,
        .formulario textarea {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 2px solid #ddb843;
            border-radius: 14px;
            background: #111;
            color: #f0c14b;
            font-size: 1.1rem;
            font-weight: 600;
            box-shadow: inset 0 0 12px #ddb843;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            resize: vertical;
        }
        .formulario input::placeholder,
        .formulario textarea::placeholder {
            color: #ccb94a;
            font-weight: 500;
        }
        .formulario input:focus,
        .formulario textarea:focus {
            border-color: #f0c14b;
            box-shadow: 0 0 16px #f0c14b inset;
            outline: none;
        }
        .formulario textarea {
            min-height: 120px;
        }
        .formulario button {
            width: 100%;
            padding: 14px 0;
            background-color: #f0c14b;
            color: #111;
            font-weight: 900;
            font-size: 1.2rem;
            border: none;
            border-radius: 16px;
            box-shadow: 0 0 24px #ddb843;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .formulario button:hover {
            background-color: #ddb843;
            box-shadow: 0 0 32px #f0c14b;
        }
        .exito {
            background: #314d27;
            color: #b9f27c;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
            box-shadow: 0 0 10px #7ed556;
            user-select: text;
        }
        .error {
            background: #5a1a1a;
            color: #f2b8b5;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
            box-shadow: 0 0 12px #b33a3a;
            user-select: text;
        }

        footer {
            background-color: #222;
            color: #f0c14b;
            font-weight: 700;
            text-align: center;
            padding: 16px 0;
            box-shadow: 0 0 15px #ddb843;
            user-select: none;
        }
    </style>
</head>
<body>
    <header>
        <h1>Contacto</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="productos.php">Productos</a>
        </nav>
    </header>

    <section class="formulario" role="main" aria-label="Formulario de contacto">
        <h2>Envíanos un mensaje</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $mensaje = $_POST['mensaje'];

            $sql = "INSERT INTO mensajes (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";
            if ($conexion->query($sql) === TRUE) {
                echo "<p class='exito' role='alert'>Mensaje enviado correctamente.</p>";
            } else {
                echo "<p class='error' role='alert'>Error: " . htmlspecialchars($conexion->error) . "</p>";
            }
        }
        ?>
        <form method="POST" autocomplete="off">
            <input type="text" name="nombre" placeholder="Tu nombre" required aria-label="Tu nombre" />
            <input type="email" name="email" placeholder="Tu email" required aria-label="Tu correo electrónico" />
            <textarea name="mensaje" placeholder="Escribe tu mensaje" required aria-label="Escribe tu mensaje"></textarea>
            <button type="submit" aria-label="Enviar mensaje">Enviar</button>
        </form>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> StepElite</p>
    </footer>
</body>
</html>
