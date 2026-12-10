<?php
require_once __DIR__ . '/../config/auth.php';
if (esta_logueado()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!login(trim($_POST['correo']), $_POST['password'])) {
        $error = 'Correo o contraseña incorrectos (Solo Admin/Editor).';
    } else { header('Location: dashboard.php'); exit; }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Login — Villa y la Gran Guerra</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-login-body">
  <main class="admin-login">
    <h1>Villa y la Gran Guerra</h1><p class="lead">Panel de administración</p>
    <?php if ($error): ?><div class="form-error-box"><strong>Error:</strong> <?= $error ?></div><?php endif; ?>
    <form method="POST" class="form">
      <div class="form-group"><label>Correo</label><input class="form-control" type="email" name="correo" required autofocus></div>
      <div class="form-group"><label>Contraseña</label><input class="form-control" type="password" name="password" required></div>
      <button type="submit" class="btn btn--primary">Entrar</button>
    </form>
  </main>
</body>
</html>