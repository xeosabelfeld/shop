<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Каталог</h1>

    @foreach ($products as $product)
        <a href="{{ route('products.show', $product) }}">
            <h2>{{ $product->name }}</h2>
            <p>{{ $product->price }} ₽</p>
        </a>
    @endforeach
</body>
</html>