<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: index.php"); exit; }
require 'conexion.php';

$errores = []; $ok = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']   ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email    = trim($_POST['email']    ?? '');

    if (!$nombre)                                        $errores[] = "El nombre es obligatorio.";
    if (!preg_match('/^[0-9\-\+ ]{7,15}$/', $telefono)) $errores[] = "Teléfono inválido.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errores[] = "Email inválido.";

    if (!$errores) {
        $stmt = $conn->prepare("INSERT INTO contactos (nombre, telefono, email) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nombre, $telefono, $email);
        $stmt->execute();
        $ok = "✅ Contacto guardado correctamente.";
    }
}

$lista = $conn->query("SELECT * FROM contactos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contactos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <span>Agenda de Contactos</span>
        <a href="logout.php">Cerrar sesión</a>
    </header>

    <div class="container">
        <div class="card">
            <h3>Nuevo Contacto</h3>
            <?php foreach ($errores as $e): ?><p class="error"><?= $e ?></p><?php endforeach; ?>
            <?php if ($ok): ?><p class="success"><?= $ok ?></p><?php endif; ?>
            <form method="POST">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
                <label>Teléfono</label>
                <input type="text" name="telefono" placeholder="7123-4567" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <button type="submit">Agregar</button>
            </form>
        </div>

        <div class="card">
            <h3>Contactos registrados</h3>
            <?php if ($lista->num_rows === 0): ?>
                <p class="vacio">No hay contactos aún.</p>
            <?php else: ?>
            <table>
                <thead><tr><th>#</th><th>Nombre</th><th>Teléfono</th><th>Email</th></tr></thead>
                <tbody>
                <?php while ($c = $lista->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= htmlspecialchars($c['telefono']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
