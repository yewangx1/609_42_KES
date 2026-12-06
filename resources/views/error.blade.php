<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ошибка</title>
</head>
<body>
    <h2 style="color: red;">{{ session('message') ?? 'Доступ запрещен' }}</h2>
    <a href="{{ url()->previous() }}">Назад</a>
</body>
</html>