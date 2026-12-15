<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f5f5f5;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 40px 48px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
            text-align: center;
        }
        h1 { margin: 0 0 8px; }
        p { color: #555; }
        a.btn {
            display: inline-block;
            margin: 4px 6px;
            padding: 10px 20px;
            border-radius: 8px;
            background: #4f46e5;
            color: #fff;
            text-decoration: none;
        }
        a.btn:hover { background: #4338ca; }
        a.btn.ghost { background: #e5e7eb; color: #111; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Домашнее задание: авторизация</h1>
        <p>Задание 2. Laravel UI + защищённый контроллер профиля</p>
        <p>
            <a class="btn" href="{{ route('login') }}">Войти</a>
            <a class="btn ghost" href="{{ route('register') }}">Регистрация</a>
            <a class="btn ghost" href="{{ route('profile') }}">Профиль</a>
        </p>
    </div>
</body>
</html>
