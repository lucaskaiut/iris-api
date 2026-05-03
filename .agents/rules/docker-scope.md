# Comandos no escopo Docker (não no host)

## Regra

Sempre que um comando depender do **runtime do projeto** (PHP, extensões, Composer, variáveis de ambiente da app, Node para build do frontend, banco/redis via rede interna do compose, etc.), ele **deve ser executado dentro dos containers Docker** definidos para este repositório — **não** no shell do host (WSL/Linux/macOS) como se o ambiente local fosse a fonte da verdade.

## Evitar no host

- `php`, `php artisan …`, `composer`, `vendor/bin/pint`, `php artisan test`, `./vendor/bin/phpunit`
- `npm`, `npx`, `node` quando forem os do pipeline da aplicação (build, dev, testes JS)
- Qualquer binário que exista só no container ou que deva usar a mesma versão/ extensões do deploy

## Preferir no container

Ajuste **nome do serviço** e caminho do compose conforme o projeto (veja `compose.yaml`, `docker-compose.yml` ou documentação da equipe):

- `docker compose exec <servico-php> php artisan …`
- `docker compose exec <servico-php> composer …`
- `docker compose exec <servico-php> ./vendor/bin/pint --dirty --format agent`
- `docker compose exec <servico-php> php artisan test --compact …`
- `docker compose exec <servico-node> npm run …`

Se os serviços não estiverem em pé, quando fizer sentido: `docker compose run --rm <servico> …`.

## Exceções (host é aceitável)

- Git, edição de arquivos, buscas no código
- Ferramentas de IDE/MCP que não substituem a execução do runtime da app
- Comandos que o usuário documentou explicitamente como só no host

## Resumo

**Runtime da app = Docker.** Host só para o que não precisa do mesmo ambiente que a aplicação.
