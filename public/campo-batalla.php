<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campo de Batalla | Villa y la Gran Guerra</title>
  <meta name="description" content="Explora la Batalla de Agua Prieta de 1915, sus protagonistas, estrategias y consecuencias históricas.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <?php
      require "../includes/navbar.php";
  ?>

  <!-- PORTADA -->
  <section class="article-hero campo-hero">
    <div class="article-hero__bg" aria-hidden="true"></div>

    <div class="container article-hero__content">
      <span class="eyebrow">Historia militar · Agua Prieta 1915</span>

      <h1 class="article-hero__title">
        Campo de Batalla:
        donde la Revolución cambió su destino
      </h1>

      <p class="article-hero__lead">
        Descubre el enfrentamiento que puso a prueba
        a la División del Norte y transformó la historia
        de la frontera sonorense.
      </p>

      <div class="article-meta">
        <span>1915</span>
        <span>Agua Prieta, Sonora</span>
        <span>Revolución Mexicana</span>
      </div>
    </div>
  </section>

  <!-- INTRODUCCIÓN -->
  <section class="section section--historia">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">El enfrentamiento</span>
        <h2>La batalla que marcó a una frontera</h2>
        <p class="lead">
          Una ciudad estratégica, dos fuerzas revolucionarias
          y una lucha que cambió el rumbo de la campaña militar.
        </p>
      </div>

      <div class="layout-with-sidebar">
        <article class="article-body">

          <p>
            Entre finales de octubre y principios de noviembre de
            1915, Agua Prieta fue escenario de uno de los
            enfrentamientos más importantes de la campaña
            revolucionaria en Sonora.
          </p>

          <p>
            Las fuerzas de Francisco Villa intentaron tomar la
            ciudad, defendida por tropas constitucionalistas
            bajo el mando de Plutarco Elías Calles.
          </p>

          <p>
            La batalla destacó por la utilización de trincheras,
            alambradas, ametralladoras y posiciones defensivas
            preparadas. Estos elementos dificultaron los ataques
            de las fuerzas villistas.
          </p>

          <blockquote>
            Una frontera, dos ejércitos y una batalla
            que dejó huella en la historia de México.
          </blockquote>

          <h2>¿Por qué era importante Agua Prieta?</h2>

          <p>
            Su ubicación junto a Douglas, Arizona, convirtió
            a Agua Prieta en un punto estratégico por su
            cercanía con la frontera internacional y las
            rutas de comunicación y abastecimiento.
          </p>

          <p>
            Controlar esta zona significaba fortalecer la
            presencia militar y política en el norte de Sonora.
            Por eso, su defensa adquirió una importancia
            considerable durante la Revolución.
          </p>
        </article>

        <aside class="sidebar-ad" aria-label="Contenido destacado">
          <span class="ad-label">Explora la historia</span>

          <div class="card">
            <div class="card__media">
              <img src="IMG/batalla-villa.jpg"
                   alt="Francisco Villa"
                   loading="lazy">
            </div>
            <div class="card__body">
              <p class="card__kicker">Personaje histórico</p>
              <h3 class="card__title">Francisco Villa</h3>
              <p class="card__text">
                Conoce al comandante de la División del Norte.
              </p>
              <a href="historia.php" class="btn btn--ghost btn--sm">
                Conocer su historia
              </a>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- PROTAGONISTAS -->
  <section class="section" style="background:var(--c-bg-alt)">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Los protagonistas</span>
        <h2>Dos ejércitos frente a frente</h2>
        <p class="lead">
          Dos líderes revolucionarios con estrategias
          y objetivos militares diferentes.
        </p>
      </div>

      <div class="listing listing--2col">

        <article class="card reveal">
          <div class="card__media">
            <img src="IMG/batalla-villa.jpg"
                 alt="Francisco Villa"
                 loading="lazy">
          </div>
          <div class="card__body">
            <p class="card__kicker">Fuerzas villistas</p>
            <h3 class="card__title">Francisco Villa</h3>
            <p class="card__text">
              Comandante de la División del Norte.
              Sus fuerzas intentaron conquistar Agua Prieta
              como parte de su campaña en Sonora.
            </p>
          </div>
        </article>

        <article class="card reveal">
          <div class="card__media">
            <img src="IMG/batalla-calles.jpg"
                 alt="Plutarco Elías Calles"
                 loading="lazy">
          </div>
          <div class="card__body">
            <p class="card__kicker">Fuerzas constitucionalistas</p>
            <h3 class="card__title">Plutarco Elías Calles</h3>
            <p class="card__text">
              Dirigió la defensa constitucionalista
              de Agua Prieta, aprovechando fortificaciones
              y posiciones estratégicas.
            </p>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- MAPA HISTÓRICO -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">El territorio</span>
        <h2>Explora el escenario de la batalla</h2>
        <p class="lead">
          La ubicación fronteriza fue uno de los elementos
          más importantes del enfrentamiento.
        </p>
      </div>

      <div class="battle-map reveal campo-mapa">
        <div class="battle-map__layer"></div>

        <div class="battle-map__legend">
          <strong>Referencias históricas</strong>
          <span>
            <i class="battle-map__dot battle-map__dot--villa"></i>
            Fuerzas villistas
          </span>
          <span>
            <i class="battle-map__dot battle-map__dot--calles"></i>
            Defensa constitucionalista
          </span>
          <span>
            <i class="battle-map__dot battle-map__dot--civil"></i>
            Zona fronteriza
          </span>
        </div>
      </div>

      <p class="campo-nota">
        Mapa histórico de referencia. Las posiciones militares
        deben verificarse con fuentes documentales antes de
        representar movimientos exactos de los ejércitos.
      </p>
    </div>
  </section>

  <!-- ESTRATEGIAS -->
  <section class="section" style="background:var(--c-bg-alt)">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Estrategia militar</span>
        <h2>Las claves del enfrentamiento</h2>
        <p class="lead">
          La preparación defensiva tuvo un papel fundamental
          en el resultado de la batalla.
        </p>
      </div>

      <div class="listing">

        <article class="card reveal">
          <div class="card__body">
            <p class="card__kicker">01 · Defensa</p>
            <h3 class="card__title">Trincheras</h3>
            <p class="card__text">
              Las posiciones excavadas proporcionaron
              protección a los defensores y dificultaron
              el avance de las fuerzas atacantes.
            </p>
          </div>
        </article>

        <article class="card reveal">
          <div class="card__body">
            <p class="card__kicker">02 · Obstáculos</p>
            <h3 class="card__title">Alambradas</h3>
            <p class="card__text">
              Los obstáculos defensivos ayudaron a frenar
              los ataques y expusieron a las tropas
              al fuego de las posiciones constitucionalistas.
            </p>
          </div>
        </article>

        <article class="card reveal">
          <div class="card__body">
            <p class="card__kicker">03 · Armamento</p>
            <h3 class="card__title">Ametralladoras</h3>
            <p class="card__text">
              El fuego defensivo de las ametralladoras
              fue uno de los factores que redujeron
              la efectividad de los ataques villistas.
            </p>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- CRONOLOGÍA -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Cronología</span>
        <h2>Los momentos de la batalla</h2>
      </div>

      <div class="article-body">
        <ul class="timeline">
          <li>
            <span class="timeline__year">Octubre de 1915</span>
            <p class="timeline__text">
              Las fuerzas villistas avanzan en su campaña
              por Sonora, mientras los constitucionalistas
              preparan la defensa de Agua Prieta.
            </p>
          </li>

          <li>
            <span class="timeline__year">Finales de octubre</span>
            <p class="timeline__text">
              Comienzan los enfrentamientos en las
              inmediaciones de la ciudad fronteriza.
            </p>
          </li>

          <li>
            <span class="timeline__year">1 y 2 de noviembre</span>
            <p class="timeline__text">
              Se desarrollan los ataques más intensos
              contra las posiciones constitucionalistas.
            </p>
          </li>

          <li>
            <span class="timeline__year">Noviembre de 1915</span>
            <p class="timeline__text">
              Las fuerzas de Villa se retiran tras no
              conseguir tomar Agua Prieta.
            </p>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- CONSECUENCIAS -->
  <section class="section" style="background:var(--c-bg-alt)">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Consecuencias históricas</span>
        <h2>Una derrota que cambió el rumbo</h2>
      </div>

      <div class="article-body">
        <p>
          La derrota de Francisco Villa en Agua Prieta
          representó un golpe importante para su campaña
          militar en Sonora y contribuyó al debilitamiento
          de la División del Norte.
        </p>

        <p>
          Para las fuerzas constitucionalistas, la defensa
          exitosa fortaleció su posición militar y política.
          La batalla también demostró la importancia de
          las fortificaciones y del armamento moderno
          en los enfrentamientos revolucionarios.
        </p>

        <p>
          Actualmente, estos acontecimientos forman parte
          de la memoria histórica de Agua Prieta y permiten
          comprender la relevancia de esta ciudad durante
          la Revolución Mexicana.
        </p>

        <div class="experience-cta">
          <h3>La historia continúa</h3>
          <p>
            Descubre más acontecimientos, personajes
            y lugares que marcaron la historia del
            norte de México.
          </p>
          <a href="historia.php" class="btn btn--outline">
            Seguir explorando
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTENIDO RELACIONADO -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Sigue descubriendo</span>
        <h2>Más allá del campo de batalla</h2>
      </div>

      <div class="related-grid">

        <a href="historia.php" class="card reveal">
          <div class="card__body">
            <p class="card__kicker">Historia</p>
            <h3 class="card__title">Agua Prieta 1915</h3>
            <p class="card__text">
              Conoce los antecedentes y protagonistas.
            </p>
          </div>
        </a>

        <a href="turismo.php" class="card reveal">
          <div class="card__body">
            <p class="card__kicker">Turismo</p>
            <h3 class="card__title">Recorre Agua Prieta</h3>
            <p class="card__text">
              Descubre el patrimonio de la ciudad.
            </p>
          </div>
        </a>

        <a href="experiencias.php" class="card reveal">
          <div class="card__body">
            <p class="card__kicker">Experiencias</p>
            <h3 class="card__title">Vive la historia</h3>
            <p class="card__text">
              Explora las experiencias culturales.
            </p>
          </div>
        </a>

      </div>
    </div>
  </section>

  <?php 
    require "../includes/footer.php";
  ?>

  <script src="script.js"></script>
</body>
</html>