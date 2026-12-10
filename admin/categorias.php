<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador']);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = $_POST['tipo'] ?? 'noticia';
    if ($nombre) {
        if ($tipo === 'noticia') {
            $pdo->prepare('INSERT INTO categorias_noticias (nombre) VALUES (:n)')->execute([':n'=>$nombre]);
        } else {
            $pdo->prepare('INSERT INTO categorias_colecciones (nombre) VALUES (:n)')->execute([':n'=>$nombre]);
        }
        $msg = 'Categoría creada.';
    }
}
if (isset($_GET['del_noticia'])) { $pdo->prepare('DELETE FROM categorias_noticias WHERE id_categoria = :id')->execute([':id'=>(int)$_GET['del_noticia']]); header('Location: categorias.php'); exit; }
if (isset($_GET['del_coleccion'])) { $pdo->prepare('DELETE FROM categorias_colecciones WHERE id_categoria = :id')->execute([':id'=>(int)$_GET['del_coleccion']]); header('Location: categorias.php'); exit; }

$catN = $pdo->query('SELECT * FROM categorias_noticias')->fetchAll();
$catC = $pdo->query('SELECT * FROM categorias_colecciones')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Categorías — Panel</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header"><span>Categorías</span><nav><a href="dashboard.php">Panel</a><a href="logout.php" class="btn btn--ghost btn--sm">Salir</a></nav></header>
<main class="admin-main">
  <?php if ($msg): ?><div class="form-success"><?= $msg ?></div><?php endif; ?>
  <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
    <div>
      <h3>Categorías de Noticias</h3>
      <form method="POST" class="admin-inline-form">
        <input type="hidden" name="tipo" value="noticia">
        <input class="form-control" name="nombre" placeholder="Nombre" required>
        <button class="btn btn--primary btn--sm">Añadir</button>
      </form>
      <table class="admin-table">
        <?php foreach ($catN as $c): ?><tr><td><?= htmlspecialchars($c['nombre']) ?></td><td><a href="?del_noticia=<?= $c['id_categoria'] ?>" class="btn btn--ghost btn--sm admin-danger">Borrar</a></td></tr><?php endforeach; ?>
      </table>
    </div>
    <div>
      <h3>Categorías de Colecciones</h3>
      <form method="POST" class="admin-inline-form">
        <input type="hidden" name="tipo" value="coleccion">
        <input class="form-control" name="nombre" placeholder="Nombre" required>
        <button class="btn btn--primary btn--sm">Añadir</button>
      </form>
      <table class="admin-table">
        <?php foreach ($catC as $c): ?><tr><td><?= htmlspecialchars($c['nombre']) ?></td><td><a href="?del_coleccion=<?= $c['id_categoria'] ?>" class="btn btn--ghost btn--sm admin-danger">Borrar</a></td></tr><?php endforeach; ?>
      </table>
    </div>
  </div>
</main>
<?php include 'header_alertas.php'; ?>
</body>
</html>