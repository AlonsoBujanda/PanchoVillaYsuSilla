
<?php

require_once __DIR__ . '/../config/permisos.php';

// Verificar acceso al panel
requerir_panel();

// Consultar noticias y sus categorías
$sql = "
    SELECT
        n.*,
        c.nombre AS cat
    FROM noticias n
    LEFT JOIN categorias_noticias c
        ON n.id_categoria = c.id_categoria
    ORDER BY n.fecha_publicacion DESC
";

$noticias = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Noticias</title>

    <link rel="stylesheet" href="../public/styles.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body class="admin-body">

    <!-- Encabezado -->
    <header class="admin-header">

        <span>Noticias</span>

        <nav>

            <a href="dashboard.php">
                Panel
            </a>

            <!-- Crear noticia: administrador y editor -->
            <?php if (puede_editar()): ?>

                <a href="noticia_form.php">
                    + Nueva
                </a>

            <?php endif; ?>

            <a href="logout.php" class="btn btn--ghost btn--sm">
                Salir
            </a>

        </nav>

    </header>

    <!-- Contenido principal -->
    <main class="admin-main">

        <h1>Administración de noticias</h1>

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($noticias)): ?>

                    <?php foreach ($noticias as $n): ?>

                        <tr>

                            <!-- Título -->
                            <td>
                                <?= htmlspecialchars($n['titulo']) ?>
                            </td>

                            <!-- Categoría -->
                            <td>
                                <?= htmlspecialchars($n['cat'] ?? 'Sin categoría') ?>
                            </td>

                            <!-- Acciones -->
                            <td>

                                <!-- Editar noticia -->
                                <?php if (puede_editar()): ?>

                                    <a
                                        class="btn btn--ghost btn--sm"
                                        href="noticia_form.php?id=<?= (int) $n['id_noticia'] ?>"
                                    >
                                        Editar
                                    </a>

                                <?php endif; ?>

                                <!-- Eliminar noticia -->
                                <?php if (puede_eliminar()): ?>

                                    <a
                                        class="btn btn--ghost btn--sm admin-danger"
                                        href="noticia_eliminar.php?id=<?= (int) $n['id_noticia'] ?>"
                                        data-confirm="¿Eliminar esta noticia?"
                                    >
                                        Eliminar
                                    </a>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3">
                            No hay noticias registradas.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </main>

    <!-- Alertas del sistema -->
    <?php include 'header_alertas.php'; ?>

</body>
</html>
