-- Configurações do site e avisos
-- Rodar depois de via_segura_db.sql. Pode ser importado mais de uma vez.
USE via_segura_db;

CREATE TABLE IF NOT EXISTS configuracoes (
    chave  VARCHAR(50) PRIMARY KEY,
    valor  TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS avisos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo     VARCHAR(120) NOT NULL,
    mensagem   TEXT NOT NULL,
    tipo       ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
    publico    ENUM('todos','alunos','instrutores') NOT NULL DEFAULT 'todos',
    ativo      TINYINT(1) NOT NULL DEFAULT 1,
    inicio     DATE NULL,                        -- NULL = já começa valendo
    fim        DATE NULL,                        -- NULL = não expira
    criado_em  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- IGNORE: não apaga o que o administrador já tiver mudado
INSERT IGNORE INTO configuracoes (chave, valor) VALUES
('nome_site',     'Via Segura+'),
('titulo_home',   'Aprenda o trânsito na prática'),
('texto_home',    'O Via Segura+ ensina o Código de Trânsito Brasileiro com conteúdos por tema e simulados com correção automática.'),
('texto_rodape',  'Via Segura+ — IF Baiano, Campus Guanambi'),
('cor_principal', '#198754');

-- Aviso de exemplo: só é criado se ainda não existir um com o mesmo título
INSERT INTO avisos (titulo, mensagem, tipo, publico)
SELECT 'Boas-vindas ao Via Segura+!', 'Estude os conteúdos e faça simulados para testar o que aprendeu.', 'success', 'todos'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM avisos WHERE titulo = 'Boas-vindas ao Via Segura+!');
