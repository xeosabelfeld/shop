<x-layout title="Спасибо за заказ">
    <h1>Спасибо за заказ!</h1>
    <p>Номер заказа: {{ $order->id }}</p>

    @foreach ($order->items as $item)
        <p>{{ $item->product->name }}, {{ $item->size }} × {{ $item->quantity }}</p>
    @endforeach

    <p>Итого: {{ $order->total }} ₽</p>

    <a href="{{ route('products.index') }}">Вернуться в каталог</a>
</x-layout>