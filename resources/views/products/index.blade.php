<x-layout title="Shop">
    <h1 class="font-display text-xl font-bold tracking-widest text-void-accent">FEATURED ITEMS</h1>

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($products as $product)
            <a href="{{ route('products.show', $product) }}"
               class="block border border-void-line bg-void-panel hover:border-void-accent">
                <div class="aspect-[4/5] bg-black">
                    @if ($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                             class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="p-3 text-sm">
                    <p class="uppercase">{{ $product->name }}</p>
                    <p class="mt-1 text-void-muted">{{ $product->price }} ₽</p>
                </div>
            </a>
        @endforeach
    </div>
</x-layout>