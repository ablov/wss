
FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive

# System tools and process supervisor
RUN apt-get update && apt-get install -y \
    ca-certificates curl gnupg supervisor \
    nginx redis-server \
    php8.3-cli php8.3-fpm php8.3-common \
    php8.3-curl php8.3-mbstring php8.3-xml \
    php8.3-zip php8.3-redis php8.3-mongodb \
    unzip && \
    rm -rf /var/lib/apt/lists/*

# MongoDB 8.2 repository
RUN curl -fsSL https://www.mongodb.org/static/pgp/server-8.0.asc \
    | gpg --dearmor -o /usr/share/keyrings/mongodb-server-8.0.gpg && \
    echo "deb [ arch=amd64,arm64 signed-by=/usr/share/keyrings/mongodb-server-8.0.gpg ] https://repo.mongodb.org/apt/ubuntu noble/mongodb-org/8.2 multiverse" \
    > /etc/apt/sources.list.d/mongodb-org-8.2.list && \
    apt-get update && \
    apt-get install -y mongodb-org && \
    rm -rf /var/lib/apt/lists/*

# Upgrade all
RUN apt-get update && \
    apt-get upgrade -y && \
    rm -rf /var/lib/apt/lists/*

# Composer executable
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Application and data directories
RUN mkdir -p \
    /var/www/wss/public \
    /var/www/wss/ws \
    /var/lib/mongodb \
    /var/lib/redis \
    /run/php \
    /var/log/supervisor && \
    chown -R mongodb:mongodb /var/lib/mongodb && \
    chown -R redis:redis /var/lib/redis

# Disable the default Nginx site
RUN rm -f /etc/nginx/sites-enabled/default

COPY docker/supervisord.conf /etc/supervisor/conf.d/wss.conf
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 80

STOPSIGNAL SIGTERM

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
