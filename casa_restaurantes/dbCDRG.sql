SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `casa_restaurantes` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `casa_restaurantes`;

-- Tabla de Admins
CREATE TABLE `admin` (
  `id_admin` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nom_admin` VARCHAR(50) NOT NULL,
  `correo_admin` VARCHAR(100) NOT NULL UNIQUE,
  `clave_admin` VARCHAR(255) NOT NULL
);

-- Tabla de Usuarios
CREATE TABLE `usuario` (
  `id_user` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nom_user` VARCHAR(50) NOT NULL,
  `correo_user` VARCHAR(100) NOT NULL UNIQUE,
  `clave_user` VARCHAR(255) NOT NULL 
);

-- Tabla de Restaurantes
CREATE TABLE `restaurante` (
  `id_rest` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nom_rest` VARCHAR(50) NOT NULL,
  `direc_rest` VARCHAR(100),
  `num_rest` VARCHAR(20),
  `foto` VARCHAR(255)
);

-- Tabla de Sugerencias
CREATE TABLE `sugerencias` (
  `id_sugerencia` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `comentario_sugerencia` TEXT NOT NULL,
  `id_user` INT(11) NOT NULL,
  `fecha_sugerencia` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_user`) REFERENCES `usuario`(`id_user`)
);

COMMIT;
