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
  `nombre_rol` VARCHAR(20) NOT NULL
)
ENGINE = InnoDB;

-- Table usuarios
DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE IF NOT EXISTS `usuarios`(
  `id_usuario` INT PRIMARY KEY AUTO_INCREMENT,
  `correo` VARCHAR(255) NOT NULL UNIQUE,
  `nombre` VARCHAR(255) NOT NULL,
  `clave` VARCHAR(255) NOT NULL,
  `numero_de_tarjeta` VARCHAR(255) NULL,
  `fecha_de_tarjeta` VARCHAR(255)  NULL,
  `codigo_de_tarjeta` VARCHAR(255) NULL,
  `direccion` VARCHAR(255) NOT NULL,
  `ciudad` VARCHAR(255) NOT NULL,
  `pais` VARCHAR(255) NOT NULL,
  `genero` ENUM('masculino','femenino','otro') NOT NULL,
  `postal` VARCHAR(255) NOT NULL,
  `id_rol` INT,
  FOREIGN KEY(`id_rol`) REFERENCES `roles`(`id_rol`)
)
ENGINE = InnoDB;

-- Table productos
DROP TABLE IF EXISTS `productos`;

CREATE TABLE IF NOT EXISTS `productos`(
  `id_producto` INT PRIMARY KEY AUTO_INCREMENT,
  `nombre` VARCHAR(60) NOT NULL,
  `descripcion` TEXT NOT NULL,
  `cantidad` INT NOT NULL DEFAULT 0,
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
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`),
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
)
ENGINE = InnoDB;

-- Table commentarios
DROP TABLE IF EXISTS `comentarios`;

CREATE TABLE IF NOT EXISTS `comentarios`(
  `id_comentario` INT PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` INT,
  `id_producto` INT,
  `clasificacion` TINYINT CHECK(`clasificacion` >= 1 AND `clasificacion` <= 5) NOT NULL,
  `comentario` TEXT NULL,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`),
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
)
ENGINE = InnoDB;



