<?php
// config/permisos.php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function requerir_login(): void
{
    if (!esta_logueado()) {
        header('Location: index.php');
        exit;
    }
}

function requerir_rol(array $rolesPermitidos): void
{
    requerir_login();
    if (!in_array($_SESSION['rol'], $rolesPermitidos, true)) {
        http_response_code(403);
        die('Acceso denegado: tu rol no tiene permiso para esta acción.');
    }
}

function requerir_panel(): void
{
    requerir_rol(['Administrador', 'Editor']);
}

function es_admin(): bool  { return ($_SESSION['rol'] ?? '') === 'Administrador'; }
function es_editor(): bool { return ($_SESSION['rol'] ?? '') === 'Editor'; }

function puede_crear(): bool      { return es_admin() || es_editor(); }
function puede_editar(): bool     { return es_admin() || es_editor(); }
function puede_eliminar(): bool   { return es_admin(); }
function puede_categorias(): bool { return es_admin(); }
function puede_usuarios(): bool   { return es_admin(); }