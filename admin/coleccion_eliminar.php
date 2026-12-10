<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador']);
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) { $pdo->prepare('DELETE FROM colecciones WHERE id_coleccion = :id')->execute([':id' => $id]); }
header('Location: colecciones.php'); exit;