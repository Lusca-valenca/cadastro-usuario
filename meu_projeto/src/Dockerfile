FROM php:8.2-apache

# Instala extensão do MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Ativa o módulo rewrite do Apache
RUN a2enmod rewrite

# Copia os arquivos da aplicação
COPY . /var/www/html/

EXPOSE 80
