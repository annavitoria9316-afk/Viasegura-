-- Conteúdos de exemplo: 3 por tema (10 publicados e 2 rascunhos)
-- Rodar depois de via_segura_db.sql
USE via_segura_db;

-- Tema 1: Sinalização
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(1, 1, 'Placas de regulamentação e de advertência', 'videoaula',
 'Nesta videoaula você vai conhecer o significado das placas de regulamentação e de advertência.

As placas de regulamentação informam obrigações, proibições e restrições. As de advertência avisam sobre perigos ou condições da via à frente.',
 'https://www.youtube.com/watch?v=_rgmmRpYvo0', 'publicado', NOW()),
(1, 1, 'O que significa cada cor do semáforo', 'dica',
 'Vermelho: pare antes da faixa de retenção e espere.
Amarelo: atenção, o sinal vai fechar. Pare, a não ser que isso coloque alguém em risco.
Verde: siga, mas confira antes se o cruzamento está livre.

Mesmo com o sinal verde, espere os pedestres que ainda estão terminando a travessia.',
 NULL, 'publicado', NOW()),
(1, 1, 'A ordem de prevalência da sinalização', 'artigo',
 'Às vezes duas sinalizações parecem dizer coisas diferentes. O art. 89 do CTB (Lei nº 9.503/1997) define qual delas vale mais:

1. As ordens do agente de trânsito valem mais que as normas de circulação e os outros sinais.
2. As indicações do semáforo valem mais que os demais sinais.
3. As indicações dos sinais valem mais que as demais normas de trânsito.

Exemplo: se o semáforo está verde, mas o agente manda parar, você deve parar.',
 NULL, 'publicado', NOW());

-- Tema 2: Infrações
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(2, 1, 'Infrações e penalidades', 'videoaula',
 'Nesta videoaula você vai estudar as infrações de trânsito e as penalidades que elas podem gerar.',
 'https://www.youtube.com/watch?v=U5lgAcfo8RM', 'publicado', NOW()),
(2, 1, 'Celular e volante não combinam', 'dica',
 'Segurar ou manusear o celular enquanto dirige é infração de trânsito e tira a atenção do motorista.

Programe o GPS antes de sair e deixe as mensagens para depois. Se precisar responder, estacione em local permitido e seguro.',
 NULL, 'publicado', NOW()),
(2, 1, 'Infração, penalidade e medida administrativa', 'artigo',
 'Infração é o descumprimento das regras do CTB. Ela pode ser leve, média, grave ou gravíssima.

Penalidade é a punição aplicada pela autoridade de trânsito. Exemplos: advertência por escrito, multa, suspensão do direito de dirigir, cassação da CNH e curso de reciclagem.

Medida administrativa é uma providência tomada para resolver a situação na hora. Exemplos: retenção do veículo, remoção do veículo e recolhimento da CNH.',
 NULL, 'rascunho', NULL);

-- Tema 3: Direção defensiva
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(3, 1, 'Questões comentadas de direção defensiva', 'videoaula',
 'Nesta videoaula você vai revisar a direção defensiva por meio de questões comentadas. Depois, faça o simulado do tema.',
 'https://www.youtube.com/watch?v=PRWC081WpVU', 'publicado', NOW()),
(3, 1, 'Mantenha distância do veículo da frente', 'dica',
 'O CTB (art. 29) manda guardar distância de segurança lateral e frontal dos outros veículos, levando em conta a velocidade, o local e o clima.

Com chuva ou neblina, diminua a velocidade e aumente a distância, porque o veículo precisa de mais espaço para parar.',
 NULL, 'publicado', NOW()),
(3, 1, 'Os elementos da direção defensiva', 'artigo',
 'Dirigir de forma defensiva é prever os perigos e agir a tempo de evitar acidentes. Os elementos são:

Conhecimento: saber as leis de trânsito e as condições do veículo e da via.
Atenção: observar tudo o que acontece ao redor.
Previsão: imaginar o que pode dar errado.
Decisão: escolher rápido a atitude mais segura.
Habilidade: controlar bem o veículo, o que vem com a prática.

O art. 28 do CTB diz que o condutor deve, a todo momento, ter domínio do veículo e dirigir com atenção.',
 NULL, 'publicado', NOW());

-- Tema 4: Primeiros socorros
INSERT INTO conteudos (tema_id, autor_id, titulo, tipo, texto, video_url, situacao, publicado_em) VALUES
(4, 1, 'Questões comentadas de primeiros socorros', 'videoaula',
 'Nesta videoaula você vai revisar os primeiros socorros por meio de questões comentadas. Depois, faça o simulado do tema.',
 'https://www.youtube.com/watch?v=mpLeUHqjBpU', 'publicado', NOW()),
(4, 1, 'O que não fazer em um acidente', 'dica',
 'Não mova a vítima, a não ser que haja perigo imediato, como fogo.
Não tire o capacete do motociclista.
Não dê água, comida nem remédio.
Não faça torniquete sem treinamento.

Espere o socorro e converse com a vítima para acalmá-la.',
 NULL, 'rascunho', NULL),
(4, 1, 'Como agir ao encontrar um acidente', 'artigo',
 'Primeiro, proteja o local: pare em lugar seguro, ligue o pisca-alerta e sinalize a via com o triângulo.

Depois, peça socorro: ligue para o SAMU (192) ou para o Corpo de Bombeiros (193). Diga o local, quantas são as vítimas e como elas estão.

Por fim, fique por perto até o socorro chegar, sem se colocar em risco.

O CTB (art. 304) trata como crime o condutor envolvido no acidente deixar de prestar socorro imediato à vítima ou, se não puder fazer isso por justa causa, deixar de pedir ajuda à autoridade pública.',
 NULL, 'publicado', NOW());
