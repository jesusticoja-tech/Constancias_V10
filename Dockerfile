FROM php:8.2-apache

# Instalar extensiones necesarias para MySQL, QR (GD), cadenas UTF-8 y cliente MySQL para inicialización de BD
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    default-mysql-client \
    p7zip-full \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo pdo_mysql mysqli gd mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Permitir .htaccess y configurar DocumentRoot
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

# Asegurar permisos de escritura para generación/configuración y PDFs firmados (Firma Perú)
RUN mkdir -p /var/www/html/storage/firmas_pdf/pendientes /var/www/html/storage/firmas_pdf/firmados \
    && chown -R www-data:www-data /var/www/html/config /var/www/html/public /var/www/html/storage

EXPOSE 80

# Adaptar Apache al puerto asignado por Railway/Render ($PORT) e inicializar BD si está vacía
CMD sh -c 'PORT_NUM=${PORT:-80}; echo "Listen ${PORT_NUM}" > /etc/apache2/ports.conf && sed -i "s/<VirtualHost \*:[0-9]\+>/<VirtualHost *:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf && php /var/www/html/config/bootstrap_db.php && exec apache2-foreground'
