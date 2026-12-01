<?php
$titulo_pagina = 'Registro | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'registro';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/funciones.php';

if (estaLogueado()) {
    header('Location: index.php');
    exit;
}

// Guardar nuevo usuario cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        guardarMensaje('danger', 'No hay conexión con la base de datos.');
        header('Location: registro.php');
        exit;
    }

    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo_electronico'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $telefono = trim($_POST['telefono'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $direccion = trim($_POST['direccion_envio'] ?? '');

    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($contrasena) < 6) {
        guardarMensaje('danger', 'Completa tu nombre, un correo válido y una contraseña de mínimo 6 caracteres.');
        header('Location: registro.php');
        exit;
    }

    try {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (nombre_completo, correo_electronico, contrasena_hash, telefono, direccion_envio, ciudad, rol_usuario)
                               VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $correo, $hash, $telefono, $direccion, $ciudad, 'cliente']);

        guardarMensaje('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        guardarMensaje('danger', 'No se pudo registrar (es posible que ese correo ya exista).');
        header('Location: registro.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="container py-5">
    <div class="card auth-card mx-auto shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4 text-center mb-3">Registro de Usuario</h1>
            <p class="small text-muted text-center mb-4">
                Crea tu cuenta para guardar tu carrito y hacer pedidos.
            </p>

            <?php mostrarMensaje(); ?>

            <form action="registro.php" method="POST">
                <div class="mb-2">
                    <label for="nombre_completo" class="form-label">Nombre completo *</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" class="form-control" required maxlength="120">
                </div>

                <div class="mb-2">
                    <label for="correo_electronico" class="form-label">Correo electrónico *</label>
                    <input type="email" id="correo_electronico" name="correo_electronico" class="form-control" required maxlength="120">
                </div>

                <div class="mb-2">
                    <label for="contrasena" class="form-label">Contraseña (mínimo 6 caracteres) *</label>
                    <input type="password" id="contrasena" name="contrasena" class="form-control" required minlength="6">
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control" maxlength="25">
                    </div>
                    <div class="col-6">
                        <label for="ciudad" class="form-label">Ciudad</label>
                        <input type="text" id="ciudad" name="ciudad" class="form-control" maxlength="80">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="direccion_envio" class="form-label">Dirección de envío</label>
                    <input type="text" id="direccion_envio" name="direccion_envio" class="form-control" maxlength="220">
                </div>

                <button type="submit" class="btn btn-tema w-100 mb-3">Crear mi cuenta</button>
            </form>

            <div class="text-center small">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
