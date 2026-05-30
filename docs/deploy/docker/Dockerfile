FROM php:8.2-fpm-alpine

RUN apk add --no-cache bash curl libzip-dev oniguruma-dev autoconf freetype-dev libpng-dev libjpeg-turbo-dev icu-dev nginx \
    && docker-php-ext-install pdo_mysql zip intl mbstring opcache bcmath \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd \
    && pecl install apcu && docker-php-ext-enable apcu \
    && mkdir -p /run/nginx /etc/nginx/http.d

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

RUN adduser -D -g '' -G www-data www-data

# Copy application
WORKDIR /var/www/html
COPY . .

# Install composer dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Initialize Yii2 environment (production)
RUN php init --env=Production --overwrite=All --no-interaction

# Create necessary directories
RUN mkdir -p runtime web/assets uploads frontend/web/assets frontend/runtime backend/web/assets backend/runtime && \
    chown -R www-data:www-data /var/www/html && \
    chmod -R 777 runtime web/assets uploads frontend/runtime backend/runtime frontend/web/assets backend/web/assets

# PHP configuration
RUN echo "memory_limit = 256M" > /usr/local/etc/php/conf.d/custom.ini && \
    echo "upload_max_filesize = 20M" >> /usr/local/etc/php/conf.d/custom.ini && \
    echo "post_max_size = 25M" >> /usr/local/etc/php/conf.d/custom.ini

# Copy nginx config
COPY nginx.conf /etc/nginx/http.d/default.conf

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80
CMD ["/usr/local/bin/docker-entrypoint.sh"]
