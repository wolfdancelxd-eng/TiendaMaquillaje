<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/funciones.php';
requerirAdmin('../login.php');

// Procesar formulario de crear, actualizar o eliminar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear' || $accion === 'actualizar') {
            $id = (int) ($_POST['id_producto'] ?? 0);
            $nombre = trim($_POST['nombre_producto'] ?? '');
            $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
            $id_marca = (int) ($_POST['id_marca'] ?? 0);
            $precio_base = (float) ($_POST['precio_base'] ?? 0);
            $acabado = trim($_POST['acabado'] ?? '');
            $ruta_imagen = trim($_POST['ruta_imagen'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $esta_activo = isset($_POST['esta_activo']) ? 1 : 0;

            if ($nombre === '' || $id_categoria <= 0 || $id_marca <= 0 || $precio_base <= 0) {
                guardarMensaje('danger', 'Completa nombre, categoría, marca y precio válido.');
                header('Location: productos.php');
                exit;
            }

            $imagen_blob = null;
            $imagen_tipo = null;
            $tiene_nueva_imagen = false;

            if (!empty($_FILES['archivo_imagen']['tmp_name']) && $_FILES['archivo_imagen']['error'] === UPLOAD_ERR_OK) {
                $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $mime = mime_content_type($_FILES['archivo_imagen']['tmp_name']);

                if (!in_array($mime, $tiposPermitidos, true)) {
                    guardarMensaje('danger', 'Formato no válido. Sube una imagen JPG, PNG o WEBP.');
                    header('Location: productos.php');
                    exit;
                }

                if ($_FILES['archivo_imagen']['size'] > 2 * 1024 * 1024) {
                    guardarMensaje('danger', 'La imagen supera el máximo de 2 MB.');
                    header('Location: productos.php');
                    exit;
                }

                $imagen_blob = file_get_contents($_FILES['archivo_imagen']['tmp_name']);
                $imagen_tipo = $mime;
                $tiene_nueva_imagen = true;
            }

            if ($accion === 'crear') {
                $stmt = $pdo->prepare('INSERT INTO productos_maquillaje (id_categoria, id_marca, nombre_producto, descripcion, acabado, precio_base, ruta_imagen, imagen_blob, imagen_tipo, esta_activo)
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$id_categoria, $id_marca, $nombre, $descripcion, $acabado, $precio_base, $ruta_imagen, $imagen_blob, $imagen_tipo, $esta_activo]);

                if ($tiene_nueva_imagen) {
                    $nuevoId = (int) $pdo->lastInsertId();
                    $upd = $pdo->prepare('UPDATE productos_maquillaje SET ruta_imagen = ? WHERE id_producto = ?');
                    $upd->execute(['db:' . $nuevoId, $nuevoId]);
                }

                guardarMensaje('success', 'Producto registrado correctamente.');
            } else {
                if ($tiene_nueva_imagen) {
                    $ruta_imagen = 'db:' . $id;
                    $stmt = $pdo->prepare('UPDATE productos_maquillaje
                                           SET id_categoria = ?, id_marca = ?, nombre_producto = ?, descripcion = ?, acabado = ?, precio_base = ?, ruta_imagen = ?, imagen_blob = ?, imagen_tipo = ?, esta_activo = ?
                                           WHERE id_producto = ?');
                    $stmt->execute([$id_categoria, $id_marca, $nombre, $descripcion, $acabado, $precio_base, $ruta_imagen, $imagen_blob, $imagen_tipo, $esta_activo, $id]);
                } else {
                    $stmt = $pdo->prepare('UPDATE productos_maquillaje
                                           SET id_categoria = ?, id_marca = ?, nombre_producto = ?, descripcion = ?, acabado = ?, precio_base = ?, ruta_imagen = ?, esta_activo = ?
                                           WHERE id_producto = ?');
                    $stmt->execute([$id_categoria, $id_marca, $nombre, $descripcion, $acabado, $precio_base, $ruta_imagen, $esta_activo, $id]);
                }

                guardarMensaje('success', 'Producto actualizado correctamente.');
            }
        } elseif ($accion === 'eliminar') {
            $id = (int) ($_POST['id_producto'] ?? 0);

            $check = $pdo->prepare('SELECT COUNT(*) FROM variantes_productos WHERE id_producto = ?');
            $check->execute([$id]);
            if ((int) $check->fetchColumn() > 0) {
                guardarMensaje('warning', 'No se puede eliminar porque tiene variantes/tonos registrados.');
            } else {
                $stmt = $pdo->prepare('DELETE FROM productos_maquillaje WHERE id_producto = ?');
                $stmt->execute([$id]);
                guardarMensaje('success', 'Producto eliminado correctamente.');
            }
        }
    } catch (PDOException $e) {
        guardarMensaje('danger', 'Error al guardar el producto.');
    }

    header('Location: productos.php');
    exit;
}

$titulo_pagina = 'Admin: Productos | Vesper Makeup';
$ruta_base = '../';
$pagina_activa = 'productos';
require_once __DIR__ . '/../includes/header.php';

