@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header>
        <a href="{{ route('products.index') }}">Каталог</a>
        <a href="{{ route('cart.index') }}">
            Корзина ({{ collect(session('cart', []))->sum('quantity') }})
        </a>
    </header>

    <main>
        {{ $slot }}
    </main>

</body>
</html>