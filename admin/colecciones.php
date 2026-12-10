<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_panel();

$colecciones = $pdo->query('SELECT c.*, cat.nombre AS categoria FROM colecciones c LEFT JOIN categorias_colecciones cat ON cat.id_categoria = c.id_categoria ORDER BY c.id_coleccion DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Colecciones — Panel</title>
  <link rel="stylesheet" href="../public/styles.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header">
  <span>Colecciones</span>
  <nav>
    <a href="dashboard.php">Panel</a>
    <?php if (puede_crear()): ?><a href="coleccion_form.php">+ Nueva</a><?php endif; ?>
    <a href="../public/colecciones.html" target="_blank" class="admin-view-site">↗ Ver sitio</a>
    <a href="logout.php" class="btn btn--ghost btn--sm">Salir</a>
  </nav>
</header>
<main class="admin-main">
  <table class="admin-table">
    <thead><tr><th>Título</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($colecciones as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['titulo']) ?></td>
        <td><?= htmlspecialchars($c['categoria'] ?? '—') ?></td>
        <td><?= htmlspecialchars($c['tipo_estado']) ?></td>
        <td class="admin-actions">
          <?php if (puede_editar()): ?>
            <a class="btn btn--ghost btn--sm" href="coleccion_form.php?id=<?= $c['id_coleccion'] ?>">Editar</a>
          <?php endif; ?>
          <?php if (puede_eliminar()): ?>
            <a class="btn btn--ghost btn--sm admin-danger" href="coleccion_eliminar.php?id=<?= $c['id_coleccion'] ?>" onclick="return confirm('¿Eliminar?');">Eliminar</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>