<?php
// La contreseña pongan la que tienen en su xampp 

$host = "localhost";
$user = "root";
$pass = "";
$db = "AP_Turismo";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Fallo la conexion: " . mysqli_connect_error());
}

echo "Conexion exitosa";

?>
