-- ============================================================
-- MIGRAÇÃO: Adicionar foto e campos de perfil
-- Execute este script no phpMyAdmin após importar o banco principal
-- ============================================================

USE `conecta_emprego`;

-- Adiciona foto e bio na tabela candidatos
ALTER TABLE `candidatos`
    ADD COLUMN `foto`      VARCHAR(255) DEFAULT NULL AFTER `nome`,
    ADD COLUMN `bio`       TEXT         DEFAULT NULL AFTER `foto`,
    ADD COLUMN `linkedin`  VARCHAR(255) DEFAULT NULL AFTER `bio`,
    ADD COLUMN `github`    VARCHAR(255) DEFAULT NULL AFTER `linkedin`,
    ADD COLUMN `portfolio` VARCHAR(255) DEFAULT NULL AFTER `github`;

-- Adiciona foto na tabela empresas
ALTER TABLE `empresas`
    ADD COLUMN `foto`    VARCHAR(255) DEFAULT NULL AFTER `nome`,
    ADD COLUMN `website` VARCHAR(255) DEFAULT NULL AFTER `area_atuacao`,
    ADD COLUMN `fundacao` YEAR         DEFAULT NULL AFTER `website`,
    ADD COLUMN `porte`   ENUM('mei','pequena','media','grande') DEFAULT NULL AFTER `fundacao`;
