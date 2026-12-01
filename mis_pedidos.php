<?php
$titulo_pagina = 'Mis Pedidos | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'mis_pedidos';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/funciones.php';
requerirLogin('login.php');

require_once __DIR__ . '/includes/header.php';

$pedidos = [];
if ($pdo) {
    $stmt = $pdo->prepare('SELECT id_pedido, direccion_entrega, metodo_pago, total_pagar, estado_pedido, fecha_pedido
                           FROM pedidos
                           WHERE id_usuario = ?
                           ORDER BY id_pedido DESC');
    $stmt->execute([(int) $_SESSION['id_usuario']]);
    $pedidos = $stmt->fetchAll();
}
?>

<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Mis Pedidos</h1>
        <a href="index.php#vitrina-productos" class="btn btn-tema btn-sm">Seguir comprando</a>
    </div>

    <?php mostrarMensaje(); ?>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pedido</th>
                        <th>Dirección</th>
                        <th>Método</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pedidos)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Aún no has realizado pedidos.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pedidos as $ped): ?>
                            <tr>
                                <td>#<?php echo (int) $ped['id_pedido']; ?></td>
                                <td><?php echo e($ped['direccion_entrega']); ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', e($ped['metodo_pago']))); ?></td>
                                <td class="fw-semibold">S/ <?php echo number_format((float) $ped['total_pagar'], 2); ?></td>
                                <td><span class="badge bg-secondary"><?php echo ucfirst(e($ped['estado_pedido'])); ?></span></td>
                                <td><?php echo e($ped['fecha_pedido']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
