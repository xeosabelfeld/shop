<x-layout :title="$product->name">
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
</x-layout>