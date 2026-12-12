FROM php:8.3-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && npm install -g npm

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy composer files first for caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy package files first for caching
COPY package.json package-lock.json* ./
RUN npm install

# Copy the rest of the application
COPY . .

# Generate autoloader
RUN composer dump-autoload --optimize

# Setup Laravel
RUN cp .env.example .env \
    && php artisan key:generate \
    && sed -i 's/^DB_CONNECTION=sqlite/DB_CONNECTION=mysql/' .env \
    && sed -i 's/^# DB_HOST=127.0.0.1/DB_HOST=mysql/' .env \
    && sed -i 's/^# DB_PORT=3306/DB_PORT=3306/' .env \
    && sed -i 's/^# DB_DATABASE=laravel/DB_DATABASE=company_profile/' .env \
    && sed -i 's/^# DB_USERNAME=root/DB_USERNAME=laravel/' .env \
    && sed -i 's/^# DB_PASSWORD=/DB_PASSWORD=secret/' .env

# Build frontend assets
RUN npm run build

# Set permissions
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8000

COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

ENTRYPOINT ["docker-entrypoint"]

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