$buscar = trim($_GET['buscar'] ?? '');
$cat_filtro = (int) ($_GET['categoria'] ?? 0);
$productos = [];
$categorias = [];
$marcas = [];
$editar = null;

if ($pdo) {
    $categorias = $pdo->query('SELECT id_categoria, nombre_categoria FROM categorias_maquillaje ORDER BY nombre_categoria')->fetchAll();
    $marcas = $pdo->query('SELECT id_marca, nombre_marca FROM marcas_maquillaje ORDER BY nombre_marca')->fetchAll();

    $sql = 'SELECT p.id_producto, p.id_categoria, p.id_marca, p.nombre_producto, p.descripcion, p.acabado, p.precio_base, p.ruta_imagen, p.esta_activo, c.nombre_categoria, m.nombre_marca
            FROM productos_maquillaje p
            INNER JOIN categorias_maquillaje c ON p.id_categoria = c.id_categoria
            INNER JOIN marcas_maquillaje m ON p.id_marca = m.id_marca
            WHERE 1=1';
    $params = [];

    if ($buscar !== '') {
        $sql .= ' AND (p.nombre_producto LIKE ? OR m.nombre_marca LIKE ?)';
        $params[] = '%' . $buscar . '%';
        $params[] = '%' . $buscar . '%';
    }
    if ($cat_filtro > 0) {
        $sql .= ' AND p.id_categoria = ?';
        $params[] = $cat_filtro;
    }
    $sql .= ' ORDER BY p.id_producto DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll();

    if (!empty($_GET['editar'])) {
        $stmtEdit = $pdo->prepare('SELECT id_producto, id_categoria, id_marca, nombre_producto, descripcion, acabado, precio_base, ruta_imagen, esta_activo FROM productos_maquillaje WHERE id_producto = ?');
        $stmtEdit->execute([(int) $_GET['editar']]);
        $editar = $stmtEdit->fetch() ?: null;
    }
}

$imagenActualUrl = ($editar && !empty($editar['ruta_imagen']))
    ? obtenerImagenProducto($editar['ruta_imagen'], $ruta_base)
    : '';
