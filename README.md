# TaskFlow

Monorepo de estudo para backend em PHP. Em português simples: é **um único repositório** com **dois projetos lado a lado**.

- `laravel-api/` — API principal (Laravel). É quem guarda usuários e tarefas no banco.
- `hyperf-service/` — microsserviço (Hyperf). Não tem o banco das tarefas; ele **pergunta** para o Laravel e monta um relatório.

## O que o projeto demonstra

### MVCS

Em vez de colocar tudo no controller, o pedido passa por camadas com papéis claros:

| Camada | Exemplo no TaskFlow | Papel |
|---|---|---|
| **Controller** | `UserController`, `TaskController` | Recebe a URL, valida o JSON e devolve a resposta |
| **Service** | `UserService`, `TaskService` | Aplica a regra (“criar usuário”, “montar descrição da tarefa”) |
| **Model** | `User`, `Task` | Representa a tabela e fala com o banco |
| **View / JSON** | `welcome.blade.php` ou `response()->json(...)` | O que o cliente vê (página ou dados) |

### OOP (orientação a objetos)

O domínio de tarefas foi montado assim:

| Conceito | Onde aparece no código |
|---|---|
| **Interface** | `TaskContract` — promete só o método `describe()` |
| **Classe abstrata** | `AbstractTask` — implementa `TaskContract`, guarda o `title`, monta a frase em `describe()` e deixa `category()` abstrato (cada filha é obrigada a implementar) |
| **Herança** | `PersonalTask extends AbstractTask` e `WorkTask extends AbstractTask` |
| **Classes concretas** | `PersonalTask` devolve categoria `pessoal`; `WorkTask` devolve `trabalho` |
| **Polimorfismo** | O `TaskService` (e o repository) trata as duas pelo contrato `TaskContract`. Chama o mesmo `describe()`; o resultado muda conforme o tipo (`[pessoal] ...` ou `[trabalho] ...`), sem `if` no laço de listagem |

Arquivos principais: `laravel-api/app/Contracts/` e `laravel-api/app/Tasks/`. O laboratório equivalente está em `labs/oop/`.

### Banco de dados (Eloquent + SQLite)

O banco local é um arquivo: `laravel-api/database/database.sqlite`.

**Eloquent** é o ORM do Laravel: uma forma de mexer no banco usando classes PHP, em vez de escrever SQL na mão o tempo todo. Você chama algo como `User::query()->create([...])` e o Eloquent gera o `INSERT`.

| Model | Tabela | O que o projeto faz com ele |
|---|---|---|
| `User` | `users` | Registrar, listar, atualizar e apagar (`UserService` + Sanctum) |
| `Task` | `tasks` | Persistir título, categoria e `user_id` (`EloquentTaskRepository`) |

As tabelas nascem pelas **migrations** em `database/migrations/`.

### Autenticação e CRUD

Cadastro e login são públicos. O resto das escritas exige header `Authorization: Bearer {token}`.

| Operação | Método | URL | Auth? |
|---|---|---|---|
| Registrar | `POST` | `/api/register` | não |
| Login | `POST` | `/api/login` | não |
| Logout | `POST` | `/api/logout` | sim |
| Listar usuários | `GET` | `/api/users` | sim |
| Atualizar usuário | `PUT` | `/api/users/{id}` | sim |
| Apagar usuário | `DELETE` | `/api/users/{id}` | sim |
| Listar tasks | `GET` | `/api/tasks` | não (Hyperf consome esta rota) |
| Criar / atualizar / apagar task | `POST` / `PUT` / `DELETE` | `/api/tasks` e `/api/tasks/{id}` | sim |

Ao criar uma task autenticado, o Laravel grava `user_id` com o id do usuário do token.

### Testes de unidade

Teste de unidade = testar uma parte pequena do código **sem** subir o servidor e **sem** abrir o navegador.

Arquivos em `laravel-api/tests/Unit/`:

