# Plano de Estudos e Desafio — TaskFlow

## Objetivo
Migrar de QA (com experiência em testes automatizados web com Playwright e testes de API com RestSharp, Mocha e Chai) para desenvolvimento backend, demonstrando domínio técnico em:

- Modelo MVCS (Model-View-Controller-Service)
- Abstração e polimorfismo
- Testes de unidade
- Desenvolvimento orientado a objetos (OOP)
- Comunicação com banco de dados
- Uso e exposição de API
- PHP + Laravel (API principal)
- Hyperf (microsserviço)

O resultado final será um repositório no GitHub com código bem estruturado, testes e documentação das decisões de arquitetura — pronto para mostrar em entrevistas.

## O Desafio: TaskFlow
Plataforma de gerenciamento de tarefas com dois serviços:

- **Laravel (laravel-api/)**: API principal responsável por CRUD de usuários e tarefas, autenticação e regras de negócio.
- **Hyperf (hyperf-service/)**: Microsserviço de notificações e relatórios que consome a API do Laravel e processa em alta concorrência.

## Estrutura de Pastas (Monorepo)

```
taskFlow/
├── laravel-api/              # API principal (Laravel)
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   ├── Models/
│   │   ├── Services/         # Camada Service (MVCS)
│   │   └── Contracts/        # Interfaces e classes abstratas
│   ├── database/
│   │   └── migrations/
│   ├── tests/
│   │   └── Unit/
│   └── ...
├── hyperf-service/           # Microsserviço (Hyperf)
│   ├── app/
│   │   ├── Controller/
│   │   └── Service/
│   ├── test/
│   └── ...
├── docker-compose.yml        # Opcional: sobe os dois juntos
└── README.md
```

### Por que essa organização
- Pastas separadas para Laravel e Hyperf porque são frameworks diferentes, cada um com seu `composer.json` e configurações.
- `app/Services/`: lógica de negócio fica aqui. Controllers ficam finos (apenas recebem requisição e delegam).
- `app/Contracts/`: interfaces e classes abstratas para facilitar abstração e polimorfismo.
- `tests/Unit/`: testes de unidade focados nos Services e classes de domínio, sem depender de banco ou HTTP.
- `README.md` na raiz: explica a arquitetura, como rodar e as decisões tomadas.

## Sequência de Estudo (vamos fazer juntos)
1. Fundamentos PHP OOP — classes, herança, interfaces, abstração e polimorfismo.
2. Laravel base — estrutura de pastas, rotas, Controllers, Models, Eloquent e migrations.
3. Camada Service (MVCS) — por que extrair a lógica do Controller e como organizar.
4. Polimorfismo e abstração no domínio — hierarquia de tarefas (ex.: `AbstractTask` → `PersonalTask` e `WorkTask`).
5. Testes de unidade — PHPUnit, mocks e cobertura dos Services.
6. Comunicação com banco e API — Eloquent + comunicação entre os serviços.
7. Hyperf — estrutura do microsserviço e como ele se conecta ao Laravel.
8. Documentação e GitHub — README final e publicação do repositório.

A cada etapa será explicado:
- Por que determinado arquivo foi criado em determinada pasta.
- Por que a estrutura ficou daquela forma.
- Por que o modelo de arquitetura escolhido foi o adequado.

## Como usar este plano no Cursor
1. Coloque este arquivo (`plano.md`) na raiz da pasta `taskFlow`.
2. No chat ou Composer do Cursor, referencie com `@plano.md` para manter o contexto.
3. Use o terminal integrado do Cursor (`Ctrl+`` ` ou `Cmd+`` `) já aberto na pasta do projeto.

## Próximos passos sugeridos
- Detalhar a estrutura interna de cada pasta (arquivos principais e justificativas).
- Criar o esqueleto do Laravel com a primeira classe abstrata de Task.
- Iniciar os fundamentos de OOP com exemplos práticos no projeto.
