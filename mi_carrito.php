<?php
$titulo_pagina = 'Mi Carrito | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'mi_carrito';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/funciones.php';
requerirLogin('login.php');

$id_usuario = (int) $_SESSION['id_usuario'];

// Procesar acciones del carrito y confirmación de pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $id_variante = (int) ($_POST['id_variante'] ?? 0);
        $cantidad = (int) ($_POST['cantidad'] ?? 1);
        $destino = ($_POST['origen'] ?? '') === 'inicio' ? 'index.php#vitrina-productos' : 'mi_carrito.php';

        if ($id_variante > 0 && $cantidad > 0) {
            $stmt = $pdo->prepare('INSERT INTO carrito_compras (id_usuario, id_variante, cantidad)
                                   VALUES (?, ?, ?)
                                   ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)');
            $stmt->execute([$id_usuario, $id_variante, $cantidad]);
            guardarMensaje('success', 'Producto añadido al carrito.');
        } else {
            guardarMensaje('danger', 'No se pudo agregar el producto.');
        }

        header('Location: ' . $destino);
        exit;
    }

    if ($accion === 'actualizar') {
        $id_carrito = (int) ($_POST['id_carrito'] ?? 0);
        $cantidad = (int) ($_POST['cantidad'] ?? 1);

        if ($id_carrito > 0 && $cantidad > 0) {
            $stmt = $pdo->prepare('UPDATE carrito_compras SET cantidad = ? WHERE id_carrito = ? AND id_usuario = ?');
            $stmt->execute([$cantidad, $id_carrito, $id_usuario]);
            guardarMensaje('success', 'Cantidad actualizada.');
        }

        header('Location: mi_carrito.php');
        exit;
    }

    if ($accion === 'eliminar') {
        $id_carrito = (int) ($_POST['id_carrito'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM carrito_compras WHERE id_carrito = ? AND id_usuario = ?');
        $stmt->execute([$id_carrito, $id_usuario]);
        guardarMensaje('success', 'Producto quitado del carrito.');

        header('Location: mi_carrito.php');
        exit;
    }

    if ($accion === 'confirmar_pedido') {
        $direccion = trim($_POST['direccion_entrega'] ?? '');
        $metodo_pago = trim($_POST['metodo_pago'] ?? 'yape');

        if ($direccion === '') {
            guardarMensaje('danger', 'Ingresa una dirección de entrega.');
            header('Location: mi_carrito.php');
            exit;
        }

        try {
            $pdo->beginTransaction();

            $stmtItems = $pdo->prepare('SELECT ca.id_variante, ca.cantidad, va.precio_unitario
                                        FROM carrito_compras ca
                                        INNER JOIN variantes_productos va ON ca.id_variante = va.id_variante
                                        WHERE ca.id_usuario = ?');
            $stmtItems->execute([$id_usuario]);
            $itemsCompra = $stmtItems->fetchAll();

            if (empty($itemsCompra)) {
                $pdo->rollBack();
                guardarMensaje('warning', 'Tu carrito está vacío.');
                header('Location: mi_carrito.php');
                exit;
            }

            $subtotal = 0;
            foreach ($itemsCompra as $it) {
                $subtotal += (int) $it['cantidad'] * (float) $it['precio_unitario'];
            }
            $costo_envio = $subtotal >= 200 ? 0.00 : 10.00;
            $total_pagar = $subtotal + $costo_envio;

            $stmtPedido = $pdo->prepare('INSERT INTO pedidos (id_usuario, direccion_entrega, metodo_pago, subtotal, costo_envio, total_pagar, estado_pedido)
                                         VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmtPedido->execute([$id_usuario, $direccion, $metodo_pago, $subtotal, $costo_envio, $total_pagar, 'pendiente']);
            $id_pedido = (int) $pdo->lastInsertId();

            $stmtDetalle = $pdo->prepare('INSERT INTO detalle_pedidos (id_pedido, id_variante, cantidad, precio_cobrado)
                                          VALUES (?, ?, ?, ?)');
            foreach ($itemsCompra as $it) {
                $stmtDetalle->execute([$id_pedido, (int) $it['id_variante'], (int) $it['cantidad'], (float) $it['precio_unitario']]);
            }

            $stmtVaciar = $pdo->prepare('DELETE FROM carrito_compras WHERE id_usuario = ?');
            $stmtVaciar->execute([$id_usuario]);

            $pdo->commit();
            guardarMensaje('success', "Pedido #$id_pedido confirmado correctamente.");
            header('Location: mis_pedidos.php');
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            guardarMensaje('danger', 'Error al registrar tu pedido.');
            header('Location: mi_carrito.php');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';

$items = [];
$total = 0.0;
$direccion_usuario = '';

if ($pdo) {
    $stmtDir = $pdo->prepare('SELECT direccion_envio FROM usuarios WHERE id_usuario = ?');
    $stmtDir->execute([$id_usuario]);
    $direccion_usuario = (string) ($stmtDir->fetchColumn() ?: '');

    $stmt = $pdo->prepare('SELECT ca.id_carrito, ca.cantidad,
                                  pr.nombre_producto, va.nombre_tono, va.precio_unitario
                           FROM carrito_compras ca
                           INNER JOIN variantes_productos va ON ca.id_variante = va.id_variante
                           INNER JOIN productos_maquillaje pr ON va.id_producto = pr.id_producto
                           WHERE ca.id_usuario = ?
                           ORDER BY ca.id_carrito DESC');
    $stmt->execute([$id_usuario]);
    $items = $stmt->fetchAll();

    foreach ($items as $it) {
        $total += (int) $it['cantidad'] * (float) $it['precio_unitario'];
    }
}
?>

<main class="container py-4">
    <h1 class="h3 mb-3">Mi Carrito de Compras</h1>
    <?php mostrarMensaje(); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th>Tono</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th class="text-end">Quitar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Tu carrito está vacío. <a href="index.php#vitrina-productos">Ver productos</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($items as $it): ?>
                                    <?php $sub = (int) $it['cantidad'] * (float) $it['precio_unitario']; ?>
                                    <tr>
                                        <td><?php echo e($it['nombre_producto']); ?></td>
                                        <td><?php echo e($it['nombre_tono']); ?></td>
                                        <td>S/ <?php echo number_format((float) $it['precio_unitario'], 2); ?></td>
                                        <td>
                                            <form action="mi_carrito.php" method="POST" class="d-flex gap-1" style="max-width: 120px;">
                                                <input type="hidden" name="accion" value="actualizar">
                                                <input type="hidden" name="id_carrito" value="<?php echo (int) $it['id_carrito']; ?>">
                                                <input type="number" name="cantidad" min="1" class="form-control form-control-sm" value="<?php echo (int) $it['cantidad']; ?>">
                                                <button type="submit" class="btn btn-primary btn-sm">OK</button>
                                            </form>
                                        </td>
                                        <td class="fw-semibold">S/ <?php echo number_format($sub, 2); ?></td>
                                        <td class="text-end">
                                            <form action="mi_carrito.php" method="POST"
                                                  onsubmit="return confirm('¿Quitar este producto del carrito?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id_carrito" value="<?php echo (int) $it['id_carrito']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header fw-semibold">Confirmar Pedido</div>
                <div class="card-body">
                    <p class="d-flex justify-content-between mb-2">
                        <span>Subtotal productos:</span>
                        <strong>S/ <?php echo number_format($total, 2); ?></strong>
                    </p>
                    <p class="d-flex justify-content-between mb-3 small text-muted">
                        <span>Envío (gratis desde S/ 200):</span>
                        <span><?php echo ($total >= 200 || $total == 0) ? 'S/ 0.00' : 'S/ 10.00'; ?></span>
                    </p>

                    <form action="mi_carrito.php" method="POST">
                        <input type="hidden" name="accion" value="confirmar_pedido">

                        <div class="mb-2">
                            <label for="direccion_entrega" class="form-label">Dirección de entrega *</label>
                            <input type="text" id="direccion_entrega" name="direccion_entrega" class="form-control" required maxlength="220"
                                   value="<?php echo e($direccion_usuario); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de pago *</label>
                            <select id="metodo_pago" name="metodo_pago" class="form-select" required>
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="efectivo_contraentrega">Efectivo contraentrega</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-tema w-100" <?php echo empty($items) ? 'disabled' : ''; ?>>
                            Confirmar pedido
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