| Arquivo | O que valida |
|---|---|
| `TaskHierarchyTest.php` | `PersonalTask` e `WorkTask` montam a frase certa em `describe()` |
| `TaskServiceTest.php` | `summaries()`, `create()`, `update()`, `delete()` e mock de `TaskContract` |
| `ApiSmokeTest.php` (Feature) | register com token; criar task autenticado; guest bloqueado no `POST /api/tasks` |

```powershell
cd laravel-api
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature --filter=ApiSmokeTest
# ou tudo:
php artisan test
```

### Dois serviços conversando

O Hyperf **não** abre o SQLite. Ele chama `GET /api/tasks` no Laravel (HTTP) e devolve o relatório em `GET /reports/tasks`. Cada projeto continua com seu próprio `composer.json` e runtime.

## O que é uma *task* no TaskFlow?

**Task** = **tarefa** (em inglês). No dia a dia do produto, é um item da lista de afazeres: algo que alguém precisa fazer, com um título e uma categoria.

Exemplos que o projeto já usa:

- `[pessoal] Estudar interfaces`
- `[trabalho] Revisar a API de tarefas`

### Por que o desafio gira em torno de tasks?

O TaskFlow foi pensado como uma **plataforma simples de gerenciamento de tarefas**. Esse domínio é ótimo para estudo porque:

1. Todo mundo entende o que é uma “tarefa”.
2. Dá para treinar **CRUD**, banco e API em cima de um caso realista.
3. Dá para treinar **OOP** com tipos diferentes de tarefa (`pessoal` vs `trabalho`) sem inventar um domínio complicado.
4. Dá para o **Hyperf** consumir a lista e montar um **relatório** — dois serviços, um assunto.

Em outras palavras: a task não é um detalhe técnico do Laravel. Ela é o **assunto do sistema** (o “o quê” do negócio). Controllers, services e tables existem para **criar, listar e descrever** essas tarefas.

### Duas formas da mesma ideia no código

No Laravel a task aparece em **dois lugares** de propósito:

| Forma | Onde | O que representa |
|---|---|---|
| **Domínio (OOP)** | `app/Contracts/` + `app/Tasks/` (`PersonalTask`, `WorkTask`) | O *comportamento*: como a tarefa se descreve (`describe()`), qual a categoria |
| **Persistência (banco)** | model `Task` + tabela `tasks` | O *registro guardado*: `title`, `category`, `id`, datas |

O repository (`EloquentTaskRepository`) faz a ponte: lê a linha no SQLite e monta um `PersonalTask` ou `WorkTask`. Assim o service trabalha com OOP, e o banco guarda dados simples.

## Glossário rápido

