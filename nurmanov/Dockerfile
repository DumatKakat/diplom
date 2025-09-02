FROM tangramor/nginx-php8-fpm:php8.3.1_withoutNodejs
ENV ACCEPT_EULA=Y
RUN echo "UTC" > /etc/timezone
RUN curl -o /usr/local/bin/composer https://getcomposer.org/composer-stable.phar \
    && chmod +x /usr/local/bin/composer
WORKDIR /var/www/html
RUN apk add openrc --no-cache

RUN sed -i 's/bin\/ash/bin\/bash/g' /etc/passwd
COPY ./ .
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer update 
RUN composer install