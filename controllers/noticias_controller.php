<?php 

    require "../config/config.php";

    function no_blogs() {
        global $pdo;

        $sql1 = "
            SELECT 
                COUNT(id_blog) AS numero 
            FROM 
                blogs;
        ";

        $stmt = $pdo->prepare($sql1);
        $stmt->execute();

        $result1 = $stmt->fetch();

        return $result1;
    }


    function concatenar_blogs() {
        global $pdo;

        $sql3 = "
            SELECT 
                GROUP_CONCAT(nombre SEPARATOR ', ') AS nombre 
            FROM 
                blogs;
        ";

        $stmt = $pdo->prepare($sql3);
        $stmt->execute();

        $result3 = $stmt->fetch();

        return $result3;
    }


    function get_nombres_blogs() {
        global $pdo;

        $sql = "
            SELECT 
                B.nombre,
                CB.nombre AS categoria
            FROM 
                blogs AS B 
            INNER JOIN 
                categorias_blogs AS CB 
            ON 
                B.id_categoria = CB.id_categoria;
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll();

        return $result;
    }


    function get_categorias_noticias() {
        global $pdo;

        $sql = "
            SELECT 
                nombre
            FROM 
                categorias_noticias;
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll();

        return $result;
    }

?>