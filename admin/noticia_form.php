<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador', 'Editor']);

$id = (int)($_GET['id'] ?? 0);
$esEdicion = $id > 0;
$errores = [];
$noticia = ['titulo'=>'', 'resumen'=>'', 'contenido'=>'', 'id_categoria'=>'', 'id_blog'=>'', 'url_imagen'=>'', 'minutos_lectura'=>1, 'patrocinada'=>0, 'estado'=>'Publicada'];
$cat = $pdo->query('SELECT * FROM categorias_noticias')->fetchAll();
$blogs = $pdo->query('SELECT * FROM blogs')->fetchAll();

if ($esEdicion) {
    $stmt = $pdo->prepare('SELECT * FROM noticias WHERE id_noticia = :id');
    $stmt->execute([':id' => $id]);
    $noticia = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noticia['titulo'] = trim($_POST['titulo'] ?? '');
    $noticia['resumen'] = trim($_POST['resumen'] ?? '');
    $noticia['contenido'] = trim($_POST['contenido'] ?? '');
    $noticia['id_categoria'] = (int)($_POST['id_categoria'] ?? 0);
    $noticia['id_blog'] = (int)($_POST['id_blog'] ?? 0);
    $noticia['minutos_lectura'] = (int)($_POST['minutos_lectura'] ?? 1);
    $noticia['patrocinada'] = isset($_POST['patrocinada']) ? 1 : 0;
    $noticia['estado'] = $_POST['estado'] ?? 'Publicada';

    // --- LÓGICA DE IMAGEN (Archivo o URL) ---
    $url_imagen = trim($_POST['url_imagen'] ?? '');
    if (isset($_FILES['archivo_imagen']) && $_FILES['archivo_imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['archivo_imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $nombre_archivo = uniqid('not_') . '.' . $ext;
            $ruta_destino = __DIR__ . '/../public/IMG/uploads/' . $nombre_archivo;
            if (move_uploaded_file($_FILES['archivo_imagen']['tmp_name'], $ruta_destino)) {
                $url_imagen = 'IMG/uploads/' . $nombre_archivo; // Guardamos la ruta relativa
            } else {
                $errores[] = 'Error al guardar la imagen subida.';
            }
        } else {
            $errores[] = 'Formato de imagen no válido (solo JPG, PNG, GIF, WEBP).';
        }
    }
    $noticia['url_imagen'] = $url_imagen; // Actualizamos la variable

    if ($noticia['titulo'] === '') $errores[] = 'Título obligatorio.';
    if ($noticia['id_categoria'] === 0) $errores[] = 'Categoría obligatoria.';

    if (!$errores) {
        if ($esEdicion) {
            $sql = 'UPDATE noticias SET titulo=:t, resumen=:r, contenido=:c, id_categoria=:cat, id_blog=:blog, url_imagen=:img, minutos_lectura=:min, patrocinada=:pat, estado=:e WHERE id_noticia=:id';
            $pdo->prepare($sql)->execute([':t'=>$noticia['titulo'], ':r'=>$noticia['resumen'], ':c'=>$noticia['contenido'], ':cat'=>$noticia['id_categoria'], ':blog'=>$noticia['id_blog'], ':img'=>$noticia['url_imagen'], ':min'=>$noticia['minutos_lectura'], ':pat'=>$noticia['patrocinada'], ':e'=>$noticia['estado'], ':id'=>$id]);
        } else {
            $sql = 'INSERT INTO noticias (titulo, resumen, contenido, id_categoria, id_blog, url_imagen, minutos_lectura, patrocinada, estado) VALUES (:t, :r, :c, :cat, :blog, :img, :min, :pat, :e)';
            $pdo->prepare($sql)->execute([':t'=>$noticia['titulo'], ':r'=>$noticia['resumen'], ':c'=>$noticia['contenido'], ':cat'=>$noticia['id_categoria'], ':blog'=>$noticia['id_blog'], ':img'=>$noticia['url_imagen'], ':min'=>$noticia['minutos_lectura'], ':pat'=>$noticia['patrocinada'], ':e'=>$noticia['estado']]);
        }
        header('Location: noticias.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Noticia — Panel</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header"><span>Noticia</span><nav><a href="noticias.php">← Volver</a></nav></header>
<main class="admin-main">
  <?php if ($errores): ?><div class="form-error-box"><ul><?php foreach ($errores as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  
  <form method="POST" class="form" enctype="multipart/form-data">
    <div class="form-group"><label>Título</label><input class="form-control" name="titulo" value="<?= htmlspecialchars($noticia['titulo']) ?>" required></div>
    <div class="form-row">
      <div class="form-group"><label>Categoría</label>
        <select class="form-control" name="id_categoria" required>
          <?php foreach ($cat as $c): ?><option value="<?= $c['id_categoria'] ?>" <?= $noticia['id_categoria'] == $c['id_categoria'] ? 'selected' : '' ?>><?= $c['nombre'] ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Blog</label>
        <select class="form-control" name="id_blog">
          <?php foreach ($blogs as $b): ?><option value="<?= $b['id_blog'] ?>" <?= $noticia['id_blog'] == $b['id_blog'] ? 'selected' : '' ?>><?= $b['nombre'] ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-group"><label>Resumen</label><textarea class="form-control" name="resumen" rows="2"><?= htmlspecialchars($noticia['resumen']) ?></textarea></div>
    <div class="form-group"><label>Contenido</label><textarea class="form-control" name="contenido" rows="6" required><?= htmlspecialchars($noticia['contenido']) ?></textarea></div>
    
    <div class="form-row" style="background: var(--c-bg-alt); padding: 1rem; border-radius: var(--radius-sm);">
      <div class="form-group">
        <label>Subir Imagen (Archivo)</label>
        <input class="form-control" type="file" name="archivo_imagen" accept="image/*">
        <?php if ($noticia['url_imagen']): ?><small>Imagen actual: <a href="../public/<?= htmlspecialchars($noticia['url_imagen']) ?>" target="_blank">Ver</a></small><?php endif; ?>
      </div>
      <div class="form-group">
        <label>O pegar una URL de Imagen</label>
        <input class="form-control" name="url_imagen" value="<?= htmlspecialchars($noticia['url_imagen']) ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group"><label>Minutos Lectura</label><input class="form-control" type="number" name="minutos_lectura" value="<?= $noticia['minutos_lectura'] ?>"></div>
      <div class="form-group"><label><input type="checkbox" name="patrocinada" <?= $noticia['patrocinada'] ? 'checked' : '' ?>> Es Patrocinada</label></div>
      <div class="form-group"><label>Estado</label>
        <select class="form-control" name="estado">
          <option <?= $noticia['estado'] === 'Borrador' ? 'selected' : '' ?>>Borrador</option>
          <option <?= $noticia['estado'] === 'Publicada' ? 'selected' : '' ?>>Publicada</option>
        </select>
      </div>
    </div>
    <button type="submit" class="btn btn--primary">Guardar</button>
  </form>
</main>
</body>
</html>