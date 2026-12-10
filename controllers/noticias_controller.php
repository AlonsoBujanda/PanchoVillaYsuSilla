<?php 

    require "../config/config.php";

    function no_blogs() {
        global $conn;

        $sql1 = "
        SELECT 
            COUNT(id_blog) AS numero 
        FROM 
            blogs;
        ";

        $stmt = $conn->prepare($sql1);
        $stmt->execute();
        $result1 = $stmt->get_result();

        return $result1;
    }


    function concatenar_blogs () {
        global $conn;
        $sql3 = "
            SELECT 
                GROUP_CONCAT(nombre SEPARATOR ', ') AS nombre 
            FROM 
                blogs;
    ";

        $stmt = $conn->prepare($sql3);
        $stmt->execute();
        $result3 = $stmt->get_result();

        return $result3;
    }

    function get_nombres_blogs () {
        global $conn;

        $sql = "
            SELECT 
                B.nombre,
                CB.nombre AS categoria
            FROM 
                blogs AS B INNER JOIN 
                categorias_blogs AS CB ON b.id_categoria = CB.id_categoria;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result;
    }

    function get_categorias_noticias () {
        global $conn;

        $sql = "
            SELECT 
                nombre
            FROM 
                categorias_noticias;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result;

    }
?>