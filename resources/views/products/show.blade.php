<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="{{ route('products.index') }}">← Каталог</a>
    <a href="{{ route('cart.index') }}">Корзина</a>

    <h1>{{ $product->name }}</h1>
    <p>{{ $product->price }} ₽</p>
    <p>{{ $product->description }}</p>

    <form method="POST" action="{{ route('cart.add', $product) }}">
        @csrf

        <select name="size">
            @foreach (['S', 'M', 'L', 'XL'] as $size)
                <option value="{{ $size }}">{{ $size }}</option>
            @endforeach
        </select>

        @error('size')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">В корзину</button>
    </form>
</body>
</html>