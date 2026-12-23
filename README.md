# Aplicação de Rastreamento de Fretes

Projeto de estudos (curso TreinaWeb — Laravel Pro) de rastreamento de fretes:
cadastro de clientes, fretes e etapas, API REST, tela pública de rastreamento/
histórico e painel administrativo com Filament.

## Stack (versões da aula)

| Item | Versão |
|---|---|
| PHP | ^8.2 (container usa 8.2) |
| Laravel | ^11.31 (instalado: 11.57.2) |
| Filament | ^3.2 (instalado: 3.3.62) |
| Vite / Tailwind CSS | ^6.0 / ^3.4.13 |
| Banco | SQLite |
| Locale | pt_BR · America/Sao_Paulo |

> O projeto estava em Laravel 12 + Filament 5.6 e travou por incompatibilidade
> com a aula (gravada em Laravel 11 + Filament 3). A primeira fase alinhou as
> versões às da aula sobre o código existente; os upgrades (Laravel 12,
> Filament 4/5) serão feitos depois, um por vez, com testes.
>
> ⚠️ Laravel 11 está fora de suporte e o Composer aponta advisories de
> segurança nessa linha (`policy.advisories.block=false` foi necessário para
> instalar). Não usar em produção sem fazer o upgrade.

## Como rodar

### Com Docker (recomendado)

```bash
docker compose up --build -d
docker compose exec app composer install
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate
docker compose exec app touch database/database.sqlite
docker compose exec app php artisan migrate --seed
docker compose exec app npm install && docker compose exec app npm run build
```

App em http://localhost:8000 · Painel em http://localhost:8000/admin

### Sem Docker (PHP 8.2+, Composer, Node)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

### Acesso de demonstração (seed)

- Painel: `admin@rastreamento.test` / `password` (trocar antes de qualquer uso real)
- Frete demo: código de rastreio `DEMO1234`

## API REST

Base: `/api` · Respostas JSON no formato `{ "message": ..., "data": ... }`
(listagens paginadas em `data.data`).

| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/ola` | Healthcheck simples |
| GET/POST | `/api/clientes` | Listar / criar cliente (`nome`, `telefone` só números, único) |
| GET/PUT/PATCH/DELETE | `/api/clientes/{id}` | Detalhe (com enviados/recebidos) / atualizar / remover |
| GET/POST | `/api/fretes` | Listar / criar frete (gera `codigo_rastreio` e status inicial) |
| GET/PUT/PATCH/DELETE | `/api/fretes/{id}` | Detalhe (com etapas) / atualizar / remover |
| GET/POST | `/api/etapas` | Listar / criar etapa (`frete_id`, `descricao`, `tipo_etapa`) |
| GET/PUT/PATCH/DELETE | `/api/etapas/{id}` | Detalhe / atualizar / remover |
| GET | `/api/rastreamento/{codigo}` | Rastrear frete pelo código (404 se não existir) |

`tipo_etapa`: `EM_TRANSITO`, `SAIU_PARA_ENTREGA` ou `ENTREGUE` — criar a etapa
atualiza o status do frete; frete entregue não aceita novas etapas (422).

Coleção Postman pronta em [`docs/postman-collection.json`](docs/postman-collection.json).

Exemplos com cURL:

```bash
curl -X POST http://localhost:8000/api/clientes -H "Content-Type: application/json" \
  -d '{"nome":"Ana Silva","telefone":"15999990003"}'
curl http://localhost:8000/api/rastreamento/DEMO1234
```

## Painel administrativo

Filament 3 em `/admin`, com Resources de **Clientes**, **Fretes** (com relação
de etapas) e **Etapas**.

## Testes

```bash
php artisan test
```

Cobertura atual: CRUD de clientes, validação, criação de frete com código/
status, etapa atualizando status e bloqueio pós-entrega, rastreamento por
código/404, home e login do painel.

## Estrutura do domínio

- `Cliente` — nome/telefone; `enviados()` e `recebidos()` (fretes)
- `Frete` — origem/destino, `codigo_rastreio` único, status (`App\Enums\FreteStatus`),
  remetente/destinatário, `etapas()`
- `Etapa` — descrição e vínculo com o frete
- `App\Helpers::geraCodigoRastreioUnico()` — código de 8 caracteres único

## Próximos passos

1. Seguir as aulas restantes sobre esta base (versões alinhadas).
2. Upgrade gradual e testado: Laravel 11 → 12, depois Filament 3 → 4 → 5.
3. Autenticação na API (ex.: Sanctum) antes de expor publicamente.

## Padrão de commits

Este projeto segue **Conventional Commits**, o padrão usado por empresas:
`tipo(escopo): descrição clara no imperativo`.

- Tipos: `feat` (funcionalidade), `fix` (correção), `chore` (manutenção/infra),
  `test` (testes), `docs` (documentação) e `refactor` (refatoração sem mudar comportamento).
- Escopo opcional indicando a área: `api`, `admin`, `container`, `deps`, `readme`.
- Exemplos: `feat(api): adiciona rastreamento por código`,
  `fix(admin): corrige resource de clientes`, `test(api): cobre bloqueio pós-entrega`.
- Commits pequenos e separados por assunto; antes de subir cada um, rodar
  `php artisan test` e só seguir para o próximo com tudo verde.
