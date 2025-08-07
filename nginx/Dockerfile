FROM nginx:1.18-alpine
RUN rm -rf /etc/nginx/conf.d/default.conf
COPY ./nginx/conf.d/settings-prod.conf.PROD /etc/nginx/conf.d/settings-prod.conf
COPY ./nginx/conf.d/vhost.conf /etc/nginx/conf.d/
COPY ./projects/htdocs/ /var/www/htdocs/
