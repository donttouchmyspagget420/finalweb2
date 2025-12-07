-- Generado con intelegencia natural
-- Amangeldiuly Madi && Pardo Katia 2025

-- Schema base
DROP SCHEMA IF EXISTS `base`; 

CREATE SCHEMA IF NOT EXISTS `base` DEFAULT CHARACTER SET utf8;
USE `base`;

-- Table roles
DROP TABLE IF EXISTS `roles`;

CREATE TABLE IF NOT EXISTS `roles`(
  `id_rol` INT PRIMARY KEY AUTO_INCREMENT,
  `nombre_rol` VARCHAR(10) NOT NULL
)
ENGINE = InnoDB;

-- Table usuarios
DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE IF NOT EXISTS `usuarios`(
  `id_usuario` INT PRIMARY KEY AUTO_INCREMENT,
  `correo` VARCHAR(255) NOT NULL UNIQUE,
  `nombre` VARCHAR(50) NOT NULL,
  `clave` VARCHAR(255) NOT NULL,
  `numero_de_tarjeta` VARCHAR(255) NULL,
  `fecha_de_tarjeta` VARCHAR(255)  NULL,
  `codigo_de_tarjeta` VARCHAR(255) NULL,
  `direccion` VARCHAR(50) NOT NULL,
  `ciudad` VARCHAR(50) NOT NULL,
  `pais` VARCHAR(50) NOT NULL,
  `genero` ENUM('masculino','femenino','otro') NOT NULL,
  `postal` VARCHAR(50) NOT NULL,
  `id_rol` INT,
  FOREIGN KEY(`id_rol`) REFERENCES `roles`(`id_rol`)
    ON DELETE SET NULL 
    ON UPDATE SET NULL
)
ENGINE = InnoDB;

-- Table productos
DROP TABLE IF EXISTS `productos`;

CREATE TABLE IF NOT EXISTS `productos`(
  `id_producto` INT PRIMARY KEY AUTO_INCREMENT,
  `nombre` VARCHAR(255) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `cantidad` INT NOT NULL,
  `imagen` VARCHAR(255) NOT NULL,
  `precio` INT NOT NULL
)
ENGINE = InnoDB;


-- Table operaciones
DROP TABLE IF EXISTS `operaciones`;

CREATE TABLE IF NOT EXISTS `operaciones`(
  `id_operacion` INT PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` INT,
  `id_producto` INT,
  `total` INT NOT NULL,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`)
    ON DELETE CASCADE 
    ON UPDATE CASCADE,
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
    ON DELETE CASCADE 
    ON UPDATE CASCADE
)
ENGINE = InnoDB;

-- Table commentarios
DROP TABLE IF EXISTS `comentarios`;

CREATE TABLE IF NOT EXISTS `comentarios`(
  `id_comentario` INT PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` INT,
  `id_producto` INT,
  `clasificacion` TINYINT NOT NULL,
  `comentario` TEXT NULL,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`)
    ON DELETE CASCADE 
    ON UPDATE CASCADE,
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
    ON DELETE CASCADE 
    ON UPDATE CASCADE
)
ENGINE = InnoDB;

