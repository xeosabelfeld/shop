<x-layout title="Каталог">
    <h1>Каталог</h1>

    @foreach ($products as $product)
        <a href="{{ route('products.show', $product) }}">
            <h2>{{ $product->name }}</h2>
            <p>{{ $product->price }} ₽</p>
        </a>
    @endforeach
</x-layout>