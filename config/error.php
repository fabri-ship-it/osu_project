<?php
require_once __DIR__ . '/includes/header.php';

$codigo = $_GET['code'] ?? 'desconocido';

$mensajes = [
    'db'            => 'No se pudo conectar con la base de datos. Comprueba que MySQL esté iniciado en Laragon.',
    'acceso'        => 'No tienes permisos suficientes para acceder a esta sección.',
    'login'         => 'Debes iniciar sesión para acceder a esta página.',
    'no_encontrado' => 'El registro solicitado no existe o ha sido eliminado.',
    'validacion'    => 'Los datos introducidos en el formulario no son válidos.'
];

$mensaje = $mensajes[$codigo] ?? 'Ha ocurrido un error inesperado en la aplicación.';
?>

<section class="error-box">
    <h1>¡Ups! Algo salió mal</h1>
    <p><?= htmlspecialchars($mensaje) ?></p>
    <div class="error-actions">
        <a href="<?= BASE_URL ?>index.php" class="btn-primary">Volver al Inicio</a>
        <?php if (!$logueado): ?>
            <a href="<?= BASE_URL ?>auth/login.php" class="btn-outline">Ir al Login</a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>