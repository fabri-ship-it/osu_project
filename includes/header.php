<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)));
    $basePath = str_ireplace($docRoot, '', $projectRoot);
    define('BASE_URL', rtrim($basePath, '/') . '/');
}

// Estado de sesión y rol (1 = Administrador/Staff, 2 = Jugador)
$logueado = isset($_SESSION['usuario_id']);
$es_admin = $logueado && (($_SESSION['rol_id'] ?? 0) == 1);
$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>osu! Community Hub</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>index.php" class="logo">osu!<span>Hub</span></a>
            <nav class="nav-links">
                <a href="<?= BASE_URL ?>index.php">Inicio</a>
                <a href="<?= BASE_URL ?>beatmaps/index.php">Beatmaps</a>
                <a href="<?= BASE_URL ?>puntuaciones/index.php">Leaderboard</a>

                <?php if ($logueado): ?>
                    <a href="<?= BASE_URL ?>puntuaciones/mis_puntuaciones.php">Mis Puntuaciones</a>
                    <?php if ($es_admin): ?>
                        <a href="<?= BASE_URL ?>beatmaps/create.php" class="btn-admin">+ Nuevo Mapa</a>
                    <?php endif; ?>
                    <span class="user-badge">
                        <?= htmlspecialchars($username) ?> (<?= $es_admin ? 'Staff' : 'Jugador' ?>)
                    </span>
                    <a href="<?= BASE_URL ?>auth/logout.php" class="btn-outline">Salir</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>auth/login.php" class="btn-primary">Login</a>
                    <a href="<?= BASE_URL ?>auth/register.php" class="btn-outline">Registro</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">