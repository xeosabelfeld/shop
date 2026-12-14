@props(['pad' => 'p-3'])

<div {{ $attributes->merge(['class' => 'frame-outer']) }}>
    <div class="frame-inner {{ $pad }}">{{ $slot }}</div>
</div>