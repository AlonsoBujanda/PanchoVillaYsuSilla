<?php 
    require "../config/config.php";

    function tipos_colecciones () {
        global $conn;
        $sql = "
            SELECT 
                nombre 
            FROM 
                tipos_colecciones;
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result;
    }

?>