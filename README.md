# Via Segura — CTB na prática

Sistema web educativo para ensinar o Código de Trânsito Brasileiro (CTB) por meio de
conteúdos (videoaulas, dicas e artigos) e simulados com correção automática.

Projeto Interdisciplinar — Curso Técnico em Informática para Internet Integrado ao
Ensino Médio — IF Baiano, Campus Guanambi (2026).

## Integrantes

- Anna Vitória Pereira Moço
- Márcio Daniel Dias Mendes
- Stefany Raiane Lima Rodrigues

## Tecnologias

- PHP orientado a objetos, no padrão MVC
- MySQL, com acesso via PDO e consultas preparadas
- Bootstrap
- Git

## Estrutura de pastas

```
ProjetoViaSegura/
├── app/
│   ├── Config/        # Configurações (banco de dados, constantes)
│   ├── Controllers/   # Controllers (ex.: UserController.php)
│   ├── Models/        # Models (ex.: User.php)
│   ├── Validators/    # Validação de formulários (ex.: UserValidator.php)
│   └── Views/         # Views, uma pasta por recurso (ex.: users/index.php)
│       └── layouts/   # Layout base (cabeçalho, menu e rodapé)
├── database/          # Script SQL de criação do banco
├── public/            # Ponto de entrada (index.php), CSS, JS e imagens
│   ├── css/
│   ├── js/
│   └── img/
└── README.md
```

## Convenções

| Elemento   | Convenção                                  | Exemplo                       |
|------------|--------------------------------------------|-------------------------------|
| Namespace  | Espelha a estrutura de pastas dentro de app/ | `App\Models`                |
| Controller | Nome + sufixo Controller                   | `UserController`              |
| URL        | /controller/método/parâmetros              | `/user/show/3`                |
| View       | Pasta por recurso, arquivo por ação        | `app/Views/users/index.php`   |
| Commits    | Tipo + descrição clara                     | `feat: adiciona cadastro de usuários` |

## Como executar

1. Crie o banco rodando o script com o usuário root do MySQL:
   `mysql -u root -p < database/via_segura_db.sql`
2. Copie `app/Config/config.example.php` para `app/Config/config.php` e coloque a senha do
   seu usuário do banco. O `config.php` não vai para o Git.
3. Inicie o servidor na pasta do projeto e acesse `http://localhost:8000`:
   `php -S localhost:8000 -t public`
