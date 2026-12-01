<?php
require_once __DIR__ . '/../config/db.php';

// Si ya inició sesión, lo enviamos al inicio
if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

$errores = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validaciones de formulario
    if ($username === '' || $email === '' || $password === '' || $password_confirm === '') {
        $errores[] = 'Todos los campos son obligatorios.';
    }
    if ($username !== '' && (strlen($username) < 3 || strlen($username) > 50)) {
        $errores[] = 'El nombre de usuario debe tener entre 3 y 50 caracteres.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El formato del correo electrónico no es válido.';
    }
    if ($password !== '' && strlen($password) < 6) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    }
    if ($password !== $password_confirm) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    // Comprobar si username o email ya existen
    if (empty($errores)) {
        $stmt = $conn->prepare('SELECT id FROM usuarios WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errores[] = 'Ese nombre de usuario o correo ya está registrado.';
        }
        $stmt->close();
    }

    // Insertar usuario con contraseña encriptada
    if (empty($errores)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $rol_jugador = 2;

        $stmt = $conn->prepare('INSERT INTO usuarios (username, email, password_hash, rol_id) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('sssi', $username, $email, $password_hash, $rol_jugador);

        if ($stmt->execute()) {
            $stmt->close();
            header('Location: ' . BASE_URL . 'auth/login.php?registrado=1');
            exit;
        } else {
            $errores[] = 'No se pudo completar el registro. Inténtalo de nuevo.';
            $stmt->close();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="form-card">
    <h1>Crear cuenta de jugador</h1>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errores as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Nombre de usuario (osu! nick)</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña (mínimo 6 caracteres)</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirm">Repetir contraseña</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <button type="submit" class="btn-primary btn-full">Registrarse</button>
    </form>

    <p class="form-footer">
        ¿Ya tienes cuenta? <a href="<?= BASE_URL ?>auth/login.php">Inicia sesión aquí</a>
    </p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>