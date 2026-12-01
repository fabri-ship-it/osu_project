<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Bienvenido a osu! Community Hub</h1>
    <?php if ($logueado): ?>
        <p>Sesión iniciada como <strong><?= htmlspecialchars($username) ?></strong>. Explora beatmaps o consulta el ranking global.</p>
    <?php else: ?>
        <p>Gestiona tus beatmaps favoritos, registra tus mejores puntuaciones y compite en el leaderboard.</p>
        <a href="<?= BASE_URL ?>auth/login.php" class="btn-primary">Entrar ahora</a>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?> 