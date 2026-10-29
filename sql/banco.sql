-- ===== PARTE 1: banco e tabela =====
-- Em hospedagem compartilhada, crie o banco pelo painel e execute só esta parte
-- (apague as linhas CREATE DATABASE e USE, e selecione o banco no phpMyAdmin).
CREATE DATABASE IF NOT EXISTS portfolio_matheus
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE portfolio_matheus;

CREATE TABLE IF NOT EXISTS mensagens (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(100) NOT NULL,
  email     VARCHAR(150) NOT NULL,
  assunto   VARCHAR(150) NULL,
  mensagem  TEXT         NOT NULL,
  ip_hash   CHAR(64)     NULL,
  criado_em TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_criado_em (criado_em),
  INDEX idx_ip_tempo (ip_hash, criado_em)
) ENGINE=InnoDB;

