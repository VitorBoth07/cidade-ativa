-- ============================================================
-- Cidade Ativa — Criação das tabelas
-- Este arquivo é executado automaticamente pelo MySQL na
-- primeira vez que o container do banco é iniciado.
-- ============================================================

CREATE DATABASE IF NOT EXISTS cidade_ativa
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cidade_ativa;

-- Garante que os acentos sejam gravados corretamente (UTF-8)
SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Tabela usuario
-- Guarda os cidadãos e os administradores do sistema.
-- O campo "tipo" define o nível de acesso.
-- A senha é armazenada criptografada (password_hash do PHP).
-- ------------------------------------------------------------
CREATE TABLE usuario (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nome          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  senha         VARCHAR(255) NOT NULL,
  telefone      VARCHAR(20)  NULL,
  tipo          ENUM('usuario', 'administrador') NOT NULL DEFAULT 'usuario',
  data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela categoria
-- Tipos de problema (Infraestrutura, Saneamento...).
-- "icone" guarda o ícone que o administrador escolhe numa
-- lista pronta (sem digitar código), exibido nas telas.
-- ------------------------------------------------------------
CREATE TABLE categoria (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(100) NOT NULL UNIQUE,
  descricao VARCHAR(255) NULL,
  icone     VARCHAR(50)  NOT NULL DEFAULT 'bi-tag'
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela status_denuncia
-- Situações possíveis de uma denúncia (Pendente, Resolvida...).
-- ------------------------------------------------------------
CREATE TABLE status_denuncia (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela denuncia
-- Problema urbano registrado por um usuário.
-- latitude/longitude são opcionais (preenchidas pelo botão
-- "Usar minha localização").
-- Se o usuário excluir a conta, a denúncia continua existindo,
-- mas o usuario_id vira NULL (ON DELETE SET NULL).
-- Não é possível apagar uma categoria ou status que esteja
-- sendo usado por alguma denúncia (ON DELETE RESTRICT).
-- ------------------------------------------------------------
CREATE TABLE denuncia (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  titulo       VARCHAR(150) NOT NULL,
  descricao    TEXT         NOT NULL,
  endereco     VARCHAR(255) NULL,
  bairro       VARCHAR(100) NOT NULL,
  latitude     DECIMAL(10,7) NULL,
  longitude    DECIMAL(10,7) NULL,
  data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usuario_id   INT NULL,
  categoria_id INT NOT NULL,
  status_id    INT NOT NULL,

  CONSTRAINT fk_denuncia_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE SET NULL,
  CONSTRAINT fk_denuncia_categoria
    FOREIGN KEY (categoria_id) REFERENCES categoria(id) ON DELETE RESTRICT,
  CONSTRAINT fk_denuncia_status
    FOREIGN KEY (status_id) REFERENCES status_denuncia(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela imagem
-- Fotos enviadas em uma denúncia (uma denúncia pode ter várias).
-- "caminho" é o nome do arquivo salvo em backend/uploads.
-- Se a denúncia for apagada, as imagens também são (CASCADE).
-- ------------------------------------------------------------
CREATE TABLE imagem (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  caminho     VARCHAR(255) NOT NULL,
  denuncia_id INT NOT NULL,

  CONSTRAINT fk_imagem_denuncia
    FOREIGN KEY (denuncia_id) REFERENCES denuncia(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela comentario
-- Comentários feitos por usuários autenticados em uma denúncia.
-- ------------------------------------------------------------
CREATE TABLE comentario (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  texto           TEXT NOT NULL,
  data_comentario DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usuario_id      INT NULL,
  denuncia_id     INT NOT NULL,

  CONSTRAINT fk_comentario_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE SET NULL,
  CONSTRAINT fk_comentario_denuncia
    FOREIGN KEY (denuncia_id) REFERENCES denuncia(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabela historico_status
-- Registra cada mudança de status de uma denúncia:
-- qual foi o novo status, QUEM fez a alteração (o próprio
-- cidadão ao criar, ou o administrador que moderou), quando
-- e uma observação opcional (ex.: motivo da remoção).
-- ------------------------------------------------------------
CREATE TABLE historico_status (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  denuncia_id    INT NOT NULL,
  status_id      INT NOT NULL,
  usuario_id     INT NULL,
  observacao     VARCHAR(255) NULL,
  data_alteracao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_historico_denuncia
    FOREIGN KEY (denuncia_id) REFERENCES denuncia(id) ON DELETE CASCADE,
  CONSTRAINT fk_historico_status
    FOREIGN KEY (status_id) REFERENCES status_denuncia(id) ON DELETE RESTRICT,
  CONSTRAINT fk_historico_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE SET NULL
) ENGINE=InnoDB;
