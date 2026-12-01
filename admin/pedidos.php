<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAdmin('../login.php');

$estados_lista = ['pendiente', 'pagado', 'preparando', 'enviado', 'entregado', 'cancelado'];

// Procesar actualización de estado o eliminación de pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'actualizar_estado') {
            $id = (int) ($_POST['id_pedido'] ?? 0);
            $estado = trim($_POST['estado_pedido'] ?? 'pendiente');

            if ($id > 0 && in_array($estado, $estados_lista, true)) {
                $stmt = $pdo->prepare('UPDATE pedidos SET estado_pedido = ? WHERE id_pedido = ?');
                $stmt->execute([$estado, $id]);
                guardarMensaje('success', 'Estado del pedido actualizado.');
            }
        } elseif ($accion === 'eliminar') {
            $id = (int) ($_POST['id_pedido'] ?? 0);

            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM detalle_pedidos WHERE id_pedido = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM pedidos WHERE id_pedido = ?')->execute([$id]);
            $pdo->commit();

            guardarMensaje('success', 'Pedido eliminado correctamente.');
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        guardarMensaje('danger', 'Error al procesar el pedido.');
    }

    header('Location: pedidos.php');
    exit;
}

$titulo_pagina = 'Admin: Pedidos | Vesper Makeup';
$ruta_base = '../';
$pagina_activa = 'pedidos';
require_once __DIR__ . '/../includes/header.php';

$estado_filtro = trim($_GET['estado'] ?? '');
$ver_id = (int) ($_GET['ver'] ?? 0);
$pedidos = [];
$pedido_actual = null;
$detalles = [];

if ($pdo) {
    $sql = 'SELECT pe.*, us.nombre_completo AS cliente_nombre
            FROM pedidos pe
            INNER JOIN usuarios us ON pe.id_usuario = us.id_usuario';
    $params = [];

    if ($estado_filtro !== '') {
        $sql .= ' WHERE pe.estado_pedido = ?';
        $params[] = $estado_filtro;
    }
    $sql .= ' ORDER BY pe.id_pedido DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll();

    if ($ver_id > 0) {
        $stmtPed = $pdo->prepare('SELECT pe.*, us.nombre_completo AS cliente_nombre
                                  FROM pedidos pe
                                  INNER JOIN usuarios us ON pe.id_usuario = us.id_usuario
                                  WHERE pe.id_pedido = ?');
        $stmtPed->execute([$ver_id]);
        $pedido_actual = $stmtPed->fetch() ?: null;

        if ($pedido_actual) {
            $stmtDet = $pdo->prepare('SELECT dp.cantidad, dp.precio_cobrado, pr.nombre_producto, va.nombre_tono
                                      FROM detalle_pedidos dp
                                      INNER JOIN variantes_productos va ON dp.id_variante = va.id_variante
                                      INNER JOIN productos_maquillaje pr ON va.id_producto = pr.id_producto
                                      WHERE dp.id_pedido = ?');
            $stmtDet->execute([$ver_id]);
            $detalles = $stmtDet->fetchAll();
        }
    }
}
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 mb-0">Gestión de Pedidos</h1>
        <form method="GET" class="d-flex gap-2">
            <select name="estado" class="form-select form-select-sm">
                <option value="">Todos los estados</option>
                <?php foreach ($estados_lista as $est): ?>
                    <option value="<?php echo e($est); ?>" <?php echo $estado_filtro === $est ? 'selected' : ''; ?>>
                        <?php echo ucfirst(e($est)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-tema btn-sm">Filtrar</button>
            <?php if ($estado_filtro !== ''): ?>
                <a href="pedidos.php" class="btn btn-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php mostrarMensaje(); ?>

    <?php if ($pedido_actual): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Detalle del Pedido #<?php echo (int) $pedido_actual['id_pedido']; ?></strong>
                <a href="pedidos.php" class="btn btn-secondary btn-sm">Cerrar</a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Cliente:</strong> <?php echo e($pedido_actual['cliente_nombre']); ?></p>
                        <p class="mb-1"><strong>Dirección:</strong> <?php echo e($pedido_actual['direccion_entrega']); ?></p>
                        <p class="mb-0"><strong>Pago:</strong> <?php echo ucfirst(str_replace('_', ' ', e($pedido_actual['metodo_pago']))); ?></p>
                    </div>
                    <div class="col-md-6">
                        <form action="pedidos.php" method="POST" class="d-flex align-items-end gap-2">
                            <input type="hidden" name="accion" value="actualizar_estado">
                            <input type="hidden" name="id_pedido" value="<?php echo (int) $pedido_actual['id_pedido']; ?>">
                            <div>
                                <label for="estado_pedido" class="form-label mb-1"><strong>Estado del pedido</strong></label>
                                <select id="estado_pedido" name="estado_pedido" class="form-select form-select-sm">
                                    <?php foreach ($estados_lista as $est): ?>
                                        <option value="<?php echo e($est); ?>" <?php echo $pedido_actual['estado_pedido'] === $est ? 'selected' : ''; ?>>
                                            <?php echo ucfirst(e($est)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-tema btn-sm">Guardar estado</button>
                        </form>
                    </div>
                </div>

                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Tono</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $det): ?>
                            <tr>
                                <td><?php echo e($det['nombre_producto']); ?></td>
                                <td><?php echo e($det['nombre_tono']); ?></td>
                                <td><?php echo (int) $det['cantidad']; ?></td>
                                <td>S/ <?php echo number_format((float) $det['precio_cobrado'], 2); ?></td>
                                <td>S/ <?php echo number_format((int) $det['cantidad'] * (float) $det['precio_cobrado'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Método</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pedidos)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Aún no hay pedidos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pedidos as $ped): ?>
                            <tr>
                                <td>#<?php echo (int) $ped['id_pedido']; ?></td>
                                <td><?php echo e($ped['cliente_nombre']); ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', e($ped['metodo_pago']))); ?></td>
                                <td class="fw-semibold">S/ <?php echo number_format((float) $ped['total_pagar'], 2); ?></td>
                                <td><span class="badge bg-secondary"><?php echo ucfirst(e($ped['estado_pedido'])); ?></span></td>
                                <td><small><?php echo e($ped['fecha_pedido']); ?></small></td>
                                <td class="text-end text-nowrap">
                                    <a href="pedidos.php?ver=<?php echo (int) $ped['id_pedido']; ?>" class="btn btn-primary btn-sm">Ver / Estado</a>
                                    <form action="pedidos.php" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este pedido y su detalle?');">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id_pedido" value="<?php echo (int) $ped['id_pedido']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
