## Установка

1. Клонируйте репозиторий
2. Откройте терминал в папке проекта
3. Выполните:

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

4. Откройте http://localhost:8000

## Доступы
Админ: Admin26 / Demo20
Пользователь: регистрируется через форму