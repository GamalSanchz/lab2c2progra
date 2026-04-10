<?php
session_start();
if (isset($_SESSION['usuario'])) { header("Location: contactos.php"); exit; }

// Credenciales fijas (no se guardan en BD)
define('USER', 'admin');
define('PASS', 'admin123');

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['usuario'] === USER && $_POST['password'] === PASS) {
        $_SESSION['usuario'] = USER;
        header("Location: contactos.php"); exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="card login-card">
        <h2>🔐 Iniciar sesión</h2>
        <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="usuario" required>
            <label>Contraseña</label>
            <input type="password" name="password" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
