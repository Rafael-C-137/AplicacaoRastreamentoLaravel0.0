# Aplicação de Rastreamento de Fretes

Aplicação web de rastreamento de fretes construída com **Laravel** e
**Filament**, mantida como projeto de estudos e **referência de API REST**:
cadastro de clientes, fretes e etapas de entrega, tela pública de
rastreamento por código e histórico por telefone, painel administrativo e
testes automatizados cobrindo a API e as telas públicas.

O projeto nasceu como estudo a partir do curso de Laravel da TreinaWeb e
vem sendo evoluído com identidade e funcionalidades próprias: API REST
completa, painel enriquecido, testes automatizados e documentação.

## Telas do projeto

![Tela inicial de rastreamento](docs/screenshots/home-rastreamento.png)
*Tela inicial: consulta por código de rastreamento ou histórico pelo telefone do cliente.*

![Resultado do rastreamento](docs/screenshots/rastreamento-publico.png)
*Rastreamento público: status atual com cor por estado e etapas do frete.*

![Painel administrativo — lista de fretes](docs/screenshots/painel-lista-fretes.png)
*Painel Filament: fretes com status colorido, contagem de etapas e busca.*

![Painel administrativo — edição de frete e etapas](docs/screenshots/painel-editar-frete-etapas.png)
*Edição do frete com a relação de etapas: criar uma etapa atualiza o status.*

## O que o projeto demonstra

- **API REST** com `apiResource` (CRUD completo), Form Requests de validação,
  respostas JSON padronizadas (`{message, data}`), paginação e códigos HTTP
  corretos (201 na criação, 404, 422 em validação/regra de negócio).
- **Regra de negócio** no domínio: código de rastreio único gerado na criação,
  status do frete (`Enum` tipado) atualizado pelas etapas e bloqueio de novas
  etapas após a entrega.
- **Painel administrativo** Filament 3 com Resources, filtros, badges de
  status, contadores e relação frete → etapas.
- **Testes automatizados** (PHPUnit, `RefreshDatabase`, factories) cobrindo
  CRUD, validação, 404, paginação, rastreamento e telas públicas.
- **Ambiente reproduzível** com Docker e coleção Postman pronta para importar.

## Stack

| Item | Versão |
|---|---|
| PHP | ^8.2 (container usa 8.3, com extensão `intl`) |
| Laravel | ^11.31 (instalado: 11.57.2) |
| Filament | ^3.2 (instalado: 3.3.62) |
| Vite / Tailwind CSS | ^6.0 / ^3.4.13 |
| Banco | SQLite |
| Locale | pt_BR · America/Sao_Paulo |

> Projeto de estudos em evolução: o upgrade gradual e testado para
> Laravel 12 (e depois Filament 4/5) está no roadmap, um passo por vez.
> Para instalar as dependências hoje pode ser necessário liberar
> `policy.advisories.block=false` no Composer.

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

Para parar: `docker compose stop`. Mudança só de código PHP/Blade não exige
rebuild — basta atualizar os arquivos; rebuild
(`docker compose up -d --build`) só quando o `Dockerfile` muda.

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

Coleção Postman completa (todos os endpoints, agrupados por recurso, com
variável `base_url`) em [`docs/postman-collection.json`](docs/postman-collection.json)
— importar no Postman/Insomnia e ajustar `base_url` se necessário.

Exemplo de resposta (criação, `201`):

```json
{
  "message": "Frete criado com sucesso.",
  "data": {
    "id": 1,
    "origem": "Sorocaba - SP",
    "destino": "Campinas - SP",
    "codigo_rastreio": "DEMO1234",
    "status": "Em Trânsito",
    "remetente_id": 1,
    "destinatario_id": 2
  }
}
```

Erros seguem o padrão do Laravel: validação retorna `422` com `errors` por
campo; recurso inexistente retorna `404`; adicionar etapa a frete entregue
retorna `422` com `message` explicando a regra.

Exemplos com cURL:

```bash
curl -X POST http://localhost:8000/api/clientes -H "Content-Type: application/json" \
  -d '{"nome":"Ana Silva","telefone":"15999990003"}'
curl http://localhost:8000/api/rastreamento/DEMO1234
```

## Painel administrativo

Filament 3 em `/admin`, com Resources de **Clientes**, **Fretes** (com relação
de etapas — criar etapa atualiza o status do frete) e **Etapas**, filtro por
status, badges coloridos e contadores.

## Testes

```bash
php artisan test
```

Cobertura atual (**14 testes, 55 assertions**): CRUD completo de clientes,
fretes e etapas; validação (campos obrigatórios, telefone único, referências
inexistentes, `tipo_etapa` inválido); 404 em recursos inexistentes; listagens
paginadas; criação de frete com código/status inicial; etapa atualizando o
status e bloqueio pós-entrega; rastreamento por código/404; telas públicas
(home, rastreamento, histórico) e login do painel.

## Estrutura do domínio

- `Cliente` — nome/telefone; `enviados()` e `recebidos()` (fretes)
- `Frete` — origem/destino, `codigo_rastreio` único, status (`App\Enums\FreteStatus`),
  remetente/destinatário, `etapas()`
- `Etapa` — descrição e vínculo com o frete
- `App\Helpers::geraCodigoRastreioUnico()` — código de 8 caracteres único

## Próximos passos

1. Evolução contínua da stack: upgrade gradual e testado do Laravel
   (11 → 12) e do Filament (3 → 4 → 5), acompanhando as versões atuais
   do ecossistema, um passo por vez e com a suíte de testes verde.
2. Campo de novo status também no menu Etapas do painel.
3. Remover a marca do topo das telas públicas e identidade visual própria.
4. Tokenização e validação da API: autenticação por token nos endpoints
   de escrita, antes de expor publicamente. A abordagem está em avaliação,
   com Laravel Sanctum como opção provável.
5. Publicar uma demo (deploy) e linkar aqui, com o painel em modo leitura.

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