| Termo | Em palavras simples |
|---|---|
| **Task** | “Tarefa” em inglês. No TaskFlow é o item de afazer (título + categoria pessoal/trabalho). É o assunto principal do sistema. |
| **API** | Um “menu de URLs” que o sistema oferece. Você chama uma URL e recebe JSON (dados), em vez de uma página HTML. |
| **HTTP / GET / POST / PUT** | Formas de pedir algo ao servidor. `GET` lê, `POST` cria, `PUT` atualiza. |
| **JSON** | Formato de texto para trocar dados, tipo `{"name":"Lucas"}`. |
| **CRUD** | Create, Read, Update, Delete — criar, ler, atualizar e apagar. |
| **MVCS** | Organização em camadas: Model (banco), View/JSON (resposta), Controller (recebe o pedido), Service (regra de negócio). |
| **Controller fino** | Controller que só recebe a requisição, chama o service e devolve a resposta. Ele não “pensa” a regra sozinho. |
| **Service** | Onde fica a lógica do sistema (“o que fazer”). |
| **Model / Eloquent** | Classe que representa uma tabela do banco. Eloquent é a ferramenta do Laravel para isso. |
| **Migration** | Arquivo que cria ou altera tabelas. É o histórico do formato do banco. |
| **Interface / Contract** | Um “contrato”: define quais métodos uma classe precisa ter, sem dizer *como* implementar. |
| **Classe abstrata** | Classe-base incompleta. Serve de molde; as filhas completam o que falta. |
| **Polimorfismo** | Tratar objetos diferentes pelo mesmo contrato. Ex.: chamar `describe()` em tarefa pessoal ou de trabalho. |
| **Repository** | Camada que esconde *como* os dados são gravados/lidos. O service pede “liste as tarefas”; o repository decide se isso vem do SQLite ou da memória. |
| **CSRF** | Ataque em que um site malicioso tenta fazer o navegador do usuário enviar um `POST`/`PUT` para outro site usando a sessão dele. Em rotas `web`, o Laravel exige um token secreto no formulário para bloquear isso. Em API JSON (Postman, outro serviço, `Invoke-RestMethod`), normalmente **não** usamos esse token — por isso as rotas de usuários/tarefas ficam em `api.php`. |
| **Erro 419** | Resposta do Laravel quando a proteção CSRF falhou (token ausente ou inválido). |
| **Mock** | Objeto falso usado no teste. Simula um contrato sem usar banco ou HTTP de verdade. |
| **Container / binding** | O Laravel “monta” as classes para você. Binding é dizer: “quando pedirem `TaskRepository`, entregue `EloquentTaskRepository`”. |
| **host.docker.internal** | Endereço especial: de dentro do container Docker, aponta para o seu Windows. |
| **Sanctum / Bearer token** | Pacote do Laravel para API token. No login/register você recebe um `token`; nas rotas protegidas envia `Authorization: Bearer ...`. |

## Arquitetura

Este bloco **não desenha pastas do Windows**. Ele desenha o **caminho de um pedido HTTP**: quem chama o quê, e por onde a informação passa.

Pense assim:

| No desenho | O que é de verdade | O que **não** é |
|---|---|---|
| `/api/users` | Um **endereço na URL** (ex.: `http://127.0.0.1:8000/api/users`) | Não existe pasta `laravel-api/api/` |
| `/api/tasks` | Outro endereço na URL | Também não é pasta |
| `laravel-api` | O **projeto** Laravel (pasta na raiz do monorepo) | — |
| `hyperf-service` | O **projeto** Hyperf | — |
| Controller → Service → … | Camadas **dentro** do código PHP | Não são pastas com esses nomes na URL |

### De onde vem o `/api` na URL?

No disco, as rotas da API ficam em um **arquivo**, não em uma pasta `api/`:

`laravel-api/routes/api.php`

Dentro dele você declara, por exemplo:

```php
Route::get('/users', [UserController::class, 'index']);
```

No `bootstrap/app.php`, o Laravel registra esse arquivo com `api: .../routes/api.php`. Por padrão, ele **acrescenta o prefixo `/api`** em todas as rotas desse arquivo.

Resultado:

| Você escreve em `routes/api.php` | URL completa no navegador |
|---|---|
| `Route::get('/users', ...)` | `http://127.0.0.1:8000/api/users` |
| `Route::get('/tasks', ...)` | `http://127.0.0.1:8000/api/tasks` |

Por isso o desenho mostra `/api/users`: é o endereço que o **cliente** chama. O código PHP correspondente está espalhado em `routes/api.php` → `UserController` → `UserService` → model `User` → SQLite.

### O desenho

```
Cliente (navegador, terminal, outro serviço)
   │
   │  (chama URLs — não abre pastas do projeto)
   │
   ├─ URL /api/users  (GET, POST, PUT) ──► projeto laravel-api
   ├─ URL /api/tasks  (GET, POST) ───────►      │
   │                                            ├─ Controller (recebe o pedido)
   │                                            ├─ Service (aplica a regra)
   │                                            ├─ Repository (tarefas ↔ banco)
   │                                            └─ SQLite (arquivo database.sqlite)
   │
   └─ URL /reports/tasks (GET) ──────────► projeto hyperf-service
                                                │
                                                └─ chama a URL /api/tasks no Laravel
```

