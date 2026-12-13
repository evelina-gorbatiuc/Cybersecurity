# Лабораторная работа 5 — Контроль доступа

## Цель
Закрыть страницы с помощью сессий, ролей и разрешений (RBAC).

## Роли и права

| Роль           | Разрешения                                      |
|----------------|-------------------------------------------------|
| администратор  | admin_panel                                     |
| менеджер       | manager_panel, view_users, edit_user, delete_user |

## Структура
```
src/
├── db.php
├── auth.php              # require_login, require_permission, has_permission
├── login.php
├── logout.php
├── admin.php             # пространство администратора
├── manager.php           # пространство менеджера
├── edit_user.php
├── delete_user.php
└── 403.php
sql/
└── lab5.sql
```

## Важные функции
- `session_regenerate_id(true)` после входа
- `require_permission($conn, 'permission_name')`
- Проверка на сервере, а не только скрытие кнопок
- Корректный logout с уничтожением cookie
