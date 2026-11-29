-- ============================================================
-- CONECTA EMPREGO - Banco de Dados
-- TCC - Curso Técnico em Informática - ETEC
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "-03:00";

CREATE DATABASE IF NOT EXISTS `conecta_emprego`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `conecta_emprego`;

-- ------------------------------------------------------------
-- Tabela: usuarios
-- Controla acesso e tipo de conta (candidato, empresa, admin)
-- ------------------------------------------------------------
CREATE TABLE `usuarios` (
  `id`         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `email`      VARCHAR(150)     NOT NULL UNIQUE,
  `senha`      VARCHAR(255)     NOT NULL,
  `tipo`       ENUM('candidato','empresa','admin') NOT NULL DEFAULT 'candidato',
  `ativo`      TINYINT(1)       NOT NULL DEFAULT 1,
  `criado_em`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidatos
-- Perfil completo do candidato (vinculado a usuarios)
-- ------------------------------------------------------------
CREATE TABLE `candidatos` (
  `id`                  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `usuario_id`          INT UNSIGNED  NOT NULL UNIQUE,
  `nome`                VARCHAR(100)  NOT NULL,
  `foto`                VARCHAR(255)  DEFAULT NULL,
  `bio`                 TEXT          DEFAULT NULL,
  `linkedin`            VARCHAR(255)  DEFAULT NULL,
  `github`              VARCHAR(255)  DEFAULT NULL,
  `portfolio`           VARCHAR(255)  DEFAULT NULL,
  `idade`               TINYINT UNSIGNED,
  `telefone`            VARCHAR(20),
  `cidade`              VARCHAR(100),
  `estado`              CHAR(2),
  -- Escolaridade (cada nível registrado individualmente)
  `fund_completo`       TINYINT(1)    NOT NULL DEFAULT 0,
  `medio_completo`      TINYINT(1)    NOT NULL DEFAULT 0,
  `tecnico`             TINYINT(1)    NOT NULL DEFAULT 0,
  `superior`            TINYINT(1)    NOT NULL DEFAULT 0,
  `pos_graduacao`       TINYINT(1)    NOT NULL DEFAULT 0,
  -- CNH
  `cnh`                 SET('A','B','AB','C','D','E') DEFAULT NULL,
  -- Veículo próprio
  `veiculo_proprio`     TINYINT(1)    NOT NULL DEFAULT 0,
  -- Disponibilidade (múltipla escolha)
  `disponibilidade`     SET('integral','meio_periodo','noturno','estagio','jovem_aprendiz','temporario','home_office','hibrido') DEFAULT NULL,
  -- Pretensão salarial
  `pretensao_salarial`  DECIMAL(10,2) DEFAULT NULL,
  -- Declaração de veracidade (LGPD / ética)
  `declarou_veracidade` TINYINT(1)    NOT NULL DEFAULT 0,
  `declarou_em`         DATETIME      DEFAULT NULL,
  -- Onboarding concluído
  `onboarding_step`     TINYINT       NOT NULL DEFAULT 1,
  `onboarding_completo` TINYINT(1)    NOT NULL DEFAULT 0,
  `criado_em`           DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidato_experiencias
-- Histórico profissional do candidato
-- ------------------------------------------------------------
CREATE TABLE `candidato_experiencias` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `candidato_id` INT UNSIGNED  NOT NULL,
  `empresa`      VARCHAR(100)  NOT NULL,
  `cargo`        VARCHAR(100)  NOT NULL,
  `tempo`        VARCHAR(50),
  `descricao`    TEXT,
  `criado_em`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`candidato_id`) REFERENCES `candidatos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidato_cursos
-- Cursos complementares do candidato
-- ------------------------------------------------------------
CREATE TABLE `candidato_cursos` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `candidato_id` INT UNSIGNED  NOT NULL,
  `nome`         VARCHAR(150)  NOT NULL,
  `instituicao`  VARCHAR(150),
  `ano`          YEAR,
  `criado_em`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`candidato_id`) REFERENCES `candidatos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: habilidades
-- Catálogo de habilidades disponíveis no sistema
-- ------------------------------------------------------------
CREATE TABLE `habilidades` (
  `id`   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100)  NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidato_habilidades
-- Habilidades que o candidato possui (many-to-many)
-- ------------------------------------------------------------
CREATE TABLE `candidato_habilidades` (
  `candidato_id`  INT UNSIGNED NOT NULL,
  `habilidade_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`candidato_id`, `habilidade_id`),
  FOREIGN KEY (`candidato_id`)  REFERENCES `candidatos`(`id`)  ON DELETE CASCADE,
  FOREIGN KEY (`habilidade_id`) REFERENCES `habilidades`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: areas
-- Catálogo de áreas de atuação
-- ------------------------------------------------------------
CREATE TABLE `areas` (
  `id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidato_areas
-- Áreas de interesse do candidato (many-to-many)
-- ------------------------------------------------------------
CREATE TABLE `candidato_areas` (
  `candidato_id` INT UNSIGNED NOT NULL,
  `area_id`      INT UNSIGNED NOT NULL,
  PRIMARY KEY (`candidato_id`, `area_id`),
  FOREIGN KEY (`candidato_id`) REFERENCES `candidatos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`area_id`)      REFERENCES `areas`(`id`)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: empresas
-- Perfil da empresa (vinculado a usuarios)
-- ------------------------------------------------------------
CREATE TABLE `empresas` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `usuario_id`    INT UNSIGNED  NOT NULL UNIQUE,
  `nome`          VARCHAR(150)  NOT NULL,
  `foto`          VARCHAR(255)  DEFAULT NULL,
  `cnpj`          VARCHAR(20)   DEFAULT NULL,
  `cidade`        VARCHAR(100)  NOT NULL,
  `estado`        CHAR(2),
  `telefone`      VARCHAR(20),
  `descricao`     TEXT,
  `area_atuacao`  VARCHAR(100),
  `website`       VARCHAR(255)  DEFAULT NULL,
  `fundacao`      YEAR          DEFAULT NULL,
  `porte`         ENUM('mei','pequena','media','grande') DEFAULT NULL,
  `aprovada`      TINYINT(1)    NOT NULL DEFAULT 0,  -- aprovação pelo admin
  `criado_em`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: vagas
-- Vagas publicadas pelas empresas
-- ------------------------------------------------------------
CREATE TABLE `vagas` (
  `id`                   INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `empresa_id`           INT UNSIGNED   NOT NULL,
  `titulo`               VARCHAR(150)   NOT NULL,
  `descricao`            TEXT           NOT NULL,
  `cidade`               VARCHAR(100)   NOT NULL,
  `estado`               CHAR(2),
  `area_id`              INT UNSIGNED   NOT NULL,
  `salario_min`          DECIMAL(10,2)  DEFAULT NULL,
  `salario_max`          DECIMAL(10,2)  DEFAULT NULL,
  `beneficios`           TEXT,
  -- Requisitos para compatibilidade
  `escolaridade_exigida` SET('fund_completo','medio_completo','tecnico','superior','pos_graduacao') DEFAULT NULL,
  `experiencia_exigida`  TINYINT(1)     NOT NULL DEFAULT 0,
  `cnh_exigida`          SET('A','B','AB','C','D','E') DEFAULT NULL,
  `veiculo_exigido`      TINYINT(1)     NOT NULL DEFAULT 0,
  `carga_horaria`        VARCHAR(50),
  `quantidade_vagas`     TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `tipo`                 SET('integral','meio_periodo','noturno','estagio','jovem_aprendiz','temporario','home_office','hibrido') DEFAULT NULL,
  `data_limite`          DATE           DEFAULT NULL,
  `status`               ENUM('ativa','encerrada','pausada') NOT NULL DEFAULT 'ativa',
  `visualizacoes`        INT UNSIGNED   NOT NULL DEFAULT 0,
  `criado_em`            DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em`        DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`empresa_id`) REFERENCES `empresas`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`area_id`)    REFERENCES `areas`(`id`)    ON DELETE RESTRICT,
  INDEX `idx_vagas_status`   (`status`),
  INDEX `idx_vagas_cidade`   (`cidade`),
  INDEX `idx_vagas_area`     (`area_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: candidaturas
-- Candidato se candidata a uma vaga
-- ------------------------------------------------------------
CREATE TABLE `candidaturas` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `candidato_id`     INT UNSIGNED NOT NULL,
  `vaga_id`          INT UNSIGNED NOT NULL,
  `compatibilidade`  TINYINT UNSIGNED DEFAULT NULL,  -- % calculada no momento
  `status`           ENUM('pendente','visualizado','aprovado','reprovado') NOT NULL DEFAULT 'pendente',
  `criado_em`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_candidatura` (`candidato_id`, `vaga_id`),
  FOREIGN KEY (`candidato_id`) REFERENCES `candidatos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`vaga_id`)      REFERENCES `vagas`(`id`)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabela: favoritos
-- Vagas salvas pelo candidato
-- ------------------------------------------------------------
CREATE TABLE `favoritos` (
  `candidato_id` INT UNSIGNED NOT NULL,
  `vaga_id`      INT UNSIGNED NOT NULL,
  `criado_em`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`candidato_id`, `vaga_id`),
  FOREIGN KEY (`candidato_id`) REFERENCES `candidatos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`vaga_id`)      REFERENCES `vagas`(`id`)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DADOS INICIAIS (seed)
-- ============================================================

-- Habilidades
INSERT INTO `habilidades` (`nome`) VALUES
  ('Pacote Office'),('Excel Avançado'),('Word'),('PowerPoint'),
  ('Informática Básica'),('Atendimento ao Cliente'),('Comunicação'),
  ('Liderança'),('Organização'),('Trabalho em Equipe'),
  ('Vendas'),('Negociação'),('Redes Sociais'),('Marketing Digital'),
  ('Programação'),('HTML/CSS'),('JavaScript'),('PHP'),('MySQL'),
  ('Python'),('Java'),('Inglês Básico'),('Inglês Intermediário'),
  ('Inglês Avançado'),('Espanhol'),('Direção Defensiva'),
  ('Operação de Empilhadeira'),('Mecânica Básica'),
  ('Eletricidade Básica'),('Segurança do Trabalho');

-- Áreas de atuação
INSERT INTO `areas` (`nome`) VALUES
  ('Administrativo'),('Tecnologia da Informação'),('Produção'),
  ('Logística'),('Comércio'),('Saúde'),('Educação'),
  ('Agronegócio'),('Atendimento'),('Vendas'),('Marketing'),
  ('Recursos Humanos'),('Financeiro'),('Jurídico'),
  ('Engenharia'),('Construção Civil'),('Alimentação'),
  ('Transporte'),('Segurança'),('Serviços Gerais');

-- Usuário administrador padrão
-- E-mail: admin@empregowl.com  |  Senha: admin123
-- ATENÇÃO: execute criar_admin.php para gerar o hash real via PHP,
-- ou use este hash (bcrypt cost 10, senha: admin123):
INSERT INTO `usuarios` (`email`, `senha`, `tipo`, `ativo`) VALUES
  ('admin@empregowl.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'admin', 1);

-- ============================================================
-- FIM DO SCRIPT
-- ============================================================
