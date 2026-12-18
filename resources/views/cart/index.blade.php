<x-layout title="Корзина">
    <h1>Корзина</h1>

    @forelse ($items as $item)
        <div>
            <h2>{{ $item['product']->name }}</h2>
            <p>Размер: {{ $item['size'] }}</p>

            <form method="POST" action="{{ route('cart.update', $item['key']) }}">
                @csrf
                @method('PATCH')
                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" class="bg-void-bg text-void-text focus:outline-none focus:ring-void-akane focus:border-void-akane [color-scheme:dark]">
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
        <a href="{{ route('checkout.create') }}" class="block bg-void-bg text-void-text border border-void-akane rounded-lg py-2 mt-6 hover:bg-void-akane">Оформить заказ</a>
    @endif
</x-layout>