Leitura do desenho:

1. Quem quer **criar ou listar usuário/tarefa** chama uma **URL** do Laravel.
2. Quem quer um **relatório** chama uma **URL** do Hyperf.
3. O Hyperf **não abre o arquivo SQLite**. Ele faz outra chamada HTTP para `/api/tasks` e usa o JSON da resposta.
4. O bloco existe para mostrar essa **conversa entre cliente e serviços**, não a árvore de diretórios. A árvore de pastas vem na seção **Estrutura**, logo abaixo.

### Por que usuários e tarefas ficam no arquivo `routes/api.php`

No Laravel existem dois “grupos” comuns de rotas (dois **arquivos**):

- `routes/web.php` — pensado para páginas HTML com sessão de navegador. Aqui entra a proteção **CSRF** (veja o glossário).
- `routes/api.php` — pensado para API JSON. As URLs ganham o prefixo `/api` e **não pedem o token CSRF**.

Se você tentar um `POST` ou `PUT` JSON em rota `web` sem token, o Laravel responde **419**. Foi exatamente o que aconteceu quando os usuários ainda estavam em `web.php`. Por isso movemos usuários e tarefas para o arquivo `api.php`.

## Estrutura

```
taskFlow/
├── laravel-api/                 # API principal
│   ├── app/
│   │   ├── Contracts/           # “contratos” (interfaces e classe abstrata)
│   │   ├── Http/Controllers/    # porta de entrada HTTP
│   │   ├── Models/              # tabelas via Eloquent
│   │   ├── Repositories/        # como ler/gravar tarefas
│   │   ├── Services/            # regras de negócio
│   │   └── Tasks/               # tipos de tarefa (pessoal / trabalho)
│   ├── database/migrations/     # criação das tabelas
│   ├── routes/api.php           # URLs da API
│   ├── routes/web.php           # página welcome
│   └── tests/Unit/              # testes sem navegador
├── hyperf-service/              # microsserviço de relatório
│   ├── app/Controller/
│   ├── app/Service/
│   └── config/
├── labs/oop/                    # laboratório OOP (estudo; não é runtime)
├── docker-compose.yml           # MySQL + Laravel + Hyperf
├── plano.md
└── README.md
```

### Por que essa organização

| Decisão | Em palavras simples |
|---|---|
| Dois projetos no mesmo repositório | Laravel e Hyperf são frameworks diferentes. Cada um tem suas dependências (`composer.json`) e jeito de subir. |
| Controllers finos | O controller é a recepção: anota o pedido, chama quem resolve e devolve a resposta. |
| Pasta `Services/` | É a “cozinha”: a regra fica aqui, fácil de testar e de reutilizar. |
| Pasta `Contracts/` | Define o *quê* precisa existir (métodos), sem prender o código a uma implementação. |
| Pasta `Tasks/` | Classes que representam o *comportamento* da tarefa. A tabela do banco fica em `Models/`. |
| Pasta `Repositories/` | Esconde o banco. Nos testes, trocamos o Eloquent por uma lista em memória. |
| Rotas em `api.php` | API JSON sem token CSRF; URLs começam com `/api`. |
| Hyperf só por HTTP | Cada serviço tem seu papel. O banco das tarefas continua só no Laravel. |

## Arquivos criados no estudo

Lista do que o TaskFlow **criou ou alterou de forma importante**. Pastas automáticas do framework (`vendor/`, etc.) ficam de fora.

### `laravel-api/`

#### Rotas

| Arquivo | Por que nessa pasta | O que faz |
|---|---|---|
| `routes/api.php` | É o arquivo de rotas da API no Laravel. | Diz qual URL chama qual método do controller (`/api/users`, `/api/tasks`). |
| `routes/web.php` | Rotas de página web. | Só o `GET /` da tela welcome. |

