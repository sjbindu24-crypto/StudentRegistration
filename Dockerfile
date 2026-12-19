
# PHP environment
FROM php:8.3-cli

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Set PHP environment variables
ENV PHP_ENV=production

# Render assigns the PORT environment variable
ENV PORT=10000

# Expose application port
EXPOSE 10000

# Start PHP server
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT} -t /var/www/html"]
