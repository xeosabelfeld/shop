<x-layout title="Оформление заказа">
    <a href="{{ route('cart.index') }}">← В корзину</a>

    <h1>Оформление заказа</h1>

    @foreach ($items as $item)
        <p>{{ $item['product']->name }}, {{ $item['size'] }} × {{ $item['quantity'] }}</p>
    @endforeach
    <p>Итого: {{ $total }} ₽</p>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf

        <label>Имя</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <p>{{ $message }}</p> @enderror

        <label>Телефон</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
        @error('phone') <p>{{ $message }}</p> @enderror

        <label>Адрес</label>
        <input type="text" name="address" value="{{ old('address') }}">
        @error('address') <p>{{ $message }}</p> @enderror

        <button type="submit">Оформить заказ</button>
    </form>
</x-layout>