-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema agendoEloquent
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema agendoEloquent
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `agendoEloquent` DEFAULT CHARACTER SET utf8 ;
-- -----------------------------------------------------
-- Schema agendoeloquent
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema agendoeloquent
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `agendoeloquent` DEFAULT CHARACTER SET utf8mb4 ;
USE `agendoEloquent` ;

-- -----------------------------------------------------
-- Table `agendoEloquent`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `agendoEloquent`.`usuario` (
  `id` INT NOT NULL,
  `nombre` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `password` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `usuariocol_UNIQUE` (`email` ASC) )
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `agendoEloquent`.`contacto`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `agendoEloquent`.`contacto` (
  `contacto_id` INT NOT NULL,
  `nombre` VARCHAR(255) NULL,
  `telefono` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `usuario_id` INT NOT NULL,
  PRIMARY KEY (`contacto_id`),
  INDEX `fk_contacto_usuario_idx` (`usuario_id` ASC) ,
  CONSTRAINT `fk_contacto_usuario`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `agendoEloquent`.`usuario` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

USE `agendoeloquent` ;

-- -----------------------------------------------------
-- Table `agendoeloquent`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `agendoeloquent`.`usuario` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `nombre` (`nombre` ASC) ,
  UNIQUE INDEX `email` (`email` ASC) )
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4;


-- -----------------------------------------------------
-- Table `agendoeloquent`.`contacto`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `agendoeloquent`.`contacto` (
  `contacto_id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(255) NOT NULL,
  `telefono` VARCHAR(255) NOT NULL,
  `usuario_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`contacto_id`),
  INDEX `fk_contacto_usuario` (`usuario_id` ASC) ,
  CONSTRAINT `fk_contacto_usuario`
    FOREIGN KEY (`usuario_id`)
    REFERENCES `agendoeloquent`.`usuario` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
