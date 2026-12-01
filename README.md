# Via Segura+ — CTB na prática

Sistema web educativo para ensinar o Código de Trânsito Brasileiro (CTB) por meio de
conteúdos (videoaulas, dicas e artigos) organizados por tema e simulados de 10 questões
com correção automática.

Projeto Interdisciplinar — Curso Técnico em Informática para Internet Integrado ao
Ensino Médio — IF Baiano, Campus Guanambi (2026).

## Integrantes e responsáveis

| Integrante | Parte | Requisitos |
|---|---|---|
| Anna Vitória Pereira Moço | Base MVC, usuários e acesso | RF001–RF005, RN001–RN005, RN013, RNF001–RNF006 |
| Márcio Daniel Dias Mendes | Temas, conteúdos, painel e desempenho | RF006–RF009, RF014, RF015, RN006, RN007 |
| Stefany Raiane Lima Rodrigues | Questões e simulados | RF010–RF013, RN008–RN012 |

## Perfis

- **Visitante:** vê a página inicial, cria conta (sempre como aluno) e entra.
- **Aluno:** estuda os conteúdos, faz simulados, vê o histórico e edita o próprio perfil.
- **Instrutor:** faz tudo do aluno e gerencia usuários, temas, conteúdos, questões e desempenho.

## Tecnologias

- PHP 8 orientado a objetos, no padrão MVC
- MySQL, com acesso via PDO e consultas preparadas
- Bootstrap 5.3 e Bootstrap Icons
- Git

## Como rodar o sistema (computador novo)

Siga os passos na ordem. Do 1 ao 5 são feitos **uma vez só**; no dia a dia, basta o passo 6.

### 1. Instale as dependências

| Dependência | Para que serve |
|---|---|
| PHP 8.1 ou superior | Executa o sistema |
| Extensões `pdo_mysql` e `mbstring` do PHP | Acesso ao banco e textos com acento |
| MySQL 8 (ou o MariaDB que vem no XAMPP) | Banco de dados |
| Git | Baixar o projeto |
| Internet | O Bootstrap, os ícones e os vídeos são carregados online |

Não precisa de Composer, Node nem de instalar o Bootstrap.

**Linux (Ubuntu/Debian):**

```
sudo apt update
sudo apt install git mysql-server php-cli php-mysql php-mbstring
sudo systemctl start mysql
```

**Windows:**

