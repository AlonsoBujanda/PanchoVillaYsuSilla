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

  <?php 
    require "../includes/navbar.php";
  ?>


  <section class="section section--historia">
    <div class="container">
      <div class="layout-with-sidebar">

        <div>
          <div class="section-head">
            <span class="eyebrow">Contacto</span>
            <h1>¿Colaboramos?</h1>
            <p class="lead">Prensa, colaboraciones, publicidad, experiencias o simplemente una pregunta sobre la historia. Escríbenos.</p>
          </div>

          <form class="form" data-validate>
            <div class="form-success" role="status">Mensaje enviado. Te responderemos a la brevedad.</div>

            <div class="form-row">
              <div class="form-group">
                <label for="nombre">Nombre</label>
                <input class="form-control" id="nombre" name="nombre" type="text" required>
              </div>
              <div class="form-group">
                <label for="email">Correo</label>
                <input class="form-control" id="email" name="email" type="email" required>
              </div>
            </div>

            <div class="form-group">
              <label for="asunto">Asunto</label>
              <select class="form-control" id="asunto" name="asunto" required>
                <option value="">Selecciona una opción</option>
                <option>Prensa</option>
                <option>Colaboración</option>
                <option>Publicidad</option>
                <option>Experiencias</option>
                <option>Otro</option>
              </select>
            </div>

            <div class="form-group">
              <label for="mensaje">Mensaje</label>
              <textarea class="form-control" id="mensaje" name="mensaje" required></textarea>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" required>
                <span>Acepto el aviso de privacidad y el tratamiento de mis datos.</span>
              </label>
            </div>

            <button type="submit" class="btn btn--primary">Enviar mensaje</button>
          </form>
        </div>

        <aside class="sidebar-ad" aria-label="Publicidad">
          <span class="ad-label">Publicidad</span>
          <a href="https://www.facebook.com/lem.s.dental.2025/" class="ad-card" data-ad="cordental-contacto">
            <div class="ad-card__media ad-card__media--lems" role="img" aria-label="CORDENTAL"></div>
            <div class="ad-card__body">
              <p class="ad-card__sponsor">Turismo médico · Agua Prieta</p>
              <h4>Lem's Dental</h4>
              <p>Nos especializamos en tu salud dental.</p>
              <span class="btn btn--ghost btn--sm">Conocer más</span>
            </div>
          </a>
        </aside>

      </div>
    </div>
  </section>

  <?php 
    require "../includes/footer.php";
  ?>
  
  <script src="script.js"></script>
</body>
</html>