#### Controllers (`app/Http/Controllers/`)

Pense nesta pasta como a **porta de entrada**. Aqui entra validação do JSON, chamada ao service e montagem da resposta. SQL e regra complexa **não** ficam aqui.

| Arquivo | O que faz |
|---|---|
| `WelcomeController.php` | Responde a página inicial. Mostra o caminho: rota → controller → view. |
| `AuthController.php` | `register`, `login` e `logout` com token Sanctum. |
| `UserController.php` | `index`, `update` e `destroy` de usuários (rotas autenticadas). |
| `TaskController.php` | `index` (público), `store` / `update` / `destroy` (autenticados). |
| `Controller.php` | Classe-pai padrão do Laravel. Os outros controllers herdam dela. |

#### Services (`app/Services/`)

Pasta da **regra de negócio**. O controller pergunta; o service decide o que fazer.

| Arquivo | O que faz |
|---|---|
| `UserService.php` | Lista, cria e atualiza usuários usando o model `User`. |
| `TaskService.php` | Cria tarefas, monta as frases com polimorfismo e usa o `TaskRepository` (não fala com o banco direto). |

#### Contracts (`app/Contracts/`)

Pasta dos **contratos**. Serve para o resto do código depender de uma promessa (“tem o método X”), e não de uma classe específica.

| Arquivo | O que faz |
|---|---|
| `TaskContract.php` | Diz: “toda tarefa precisa ter `describe()`”. |
| `AbstractTask.php` | Guarda o título, já sabe montar a frase e obriga cada filha a informar a categoria. |
| `TaskRepository.php` | Diz: “dá para listar e adicionar tarefas”. Não diz se isso é SQLite ou memória. |

#### Tasks de domínio (`app/Tasks/`)

Aqui ficam as classes **pessoal** e **trabalho**. Não são a tabela do banco; são o comportamento da tarefa.

| Arquivo | O que faz |
|---|---|
| `PersonalTask.php` | Categoria `pessoal`. |
| `WorkTask.php` | Categoria `trabalho`. |

#### Models (`app/Models/`)

Aqui cada classe representa **uma tabela**.

| Arquivo | O que faz |
|---|---|
| `User.php` | Tabela `users`. A senha é salva com hash (não em texto puro) e não aparece no JSON. |
| `Task.php` | Tabela `tasks` com `title` e `category`. A frase `[pessoal] ...` é montada pelas classes de `app/Tasks/`. |

#### Repositories (`app/Repositories/`)

Implementação concreta do contrato de persistência.

| Arquivo | O que faz |
|---|---|
| `EloquentTaskRepository.php` | Lê e grava a tabela `tasks`. Transforma cada linha em `PersonalTask` ou `WorkTask`. |

#### Providers

| Arquivo | Por que nessa pasta | O que faz |
|---|---|---|
| `app/Providers/AppServiceProvider.php` | Lugar padrão do Laravel para registrar “quando pedirem X, entregue Y”. | Diz que `TaskRepository` deve ser atendido por `EloquentTaskRepository`. |

#### Migrations (`database/migrations/`)

Arquivos que **criam as tabelas**. Rodam com `php artisan migrate`.

| Arquivo | O que faz |
|---|---|
| `0001_01_01_000000_create_users_table.php` | Vem com o Laravel: cria `users` e tabelas auxiliares. |
| `2026_12_15_221500_create_tasks_table.php` | Cria `tasks` e já coloca duas tarefas de exemplo. |

#### Testes (`tests/Unit/`)

Testes **rápidos e isolados**: não abrem o navegador e não usam o `database.sqlite` de desenvolvimento.

| Arquivo | O que faz |
|---|---|
| `TaskHierarchyTest.php` | Confere se pessoal/trabalho montam a frase certa. |
| `TaskServiceTest.php` | Confere o service com um repository falso (em memória) e um mock do contrato. |

