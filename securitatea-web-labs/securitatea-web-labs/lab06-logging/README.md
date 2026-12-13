# Лабораторная работа 6 — Журналирование действий пользователей

## Цель
Вести журнал действий (кто, когда, что), защитить файл журнала и давать просматривать его только администратору.

## Формат записи
```
время | IP | пользователь | роль | событие | детали
```

## События
LOGIN_SUCCESS, LOGIN_FAILED, LOGIN_BLOCKED_INPUT, LOGOUT, PAGE_VIEW, ACCESS_DENIED, USER_EDIT, USER_DELETE, VIEW_LOG

## Структура
```
src/
├── db.php, auth.php, logger.php
├── login.php, logout.php
├── admin.php, manager.php
├── view_log.php
└── logs/
    ├── .htaccess          # Require all denied
    └── app.log            # создаётся автоматически
sql/
└── lab6.sql               # + разрешение view_log
```

## Особенности
- `log_clean()` — защита от подделки строк журнала
- Ротация при > 1 МБ (хранятся 5 архивов)
- Просмотр только с разрешением `view_log`
