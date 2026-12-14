<form method="GET" action="{{ route('products.index') }}" {{ $attributes }}>
    <input type="search" name="q" value="{{ request('q') }}" placeholder="search..."
           class="w-full border-void-line bg-void-bg px-3 py-1 text-sm placeholder:text-void-muted focus:border-void-accent focus:ring-void-accent">
</form>