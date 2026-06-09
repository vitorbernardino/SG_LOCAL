# Drupal 11 com Docker Desktop

```bash
docker compose run --rm composer create-project drupal/recommended-project:^11.0
```

## Subir ambiente

1. Copie o arquivo de ambiente:

```bash
cp .env.example .env
```

Se arquivos em `drupal/` ficarem com dono `www-data` e você não conseguir editar/copiar no WSL, rode uma vez:

```bash
sudo chown -R "$(id -un):$(id -gn)" drupal
```

```bash
sudo chown -R $USER:$USER /home/biel/saintgobain_site/drupal
```

2. Suba os containers:

```bash
docker compose up -d --build
```

3. Acesse:

- Drupal: http://localhost:8080
- Adminer: http://localhost:8081

## Banco de dados na instalação do Drupal

- Host: `db`
- Porta: `3306`
- Database: valor de `DRUPAL_DB_NAME`
- Usuário: valor de `DRUPAL_DB_USER`
- Senha: valor de `DRUPAL_DB_PASSWORD`

## Importar dump de um site antigo

Se você restaurou um dump no MariaDB mas o navegador ainda mostra o instalador, quase sempre falta `web/sites/default/settings.php` com conexão ao banco ou o host do MySQL ainda aponta para `localhost` (dentro do container o host correto é `db`).

Na primeira subida, o `entrypoint` cria `settings.php` a partir de `default.settings.php` e injeta credenciais a partir das variáveis `DRUPAL_DB_*` (marca `DOCKER_DB_SETTINGS`). Defina também `DRUPAL_HASH_SALT` no `.env` (copie do `settings.php` antigo se quiser manter o mesmo salt).

Se o dump for de outra versão do Drupal, é preciso seguir o caminho de upgrade de versão do core; só importar o SQL no Drupal 11 não substitui uma migração de major version.

## Comandos úteis

```bash
docker compose exec drupal php -v
docker compose exec drupal composer --version
docker compose exec drupal drush --version
docker compose exec drupal drush status
docker compose logs -f drupal
```

## Estrutura

- `docker-compose.yml`: orquestração dos serviços
- `Dockerfile`: imagem PHP/Apache com extensões e ferramentas
- `docker/entrypoint.sh`: bootstrap automático do Drupal 11 e Drush
- `docker/inject-db-settings.php`: garante `settings.php` com banco para Docker
- `docker/php.ini`: ajustes de runtime PHP
