<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador', 'Editor']);

$id = (int)($_GET['id'] ?? 0);
$esEdicion = $id > 0;
$errores = [];
$col = ['titulo' => '', 'descripcion' => '', 'id_categoria' => '', 'url_imagen' => '', 'fecha' => '', 'autor' => '', 'archivo' => '', 'derechos' => '', 'tipo_estado' => 'Pieza por localizar'];
$cats = $pdo->query('SELECT * FROM categorias_colecciones')->fetchAll();

if ($esEdicion) {
    $stmt = $pdo->prepare('SELECT * FROM colecciones WHERE id_coleccion = :id');
    $stmt->execute([':id' => $id]);
    $col = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $col['titulo']       = trim($_POST['titulo'] ?? '');
    $col['descripcion']  = trim($_POST['descripcion'] ?? '');
    $col['id_categoria'] = (int)($_POST['id_categoria'] ?? 0);
    $col['fecha']        = $_POST['fecha'] ?: null;
    $col['autor']        = trim($_POST['autor'] ?? '');
    $col['archivo']      = trim($_POST['archivo'] ?? '');
    $col['derechos']     = trim($_POST['derechos'] ?? '');
    $col['tipo_estado']  = $_POST['tipo_estado'] ?? 'Pieza por localizar';

    // --- LÓGICA DE IMAGEN (Archivo o URL) ---
    $url_imagen = trim($_POST['url_imagen'] ?? '');
    if (isset($_FILES['archivo_imagen']) && $_FILES['archivo_imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['archivo_imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $nombre_archivo = uniqid('col_') . '.' . $ext;
            $ruta_destino = __DIR__ . '/../public/IMG/uploads/' . $nombre_archivo;
            if (move_uploaded_file($_FILES['archivo_imagen']['tmp_name'], $ruta_destino)) {
                $url_imagen = 'IMG/uploads/' . $nombre_archivo;
            } else {
                $errores[] = 'Error al guardar la imagen subida.';
            }
        } else {
            $errores[] = 'Formato de imagen no válido (solo JPG, PNG, GIF, WEBP).';
        }
    }
    $col['url_imagen'] = $url_imagen;

    if ($col['titulo'] === '') $errores[] = 'El título es obligatorio.';

    if (!$errores) {
        if ($esEdicion) {
            $sql = 'UPDATE colecciones SET titulo=:t, descripcion=:d, id_categoria=:c, url_imagen=:img, fecha=:f, autor=:a, archivo=:arch, derechos=:der, tipo_estado=:e WHERE id_coleccion=:id';
            $pdo->prepare($sql)->execute([':t'=>$col['titulo'], ':d'=>$col['descripcion'], ':c'=>$col['id_categoria'], ':img'=>$col['url_imagen'], ':f'=>$col['fecha'], ':a'=>$col['autor'], ':arch'=>$col['archivo'], ':der'=>$col['derechos'], ':e'=>$col['tipo_estado'], ':id'=>$id]);
        } else {
            $sql = 'INSERT INTO colecciones (titulo, descripcion, id_categoria, url_imagen, fecha, autor, archivo, derechos, tipo_estado) VALUES (:t, :d, :c, :img, :f, :a, :arch, :der, :e)';
            $pdo->prepare($sql)->execute([':t'=>$col['titulo'], ':d'=>$col['descripcion'], ':c'=>$col['id_categoria'], ':img'=>$col['url_imagen'], ':f'=>$col['fecha'], ':a'=>$col['autor'], ':arch'=>$col['archivo'], ':der'=>$col['derechos'], ':e'=>$col['tipo_estado']]);
        }
        header('Location: colecciones.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Colección — Panel</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header"><span>Colección</span><nav><a href="colecciones.php">← Volver</a></nav></header>
<main class="admin-main">
  <?php if ($errores): ?><div class="form-error-box"><ul><?php foreach ($errores as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  
  <form method="POST" class="form" enctype="multipart/form-data">
    <div class="form-group"><label>Título</label><input class="form-control" name="titulo" value="<?= htmlspecialchars($col['titulo']) ?>" required></div>
    <div class="form-group"><label>Categoría</label>
      <select class="form-control" name="id_categoria" required>
        <option value="">— Selecciona —</option>
        <?php foreach ($cats as $c): ?><option value="<?= $c['id_categoria'] ?>" <?= $col['id_categoria'] == $c['id_categoria'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Descripción</label><textarea class="form-control" name="descripcion"><?= htmlspecialchars($col['descripcion']) ?></textarea></div>
    
    <div class="form-row" style="background: var(--c-bg-alt); padding: 1rem; border-radius: var(--radius-sm);">
      <div class="form-group">
        <label>Subir Imagen (Archivo)</label>
        <input class="form-control" type="file" name="archivo_imagen" accept="image/*">
        <?php if ($col['url_imagen']): ?><small>Imagen actual: <a href="../public/<?= htmlspecialchars($col['url_imagen']) ?>" target="_blank">Ver</a></small><?php endif; ?>
      </div>
      <div class="form-group">
        <label>O pegar una URL de Imagen</label>
        <input class="form-control" name="url_imagen" value="<?= htmlspecialchars($col['url_imagen']) ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group"><label>Fecha (Año)</label><input class="form-control" type="date" name="fecha" value="<?= htmlspecialchars($col['fecha'] ?? '') ?>"></div>
      <div class="form-group"><label>Autor</label><input class="form-control" name="autor" value="<?= htmlspecialchars($col['autor']) ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Archivo (Fuente)</label><input class="form-control" name="archivo" value="<?= htmlspecialchars($col['archivo']) ?>"></div>
      <div class="form-group"><label>Derechos</label><input class="form-control" name="derechos" value="<?= htmlspecialchars($col['derechos']) ?>"></div>
    </div>
    <div class="form-group"><label>Estado</label>
      <select class="form-control" name="tipo_estado">
        <?php foreach (['Reproduccion', 'Condicion por verificar', 'Interpretacion', 'Pieza por localizar'] as $st): ?>
          <option <?= $col['tipo_estado'] === $st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn--primary">Guardar</button>
  </form>
</main>
</body>
</html>