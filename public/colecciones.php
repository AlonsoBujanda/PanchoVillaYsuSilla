<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Colecciones y archivo — Villa y la Gran Guerra</title>
  <meta name="description" content="Fotografías, documentos, mapas, prensa y objetos históricos de Agua Prieta y el norte de México, con su fecha, autoría, procedencia y condición de reproducción." />
  <meta property="og:title" content="Colecciones y archivo — Villa y la Gran Guerra" />
  <meta property="og:description" content="Una fotografía puede detener el tiempo. Un archivo puede devolverle la voz." />
  <meta property="og:type" content="website" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <?php 
    require "../includes/navbar.php";
    include_once "../controllers/colecciones_controller.php";

    $result1 = tipos_colecciones();

  ?>

<main>

  <section class="article-hero">
    <div class="article-hero__bg" style="background-color: #2a1a0f;" aria-hidden="true"></div>
    <div class="container article-hero__content">
      <span class="eyebrow">Colecciones · Archivo y patrimonio</span>
      <h1 class="article-hero__title">Una fotografía puede detener el tiempo. Un archivo puede devolverle la voz.</h1>
      <p class="article-hero__lead">
        Fotografías, cartas, mapas, periódicos y objetos que permiten reconstruir
        distintas perspectivas del pasado, siempre con su procedencia a la vista.
      </p>
      <div class="hero__actions mt-2">
        <a href="#galeria" class="btn btn--primary">Explorar la colección</a>
        <a href="contacto.php" class="btn btn--outline">Colaborar con el archivo</a>
      </div>
    </div>
  </section>

  <section class="section section--historia" id="galeria">
    <div class="container">
      <div class="layout-with-sidebar">

        <div>
          <div class="section-head">
            <span class="eyebrow">Explorar la colección</span>
            <h2>Piezas, imágenes y documentos</h2>
            <p class="lead">
              Cada ficha indica si es <strong>Original</strong>, <strong>Reproducción</strong> o <strong>Interpretación</strong>.
              Una imagen sin procedencia verificable no demuestra que represente el lugar, la fecha o la persona que se le atribuye.
              Esta colección está en formación; los campos marcados como «Por verificar» se llenarán conforme se confirme cada pieza.
            </p>
            <div style="margin-top: 1rem;">
              <button class="btn btn--ghost btn--sm" id="btn-destacadas">Ver piezas destacadas</button>
            </div>
          </div>

          <div class="hub-toolbar" data-filter-group="#colecciones-grid">
            <button class="chip is-active" data-filter="all">Todo</button>
            <?php while($tipos_colecciones = $result1->fetch_assoc()): ?>
            <button class="chip" data-filter="<?php echo $tipos_colecciones["nombre"]; ?>"> <?php echo $tipos_colecciones["nombre"]; ?></button>
            <?php endwhile; ?>
          </div>

          <div id="colecciones-grid" class="collection-grid">
            <!-- Se llena dinámicamente desde data/colecciones.json -->
          </div>

          <div class="sponsored-inline" data-ad="espacio-colecciones-movil">
            <span class="ad-label">Publicidad</span>
            <p><strong>Espacio disponible.</strong> Tu negocio puede acompañar esta colección.</p>
            <a href="contacto.php" class="btn btn--ghost btn--sm">Conocer opciones</a>
          </div>
        </div>

        <aside class="sidebar-ad" aria-label="Publicidad">
          <span class="ad-label">Publicidad</span>
          <a href="https://www.facebook.com/hotelplazaap/?locale=es_LA" class="ad-card" data-ad="hotel-plaza">
            <div class="ad-card__media ad-card__media--hotel-plaza" role="img" aria-label="Hotel Plaza, hospedaje en Agua Prieta"></div>
            <div class="ad-card__body">
              <p class="ad-card__sponsor">Hospedaje · Agua Prieta</p>
              <h4>Hotel Plaza</h4>
              <p>Hotel comodo, centrico, sencillo y tranquilo.</p>
              <span class="btn btn--ghost btn--sm">Conocer más</span>
            </div>
          </a>
        </aside>

      </div>
    </div>
  </section>

  <section class="section section--tight" style="background: var(--c-bg-alt);">
    <div class="container">
      <div class="experience-cta" style="margin: 0;">
        <h3>¿Tu familia conserva fotografías, cartas u objetos de la época?</h3>
        <p>
          Cada aportación se registra con su autoría y su procedencia, y se publica solo con
          la autorización de quien la comparte. Así el archivo crece con la comunidad.
        </p>
        <a href="contacto.php" class="btn btn--outline">Colaborar con el archivo</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Contenido relacionado</span>
        <h2>Sigue descubriendo</h2>
      </div>
      <div class="related-grid">
        <a href="historia.php" class="card">
          <div class="card__body">
            <p class="card__kicker">Historia</p>
            <h3 class="card__title">Agua Prieta, 1915</h3>
            <p class="card__text">La frontera donde la Revolución cambió de rumbo.</p>
          </div>
        </a>
        <a href="experiencias.php" class="card">
          <div class="card__body">
            <p class="card__kicker">Experiencias</p>
            <h3 class="card__title">Vive la historia</h3>
            <p class="card__text">Narrativa, mapas y conversación con investigadores.</p>
          </div>
        </a>
        <a href="noticias.php" class="card">
          <div class="card__body">
            <p class="card__kicker">Noticias y blog</p>
            <h3 class="card__title">El norte, en presente</h3>
            <p class="card__text">Investigación, cultura y novedades del territorio.</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="section section--tight" style="background: var(--c-bg-alt);">
    <div class="container">
      <div class="sources" aria-labelledby="fuentes-colecciones">
        <h2 id="fuentes-colecciones">Fuentes y consulta</h2>
        <p class="sources__note">
          Esta sección es una síntesis divulgativa. Las fechas, cifras y atribuciones deben
          contrastarse con fuentes primarias y académicas antes de usarse como investigación.
        </p>
        <ol>
          <li>Mediateca INAH. Colecciones de fotografías, documentos y objetos históricos. <a href="https://mediateca.inah.gob.mx/" target="_blank" rel="noopener">mediateca.inah.gob.mx</a></li>
          <li>Archivo General de la Nación (AGN). Fondos documentales para la historia de México. <a href="https://www.gob.mx/agn" target="_blank" rel="noopener">gob.mx/agn</a></li>
          <li>Biblioteca Digital Mexicana. Documentos históricos digitalizados. <a href="https://bdmx.mx/" target="_blank" rel="noopener">bdmx.mx</a></li>
          <li>INEHRM. Publicaciones y materiales de la Revolución Mexicana. <a href="https://inehrm.gob.mx/" target="_blank" rel="noopener">inehrm.gob.mx</a></li>
          <li>INAH. Patrimonio histórico, arqueología y museos. <a href="https://www.inah.gob.mx/" target="_blank" rel="noopener">inah.gob.mx</a></li>
          <li>UNAM, Instituto de Investigaciones Históricas. <a href="https://historicas.unam.mx/" target="_blank" rel="noopener">historicas.unam.mx</a></li>
        </ol>
      </div>
    </div>
  </section>

</main>

  <?php 
    require "../includes/footer.php";
  ?>

    <script src="data/colecciones.js"></script>
    <script src="script.js"></script>
</body>
</html>