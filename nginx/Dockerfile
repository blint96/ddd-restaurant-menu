FROM nginx:alpine

# Skopiuj konfigurację nginx
COPY nginx/default.conf.template /etc/nginx/templates/default.conf.template

# Skopiuj kod Symfony (public/)
COPY symfony/public /var/www/symfony/public

# Uprawnienia
RUN chown -R nginx:nginx /var/www/symfony

ENV PHP_UPSTREAM=php

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]