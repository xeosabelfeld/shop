<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="{{ route('products.index') }}">← Назад в каталог</a>

    <h1>{{ $product->name }}</h1>
    <p>{{ $product->price }} ₽</p>
    <p>{{ $product->description }}</p>
</body>
</html>