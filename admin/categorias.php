<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAdmin('../login.php');

// Procesar formulario de categorías
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear' || $accion === 'actualizar') {
            $id = (int) ($_POST['id_categoria'] ?? 0);
            $nombre = trim($_POST['nombre_categoria'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');

            if ($nombre === '') {
                guardarMensaje('danger', 'El nombre de la categoría es obligatorio.');
                header('Location: categorias.php');
                exit;
            }

            if ($accion === 'crear') {
                $stmt = $pdo->prepare('INSERT INTO categorias_maquillaje (nombre_categoria, descripcion) VALUES (?, ?)');
                $stmt->execute([$nombre, $descripcion]);
                guardarMensaje('success', 'Categoría registrada correctamente.');
            } else {
                $stmt = $pdo->prepare('UPDATE categorias_maquillaje SET nombre_categoria = ?, descripcion = ? WHERE id_categoria = ?');
                $stmt->execute([$nombre, $descripcion, $id]);
                guardarMensaje('success', 'Categoría actualizada correctamente.');
            }
        } elseif ($accion === 'eliminar') {
            $id = (int) ($_POST['id_categoria'] ?? 0);

            $check = $pdo->prepare('SELECT COUNT(*) FROM productos_maquillaje WHERE id_categoria = ?');
            $check->execute([$id]);
            if ((int) $check->fetchColumn() > 0) {
                guardarMensaje('warning', 'No se puede eliminar porque tiene productos asociados.');
            } else {
                $stmt = $pdo->prepare('DELETE FROM categorias_maquillaje WHERE id_categoria = ?');
                $stmt->execute([$id]);
                guardarMensaje('success', 'Categoría eliminada correctamente.');
            }
        }
    } catch (PDOException $e) {
        guardarMensaje('danger', 'Error al procesar la categoría.');
    }

    header('Location: categorias.php');
    exit;
}

$titulo_pagina = 'Admin: Categorías | Vesper Makeup';
$ruta_base = '../';
$pagina_activa = 'categorias';
require_once __DIR__ . '/../includes/header.php';

$buscar = trim($_GET['buscar'] ?? '');
$categorias = [];
$editar = null;

if ($pdo) {
    if ($buscar !== '') {
        $stmt = $pdo->prepare('SELECT id_categoria, nombre_categoria, descripcion FROM categorias_maquillaje WHERE nombre_categoria LIKE ? ORDER BY id_categoria DESC');
        $stmt->execute(['%' . $buscar . '%']);
    } else {
        $stmt = $pdo->query('SELECT id_categoria, nombre_categoria, descripcion FROM categorias_maquillaje ORDER BY id_categoria DESC');
    }
    $categorias = $stmt->fetchAll();

    if (!empty($_GET['editar'])) {
        $stmtEdit = $pdo->prepare('SELECT id_categoria, nombre_categoria, descripcion FROM categorias_maquillaje WHERE id_categoria = ?');
        $stmtEdit->execute([(int) $_GET['editar']]);
        $editar = $stmtEdit->fetch() ?: null;
    }
}
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 mb-0">Categorías de Maquillaje</h1>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar categoría..." value="<?php echo e($buscar); ?>">
            <button type="submit" class="btn btn-tema btn-sm">Buscar</button>
            <?php if ($buscar !== ''): ?>
                <a href="categorias.php" class="btn btn-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php mostrarMensaje(); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header fw-semibold"><?php echo $editar ? 'Editar categoría' : 'Nueva categoría'; ?></div>
                <div class="card-body">
                    <form action="categorias.php" method="POST">
                        <input type="hidden" name="accion" value="<?php echo $editar ? 'actualizar' : 'crear'; ?>">
                        <?php if ($editar): ?>
                            <input type="hidden" name="id_categoria" value="<?php echo (int) $editar['id_categoria']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nombre_categoria" class="form-label">Nombre de categoría *</label>
                            <input type="text" id="nombre_categoria" name="nombre_categoria" class="form-control" required maxlength="80"
                                   value="<?php echo e($editar['nombre_categoria'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="3" maxlength="220"><?php echo e($editar['descripcion'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-tema btn-sm"><?php echo $editar ? 'Guardar' : 'Registrar'; ?></button>
                            <?php if ($editar): ?>
                                <a href="categorias.php" class="btn btn-secondary btn-sm">Cancelar</a>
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
                                <th>ID</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categorias)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Sin categorías para mostrar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($categorias as $cat): ?>
                                    <tr>
                                        <td><?php echo (int) $cat['id_categoria']; ?></td>
                                        <td><?php echo e($cat['nombre_categoria']); ?></td>
                                        <td><?php echo e($cat['descripcion']); ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="categorias.php?editar=<?php echo (int) $cat['id_categoria']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                            <form action="categorias.php" method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar esta categoría?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id_categoria" value="<?php echo (int) $cat['id_categoria']; ?>">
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