### `hyperf-service/`

No Hyperf as pastas costumam estar no **singular** (`Controller/`, `Service/`). Este serviço **não grava tarefa**; ele só consulta o Laravel.

| Arquivo | Por que nessa pasta | O que faz |
|---|---|---|
| `app/Controller/ReportController.php` | Porta de entrada HTTP do Hyperf. | Responde `GET /reports/tasks`. |
| `app/Service/TaskReportService.php` | Regra do relatório. | Chama `GET /api/tasks` no Laravel e devolve `{ count, tasks }`. |
| `config/routes.php` | Arquivo de rotas do esqueleto Hyperf. | Liga a URL `/reports/tasks` ao controller. |
| `config/autoload/laravel_api.php` | Configs desta pasta são carregadas sozinhas. | Guarda a URL base do Laravel (`LARAVEL_API_URL`). |
| `.env` / `.env.example` | Configuração do ambiente. | Define `LARAVEL_API_URL=http://host.docker.internal:8000` para o container achar o Laravel no Windows. |

Arquivos do esqueleto que o estudo quase não mexeu: `IndexController.php` (Hello Hyperf), `AbstractController.php` e configs padrão (`server.php`, `redis.php`, etc.).

### `labs/oop/` (raiz)

Laboratório da primeira etapa, **fora** do Laravel. Serve para treinar OOP puro sem framework:

```powershell
php labs/oop/run.php
```

| Arquivo | O que faz |
|---|---|
| `TaskContract.php` | Interface. |
| `AbstractTask.php` | Classe abstrata. |
| `PersonalTask.php` / `WorkTask.php` | Classes concretas. |
| `run.php` | Roda o exemplo no terminal. |

As mesmas ideias já foram levadas para `laravel-api/app/Contracts` e `laravel-api/app/Tasks`. Em um produto real em produção, esta pasta costuma ser removida depois que o conceito entra no código da aplicação (veja a nota abaixo).
## Pré-requisitos

- PHP 8.3+ com extensões: `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `zip`
- Composer 2 (gerenciador de dependências PHP)
- Docker Desktop (para rodar o Hyperf, que precisa do Swoole)
- Opcional: [DB Browser for SQLite](https://sqlitebrowser.org/) para ver as tabelas em `laravel-api/database/database.sqlite`

## Checklist de validação (passo a passo)

Use esta seção para **validar o projeto inteiro, na ordem**. Em terminais do Cursor que não acham `php`/`composer`, rode antes:

```powershell
$env:Path = [System.Environment]::GetEnvironmentVariable('Path','Machine') + ';' + [System.Environment]::GetEnvironmentVariable('Path','User')
```

### 0. Laboratório OOP (opcional)

Na raiz `taskFlow`:

```powershell
php labs/oop/run.php
```

Esperado no terminal: duas linhas `[pessoal] ...` e `[trabalho] ...`.

### 1. Testes de unidade (Laravel)

Não precisa do servidor nem do Docker:

```powershell
cd laravel-api
php artisan test --testsuite=Unit
```

Esperado: todos os testes passando.

### 2. Subir o Docker Desktop

```powershell
Start-Process "C:\Program Files\Docker\Docker\Docker Desktop.exe"
```

Espere o motor ficar pronto e confira:

```powershell
docker info
```

Se aparecer erro de `dockerDesktopLinuxEngine` / `pipe`, o Docker ainda não terminou de iniciar.

### 3. Subir o Laravel

Em um terminal, dentro de `laravel-api` (deixe este terminal aberto):

```powershell
cd laravel-api
php artisan serve --host=0.0.0.0 --port=8000
```

Confira no navegador ou no PowerShell:

| O que abrir / chamar | Esperado |
|---|---|
| http://127.0.0.1:8000/ | Página welcome do Laravel |
| http://127.0.0.1:8000/api/tasks | JSON com as frases das tarefas (público) |

Registrar, logar e usar o token (PowerShell, em **outro** terminal):

```powershell
# Registrar (ou use /api/login se o usuário já existir)
$auth = Invoke-RestMethod -Method POST -Uri http://127.0.0.1:8000/api/register `
  -ContentType 'application/json' `
  -Body '{"name":"Joao Lima","email":"joao.lima@taskflow.test","password":"senha12345"}'
$token = $auth.token
$headers = @{ Authorization = "Bearer $token" }

# Listar usuários (precisa do token)
Invoke-RestMethod http://127.0.0.1:8000/api/users -Headers $headers

# Atualizar usuário
Invoke-RestMethod -Method PUT -Uri http://127.0.0.1:8000/api/users/1 `
  -Headers $headers -ContentType 'application/json' `
  -Body '{"name":"Lucas Teofilo"}'

# Criar tarefa (grava user_id do dono do token)
Invoke-RestMethod -Method POST -Uri http://127.0.0.1:8000/api/tasks `
  -Headers $headers -ContentType 'application/json' `
  -Body '{"title":"Validar o checklist","category":"pessoal"}'

# Atualizar e apagar tarefa (troque o id)
Invoke-RestMethod -Method PUT -Uri http://127.0.0.1:8000/api/tasks/1 `
  -Headers $headers -ContentType 'application/json' `
  -Body '{"title":"Tarefa atualizada","category":"trabalho"}'
# Invoke-RestMethod -Method DELETE -Uri http://127.0.0.1:8000/api/tasks/1 -Headers $headers
```

