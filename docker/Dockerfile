
FROM php:8.3-fpm-alpine

# Install NGINX
RUN apk add --no-cache nginx

# Create application and NGINX directories
RUN mkdir -p /run/nginx /var/www/html

# Copy website files
COPY app/ /var/www/html/

# Copy NGINX configuration
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Expose HTTP port
EXPOSE 80

# Start PHP-FPM and NGINX
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]
