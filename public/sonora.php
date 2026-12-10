<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Villa y la Gran Guerra — Centro Internacional de Divulgación Científica e Histórica del Norte de México</title>
  <meta name="description" content="Plataforma digital de divulgación histórica, turismo cultural y experiencias en torno a Agua Prieta 1915 y el patrimonio del norte de México." />
  <link rel="preconnect" href="https://fonts.googleapis.com" /><!-- Este de aqui es para-->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin /> <!-- Este de aqui es para-->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <!-- ============ Cabecera / Header (Nav Menu) ============ -->
  <?php require "../includes/navbar.php"; ?>

<main>

  <section class="section section--historia">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Sonora · Gran contenedor territorial</span>
        <h1>Sonora no solo se recorre: se descubre.</h1>
        <p class="lead">Desiertos, sierras, costa, ciudades fronterizas, pueblos históricos y comunidades con tradiciones diversas. Un mismo territorio, muchas historias.</p>
      </div>

      <!-- Filtros -->
      <div class="hub-toolbar" data-filter-group="#sonora-grid">
        <button class="chip is-active" data-filter="all">Todo</button>
        <button class="chip" data-filter="turismo">Turismo</button>
        <button class="chip" data-filter="historia">Historia y patrimonio</button>
        <button class="chip" data-filter="cultura">Cultura</button>
        <button class="chip" data-filter="conocimiento">Conocimiento y desarrollo</button>
      </div>

      <div id="sonora-grid" class="listing">

        <a href="turismo.php" class="card" data-cat="turismo">
          <div class="card__media"><img src="IMG/los_arcos.jpeg" alt="Turismo cultural" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Turismo</p>
            <h3 class="card__title">Turismo cultural en Sonora</h3>
            <p class="card__text">Rutas, patrimonio y expresiones vivas del estado.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="historia">
          <div class="card__media"><img src="IMG/Cananea.jpg" alt="Historia de Sonora" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Historia y patrimonio</p>
            <h3 class="card__title">Historia de Sonora</h3>
            <p class="card__text">De las misiones a la Revolución: procesos y memorias.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="cultura">
          <div class="card__media"><img src="IMG/artes.jpg" alt="Cultura sonorense" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Cultura</p>
            <h3 class="card__title">Arte y cultura sonorense</h3>
            <p class="card__text">Música, danza, festivales e identidad regional.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="conocimiento">
          <div class="card__media"><img src="IMG/ciencia.jpg" alt="Ciencia y tecnología" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Conocimiento</p>
            <h3 class="card__title">Ciencia y tecnología</h3>
            <p class="card__text">Investigación, innovación y desarrollo regional.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="cultura">
          <div class="card__media"><img src="IMG/gastronomia.jpg" alt="Gastronomía sonorense" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Cultura</p>
            <h3 class="card__title">Gastronomía sonorense</h3>
            <p class="card__text">Carne asada, tortillas de harina, bacanora y memoria familiar.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="historia">
          <div class="card__media"><img src="IMG/arqueologia.png" alt="Arqueología" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Historia y patrimonio</p>
            <h3 class="card__title">Arqueología del norte</h3>
            <p class="card__text">Sociedades antiguas a través de sus restos materiales.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="conocimiento">
          <div class="card__media"><img src="IMG/economia.jpg" alt="Economía naranja" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Conocimiento</p>
            <h3 class="card__title">Economía naranja</h3>
            <p class="card__text">Creatividad, arte y cultura como motores de desarrollo.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="turismo">
          <div class="card__media"><img src="IMG/naturaleza.jpg" alt="Turismo de naturaleza" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Turismo</p>
            <h3 class="card__title">Naturaleza y aventura</h3>
            <p class="card__text">Del desierto al golfo de California.</p>
          </div>
        </a>

        <a href="#" class="card" data-cat="historia">
          <div class="card__media"><img src="IMG/rutariosonora.jpg" alt="Rutas históricas" loading="lazy"></div>
          <div class="card__body">
            <p class="card__kicker">Historia y patrimonio</p>
            <h3 class="card__title">Rutas históricas</h3>
            <p class="card__text">Recorridos que conectan lugares y acontecimientos.</p>
          </div>
        </a>

      </div>
    </div>
  </section>

  <section class="section section--tight" style="background: var(--c-bg-alt);">
    <div class="container text-center">
      <div class="ornament" aria-hidden="true">✦</div>
      <h2>Noticias oficiales SECTUR</h2>
      <p class="lead" style="max-width: 620px; margin: 1rem auto 2rem;">
        Esta sección alojará las noticias y comunicados de la Secretaría de Turismo de Sonora, generando convenios y contenido verificado.
      </p>
      <a href="noticias.php" class="btn btn--primary">Ver noticias</a>
    </div>
  </section>

</main>

  <!-- ============ FOOTER ============ -->
  
  <?php 
    require "../includes/footer.php";
  ?>

  <script src="script.js"></script>
</body>
</html>