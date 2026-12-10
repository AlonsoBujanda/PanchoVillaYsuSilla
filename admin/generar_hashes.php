<?php
// admin/generar_hashes.php — ejecutar una sola vez en el navegador
require_once __DIR__ . '/../config/config.php';

$cuentas = [
    'admin'  => 'Admin123*',
    'editor' => 'Editor123*',
    'lector' => 'Lector123*',
];

$stmt = $pdo->prepare('UPDATE usuarios SET contrasena = :h WHERE usuario = :u');
foreach ($cuentas as $usuario => $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt->execute([':h' => $hash, ':u' => $usuario]);
    echo "Hash actualizado para <strong>$usuario</strong>: $hash<br>";
}
echo '<br><a href="index.php">Ir al login</a>';
echo '<br><em>Borra este archivo después de usarlo.</em>';