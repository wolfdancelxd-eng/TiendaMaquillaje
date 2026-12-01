<?php
require_once __DIR__ . '/funciones.php';

$titulo_pagina = $titulo_pagina ?? 'Vesper Makeup';
$ruta_base = $ruta_base ?? './';
$pagina_activa = $pagina_activa ?? 'inicio';
$busqueda_global = $_GET['buscar'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titulo_pagina); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e($ruta_base); ?>assets/css/estilos.css" rel="stylesheet">
</head>
<body>

    <div class="top-bar text-center py-1">
        Envíos a todo el Perú <i class="bi bi-star"></i> Delivery gratis a partir de S/ 200
    </div>

    <header class="site-header">
        <div class="container py-3">
            <div class="row align-items-center g-2">
                <!-- Buscador -->
                <div class="col-12 col-md-4">
                    <form action="<?php echo e($ruta_base); ?>index.php#vitrina-productos" method="GET" class="search-box d-flex align-items-center">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control form-control-sm border-0 bg-transparent shadow-none"
                            placeholder="Buscar producto..."
                            value="<?php echo e($busqueda_global); ?>"
                        >
                        <button type="submit" class="btn btn-sm p-0 text-dark">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Logo -->
                <div class="col-7 col-md-4 text-md-center">
                    <a href="<?php echo e($ruta_base); ?>index.php" class="brand-logo text-decoration-none">
                        <h2 class="mb-0"><i class="bi bi-balloon-heart"></i> VESPER MAKEUP</h2>
                    </a>
                </div>

                <!-- Cuenta y carrito -->
                <div class="col-5 col-md-4 d-flex justify-content-end align-items-center gap-3">
                    <?php if (estaLogueado()): ?>
                        <span class="small">
                            Hola, <strong><?php echo e($_SESSION['nombre_completo'] ?? ''); ?></strong>
                            <?php if (esAdmin()): ?>
                                (Admin)
                            <?php endif; ?>
                        </span>
                        <a href="<?php echo e($ruta_base); ?>logout.php" class="btn btn-outline-danger btn-sm">Salir</a>
                    <?php else: ?>
                        <a href="<?php echo e($ruta_base); ?>login.php" class="header-icon" title="Iniciar sesión">
                            <i class="bi bi-person fs-5"></i>
                        </a>
                    <?php endif; ?>

                    <?php if (!esAdmin()): ?>
                        <a href="<?php echo e($ruta_base); ?>mi_carrito.php" class="header-icon" title="Mi carrito">
                            <i class="bi bi-bag fs-5"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg main-nav py-0">
            <div class="container justify-content-center">
                <button class="navbar-toggler my-1" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="menuPrincipal">
                    <ul class="navbar-nav gap-lg-2 py-2 py-lg-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo $pagina_activa === 'inicio' ? 'active' : ''; ?>"
                               href="<?php echo e($ruta_base); ?>index.php">INICIO</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e($ruta_base); ?>index.php#vitrina-productos">CATÁLOGO</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $pagina_activa === 'nosotros' ? 'active' : ''; ?>"
                               href="<?php echo e($ruta_base); ?>nosotros.php">NOSOTROS</a>
                        </li>

                        <?php if (!estaLogueado()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'login' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>login.php">INICIAR SESIÓN</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'registro' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>registro.php">REGISTRARSE</a>
                            </li>
                        <?php elseif (!esAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'mi_carrito' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>mi_carrito.php">MI CARRITO</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'mis_pedidos' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>mis_pedidos.php">MIS PEDIDOS</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'productos' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>admin/productos.php">PRODUCTOS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'categorias' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>admin/categorias.php">CATEGORÍAS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'marcas' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>admin/marcas.php">MARCAS</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'variantes' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>admin/variantes.php">VARIANTES</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $pagina_activa === 'pedidos' ? 'active' : ''; ?>"
                                   href="<?php echo e($ruta_base); ?>admin/pedidos.php">PEDIDOS</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
