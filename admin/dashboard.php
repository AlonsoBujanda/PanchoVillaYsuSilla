<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_panel();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><title>Panel — Villa y la Gran Guerra</title>
  <link rel="stylesheet" href="../public/styles.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
  <header class="admin-header">
    <span>Panel · <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong> (<?= htmlspecialchars($_SESSION['rol']) ?>)</span>
    <nav>
      <a href="logout.php" class="btn btn--ghost btn--sm">Salir</a>
    </nav>
  </header>

  <main class="admin-main">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>
    
    <div class="admin-cards">
      <!-- Noticias -->
      <a class="admin-card" href="noticias.php">
        <h3>Noticias</h3>
        <p>Gestionar artículos del blog.</p>
      </a>
      
      <!-- Colecciones -->
      <a class="admin-card" href="colecciones.php">
        <h3>Colecciones</h3>
        <p>Gestionar archivos históricos y piezas.</p>
      </a>
      
      <!-- Experiencias -->
      <a class="admin-card" href="experiencias.php">
        <h3>Experiencias</h3>
        <p>Gestionar paquetes y recorridos turísticos.</p>
      </a>

      <!-- Categorías (Solo Admin) -->
      <?php if (puede_categorias()): ?>
      <a class="admin-card" href="categorias.php">
        <h3>Categorías</h3>
        <p>Gestión exclusiva del administrador.</p>
      </a>
      <?php endif; ?>
      
      <!-- Usuarios (Solo Admin) -->
      <?php if (puede_usuarios()): ?>
      <a class="admin-card" href="usuarios.php">
        <h3>Usuarios</h3>
        <p>Gestión exclusiva del administrador.</p>
      </a>
      <?php endif; ?>

      <!-- Mensajes -->
      <a class="admin-card" href="contacto_lista.php">
        <h3>Mensajes de contacto</h3>
        <p>Bandeja de entrada del sitio público.</p>
      </a>
      
      <!-- Volver al sitio -->
      <a class="admin-card" href="../public/index.html" target="_blank">
        <h3>Ver sitio público</h3>
        <p>Abre el sitio como lo ve un lector.</p>
      </a>
    </div>
  </main>
</body>
</html>