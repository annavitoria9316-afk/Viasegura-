-- Conteúdos do Via Segura+: videoaulas, dicas e artigos dos 4 temas
-- Rodar depois de via_segura_db.sql
-- Leis conferidas no texto compilado do CTB (Lei nº 9.503/1997) em planalto.gov.br
-- Marcações do texto: "## " = subtítulo, "**texto**" = destaque, "> " = caixa de atenção, "- " = item de lista
USE via_segura_db;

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
