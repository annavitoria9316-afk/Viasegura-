-- Via Segura (CTB na prática) — banco de dados
-- Rodar com: mysql -u root -p < database/via_segura_db.sql
-- ATENÇÃO: apaga e recria as tabelas.

CREATE DATABASE IF NOT EXISTS via_segura_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON via_segura_db.* TO 'ctb'@'localhost';
USE via_segura_db;

DROP TABLE IF EXISTS respostas_simulado, simulados, questoes, conteudos, temas, usuarios;

CREATE TABLE usuarios (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    sobrenome        VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,                -- RN001
    cpf              CHAR(11)     NOT NULL UNIQUE,                -- RN001, RN002
    data_nascimento  DATE         NOT NULL,
    senha_hash       VARCHAR(255) NOT NULL,                       -- RNF001
    perfil           ENUM('aluno','instrutor') NOT NULL DEFAULT 'aluno'  -- RN005
);

CREATE TABLE temas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL UNIQUE,
    descricao  TEXT
);

CREATE TABLE conteudos (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tema_id       INT UNSIGNED NOT NULL,
    autor_id      INT UNSIGNED NOT NULL,
    titulo        VARCHAR(200) NOT NULL,
    tipo          ENUM('videoaula','dica','artigo') NOT NULL,
    texto         TEXT,
    video_url     VARCHAR(255),
    situacao      ENUM('rascunho','publicado') NOT NULL DEFAULT 'rascunho',  -- RN006
    publicado_em  DATETIME,
    FOREIGN KEY (tema_id)  REFERENCES temas(id),                  -- RN007
    FOREIGN KEY (autor_id) REFERENCES usuarios(id)                -- RN013
);

CREATE TABLE questoes (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tema_id        INT UNSIGNED NOT NULL,
    enunciado      TEXT NOT NULL,
    alternativa_a  VARCHAR(500) NOT NULL,
    alternativa_b  VARCHAR(500) NOT NULL,
    alternativa_c  VARCHAR(500) NOT NULL,
    alternativa_d  VARCHAR(500) NOT NULL,
    correta        CHAR(1) NOT NULL CHECK (correta IN ('A','B','C','D')),  -- RN008
    explicacao     TEXT NOT NULL,
    FOREIGN KEY (tema_id) REFERENCES temas(id)                    -- RN007
);

CREATE TABLE simulados (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED NOT NULL,
    tema_id         INT UNSIGNED,                                 -- NULL = todos os temas
    total_questoes  TINYINT UNSIGNED NOT NULL DEFAULT 10,
    acertos         TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nota            DECIMAL(4,2) NOT NULL DEFAULT 0 CHECK (nota BETWEEN 0 AND 10),  -- RN010
    feito_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,  -- RN013
    FOREIGN KEY (tema_id)    REFERENCES temas(id) ON DELETE SET NULL
);

CREATE TABLE respostas_simulado (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    simulado_id       INT UNSIGNED NOT NULL,
    questao_id        INT UNSIGNED NOT NULL,
    resposta_marcada  CHAR(1),                                    -- NULL = em branco (RN010)
    acertou           BOOLEAN NOT NULL DEFAULT FALSE,
    UNIQUE (simulado_id, questao_id),
    FOREIGN KEY (simulado_id) REFERENCES simulados(id) ON DELETE CASCADE,
    FOREIGN KEY (questao_id)  REFERENCES questoes(id) ON DELETE CASCADE
);

-- Instrutor inicial: instrutor@viasegura.local / instrutor123 (trocar depois)
INSERT INTO usuarios (nome, sobrenome, email, cpf, data_nascimento, senha_hash, perfil) VALUES
('Instrutor', 'Padrão', 'instrutor@viasegura.local', '52998224725', '1990-01-01',
 '$2y$10$jjF3dVjxjNTvaelmg3vdaeLgEr3./eKDf8oPzQ/dMiFskkLmOELYC', 'instrutor');

INSERT INTO temas (nome, descricao) VALUES
('Sinalização',        'Placas, marcas viárias, semáforos e gestos do agente de trânsito'),
('Infrações',          'Infrações, penalidades, multas e pontuação na CNH'),
('Direção defensiva',  'Técnicas para evitar acidentes e conduzir com segurança'),
('Primeiros socorros', 'Como agir em caso de acidente até a chegada do socorro');
