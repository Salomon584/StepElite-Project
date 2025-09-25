<?php
session_start();
include("conexion.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nombre === '' || $email === '' || $password === '') {
        $errors[] = "Todos los campos son obligatorios.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email inválido.";
    }

    if ($password !== $password2) {
        $errors[] = "Las contraseñas no coinciden.";
    }

    if (empty($errors)) {
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "El email ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conexion->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $nombre, $email, $hash);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_name'] = $nombre;
                $_SESSION['user_role'] = 'cliente';
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Error al crear la cuenta. Intenta nuevamente.";
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Registro - StepElite</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
      body {
          margin: 0;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          background: #111;
          color: #f0c14b;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          -webkit-font-smoothing: antialiased;
      }
      .register-container {
          background: #222;
          padding: 2rem 2.5rem;
          border-radius: 14px;
          box-shadow: 0 0 20px #ddb843;
          max-width: 400px;
          width: 100%;
          text-align: center;
          color: #f0c14b;
          user-select: none;
      }
      .register-container h1 {
          font-size: 2rem;
          margin-bottom: 1.5rem;
          font-weight: 900;
          text-shadow: 0 0 10px #ddb843;
      }
      .register-container input {
          width: 100%;
          padding: 12px 14px;
          margin: 0.6rem 0 1.2rem 0;
          border: 2px solid #ddb843;
          border-radius: 10px;
          background: #111;
          color: #f0c14b;
          font-size: 1rem;
          font-weight: 600;
          box-shadow: inset 0 0 8px #ddb843;
          transition: border-color 0.3s ease, box-shadow 0.3s ease;
      }
      .register-container input::placeholder {
          color: #ccb94a;
          font-weight: 500;
      }
      .register-container input:focus {
          border-color: #f0c14b;
          box-shadow: 0 0 14px #f0c14b inset;
          outline: none;
      }
      .register-container button {
          width: 100%;
          padding: 12px 0;
          background-color: #f0c14b;
          color: #111;
          border: none;
          border-radius: 14px;
          font-size: 1.1rem;
          font-weight: 900;
          cursor: pointer;
          box-shadow: 0 0 20px #ddb843;
          transition: background-color 0.3s ease, box-shadow 0.3s ease;
          user-select: none;
      }
      .register-container button:hover {
          background-color: #ddb843;
          box-shadow: 0 0 28px #f0c14b;
      }
      .register-container p {
          margin-top: 1.5rem;
          font-size: 1rem;
          font-weight: 600;
          color: #ddb843;
      }
      .register-container p a {
          color: #f0c14b;
          font-weight: 900;
          text-decoration: none;
          transition: color 0.3s ease;
      }
      .register-container p a:hover {
          color: #fff;
          text-decoration: underline;
      }
      .error {
          background: #5a1a1a;
          color: #f2b8b5;
          padding: 12px 14px;
          border-radius: 12px;
          margin-bottom: 1rem;
          font-weight: 700;
          box-shadow: 0 0 8px #b33a3a;
          text-align: left;
          user-select: text;
      }
      .error p {
          margin: 0.2rem 0;
      }
  </style>
</head>
<body>
  <div class="register-container" role="main" aria-label="Formulario de registro de cuenta">
    <h1>Crear Cuenta</h1>

    <?php if ($errors): ?>
      <div class="error" role="alert">
        <?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="register.php" autocomplete="off">
      <input type="text" name="nombre" placeholder="Nombre" required value="<?= htmlspecialchars($nombre ?? '') ?>" aria-label="Nombre" />
      <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email ?? '') ?>" aria-label="Correo electrónico" />
      <input type="password" name="password" placeholder="Contraseña" required aria-label="Contraseña" />
      <input type="password" name="password2" placeholder="Repetir contraseña" required aria-label="Repetir contraseña" />
      <button type="submit" aria-label="Crear cuenta">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </div>
</body>
</html>
