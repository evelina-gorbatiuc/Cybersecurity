# Лабораторная работа 2 — Методы предотвращения SQL-инъекций

## Цель
Показать, как SQL-инъекция позволяет обойти форму входа, и реализовать защиту на трёх уровнях.

## Структура
```
src/
├── db.php              # Подключение к БД
├── login.php           # Форма входа (защищённая)
├── admin.php           # Закрытая панель администратора
├── logout.php
└── assets/
    └── style.css
sql/
└── lab2.sql            # Создание БД и пользователей
```

## Защита
1. **Client-side** — JavaScript блокирует опасные символы (`' " ; # --`)
2. **Server-side** — regex + чёрный список SQL-ключевых слов
3. **Prepared statements** — данные никогда не склеиваются с SQL
4. **Хеширование** — `password_hash()` / `password_verify()`

## Запуск
1. Создайте БД `lab2` скриптом `sql/lab2.sql`
2. Скопируйте `src` → `htdocs/lab2securitatea`
3. Откройте `http://localhost/lab2securitatea/login.php`
