FROM php:8.2-apache

# COPY . /var/www/html -> . allows to insert any malicious file
# We have to restrict to known file types
COPY ./*.php /var/www/html/
COPY ./*.db /var/www/html/

# RUN chmod -R 777 /var/www/html
# Removed because Apache runs as already allowed user
# for /var/www/html

# Ensure Apache user owns the app and DB
RUN chown -R www-data:www-data /var/www/html \
    && chmod 750 /var/www/html \
    && chmod 640 /var/www/html/*.db

EXPOSE 80
