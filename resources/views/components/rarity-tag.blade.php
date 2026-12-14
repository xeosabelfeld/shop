@props(['rarity'])

@php
    $styles = [
        'new' => 'bg-void-accent text-void-bg',
        'limited' => 'bg-violet-900 text-violet-200',
        'last pieces' => 'bg-red-900 text-red-200',
        'sold out' => 'bg-zinc-700 text-zinc-300',
    ];
@endphp

@if (isset($styles[$rarity]))
    <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $styles[$rarity] }}">
        {{ $rarity }}
    </span>
@endif