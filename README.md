# ДЗ 2. Авторизация (Laravel UI)

Проект: Laravel 12 + laravel/ui (Bootstrap). Защищённый маршрут /profile
показывает имя, email и id авторизованного пользователя.

## Запуск после распаковки архива

1. Установить зависимости:
   composer install

2. Создать .env (в архиве уже есть):
   copy .env.example .env

3. Сгенерировать ключ приложения:
   php artisan key:generate

4. Сгенерировать каркас авторизации Laravel UI:
   php artisan ui bootstrap --auth
   (на вопрос о замене Controller.php ответить yes)

5. Собрать фронтенд (в отдельном терминале, держать запущенным):
   npm install
   npm run dev

6. Применить миграции и запустить сервер (во втором терминале):
   php artisan migrate
   php artisan serve

7. Открыть в браузере:
   - http://127.0.0.1:8000 — главная
   - http://127.0.0.1:8000/profile — профиль (требует входа)

Без входа браузер перебросит на страницу логина — это работает middleware auth.
Зарегистрируйтесь через Register и снова откройте /profile: увидите свои
ID, имя и email.

## Файлы задания

- routes/web.php — защищённый маршрут /profile (middleware auth)
- app/Http/Controllers/ProfileController.php — контроллер профиля
- resources/views/profile.blade.php — представление с именем, email и id

База данных по умолчанию — SQLite (файл database/database.sqlite создаётся
командой php artisan migrate автоматически).
