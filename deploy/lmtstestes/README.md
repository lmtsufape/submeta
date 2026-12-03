# Deploy na homologação (lmtstestes)

O servidor de testes não tem SSH. Todo push em `develop` dispara o workflow
[`.github/workflows/deploy-lmtstestes.yml`](../../.github/workflows/deploy-lmtstestes.yml):

1. **Imagem** (`Dockerfile` na raiz): [`serversideup/php:7.4-fpm-nginx-alpine`](https://serversideup.net/open-source/docker-php/)
   (Nginx + PHP-FPM no mesmo container) + código + `vendor`, publicada em
   `ghcr.io/lmtsufape/submeta-app:<sha>`.
2. **Deploy** pelo runner self-hosted da organização: gera o `.env`, baixa a imagem, roda
   `php artisan migrate --force` e sobe os containers com [`compose.yml`](compose.yml).

**O PHP 7.4 não recebe correções de segurança desde novembro de 2022.** Ele é exigido pelo
Laravel 6; trocar para uma versão suportada depende de atualizar o Laravel.

Configuração do PHP/Nginx (limites de upload, memória, OPcache) por variáveis de ambiente no
`compose.yml` (`PHP_UPLOAD_MAX_FILE_SIZE`, `NGINX_CLIENT_MAX_BODY_SIZE` etc.).

Endereço: https://lmtsteste13.ufape.edu.br (porta 30093 no servidor).

## Dados

| Volume | Conteúdo |
|---|---|
| `submeta_postgres` | banco PostgreSQL 15 |
| `submeta_storage` | `storage/` do Laravel: anexos, planos de trabalho, editais, `app/public`, logs, sessões em arquivo |

Os dois volumes são `external`: o deploy falha em vez de criar um volume vazio por engano.

## Configuração

O `.env` vem do secret `DEPLOY_ENV_FILE` do environment `homologacao` (*Settings → Environments*).
Para mudar uma variável, edite o secret e rode o workflow de novo (*Run workflow*, sem `image-tag`).

Variável específica do servidor: `TRUSTED_PROXIES` (IP do proxy HTTPS da STI), lida por
[`config/trustedproxy.php`](../../config/trustedproxy.php) para que o Laravel gere URLs com `https`.

Os e-mails vão para o Mailpit do servidor: as variáveis `MAIL_*` do `compose.yml` têm precedência
sobre o secret.

## Rollback

*Actions → Deploy lmtstestes → Run workflow* na branch `develop`, informando em `image-tag` o SHA
de um commit já implantado. Atenção: migrations já aplicadas não são desfeitas.

## Logs

Portainer (https://lmtsteste22.ufape.edu.br) → *Containers* → `submeta-app-1` → *Logs*.
O `laravel.log` fica em `storage/logs/` dentro do volume `submeta_storage`
(acessível pelo *Console* do container no Portainer).