Se o register devolver **422**, em geral o email já está cadastrado. Use `/api/login` com o mesmo email/senha, ou outro email no register.

Opcional: abra `laravel-api/database/database.sqlite` no DB Browser e veja `users`, `tasks` (coluna `user_id`) e `personal_access_tokens`.

### 4. Subir o Hyperf

**Opção A — Docker Compose completo (recomendado em outra máquina)**  
Sobe **MySQL + Laravel + Hyperf**. Na outra máquina só precisa do Docker Desktop — PHP/Composer/MySQL locais não são necessários.

```powershell
cd C:\Users\Lucas\Documents\Estudos\taskFlow
docker compose up --build
```

Serviços:

| Serviço | Porta | Papel |
|---|---|---|
| `mysql` | `3306` | Banco MySQL 8.4 (volume `taskflow_mysql_data`) |
| `laravel-api` | `8000` | API; no start roda `composer install` (se faltar) + `migrate` |
| `hyperf-service` | `9501` | Relatório; chama `http://laravel-api:8000` |

Credenciais do MySQL no Compose: usuário/senha/banco `taskflow` (root: `root`). O Laravel no container usa `DB_CONNECTION=mysql` e `DB_HOST=mysql` (não usa o SQLite local).

Para desenvolvimento só no Windows sem Compose, continue com SQLite + `php artisan serve` como antes.

**Opção B — Hyperf avulso** (Laravel já rodando no host com `--host=0.0.0.0`):

```powershell
cd hyperf-service
docker run --rm --name taskflow-hyperf -p 9501:9501 `
  -v "${PWD}:/opt/www" -w /opt/www `
  -e SCAN_CACHEABLE=false `
  -e LARAVEL_API_URL=http://host.docker.internal:8000 `
  hyperf/hyperf:8.4-alpine-v3.22-swoole `
  php bin/hyperf.php start
```

Espere a mensagem de HTTP Server listening na porta `9501`.

### 5. Ver o relatório do Hyperf

No navegador:

http://127.0.0.1:9501/reports/tasks

Ou no PowerShell:

```powershell
Invoke-RestMethod http://127.0.0.1:9501/reports/tasks
```

