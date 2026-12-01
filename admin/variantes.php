<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAdmin('../login.php');

// Procesar formulario de variantes y tonos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear' || $accion === 'actualizar') {
            $id = (int) ($_POST['id_variante'] ?? 0);
            $id_producto = (int) ($_POST['id_producto'] ?? 0);
            $codigo_sku = trim($_POST['codigo_sku'] ?? '');
            $nombre_tono = trim($_POST['nombre_tono'] ?? '');
            $codigo_color_hex = trim($_POST['codigo_color_hex'] ?? '');
            $precio_unitario = (float) ($_POST['precio_unitario'] ?? 0);
            $stock_disponible = (int) ($_POST['stock_disponible'] ?? -1);

            if ($id_producto <= 0 || $codigo_sku === '' || $nombre_tono === '' || $precio_unitario <= 0 || $stock_disponible < 0) {
                guardarMensaje('danger', 'Completa producto, SKU, tono, precio y stock válidos.');
                header('Location: variantes.php');
                exit;
            }

            $color = $codigo_color_hex !== '' ? $codigo_color_hex : null;

            if ($accion === 'crear') {
                $stmt = $pdo->prepare('INSERT INTO variantes_productos (id_producto, codigo_sku, nombre_tono, codigo_color_hex, precio_unitario, stock_disponible)
                                       VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$id_producto, $codigo_sku, $nombre_tono, $color, $precio_unitario, $stock_disponible]);
                guardarMensaje('success', 'Variante registrada correctamente.');
            } else {
                $stmt = $pdo->prepare('UPDATE variantes_productos
                                       SET id_producto = ?, codigo_sku = ?, nombre_tono = ?, codigo_color_hex = ?, precio_unitario = ?, stock_disponible = ?
                                       WHERE id_variante = ?');
                $stmt->execute([$id_producto, $codigo_sku, $nombre_tono, $color, $precio_unitario, $stock_disponible, $id]);
                guardarMensaje('success', 'Variante actualizada correctamente.');
            }
        } elseif ($accion === 'eliminar') {
            $id = (int) ($_POST['id_variante'] ?? 0);

            $checkPed = $pdo->prepare('SELECT COUNT(*) FROM detalle_pedidos WHERE id_variante = ?');
            $checkPed->execute([$id]);
            $checkCar = $pdo->prepare('SELECT COUNT(*) FROM carrito_compras WHERE id_variante = ?');
            $checkCar->execute([$id]);

            if ((int) $checkPed->fetchColumn() > 0 || (int) $checkCar->fetchColumn() > 0) {
                guardarMensaje('warning', 'No se puede eliminar porque figura en carritos o pedidos.');
            } else {
                $stmt = $pdo->prepare('DELETE FROM variantes_productos WHERE id_variante = ?');
                $stmt->execute([$id]);
                guardarMensaje('success', 'Variante eliminada correctamente.');
            }
        }
    } catch (PDOException $e) {
        guardarMensaje('danger', 'Error al procesar la variante (revisa si el SKU ya existe).');
    }

    header('Location: variantes.php');
    exit;
}

$titulo_pagina = 'Admin: Variantes | Vesper Makeup';
$ruta_base = '../';
$pagina_activa = 'variantes';
require_once __DIR__ . '/../includes/header.php';

$buscar = trim($_GET['buscar'] ?? '');
$variantes = [];
$productos = [];
$editar = null;

