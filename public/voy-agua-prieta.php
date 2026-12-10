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


  <section class="turismo-hero">
    <div class="turismo-hero__bg" style="background-image: url('https://picsum.photos/seed/voy-hero/1600/800');" aria-hidden="true"></div>
    <div class="container turismo-hero__content">
      <span class="eyebrow" style="color: var(--c-accent-l);">Planifica tu visita</span>
      <h1 class="turismo-hero__title">Voy a Agua Prieta.<br>¿Qué puedo hacer?</h1>
      <p class="turismo-hero__lead">Todo lo que necesitas para tu visita: dónde dormir, dónde comer, qué visitar, qué experiencia reservar y cómo contactar a los servicios locales.</p>
    </div>
  </section>

  <section class="section section--turismo">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Servicios del territorio</span>
        <h2>Empieza por lo que necesitas</h2>
      </div>

      <div class="quick-links">

        <a href="#" class="quick-link">
          <span class="quick-link__icon">⌂</span>
          <div class="quick-link__body">
            <h3>Dónde dormir</h3>
            <p>Hospedaje verificado</p>
          </div>
        </a>

        <a href="#" class="quick-link">
          <span class="quick-link__icon">⌘</span>
          <div class="quick-link__body">
            <h3>Dónde comer</h3>
            <p>Gastronomía local</p>
          </div>
        </a>

        <a href="#" class="quick-link">
          <span class="quick-link__icon">✚</span>
          <div class="quick-link__body">
            <h3>Turismo médico</h3>
            <p>Servicios odontológicos y de salud</p>
          </div>
        </a>

        <a href="historia.php" class="quick-link">
          <span class="quick-link__icon">✎</span>
          <div class="quick-link__body">
            <h3>Qué visitar</h3>
            <p>Historia, patrimonio y plazas</p>
          </div>
        </a>

        <a href="experiencias.php" class="quick-link">
          <span class="quick-link__icon">✦</span>
          <div class="quick-link__body">
            <h3>Qué hacer</h3>
            <p>Experiencias y recorridos</p>
          </div>
        </a>

        <a href="turismo.php" class="quick-link">
          <span class="quick-link__icon">⌂</span>
          <div class="quick-link__body">
            <h3>Compras y servicios</h3>
            <p>Comercio local y convivencia</p>
          </div>
        </a>

      </div>

      <div class="ornament" aria-hidden="true">✦</div>

      <div class="section-head">
        <span class="eyebrow">Negocios y servicios</span>
        <h2>Patrocinadores verificados</h2>
        <p class="lead">Cada negocio cuenta con un perfil y un espacio editorial propio dentro del ecosistema.</p>
      </div>

      <div class="listing listing--2col">

        <article class="biz-card">
          <div class="biz-card__logo">CD</div>
          <div class="biz-card__body">
            <h3>CORDENTAL</h3>
            <div class="biz-card__meta"><span>Turismo médico</span><span>Agua Prieta</span></div>
            <p class="biz-card__desc">La belleza de tu sonrisa en manos de profesionales. Atención a un paso de la frontera.</p>
          </div>
          <div class="biz-card__actions">
            <a href="#" class="btn btn--primary btn--sm">WhatsApp</a>
            <a href="#" class="btn btn--ghost btn--sm">Perfil</a>
          </div>
        </article>

        <article class="biz-card">
          <div class="biz-card__logo">HF</div>
          <div class="biz-card__body">
            <h3>Hotel Frontera</h3>
            <div class="biz-card__meta"><span>Hospedaje</span><span>Centro</span></div>
            <p class="biz-card__desc">Descansa a un paso de la historia. Habitaciones cómodas y ubicación céntrica.</p>
          </div>
          <div class="biz-card__actions">
            <a href="#" class="btn btn--primary btn--sm">Reservar</a>
            <a href="#" class="btn btn--ghost btn--sm">Perfil</a>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ============ FOOTER ============ -->
  <?php require "../includes/footer.php"; ?>

  <script src="script.js"></script>
</body>
</html>