<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_panel();

// Solo el admin puede borrar mensajes
if (isset($_GET['del']) && es_admin()) {
    $pdo->prepare('DELETE FROM contacto WHERE id_contacto = :id')->execute([':id' => (int)$_GET['del']]);
    header('Location: contacto_lista.php'); exit;
}

$mensajes = $pdo->query('SELECT * FROM contacto ORDER BY fecha_envio DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Mensajes — Panel</title>
  <link rel="stylesheet" href="../public/styles.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header">
  <span>Mensajes de contacto</span>
  <nav>
    <a href="dashboard.php">Panel</a>
    <a href="logout.php" class="btn btn--ghost btn--sm">Salir</a>
  </nav>
</header>
<main class="admin-main">
  <?php if (!$mensajes): ?>
    <p>No hay mensajes todavía.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Fecha</th><th>Nombre</th><th>Correo</th><th>Mensaje</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($mensajes as $m): ?>
      <tr>
        <td><?= htmlspecialchars($m['fecha_envio']) ?></td>
        <td><?= htmlspecialchars($m['nombre']) ?></td>
        <td><?= htmlspecialchars($m['correo']) ?></td>
        <td><?= htmlspecialchars($m['mensaje']) ?></td>
        <td>
          <?php if (puede_eliminar()): ?>
            <a class="btn btn--ghost btn--sm admin-danger" href="contacto_lista.php?del=<?= $m['id_contacto'] ?>" onclick="return confirm('¿Eliminar mensaje?');">Borrar</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</main>
</body>
</html>