Esperado: JSON no formato `{ "count": N, "tasks": [ "...", "..." ] }`, com as mesmas tarefas do Laravel.

### 6. Encerrar (quando terminar)

```powershell
docker stop taskflow-hyperf
# ou, se usou compose:
docker compose down
```

No terminal do Laravel: `Ctrl+C`.

## Como rodar

### 1. Laravel

```powershell
cd laravel-api
composer install
copy .env.example .env   # se ainda não existir .env
php artisan key:generate
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

O `--host=0.0.0.0` faz o Laravel aceitar conexões de fora da máquina local. Isso é necessário para o **container Docker do Hyperf** conseguir chamar a API.

Endpoints principais (detalhe completo na seção **Autenticação e CRUD**):

| Método | URL | Auth | O que faz |
|---|---|---|---|
| `POST` | `/api/register` | não | Cadastra usuário e devolve `token` |
| `POST` | `/api/login` | não | Login e devolve `token` |
| `GET` | `/api/tasks` | não | Lista frases das tasks |
| `GET/PUT/DELETE` | `/api/users...` | sim | CRUD de usuários |
| `POST/PUT/DELETE` | `/api/tasks...` | sim | Escrita de tasks (`user_id` no create) |

### 2. Hyperf (ou Compose)

Na raiz do monorepo:

```powershell
docker compose up --build
```

Ou só o Hyperf apontando para o Laravel no host (comando da seção Checklist, opção B).

| Método | URL | O que faz |
|---|---|---|
| `GET` | `http://127.0.0.1:9501/reports/tasks` | Relatório `{ count, tasks }` |

## Testes

```powershell
cd laravel-api
php artisan test
```

## Caminho de um pedido (usuário)

1. `POST /api/register` ou `/api/login` → `AuthController` → token Sanctum.
2. Com `Authorization: Bearer ...`, as rotas de `UserController` chamam o `UserService`.
3. O service usa o model `User` no SQLite.
4. A senha vira hash; `password` não aparece no JSON.

## Caminho de um pedido (tarefa)

1. `GET /api/tasks` é público (Hyperf usa esta rota).
2. Escritas passam por `auth:sanctum` → `TaskController` → `TaskService`.
3. No create, o `user_id` vem do usuário autenticado.
4. O `EloquentTaskRepository` grava/lê a tabela `tasks` e monta `PersonalTask` / `WorkTask`.

## Laboratório OOP

```powershell
php labs/oop/run.php
```

As mesmas ideias já estão dentro do Laravel em `app/Contracts` e `app/Tasks`.

### Nota: isso existiria em um projeto profissional?

Depende do tipo de repositório:

| Contexto | O que costuma acontecer |
|---|---|
| **Produto / API em produção** | Quase nunca. Exercícios soltos não entram no repositório que sobe para produção. O time estuda em branch temporária, gist, wiki ou repo separado de treinamento. Quando o conceito está maduro, o código “de verdade” fica em `app/` (como já está no TaskFlow) e o rascunho some. |
| **Repo de estudo / portfólio / workshop** | Sim, é comum ter `labs/`, `examples/` ou `kata/` para mostrar a evolução do aprendizado. É o caso deste monorepo. |
| **Biblioteca / SDK open source** | Às vezes existe `examples/` com demos oficiais de uso da lib — não é “lição de OOP”, é amostra para quem consome o pacote. |

Resumo: em empresa, o equivalente profissional do que há em `labs/oop` já está em `laravel-api/app/Contracts` e `laravel-api/app/Tasks`. A pasta `labs/` ficou aqui porque o TaskFlow é um projeto de estudo e portfólio; ela documenta a etapa antes do framework. Se for publicar só o que “parece produção”, pode apagar `labs/` sem afetar a API.
## Próximos passos possíveis

- Políticas de autorização (só o dono edita a própria task / o próprio usuário)
- Notificações no Hyperf além do relatório
- Inicializar git na raiz e publicar no GitHub
