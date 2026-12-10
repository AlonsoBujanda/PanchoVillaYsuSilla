<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.php');
    exit;
}

$nombre     = trim($_POST['nombre'] ?? '');
$correo     = trim($_POST['email'] ?? '');
$asunto     = trim($_POST['asunto'] ?? '');
$mensaje    = trim($_POST['mensaje'] ?? '');
$privacidad = isset($_POST['privacidad']);

$errores = [];
if ($nombre === '')  $errores[] = 'El nombre es obligatorio.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido o está vacío.';
if ($asunto === '')  $errores[] = 'Selecciona un asunto.';
if ($mensaje === '') $errores[] = 'El mensaje es obligatorio.';
if (!$privacidad)    $errores[] = 'Debes aceptar el aviso de privacidad.';

session_start();

if ($errores) {
    $_SESSION['contacto_errores'] = $errores;
    $_SESSION['contacto_old'] = [
        'nombre'     => $nombre,
        'email'      => $correo,
        'asunto'     => $asunto,
        'mensaje'    => $mensaje,
        'privacidad' => $privacidad,
    ];
    header('Location: contacto.php');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO contacto (nombre, correo, asunto, mensaje)
     VALUES (:n, :c, :a, :m)'
);
$stmt->execute([':n' => $nombre, ':c' => $correo, ':a' => $asunto, ':m' => $mensaje]);

session_regenerate_id(true);
$_SESSION['contacto_ok'] = 'Mensaje enviado. Te responderemos a la brevedad.';
header('Location: contacto.php?enviado=1');
exit;