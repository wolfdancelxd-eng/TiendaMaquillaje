<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAdmin('../login.php');

// Procesar formulario de marcas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear' || $accion === 'actualizar') {
            $id = (int) ($_POST['id_marca'] ?? 0);
            $nombre = trim($_POST['nombre_marca'] ?? '');
            $pais = trim($_POST['pais_origen'] ?? '');

            if ($nombre === '') {
                guardarMensaje('danger', 'El nombre de la marca es obligatorio.');
                header('Location: marcas.php');
                exit;
            }

            if ($accion === 'crear') {
                $stmt = $pdo->prepare('INSERT INTO marcas_maquillaje (nombre_marca, pais_origen) VALUES (?, ?)');
                $stmt->execute([$nombre, $pais]);
                guardarMensaje('success', 'Marca registrada correctamente.');
            } else {
                $stmt = $pdo->prepare('UPDATE marcas_maquillaje SET nombre_marca = ?, pais_origen = ? WHERE id_marca = ?');
                $stmt->execute([$nombre, $pais, $id]);
                guardarMensaje('success', 'Marca actualizada correctamente.');
            }
        } elseif ($accion === 'eliminar') {
            $id = (int) ($_POST['id_marca'] ?? 0);

            $check = $pdo->prepare('SELECT COUNT(*) FROM productos_maquillaje WHERE id_marca = ?');
            $check->execute([$id]);
            if ((int) $check->fetchColumn() > 0) {
                guardarMensaje('warning', 'No se puede eliminar la marca porque tiene productos asociados.');
            } else {
                $stmt = $pdo->prepare('DELETE FROM marcas_maquillaje WHERE id_marca = ?');
                $stmt->execute([$id]);
                guardarMensaje('success', 'Marca eliminada correctamente.');
            }
        }
    } catch (PDOException $e) {
        guardarMensaje('danger', 'Error al procesar la marca.');
    }

    header('Location: marcas.php');
    exit;
}

$titulo_pagina = 'Admin: Marcas | Vesper Makeup';
$ruta_base = '../';
$pagina_activa = 'marcas';
require_once __DIR__ . '/../includes/header.php';

$buscar = trim($_GET['buscar'] ?? '');
$marcas = [];
$editar = null;

if ($pdo) {
    if ($buscar !== '') {
        $stmt = $pdo->prepare('SELECT id_marca, nombre_marca, pais_origen FROM marcas_maquillaje WHERE nombre_marca LIKE ? OR pais_origen LIKE ? ORDER BY id_marca DESC');
        $stmt->execute(['%' . $buscar . '%', '%' . $buscar . '%']);
    } else {
        $stmt = $pdo->query('SELECT id_marca, nombre_marca, pais_origen FROM marcas_maquillaje ORDER BY id_marca DESC');
    }
    $marcas = $stmt->fetchAll();

    if (!empty($_GET['editar'])) {
        $stmtEdit = $pdo->prepare('SELECT id_marca, nombre_marca, pais_origen FROM marcas_maquillaje WHERE id_marca = ?');
        $stmtEdit->execute([(int) $_GET['editar']]);
        $editar = $stmtEdit->fetch() ?: null;
    }
}
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 mb-0">Marcas de Maquillaje</h1>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar marca o país..." value="<?php echo e($buscar); ?>">
            <button type="submit" class="btn btn-tema btn-sm">Buscar</button>
            <?php if ($buscar !== ''): ?>
                <a href="marcas.php" class="btn btn-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php mostrarMensaje(); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header fw-semibold"><?php echo $editar ? 'Editar marca' : 'Nueva marca'; ?></div>
                <div class="card-body">
                    <form action="marcas.php" method="POST">
                        <input type="hidden" name="accion" value="<?php echo $editar ? 'actualizar' : 'crear'; ?>">
                        <?php if ($editar): ?>
                            <input type="hidden" name="id_marca" value="<?php echo (int) $editar['id_marca']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nombre_marca" class="form-label">Nombre de la marca *</label>
                            <input type="text" id="nombre_marca" name="nombre_marca" class="form-control" required maxlength="90"
                                   value="<?php echo e($editar['nombre_marca'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="pais_origen" class="form-label">País de origen</label>
                            <input type="text" id="pais_origen" name="pais_origen" class="form-control" maxlength="60"
                                   value="<?php echo e($editar['pais_origen'] ?? ''); ?>">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-tema btn-sm"><?php echo $editar ? 'Guardar' : 'Registrar'; ?></button>
                            <?php if ($editar): ?>
                                <a href="marcas.php" class="btn btn-secondary btn-sm">Cancelar</a>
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
                                <th>Marca</th>
                                <th>País de origen</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($marcas)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Sin marcas para mostrar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($marcas as $mar): ?>
                                    <tr>
                                        <td><?php echo (int) $mar['id_marca']; ?></td>
                                        <td><?php echo e($mar['nombre_marca']); ?></td>
                                        <td><?php echo e($mar['pais_origen']); ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="marcas.php?editar=<?php echo (int) $mar['id_marca']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                            <form action="marcas.php" method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar esta marca?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id_marca" value="<?php echo (int) $mar['id_marca']; ?>">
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
