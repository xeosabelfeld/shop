<x-layout title="Shop">
    <section class="relative overflow-hidden border border-void-line bg-gradient-to-br from-void-panel to-black">
        @if (file_exists(public_path('images/hero.jpg')))
            <img src="{{ asset('images/hero.jpg') }}" alt="" class="h-64 w-full object-cover opacity-70 md:h-80">
        @else
            <div class="h-64 md:h-80"></div>
        @endif

        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

        <div class="absolute inset-0 flex flex-col justify-end p-6 md:items-end md:justify-center md:pr-12">
            <h1 class="font-display text-3xl font-bold uppercase leading-tight tracking-widest md:text-5xl">
                Abandoned<br>Dojang
            </h1>
            <p class="mt-1 text-sm tracking-widest text-void-muted">COLLECTION</p>
            <p class="mt-2 text-xs text-void-muted">[ clothes for the forgotten ]</p>
            <a href="#featured"
               class="mt-4 w-fit border border-void-text px-5 py-2 text-sm hover:border-void-accent hover:text-void-accent">
                view collection →
            </a>
        </div>
    </section>

    <x-search-form class="mt-6 sm:hidden" />

    <h2 id="featured" class="glow-text mt-8 font-display text-xl font-bold tracking-widest text-void-accent">FEATURED ITEMS</h2>

    @if ($search !== '')
        <p class="mt-2 text-sm text-void-muted">// results for "{{ $search }}": {{ $products->count() }}</p>
    @endif

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}"
               class="glow-box block border border-void-line bg-void-panel hover:border-void-accent">
                <div class="relative aspect-[4/5] bg-black">
                    <div class="absolute left-2 top-2 z-10">
                        <x-rarity-tag :rarity="$product->rarity" />
                    </div>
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
        @empty
            <p class="col-span-full text-void-muted">// nothing found</p>
        @endforelse
    </div>
</x-layout>