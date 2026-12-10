<?php
require_once __DIR__ . '/../config/permisos.php';
requerir_rol(['Administrador']);

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM noticias WHERE id_noticia = :id');
    $stmt->execute([':id' => $id]);
}
header('Location: noticias.php');
exit;