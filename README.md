# 📊 Laravel + Docker – Useful Commands & Version Info  

## 🔹 Summary Table  

| Tool            | Your Version            | Latest Version | Latest Release Date |
|-----------------|-------------------------|----------------|----------------------|
| Docker Engine   | 27.4.0                  | 28.3.3         | July 29, 2025        |
| Docker Compose  | v2.31.0-desktop.2       | v2.39.2        | August 8, 2025       |
| Composer        | 2.8.4                   | 2.8.11         | August 21, 2025      |

### ✅ Recommendations  
- Update **Docker Engine** to `28.3.3` to get the latest core improvements and security patches.  
- Upgrade **Docker Compose** to `v2.39.2` for new features and compatibility.  
- Update **Composer** to `2.8.11` to benefit from recent bug fixes and optimizations.  

---

## 🔹 Docker Services  

Start containers:  
```bash
docker-compose up -d
```

- **Laravel app** → container `laravel-app`  
- **Nginx** → [http://localhost:8000](http://localhost:8000)  
- **phpMyAdmin** → [http://localhost:8081](http://localhost:8081)  
- **MySQL** → `localhost:3308`  

---

## 🔹 Import Database  

Copy and import SQL file into MySQL container:  
```bash
# Copy SQL file into container
docker cp D:\xmp8.1\htdocs\fitindiaupdate\fitindia.sql laravel-mysql:/fitindia.sql

# Enter MySQL container
docker exec -it laravel-mysql bash

# Import database
mysql -u laraveluser -plaravelpass fitindianew < /fitindia.sql

# Verify tables
docker exec -it laravel-mysql mysql -u laraveluser -plaravelpass fitindianew -e "SHOW TABLES;"
```

---

## 🔹 Start / Restart Docker  

```bash
# First time setup
docker-compose up --build -d

# Later updates
docker-compose down
docker-compose up --build -d

# Quick restart without rebuild
docker-compose restart
```

---
# PHP 8.3 FPM Docker Setup for Laravel

This Dockerfile is configured for running **Laravel** applications with PHP 8.3-FPM.  
It includes required extensions, Composer, and proper permissions setup.

---

## 🚀 Dockerfile

```dockerfile
FROM php:8.3-fpm

WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    git \
    libzip-dev \
    libicu-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configure GD
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# Install PHP extensions
RUN docker-php-ext-install \
       pdo_mysql \
       mbstring \
       exif \
       pcntl \
       bcmath \
       gd \
       zip \
       opcache \
       intl \
       sockets

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set permissions
RUN chown -R www-data:www-data /var/www/html


# 🚀 Laravel Dockerized Setup (PHP 8.3 + Nginx + MySQL + phpMyAdmin)

This setup provides a ready-to-use **Laravel development environment** using Docker.  
It includes:
- PHP 8.3 FPM with necessary extensions
- Nginx web server
- MySQL 8.0 database
- phpMyAdmin for DB management
- Composer for dependencies

---

## 📂 Dockerfile

```dockerfile
FROM php:8.3-fpm

WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    git \
    libzip-dev \
    libicu-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Configure GD
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# Install PHP extensions
RUN docker-php-ext-install \
       pdo_mysql \
       mbstring \
       exif \
       pcntl \
       bcmath \
       gd \
       zip \
       opcache \
       intl \
       sockets

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set permissions
RUN chown -R www-data:www-data /var/www/html
