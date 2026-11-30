FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
      libcurl4-openssl-dev \
      libonig-dev \
      libpng-dev \
      libjpeg62-turbo-dev \
      libfreetype6-dev \
      default-mysql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql curl mbstring gd \
    && a2enmod rewrite headers \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY deploy/apache.conf /etc/apache2/conf-available/luzdivina.conf
COPY deploy/php.ini /usr/local/etc/php/conf.d/99-luzdivina.ini

COPY . /var/www/html/

COPY deploy/entrypoint.sh /usr/local/bin/luzdivina-entrypoint
RUN chmod +x /usr/local/bin/luzdivina-entrypoint \
    && mkdir -p /var/sessions /var/www/html/assets/img/uploads /var/www/html/data \
    && chown -R www-data:www-data /var/sessions /var/www/html

WORKDIR /var/www/html
EXPOSE 80

ENTRYPOINT ["/usr/local/bin/luzdivina-entrypoint"]
