FROM php:8.2-apache

# Argumento para versión del build
ARG BUILD_VERSION
ENV BUILD_VERSION=$BUILD_VERSION

# Copiar tu app PHP
COPY app/ /var/www/html/

EXPOSE 80
