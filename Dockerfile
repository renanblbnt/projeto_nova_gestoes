FROM php:8.2-apache

# Ativa o módulo rewrite do Apache para gerenciamento amigável de rotas
RUN a2enmod rewrite

# Copia todos os arquivos do projeto para o diretório padrão do Apache no container
COPY . /var/www/html/

# Aponta a raiz pública do Apache para a nossa pasta public/, protegendo o diretório src/
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/apache2.conf

# Expõe a porta interna do container
EXPOSE 80