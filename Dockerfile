FROM php:8.3-cli

# Install git, unzip, and Composer
RUN apt-get update && apt-get install -y git unzip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

# Copy composer.json first and install afaya/edge-tts
COPY composer.json ./
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Copy the rest of your repository (including api/tts.php)
COPY . .

# Start PHP's built-in server on Render's dynamic $PORT
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t ."]
