<?php 
    require "../config/config.php";

    function tipos_colecciones() {
        global $pdo;

        $sql = "
            SELECT 
                nombre 
            FROM 
                tipos_colecciones;
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll();

        return $result;
    }
?>