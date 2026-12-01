<?php
$titulo_pagina = 'Sobre Nosotros | Vesper Makeup';
$ruta_base = './';
$pagina_activa = 'nosotros';

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- Banner de sección -->
    <section class="hero-banner py-5">
        <div class="container text-center">
            <h1 class="hero-titulo mb-2">sobre nosotros</h1>
            <p class="hero-subtitulo mb-0">calidad, color y cuidado diario.</p>
        </div>
    </section>

    <!-- Quiénes somos -->
    <section class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-6">
                <div class="producto-card-img-wrap" style="height: 320px;">
                    <img src="assets/img/bannerxd.jpg" alt="Equipo Vesper Makeup" class="producto-card-img">
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <h2 class="catalogo-titulo h3 mb-3">Bienvenido a Vesper Makeup</h2>
                <p class="intro-texto mb-3">
                    En <strong>Vesper Makeup</strong> creemos que el maquillaje es una forma de expresión personal.
                    Ofrecemos productos originales y de buena calidad para tu rutina diaria o eventos especiales.
                </p>
                <p class="intro-texto mb-0">
                    Contamos con labiales, bases, rubores, productos para ojos y brochas pensados para distintos
                    tonos de piel, con envíos a todo el Perú.
                </p>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="container pb-5">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h5 catalogo-titulo mb-2">Nuestra Misión</h3>
                        <p class="text-muted mb-0">
                            Ofrecer maquillaje original a precios accesibles, ayudando a cada cliente a encontrar su
                            tono ideal de forma rápida y sencilla.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h5 catalogo-titulo mb-2">Nuestra Visión</h3>
                        <p class="text-muted mb-0">
                            Ser una tienda virtual reconocida por la variedad de productos y la confianza en cada pedido.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php#vitrina-productos" class="btn btn-ver-todo">Ver catálogo</a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
