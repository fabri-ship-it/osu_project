<?php
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

$error = '';
$identificador = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificador = trim($_POST['identificador'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identificador === '' || $password === '') {
        $error = 'Introduce tu usuario/correo y tu contraseña.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password_hash, rol_id FROM usuarios WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $identificador, $identificador);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['username']   = $usuario['username'];
            $_SESSION['rol_id']     = (int) $usuario['rol_id'];

            header('Location: ' . BASE_URL . 'index.php');
            exit;
        } else {
            $error = 'Credenciales incorrectas. Revisa tus datos.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="form-card">
    <h1>Iniciar sesión</h1>

    <?php if (isset($_GET['registrado'])): ?>
        <div class="alert alert-success">¡Cuenta creada correctamente! Ya puedes iniciar sesión.</div>
    <?php endif; ?>

    <?php if (($_GET['msg'] ?? '') === 'login_requerido'): ?>
        <div class="alert alert-error">Debes iniciar sesión para acceder a esa sección.</div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="identificador">Usuario o correo electrónico</label>
            <input type="text" id="identificador" name="identificador" value="<?= htmlspecialchars($identificador) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn-primary btn-full">Entrar</button>
    </form>

    <p class="form-footer">
        ¿Nuevo en osu!Hub? <a href="<?= BASE_URL ?>auth/register.php">Crea una cuenta</a>
    </p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>