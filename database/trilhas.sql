-- Trilhas de aulas
-- Rodar depois de seed_conteudos.sql. Pode ser importado mais de uma vez.
USE via_segura_db;

CREATE TABLE IF NOT EXISTS trilhas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo     VARCHAR(150) NOT NULL,
    descricao  TEXT NULL,
    tema_id    INT UNSIGNED NULL,
    publicada  TINYINT(1) NOT NULL DEFAULT 0,
    criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tema_id) REFERENCES temas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS trilha_aulas (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    trilha_id    INT UNSIGNED NOT NULL,
    conteudo_id  INT UNSIGNED NOT NULL,
    ordem        INT UNSIGNED NOT NULL,
    UNIQUE (trilha_id, conteudo_id),
    FOREIGN KEY (trilha_id)   REFERENCES trilhas(id) ON DELETE CASCADE,
    FOREIGN KEY (conteudo_id) REFERENCES conteudos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS progresso_aulas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT UNSIGNED NOT NULL,
    trilha_aula_id  INT UNSIGNED NOT NULL,
    concluida_em    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (usuario_id, trilha_aula_id),
    FOREIGN KEY (usuario_id)     REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (trilha_aula_id) REFERENCES trilha_aulas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Trilhas de exemplo: cada uma só é criada se ainda não existir uma com o mesmo título.
-- As aulas são buscadas pelo título do conteúdo, na ordem do FIELD.
SET @ja_existe = (SELECT COUNT(*) FROM trilhas WHERE titulo = 'Sinalização do zero');

INSERT INTO trilhas (titulo, descricao, tema_id, publicada)
SELECT 'Sinalização do zero', 'Comece pelas placas, entenda o semáforo e aprenda qual sinal vale mais.',
       (SELECT id FROM temas WHERE nome = 'Sinalização'), 1
FROM DUAL WHERE @ja_existe = 0;

SET @trilha = LAST_INSERT_ID();

INSERT INTO trilha_aulas (trilha_id, conteudo_id, ordem)
SELECT @trilha, MIN(id), FIELD(titulo, 'Placas de regulamentação e de advertência',
                                       'O que significa cada cor do semáforo',
                                       'A ordem de prevalência da sinalização') AS posicao
FROM conteudos
WHERE situacao = 'publicado' AND @ja_existe = 0
GROUP BY titulo
HAVING posicao > 0;

SET @ja_existe = (SELECT COUNT(*) FROM trilhas WHERE titulo = 'Dirigindo com segurança');

INSERT INTO trilhas (titulo, descricao, tema_id, publicada)
SELECT 'Dirigindo com segurança', 'Aprenda a evitar acidentes com a direção defensiva.',
       (SELECT id FROM temas WHERE nome = 'Direção defensiva'), 1
FROM DUAL WHERE @ja_existe = 0;

SET @trilha = LAST_INSERT_ID();

INSERT INTO trilha_aulas (trilha_id, conteudo_id, ordem)
SELECT @trilha, MIN(id), FIELD(titulo, 'Os elementos da direção defensiva',
                                       'Mantenha distância do veículo da frente',
                                       'Questões comentadas de direção defensiva') AS posicao
FROM conteudos
WHERE situacao = 'publicado' AND @ja_existe = 0
GROUP BY titulo
HAVING posicao > 0;
