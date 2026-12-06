FROM php:8.2-apache

# Instala a extensão do PostgreSQL para o PDO
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Copia todos os arquivos do projeto para a pasta do servidor web
COPY . /var/www/html/

# Cria a pasta uploads e dá permissão de escrita para salvar fotos
RUN mkdir -p /var/www/html/uploads && chmod -R 777 /var/www/html/uploads

EXPOSE 80