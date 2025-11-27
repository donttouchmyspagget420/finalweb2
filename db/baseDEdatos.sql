-- Generado con intelegencia natural
-- Amangeldiuly Madi && Pardo Katia 2025

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- Schema base
DROP SCHEMA IF EXISTS `base`; 

CREATE SCHEMA IF NOT EXISTS `base` DEFAULT CHARACTER SET utf8;
SHOW WARNING;
USE `base`;

-- Table usuarios
DROP TABLE IF EXISTS `usuarios`;
SHOW WARNING;

CREATE TABLE IF NOT EXISTS `usuarios`(
  `id_usuario` INT PRIMARY KEY AUTO_INCREMENT,
  `correo` VARCHAR(255) NOT NULL UNIQUE,
  `usuario` VARCHAR(45) NOT NULL UNIQUE,
  `nombre` VARCHAR(45) NOT NULL,
  `clave` VARCHAR(255) NOT NULL,
)
ENGINE = InnoDB;
SHOW WARNING;

-- Table productos
DROP TABLE IF EXISTS `productos`;
SHOW WARNING;

CREATE TABLE IF NOT EXISTS `productos`(
  `id_producto` INT PRIMARY KEY AUTO_INCREMENT,
  `nombre` VARCHAR(60) NOT NULL,
  `descripcion` TEXT NULL,
  `cantidad` INT NOT NULL DEFAULT 0,
  `precio` INT NOT NULL,
  `id_usuario` INT,
  `id_rol` INT,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`)
  FOREIGN KEY(`id_rol`) REFERENCES `roles`(`id_rol`)
)
ENGINE = InnoDB;
SHOW WARNING;

-- Table roles
DROP TABLE IF EXISTS `roles`;
SHOW WARNING;

CREATE TABLE IF NOT EXISTS `roles`(
  `id_rol` INT PRIMARY KEY AUTO_INCREMENT,
)
ENGINE = InnoDB;
SHOW WARNING;

-- Table operaciones
DROP TABLE IF EXISTS `operaciones`;
SHOW WARNING;

CREATE TABLE IF NOT EXISTS `operaciones`(
  `id_operacion` INT PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` INT,
  `id_producto` INT,
  `total` INT NOT NULL,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`),
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
)
ENGINE = InnoDB;
SHOW WARNING;

-- Table commentarios
DROP TABLE IF EXISTS `comentarios`;
SHOW WARNING;

CREATE TABLE IF NOT EXISTS `comentarios`(
  `id_commentario` INT PRIMARY KEY AUTO_INCREMENT,
  `id_usuario` INT,
  `id_producto` INT,
  `clasificacion` TINYINT CHECK(`clasificacion` >= 1 AND `clasificacion` <= 5),
  `commentario` TEXT NULL,
  FOREIGN KEY(`id_usuario`) REFERENCES `usuarios`(`id_usuario`),
  FOREIGN KEY(`id_producto`) REFERENCES `productos`(`id_producto`)
)
ENGINE = InnoDB;
SHOW WARNING;


------------------------------------------------------------------------------------------------------------------------------------------------------------------------
SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
