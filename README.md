# Task API

REST API для управления задачами (CRUD) с аутентификацией через Laravel
Sanctum и поддержкой вложений через Spatie MediaLibrary.

# Стек технологий

-   PHP 8.2 + Laravel 10
-   PostgreSQL
-   Docker + Docker Compose
-   Laravel Sanctum (API токены)
-   Spatie MediaLibrary (для файлов)
-   Vite + JS фронтенд (если требуется)
-   L5 Swagger для документации API

# Установка и запуск

1.  Клонировать репозиторий:

    git clone https://github.com/Gall222/Task-api.git

2.  Запустить команду инициализации:

    make init

# Аутентификация

POST /api/login

Выполнить запрос (admin уже добавлен):

    {
      "email": "admin@admin.com",
      "password": "admin"
    }

Для доступа к защищённым эндпоинтам:

    Authorization: Bearer <token>

# Эндпоинты Task

  <p> <b>GET</b> <i>/api/tasks</i>  -      Получение списка задач с фильтрацией</p>
  <p> <b>POST</b> <i>/api/tasks</i> -     Создание новой задачи (поддержка вложений)</p>
  <p> <b>GET</b> <i>/api/tasks/{id}</i> - Получение конкретной задачи</p>
  <p> <b>PUT</b> <i>/api/tasks/{id}</i> -  Обновление задачи</p>
  <p> <b>DELETE</b> <i>/api/tasks/{id}</i> - Удаление задачи</p>

# Вложения и уведомления

-   Файлы загружаются через Spatie MediaLibrary
-   Хранятся в storage
-   В API возвращается attachment_url
-   После создания задачи отправляется email-уведомление
# Настройка реальных Email-уведомлений
- Создать пароль для почты в Яндекс id -> Пароли приложений
- В .env указать MAIL_USERNAME=адрес@yandex.ru и MAIL_PASSWORD=созданный_пароль_приложения

# Swagger документация

Генерация:

    docker-compose exec php php artisan l5-swagger:generate

Доступ:

    http://localhost:8000/api/documentation

# Примечания

-   Локальные email-уведомления через smtp.yandex.ru
-   Все эндпоинты, кроме login, защищены токеном Sanctum
-   Ссылки на вложения формируются через attachment_url
