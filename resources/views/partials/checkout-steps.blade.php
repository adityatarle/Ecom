@props(['current' => 'cart'])

@php
    $steps = [
        'cart' => ['label' => 'Cart', 'route' => route('cart.index')],
        'checkout' => ['label' => 'Checkout', 'route' => route('checkout')],
        'done' => ['label' => 'Confirmation', 'route' => null],
    ];
    $order = array_keys($steps);
    $currentIndex = array_search($current, $order, true);
@endphp

<ol class="flex items-center gap-2 overflow-x-auto text-sm sm:gap-4">
    @foreach ($steps as $key => $step)
        @php
            $index = array_search($key, $order, true);
            $done = $index < $currentIndex;
            $active = $key === $current;
        @endphp
        <li class="flex shrink-0 items-center gap-2 sm:gap-4">
            @if ($index > 0)
                <span class="hidden h-px w-8 bg-ink/10 sm:block {{ $done || $active ? 'bg-gold' : '' }}"></span>
            @endif
            <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-semibold
                    {{ $active ? 'bg-ink text-white' : ($done ? 'bg-gold text-ink' : 'bg-stone text-mist') }}">
                    {{ $index + 1 }}
                </span>
                @if ($step['route'] && ($done || $active))
                    <a href="{{ $step['route'] }}" class="font-display text-sm font-semibold {{ $active ? 'text-ink' : 'text-gold-dim' }}">{{ $step['label'] }}</a>
                @else
                    <span class="font-display text-sm font-semibold {{ $active ? 'text-ink' : 'text-mist' }}">{{ $step['label'] }}</span>
                @endif
            </div>
        </li>
    @endforeach
</ol>
