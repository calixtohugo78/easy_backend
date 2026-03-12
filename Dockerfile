FROM webdevops/php-nginx-dev:8.2-alpine

ENV WEB_DOCUMENT_ROOT=/app/public
ENV WEB_PHP_TIMEOUT=3000

WORKDIR /app

RUN apk add mysql-client mariadb-connector-c sshpass poppler-utils ghostscript qpdf

COPY laravel-nginx.conf /opt/docker/etc/nginx/vhost.common.d/laravel-nginx.conf

RUN echo "xdebug.start_with_request=yes" | tee -a /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini > /dev/null && \
    echo "xdebug.client_host=host.docker.internal" | tee -a /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini > /dev/null

RUN echo "post_max_size=120M" | tee -a /usr/local/etc/php/conf.d/98-webdevops.ini > /dev/null && \
    echo "upload_max_filesize=120M" | tee -a /usr/local/etc/php/conf.d/98-webdevops.ini > /dev/null

