<?php
$titulo_pagina = 'Inicio | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'inicio';

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/includes/header.php';

$cat_activa = (int) ($_GET['cat'] ?? 0);
$buscar = trim($_GET['buscar'] ?? '');
$ver_todos = isset($_GET['todos']);
$categorias = [];
$productos = [];
$error_bd = '';

if ($pdo) {
    try {
        $categorias = $pdo->query('SELECT id_categoria, nombre_categoria FROM categorias_maquillaje ORDER BY id_categoria ASC')->fetchAll();

        $sql = 'SELECT p.id_producto, p.nombre_producto, p.precio_base, p.ruta_imagen,
                       m.nombre_marca, c.nombre_categoria,
                       (SELECT v.id_variante
                        FROM variantes_productos v
                        WHERE v.id_producto = p.id_producto
                        ORDER BY v.id_variante ASC
                        LIMIT 1) AS id_variante_defecto
                FROM productos_maquillaje p
                INNER JOIN marcas_maquillaje m ON p.id_marca = m.id_marca
                INNER JOIN categorias_maquillaje c ON p.id_categoria = c.id_categoria
                WHERE p.esta_activo = 1';
        $params = [];

        if ($cat_activa > 0) {
            $sql .= ' AND p.id_categoria = ?';
            $params[] = $cat_activa;
        }

        if ($buscar !== '') {
            $sql .= ' AND (p.nombre_producto LIKE ? OR m.nombre_marca LIKE ? OR c.nombre_categoria LIKE ?)';
            $params[] = '%' . $buscar . '%';
            $params[] = '%' . $buscar . '%';
            $params[] = '%' . $buscar . '%';
        }

        $sql .= ' ORDER BY p.id_producto ASC';

        if ($buscar === '' && $cat_activa === 0 && !$ver_todos) {
            $sql .= ' LIMIT 4';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $productos = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error_bd = 'Error al consultar los productos de la base de datos.';
    }
} else {
    $error_bd = 'No hay conexión con la base de datos bd_maquillaje.';
}
?>

    
    <section class="hero-banner">
        <div class="container-fluid px-0">
            <div class="row g-0 align-items-center">
                <div class="col-12 col-lg-6">
                    <img src="assets/img/bannerxd.jpg" alt="Colección principal de maquillaje" class="hero-imagen">
                </div>
                <div class="col-12 col-lg-6 p-5 text-center text-lg-start">
                    <div class="px-lg-4">
                        <h1 class="hero-titulo mb-2">Estilo único</h1>
                        <p class="hero-subtitulo mb-4">tonos originales para tu estilo.</p>
                        <a href="#vitrina-productos" class="btn btn-light px-4">Ver catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

  


    <section id="sobre-nosotros" class="container py-5 text-center">
        <div class="intro-texto mx-auto">
            <p class="mb-2">Los mejores productos de maquillaje y cuidado para tu rutina diaria.</p>
            <p class="mb-2">Encuentra tus tonos favoritos entre labiales, bases, rubores, ojos y brochas.</p>
        </div>
    </section>

   



    <section id="vitrina-productos" class="container pb-5">
        <?php mostrarMensaje(); ?>

        <?php if ($error_bd !== ''): ?>
            <div class="alert alert-warning text-center"><?php echo e($error_bd); ?></div>
        <?php endif; ?>

        <h2 class="h3 text-center catalogo-titulo mb-4">Encuentra tu producto ideal</h2>

        





        <div class="catalogo-tabs d-flex justify-content-center flex-wrap gap-2 mb-4">
            <a href="index.php#vitrina-productos"
               onclick="cargarCategoria(event, this.href)"
               class="catalogo-tab <?php echo ($cat_activa === 0 && $buscar === '' && !$ver_todos) ? 'active' : ''; ?>">
                Destacados
            </a>
            <?php foreach ($categorias as $cat): ?>
                <a href="index.php?cat=<?php echo (int) $cat['id_categoria']; ?>#vitrina-productos"
                   onclick="cargarCategoria(event, this.href)"
                   class="catalogo-tab <?php echo $cat_activa === (int) $cat['id_categoria'] ? 'active' : ''; ?>">
                    <?php echo e($cat['nombre_categoria']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($buscar !== ''): ?>
            <p class="text-center small text-muted mb-4">
                Resultados para: <strong><?php echo e($buscar); ?></strong>
                (<a href="index.php#vitrina-productos">ver todos</a>)
            </p>
        <?php endif; ?>




        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php if (empty($productos)): ?>
                <div class="col-12 text-center text-muted py-4">
                    No se encontraron productos para mostrar.
                </div>
            <?php else: ?>
                <?php foreach ($productos as $prod): ?>
                    <div class="col">
                        <div class="h-100 d-flex flex-column text-center">
                            <a href="producto.php?id=<?php echo (int) $prod['id_producto']; ?>" class="text-decoration-none text-reset">
                                <div class="producto-card-img-wrap mb-3">
                                    <img
                                        src="<?php echo e(obtenerImagenProducto($prod['ruta_imagen'], $ruta_base)); ?>"
                                        alt="<?php echo e($prod['nombre_producto']); ?>"
                                        class="producto-card-img"
                                    >
                                </div>
                                <p class="producto-nombre mb-1"><?php echo e($prod['nombre_producto']); ?></p>
                            </a>
                            <p class="small text-muted mb-1"><?php echo e($prod['nombre_marca']); ?></p>
                            <p class="producto-precio mb-3">S/ <?php echo number_format((float) $prod['precio_base'], 2); ?></p>



                            <div class="mt-auto">
                                <?php if (!estaLogueado()): ?>
                                    <a href="login.php" class="btn btn-carrito-outline w-100">Añadir al carrito</a>
                                <?php elseif (!empty($prod['id_variante_defecto'])): ?>
                                    <form action="mi_carrito.php" method="POST">
                                        <input type="hidden" name="accion" value="agregar">
                                        <input type="hidden" name="origen" value="inicio">
                                        <input type="hidden" name="id_variante" value="<?php echo (int) $prod['id_variante_defecto']; ?>">
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="btn btn-carrito-outline w-100">Añadir al carrito</button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-secondary btn-sm w-100" disabled>Sin stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>


        <div class="text-center mt-4 pt-2">
            <?php if (esAdmin()): ?>
                <a href="admin/productos.php" class="btn btn-ver-todo">Administrar catálogo</a>
            <?php elseif (!$ver_todos && $cat_activa === 0 && $buscar === ''): ?>
                <a href="index.php?todos=1#vitrina-productos" onclick="cargarCategoria(event, this.href)" class="btn btn-ver-todo">Ver todos los productos</a>
            <?php else: ?>
                <a href="index.php#vitrina-productos" onclick="cargarCategoria(event, this.href)" class="btn btn-ver-todo">Ver destacados</a>
            <?php endif; ?>
        </div>
    </section>


<script>
function cargarCategoria(e, url) {
    e.preventDefault();
    fetch(url)
        .then(res => res.text())
        .then(html => {
            var temp = document.createElement('div');
            temp.innerHTML = html;
            document.getElementById('vitrina-productos').innerHTML =
                temp.querySelector('#vitrina-productos').innerHTML;
        });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>