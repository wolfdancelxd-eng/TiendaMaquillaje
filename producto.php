<?php
$ruta_base = './';
$pagina_activa = 'inicio';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';

$id_prod = (int) ($_GET['id'] ?? 0);
$producto = null;
$variantes = [];

if ($pdo && $id_prod > 0) {
    $stmt = $pdo->prepare('
        SELECT p.*, m.nombre_marca, c.nombre_categoria
        FROM productos_maquillaje p
        LEFT JOIN marcas_maquillaje m ON p.id_marca = m.id_marca
        LEFT JOIN categorias_maquillaje c ON p.id_categoria = c.id_categoria
        WHERE p.id_producto = ?
    ');
    $stmt->execute([$id_prod]);
    $producto = $stmt->fetch();

    if ($producto) {
        $stmtVar = $pdo->prepare('SELECT id_variante, nombre_tono, precio_unitario, stock_disponible
                                  FROM variantes_productos
                                  WHERE id_producto = ?
                                  ORDER BY id_variante ASC');
        $stmtVar->execute([$id_prod]);
        $variantes = $stmtVar->fetchAll();
    }
}

$precio_inicial = !empty($variantes) ? (float) $variantes[0]['precio_unitario'] : (float) ($producto['precio_base'] ?? 0);
$stock_inicial = !empty($variantes) ? (int) $variantes[0]['stock_disponible'] : 0;
?>

<main class="container py-5">
    <?php mostrarMensaje(); ?>

    <?php if (!$producto): ?>
        <div class="text-center py-5">
            <p class="text-muted mb-3">No se encontró el producto.</p>
            <a href="index.php#vitrina-productos" class="btn btn-ver-todo">Volver al catálogo</a>
        </div>
    <?php else: ?>
        <div class="row g-5 align-items-start">
            <div class="col-12 col-md-6">
                <div class="producto-card-img-wrap" style="height: 440px;">
                    <img
                        src="<?php echo e(obtenerImagenProducto($producto['ruta_imagen'], $ruta_base)); ?>"
                        alt="<?php echo e($producto['nombre_producto']); ?>"
                        class="producto-card-img"
                    >
                </div>
            </div>

            <div class="col-12 col-md-6">
                <p class="small text-uppercase text-muted mb-1">
                    <?php echo e($producto['nombre_marca']); ?> - <?php echo e($producto['nombre_categoria']); ?>
                </p>
                <h1 class="h2 catalogo-titulo mb-2"><?php echo e($producto['nombre_producto']); ?></h1>

                <?php if (!empty($producto['acabado'])): ?>
                    <p class="small text-muted mb-2">Acabado: <?php echo e($producto['acabado']); ?></p>
                <?php endif; ?>

                <?php if (!empty($producto['descripcion'])): ?>
                    <p class="text-muted mb-3"><?php echo e($producto['descripcion']); ?></p>
                <?php endif; ?>

                <p class="h4 producto-precio mb-4" id="precioVariante">
                    S/ <?php echo number_format($precio_inicial, 2); ?>
                </p>

                <?php if (!empty($variantes)): ?>
                    <form action="mi_carrito.php" method="POST">
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="origen" value="producto">

                        <div class="mb-3">
                            <label for="selectVariante" class="form-label">Tono / Variación</label>
                            <select name="id_variante" id="selectVariante" class="form-select" onchange="cambiarTono()" required>
                                <?php foreach ($variantes as $var): ?>
                                    <option value="<?php echo (int) $var['id_variante']; ?>"
                                            data-stock="<?php echo (int) $var['stock_disponible']; ?>"
                                            data-precio="<?php echo number_format((float) $var['precio_unitario'], 2, '.', ''); ?>">
                                        <?php echo e($var['nombre_tono']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <p class="small text-muted mb-3" id="textoStock">
                            Stock disponible: <?php echo $stock_inicial; ?> unidades.
                        </p>

                        <div class="d-flex align-items-center gap-3">
                            <input type="number" name="cantidad" id="inputCantidad" value="1" min="1"
                                   max="<?php echo max(1, $stock_inicial); ?>"
                                   class="form-control" style="max-width: 90px;">

                            <?php if (!estaLogueado()): ?>
                                <a href="login.php" class="btn btn-ver-todo flex-grow-1">Inicia sesión para comprar</a>
                            <?php else: ?>
                                <button type="submit" class="btn btn-ver-todo flex-grow-1" id="btnAgregar">
                                    Agregar al carrito
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning small">Sin tonos disponibles por el momento.</div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</main>

<script>
// Actualiza precio y stock cuando el usuario cambia de tono
function cambiarTono() {
    var select = document.getElementById('selectVariante');
    var opcion = select.options[select.selectedIndex];
    var stock = parseInt(opcion.getAttribute('data-stock')) || 0;
    var precio = parseFloat(opcion.getAttribute('data-precio')) || 0;

    document.getElementById('precioVariante').textContent = 'S/ ' + precio.toFixed(2);
    document.getElementById('textoStock').textContent = stock > 0
        ? 'Stock disponible: ' + stock + ' unidades.'
        : 'Sin stock para este tono.';

    var inputCant = document.getElementById('inputCantidad');
    inputCant.max = stock > 0 ? stock : 1;

    var btn = document.getElementById('btnAgregar');
    if (btn) {
        btn.disabled = (stock <= 0);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
