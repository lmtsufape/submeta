# Imagem única do Submeta: Nginx + PHP-FPM (serversideup/php), código e vendor.
# Configuração do PHP/Nginx por variáveis de ambiente (PHP_UPLOAD_MAX_FILE_SIZE,
# NGINX_CLIENT_MAX_BODY_SIZE etc.), definidas no compose de deploy.
# PHP 7.4 por causa do Laravel 6. O PHP 7.4 não recebe correções de segurança desde 11/2022:
# a imagem só deve ser trocada por uma versão suportada depois de atualizar o Laravel.
FROM serversideup/php:7.4-fpm-nginx-alpine

USER root
# gd: dompdf e maatwebsite/excel; bcmath: usado pelo sistema antigo (lmts/php-fpm:7.4)
RUN install-php-extensions gd bcmath \
    # Mesmo uid/gid (1001) dos outros sistemas migrados; o storage é copiado com esse dono
    && docker-php-serversideup-set-id www-data 1001:1001 \
    && docker-php-serversideup-set-file-permissions --owner 1001:1001 --service nginx

USER www-data

# Dependências PHP primeiro, para aproveitar o cache de build.
# Inclui as de desenvolvimento (facade/ignition para as páginas de erro com APP_DEBUG=true).
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY --chown=www-data:www-data . .
RUN composer dump-autoload --optimize \
    && ln -sfn /var/www/html/storage/app/public public/storage
