## Лабораторна робота № 11. HTTP-клієнт та інтеграція зовнішніх API

### 1. Отримання списку зовнішніх завдань (`GET /api/external/tasks`)
![Отримання списку завдань із JSONPlaceholder](1-get-all-tasks.png)

### 2. Отримання завдання за ідентифікатором (`GET /api/external/tasks/1`)
![Отримання одного завдання за ID](2-get-task-by-id.png)

### 3. Експорт нового завдання на зовнішній сервер (`POST /api/external/tasks`)
![Експорт завдання через POST-запит](3-post-create-task.png)

### 4. Обробка помилки для неіснуючого ID (`GET /api/external/tasks/9999`)
![Обробка статусу 404 Not Found](4-get-not-found.png)

### 5. Перевірка логування HTTP-запитів (`storage/logs/laravel.log`)
![Логи успішних та помилкових запитів](5-laravel-logs.png)