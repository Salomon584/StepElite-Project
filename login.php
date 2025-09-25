<?php
session_start();
include("conexion.php");

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Ingresa email y contraseña.";
    } else {
        $stmt = $conexion->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($id, $nombre, $hash, $rol);
        if ($stmt->fetch()) {
            if (password_verify($password, $hash)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $nombre;
                $_SESSION['user_role'] = $rol;
                header("Location: index.php");
                exit;
            } else {
                $error = "Credenciales incorrectas.";
            }
        } else {
            $error = "Credenciales incorrectas.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Login - StepElite</title>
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
      .login-container {
          background: #222;
          padding: 2rem 2.5rem;
          border-radius: 14px;
          box-shadow: 0 0 20px #ddb843;
          max-width: 360px;
          width: 100%;
          text-align: center;
          color: #f0c14b;
          user-select: none;
      }
      .login-container h1 {
          font-size: 2rem;
          margin-bottom: 1.5rem;
          font-weight: 900;
          text-shadow: 0 0 10px #ddb843;
      }
      .login-container input {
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
      .login-container input::placeholder {
          color: #ccb94a;
          font-weight: 500;
      }
      .login-container input:focus {
          border-color: #f0c14b;
          box-shadow: 0 0 14px #f0c14b inset;
          outline: none;
      }
      .login-container button {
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
      .login-container button:hover {
          background-color: #ddb843;
          box-shadow: 0 0 28px #f0c14b;
      }
      .login-container p {
          margin-top: 1.5rem;
          font-size: 1rem;
          font-weight: 600;
          color: #ddb843;
      }
      .login-container p a {
          color: #f0c14b;
          font-weight: 900;
          text-decoration: none;
          transition: color 0.3s ease;
      }
      .login-container p a:hover {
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
          user-select: text;
      }
  </style>
</head>
<body>
  <div class="login-container" role="main" aria-label="Formulario de inicio de sesión">
    <h1>Iniciar Sesión</h1>

    <?php if ($error): ?>
      <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" autocomplete="off">
      <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email ?? '') ?>" aria-label="Correo electrónico" />
      <input type="password" name="password" placeholder="Contraseña" required aria-label="Contraseña" />
      <button type="submit" aria-label="Iniciar sesión">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
  </div>
</body>
</html>
