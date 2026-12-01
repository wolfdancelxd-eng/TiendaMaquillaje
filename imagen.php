<?php
require_once __DIR__ . '/config/conexion.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0 && $pdo) {
    $stmt = $pdo->prepare('SELECT imagen_blob, imagen_tipo FROM productos_maquillaje WHERE id_producto = ? LIMIT 1');
    $stmt->execute([$id]);
    $fila = $stmt->fetch();

    if ($fila && !empty($fila['imagen_blob'])) {
        header('Content-Type: ' . ($fila['imagen_tipo'] ?: 'image/jpeg'));
        header('Cache-Control: public, max-age=86400');
        echo $fila['imagen_blob'];
        exit;
    }
}

header('Location: assets/img/producto-placeholder.svg');
exit;