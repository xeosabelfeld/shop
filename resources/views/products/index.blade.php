<x-layout title="Shop">

    <x-frame pad="p-0">
        <div class="relative">
            @if (file_exists(public_path('images/hero.jpg')))
                <img src="{{ asset('images/hero.jpg') }}" alt="" class="h-72 w-full object-cover opacity-70 md:h-96">
            @else
                <div class="h-72 bg-gradient-to-br from-void-panel to-black md:h-96"></div>
            @endif

            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

            <div class="absolute inset-0 flex flex-col justify-end p-6 md:items-end md:justify-center md:pr-16">
                <h1 class="font-display text-3xl font-bold uppercase leading-tight tracking-widest md:text-5xl">
                    Abandoned<br>Dojang
                </h1>
                <p class="mt-1 text-sm tracking-widest text-void-muted">COLLECTION</p>
                <p class="mt-2 text-xs text-void-muted">[ clothes for the forgotten ]</p>

                <a href="#featured" class="group mt-4 block w-fit">
                    <x-frame pad="px-5 py-2" class="group-hover:bg-void-accent">
                        <span class="text-sm">view collection →</span>
                    </x-frame>
                </a>
            </div>
        </div>
    </x-frame>

    <x-search-form class="mt-6 sm:hidden" />

    <div class="mt-8 flex items-center gap-3">
        <x-icon-star class="h-6 w-6 text-void-accent drop-shadow-[0_0_6px_rgba(139,111,232,1)]" />
        <h2 id="featured" class="glow-text font-display text-xl font-bold tracking-widest text-void-accent">FEATURED ITEMS</h2>
        <span class="h-px flex-1 bg-void-line"></span>
        <a href="{{ route('products.index') }}" class="text-xs text-void-muted hover:text-void-accent">view all →</a>
    </div>

    @if ($search !== '')
        <p class="mt-2 text-sm text-void-muted">// results for "{{ $search }}": {{ $products->count() }}</p>
    @endif

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="group block">
                <x-frame pad="p-0" class="h-full group-hover:bg-void-accent">
                    <div class="relative aspect-[4/5] bg-black">
                        <div class="absolute left-2 top-2 z-10">
                            <x-rarity-tag :rarity="$product->rarity" />
                        </div>
                        @if ($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}"
                                 class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="flex items-end justify-between gap-2 p-3 text-sm">
                        <div class="min-w-0">
                            <p class="uppercase">{{ $product->name }}</p>
                            <p class="mt-1 text-void-muted">{{ $product->price }} ₽</p>
                        </div>
                        <span class="shrink-0 border border-void-line p-2 group-hover:border-void-accent group-hover:text-void-accent">
                            <x-icon-cart />
                        </span>
                    </div>
                </x-frame>
            </a>
        @empty
            <p class="col-span-full text-void-muted">// nothing found</p>
        @endforelse
    </div>

    <p class="mt-10 text-right text-xs text-void-accent">// welcome to void.</p>
</x-layout>