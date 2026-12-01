-- Via Segura+ — script único para importar no phpMyAdmin (InfinityFree)
-- 1) No phpMyAdmin, selecione o banco if0_XXXXXXX_viasegura na lateral
-- 2) Aba Importar > escolha este arquivo > Executar
-- ATENÇÃO: apaga e recria todas as tabelas do sistema.
-- Login inicial: instrutor@viasegura.local / instrutor123 (troque depois)

SET NAMES utf8mb4;
SET default_storage_engine = InnoDB;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS progresso_aulas, trilha_aulas, trilhas,
    formulario_respostas_itens, formulario_respostas, formulario_campos, formularios,
    avisos, configuracoes,
    respostas_simulado, simulados, questoes, conteudos, temas, usuarios;
SET FOREIGN_KEY_CHECKS = 1;


-- ===================== via_segura_db.sql =====================
-- Via Segura (CTB na prática) — banco de dados
-- Rodar com: mysql -u root -p < database/via_segura_db.sql
-- ATENÇÃO: apaga e recria as tabelas.



CREATE TABLE usuarios (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    sobrenome        VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,                -- RN001
    cpf              CHAR(11)     NOT NULL UNIQUE,                -- RN001, RN002
    data_nascimento  DATE         NOT NULL,
    senha_hash       VARCHAR(255) NOT NULL,                       -- RNF001
    perfil           ENUM('aluno','instrutor') NOT NULL DEFAULT 'aluno'  -- RN005
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE temas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL UNIQUE,
    descricao  TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE respostas_simulado (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    simulado_id       INT UNSIGNED NOT NULL,
    questao_id        INT UNSIGNED NOT NULL,
    resposta_marcada  CHAR(1),                                    -- NULL = em branco (RN010)
    acertou           BOOLEAN NOT NULL DEFAULT FALSE,
    UNIQUE (simulado_id, questao_id),
    FOREIGN KEY (simulado_id) REFERENCES simulados(id) ON DELETE CASCADE,
    FOREIGN KEY (questao_id)  REFERENCES questoes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Instrutor inicial: instrutor@viasegura.local / instrutor123 (trocar depois)
INSERT INTO usuarios (nome, sobrenome, email, cpf, data_nascimento, senha_hash, perfil) VALUES
('Instrutor', 'Padrão', 'instrutor@viasegura.local', '52998224725', '1990-01-01',
 '$2y$10$jjF3dVjxjNTvaelmg3vdaeLgEr3./eKDf8oPzQ/dMiFskkLmOELYC', 'instrutor');

INSERT INTO temas (nome, descricao) VALUES
('Sinalização',        'Placas, marcas viárias, semáforos e gestos do agente de trânsito'),
('Infrações',          'Infrações, penalidades, multas e pontuação na CNH'),
('Direção defensiva',  'Técnicas para evitar acidentes e conduzir com segurança'),
('Primeiros socorros', 'Como agir em caso de acidente até a chegada do socorro');


-- ===================== seed_questoes.sql =====================
-- Questões de exemplo: 10 por tema
-- Rodar depois de via_segura_db.sql

-- Tema 1: Sinalização
INSERT INTO questoes (tema_id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, correta, explicacao) VALUES
(1, 'Qual é a ordem de prevalência da sinalização de trânsito?',
 'Sinais de trânsito, semáforo, agente de trânsito e normas de circulação',
 'Semáforo, agente de trânsito, sinais de trânsito e normas de circulação',
 'Agente de trânsito, semáforo, sinais de trânsito e normas de circulação',
 'Normas de circulação, sinais de trânsito, semáforo e agente de trânsito',
 'C', 'Pelo art. 89 do CTB, as ordens do agente prevalecem sobre todas as outras; depois vêm o semáforo, os demais sinais e as normas de circulação.'),
(1, 'A maioria das placas de regulamentação tem qual formato e quais cores?',
 'Circular, com fundo branco e borda vermelha',
 'Losango, com fundo amarelo e borda preta',
 'Retangular, com fundo azul e letras brancas',
 'Retangular, com fundo verde e letras brancas',
 'A', 'As placas de regulamentação são, em geral, circulares, brancas e com borda vermelha. As exceções de formato são Parada obrigatória e Dê a preferência.'),
(1, 'Qual é a finalidade das placas de advertência?',
 'Informar a distância até as próximas cidades',
 'Impor proibições e obrigações aos condutores',
 'Indicar a localização de serviços próximos à via',
 'Alertar sobre condições potencialmente perigosas à frente',
 'D', 'As placas de advertência avisam sobre perigos, obstáculos ou restrições adiante, para o condutor ajustar a forma de dirigir.'),
(1, 'A placa octogonal vermelha de Parada obrigatória determina que o condutor:',
 'Reduza a velocidade e pare somente se houver pedestres',
 'Pare o veículo antes de entrar ou cruzar a via, mesmo sem ver outros veículos',
 'Pare somente se houver veículo se aproximando pela direita',
 'Buzine e siga, se a via estiver livre',
 'B', 'A placa R-1 obriga a parar sempre. Depois de parar, o condutor só segue quando for seguro.'),
(1, 'Na sinalização horizontal, a linha amarela no meio da pista serve para:',
 'Separar fluxos de veículos de sentidos opostos',
 'Separar faixas de mesmo sentido',
 'Delimitar vagas de pessoas com deficiência',
 'Indicar faixa exclusiva de bicicletas',
 'A', 'A cor amarela separa movimentos de sentidos opostos. A cor branca é usada para separar faixas de mesmo sentido.'),
(1, 'Em uma via de mão dupla, a linha amarela dupla e contínua indica que:',
 'A ultrapassagem é permitida somente de dia',
 'A ultrapassagem é permitida nos dois sentidos',
 'A ultrapassagem é proibida nos dois sentidos',
 'A ultrapassagem é proibida somente para caminhões',
 'C', 'A linha dupla contínua amarela proíbe a ultrapassagem e a transposição para a faixa contrária nos dois sentidos, salvo para acesso a lotes lindeiros.'),
(1, 'O que o condutor deve fazer ao ver a luz amarela do semáforo de veículos?',
 'Acelerar para passar antes do vermelho',
 'Parar o veículo, salvo se isso trouxer risco à segurança',
 'Buzinar e manter a mesma velocidade',
 'Seguir normalmente, pois a preferência ainda é dele',
 'B', 'O amarelo avisa que o vermelho está próximo. O condutor deve parar, a não ser que já não consiga fazer isso com segurança.'),
(1, 'O agente de trânsito está com o braço levantado verticalmente e a palma da mão para a frente. Esse gesto significa:',
 'Diminuir a marcha, somente para quem vem de frente',
 'Seguir em frente, para os veículos à direita',
 'Parada obrigatória, somente para veículos pesados',
 'Parada obrigatória para todos os veículos',
 'D', 'Esse gesto manda parar os veículos de todas as direções. Quem já está dentro da interseção deve completar a passagem, para não bloqueá-la.'),
(1, 'Um silvo breve do apito do agente de trânsito significa:',
 'Pare',
 'Diminua a marcha',
 'Siga',
 'Estacione no acostamento',
 'C', 'Um silvo breve significa siga, dois silvos breves significam pare e um silvo longo significa diminuir a marcha.'),
(1, 'Qual é a cor de fundo usada nas placas de sinalização temporária de obras, com função de advertência?',
 'Laranja',
 'Azul',
 'Marrom',
 'Verde',
 'A', 'A cor laranja identifica a sinalização temporária de advertência, como a usada em trechos com obras na via.');

-- Tema 2: Infrações
INSERT INTO questoes (tema_id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, correta, explicacao) VALUES
(2, 'Segundo o CTB, como as infrações de trânsito são classificadas pela gravidade?',
 'Leve, média, grave e gravíssima',
 'Simples, moderada, séria e extrema',
 'Baixa, intermediária, alta e máxima',
 'Primária, secundária, terciária e reincidente',
 'A', 'O art. 258 do CTB divide as infrações em quatro categorias: leve, média, grave e gravíssima.'),
(2, 'Quantos pontos correspondem a uma infração gravíssima?',
 '3 pontos',
 '4 pontos',
 '5 pontos',
 '7 pontos',
 'D', 'Pelo art. 259 do CTB, a infração gravíssima vale 7 pontos; a grave, 5; a média, 4; e a leve, 3.'),
(2, 'Dirigir sob a influência de álcool é infração:',
 'Média, punida somente com multa',
 'Grave, punida com advertência por escrito',
 'Gravíssima, com multa e suspensão do direito de dirigir',
 'Leve, quando a quantidade ingerida é pequena',
 'C', 'O art. 165 do CTB classifica a conduta como gravíssima, com multa agravada e suspensão do direito de dirigir.'),
(2, 'O condutor que se recusa a fazer o teste do bafômetro em uma fiscalização:',
 'Não sofre consequência, se não parecer embriagado',
 'Comete infração gravíssima, sujeita a multa e suspensão do direito de dirigir',
 'Recebe somente uma orientação verbal do agente',
 'Comete infração leve, sem outras penalidades',
 'B', 'O art. 165-A do CTB trata a recusa como infração gravíssima, com multa agravada e suspensão do direito de dirigir.'),
(2, 'Dirigir segurando ou manuseando o telefone celular é infração:',
 'Leve',
 'Média',
 'Grave',
 'Gravíssima',
 'D', 'O parágrafo único do art. 252 do CTB classifica como gravíssima a conduta de segurar ou manusear o celular ao dirigir.'),
(2, 'Deixar o condutor ou o passageiro de usar o cinto de segurança é infração:',
 'Leve',
 'Grave',
 'Média',
 'Gravíssima',
 'B', 'Pelo art. 167 do CTB, a falta do cinto é infração grave, e o veículo fica retido até que o cinto seja colocado.'),
(2, 'Em um local sem permissão de livre conversão à direita, avançar o sinal vermelho do semáforo é infração:',
 'Gravíssima',
 'Grave',
 'Média',
 'Leve',
 'A', 'O art. 208 do CTB classifica o avanço do sinal vermelho como infração gravíssima.'),
(2, 'Deixar de indicar com antecedência, por gesto de braço ou luz indicadora, uma mudança de direção ou de faixa é infração:',
 'Leve',
 'Média',
 'Grave',
 'Gravíssima',
 'C', 'Pelo art. 196 do CTB, deixar de sinalizar a manobra com antecedência é infração grave.'),
(2, 'Transitar em velocidade superior à máxima permitida em mais de 50% é infração:',
 'Média, punida com multa',
 'Gravíssima, com multa e suspensão do direito de dirigir',
 'Grave, punida com multa',
 'Leve, punida com advertência por escrito',
 'B', 'O art. 218, inciso III, do CTB prevê infração gravíssima, com multa agravada e suspensão do direito de dirigir.'),
(2, 'Qual das opções é uma medida administrativa, e não uma penalidade, segundo o CTB?',
 'Multa',
 'Cassação da carteira de habilitação',
 'Suspensão do direito de dirigir',
 'Remoção do veículo',
 'D', 'A remoção do veículo está entre as medidas administrativas do art. 269. As outras opções são penalidades do art. 256.');

-- Tema 3: Direção defensiva
INSERT INTO questoes (tema_id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, correta, explicacao) VALUES
(3, 'O que é direção defensiva?',
 'Dirigir sempre abaixo da metade da velocidade permitida',
 'Dirigir de modo a prevenir acidentes, apesar dos erros dos outros e das condições adversas',
 'Dirigir exigindo a própria preferência em qualquer situação',
 'Dirigir somente em vias conhecidas e durante o dia',
 'B', 'O condutor defensivo prevê situações de risco e age antes para evitar acidentes, mesmo quando o erro é de outra pessoa.'),
(3, 'Quais são os elementos básicos da direção defensiva?',
 'Conhecimento, atenção, previsão, decisão e habilidade',
 'Força, rapidez, coragem, reflexo e experiência',
 'Multa, fiscalização, educação, engenharia e socorro',
 'Freio, embreagem, acelerador, direção e câmbio',
 'A', 'Esses cinco elementos ajudam o condutor a perceber o risco, escolher a melhor ação e executá-la com segurança.'),
(3, 'Para que serve manter distância de segurança do veículo da frente?',
 'Para economizar a bateria do veículo',
 'Para facilitar a ultrapassagem pela direita',
 'Para ter tempo e espaço de reagir e parar sem colidir',
 'Para impedir que outros veículos mudem de faixa',
 'C', 'A distância de segurança dá ao condutor espaço para perceber o perigo, reagir e frear. Ela deve aumentar em condições adversas.'),
(3, 'A distância que o veículo percorre desde que o condutor percebe o perigo até a parada total é chamada de:',
 'Distância de reação',
 'Distância de frenagem',
 'Distância de seguimento',
 'Distância de parada',
 'D', 'A distância de parada é a soma da distância de reação com a distância de frenagem.'),
(3, 'O que o condutor deve fazer ao perceber que o veículo está aquaplanando?',
 'Tirar o pé do acelerador aos poucos e manter o volante firme, sem frear bruscamente',
 'Frear com força e puxar o freio de mão',
 'Acelerar para sair logo da água',
 'Virar o volante rapidamente para os dois lados',
 'A', 'Reduzir a aceleração ajuda os pneus a voltarem ao contato com o solo. Freadas e movimentos bruscos podem causar a perda do controle.'),
(3, 'Ao dirigir sob neblina, qual é a atitude correta?',
 'Usar luz alta e aumentar a velocidade para sair do trecho',
 'Ligar o pisca-alerta e continuar na mesma velocidade',
 'Usar luz baixa, reduzir a velocidade e aumentar a distância do veículo da frente',
 'Apagar os faróis para evitar reflexos',
 'C', 'A luz alta reflete na neblina e piora a visão. O certo é usar luz baixa, reduzir a velocidade e manter mais distância.'),
(3, 'Qual é a forma segura de fazer uma curva?',
 'Entrar em velocidade alta e frear no meio da curva',
 'Reduzir a velocidade antes da curva e mantê-la compatível com o trecho',
 'Passar em ponto morto para economizar combustível',
 'Usar a faixa contrária para abrir mais a curva',
 'B', 'A velocidade deve ser reduzida antes da curva, pois frear bruscamente dentro dela pode fazer o veículo derrapar.'),
(3, 'Ponto cego é:',
 'O trecho da via sem iluminação pública',
 'A parte da pista encoberta pela neblina',
 'O local onde é proibido estacionar',
 'A área ao redor do veículo que o condutor não vê pelos espelhos',
 'D', 'Nem toda a área em volta do veículo aparece nos espelhos, por isso é preciso conferir o ponto cego antes de mudar de faixa.'),
(3, 'Ao perceber sonolência durante uma viagem, o condutor deve:',
 'Parar em local seguro e descansar antes de seguir',
 'Abrir a janela e aumentar a velocidade para chegar logo',
 'Ligar o som mais alto e continuar a viagem',
 'Tomar café e dirigir até o destino sem parar',
 'A', 'O sono diminui a atenção e os reflexos. A única forma segura de resolver o problema é parar e descansar.'),
(3, 'Ao passar por um ciclista ou ultrapassá-lo, o condutor do carro deve:',
 'Buzinar continuamente até o ciclista sair da via',
 'Passar o mais perto possível para não invadir a outra faixa',
 'Reduzir a velocidade e guardar distância lateral de um metro e meio',
 'Acelerar para que a passagem seja rápida',
 'C', 'O CTB exige distância lateral de um metro e meio da bicicleta (art. 201) e velocidade compatível com a segurança (art. 220).');

-- Tema 4: Primeiros socorros
INSERT INTO questoes (tema_id, enunciado, alternativa_a, alternativa_b, alternativa_c, alternativa_d, correta, explicacao) VALUES
(4, 'Ao chegar a um local de acidente, qual deve ser a primeira preocupação de quem vai ajudar?',
 'Retirar logo as vítimas de dentro dos veículos',
 'Garantir a própria segurança e sinalizar o local',
 'Anotar as placas dos veículos envolvidos',
 'Oferecer água às vítimas conscientes',
 'B', 'Quem ajuda não pode virar outra vítima. Antes de tudo, é preciso ficar seguro e sinalizar o local para evitar novos acidentes.'),
(4, 'Qual é o número de telefone do SAMU?',
 '190',
 '191',
 '193',
 '192',
 'D', 'O SAMU atende pelo 192. O 190 é da Polícia Militar, o 191 é da Polícia Rodoviária Federal e o 193 é do Corpo de Bombeiros.'),
(4, 'Por que não se deve movimentar uma vítima de acidente sem necessidade?',
 'Porque o movimento pode agravar lesões, principalmente na coluna',
 'Porque a vítima precisa ficar no local até a chegada do seguro',
 'Porque a vítima sempre estará inconsciente',
 'Porque somente a polícia pode tocar na vítima',
 'A', 'O movimento pode agravar lesões, inclusive na coluna. A vítima só deve ser movida por leigos se houver perigo imediato, como incêndio.'),
(4, 'Qual é a primeira medida para controlar um sangramento externo intenso em um ferimento sem objeto preso?',
 'Jogar álcool sobre o ferimento',
 'Colocar pó de café ou pomada no local',
 'Fazer pressão direta sobre o ferimento com um pano limpo',
 'Lavar o ferimento e deixá-lo descoberto',
 'C', 'A pressão direta e firme com pano ou gaze limpa ajuda a conter o sangramento até a chegada do socorro.'),
(4, 'Em um acidente com motociclista, qual é a orientação para leigos sobre o capacete da vítima?',
 'Retirar sempre, para facilitar a respiração',
 'Não retirar e aguardar o socorro especializado',
 'Retirar somente se a vítima estiver consciente',
 'Girar o capacete para conferir se há ferimentos',
 'B', 'A retirada sem técnica pode agravar lesões na cabeça e no pescoço. Por isso, deve ficar a cargo do socorro especializado.'),
(4, 'Um objeto está cravado no corpo da vítima. O que se deve fazer?',
 'Retirar o objeto rapidamente e cobrir o ferimento',
 'Empurrar o objeto para estancar o sangue',
 'Girar o objeto com cuidado até soltá-lo',
 'Não retirar, evitar que o objeto se mova e aguardar o socorro',
 'D', 'O objeto pode estar contendo o sangramento. Retirá-lo pode causar hemorragia grave e piorar a lesão.'),
(4, 'Como agir diante de uma suspeita de fratura em um braço da vítima?',
 'Puxar o braço para colocar o osso no lugar',
 'Massagear o local para aliviar a dor',
 'Manter o braço imóvel, na posição em que está, e aguardar o socorro',
 'Pedir para a vítima mexer o braço várias vezes',
 'C', 'Movimentar ou tentar alinhar o osso pode agravar a lesão. O membro deve ficar imóvel até o atendimento.'),
(4, 'Qual é o cuidado inicial adequado para uma pequena queimadura causada pelo calor?',
 'Resfriar o local com água corrente em temperatura ambiente',
 'Passar pasta de dente ou manteiga',
 'Furar as bolhas com um objeto limpo',
 'Aplicar gelo diretamente sobre a pele',
 'A', 'A água corrente em temperatura ambiente resfria a pele e alivia a dor. Pomadas caseiras e gelo podem piorar a lesão.'),
(4, 'O que fazer ao ajudar uma pessoa que está tendo uma convulsão?',
 'Segurar os braços e as pernas com força',
 'Colocar um pano ou colher dentro da boca',
 'Jogar água no rosto da pessoa',
 'Afastar objetos perigosos, proteger a cabeça e não colocar nada na boca',
 'D', 'O importante é evitar que a pessoa se machuque. Segurar com força ou colocar algo na boca pode causar lesões.'),
(4, 'O condutor envolvido em um acidente com vítima não consegue socorrê-la diretamente por justa causa. O que o CTB exige dele?',
 'Que vá para casa e aguarde ser chamado',
 'Que solicite auxílio da autoridade pública',
 'Que deixe a vítima com as pessoas que estiverem por perto, sem chamar ajuda',
 'Que retire o seu veículo e siga viagem',
 'B', 'O art. 304 do CTB considera crime deixar de prestar socorro imediato ou, não podendo fazê-lo por justa causa, deixar de pedir auxílio à autoridade pública.');


-- ===================== seed_conteudos.sql =====================
-- Conteúdos do Via Segura+: videoaulas, dicas e artigos dos 4 temas
-- Rodar depois de via_segura_db.sql
-- Leis conferidas no texto compilado do CTB (Lei nº 9.503/1997) em planalto.gov.br
-- Marcações do texto: "## " = subtítulo, "**texto**" = destaque, "> " = caixa de atenção, "- " = item de lista

-- =====================================================================
-- Tema 1: Sinalização
-- =====================================================================
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(1, 1, 'Placas de regulamentação e de advertência', 'videoaula',
'Nesta aula do professor Ronaldo Cardoso (canal LegTransito) você vai conhecer o significado das placas de regulamentação e de advertência.

## Pontos principais
- **Placas de regulamentação** informam obrigações, proibições e restrições. Desobedecer é infração.
- Em geral são **circulares, com fundo branco e borda vermelha**. As exceções de formato são a **Parada obrigatória (octógono vermelho)** e o **Dê a preferência (triângulo com a ponta para baixo)**.
- **Placas de advertência** avisam sobre perigos à frente. Em geral são **losangos amarelos com símbolos pretos**.

> Dica de estudo: pause o vídeo a cada placa e tente dizer o significado antes do professor.',
'https://www.youtube.com/watch?v=_rgmmRpYvo0', 'publicado', NOW()),

(1, 1, 'Sinalização semafórica, por gestos e sonora', 'videoaula',
'Aula do canal LegTransito sobre os sinais luminosos (semáforos), os gestos do agente e do condutor, os apitos do agente e os dispositivos auxiliares, como cones e tachões.

## Pontos principais
- **Vermelho**: pare antes da faixa de retenção. **Amarelo**: atenção, pare se for possível fazer isso com segurança. **Verde**: siga, se o cruzamento estiver livre.
- Agente com o **braço levantado na vertical**: ordem de **parada para todos os veículos**. Quem já está no cruzamento termina a travessia.
- Apitos: **um silvo breve = siga**, **dois silvos breves = pare**, **um silvo longo = diminua a marcha**.

> As ordens do agente valem mais que o semáforo (art. 89 do CTB).',
'https://www.youtube.com/watch?v=6APZNSx2cy4', 'publicado', NOW()),

(1, 1, 'Sinalização horizontal: o que dizem as faixas no chão', 'videoaula',
'Aula do canal Auto Clique sobre a sinalização horizontal: linhas, marcas, símbolos e legendas pintados no pavimento.

## Pontos principais
- **Amarelo separa sentidos opostos**; **branco separa faixas do mesmo sentido**.
- **Linha contínua** proíbe ultrapassar e mudar de faixa. **Linha tracejada** permite, se for seguro.
- Linha **dupla contínua amarela**: ultrapassagem **proibida nos dois sentidos**.
- Faixa de pedestres e linha de retenção são **marcas transversais**: indicam onde o veículo deve parar.',
'https://www.youtube.com/watch?v=A4U_laO-Eh0', 'publicado', NOW()),

(1, 1, '50 questões de placas de trânsito comentadas', 'videoaula',
'Simulado do canal Prepara Detran, com o professor Renan Duarte, resolvendo 50 questões de placas no estilo da prova teórica.

## Como aproveitar
- Tente responder cada questão antes da correção.
- Anote as placas que você errou e revise o artigo "Sinalização de trânsito: guia completo".
- Depois, faça o simulado do tema Sinalização aqui no Via Segura+.',
'https://www.youtube.com/watch?v=5s0nbAQ3PB8', 'publicado', NOW()),

(1, 1, 'O que significa cada cor do semáforo', 'dica',
'**Vermelho**: pare antes da faixa de retenção e espere.
**Amarelo**: atenção, o sinal vai fechar. Pare, a não ser que isso coloque alguém em risco.
**Verde**: siga, mas confira antes se o cruzamento está livre.

> Mesmo com o sinal verde, espere os pedestres que ainda estão terminando a travessia. Avançar o sinal vermelho é **infração gravíssima** (art. 208 do CTB).',
NULL, 'publicado', NOW()),

(1, 1, 'A ordem de prevalência da sinalização', 'artigo',
'Às vezes duas sinalizações parecem dizer coisas diferentes. O **art. 89 do CTB** define qual delas vale mais.

## A ordem, da mais forte para a mais fraca
- 1º **Ordens do agente de trânsito**: valem mais que as normas de circulação e que qualquer outro sinal.
- 2º **Semáforo**: vale mais que as placas e as marcas no chão.
- 3º **Placas e demais sinais**: valem mais que as regras gerais do Código.
- 4º **Normas de circulação** do CTB: valem quando não há sinalização dizendo outra coisa.

## Exemplos
- Semáforo verde, mas o agente manda parar: **pare**.
- Placa de velocidade máxima de 40 km/h numa via arterial (onde a regra geral seria 60 km/h): **vale a placa**.

> Na prova do Detran essa ordem cai muito. Grave assim: **agente > semáforo > placa > regra geral**.',
NULL, 'publicado', NOW()),

(1, 1, 'Sinalização de trânsito: guia completo', 'artigo',
'A sinalização existe para organizar o trânsito e avisar o que é permitido, proibido ou perigoso. O CTB (art. 87) divide os sinais em **sete tipos**: verticais (placas), horizontais (marcas no chão), dispositivos de sinalização auxiliar, luminosos (semáforos), sonoros (apitos), gestos do agente e gestos do condutor.

## Placas (sinalização vertical)
- **Regulamentação**: obrigações e proibições. Circular, fundo branco e borda vermelha. Exceções: **Parada obrigatória** (octógono vermelho) e **Dê a preferência** (triângulo invertido).
- **Advertência**: perigos à frente. Losango amarelo com símbolo preto. Em obras, a advertência temporária usa **fundo laranja**.
- **Indicação**: orientam o caminho e informam serviços, distâncias e pontos turísticos (fundos verde, azul ou marrom).

## Marcas no chão (sinalização horizontal)
- **Amarelo**: separa fluxos de **sentidos opostos**.
- **Branco**: separa faixas do **mesmo sentido** e marca faixas de pedestres e linhas de retenção.
- **Contínua**: não pode cruzar nem ultrapassar. **Tracejada**: pode, com segurança.

## Semáforo, gestos e apitos
- O **amarelo** do semáforo pede para parar, salvo se isso trouxer risco.
- Agente com o **braço erguido na vertical**: todos param.
- **Um silvo breve** = siga; **dois silvos breves** = pare; **um silvo longo** = diminua a marcha.

> Lembre da ordem de prevalência do art. 89: **agente > semáforo > placas > normas gerais**.

Fonte: Lei nº 9.503/1997 (CTB), arts. 87 a 90, e Anexo II.',
NULL, 'publicado', NOW());

-- =====================================================================
-- Tema 2: Infrações
-- =====================================================================
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(2, 1, 'Infrações e penalidades', 'videoaula',
'Aula do professor Ronaldo Cardoso (canal LegTransito) sobre infrações e penalidades, um dos assuntos que mais caem na prova do Detran.

## Pontos principais
- Infrações são **leves, médias, graves ou gravíssimas**.
- Penalidades: **advertência por escrito, multa, suspensão do direito de dirigir, cassação da CNH e frequência obrigatória em curso de reciclagem**.
- Medidas administrativas (retenção, remoção do veículo, recolhimento da CNH) **não são penalidades**: servem para resolver a situação na hora.',
'https://www.youtube.com/watch?v=U5lgAcfo8RM', 'publicado', NOW()),

(2, 1, 'As 30 questões de infrações que mais caem', 'videoaula',
'Revisão do canal LegTransito com 30 questões comentadas sobre infrações de trânsito.

## Como aproveitar
- Antes de assistir, leia o artigo "Multas, pontos e suspensão da CNH".
- Preste atenção na **natureza de cada infração** (leve, média, grave ou gravíssima): é o que a prova mais cobra.',
'https://www.youtube.com/watch?v=pD9zEoI5nEY', 'publicado', NOW()),

(2, 1, 'O que mudou no Código de Trânsito com a Lei 14.071/2020', 'videoaula',
'Vídeo do canal LegTransito em que os professores Ronaldo Cardoso e Gleydson Mendes explicam as mudanças trazidas pela **Lei nº 14.071/2020**, em vigor desde abril de 2021.

## Mudanças que você precisa saber
- **Novos limites de pontos** para suspensão: **20, 30 ou 40 pontos** em 12 meses, conforme o número de infrações gravíssimas.
- **Validade do exame médico**: a cada **10 anos** para quem tem menos de 50 anos, **5 anos** a partir dos 50 e **3 anos** a partir dos 70.
- Crianças com **menos de 10 anos e menos de 1,45 m** andam no **banco de trás, na cadeirinha adequada**.',
'https://www.youtube.com/watch?v=zmgWlrse7yU', 'publicado', NOW()),

(2, 1, 'Lei Seca: regras, multas e impacto', 'videoaula',
'Reportagem da Band Paraná sobre a Lei Seca: o que a lei proíbe, quanto custa a multa e o efeito da tolerância zero na redução de mortes no trânsito.

## Resumo
- **Qualquer quantidade de álcool** já é infração (art. 165).
- Multa de **R$ 2.934,70** (dez vezes a gravíssima) e **suspensão do direito de dirigir por 12 meses**.
- **Recusar o bafômetro** tem a mesma punição (art. 165-A).

> Leia também o artigo "Lei Seca: tolerância zero ao álcool".',
'https://www.youtube.com/watch?v=QQWLnnBNiJQ', 'publicado', NOW()),

(2, 1, 'Celular e volante não combinam', 'dica',
'Dirigir **segurando ou manuseando o celular** é **infração gravíssima**: 7 pontos e multa de R$ 293,47 (art. 252, parágrafo único, do CTB).

Usar fone de ouvido conectado ao som ou ao celular também é infração (média).

> Programe o GPS antes de sair e deixe as mensagens para depois. Se precisar responder, **estacione em local permitido e seguro**.',
NULL, 'publicado', NOW()),

(2, 1, 'Infração, penalidade e medida administrativa', 'artigo',
'Essas três palavras aparecem juntas no CTB, mas significam coisas diferentes.

## Infração
É o **descumprimento de uma regra** do Código. Pode ser **leve, média, grave ou gravíssima** (art. 258).

## Penalidade (art. 256)
É a **punição** aplicada pela autoridade de trânsito:
- advertência por escrito;
- multa;
- suspensão do direito de dirigir;
- cassação da CNH ou da permissão para dirigir;
- frequência obrigatória em curso de reciclagem.

## Medida administrativa (art. 269)
É uma **providência para resolver a situação na hora**, não é castigo. Exemplos: **retenção do veículo** até colocar o cinto, **remoção do veículo** estacionado em local proibido e **recolhimento da CNH**.

> Pegadinha comum na prova: **remoção do veículo é medida administrativa, não penalidade**.',
NULL, 'rascunho', NULL),

(2, 1, 'Multas, pontos e suspensão da CNH', 'artigo',
'Cada infração tem uma natureza, um valor de multa e uma quantidade de pontos na habilitação.

## Valores e pontos (arts. 258 e 259 do CTB)
- **Leve**: R$ 88,38 e **3 pontos**.
- **Média**: R$ 130,16 e **4 pontos**.
- **Grave**: R$ 195,23 e **5 pontos**.
- **Gravíssima**: R$ 293,47 e **7 pontos**.

Algumas gravíssimas têm **fator multiplicador**: a multa é multiplicada por 2, 3, 5, 10, 20 ou até 60. Exemplo: dirigir alcoolizado multiplica por 10 (R$ 2.934,70).

## Quando a CNH é suspensa (art. 261)
A suspensão acontece quando o condutor soma, **em 12 meses**:
- **20 pontos**, se tiver **2 ou mais infrações gravíssimas**;
- **30 pontos**, se tiver **1 infração gravíssima**;
- **40 pontos**, se **não tiver nenhuma gravíssima**.

Quem exerce **atividade remunerada** com o veículo (motorista de aplicativo, caminhoneiro, taxista) tem o limite de **40 pontos**, qualquer que seja a natureza das infrações.

A suspensão por pontos dura **de 6 meses a 1 ano** e, se houver reincidência em 12 meses, **de 8 meses a 2 anos**.

> Algumas infrações **suspendem a CNH sozinhas**, sem precisar somar pontos. Exemplos: dirigir alcoolizado, recusar o bafômetro e passar mais de 50% acima do limite de velocidade.

Fonte: Lei nº 9.503/1997 (CTB), arts. 258, 259 e 261, com redação das Leis nº 13.281/2016 e nº 14.071/2020.',
NULL, 'publicado', NOW()),

(2, 1, 'Lei Seca: tolerância zero ao álcool', 'artigo',
'A Lei Seca (Lei nº 11.705/2008, endurecida pela Lei nº 12.760/2012) mudou o CTB para combater a mistura de álcool e direção.

## A infração (art. 165)
- **Qualquer quantidade de álcool** no organismo já caracteriza a infração. É a chamada **tolerância zero**.
- Natureza **gravíssima**, multa de **R$ 2.934,70** e **suspensão do direito de dirigir por 12 meses**.
- O veículo fica **retido** e a CNH é **recolhida**.
- Se repetir em até 12 meses, a **multa dobra**.

## Recusar o teste (art. 165-A)
Quem se recusa a fazer o bafômetro, exame clínico ou perícia recebe **a mesma punição** de quem dirige alcoolizado.

## Quando vira crime (art. 306)
Dirigir com a capacidade alterada pelo álcool é **crime**. A lei considera crime, por exemplo, ter **0,3 mg de álcool por litro de ar** no bafômetro ou **6 dg de álcool por litro de sangue**. A pena é de **6 meses a 3 anos de detenção**, além de multa e suspensão ou proibição de obter a habilitação.

A embriaguez também pode ser provada por **vídeo, testemunhas ou sinais observados pelo agente**.

> **Se beber, não dirija.** Combine antes quem vai dirigir, use transporte por aplicativo ou táxi.

Fonte: Lei nº 9.503/1997 (CTB), arts. 165, 165-A e 306.',
NULL, 'publicado', NOW()),

(2, 1, 'Limites de velocidade quando não há placa', 'artigo',
'A velocidade máxima de uma via é mostrada pela **placa de regulamentação**. Quando **não existe placa**, valem os limites do **art. 61 do CTB**.

## Vias urbanas (dentro da cidade)
- **Via de trânsito rápido**: 80 km/h.
- **Via arterial**: 60 km/h.
- **Via coletora**: 40 km/h.
- **Via local**: 30 km/h.

## Vias rurais (fora da cidade)
- **Rodovia de pista dupla**: **110 km/h** para carros, camionetas, caminhonetes e motos; **90 km/h** para os demais veículos.
- **Rodovia de pista simples**: **100 km/h** para carros, camionetas, caminhonetes e motos; **90 km/h** para os demais.
- **Estradas** (vias rurais sem pavimento): **60 km/h**.

## Excesso de velocidade (art. 218)
- Até **20% acima** do limite: infração **média**.
- De **20% a 50% acima**: infração **grave**.
- Mais de **50% acima**: infração **gravíssima**, multa multiplicada por 3 e **suspensão do direito de dirigir**.

> O limite da placa é o máximo permitido, não a velocidade obrigatória. Com chuva, neblina ou movimento intenso, **reduza**.

Fonte: Lei nº 9.503/1997 (CTB), arts. 61 e 218.',
NULL, 'publicado', NOW());

-- =====================================================================
-- Tema 3: Direção defensiva
-- =====================================================================
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(3, 1, 'Questões comentadas de direção defensiva', 'videoaula',
'Revisão do canal LegTransito com as 30 questões de direção defensiva que mais caem na prova do Detran.

## Como aproveitar
- Responda antes de ver a correção.
- Depois do vídeo, faça o simulado do tema Direção defensiva aqui no Via Segura+.',
'https://www.youtube.com/watch?v=PRWC081WpVU', 'publicado', NOW()),

(3, 1, 'Direção defensiva: preventiva, corretiva e as leis da física', 'videoaula',
'Aula do canal LegTransito sobre os tipos de direção defensiva, os fundamentos e as leis da física que agem sobre o veículo.

## Pontos principais
- **Preventiva**: evitar o perigo antes que ele aconteça (manter distância, reduzir antes da curva).
- **Corretiva**: reagir bem quando o perigo já aconteceu (desviar, frear corretamente).
- **Inércia e força centrífuga** explicam por que o carro "quer" sair da curva e por que o cinto salva vidas.',
'https://www.youtube.com/watch?v=rqlwVDaHF4I', 'publicado', NOW()),

(3, 1, 'Direção defensiva: conceito e elementos básicos', 'videoaula',
'Primeira aula do curso de direção defensiva do canal Autoescola Teórica.

## Pontos principais
- O conceito de direção defensiva e os **cinco elementos**: conhecimento, atenção, previsão, decisão e habilidade.
- A diferença entre **imprudência** (fazer o que não deve), **negligência** (deixar de fazer o que deve) e **imperícia** (falta de habilidade).
- O perigo do **automatismo**: dirigir "no piloto automático" e deixar de prestar atenção.',
'https://www.youtube.com/watch?v=yzr_NZEX3qU', 'publicado', NOW()),

(3, 1, 'Condições adversas no trânsito', 'videoaula',
'Aula resumida do professor Morais (canal Trânsito fácil online) sobre as condições adversas: situações que aumentam o risco de acidentes.

## As seis condições adversas
- **Luz**: ofuscamento pelo sol ou por faróis, pouca iluminação.
- **Tempo**: chuva, neblina, vento.
- **Via**: buracos, pista escorregadia, curvas.
- **Trânsito**: congestionamento, pedestres, veículos lentos.
- **Veículo**: pneus gastos, freios ruins, luzes queimadas.
- **Condutor**: sono, álcool, remédios, estresse.',
'https://www.youtube.com/watch?v=t1l3CMn2n2U', 'publicado', NOW()),

(3, 1, 'Mantenha distância do veículo da frente', 'dica',
'O CTB (art. 29, II) manda guardar **distância de segurança lateral e frontal** dos outros veículos, considerando a velocidade, o local e o clima.

## Regra dos dois segundos
Escolha um ponto fixo (um poste, uma placa). Quando o carro da frente passar por ele, conte "**mil e um, mil e dois**". Se você chegar ao ponto antes de terminar, está perto demais.

> Com chuva, neblina ou à noite, **aumente essa distância**: o veículo precisa de mais espaço para parar.',
NULL, 'publicado', NOW()),

(3, 1, 'Os elementos da direção defensiva', 'artigo',
'Dirigir de forma defensiva é **prever os perigos e agir a tempo de evitar acidentes**, mesmo quando o erro é de outra pessoa ou as condições são ruins.

## Os cinco elementos
- **Conhecimento**: saber as leis de trânsito e conhecer o veículo e a via.
- **Atenção**: observar tudo o que acontece ao redor, sem distrações.
- **Previsão**: imaginar o que pode dar errado antes que aconteça.
- **Decisão**: escolher rápido a atitude mais segura.
- **Habilidade**: controlar bem o veículo, o que vem com prática.

## Previsão a curto e a longo prazo
- **Longo prazo**: revisar o veículo, planejar a viagem, descansar antes.
- **Curto prazo**: perceber o pedestre que vai atravessar, a bola que rola para a rua, o carro que vai mudar de faixa.

> O art. 28 do CTB diz que o condutor deve, **a todo momento, ter domínio do veículo**, dirigindo com atenção e cuidados indispensáveis à segurança.',
NULL, 'publicado', NOW()),

(3, 1, 'Chuva, neblina e noite: como dirigir com segurança', 'artigo',
'Boa parte dos acidentes acontece quando o condutor não adapta a direção às **condições adversas**.

## Chuva
- **Reduza a velocidade** e **aumente a distância** do veículo da frente.
- Acenda a **luz baixa**: o CTB (art. 40) exige farol baixo **de dia sob chuva, neblina ou cerração e em túneis**.
- **Aquaplanagem**: se o carro "flutuar" sobre a água, **tire o pé do acelerador aos poucos, segure o volante firme e não freie de repente**.

## Neblina
- Use **luz baixa** e, se houver, o farol de neblina. **Nunca use a luz alta**: ela reflete na neblina e ofusca você.
- Não pare na pista. Se a visibilidade sumir, saia da via em local seguro e ligue o pisca-alerta só com o veículo parado.

## Noite
- Use a **luz alta** só em vias sem iluminação e **troque para a baixa** ao cruzar ou seguir outro veículo, para não ofuscar ninguém.
- Se um farol ofuscar você, **olhe para a borda direita da pista** até o veículo passar.

## Sono e cansaço
> **Sono ao volante mata.** Se sentir sonolência, **pare em local seguro e descanse**. Café e janela aberta não resolvem.

Fonte: Lei nº 9.503/1997 (CTB), arts. 28, 29 e 40; Manual de Direção Defensiva do Denatran.',
NULL, 'publicado', NOW()),

(3, 1, 'Cinto, cadeirinha e capacete', 'artigo',
'Os equipamentos de segurança **não evitam o acidente, mas reduzem muito a gravidade dos ferimentos**.

## Cinto de segurança
- É **obrigatório para o condutor e todos os passageiros**, em todas as vias do país (art. 65), **inclusive no banco de trás**.
- Não usar é **infração grave**, e o veículo fica retido até todos colocarem o cinto (art. 167).

## Crianças
- Crianças com **menos de 10 anos que ainda não alcançaram 1,45 m de altura** devem ir **no banco traseiro**, no **dispositivo de retenção adequado** à idade, ao peso e à altura (art. 64): bebê-conforto, cadeirinha ou assento de elevação.
- Transportar crianças sem essas normas é **infração gravíssima** (art. 168).

## Capacete
- Na moto, o **capacete é obrigatório para o condutor e o passageiro**, sempre **afivelado** (art. 244).
- Andar sem capacete é infração gravíssima, com **suspensão do direito de dirigir**.

> Em uma batida a 50 km/h, quem está sem cinto é arremessado para a frente com força muitas vezes maior que o próprio peso. **Afivele sempre, mesmo em trajetos curtos.**

Fonte: Lei nº 9.503/1997 (CTB), arts. 64, 65, 167, 168 e 244.',
NULL, 'publicado', NOW()),

(3, 1, 'Pedestres e ciclistas: os mais vulneráveis', 'artigo',
'O CTB parte de uma ideia simples: **quem é maior protege quem é menor**. O art. 29, § 2º, diz que os veículos de maior porte são **sempre responsáveis pela segurança dos menores**, os motorizados pelos não motorizados e **todos juntos pela segurança dos pedestres**.

## Pedestres
- Pedestre na **faixa** tem **prioridade de passagem** (art. 70).
- Não dar preferência ao pedestre que está na faixa, ou a pessoas com deficiência, crianças, idosos e gestantes, é **infração gravíssima** (art. 214).
- O pedestre que **ainda não terminou a travessia** quando o sinal abre para o veículo, ou que atravessa a rua para onde o veículo vai entrar, também tem preferência (**infração grave** se não for respeitado).

## Ciclistas
- Ao passar ou ultrapassar uma bicicleta, mantenha **distância lateral de 1,5 m** (art. 201) e **reduza a velocidade** (art. 220).
- Ao abrir a porta do carro, olhe antes: o ciclista pode estar passando.

> Em uma colisão, o pedestre e o ciclista não têm lataria, cinto nem airbag. **Diminua a velocidade perto de escolas, pontos de ônibus e áreas residenciais.**

Fonte: Lei nº 9.503/1997 (CTB), arts. 29, 70, 201, 214 e 220.',
NULL, 'publicado', NOW());

-- =====================================================================
-- Tema 4: Primeiros socorros
-- =====================================================================
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(4, 1, 'Questões comentadas de primeiros socorros', 'videoaula',
'Revisão do canal LegTransito com 30 questões comentadas de primeiros socorros no estilo da prova do Detran.

## Como aproveitar
- Antes de assistir, leia o artigo "Como agir ao encontrar um acidente".
- Depois, faça o simulado do tema Primeiros socorros aqui no Via Segura+.',
'https://www.youtube.com/watch?v=mpLeUHqjBpU', 'publicado', NOW()),

(4, 1, 'Acidente na estrada: como garantir a segurança', 'videoaula',
'Vídeo do projeto educativo Sikana sobre as primeiras medidas ao presenciar um acidente na estrada.

## Pontos principais
- **Primeiro a sua segurança**: pare longe do acidente e ligue o pisca-alerta.
- **Sinalize o local** para evitar uma segunda batida.
- **Chame o socorro** (192 ou 193) e passe informações claras.',
'https://www.youtube.com/watch?v=TJHL1wLMj00', 'publicado', NOW()),

(4, 1, 'Ressuscitação cardiopulmonar (RCP)', 'videoaula',
'Orientação do SAMU 192 do Distrito Federal, publicada pela Secretaria de Saúde do DF, sobre como fazer a ressuscitação cardiopulmonar em uma pessoa que não responde e não respira.

## Pontos principais
- Confira se o local é seguro, chame a vítima e **ligue 192**.
- Mãos no **centro do peito**, braços esticados, compressões **fortes e rápidas**.
- **Não pare** até o socorro chegar ou a vítima voltar a respirar.

> Assista com atenção, mas lembre: o ideal é fazer um curso prático de primeiros socorros.',
'https://www.youtube.com/watch?v=bX7DQnRiipM', 'publicado', NOW()),

(4, 1, 'RCP: o que você precisa saber', 'videoaula',
'Quadro "Primeiros Socorros" da ULBRA TV, com o socorrista Paulo Viana e a coordenadora de educação do SAMU de Porto Alegre, Dinorá Claudia Cenci.

## Pontos principais
- Como reconhecer uma **parada cardiorrespiratória**: a pessoa não responde e não respira normalmente.
- Por que **começar as compressões logo** aumenta muito a chance de sobrevivência.
- A importância de **ligar 192** logo e manter as compressões até o socorro chegar.',
'https://www.youtube.com/watch?v=72jaEBLJUZY', 'publicado', NOW()),

(4, 1, 'O que não fazer em um acidente', 'dica',
'- **Não mova a vítima**, a não ser que haja perigo imediato, como fogo ou risco de atropelamento.
- **Não tire o capacete** do motociclista.
- **Não dê água, comida nem remédio.**
- **Não retire objetos cravados** no corpo.
- **Não faça torniquete** sem treinamento.

> Espere o socorro e converse com a vítima para acalmá-la.',
NULL, 'rascunho', NULL),

(4, 1, 'Como agir ao encontrar um acidente', 'artigo',
'Saber o que fazer nos primeiros minutos pode salvar uma vida. Siga a ordem: **segurança, sinalização, socorro**.

## 1. Garanta a sua segurança
- Pare em local seguro, **longe do acidente**, e ligue o **pisca-alerta**.
- Quem ajuda **não pode virar outra vítima**: cuidado com o trânsito, fogo e vazamento de combustível.

## 2. Sinalize o local
- Use o **triângulo**, galhos ou outros objetos para avisar quem vem atrás. Veja o artigo "Sinalizar o local do acidente".

## 3. Peça socorro
- **SAMU: 192** · **Bombeiros: 193** · **Polícia Rodoviária Federal: 191** · **Polícia Militar: 190**.
- Diga o **local exato**, **quantas vítimas** há e **como elas estão** (conscientes, sangrando, presas nas ferragens).

## 4. Fique com a vítima até o socorro chegar
- Converse para acalmá-la e **não a movimente** sem necessidade.

> O art. 304 do CTB considera **crime** o condutor envolvido no acidente **deixar de prestar socorro imediato** à vítima ou, se não puder por justa causa, **deixar de pedir ajuda à autoridade pública**. A pena é de 6 meses a 1 ano de detenção, ou multa. **Fugir do local** para escapar da responsabilidade também é crime (art. 305).

Fonte: Lei nº 9.503/1997 (CTB), arts. 176, 304 e 305.',
NULL, 'publicado', NOW()),

(4, 1, 'Sinalizar o local do acidente', 'artigo',
'Depois de um acidente, o maior perigo é **uma segunda batida**: quem vem atrás não vê os veículos parados a tempo. Por isso a sinalização vem antes de qualquer atendimento.

## A regra dos passos
A distância para começar a sinalizar é medida em **passos longos**, e o número de passos é igual à **velocidade máxima da via**:
- Via de **40 km/h**: comece a sinalizar a **40 passos**.
- Via de **80 km/h**: **80 passos**.
- Rodovia de **110 km/h**: **110 passos**.

## Quando aumentar a distância
- **Chuva, neblina ou noite**: **dobre** o número de passos.
- **Curva ou subida** antes do acidente: comece a sinalizar **antes da curva ou do topo da subida**, onde quem vem consegue ver o aviso.

## Como sinalizar
- Ligue o **pisca-alerta** do seu veículo.
- Coloque o **triângulo** e, se tiver, cones, galhos ou outros objetos visíveis, formando uma sequência até o local.
- Se possível, peça para alguém ficar **fora da pista**, fazendo sinal para os motoristas reduzirem.

> Nunca fique no meio da pista para sinalizar. **Sua segurança vem primeiro.**

Fonte: Manual de Primeiros Socorros no Trânsito (Abramet/Denatran).',
NULL, 'publicado', NOW()),

(4, 1, 'Parada cardiorrespiratória: como fazer a RCP', 'artigo',
'Na parada cardiorrespiratória o coração para de bombear sangue. **Cada minuto sem ajuda diminui a chance de sobrevivência**, por isso quem está perto precisa agir rápido.

## Como reconhecer
- A pessoa **não responde** quando chamada e tocada nos ombros.
- **Não respira** ou respira de forma anormal (como se estivesse "puxando o ar").

## O que fazer
- **1.** Confira se o local é seguro.
- **2.** **Ligue 192** (ou peça para alguém ligar) e deixe o telefone no viva-voz: o atendente orienta você.
- **3.** Deite a vítima de **barriga para cima** em superfície firme.
- **4.** Coloque as mãos, uma sobre a outra, **no centro do peito**, com os braços esticados.
- **5.** Faça **compressões fortes e rápidas**: cerca de **100 a 120 por minuto**, afundando o peito **5 a 6 cm** em adultos e deixando o peito voltar entre uma e outra.
- **6.** **Não pare** até o socorro chegar, a vítima voltar a respirar ou um desfibrilador (DEA) estar pronto para uso.

> Se houver um **DEA** (desfibrilador externo automático) por perto, como em shoppings e aeroportos, ligue o aparelho e **siga as instruções de voz**.

Este texto é uma orientação geral. **Faça um curso prático de primeiros socorros** com o Corpo de Bombeiros, o SAMU ou a Cruz Vermelha.

Fonte: orientações do SAMU 192 e diretrizes de ressuscitação cardiopulmonar para leigos.',
NULL, 'publicado', NOW());


-- ===================== admin_site.sql =====================
-- Configurações do site e avisos
-- Rodar depois de via_segura_db.sql. Pode ser importado mais de uma vez.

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


-- ===================== formularios.sql =====================
-- Formulários dinâmicos
-- Rodar depois de via_segura_db.sql. Pode ser importado mais de uma vez.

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


-- ===================== trilhas.sql =====================
-- Trilhas de aulas
-- Rodar depois de seed_conteudos.sql. Pode ser importado mais de uma vez.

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
