<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$flash = [];
if (isset($_SESSION['flash_msg'])) {
    $flash[] = ['tipo' => $_SESSION['flash_tipo'] ?? 'info', 'mensaje' => $_SESSION['flash_msg']];
    unset($_SESSION['flash_msg']); unset($_SESSION['flash_tipo']);
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>const flashMessages = <?= json_encode($flash) ?>;</script>
<script src="alertas.js"></script>