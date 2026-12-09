# ============================================================================
#  PHP 8.3 + Apache image for the Student Records CRUD application.
#  Works locally (docker-compose) and on Render / Railway / any Docker host.
# ============================================================================
FROM php:8.3-apache

# --- PHP extensions ---------------------------------------------------------
# pdo_mysql provides the PDO MySQL driver the app uses.
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# --- Apache -----------------------------------------------------------------
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# --- Application ------------------------------------------------------------
WORKDIR /var/www/html

# Serve only /public so config/ and src/ can never be requested over HTTP.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html

# Bind Apache to $PORT at runtime. Render injects PORT; local Docker defaults to 80.
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 80
CMD ["/usr/local/bin/start.sh"]
