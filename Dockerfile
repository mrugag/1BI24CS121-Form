FROM php:8.4-apache

# Enable useful Apache modules
RUN a2enmod rewrite headers \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Set working directory to Apache document root
WORKDIR /var/www/html

# Copy application files into Apache document root
COPY . /var/www/html/

# Ensure index.php is the default entry point and permissions are set for Apache
RUN printf "<IfModule mod_dir.c>\n    DirectoryIndex index.php index.html\n</IfModule>\n" > /etc/apache2/mods-available/dir.conf \
    && chown -R www-data:www-data /var/www/html

# Default Render port
ENV PORT=10000
EXPOSE 10000

# Configure Apache at startup to bind to 0.0.0.0:$PORT (defaulting to 10000)
CMD ["sh", "-c", "PORT=${PORT:-10000} && sed -i \"s/^Listen .*/Listen 0.0.0.0:${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:[0-9]*>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
