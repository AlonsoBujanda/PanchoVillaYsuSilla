<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador']);
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) { $pdo->prepare('DELETE FROM experiencias WHERE id_experiencia = :id')->execute([':id' => $id]); }
header('Location: experiencias.php'); exit;