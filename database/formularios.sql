-- Formulários dinâmicos
-- Rodar depois de via_segura_db.sql. Pode ser importado mais de uma vez.
USE via_segura_db;

CREATE TABLE IF NOT EXISTS formularios (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo        VARCHAR(150) NOT NULL,
    descricao     TEXT NULL,
    autor_id      INT UNSIGNED NULL,
    ativo         TINYINT(1) NOT NULL DEFAULT 1,
    uma_resposta  TINYINT(1) NOT NULL DEFAULT 1,
    criado_em     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formulario_campos (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    formulario_id  INT UNSIGNED NOT NULL,
    rotulo         VARCHAR(150) NOT NULL,
    tipo           ENUM('texto','texto_longo','numero','email','data','selecao','multipla','sim_nao') NOT NULL,
    opcoes         TEXT NULL,                    -- uma opção por linha (só seleção/múltipla)
    obrigatorio    TINYINT(1) NOT NULL DEFAULT 0,
    ordem          INT UNSIGNED NOT NULL,
    FOREIGN KEY (formulario_id) REFERENCES formularios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formulario_respostas (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    formulario_id  INT UNSIGNED NOT NULL,
    usuario_id     INT UNSIGNED NOT NULL,
    enviado_em     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (formulario_id) REFERENCES formularios(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id)    REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formulario_respostas_itens (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    resposta_id  INT UNSIGNED NOT NULL,
    campo_id     INT UNSIGNED NOT NULL,
    valor        TEXT NULL,                      -- NULL = não respondeu
    FOREIGN KEY (resposta_id) REFERENCES formulario_respostas(id) ON DELETE CASCADE,
    FOREIGN KEY (campo_id)    REFERENCES formulario_campos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Formulário de exemplo: só é criado se ainda não existir um com o mesmo título
SET @ja_existe = (SELECT COUNT(*) FROM formularios WHERE titulo = 'Pesquisa de satisfação do Via Segura+');

INSERT INTO formularios (titulo, descricao, autor_id)
SELECT 'Pesquisa de satisfação do Via Segura+', 'Conte o que você achou do sistema. Leva menos de um minuto!',
       (SELECT MIN(id) FROM usuarios WHERE perfil = 'instrutor')
FROM DUAL WHERE @ja_existe = 0;

SET @form = LAST_INSERT_ID();

INSERT INTO formulario_campos (formulario_id, rotulo, tipo, opcoes, obrigatorio, ordem)
SELECT @form, 'Nome ou apelido', 'texto', NULL, 0, 1 FROM DUAL WHERE @ja_existe = 0
UNION ALL
SELECT @form, 'Que nota de 0 a 10 você dá para o sistema?', 'numero', NULL, 1, 2 FROM DUAL WHERE @ja_existe = 0
UNION ALL
SELECT @form, 'O que mais gostou?', 'multipla', 'Videoaulas\nDicas\nArtigos\nSimulados', 0, 3 FROM DUAL WHERE @ja_existe = 0
UNION ALL
SELECT @form, 'Recomendaria para um amigo?', 'sim_nao', NULL, 0, 4 FROM DUAL WHERE @ja_existe = 0;
