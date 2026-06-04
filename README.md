# Library API

REST API для мобильного приложения «Библиотека книг».  
PHP 8.2 | MySQL 8 | MVC | Без сторонних библиотек | Без Composer

---

## Структура проекта

```
library-api/
├── config/
│   ├── database.php       # Настройки подключения к БД
│   └── routes.php         # Все маршруты API
├── database/
│   └── migrations/        # SQL-миграции
│       ├── 001_create_users_table.sql
│       ├── 002_create_books_table.sql
│       └── 003_create_library_access_table.sql
├── public/
│   ├── index.php          # Точка входа (front controller)
│   └── .htaccess          # Для Apache
├── src/
│   ├── Controllers/       # MVC: Controllers
│   │   ├── AuthController.php
│   │   ├── BookController.php
│   │   ├── SearchController.php
│   │   └── UserController.php
│   ├── Core/              # Ядро фреймворка
│   │   ├── Autoloader.php
│   │   ├── Database.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── Router.php
│   ├── Models/            # MVC: Models (данные хранятся в Services через PDO)
│   └── Services/          # Сервисный слой (бизнес-логика)
│       ├── AuthService.php
│       ├── BookService.php
│       ├── SearchService.php
│       └── UserService.php
├── migrate.php            # Скрипт запуска миграций
└── README.md
```

---

## Быстрый старт

### 1. Настрой подключение к БД

Открой файл `config/database.php` и укажи свои данные:

```php
return [
    'host'     => 'localhost',
    'port'     => '3306',
    'dbname'   => 'library_api',
    'user'     => 'root',    // ← твой пользователь MySQL
    'password' => '',        // ← твой пароль MySQL
];
```

### 2. Запусти миграции (создаст БД и таблицы)

Открой терминал в папке проекта и выполни:

```bash
php migrate.php
```

Увидишь:
```
Connected to MySQL.
Database `library_api` ready.
Applied: 001_create_users_table.sql
Applied: 002_create_books_table.sql
Applied: 003_create_library_access_table.sql
All migrations completed successfully!
```

### 3. Запусти PHP-сервер

```bash
php -S localhost:8000 -t public
```

> API доступно по адресу: `http://localhost:8000`

---

## Запуск через IntelliJ IDEA

1. Откройте папку `library-api` в IDEA (File → Open)
2. Открой терминал внутри IDEA (View → Tool Windows → Terminal)
3. Выполни сначала `php migrate.php`, затем `php -S localhost:8000 -t public`
4. Тестируй через встроенный HTTP-клиент IDEA или Postman

---

## API Endpoints

### Авторизация (публичные)

| Метод | URL | Описание |
|-------|-----|----------|
| POST | `/api/auth/register` | Регистрация |
| POST | `/api/auth/login` | Вход |

### Пользователи (нужен токен)

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/users` | Список всех участников |
| POST | `/api/users/access` | Дать доступ к библиотеке |

### Книги (нужен токен)

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/books` | Мои книги |
| POST | `/api/books` | Создать книгу |
| GET | `/api/books/{id}` | Открыть книгу |
| PUT | `/api/books/{id}` | Сохранить книгу |
| DELETE | `/api/books/{id}` | Удалить книгу (soft delete) |
| POST | `/api/books/{id}/restore` | Восстановить книгу |
| GET | `/api/users/{userId}/books` | Книги другого пользователя |

### Поиск (нужен токен)

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/search?q=текст&source=google` | Поиск через Google Books |
| GET | `/api/search?q=текст&source=mif` | Поиск через MIF |
| POST | `/api/books/found` | Сохранить найденную книгу |

---

## Примеры запросов

### Регистрация
```http
POST http://localhost:8000/api/auth/register
Content-Type: application/json

{
    "login": "anna",
    "password": "secret123",
    "password_confirm": "secret123"
}
```
Ответ:
```json
{
    "token": "a3f8c2d1e9b6..."
}
```

### Вход
```http
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
    "login": "anna",
    "password": "secret123"
}
```

### Создать книгу (с текстом)
```http
POST http://localhost:8000/api/books
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "title": "Моя первая книга",
    "content": "Текст книги здесь..."
}
```

### Создать книгу (с файлом .txt)
```http
POST http://localhost:8000/api/books
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

title=Название книги
file=@/path/to/book.txt
```

### Дать доступ к библиотеке
```http
POST http://localhost:8000/api/users/access
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "user_id": 2
}
```

### Поиск книг
```http
GET http://localhost:8000/api/search?q=гарри поттер&source=google
Authorization: Bearer YOUR_TOKEN
```

### Сохранить найденную книгу
```http
POST http://localhost:8000/api/books/found
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
    "title": "Название с Google",
    "description": "Описание книги или URL"
}
```

---

## Авторизация

Все защищённые эндпоинты требуют заголовок:
```
Authorization: Bearer <токен>
```

Токен получается при регистрации или входе.

---

## Схема базы данных (3НФ)

```
users
  id | login | password_hash | token | created_at | updated_at

books
  id | user_id (FK→users) | title | content | created_at | updated_at | deleted_at

library_access
  id | owner_id (FK→users) | granted_user_id (FK→users) | created_at
```

- `deleted_at IS NULL` — книга активна
- `deleted_at IS NOT NULL` — книга удалена (soft delete, можно восстановить)
- `library_access` — кому выдан доступ к библиотеке

---

## Требования

- PHP 8.2+
- MySQL 8+
- Расширения PHP: `pdo`, `pdo_mysql`, `json` (входят в стандартную поставку)
