<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_panel();
$exps = $pdo->query('SELECT * FROM experiencias ORDER BY id_experiencia DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Experiencias — Panel</title>
  <link rel="stylesheet" href="../public/styles.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header">
  <span>Experiencias</span>
  <nav>
    <a href="dashboard.php">Panel</a>
    <?php if (puede_crear()): ?><a href="experiencia_form.php">+ Nueva</a><?php endif; ?>
    <a href="logout.php" class="btn btn--ghost btn--sm">Salir</a>
  </nav>
</header>
<main class="admin-main">
  <table class="admin-table">
    <thead><tr><th>Título</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($exps as $e): ?>
      <tr>
        <td><?= htmlspecialchars($e['titulo']) ?></td>
        <td>$<?= number_format($e['precio'], 2) ?></td>
        <td><?= htmlspecialchars($e['estado']) ?></td>
        <td class="admin-actions">
          <?php if (puede_editar()): ?><a class="btn btn--ghost btn--sm" href="experiencia_form.php?id=<?= $e['id_experiencia'] ?>">Editar</a><?php endif; ?>
          <?php if (puede_eliminar()): ?><a class="btn btn--ghost btn--sm admin-danger" href="experiencia_eliminar.php?id=<?= $e['id_experiencia'] ?>" onclick="return confirm('¿Eliminar?');">Eliminar</a><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>