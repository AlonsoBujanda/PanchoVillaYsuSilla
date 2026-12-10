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
 include_once "../config/config.php";
require "../includes/navbar.php";

$sql = "
    SELECT 
        exp.id_experiencia,
        exp.titulo,
        exp.duracion, 
        exp.grupos,
        exp.idioma,
        exp.descripcion,
        exp.precio,
        exp.url_imagen,
        exp.estado,
        GROUP_CONCAT(eti.nombre SEPARATOR ', ') AS etiquetas
    FROM 
        experiencias AS exp 
    INNER JOIN 
        experiencia_etiquetas AS exp_e 
    ON 
        exp.id_experiencia = exp_e.id_experiencia
    INNER JOIN 
        etiquetas AS eti 
    ON 
        exp_e.id_etiqueta = eti.id_etiqueta
    GROUP BY 
        exp.id_experiencia;
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$result = $stmt->fetchAll();
    
  ?>


<main>

  <section class="article-hero">
    <div class="article-hero__bg" style="background-image: url('https://picsum.photos/seed/experiencia-hero/1600/900');" aria-hidden="true"></div>
    <div class="container article-hero__content">
      <span class="eyebrow">Experiencias · Agua Prieta 1915</span>
      <h1 class="article-hero__title">No te conformes con conocer una fecha: comprende lo que sucedió.</h1>
      <p class="article-hero__lead">Narrativa, gastronomía, mapas, documentos y conversación con investigadores. Vive la batalla como una experiencia.</p>
    </div>
  </section>

  <section class="section section--turismo">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Paquetes disponibles</span>
        <h2>Elige tu forma de vivir la historia</h2>
        <p class="lead">Cada experiencia combina rigor histórico con emoción. Todas incluyen contexto documental y acompañamiento de especialistas.</p>
      </div>

     <?php foreach ($result as $fila): ?>
    <div class="exp-package">
        <div>
            <h3><?php echo $fila["titulo"]; ?></h3>

            <div class="exp-package__meta">
                <span>3 horas</span>
                <span><?php echo $fila["grupos"]; ?></span>
                <span><?php echo $fila["idioma"]; ?></span>
            </div>

            <p class="exp-package__desc">
                <?php echo $fila["descripcion"]; ?>
            </p>
        </div>

        <div class="exp-package__price">
            <?php 
                if ($fila["precio"] > 0) {
                    echo $fila["precio"];
                } else {
                    echo "Gratuito";
                }
            ?>
            <small>MXN / persona</small>
        </div>
    </div>
<?php endforeach; ?>

      <div class="text-center">
        <h3>¿Quieres una experiencia a tu medida?</h3>
        <p class="lead" style="margin: .6rem auto 1.5rem; max-width: 520px;">Grupos escolares, empresas y viajeros independientes pueden solicitar una experiencia personalizada.</p>
        <a href="contacto.php" class="btn btn--primary">Solicitar información</a>
      </div>
    </div>
  </section>
      
  <?php 
    
    require "../includes/footer.php";
  ?>

</main>


  <script src="script.js"></script>
</body>
</html>