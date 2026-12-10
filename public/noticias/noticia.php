<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>1915: la frontera donde la Revolución cambió de rumbo — Villa y la Gran Guerra</title>
  <meta name="description" content="La batalla de Agua Prieta de 1915 enfrentó a Villa con los constitucionalistas. Descubre cómo una ciudad fronteriza cambió el rumbo de la Revolución Mexicana." />
  <meta property="og:title" content="1915: la frontera donde la Revolución cambió de rumbo" />
  <meta property="og:type" content="article" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>

  <div class="reading-progress" style="position: fixed; top: 0; left: 0; height: 3px; background: var(--c-primary); width: 0; z-index: 200; transition: width .1s linear;"></div>

<?php 
        $pagina = basename($_SERVER['PHP_SELF']);

    ?>

  <header class="site-header">
    <div class="container site-header__inner">
      <a href="../index.php" class="brand" aria-label="Villa y la Gran Guerra — Inicio">
        <!-- <span class="brand__mark" aria-hidden="true">V</span>  esto es para poner nomas la letra V en un cuadrito como de  -->
        <span class="brand__name">
          Villa y la Gran Guerra
          <small>Norte de México</small>
        </span>
      </a>
      <nav class="nav" aria-label="Navegación principal">
        <a href="../index.php" <?= ($pagina == 'index.php') ? 'aria-current="page"' : ''; ?>>Índice</a>
        <a href="../historia.php" <?= ($pagina == 'historia.php') ? 'aria-current="page"' : '';?>>Historia</a>
        <a href="../turismo.php" <?= ($pagina == 'turismo.php') ? 'aria-current="page"' : '';?>>Turismo</a>
        <a href="../sonora.php" <?= ($pagina == 'sonora.php') ? 'aria-current="page"' : '';?>>Sonora</a>
        <a href="../experiencias.php" <?= ($pagina == 'experiencias.php') ? 'aria-current="page"' : '';?>>Experiencias</a>
        <a href="../museo-vivo.php" <?= ($pagina == 'museo-vivo.php') ? 'aria-current="page"' : '';?>>Museo Vivo</a>
        <a href="../campo-batalla.php" <?= ($pagina == 'campo-batalla.php') ? 'aria-current="page"' : '';?>>Campo de Batalla</a>
        <a href="../colecciones.php" <?= ($pagina == 'colecciones.php') ? 'aria-current="page"' : '';?>>Colecciones</a>
        <a href="../noticias.php"  <?= ($pagina == 'noticias.php') ? 'aria-current="page"' : '';?>>Noticias</a>
        <a href="../contacto.php"  <?= ($pagina == 'contacto.php') ? 'aria-current="page"' : '';?>>Contacto</a>
      </nav>
      <button class="menu-toggle" aria-expanded="false" aria-label="Abrir menú">
        <span></span><span></span><span></span>
      </button>
    </div>
    </header>

<?php 
include_once "../../config/config.php";

$id = $_GET["id"];

$sql = "
    SELECT 
        N.titulo,
        N.resumen,
        N.contenido, 
        N.minutos_lectura,
        N.patrocinada,
        N.url_imagen,
        N.fecha_publicacion,
        N.estado,
        B.nombre
    FROM
        noticias AS N 
    INNER JOIN 
        blogs AS B 
    ON 
        B.id_blog = N.id_blog
    WHERE 
        id_noticia = ?;
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$fila = $stmt->fetch();
?>

  <main>

    <section class="article-hero">
      <div class="article-hero__bg" aria-hidden="true"></div>
      <div class="container article-hero__content">
        <span class="eyebrow"> <?php echo $fila["nombre"]; ?></span>
        <h1 class="article-hero__title"> <?php echo $fila["titulo"]; ?></h1>
        <p class="article-hero__lead">
            <?php echo $fila["resumen"]; ?>
        </p>
        <div class="article-meta">
          <span><?php echo $fila["nombre"]; ?></span>
          <span> <?php echo $fila["minutos_lectura"]; ?> Minutos de lectura</span>
          <span>Agua Prieta, Sonora</span>
        </div>
      </div>
    </section>

    <section class="section section--historia">
      <div class="container">
        <div class="layout-with-sidebar">

          <article class="article-body">

            <p>
              <?php echo $fila["contenido"]; ?>
            </p>

            

            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; margin-top: 2rem;">
              <button class="btn btn--ghost btn--sm" data-share>Compartir</button>
              <a href="../noticias.php" class="btn btn--primary btn--sm">Volver a Noticias</a>
            </div>

          </article>

          <aside class="sidebar-ad" aria-label="Publicidad">
          <span class="ad-label">Publicidad</span>
          <a href="https://www.instagram.com/tortillas_any/" class="ad-card" data-ad="cordental">
            <div class="ad-card__media" role="img" aria-label="CORDENTAL, turismo médico en Agua Prieta"></div>
            <div class="ad-card__body">
              <p class="ad-card__sponsor">Alimentos · Agua Prieta</p>
              <h4>Tortilleria Any</h4>
              <p>No somos las unicas, pero si las mejores.</p>
              <span class="btn btn--ghost btn--sm">Conocer más</span>
            </div>
          </a>
        </aside>

        </div>
      </div>
    </section>

    </main>


    <?php require "../includes/footer.php"; ?>
    <script src="script.js"></script>
</body>
</html>