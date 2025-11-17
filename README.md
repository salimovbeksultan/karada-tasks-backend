# KARADA Tasks - Backend

## Технологии

* **PHP:** PHP 8.4.7 
* **Laravel:** 12.0
* **База данных:** PostgreSQL

## Установка

1.  **Склонируйте репозиторий (только бэкенд):**
    ```bash
    git clone 
    cd [папка-бэкенда]
    ```

2.  **Установите PHP-зависимости:**
    ```bash
    composer install
    ```

3.  **Создайте файл `.env`:**
    ```bash
    cp .env.example .env
    ```

4.  **Сгенерируйте ключ приложения:**
    ```bash
    php artisan key:generate
    ```

5.  **Настройте `.env`:**
    Откройте файл `.env` и укажите ваши настройки для подключения к базе данных (DB_HOST, DB_PORT, DB_DATABASE, DB_