FROM php:8.4-fpm-alpine

# Match container user/group IDs with host user IDs to avoid bind-mount permission issues.
ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    zip \
    postgresql-libs

# Install build dependencies, compile PHP extensions, then remove build deps
RUN apk add --no-cache --virtual .build-deps \
    postgresql-dev \
    build-base \
    autoconf \
    re2c \
    libtool \
    make \
    pkgconfig \
    zlib-dev \
    oniguruma-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql pcntl \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create non-root application user.
RUN addgroup -g ${GID} laravel \
    && adduser -D -u ${UID} -G laravel laravel

WORKDIR /var/www/html

# Ensure Laravel writable paths exist with the correct owner.
RUN mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/vendor \
    && chown -R laravel:laravel /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Copy entrypoint script (small file, not affected by volume mounts)
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

USER laravel

EXPOSE 9000

ENTRYPOINT ["docker-entrypoint.sh"]

