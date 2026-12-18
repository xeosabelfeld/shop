<x-layout title="Оформление заказа">
    <a href="{{ route('cart.index') }}">← В корзину</a>

    <h1>Оформление заказа</h1>

    @foreach ($items as $item)
        <p>{{ $item['product']->name }}, {{ $item['size'] }} × {{ $item['quantity'] }}</p>
    @endforeach
    <p>Итого: {{ $total }} ₽</p>

    <form method="POST" action="{{ route('checkout.store') }}" class="flex flex-col gap-4">
        @csrf
        <div class="flex flex-col gap-2">
        <label>Имя</label>
        <input type="text" name="name" value="{{ old('name') }}" class="bg-void-bg text-void-text focus:outline-none focus:ring-void-akane focus:border-void-akane">
        @error('name') <p>{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-2">
        <label>Телефон</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="bg-void-bg text-void-text focus:outline-none focus:ring-void-akane focus:border-void-akane">
        @error('phone') <p>{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-2">
        <label>Адрес</label>
        <input type="text" name="address" value="{{ old('address') }}" class="bg-void-bg text-void-text focus:outline-none focus:ring-void-akane focus:border-void-akane">
        @error('address') <p>{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-void-bg text-void-text border border-void-akane rounded-lg py-2 mt-8 bg-red-800 hover:bg-void-akane">Оформить заказ</button>
    </form>
</x-layout>