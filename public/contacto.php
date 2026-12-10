<?php
session_start();
$errores = $_SESSION['contacto_errores'] ?? [];
$old     = $_SESSION['contacto_old'] ?? [];
$ok      = $_SESSION['contacto_ok'] ?? '';
unset($_SESSION['contacto_errores'], $_SESSION['contacto_old'], $_SESSION['contacto_ok']);

function old(string $k, array $old): string {
    return htmlspecialchars($old[$k] ?? '');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Villa y la Gran Guerra — Centro Internacional de Divulgación Científica e Histórica del Norte de México</title>
  <meta name="description" content="Plataforma digital de divulgación histórica, turismo cultural y experiencias en torno a Agua Prieta 1915 y el patrimonio del norte de México." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
  <style>
    /* Estilo extra para marcar campos con error en rojo */
    .input-error {
      border-color: #b83a2b !important;
      background-color: #fff8f7 !important;
    }
    
    /* NUEVO: Estilo para el recuadro de error general */
    .form-error-box {
      background: #fde8e4;
      color: #8c2f1f;
      border-left: 3px solid #8c2f1f;
      padding: 1rem 1.2rem;
      border-radius: var(--radius-sm);
      margin-bottom: 1.5rem;
      font-size: .9rem;
      box-shadow: 0 1px 3px rgba(140, 47, 31, 0.1);
    }
    .form-error-box strong {
      display: block;
      margin-bottom: .3rem;
      font-size: .95rem;
    }
    .form-error-box ul {
      margin: 0;
      padding-left: 1.2rem;
    }
  </style>
</head>
<body>

  <header class="site-header">
    <div class="container site-header__inner">
      <a href="index.html" class="brand" aria-label="Villa y la Gran Guerra — Inicio">
        <span class="brand__name">
          Villa y la Gran Guerra
          <small>Norte de México</small>
        </span>
      </a>
      <nav class="nav" aria-label="Navegación principal">
        <a href="index.html">Índice</a>
        <a href="historia.html">Historia</a>
        <a href="turismo.html">Turismo</a>
        <a href="sonora.html">Sonora</a>
        <a href="experiencias.html">Experiencias</a>
        <a href="museo-vivo.html">Museo Vivo</a>
        <a href="campo-batalla.html">Campo de Batalla</a>
        <a href="colecciones.html">Colecciones</a>
        <a href="noticias.html">Noticias</a>
        <a href="contacto.php" aria-current="page">Contacto</a>
      </nav>
      <button class="menu-toggle" aria-expanded="false" aria-label="Abrir menú">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <section class="section section--historia">
    <div class="container">
      <div class="layout-with-sidebar">
        <div>
          <div class="section-head">
            <span class="eyebrow">Contacto</span>
            <h1>¿Colaboramos?</h1>
            <p class="lead">Prensa, colaboraciones, publicidad, experiencias o simplemente una pregunta sobre la historia. Escríbenos.</p>
          </div>

          <!-- MENSAJE VERDE (Éxito) -->
          <?php if ($ok): ?>
            <div class="form-success is-visible" style="display:block; margin-bottom:1rem;">
              <?= htmlspecialchars($ok) ?>
            </div>
          <?php endif; ?>

          <!-- NUEVO MENSAJE ROJO (Error) -->
          <?php if ($errores): ?>
            <div class="form-error-box">
              <strong>Por favor corrige lo siguiente:</strong>
              <ul>
                <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form class="form" method="POST" action="guardar_contacto.php" id="form-contacto" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label for="nombre">Nombre</label>
                <input class="form-control" id="nombre" name="nombre" type="text"
                       value="<?= old('nombre', $old) ?>" required>
              </div>
              <div class="form-group">
                <label for="email">Correo</label>
                <input class="form-control" id="email" name="email" type="email"
                       value="<?= old('email', $old) ?>" required>
              </div>
            </div>

            <div class="form-group">
              <label for="asunto">Asunto</label>
              <select class="form-control" id="asunto" name="asunto" required>
                <option value="">Selecciona una opción</option>
                <?php foreach (['Prensa','Colaboración','Publicidad','Experiencias','Otro'] as $op): ?>
                  <option value="<?= $op ?>" <?= (($old['asunto'] ?? '') === $op) ? 'selected' : '' ?>><?= $op ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="mensaje">Mensaje</label>
              <textarea class="form-control" id="mensaje" name="mensaje" required><?= old('mensaje', $old) ?></textarea>
            </div>

            <div class="form-group">
              <label class="form-check">
                <input type="checkbox" name="privacidad" id="privacidad" required <?= isset($old['privacidad']) ? 'checked' : '' ?>>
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

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h4>Villa y la Gran Guerra</h4>
          <p style="color: rgba(251,245,232,.7); max-width: 320px;">
            Centro Internacional de Divulgación Científica e Histórica del Norte de México.
          </p>
        </div>
        <div>
          <h4>Secciones</h4>
          <ul>
            <li><a href="historia.html">Historia</a></li>
            <li><a href="turismo.html">Turismo</a></li>
            <li><a href="sonora.html">Sonora</a></li>
            <li><a href="experiencias.html">Experiencias</a></li>
            <li><a href="noticias.html">Noticias</a></li>
          </ul>
        </div>
        <div>
          <h4>Investigación</h4>
          <ul>
            <li><a href="museo-vivo.html">Museo Vivo</a></li>
            <li><a href="campo-batalla.html">Campo de Batalla</a></li>
            <li><a href="colecciones.html">Colecciones</a></li>
          </ul>
        </div>
        <div>
          <h4>Contacto</h4>
          <ul>
            <li><a href="contacto.php">Prensa</a></li>
            <li><a href="contacto.php">Colaboraciones</a></li>
            <li><a href="contacto.php">Publicidad</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© <span data-year>2026</span> Villa y la Gran Guerra · ITAP</span>
        <span>Agua Prieta, Sonora · Norte de México</span>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
  <script>
    // Validación visual para pintar los campos vacíos de rojo
    document.getElementById('form-contacto').addEventListener('submit', function(e) {
      let valido = true;
      
      this.querySelectorAll('input[required]:not([type="checkbox"]), select[required], textarea[required]').forEach(function(campo) {
        if (!campo.value.trim()) {
          campo.classList.add('input-error');
          valido = false;
        } else {
          campo.classList.remove('input-error');
        }
      });

      const checkbox = this.querySelector('input[type="checkbox"][required]');
      if (checkbox && !checkbox.checked) {
        checkbox.parentElement.style.color = '#b83a2b';
        valido = false;
      } else if (checkbox) {
        checkbox.parentElement.style.color = '';
      }

      if (!valido) {
        e.preventDefault();
      }
    });

    // Quitar el color rojo cuando el usuario empiece a escribir
    document.querySelectorAll('.form-control').forEach(function(campo) {
      campo.addEventListener('input', function() {
        this.classList.remove('input-error');
      });
      campo.addEventListener('change', function() {
        this.classList.remove('input-error');
      });
    });
  </script>
</body>
</html>