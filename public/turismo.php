<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Turismo en Agua Prieta — Villa y la Gran Guerra</title>
  <meta name="description" content="Ven por una historia. Descubre todo un territorio. Turismo cultural, naturaleza, aventura, gastronomía, servicios y experiencias en Agua Prieta, Sonora." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <!-- ============ HEADER ============ -->
  <?php require "../includes/navbar.php"; ?>

  <!-- ============ TURISMO HERO ============ -->
  <section class="turismo-hero">
    <div class="turismo-hero__bg" aria-hidden="true"></div>
    <div class="container turismo-hero__content">
      <span class="eyebrow" style="color: var(--c-accent-l);">Turismo · Agua Prieta</span>
      <h1 class="turismo-hero__title">
        Ven por una historia.<br/>Descubre todo un territorio.
      </h1>
      <p class="turismo-hero__lead">
        Una ciudad fronteriza con historia, identidad y mucho por descubrir.
        Agua Prieta se vive en sus plazas, sus edificios, su gastronomía y su gente.
      </p>
      <div class="hero__actions mt-2">
        <a href="#subcategorias" class="btn btn--primary">Explorar categorías</a>
        <a href="#lugares" class="btn btn--outline">Lugares destacados</a>
      </div>
    </div>
  </section>

  <!-- ============ INTRO + SUBCATEGORÍAS ============ -->
  <section class="section section--turismo" id="subcategorias">
    <div class="container">
      <div class="layout-with-sidebar">
        <div>
          <div class="section-head">
            <span class="eyebrow">Turismo en Agua Prieta</span>
            <h2>Ocho maneras de descubrir la frontera</h2>
            <p class="lead">
              La plataforma conecta historia, patrimonio, gastronomía, servicios y
              experiencias en un mismo ecosistema territorial.
            </p>
          </div>

          <div class="subcats">
            <a href="#" class="subcat reveal">
              <span class="subcat__num">01</span>
              <h3 class="subcat__title">Turismo cultural</h3>
              <p class="subcat__text">Historia y expresiones culturales de Agua Prieta. Descubre su historia y sus expresiones culturales.</p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">02</span>
              <h3 class="subcat__title">Turismo de naturaleza</h3>
              <p class="subcat__text">Paisajes semiáridos del noreste de Sonora. Conoce el entorno que rodea nuestra ciudad.</p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">03</span>
              <h3 class="subcat__title">Turismo de aventura</h3>
              <p class="subcat__text">Actividades recreativas para todas las edades. La diversión también forma parte de Agua Prieta.</p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">04</span>
              <h3 class="subcat__title">Turismo gastronómico</h3>
              <p class="subcat__text">Un recorrido por los sabores de nuestra ciudad. Sabores de la frontera en la Plaza Plan. </p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">05</span>
              <h3 class="subcat__title">Turismo médico</h3>
              <p class="subcat__text">Servicios de salud y bienestar al alcance.</p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">06</span>
              <h3 class="subcat__title">Turismo de compras</h3>
              <p class="subcat__text">Comercio local y espacios de convivencia.</p>
            </a>
            <a href="#" class="subcat reveal">
              <span class="subcat__num">07</span>
              <h3 class="subcat__title">Turismo wellness</h3>
              <p class="subcat__text">Recreación, descanso y vida saludable. Espacios para disfrutar, descansar y convivir.</p>
            </a>
            <a href="experiencias.php" class="subcat reveal">
              <span class="subcat__num">08</span>
              <h3 class="subcat__title">Experiencias</h3>
              <p class="subcat__text">Historia, cultura y vida fronteriza. Vive Agua Prieta a través de sus lugares y tradiciones.</p>
            </a>
          </div>

          <div class="ornament" aria-hidden="true">✦</div>

          <div class="section-head">
            <span class="eyebrow">Historia y patrimonio</span>
            <h2>Lugares que conservan la memoria</h2>
            <p class="lead">
              Edificios, plazas y espacios históricos que permiten conservar y
              recordar los acontecimientos que dieron forma a la identidad local.
            </p>
          </div>

          <div class="subcats" style="grid-template-columns: repeat(3, 1fr);">
            <a href="#" class="subcat">
              <span class="subcat__num">2.1</span>
              <h3 class="subcat__title">Historia de Agua Prieta</h3>
              <p class="subcat__text">De Bachicuy a ciudad fronteriza. De un pequeño asentamiento a una ciudad fronteriza.</p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.2</span>
              <h3 class="subcat__title">Patrimonio histórico</h3>
              <p class="subcat__text">La antigua Aduana y la Plaza Azueta. Lugares que conservan la memoria de nuestra ciudad.</p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.3</span>
              <h3 class="subcat__title">Patrimonio cultural</h3>
              <p class="subcat__text">Tradiciones y celebraciones comunitarias. Tradiciones y acontecimientos que forman nuestra identidad.</p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.4</span>
              <h3 class="subcat__title">Rutas históricas</h3>
              <p class="subcat__text">Recorre los lugares donde se escribió la historia.</p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.5</span>
              <h3 class="subcat__title">Arqueología</h3>
              <p class="subcat__text">El pasado más antiguo del territorio. </p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.6</span>
              <h3 class="subcat__title">Arquitectura</h3>
              <p class="subcat__text">Construcciones que cuentan historias.</p>
            </a>
            <a href="#" class="subcat">
              <span class="subcat__num">2.7</span>
              <h3 class="subcat__title">Museos</h3>
              <p class="subcat__text">Espacios para conservar y compartir nuestra historia</p>
            </a>
          </div>
        </div>

        <!-- SIDEBAR PUBLICIDAD STICKY -->
        <aside class="sidebar-ad" aria-label="Publicidad">
          <span class="ad-label">Publicidad</span>
          <a href="https://www.facebook.com/people/Hotel-Frontera-INN-Suites/61589283495053/" class="ad-card" data-ad="hotel-local">
            <div class="ad-card__media ad-card__media--hotel" role="img" aria-label="Hotel local en Agua Prieta"></div>
            <div class="ad-card__body">
              <p class="ad-card__sponsor">Hospedaje · Agua Prieta</p>
              <h4>Hotel Frontera</h4>
              <p>Descansa a un paso de la historia.</p>
              <span class="btn btn--ghost btn--sm">Ver disponibilidad</span>
            </div>
          </a>
        </aside>
      </div>
    </div>
  </section>

  <!-- ============ LUGARES DESTACADOS ============ -->
  <section class="section" id="lugares">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Lugares destacados</span>
        <h2>Qué visitar en Agua Prieta</h2>
        <p class="lead">
          Espacios representativos que combinan historia, recreación y vida
          comunitaria. La información de horarios y servicios debe verificarse
          con cada establecimiento.
        </p>
      </div>

      <div class="places">
        <article class="place reveal">
          <div class="place__media">
            <img src="img/AntiguaAduana.jpeg" alt="Antigua Aduana de Agua Prieta" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Antigua Aduana</h3>
            <p>Edificio construido en 1918. Refleja la importancia del comercio fronterizo entre Agua Prieta y Douglas, Arizona.</p>
          </div>
        </article>

        <article class="place reveal">
          <div class="place__media">
            <img src="img/plazaazueta.jpeg" alt="Plaza Azueta" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Plaza Azueta</h3>
            <p>Espacio histórico y punto de encuentro de la comunidad. Forma parte de las rutas históricas de la ciudad.</p>
          </div>
        </article>

        <article class="place reveal">
          <div class="place__media">
            <img src="img/aquamundo.jpeg" alt="Aquamundo" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Aquamundo</h3>
            <p>Parque acuático público con albercas, áreas deportivas, tirolesa y muro de rapel. Alternativa recreativa para toda la familia.</p>
          </div>
        </article>

        <article class="place reveal">
          <div class="place__media">
            <img src="img/plazaplan.jpeg" alt="Plaza Plan" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Plaza Plan</h3>
            <p>Espacio comercial y gastronómico donde comerciantes locales ofrecen alimentos, postres y antojitos mexicanos.</p>
          </div>
        </article>

        <article class="place reveal">
          <div class="place__media">
            <img src="img/auditoriocivico.jpg" alt="Auditorio Cívico Municipal" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Auditorio Cívico Municipal</h3>
            <p>Sede de espectáculos y actividades culturales que acercan el arte a la comunidad.</p>
          </div>
        </article>

        <article class="place reveal">
          <div class="place__media">
            <img src="img/bachicui.jpeg" alt="Ba-Chicui Festival de las Artes" loading="lazy" />
          </div>
          <div class="place__body">
            <h3>Ba-Chicui Festival de las Artes</h3>
            <p>Encuentro cultural celebrado desde 2022 con música, danza, teatro, pintura y literatura. Actividades gratuitas.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ CTA FINAL ============ -->
  <section class="section section--tight" style="background: var(--c-bg-alt);">
    <div class="container text-center">
      <div class="ornament" aria-hidden="true">✦</div>
      <h2>Agua Prieta es frontera, historia y comunidad.</h2>
      <p class="lead" style="max-width: 620px; margin: 1rem auto 2rem;">
        Te invitamos a conocerla y descubrir todo lo que hace especial a nuestra ciudad.
      </p>
      <a href="historia.php" class="btn btn--primary">Conocer su historia</a>
    </div>
  </section>

  <!-- ============ FOOTER ============ -->
  <?php 
    require "../includes/footer.php";
  ?>

  <script src="script.js"></script>
</body>
</html>