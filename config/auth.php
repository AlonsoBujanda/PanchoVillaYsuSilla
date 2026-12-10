<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config.php';

function login(string $correo, string $password): bool
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT u.*, r.nombre AS rol FROM usuarios u INNER JOIN roles r ON r.id_rol = u.id_rol WHERE u.correo = :correo AND u.estado = "Activo" LIMIT 1');
    $stmt->execute([':correo' => $correo]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($password, $u['contrasena'])) return false;
    if ($u['rol'] === 'Lector') return false;

    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int)$u['id_usuario'];
    $_SESSION['nombre']     = $u['nombre'];
    $_SESSION['rol']        = $u['rol'];
    return true;
}
function logout(): void { session_destroy(); }
function esta_logueado(): bool { return isset($_SESSION['usuario_id']); }