1. Instale o [Git](https://git-scm.com/downloads) e o [XAMPP](https://www.apachefriends.org/pt_br/download.html) com PHP 8.1 ou superior.
2. Abra o **XAMPP Control Panel** e clique em **Start** no **MySQL**.
3. Abra o **Prompt de Comando** (no PowerShell o `<` dos comandos não funciona) e rode:

   ```
   set PATH=C:\xampp\php;C:\xampp\mysql\bin;%PATH%
   ```

   Esse comando vale só para a janela aberta. Repita quando abrir outra.

Para conferir (a lista do `php -m` deve ter `mbstring` e `pdo_mysql`):

```
php -v
php -m
mysql --version
```

### 2. Baixe o projeto

```
git clone https://github.com/annavitoria9316-afk/Viasegura-.git
cd Viasegura-
```

Os próximos comandos devem ser rodados dentro dessa pasta.

### 3. Crie o usuário do banco

O sistema entra no MySQL com o usuário `ctb`. Crie-o **antes** de importar o banco.

Abra o MySQL como administrador:

- **Linux:** `sudo mysql`
- **Windows:** `mysql -u root` (se o root tiver senha, `mysql -u root -p`)

Digite os comandos abaixo, trocando `SUA_SENHA` por uma senha sua, e anote essa senha:

```sql
CREATE USER 'ctb'@'localhost' IDENTIFIED BY 'SUA_SENHA';
EXIT;
```

### 4. Importe o banco

> **Atenção:** o primeiro arquivo apaga e recria as tabelas. Importe o 2º e o 3º **uma vez só**,
> porque repetir esses dois duplica os dados. Do 4º em diante pode repetir sem problema.

| Ordem | Arquivo | O que faz |
|---|---|---|
| 1º | `via_segura_db.sql` | Cria o banco, as permissões do `ctb`, as tabelas, o instrutor e os 4 temas |
| 2º | `seed_conteudos.sql` | Adiciona 33 conteúdos: 16 videoaulas, 13 artigos e 4 dicas |
| 3º | `seed_questoes.sql` | Adiciona 40 questões |
| 4º | `formularios.sql` | Cria as tabelas dos formulários e um formulário de exemplo |
| 5º | `admin_site.sql` | Cria as configurações do site e os avisos |
| 6º | `trilhas.sql` | Cria as trilhas de aulas e duas trilhas de exemplo |

Para recomeçar do zero depois, apague o banco antes de importar tudo de novo (todos os dados somem):
`DROP DATABASE via_segura_db;`

**Linux:**

```
sudo mysql --default-character-set=utf8mb4 < database/via_segura_db.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/seed_conteudos.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/seed_questoes.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/formularios.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/admin_site.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/trilhas.sql
```

**Windows** (se o root não tiver senha, aperte Enter quando ela for pedida):

```
mysql -u root -p --default-character-set=utf8mb4 < database/via_segura_db.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/seed_conteudos.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/seed_questoes.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/formularios.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/admin_site.sql
mysql -u ctb -p --default-character-set=utf8mb4 < database/trilhas.sql
```

### 5. Configure a conexão

Copie o arquivo de configuração:

- **Linux:** `cp app/Config/config.example.php app/Config/config.php`
- **Windows:** `copy app\Config\config.example.php app\Config\config.php`

Abra o `app/Config/config.php` e troque `SUA_SENHA` pela senha do passo 3. Esse arquivo não vai
para o Git.

### 6. Inicie o sistema

```
php -S localhost:8000 -t public
```

Acesse **http://localhost:8000** e deixe o terminal aberto. Para parar, aperte `Ctrl+C`.

### 7. Entre no sistema

- **Instrutor:** `instrutor@viasegura.local`, senha `instrutor123` (troque em **Meu perfil**)
- **Aluno:** clique em **Criar conta** na página inicial
- **Outro instrutor:** entre como instrutor e vá em **Usuários > Novo usuário**

## Área de administração

O instrutor é o administrador do sistema. O item **Administração** do menu abre a central
(`admin/index`), com os números do sistema e os atalhos para gerenciar tudo:

- **Configurações e avisos:** muda o nome do site, os textos da página inicial, o rodapé e a cor
  principal, e publica avisos que aparecem no topo das páginas (para todos, só alunos ou só instrutores).
- **Trilhas de aulas:** junta os conteúdos em uma sequência de aulas para o aluno estudar e marcar
  como concluídas.
- **Formulários dinâmicos:** cria formulários com os campos que quiser, recebe as respostas dos alunos
  e baixa tudo em CSV.

As tabelas dessas partes ficam em `formularios.sql`, `admin_site.sql` e `trilhas.sql`. Importe nessa
ordem, depois do `via_segura_db.sql` e dos seeds.

## Problemas comuns

| Mensagem | O que fazer |
|---|---|
| `You are not allowed to create a user with GRANT` ou `Can't find any matching row in the user table` | O usuário `ctb` não existe: faça o passo 3 e repita o passo 4 |
| `Operation CREATE USER failed` | O `ctb` já existe. Para trocar a senha: `ALTER USER 'ctb'@'localhost' IDENTIFIED BY 'SUA_SENHA';` |
| `Access denied for user 'ctb'` | A senha do `config.php` está diferente da senha do passo 3 |
| `Unknown database 'via_segura_db'` | O banco não foi importado: faça o passo 4 |
| `Connection refused` ou `Can't connect to MySQL server` | O MySQL está parado: `sudo systemctl start mysql` (Linux) ou **Start** no XAMPP |
| `could not find driver` | Falta a extensão `pdo_mysql` (passo 1) |
| `Call to undefined function mb_...` | Falta a extensão `mbstring` (passo 1) |
| `Failed to open stream` com `config.php` | O arquivo não foi criado: faça o passo 5 |
| `Address already in use` | A porta está ocupada: use `php -S localhost:8080 -t public` |
| Página sem cores e sem formatação | Confira a internet |

## Rodar com Apache (opcional)

Coloque a pasta do projeto em `htdocs` (XAMPP) ou `/var/www/html` (Linux), ative o `mod_rewrite` e o
`AllowOverride All` e acesse `http://localhost/nome-da-pasta`. No Linux, instale também o
`libapache2-mod-php`. Não apague os arquivos `.htaccess`.

## Estrutura de pastas

```
├── app/
│   ├── helpers.php    # Funções globais (e, url, asset, csrf_field...)
│   ├── Config/        # Conexão e configuração do banco
│   ├── Controllers/   # Recebem a requisição e escolhem a resposta
│   ├── Models/        # Todo o SQL do sistema
│   ├── Validators/    # Validação de formulários
│   └── Views/         # Telas, uma pasta por recurso
│       └── layouts/   # Layout base (menu, mensagens e rodapé)
├── database/          # Script do banco e dados de exemplo
└── public/            # Ponto de entrada (index.php), CSS, JS e imagens
```

## Convenções

| Elemento   | Convenção                                    | Exemplo                       |
|------------|----------------------------------------------|-------------------------------|
| Namespace  | Espelha a estrutura de pastas dentro de app/ | `App\Models`                  |
| Controller | Nome + sufixo Controller                     | `UsuarioController`           |
| URL        | /controller/método/parâmetros                | `/usuario/edit/3`             |
| View       | Pasta por recurso, arquivo por ação          | `app/Views/usuarios/index.php` |
| Commits    | Descrição simples, em minúsculo e sem prefixo | `cadastro de usuários` |
