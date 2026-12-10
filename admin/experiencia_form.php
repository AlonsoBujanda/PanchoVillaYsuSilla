<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador', 'Editor']);

$id = (int)($_GET['id'] ?? 0);
$esEdicion = $id > 0;
$errores = [];
$exp = ['titulo'=>'', 'duracion'=>1, 'grupos'=>'', 'idioma'=>'Español', 'descripcion'=>'', 'precio'=>0, 'url_imagen'=>'', 'estado'=>'Activa', 'etiquetas'=>[]];
$etiquetas_db = $pdo->query('SELECT * FROM etiquetas')->fetchAll();

if ($esEdicion) {
    $stmt = $pdo->prepare('SELECT * FROM experiencias WHERE id_experiencia = :id');
    $stmt->execute([':id' => $id]);
    $exp = $stmt->fetch();
    $stmtE = $pdo->prepare('SELECT id_etiqueta FROM experiencia_etiquetas WHERE id_experiencia = :id');
    $stmtE->execute([':id' => $id]);
    $exp['etiquetas'] = $stmtE->fetchAll(PDO::FETCH_COLUMN);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exp['titulo'] = trim($_POST['titulo'] ?? '');
    $exp['duracion'] = (int)($_POST['duracion'] ?? 0);
    $exp['grupos'] = trim($_POST['grupos'] ?? '');
    $exp['idioma'] = trim($_POST['idioma'] ?? '');
    $exp['descripcion'] = trim($_POST['descripcion'] ?? '');
    $exp['precio'] = (float)($_POST['precio'] ?? 0);
    $exp['estado'] = $_POST['estado'] ?? 'Activa';
    $exp['etiquetas'] = $_POST['etiquetas'] ?? [];

    // --- LÓGICA DE IMAGEN (Archivo o URL) ---
    $url_imagen = trim($_POST['url_imagen'] ?? '');
    if (isset($_FILES['archivo_imagen']) && $_FILES['archivo_imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['archivo_imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $nombre_archivo = uniqid('exp_') . '.' . $ext;
            $ruta_destino = __DIR__ . '/../public/IMG/uploads/' . $nombre_archivo;
            if (move_uploaded_file($_FILES['archivo_imagen']['tmp_name'], $ruta_destino)) {
                $url_imagen = 'IMG/uploads/' . $nombre_archivo;
            } else {
                $errores[] = 'Error al guardar la imagen subida.';
            }
        } else {
            $errores[] = 'Formato de imagen no válido.';
        }
    }
    $exp['url_imagen'] = $url_imagen;

    if ($exp['titulo'] === '') $errores[] = 'El título es obligatorio.';

    if (!$errores) {
        $pdo->beginTransaction();
        try {
            if ($esEdicion) {
                $sql = 'UPDATE experiencias SET titulo=:t, duracion=:d, grupos=:g, idioma=:i, descripcion=:desc, precio=:p, url_imagen=:img, estado=:e WHERE id_experiencia=:id';
                $pdo->prepare($sql)->execute([':t'=>$exp['titulo'], ':d'=>$exp['duracion'], ':g'=>$exp['grupos'], ':i'=>$exp['idioma'], ':desc'=>$exp['descripcion'], ':p'=>$exp['precio'], ':img'=>$exp['url_imagen'], ':e'=>$exp['estado'], ':id'=>$id]);
                $pdo->prepare('DELETE FROM experiencia_etiquetas WHERE id_experiencia = :id')->execute([':id'=>$id]);
            } else {
                $sql = 'INSERT INTO experiencias (titulo, duracion, grupos, idioma, descripcion, precio, url_imagen, estado) VALUES (:t, :d, :g, :i, :desc, :p, :img, :e)';
                $pdo->prepare($sql)->execute([':t'=>$exp['titulo'], ':d'=>$exp['duracion'], ':g'=>$exp['grupos'], ':i'=>$exp['idioma'], ':desc'=>$exp['descripcion'], ':p'=>$exp['precio'], ':img'=>$exp['url_imagen'], ':e'=>$exp['estado']]);
                $id = $pdo->lastInsertId();
            }
            if (!empty($exp['etiquetas'])) {
                $stmtRel = $pdo->prepare('INSERT INTO experiencia_etiquetas (id_experiencia, id_etiqueta) VALUES (:exp, :et)');
                foreach ($exp['etiquetas'] as $et_id) { $stmtRel->execute([':exp' => $id, ':et' => $et_id]); }
            }
            $pdo->commit(); header('Location: experiencias.php'); exit;
        } catch (Exception $e) { $pdo->rollBack(); $errores[] = 'Error de BD: ' . $e->getMessage(); }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Experiencia — Panel</title>
  <link rel="stylesheet" href="../public/styles.css"><link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<header class="admin-header"><span>Experiencia</span><nav><a href="experiencias.php">← Volver</a></nav></header>
<main class="admin-main">
  <?php if ($errores): ?><div class="form-error-box"><ul><?php foreach ($errores as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  
  <form method="POST" class="form" enctype="multipart/form-data">
    <div class="form-group"><label>Título</label><input class="form-control" name="titulo" value="<?= htmlspecialchars($exp['titulo']) ?>" required></div>
    <div class="form-row">
      <div class="form-group"><label>Duración (minutos)</label><input class="form-control" type="number" name="duracion" value="<?= htmlspecialchars($exp['duracion']) ?>" required></div>
      <div class="form-group"><label>Precio ($)</label><input class="form-control" type="number" step="0.01" name="precio" value="<?= htmlspecialchars($exp['precio']) ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Grupos</label><input class="form-control" name="grupos" value="<?= htmlspecialchars($exp['grupos']) ?>"></div>
      <div class="form-group"><label>Idioma</label><input class="form-control" name="idioma" value="<?= htmlspecialchars($exp['idioma']) ?>"></div>
    </div>
    <div class="form-group"><label>Descripción</label><textarea class="form-control" name="descripcion"><?= htmlspecialchars($exp['descripcion']) ?></textarea></div>
    
    <div class="form-row" style="background: var(--c-bg-alt); padding: 1rem; border-radius: var(--radius-sm);">
      <div class="form-group">
        <label>Subir Imagen (Archivo)</label>
        <input class="form-control" type="file" name="archivo_imagen" accept="image/*">
        <?php if ($exp['url_imagen']): ?><small>Imagen actual: <a href="../public/<?= htmlspecialchars($exp['url_imagen']) ?>" target="_blank">Ver</a></small><?php endif; ?>
      </div>
      <div class="form-group">
        <label>O pegar una URL de Imagen</label>
        <input class="form-control" name="url_imagen" value="<?= htmlspecialchars($exp['url_imagen']) ?>">
      </div>
    </div>

    <div class="form-group">
      <label>Etiquetas</label>
      <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-top:.5rem;">
        <?php foreach ($etiquetas_db as $et): ?>
          <label><input type="checkbox" name="etiquetas[]" value="<?= $et['id_etiqueta'] ?>" <?= in_array($et['id_etiqueta'], $exp['etiquetas']) ? 'checked' : '' ?>> <?= htmlspecialchars($et['nombre']) ?></label>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="form-group"><label>Estado</label>
      <select class="form-control" name="estado">
        <option <?= $exp['estado'] === 'Activa' ? 'selected' : '' ?>>Activa</option>
        <option <?= $exp['estado'] === 'Inactiva' ? 'selected' : '' ?>>Inactiva</option>
      </select>
    </div>
    <button type="submit" class="btn btn--primary">Guardar</button>
  </form>
</main>
</body>
</html>