if ($pdo) {
    $productos = $pdo->query('SELECT id_producto, nombre_producto, precio_base FROM productos_maquillaje ORDER BY nombre_producto')->fetchAll();

    $sql = 'SELECT v.*, p.nombre_producto
            FROM variantes_productos v
            INNER JOIN productos_maquillaje p ON v.id_producto = p.id_producto';
    $params = [];

    if ($buscar !== '') {
        $sql .= ' WHERE p.nombre_producto LIKE ? OR v.nombre_tono LIKE ? OR v.codigo_sku LIKE ?';
        $params = ['%' . $buscar . '%', '%' . $buscar . '%', '%' . $buscar . '%'];
    }
    $sql .= ' ORDER BY v.id_variante DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $variantes = $stmt->fetchAll();

    if (!empty($_GET['editar'])) {
        $stmtEdit = $pdo->prepare('SELECT * FROM variantes_productos WHERE id_variante = ?');
        $stmtEdit->execute([(int) $_GET['editar']]);
        $editar = $stmtEdit->fetch() ?: null;
    }
}
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 mb-0">Variantes, Tonos y Stock</h1>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar tono, SKU o producto..." value="<?php echo e($buscar); ?>">
            <button type="submit" class="btn btn-tema btn-sm">Buscar</button>
            <?php if ($buscar !== ''): ?>
                <a href="variantes.php" class="btn btn-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php mostrarMensaje(); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header fw-semibold"><?php echo $editar ? 'Editar variante' : 'Nueva variante / tono'; ?></div>
                <div class="card-body">
                    <form action="variantes.php" method="POST">
                        <input type="hidden" name="accion" value="<?php echo $editar ? 'actualizar' : 'crear'; ?>">
                        <?php if ($editar): ?>
                            <input type="hidden" name="id_variante" value="<?php echo (int) $editar['id_variante']; ?>">
                        <?php endif; ?>

                        <div class="mb-2">
                            <label for="id_producto" class="form-label">Producto *</label>
                            <select id="id_producto" name="id_producto" class="form-select" required>
                                <option value="">Seleccione producto...</option>
                                <?php foreach ($productos as $pr): ?>
                                    <option value="<?php echo (int) $pr['id_producto']; ?>"
                                        <?php echo (isset($editar['id_producto']) && (int) $editar['id_producto'] === (int) $pr['id_producto']) ? 'selected' : ''; ?>>
                                        <?php echo e($pr['nombre_producto']); ?> (S/ <?php echo number_format((float) $pr['precio_base'], 2); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label for="codigo_sku" class="form-label">Código SKU *</label>
                            <input type="text" id="codigo_sku" name="codigo_sku" class="form-control" required maxlength="60"
                                   value="<?php echo e($editar['codigo_sku'] ?? ''); ?>">
                        </div>

                        <div class="mb-2">
                            <label for="nombre_tono" class="form-label">Nombre del tono *</label>
                            <input type="text" id="nombre_tono" name="nombre_tono" class="form-control" required maxlength="90"
                                   value="<?php echo e($editar['nombre_tono'] ?? ''); ?>">
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label for="codigo_color_hex" class="form-label">Color</label>
                                <input type="color" id="codigo_color_hex" name="codigo_color_hex" class="form-control form-control-color w-100"
                                       value="<?php echo e($editar['codigo_color_hex'] ?? '#b56576'); ?>">
                            </div>
                            <div class="col-4">
                                <label for="precio_unitario" class="form-label">Precio *</label>
                                <input type="number" id="precio_unitario" name="precio_unitario" class="form-control" step="0.01" min="0.01" required
                                       value="<?php echo e($editar['precio_unitario'] ?? ''); ?>">
                            </div>
                            <div class="col-4">
                                <label for="stock_disponible" class="form-label">Stock *</label>
                                <input type="number" id="stock_disponible" name="stock_disponible" class="form-control" min="0" required
                                       value="<?php echo e($editar['stock_disponible'] ?? '0'); ?>">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-tema btn-sm"><?php echo $editar ? 'Guardar' : 'Registrar'; ?></button>
                            <?php if ($editar): ?>
                                <a href="variantes.php" class="btn btn-secondary btn-sm">Cancelar</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Producto</th>
                                <th>Tono</th>
                                <th>Color</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($variantes)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Sin variantes para mostrar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($variantes as $var): ?>
                                    <tr>
                                        <td><small class="text-muted"><?php echo e($var['codigo_sku']); ?></small></td>
                                        <td><?php echo e($var['nombre_producto']); ?></td>
                                        <td><?php echo e($var['nombre_tono']); ?></td>
                                        <td>
                                            <?php if (!empty($var['codigo_color_hex'])): ?>
                                                <span class="muestra-color" style="background-color: <?php echo e($var['codigo_color_hex']); ?>;"></span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>S/ <?php echo number_format((float) $var['precio_unitario'], 2); ?></td>
                                        <td><?php echo (int) $var['stock_disponible']; ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="variantes.php?editar=<?php echo (int) $var['id_variante']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                            <form action="variantes.php" method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar esta variante?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id_variante" value="<?php echo (int) $var['id_variante']; ?>">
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
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