?>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="h3 mb-0">Productos de Maquillaje</h1>
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="buscar" class="form-control form-control-sm" style="width: 190px;"
                   placeholder="Buscar producto o marca..." value="<?php echo e($buscar); ?>">
            <select name="categoria" class="form-select form-select-sm" style="width: 180px;">
                <option value="0">Todas las categorías</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo (int) $cat['id_categoria']; ?>" <?php echo $cat_filtro === (int) $cat['id_categoria'] ? 'selected' : ''; ?>>
                        <?php echo e($cat['nombre_categoria']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-tema btn-sm">Filtrar</button>
            <?php if ($buscar !== '' || $cat_filtro > 0): ?>
                <a href="productos.php" class="btn btn-secondary btn-sm">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php mostrarMensaje(); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header fw-semibold"><?php echo $editar ? 'Editar producto' : 'Nuevo producto'; ?></div>
                <div class="card-body">
                    <form action="productos.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="accion" value="<?php echo $editar ? 'actualizar' : 'crear'; ?>">
                        <?php if ($editar): ?>
                            <input type="hidden" name="id_producto" value="<?php echo (int) $editar['id_producto']; ?>">
                        <?php endif; ?>
                        <input type="hidden" id="ruta_imagen" name="ruta_imagen" value="<?php echo e($editar['ruta_imagen'] ?? ''); ?>">

                        <div class="mb-2">
                            <label for="nombre_producto" class="form-label">Nombre del producto *</label>
                            <input type="text" id="nombre_producto" name="nombre_producto" class="form-control" required maxlength="130"
                                   value="<?php echo e($editar['nombre_producto'] ?? ''); ?>">
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label for="id_categoria" class="form-label">Categoría *</label>
                                <select id="id_categoria" name="id_categoria" class="form-select" required>
                                    <option value="">Elegir...</option>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo (int) $cat['id_categoria']; ?>"
                                            <?php echo (isset($editar['id_categoria']) && (int) $editar['id_categoria'] === (int) $cat['id_categoria']) ? 'selected' : ''; ?>>
                                            <?php echo e($cat['nombre_categoria']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="id_marca" class="form-label">Marca *</label>
                                <select id="id_marca" name="id_marca" class="form-select" required>
                                    <option value="">Elegir...</option>
                                    <?php foreach ($marcas as $mar): ?>
                                        <option value="<?php echo (int) $mar['id_marca']; ?>"
                                            <?php echo (isset($editar['id_marca']) && (int) $editar['id_marca'] === (int) $mar['id_marca']) ? 'selected' : ''; ?>>
                                            <?php echo e($mar['nombre_marca']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="precio_base" class="form-label">Precio base (S/) *</label>
                                <input type="number" id="precio_base" name="precio_base" class="form-control" step="0.01" min="0.01" required
                                       value="<?php echo e($editar['precio_base'] ?? ''); ?>">
                            </div>
                            <div class="col-6">
                                <label for="acabado" class="form-label">Acabado</label>
                                <input type="text" id="acabado" name="acabado" class="form-control" maxlength="60"
                                       value="<?php echo e($editar['acabado'] ?? ''); ?>">
                            </div>
                        </div>

                        <!-- Selector visual de imagen estilo galería -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold mb-1">Imagen del producto</label>
                            <div class="small text-muted mb-2">Solo 1 imagen · JPG, PNG o WEBP · Máx. 2 MB</div>

                            <input type="file" id="archivo_imagen" name="archivo_imagen" class="d-none" accept="image/jpeg,image/png,image/webp,image/gif">

                            <div id="zonaDropImagen" class="border rounded-3 p-3 text-center bg-light" style="border-style: dashed !important; cursor: pointer;">
                                <div id="contenedorPreview" class="<?php echo $imagenActualUrl !== '' ? '' : 'd-none'; ?> mb-2">
                                    <img id="vistaPreviaImg"
                                         src="<?php echo e($imagenActualUrl); ?>"
                                         alt="Vista previa"
                                         class="img-fluid rounded border bg-white"
                                         style="max-height: 150px; object-fit: contain;">
                                    <div id="nombreArchivoSeleccionado" class="small text-muted mt-1 text-truncate">
                                        <?php echo e($editar['ruta_imagen'] ?? ''); ?>
                                    </div>
                                </div>

                                <div id="estadoSinImagen" class="<?php echo $imagenActualUrl !== '' ? 'd-none' : ''; ?> py-2">
                                    <i class="bi bi-image fs-2 text-muted d-block mb-1"></i>
                                    <div class="fw-semibold small text-secondary">Sin imagen cargada</div>
                                    <div class="small text-muted mb-2">Selecciona una foto de tu galería o PC</div>
                                </div>

                                <div class="d-flex justify-content-center gap-2 mt-1">
                                    <button type="button" id="btnSeleccionarImagen" class="btn btn-dark btn-sm px-3">
                                        <i class="bi bi-upload me-1"></i> Seleccionar imagen
                                    </button>
                                    <button type="button" id="btnQuitarImagen" class="btn btn-outline-secondary btn-sm <?php echo $imagenActualUrl !== '' ? '' : 'd-none'; ?>">
                                        Quitar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="2"><?php echo e($editar['descripcion'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="esta_activo" name="esta_activo" value="1"
                                <?php echo (!isset($editar['esta_activo']) || (int) $editar['esta_activo'] === 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="esta_activo">Producto activo en tienda</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-tema btn-sm"><?php echo $editar ? 'Guardar' : 'Registrar'; ?></button>
                            <?php if ($editar): ?>
                                <a href="productos.php" class="btn btn-secondary btn-sm">Cancelar</a>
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
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Marca</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($productos)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Sin productos para mostrar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($productos as $prod): ?>
                                    <tr>
                                        <td><?php echo (int) $prod['id_producto']; ?></td>
                                        <td class="fw-semibold"><?php echo e($prod['nombre_producto']); ?></td>
                                        <td><?php echo e($prod['nombre_categoria']); ?></td>
                                        <td><?php echo e($prod['nombre_marca']); ?></td>
                                        <td>S/ <?php echo number_format((float) $prod['precio_base'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo (int) $prod['esta_activo'] === 1 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo (int) $prod['esta_activo'] === 1 ? 'Activo' : 'Inactivo'; ?>
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="productos.php?editar=<?php echo (int) $prod['id_producto']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                            <form action="productos.php" method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar este producto?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id_producto" value="<?php echo (int) $prod['id_producto']; ?>">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputArchivo = document.getElementById('archivo_imagen');
    const zonaDrop = document.getElementById('zonaDropImagen');
    const btnSeleccionar = document.getElementById('btnSeleccionarImagen');
    const btnQuitar = document.getElementById('btnQuitarImagen');
    const previewCont = document.getElementById('contenedorPreview');
    const sinImagenCont = document.getElementById('estadoSinImagen');
    const previewImg = document.getElementById('vistaPreviaImg');
    const nombreTexto = document.getElementById('nombreArchivoSeleccionado');
    const inputRuta = document.getElementById('ruta_imagen');

    function abrirSelector(e) {
        if (e.target === btnQuitar) return;
        inputArchivo.click();
    }

    btnSeleccionar.addEventListener('click', abrirSelector);
    zonaDrop.addEventListener('click', abrirSelector);

    inputArchivo.addEventListener('change', function () {
        const archivo = this.files && this.files[0];
        if (!archivo) return;

        const lector = new FileReader();
        lector.onload = function (ev) {
            previewImg.src = ev.target.result;
            nombreTexto.textContent = archivo.name;
            previewCont.classList.remove('d-none');
            sinImagenCont.classList.add('d-none');
            btnQuitar.classList.remove('d-none');
        };
        lector.readAsDataURL(archivo);
    });

    btnQuitar.addEventListener('click', function (e) {
        e.stopPropagation();
        inputArchivo.value = '';
        inputRuta.value = '';
        previewImg.src = '';
        nombreTexto.textContent = '';
        previewCont.classList.add('d-none');
        sinImagenCont.classList.remove('d-none');
        btnQuitar.classList.add('d-none');
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
