<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="{{ route('products.index') }}">← Каталог</a>

    <h1>Корзина</h1>

    @forelse ($items as $item)
        <div>
            <h2>{{ $item['product']->name }}</h2>
            <p>Размер: {{ $item['size'] }}</p>

            <form method="POST" action="{{ route('cart.update', $item['key']) }}">
                @csrf
                @method('PATCH')
                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10">
                <button type="submit">Обновить</button>
            </form>

            <p>{{ $item['sum'] }} ₽</p>

            <form method="POST" action="{{ route('cart.remove', $item['key']) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </div>
    @empty
        <p>Корзина пуста.</p>
    @endforelse

    @if (count($items) > 0)
        <p>Итого: {{ $total }} ₽</p>
    @endif
</body>
</html>