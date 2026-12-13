# Лабораторная работа 3 — Предотвращение XSS-атак

## Цель
Показать XSS через гостевую книгу и защитить приложение на трёх уровнях.

## Структура
```
src/
├── index.php           # Гостевая книга (форма + список)
├── db.php
└── assets/style.css
sql/
└── guest.sql
```

## Защита
1. Client-side — запрет символов `<` `>`
2. Server-side — `preg_match` на HTML-теги
3. **htmlspecialchars()** при любом выводе (главная защита)

## Запуск
1. Создайте БД `guest` скриптом `sql/guest.sql`
2. Скопируйте `src` → `htdocs/guest-book`
3. Откройте `http://localhost/guest-book/`