-- valor inicial
INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `cantidad`, `imagen`, `precio`) VALUES (NULL, 'Batería Roadshow Pearl', 'La batería Roadshow Pearl con platillos es el instrumento perfecto para músicos principiantes e intermedios. Incluye todo lo necesario para tocar: cascos de álamo, herrajes duraderos y excelente sonido.\r\n', '100', '../imgs/singleproduct.jpg', '1500'), (NULL, 'Suspensión R2', 'Suspensión R2 es un sistema de amortiguación resistente y adaptable que mejora la estabilidad del vehículo en todo tipo de terrenos. Ofrece mayor control, menos vibraciones y una conducción más suave gracias a su diseño reforzado y respuesta precisa. Ideal para uso diario y conducción deportiva ligera.', '20', '../imgs/r2suspension.jpg', '600'), (NULL, 'Serie Export', 'Suspensión R2 Serie Export ofrece un rendimiento reforzado y estable para uso intensivo. Su diseño de alta resistencia reduce vibraciones, mejora el control y garantiza durabilidad en terrenos exigentes. Ideal para vehículos que requieren mayor firmeza y confiabilidad.', '50', '../imgs/exportbateria.jpg', '700'), (NULL, 'Soporte de Toms', 'Soporte de Toms es un accesorio resistente diseñado para mantener firmes los toms de una batería durante el toque. Fabricado con materiales robustos y ajuste seguro, ofrece estabilidad y sujeción constante, evitando deslizamientos o movimientos indeseados. Ideal tanto para práctica como para presentaciones en vivo.', '69', '../imgs/toms.jpg', '690'), (NULL, 'MW Whiteback Kit', 'MW Whiteback Kit es un set de batería de alta gama con acabado blanco elegante, diseñado para brindar sonido claro y resonante. Su construcción robusta y componentes de calidad garantizan estabilidad, buen tono y durabilidad, ideal tanto para grabaciones como para presentaciones en vivo.', '42', '../imgs/MW_Whiteback kit_4thumbnail_MW_Whiteback Kit_0.jpg', '1690'), (NULL, 'Reference One', 'Reference One es un kit (o sistema) de primera categoría pensado para quienes buscan alto rendimiento y fiabilidad. Su diseño combina materiales duraderos con precisión en el ajuste, ofreciendo un desempeño consistente y controlado. Ideal tanto para uso profesional como amateur exigente, garantiza estabilidad, buen rendimiento y larga vida útil.', '96', '../imgs/FR1_ReferenceOne_858KobaltBlue Fade_4thumbnail_MM6_2.jpg', '1530'), (NULL, 'Crystal Beat', 'Crystal Beat es un producto de alta calidad —ya sea un kit, sistema o accesorio— diseñado para ofrecer rendimiento sólido y confiable. Con materiales duraderos y acabado cuidado, proporciona funcionamiento estable y consistente. Ideal para quienes buscan seguridad, buen desempeño y larga vida útil.', '87', '../imgs/CRB524PC_Crystal Beat_730_Ultra Clear_IMG_4thumbnail_CRYSTAL BEAT.jpg', '1999'), (NULL, 'Decade Maple Artisan', 'Decade Maple Artisan es un set de batería o componente musical de gama media-alta, fabricado en madera de arce de excelente calidad. Su construcción artesanal proporciona un tono cálido y balanceado, con gran resonancia y buena proyectividad. Perfecto para bateristas que buscan un sonido versátil y una presentación cuidada, tanto para estudio como para escenarios.', '111', '../imgs/DMPA_DecadeMapleArtisan_875BlackSatinMarble_4thumbnail_IMG_DMPA.jpg', '1616'), (NULL, 'Session Studio Select', 'Session Studio Select es un kit o sistema de calidad profesional, cuidadosamente diseñado para ofrecer gran estabilidad y rendimiento confiable en cualquier entorno. Su construcción precisa y materiales optimizados garantizan durabilidad, consistencia en el sonido y facilidad de uso. Ideal tanto para grabaciones en estudio como para presentaciones en vivo, proporcionando un desempeño equilibrado y profesional.', '23', '../imgs/STS_SessionStudioSelect_314_GlossBarnwoodBrown_4thumbnail_STS.jpg', '1515'), (NULL, 'Export Series Jet Black', 'Export Series Jet Black es un set o equipo de gama robusta con acabado negro elegante. Su construcción resistente ofrece estabilidad, buena durabilidad y un rendimiento consistente. Ideal para músicos que buscan un kit confiable, con buen tono y presencia visual, tanto en escenarios como en sesiones de práctica o estudio.', '100', '../imgs/EXX_ExportSeries_31_JetBlack_4thumbnail_EXX_2024.jpg', '1650');
INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES (NULL, 'usuario'), (NULL, 'admin');
INSERT INTO `usuarios` (`id_usuario`, `correo`, `nombre`, `clave`, `numero_de_tarjeta`, `fecha_de_tarjeta`, `codigo_de_tarjeta`, `direccion`, `ciudad`, `pais`, `genero`, `postal`, `id_rol`) VALUES (NULL, 'madi@gmail.com', 'Amangeldiuly Madi', '$2y$10$kxFbEX.w6a5cpHg3YldGcemAvBaMG43j835fJBHbK/URsMu2NE8Fe', NULL, NULL, NULL, 'Callao 8585', 'La plata', 'Argentina', 'masculino', '1221LOL', '2');
