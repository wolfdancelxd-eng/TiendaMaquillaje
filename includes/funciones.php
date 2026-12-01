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

// Devuelve la URL externa (Cloudinary), la imagen local si existe, o el placeholder por defecto
function obtenerImagenProducto($rutaImagen, $rutaBase)
{
    $ruta = trim((string)$rutaImagen);

    if ($ruta !== '' && preg_match('#^https?://#i', $ruta)) {
        return $ruta;
    }

    $archivo = basename($ruta);
    if ($archivo !== '' && file_exists(__DIR__ . '/../assets/img/' . $archivo)) {
        return $rutaBase . 'assets/img/' . $archivo;
    }

    return $rutaBase . 'assets/img/producto-placeholder.svg';
}

// Sube una imagen a Cloudinary mediante cURL nativo y devuelve su secure_url
function subirImagenCloudinary($archivoTmp)
{
    $cloudName = getenv('CLOUDINARY_CLOUD_NAME') ?: ($_ENV['CLOUDINARY_CLOUD_NAME'] ?? '');
    $apiKey    = getenv('CLOUDINARY_API_KEY') ?: ($_ENV['CLOUDINARY_API_KEY'] ?? '');
    $apiSecret = getenv('CLOUDINARY_API_SECRET') ?: ($_ENV['CLOUDINARY_API_SECRET'] ?? '');

    if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
        return null;
    }

    $timestamp = time();
    $folder    = 'vesper_makeup';
    $firma     = sha1("folder={$folder}&timestamp={$timestamp}{$apiSecret}");

    $ch = curl_init("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload");
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => [
            'file'      => new CURLFile($archivoTmp),
            'api_key'   => $apiKey,
            'timestamp' => $timestamp,
            'folder'    => $folder,
            'signature' => $firma,
        ],
    ]);

    $respuesta = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$respuesta) {
        return null;
    }

    $datos = json_decode($respuesta, true);
    return $datos['secure_url'] ?? null;
}
