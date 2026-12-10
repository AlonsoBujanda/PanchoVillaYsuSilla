<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php 
        $pagina = basename($_SERVER['PHP_SELF']);

    ?>

     <header class="site-header">
    <div class="container site-header__inner">
      <a href="index.php" class="brand" aria-label="Villa y la Gran Guerra — Inicio">
        <!-- <span class="brand__mark" aria-hidden="true">V</span>  esto es para poner nomas la letra V en un cuadrito como de  -->
        <span class="brand__name">
          Villa y la Gran Guerra
          <small>Norte de México</small>
        </span>
      </a>
      <nav class="nav" aria-label="Navegación principal">
        <a href="index.php" <?= ($pagina == 'index.php') ? 'aria-current="page"' : ''; ?>>Índice</a>
        <a href="historia.php" <?= ($pagina == 'historia.php') ? 'aria-current="page"' : '';?>>Historia</a>
        <a href="turismo.php" <?= ($pagina == 'turismo.php') ? 'aria-current="page"' : '';?>>Turismo</a>
        <a href="sonora.php" <?= ($pagina == 'sonora.php') ? 'aria-current="page"' : '';?>>Sonora</a>
        <a href="experiencias.php" <?= ($pagina == 'experiencias.php') ? 'aria-current="page"' : '';?>>Experiencias</a>
        <a href="museo-vivo.php" <?= ($pagina == 'museo-vivo.php') ? 'aria-current="page"' : '';?>>Museo Vivo</a>
        <a href="campo-batalla.php" <?= ($pagina == 'campo-batalla.php') ? 'aria-current="page"' : '';?>>Campo de Batalla</a>
        <a href="colecciones.php" <?= ($pagina == 'colecciones.php') ? 'aria-current="page"' : '';?>>Colecciones</a>
        <a href="noticias.php"  <?= ($pagina == 'noticias.php') ? 'aria-current="page"' : '';?>>Noticias</a>
        <a href="contacto.php"  <?= ($pagina == 'contacto.php') ? 'aria-current="page"' : '';?>>Contacto</a>
      </nav>
      <button class="menu-toggle" aria-expanded="false" aria-label="Abrir menú">
        <span></span><span></span><span></span>
      </button>
    </div>
    </header>
</body>
</html>