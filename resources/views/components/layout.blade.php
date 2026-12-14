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

    <header class="flex items-center justify-between border-b border-void-line bg-void-panel px-4 py-3 text-sm">
        <a href="{{ route('products.index') }}" class="text-void-muted">void.store@shop</a>

        <nav class="hidden gap-6 md:flex">
            <a href="{{ route('products.index') }}" class="hover:text-void-accent">[ home ]</a>
            <a href="{{ route('products.index') }}" class="hover:text-void-accent">[ shop ]</a>
        </nav>

        <x-search-form class="hidden w-48 sm:block" />

        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="hover:text-void-accent">account</a>
            @else
                <a href="{{ route('login') }}" class="hover:text-void-accent">login</a>
            @endauth
            <a href="{{ route('cart.index') }}" class="hover:text-void-accent">
                cart ({{ collect(session('cart', []))->sum('quantity') }})
            </a>
        </div>
    </header>

    <div class="mx-auto flex max-w-7xl">
        <aside class="hidden w-56 shrink-0 border-r border-void-line p-4 md:block">
            <a href="{{ route('products.index') }}" class="font-display text-4xl font-bold tracking-widest">VOID/</a>
            <p class="mt-2 text-xs text-void-muted">not just clothes.<br>a part of you.</p>

            <ul class="mt-6 space-y-2 text-sm">
                <li><a href="{{ route('products.index') }}" class="hover:text-void-accent">&gt; All Items</a></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-void-accent">&gt; Pants</a></li>
            </ul>
        </aside>

        <main class="min-w-0 flex-1 p-4">
            {{ $slot }}
        </main>
    </div>

    <footer class="border-t border-void-line p-4 text-xs text-void-muted">
        &copy; VOID. {{ date('Y') }}
    </footer>

</body>
</html>