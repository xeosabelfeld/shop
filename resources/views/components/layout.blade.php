@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-void-bg font-mono text-void-text">

    <header class="flex items-center justify-between gap-4 border-b border-void-line bg-void-panel px-4 py-3 text-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}">void.store@shop</a>
            <span class="hidden text-void-muted lg:inline">// underground clothing archive</span>
        </div>

        <nav class="hidden gap-6 md:flex">
            <a href="{{ route('products.index') }}" class="hover:text-void-accent">[ home ]</a>
            <a href="{{ route('products.index') }}#featured" class="hover:text-void-accent">[ shop ]</a>
            <span class="cursor-default text-void-muted opacity-50" title="coming soon">[ lookbook ]</span>
            <span class="cursor-default text-void-muted opacity-50" title="coming soon">[ about ]</span>
            <span class="cursor-default text-void-muted opacity-50" title="coming soon">[ contact ]</span>
        </nav>

        <div class="flex items-center gap-4">
            <x-search-form class="hidden w-44 sm:block" />

            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               aria-label="account" class="hover:text-void-accent">
                <x-icon-user />
            </a>

            <a href="{{ route('cart.index') }}" aria-label="cart" class="flex items-center gap-1 hover:text-void-accent">
                <x-icon-cart />
                <span>({{ collect(session('cart', []))->sum('quantity') }})</span>
            </a>
        </div>
    </header>

    <div class="mx-auto flex max-w-[1600px]">

        <aside class="hidden w-56 shrink-0 flex-col gap-4 border-r border-void-line p-4 lg:flex">
            <a href="{{ route('products.index') }}">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="VOID" class="w-full">
                @else
                    <span class="font-display text-5xl font-bold tracking-widest">VOID/</span>
                @endif
            </a>

            <div>
                <p class="text-lg">虚空の衣服</p>
                <p class="mt-1 text-xs text-void-muted">not just clothes.<br>a part of you.</p>
            </div>

            <x-frame>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('products.index') }}" class="hover:text-void-accent">&gt; All Items</a></li>
                    <li><a href="{{ route('products.index') }}#featured" class="text-void-accent">&gt; Pants</a></li>
                </ul>
            </x-frame>

            <x-frame>
                <p class="text-xs leading-relaxed text-void-muted">
                    &gt; new drop...<br>
                    &gt; soon<br>
                    &gt; stay tuned.
                </p>
            </x-frame>

            <p class="mt-auto pt-8 text-xs text-void-muted">&copy; VOID. {{ date('Y') }}</p>
        </aside>

        <main class="min-w-0 flex-1 p-4">
            {{ $slot }}
        </main>

        <aside class="hidden w-44 shrink-0 flex-col gap-4 border-l border-void-line p-4 xl:flex">
            <x-frame>
                <p class="text-xs leading-relaxed text-void-muted">
                    in a world<br>of noise,<br>be the silence.<br>
                    <span class="text-void-accent">// void.</span>
                </p>
            </x-frame>

            <p class="mx-auto text-2xl tracking-widest text-void-muted [writing-mode:vertical-rl]">ヴォイド</p>

            <x-frame>
                <p class="text-xs leading-relaxed text-void-muted">
                    &gt;_<br>
                    &gt; loading...<br>
                    &gt; 100%<br>
                    &gt; ready
                </p>
            </x-frame>

            <div class="barcode"></div>
        </aside>
    </div>

    <footer class="border-t border-void-line p-4 text-xs text-void-muted lg:hidden">
        &copy; VOID. {{ date('Y') }}
    </footer>

</body>
</html>