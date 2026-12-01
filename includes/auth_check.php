<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Exige haber iniciado sesión. Si no, redirige al login.
 */
function require_login(): void {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ' . BASE_URL . 'auth/login.php?msg=login_requerido');
        exit;
    }
}

/**
 * Exige sesión activa y rol Administrador (rol_id = 1).
 */
function require_admin(): void {
    require_login();
    if (($_SESSION['rol_id'] ?? 0) != 1) {
        header('Location: ' . BASE_URL . 'error.php?code=acceso');
        exit;
    }
}