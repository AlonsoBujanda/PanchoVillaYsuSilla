<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador']);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $id_rol  = (int)($_POST['id_rol'] ?? 2);
    if ($nombre && $correo && strlen($pass) >= 6) {
        try {
            $pdo->prepare('INSERT INTO usuarios (id_rol, nombre, correo, contrasena) VALUES (:r,:n,:c,:p)')->execute([':r'=>$id_rol, ':n'=>$nombre, ':c'=>$correo, ':p'=>password_hash($pass, PASSWORD_DEFAULT)]);
            $msg = 'Usuario creado.';
        } catch (PDOException $e) { $msg = 'Error: El correo ya existe.'; }
    } else { $msg = 'Datos inválidos (contraseña mínimo 6).'; }
}
if (isset($_GET['del'])) { $id = (int)$_GET['del']; if ($id !== (int)$_SESSION['usuario_id']) { $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = :id')->execute([':id'=>$id]); header('Location: usuarios.php'); exit; } }
$usuarios = $pdo->query('SELECT u.*, r.nombre AS rol FROM usuarios u INNER JOIN roles r ON r.id_rol = u.id_rol')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Usuarios — Panel</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header"><span>Usuarios</span><nav><a href="dashboard.php">Panel</a><a href="logout.php" class="btn btn--ghost btn--sm">Salir</a></nav></header>
<main class="admin-main">
  <?php if ($msg): ?><div class="form-error-box"><?= $msg ?></div><?php endif; ?>
  <form method="POST" class="form">
    <div class="form-row">
      <div class="form-group"><label>Nombre</label><input class="form-control" name="nombre" required></div>
      <div class="form-group"><label>Correo</label><input class="form-control" type="email" name="correo" required></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Contraseña</label><input class="form-control" type="password" name="password" required></div>
      <div class="form-group"><label>Rol</label>
        <select class="form-control" name="id_rol"><option value="1">Administrador</option><option value="2">Editor</option></select>
      </div>
    </div>
    <button class="btn btn--primary">Crear usuario</button>
  </form>
  <table class="admin-table">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['nombre']) ?></td><td><?= htmlspecialchars($u['correo']) ?></td><td><?= htmlspecialchars($u['rol']) ?></td>
        <td><?php if ((int)$u['id_usuario'] !== (int)$_SESSION['usuario_id']): ?><a class="btn btn--ghost btn--sm admin-danger" href="usuarios.php?del=<?= $u['id_usuario'] ?>">Eliminar</a><?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>