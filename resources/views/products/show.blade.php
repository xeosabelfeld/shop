<x-layout :title="$product->name">
    <a href="{{ route('products.index') }}" class="text-sm text-void-muted hover:text-void-accent">&lt; back to shop</a>

    <div class="mt-4 grid gap-6 md:grid-cols-2">
        <div class="aspect-[4/5] border border-void-line bg-black">
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                     class="h-full w-full object-cover">
            @endif
        </div>

        <div>
            <h1 class="font-display text-2xl font-bold uppercase tracking-widest">{{ $product->name }}</h1>
            <p class="mt-2 text-xl text-void-accent">{{ $product->price }} ₽</p>
            <p class="mt-4 text-sm text-void-muted">{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-6">
                @csrf

                <p class="text-xs uppercase text-void-muted">size</p>
                <div class="mt-2 flex gap-2">
                    @foreach (['S', 'M', 'L', 'XL'] as $size)
                        <label>
                            <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" @checked($loop->first)>
                            <span class="block cursor-pointer border border-void-line px-4 py-2 text-sm peer-checked:border-void-accent peer-checked:text-void-accent">
                                {{ $size }}
                            </span>
                        </label>
                    @endforeach
                </div>

                @error('size')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror

                <button type="submit"
                        class="mt-6 w-full border border-void-accent px-4 py-3 text-sm uppercase tracking-widest text-void-accent hover:bg-void-accent hover:text-void-bg">
                    add to cart
                </button>
            </form>
        </div>
    </div>
</x-layout>