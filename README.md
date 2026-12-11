# Победители Континентального кубка IIHF

Учебный проект на Laravel 12 (лабораторные работы 3–6).
Автор: Сайфидинов Мустафо.

## Что реализовано

- **ЛР3** — CRUD победителей кубка: валидация, загрузка и уменьшение логотипа, Soft Delete.
- **ЛР4** — авторизация (Laravel Breeze), права через Gates (`@can`, контроллер, события модели),
  администратор (`is_admin`), восстановление и полное удаление, страница «Удалённые» (кто и что удалил),
  ссылки на пользователей по логину: `/users/{username}`.
- **ЛР5** — комментарии к объектам, дружба (многие ко многим) с событием обоюдной дружбы
  (`FriendAdded` → `MakeFriendshipMutual`), лента объектов друзей, подсветка комментариев друзей.
- **ЛР6** — REST API с OAuth2-аутентификацией (Laravel Passport), токены в профиле пользователя,
  признак `is_friend` в ответах API.

## Требования

- PHP 8.4 с расширениями `sqlite3`, `pdo_sqlite`, `gd`, **`sodium`** (включить в `php.ini`: `extension=sodium`)
- Composer
- Node.js (только если нужно пересобрать стили и скрипты; собранные файлы уже лежат в `public`)

## Запуск

```bash
composer install
cp .env.example .env            # в Windows: copy .env.example .env
php artisan key:generate
```

В `.env` поставьте `APP_LOCALE=ru` (сообщения на русском) и `DB_CONNECTION=sqlite`.

```bash
# пустая база SQLite (в Windows: New-Item database/database.sqlite)
touch database/database.sqlite

php artisan migrate
php artisan db:seed             # 5 победителей кубка с логотипами
php artisan storage:link

# Passport: ключи шифрования и клиент для персональных токенов
php artisan passport:keys
php artisan passport:client --personal --name="Cup Winners"

php artisan serve
```

Сайт: http://127.0.0.1:8000

> Не запускайте `php artisan passport:install`: миграции Passport уже есть в проекте,
> и команда добавит их копии.

## Пользователи и администратор

Зарегистрируйтесь на сайте (`/register`). Сделать пользователя администратором:

```bash
php artisan tinker
>>> $u = App\Models\User::where('email', 'ваш@email')->first();
>>> $u->is_admin = true;
>>> $u->save();
```

## REST API (ЛР6)

1. Войдите на сайт → меню с именем → **«Профиль и API-токены»** → «Создать токен».
2. В Postman в каждом запросе:
   - Authorization: **Bearer Token** → вставить токен;
   - Header `Accept: application/json`.

| Метод | Адрес | Что делает |
|---|---|---|
| GET | `/api/user` | владелец токена |
| GET | `/api/cup-winners` | список победителей |
| GET | `/api/cup-winners/{id}` | один победитель с комментариями |
| POST | `/api/cup-winners` | добавить победителя |
| PUT | `/api/cup-winners/{id}` | изменить (автор или администратор) |
| GET | `/api/comments` | все комментарии (`?cup_winner_id=1` — к одному объекту) |
| GET | `/api/comments/{id}` | один комментарий с данными победителя |
| POST | `/api/cup-winners/{id}/comments` | добавить комментарий |
| PUT | `/api/comments/{id}` | изменить комментарий (автор или администратор) |

Пример тела для `POST /api/cup-winners`:

```json
{
    "year": 2015,
    "final_date": "2015-01-09",
    "venue": "Ставангер",
    "country": "Норвегия",
    "winner": "Neman Grodno",
    "winner_country": "Беларусь"
}
```

Коды ответов: `200` — успешно, `201` — создано, `401` — нет токена, `403` — нет прав,
`404` — не найдено, `422` — ошибки в данных.

Поле `is_friend` в каждой записи: `true`, если владелец записи (автор объекта или комментария)
является другом пользователя, чей токен использован в запросе.