# KARADA Tasks - Backend

## Технологии

* **PHP:** PHP 8.4.7 
* **Laravel:** 12.0
* **База данных:** PostgreSQL

## Установка

1.  **Склонируйте репозиторий (только бэкенд):**
    ```bash
    git clone https://github.com/salimovbeksultan/karada-tasks-backend
    cd karada-tasks-backend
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
    Откройте файл `.env` и укажите ваши настройки для подключения к базе данных (DB_DATABASE, DB_USERNAME, DB_PASSWORD)