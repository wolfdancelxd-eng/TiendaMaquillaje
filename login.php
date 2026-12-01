<?php
$titulo_pagina = 'Iniciar Sesión | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'login';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

if (estaLogueado()) {
    header('Location: ' . (esAdmin() ? 'admin/productos.php' : 'index.php'));
    exit;
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        guardarMensaje('danger', 'No hay conexión con la base de datos.');
        header('Location: login.php');
        exit;
    }

    $correo = trim($_POST['correo'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    $stmt = $pdo->prepare('SELECT id_usuario, nombre_completo, contrasena_hash, rol_usuario
                           FROM usuarios
                           WHERE correo_electronico = ?
                           LIMIT 1');
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($contrasena, $usuario['contrasena_hash'])) {
        $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
        $_SESSION['nombre_completo'] = $usuario['nombre_completo'];
        $_SESSION['rol_usuario'] = $usuario['rol_usuario'];

        guardarMensaje('success', 'Bienvenido(a), ' . $usuario['nombre_completo'] . '.');
        header('Location: ' . (esAdmin() ? 'admin/productos.php' : 'index.php'));
        exit;
    } else {
        guardarMensaje('danger', 'Correo o contraseña incorrectos.');
        header('Location: login.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="container py-5">
    <div class="card auth-card mx-auto shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 text-center mb-3">Iniciar Sesión</h1>
            <p class="small text-muted text-center mb-4">
                Ingresa con tu cuenta de cliente o administrador.
            </p>

            <?php mostrarMensaje(); ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" required placeholder="ejemplo@correo.com">
                </div>

                <div class="mb-3">
                    <label for="contrasena" class="form-label">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-tema w-100 mb-3">Entrar</button>
            </form>

            <div class="text-center small">
                ¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
