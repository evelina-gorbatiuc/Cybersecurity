# Лабораторная работа 4 — Защита конфиденциальных данных

## Цель
Показать опасность хранения паролей открытым текстом и перейти на bcrypt.

## Ключевые моменты
- MD5 / SHA1 слишком быстрые → непригодны
- `password_hash($pass, PASSWORD_DEFAULT)` → bcrypt + случайная соль
- `password_verify()` при входе
- Соль хранится внутри хеша

## Структура
```
src/
├── db.php
├── login.php
├── admin.php
├── show_users.php      # Показывает таблицу (для демонстрации)
├── hash_passwords.php  # Одноразовый скрипт миграции
└── logout.php
sql/
└── lab4.sql
```

## Запуск
1. Создайте БД `lab4` (`sql/lab4.sql`) — пароли сначала в открытом виде
2. Откройте `show_users.php` — видно plain-text
3. Запустите `hash_passwords.php` один раз
4. Снова `show_users.php` — только `$2y$10$...`
5. Вход работает через `password_verify`
