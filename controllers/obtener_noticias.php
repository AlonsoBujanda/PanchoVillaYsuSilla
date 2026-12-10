<?php 

    require "../config/config.php";

    header('Content-Type: application/json; charset=utf-8');

    $sql2 = "
        SELECT 
            N.id_noticia,
            N.titulo,
            N.resumen,
            N.contenido,
            N.minutos_lectura,
            N.patrocinada,
            N.url_imagen,
            N.fecha_publicacion,
            N.estado,
            B.nombre AS blog, 
            CN.nombre AS categoria
        FROM 
            noticias AS N 
        LEFT JOIN 
            blogs AS B 
        ON 
            B.id_blog = N.id_blog 
        LEFT JOIN 
            categorias_noticias AS CN 
        ON 
            N.id_categoria = CN.id_categoria;
    ";

    $stmt = $pdo->prepare($sql2);
    $stmt->execute();

    $result = $stmt->fetchAll();

    $articulos = [];

    foreach ($result as $fila) {
        $articulos[] = [
            "id" => $fila["id_noticia"],
            "cat" => $fila["categoria"],
            "catLabel" => $fila["blog"],
            "titulo" => $fila["titulo"],
            "resumen" => $fila["resumen"],
            "url" => "noticias/noticia.php?id=" . $fila["id_noticia"],
            "meta" => [$fila["minutos_lectura"] . " Minutos de lectura"],
            "patrocinado" => $fila["patrocinada"] == '0' ? false : true,
            "imagen" => $fila["url_imagen"]
        ];
    }

    echo json_encode(
        ["articulos" => $articulos],
        JSON_UNESCAPED_UNICODE
    );

?>