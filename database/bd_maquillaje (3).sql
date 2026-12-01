-- Base de datos: bd_maquillaje (Vesper Makeup)
-- Compatible con MySQL 8.0, MariaDB 10.x y TiDB Cloud Serverless

CREATE DATABASE IF NOT EXISTS `bd_maquillaje`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `bd_maquillaje`;

SET NAMES utf8mb4;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Estructura de tabla para `carrito_compras`
-- --------------------------------------------------------

CREATE TABLE `carrito_compras` (
  `id_carrito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_variante` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `carrito_compras` (`id_carrito`, `id_usuario`, `id_variante`, `cantidad`, `fecha_agregado`) VALUES
(9, 1, 16, 1, '2026-11-29 23:35:07'),
(20, 2, 11, 1, '2026-12-01 07:18:06');

-- --------------------------------------------------------
-- Estructura de tabla para `categorias_maquillaje`
-- --------------------------------------------------------

CREATE TABLE `categorias_maquillaje` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(80) NOT NULL,
  `descripcion` varchar(220) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias_maquillaje` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(1, 'Labiales', 'Labiales líquidos, en barra, gloss y delineadores de labios'),
(2, 'Bases y Correctores', 'Bases líquidas, correctores de ojeras y polvos compactos'),
(3, 'Rubores e Iluminadores', 'Rubores líquidos, en crema o compactos e iluminadores'),
(4, 'Ojos y Cejas', 'Máscaras de pestañas, delineadores, sombras y geles de cejas'),
(5, 'Brochas y Esponjas', 'Brochas para rostro y ojos, esponjas y aplicadores');

-- --------------------------------------------------------
-- Estructura de tabla para `detalle_pedidos`
-- --------------------------------------------------------

CREATE TABLE `detalle_pedidos` (
  `id_detalle_pedido` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_variante` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_cobrado` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `detalle_pedidos` (`id_detalle_pedido`, `id_pedido`, `id_variante`, `cantidad`, `precio_cobrado`) VALUES
(1, 1, 4, 1, 95.00),
(2, 1, 6, 1, 105.00),
(3, 1, 8, 1, 68.00),
(4, 1, 1, 2, 45.00),
(5, 2, 19, 1, 55.00),
(6, 2, 4, 3, 95.00),
(7, 2, 1, 2, 45.00),
(8, 2, 6, 1, 105.00);

-- --------------------------------------------------------
-- Estructura de tabla para `marcas_maquillaje`
-- --------------------------------------------------------

CREATE TABLE `marcas_maquillaje` (
  `id_marca` int(11) NOT NULL,
  `nombre_marca` varchar(90) NOT NULL,
  `pais_origen` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `marcas_maquillaje` (`id_marca`, `nombre_marca`, `pais_origen`) VALUES
(1, 'Maybelline', 'Estados Unidos'),
(2, 'L\'Oréal Paris', 'Francia'),
(3, 'NYX Professional Makeup', 'Estados Unidos'),
(4, 'MAC Cosmetics', 'Canadá'),
(5, 'Rare Beauty', 'Estados Unidos'),
(6, 'Chanel', 'Francia');

-- --------------------------------------------------------
-- Estructura de tabla para `pedidos`
-- --------------------------------------------------------

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `direccion_entrega` varchar(220) NOT NULL,
  `metodo_pago` enum('yape','plin','tarjeta','efectivo_contraentrega') NOT NULL DEFAULT 'yape',
  `subtotal` decimal(10,2) NOT NULL,
  `costo_envio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_pagar` decimal(10,2) NOT NULL,
  `estado_pedido` enum('pendiente','pagado','preparando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pedidos` (`id_pedido`, `id_usuario`, `direccion_entrega`, `metodo_pago`, `subtotal`, `costo_envio`, `total_pagar`, `estado_pedido`, `fecha_pedido`) VALUES
(1, 2, 'Av. Las Palmeras 340', 'yape', 358.00, 0.00, 358.00, 'pendiente', '2026-11-30 20:09:17'),
(2, 2, 'Av. Las Palmeras 340', 'yape', 535.00, 0.00, 535.00, 'pendiente', '2026-11-30 21:04:46');

-- --------------------------------------------------------
-- Estructura de tabla para `productos_maquillaje`
-- --------------------------------------------------------

CREATE TABLE `productos_maquillaje` (
  `id_producto` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_marca` int(11) NOT NULL,
  `nombre_producto` varchar(130) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `acabado` varchar(60) DEFAULT NULL,
  `precio_base` decimal(10,2) NOT NULL,
  `ruta_imagen` varchar(255) DEFAULT NULL,
  `esta_activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `productos_maquillaje` (`id_producto`, `id_categoria`, `id_marca`, `nombre_producto`, `descripcion`, `acabado`, `precio_base`, `ruta_imagen`, `esta_activo`) VALUES
(1, 1, 1, 'SuperStay Matte Ink', 'Labial líquido de alta pigmentación y larga duración.', 'Mate', 45.00, 'imagenes/superstay.jpg', 1),
(2, 1, 5, 'Soft Pinch Tinted Lip Oil', 'Aceite labial con color ligero y brillo jugoso.', 'Brillante', 95.00, 'imagenes/softpinch.jpg', 1),
(3, 1, 4, 'Powder Kiss Lipstick', 'Labial en barra con efecto difuminado suave.', 'Mate suave', 105.00, 'imagenes/Powder.jpg', 1),
(4, 2, 2, 'Infallible 24H Fresh Wear', 'Base líquida de cobertura modulable y textura ligera.', 'Natural', 68.00, 'imagenes/Infallible.jpg', 1),
(5, 2, 1, 'Instant Age Rewind Eraser', 'Corrector líquido con aplicador de esponja para ojeras y rojeces.', 'Natural luminoso', 48.00, 'imagenes/InstantAge.jpg', 1),
(6, 3, 5, 'Soft Pinch Liquid Blush', 'Rubor líquido de alta pigmentación fácil de difuminar.', 'Luminoso / Mate', 110.00, 'imagenes/Liquidblush.jpg', 1),
(7, 3, 3, 'Buttermelt Blush', 'Rubor compacto de textura sedosa y color modulable.', 'Satinado', 44.00, 'imagenes/Buttermelt.jpg', 1),
(8, 4, 1, 'Lash Sensational Sky High', 'Máscara de pestañas para alargar y dar volumen.', 'Negro intenso', 52.00, 'imagenes/Sensational.jpg', 1),
(9, 4, 3, 'Epic Ink Liner', 'Delineador líquido de punta fina y trazo preciso.', 'Mate negro', 42.00, 'imagenes/EpicInkLiner.jpg', 1),
(10, 5, 3, 'Pro Dual Fiber Powder Brush', 'Brocha de fibras sintéticas para aplicar polvos o rubor.', 'Accesorio', 55.00, 'imagenes/ProDual.jpg', 1),
(11, 1, 2, 'Infallible Matte Resistance', 'Labial líquido mate con ácido hialurónico de larga duración.', 'Mate', 54.00, 'imagenes/MatteResistance.jpg', 1),
(12, 1, 2, 'Hyaluron Tint Lip Stain Serum', 'Tinta labial tipo sérum hidratante con ácido hialurónico, textura ligera y color modulable de acabado natural luminoso.', 'Luminoso', 48.00, 'imagenes/Hyaluron.png', 1),
(13, 1, 4, 'Lip Pencil', 'Delineador cremoso para definir y dar forma a los labios.', 'Mate', 88.00, 'imagenes/LipPencil.jpg', 1),
(14, 2, 4, 'Studio Fix Pro Set + Blur Weightless Loose Powder', 'Polvo suelto fijador ultraligero que controla el brillo y difumina los poros con un acabado mate natural.', 'Mate natural', 140.00, 'imagenes/MAC.png', 1),
(15, 2, 5, 'Positive Light Under Eye Brightener', 'Iluminador líquido ligero para aportar luminosidad bajo los ojos.', 'Luminoso', 92.00, 'imagenes/Positive.jpg', 1),
(16, 2, 3, 'Can\'t Stop Won\'t Stop Mattifying Powder', 'Polvo compacto matificante para fijar la base y controlar brillo.', 'Mate', 49.00, 'imagenes/Mattifying.jpg', 1),
(17, 3, 2, 'Lumi Glotion', 'Iluminador líquido multiusos para dar efecto radiante al rostro.', 'Luminoso', 58.00, 'imagenes/LumiGlotion.jpg', 1),
(18, 3, 4, 'Mineralize Skinfinish', 'Polvo iluminador horneado con brillo multidimensional.', 'Luminoso', 135.00, 'imagenes/MineralizeSkinfinish.jpg', 1),
(19, 4, 1, 'Lash Sensational Sky High Mascara', 'Máscara de pestañas con cepillo flexible que aporta longitud extrema y volumen ligero sin grumos en un tono borgoña intenso.', 'Natural', 50.00, 'imagenes/Sensationa.png', 1),
(20, 4, 3, 'Lift & Snatch Brow Tint Pen', 'Delineador líquido de precisión para simular vellos en las cejas.', 'Natural', 47.00, 'imagenes/Snatch.jpg', 1),
(21, 4, 4, 'Eye Shadow x 9: Dusky Rose Times Nine', 'Paleta de nueve sombras en tonos rosados y neutros.', 'Mate y satinado', 155.00, 'imagenes/DuskyRose.jpg', 1),
(22, 5, 4, '217S Blending Brush', 'Brocha suave para difuminar sombras en el párpado y cuenca.', 'Accesorio', 115.00, 'imagenes/Blending.jpg', 1),
(23, 5, 5, 'Liquid Touch Foundation Brush', 'Brocha angular diseñada para aplicar bases líquidas y en crema.', 'Accesorio', 108.00, 'imagenes/Foundation.jpg', 1),
(24, 1, 2, 'Plump Ambition Hyaluron Lip Oil pH', 'Aceite labial hidratante de textura ligera y brillo jugoso con efecto volumen y tono adaptable al pH.', 'Brillante', 65.00, 'imagenes/plump.jpg', 1),
(25, 1, 3, 'Fat Oil Lip Drip', 'Gloss con aceites que aporta brillo espejo y color sutil.', 'Brillante', 46.00, 'imagenes/FatOilLipDrip.jpg', 1),
(26, 1, 5, 'Kind Words Matte Lipstick', 'Bálsamo labial hidratante con color modulable y textura cremosa que suaviza los labios con un brillo sutil.', 'Luminoso', 50.00, 'imagenes/Kind.png', 1),
(27, 2, 4, 'Studio Fix Fluid SPF 15', 'Base líquida de cobertura modulable y control de brillo.', 'Mate natural', 120.00, 'imagenes/StudioFix.jpg', 1),
(28, 2, 6, 'Correcteur Perfection Long Lasting Concealer', 'Corrector líquido de larga duración que unifica el tono, difumina ojeras e imperfecciones con cobertura modulable y textura ligera.', 'Luminoso', 92.00, 'imagenes/corrector chanel.jpg', 1),
(29, 2, 6, 'Sublimage Le Teint Ultimate Radiance-Generating Cream Foundation + Brocha', 'Base de maquillaje en crema de textura untuosa y ligera que aporta luminosidad intensa, hidratación y cobertura modulable, acompañada de su brocha aplicadora biselada.', 'Luminoso', 49.00, 'imagenes/Sublimage.png', 1),
(30, 3, 5, 'Stay Vulnerable Melting Blush', 'Rubor en crema ligero que se funde con la piel para brindar un color natural y suave de larga duración.', 'Natural luminoso', 50.00, 'imagenes/Vulnerable.jpg', 1),
(31, 3, 3, 'Buttermelt Highlighter', 'Iluminador compacto de textura suave y sedosa que aporta un brillo perlado intenso y se difumina fácilmente sobre la piel.', 'Brillante', 135.00, 'imagenes/Highlighter.jpg', 1),
(32, 4, 2, 'Paradise Big Mascara', 'Máscara de pestañas con fórmula suave para volumen y rizado.', 'Negro', 50.00, 'imagenes/Paradise.jpg', 1),
(33, 4, 6, 'Ombre Première Longwear Powder Eyeshadow', 'Sombra de ojos individual en polvo compacto de textura suave y sedosa que ofrece color intenso, fácil difuminado y larga duración.', 'Mate', 47.00, 'imagenes/Longwear.png', 1),
(34, 4, 6, 'Le Volume de Chanel Mascara', 'Máscara de pestañas de volumen intenso con cepillo de alta precisión que cubre, separa y aporta cuerpo desde la primera pasada sin grumos.', 'Natural', 155.00, 'imagenes/Volume.png', 1),
(35, 5, 5, 'Liquid Touch Multi-Tasking Makeup Sponge + Estuche', 'Esponja de maquillaje ultrasuave con borde biselado que difumina bases y correctores de manera uniforme, acompañada de un estuche ventilado.', 'Accesorio', 115.00, 'imagenes/Multi.jpg', 1),
(36, 5, 5, 'Always an Optimist Powder Puff', 'Borla aterciopelada en forma de diamante con punta de precisión ideal para aplicar y fijar polvos sueltos o compactos de manera uniforme.', 'Accesorio', 105.53, 'imagenes/Always.jpg', 1),
(37, 4, 1, 'The Nudes Eyeshadow Palette', 'Paleta de 12 sombras en tonos nude, beige y marrones para looks diarios o de noche.', 'Mate y satinado', 62.00, 'imagenes/TheNudes.jpg', 1),
(38, 4, 3, 'Ultimate Shadow Palette Warm Neutrals', 'Paleta de 16 sombras en tonos cálidos, tierra y cobrizos de alta pigmentación.', 'Mate, satinado y metálico', 78.00, 'imagenes/WarmNeutrals.jpg', 1),
(39, 4, 3, 'Ultimate Shadow Palette Brights', 'Paleta de 16 sombras vibrantes en fucsias, morados, turquesas y verdes intensos.', 'Mate y satinado', 79.00, 'imagenes/Brights.jpg', 1),
(40, 1, 1, 'Color Sensational Ultimatte Lipstick', 'Labial en barra de color intenso y textura ligera de acabado mate.', 'Mate', 43.00, 'imagenes/Color.jpg', 1),
(41, 3, 5, 'Rubor fuxia', 'pinta', 'mate', 89.00, 'imagenes/rubor.jpg', 1);

-- --------------------------------------------------------
-- Estructura de tabla para `usuarios`
-- --------------------------------------------------------

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(120) NOT NULL,
  `correo_electronico` varchar(120) NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `direccion_envio` varchar(220) DEFAULT NULL,
  `ciudad` varchar(80) DEFAULT NULL,
  `rol_usuario` enum('cliente','administrador') NOT NULL DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `correo_electronico`, `contrasena_hash`, `telefono`, `direccion_envio`, `ciudad`, `rol_usuario`, `fecha_registro`) VALUES
(1, 'Nikol Vergara', 'Nikol@VesperMakeup.com', '$2y$10$TkSwVNMNIQrC7kG6sKxLYOXVgTKLdNyAOrjmoRSiPqAlHH//mJvqC', '987654321', 'Calle Principal 101', 'Lima', 'administrador', '2026-11-28 22:27:48'),
(2, 'Valeria Mendoza', 'valeria@gmail.com', '$2y$10$A2zJavwXlA2IOXuDDpdNcOhYGorNRPrV/h8fhwOfD1R6/8lF6YyCS', '912345678', 'Av. Las Palmeras 340', 'Lima', 'cliente', '2026-11-28 22:27:48'),
(3, 'Camila Paredes', 'camila@ejemplo.com', '$2y$10$E.DalMRxuIT7lW0uIY7nOeUSwNYmgZeZnBsGvO1qLQK6geOSjL1lK', '945678123', 'Jr. San Martín 185', 'Huaral', 'cliente', '2026-11-28 22:27:48'),
(4, 'Luciana Quispe', 'luciana@ejemplo.com', '$2y$10$qd7uHuXPOYaBdCDkDdncOOCdkqEY8XpWlRZInfL9hQlXUwhzA1cB2', '976543210', 'Calle Comercio 88', 'Chancay', 'cliente', '2026-11-28 22:27:48');

-- --------------------------------------------------------
-- Estructura de tabla para `variantes_productos`
-- --------------------------------------------------------

CREATE TABLE `variantes_productos` (
  `id_variante` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `codigo_sku` varchar(60) NOT NULL,
  `nombre_tono` varchar(90) NOT NULL,
  `codigo_color_hex` varchar(7) DEFAULT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `stock_disponible` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `variantes_productos` (`id_variante`, `id_producto`, `codigo_sku`, `nombre_tono`, `codigo_color_hex`, `precio_unitario`, `stock_disponible`) VALUES
(1, 1, 'MAY-SSM-PIONEER', 'Pioneer (Rojo Clásico)', '#A6192E', 45.00, 15),
(2, 1, 'MAY-SSM-LOVER', 'Lover (Rosa Palo)', '#B56576', 45.00, 20),
(3, 1, 'MAY-SSM-SEDUCTRESS', 'Seductress (Nude Rosado)', '#C98A7B', 45.00, 12),
(4, 2, 'RAR-LIP-HAPPY', 'Happy (Rosa Fresco)', '#E06D8B', 95.00, 8),
(5, 2, 'RAR-LIP-JOY', 'Joy (Coral Durazno)', '#E87A5D', 95.00, 10),
(6, 3, 'MAC-PK-DEVOTED', 'Devoted to Chili (Rojo Terracota)', '#9E2A2B', 105.00, 6),
(7, 3, 'MAC-PK-MANDARIN', 'Mandarin O (Naranja Coral)', '#E05A47', 105.00, 7),
(8, 4, 'LOR-INF-130', 'Tono 130 True Beige', '#D8A986', 68.00, 14),
(9, 4, 'LOR-INF-200', 'Tono 200 Golden Sand', '#C58F65', 68.00, 11),
(10, 4, 'LOR-INF-260', 'Tono 260 Golden Sun', '#B27950', 68.00, 9),
(11, 5, 'MAY-COR-120', 'Tono 120 Light', '#DFB594', 48.00, 16),
(12, 5, 'MAY-COR-140', 'Tono 140 Honey', '#C9936B', 48.00, 13),
(13, 6, 'RAR-BLU-HOPE', 'Hope (Malva Nude)', '#C87D87', 110.00, 9),
(14, 6, 'RAR-BLU-BLISS', 'Bliss (Rosa Mate)', '#E5989B', 110.00, 7),
(15, 7, 'NYX-BMB-03', 'All the Butta (Rosa Durazno)', '#D97B7C', 44.00, 14),
(16, 8, 'MAY-SKY-BLACK', 'Very Black', '#111111', 52.00, 25),
(17, 8, 'MAY-SKY-BROWN', 'True Brown', '#4A2E22', 52.00, 10),
(18, 9, 'NYX-EIL-BLACK', 'Black', '#0D0D0D', 42.00, 18),
(19, 10, 'NYX-BRU-01', 'Única', NULL, 55.00, 16);

-- --------------------------------------------------------
-- Índices para tablas volcadas
-- --------------------------------------------------------

ALTER TABLE `carrito_compras`
  ADD PRIMARY KEY (`id_carrito`),
  ADD UNIQUE KEY `uq_carrito_usuario_variante` (`id_usuario`,`id_variante`),
  ADD KEY `fk_carrito_compras_variante` (`id_variante`);

ALTER TABLE `categorias_maquillaje`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre_categoria` (`nombre_categoria`);

ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id_detalle_pedido`),
  ADD KEY `fk_detalle_pedidos_pedido` (`id_pedido`),
  ADD KEY `fk_detalle_pedidos_variante` (`id_variante`);

ALTER TABLE `marcas_maquillaje`
  ADD PRIMARY KEY (`id_marca`),
  ADD UNIQUE KEY `nombre_marca` (`nombre_marca`);

ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `fk_pedidos_usuario` (`id_usuario`);

ALTER TABLE `productos_maquillaje`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_productos_maquillaje_categoria` (`id_categoria`),
  ADD KEY `fk_productos_maquillaje_marca` (`id_marca`);

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo_electronico` (`correo_electronico`);

ALTER TABLE `variantes_productos`
  ADD PRIMARY KEY (`id_variante`),
  ADD UNIQUE KEY `codigo_sku` (`codigo_sku`),
  ADD KEY `fk_variantes_productos_producto` (`id_producto`);

-- --------------------------------------------------------
-- AUTO_INCREMENT de las tablas volcadas
-- --------------------------------------------------------

ALTER TABLE `carrito_compras`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `categorias_maquillaje`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `detalle_pedidos`
  MODIFY `id_detalle_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `marcas_maquillaje`
  MODIFY `id_marca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `productos_maquillaje`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `variantes_productos`
  MODIFY `id_variante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

-- --------------------------------------------------------
-- Restricciones para tablas volcadas
-- --------------------------------------------------------

ALTER TABLE `carrito_compras`
  ADD CONSTRAINT `fk_carrito_compras_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_carrito_compras_variante` FOREIGN KEY (`id_variante`) REFERENCES `variantes_productos` (`id_variante`) ON DELETE CASCADE;

ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `fk_detalle_pedidos_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_pedidos_variante` FOREIGN KEY (`id_variante`) REFERENCES `variantes_productos` (`id_variante`);

ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

ALTER TABLE `productos_maquillaje`
  ADD CONSTRAINT `fk_productos_maquillaje_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_maquillaje` (`id_categoria`),
  ADD CONSTRAINT `fk_productos_maquillaje_marca` FOREIGN KEY (`id_marca`) REFERENCES `marcas_maquillaje` (`id_marca`);

ALTER TABLE `variantes_productos`
  ADD CONSTRAINT `fk_variantes_productos_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos_maquillaje` (`id_producto`) ON DELETE CASCADE;