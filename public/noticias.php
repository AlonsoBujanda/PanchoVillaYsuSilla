<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Noticias y blog — Villa y la Gran Guerra</title>
  <meta name="description" content="Investigación, historia, cultura, turismo y desarrollo del norte de México. Noticias oficiales SECTUR, blog histórico, blog de negocios y blog de experiencias de Villa y la Gran Guerra." />
  <meta property="og:title" content="Noticias y blog — Villa y la Gran Guerra" />
  <meta property="og:description" content="El norte, en presente. Investigación, cultura y novedades del territorio." />
  <meta property="og:type" content="website" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <!-- ============ CABECERA ============ -->
  
  <?php 
    require "../includes/navbar.php"; 
    include_once "../controllers/noticias_controller.php";

    $result1 = no_blogs();
    $result3 = concatenar_blogs();
    $result4 = get_nombres_blogs();
    $result5 = get_categorias_noticias();

  ?>

<main>

  <section class="article-hero article-hero--noticias">
    <div class="article-hero__bg" aria-hidden="true"></div>
    <div class="container article-hero__content">
      <span class="eyebrow">Noticias · Blog · Territorio</span>
      <h1 class="article-hero__title">El norte, en presente.</h1>
      <p class="article-hero__lead">
        <?php $numero_blogs = $result1->fetch_assoc(); ?>
        <?php echo $numero_blogs["numero"]; ?> líneas editoriales: 
        <?php $blogs = $result3->fetch_assoc(); ?>  
        <strong><?php echo $blogs["nombre"];?> </strong>.
      </p>
      <div class="article-meta">
        <span>Actualizado continuamente</span>
        <span>Agua Prieta · Sonora · Norte de México</span>
      </div>
    </div>
  </section>

  <section class="section section--historia">
    <div class="container">
      <div class="layout-with-sidebar">

        <div>
          <div class="section-head">
            <span class="eyebrow">Últimas publicaciones</span>
            <h2>Noticias y artículos</h2>
          </div>

          <div class="hub-toolbar" data-filter-group="#noticias-grid">
            <button class="chip is-active" data-filter="all">Todo</button>
              <?php while($categorias_noticias = $result5->fetch_assoc()): ?>
                <button class="chip" data-filter="<?php echo $categorias_noticias["nombre"]; ?>"> <?php echo $categorias_noticias["nombre"]; ?> </button>
              <?php endwhile; ?>
          </div>

          <div id="noticias-grid" class="listing">
            <!-- Se llena dinámicamente desde data/noticias.json -->
          </div>

          <div id="paginacion-noticias"></div>

          <div class="sponsored-inline" data-ad="noticias-movil">
            <span class="ad-label">Publicidad</span>
            <p><strong>CORDENTAL</strong> · Turismo médico en Agua Prieta. La belleza de tu sonrisa en manos de profesionales.</p>
            <a href="contacto.php" class="btn btn--ghost btn--sm">Conocer más</a>
          </div>

        </div>


        <!-- Seccion de publicidad -->
        <aside class="sidebar-ad" aria-label="Publicidad">
          <span class="ad-label">Publicidad</span>
          <a href="https://www.instagram.com/tortillas_any/" class="ad-card" data-ad="tortilleria-any">
            <div class="ad-card__media ad-card__media--any" role="img" aria-label="Tortillería Any, alimentos en Agua Prieta"></div>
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

  <section class="section section--tight" style="background: var(--c-bg-alt);">
    <div class="container text-center">
      <div class="ornament" aria-hidden="true">✦</div>
      <h2>¿Tienes una noticia que contar?</h2>
      <p class="lead" style="max-width: 620px; margin: 1rem auto 2rem;">
        Instituciones, empresas y comunidades pueden enviar sus comunicados.
        La sección SETUR aloja noticias oficiales y genera convenios de colaboración.
      </p>
      <a href="contacto.php" class="btn btn--primary">Enviar comunicado</a>
    </div>
  </section>



</main>

  <!-- ============ FOOTER ============ -->
  <?php 
    require "../includes/footer.php";
  ?>

    <script src="data/noticias.js"></script>
    <script src="script.js"></script>
</body>
</html>