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

## Requisitos para rodar

- PHP 8.1 ou superior, com as extensões `pdo_mysql` e `mbstring`
- MySQL 8
- Internet, porque o Bootstrap vem por CDN
- Apache com `mod_rewrite` (opcional)

## Como instalar

Rode os comandos na pasta do projeto.

1. Crie o usuário `ctb` no MySQL, se ele ainda não existir (troque a senha):

   ```
   sudo mysql -e "CREATE USER 'ctb'@'localhost' IDENTIFIED BY 'SUA_SENHA'"
   ```

2. Importe o banco e depois os dados de exemplo. **Atenção:** o primeiro script apaga e
   recria as tabelas.

   ```
   mysql -u root -p < database/via_segura_db.sql
   mysql -u ctb -p < database/seed_conteudos.sql
   mysql -u ctb -p < database/seed_questoes.sql
   ```

3. Copie o arquivo de configuração e coloque nele a senha do usuário `ctb`. O `config.php`
   não vai para o Git.

   ```
   cp app/Config/config.example.php app/Config/config.php
   ```

4. Inicie o servidor e acesse `http://localhost:8000`:

   ```
   php -S localhost:8000 -t public
   ```

Para usar o Apache, coloque a pasta do projeto em `htdocs` (ou `/var/www/html`), ative o
`mod_rewrite` e o `AllowOverride All` e acesse `http://localhost/nome-da-pasta`.

### Instrutor padrão

- E-mail: `instrutor@viasegura.local`
- Senha: `instrutor123` (troque em **Meu perfil** depois do primeiro acesso)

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
| Commits    | Tipo + descrição clara                       | `feat: adiciona cadastro de usuários` |
