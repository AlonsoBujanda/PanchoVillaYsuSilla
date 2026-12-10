<?php
require_once __DIR__ . '/../config/auth.php';
echo '<pre>';
echo 'Sesión iniciada: ' . (esta_logueado() ? 'SÍ' : 'NO') . "\n\n";
echo '$_SESSION = ';
print_r($_SESSION);
echo '</pre>';

// Consulta directa a la BD
global $pdo;
$stmt = $pdo->query(
    "SELECT u.id_usuario, u.usuario, u.id_rol, r.nombre AS rol
     FROM usuarios u INNER JOIN roles r ON r.id_rol = u.id_rol"
);
echo '<h3>Usuarios en BD:</h3><pre>';
print_r($stmt->fetchAll());
echo '</pre>';