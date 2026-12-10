<?php  
    require "../config/config.php";

    header('Content-Type: application/json; charset=utf-8');

    $sql = "
        SELECT 
            c.id_coleccion,
            c.titulo, 
            c.descripcion, 
            c.imagen, 
            c.alt, 
            c.fecha,
            c.autoria, 
            c.archivo,
            c.derechos,
            c.condicion, 
            c.condicion_label,
            tc.nombre
        FROM 
            colecciones AS c INNER JOIN 
            tipos_colecciones AS tc ON tc.id_tipo = c.id_tipo;
    ";

    $result = $conn->query($sql);

    $colecciones = [];

    if ($result) {
            while ($fila = $result->fetch_assoc()) {
                $colecciones[] = [
                    "id" => $fila["id_coleccion"],
                    "tipo" => $fila["nombre"],
                    "tipoLabel" => $fila["nombre"],
                    "titulo" => $fila["titulo"],
                    "descripcion" => $fila["descripcion"],
                    "fecha" => $fila["fecha"],
                    "autoria" => $fila["autoria"],
                    "archivo" => $fila["archivo"],
                    "derechos" => $fila["derechos"],
                    "condicion" => $fila["condicion"],
                    "condicionLabel" => $fila["condicion_label"],
                    "imagen" => $fila["imagen"],
                    "alt" => $fila["alt"]
                ];
            }
        }

        echo json_encode(
            ["colecciones" => $colecciones],
            JSON_UNESCAPED_UNICODE
        );

?>