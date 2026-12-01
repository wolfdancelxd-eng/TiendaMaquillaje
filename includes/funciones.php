<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpia texto antes de imprimirlo en HTML
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Guarda un mensaje en sesión para mostrarlo después de redirigir
function guardarMensaje($tipo, $texto)
{
    $_SESSION['mensaje'] = [
        'tipo' => $tipo,
        'texto' => $texto
    ];
}

// Muestra el mensaje guardado en sesión
function mostrarMensaje()
{
    if (empty($_SESSION['mensaje'])) {
        return;
    }

    $tipo = e($_SESSION['mensaje']['tipo']);
    $texto = e($_SESSION['mensaje']['texto']);
    unset($_SESSION['mensaje']);

    echo '<div class="alert alert-' . $tipo . ' alert-dismissible fade show">';
    echo $texto;
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    echo '</div>';
}

function estaLogueado()
{
    return !empty($_SESSION['id_usuario']);
}

function esAdmin()
{
    return isset($_SESSION['rol_usuario']) && $_SESSION['rol_usuario'] === 'administrador';
}

function requerirLogin($rutaLogin = 'login.php')
{
    if (!estaLogueado()) {
        guardarMensaje('warning', 'Inicia sesión para continuar.');
        header('Location: ' . $rutaLogin);
        exit;
    }
}

function requerirAdmin($rutaLogin = '../login.php')
{
    if (!estaLogueado()) {
        guardarMensaje('warning', 'Debes iniciar sesión como administrador.');
        header('Location: ' . $rutaLogin);
        exit;
    }

    if (!esAdmin()) {
        guardarMensaje('danger', 'No tienes permiso para entrar aquí.');
        header('Location: ../index.php');
        exit;
    }
}

// Devuelve la imagen desde TiDB (imagen.php?id=...), el archivo local en assets/img/, o el placeholder
function obtenerImagenProducto($rutaImagen, $rutaBase)
{
    $ruta = trim((string)$rutaImagen);

    if ($ruta !== '' && str_starts_with($ruta, 'db:')) {
        $id = (int) substr($ruta, 3);
        return $rutaBase . 'imagen.php?id=' . $id;
    }

    $archivo = basename($ruta);
    if ($archivo !== '' && file_exists(__DIR__ . '/../assets/img/' . $archivo)) {
        return $rutaBase . 'assets/img/' . $archivo;
    }

    return $rutaBase . 'assets/img/producto-placeholder.svg';
}
