@props(['product'])

<article {{ $attributes->merge(['class' => 'product-card group']) }}>
    <a href="{{ route('products') }}" class="product-card-media block">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy" referrerpolicy="no-referrer">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/40 via-transparent to-transparent opacity-0 transition group-hover:opacity-100"></div>
    </a>

    <div class="flex flex-1 flex-col gap-2 p-4">
        <span class="text-xs uppercase tracking-[0.18em] text-mist">{{ $product['category'] }}</span>

        <h3 class="font-display text-lg font-semibold leading-snug text-ink">
            <a href="{{ route('products') }}" class="hover:text-gold-dim">{{ $product['name'] }}</a>
        </h3>

        <div class="mt-auto flex items-baseline gap-2 pt-2">
            <span class="font-display text-base font-semibold text-ink">₹{{ number_format($product['price'], 2) }}</span>
            @if (!empty($product['old_price']))
                <span class="text-sm text-mist line-through">₹{{ number_format($product['old_price'], 2) }}</span>
            @endif
        </div>

        <div class="mt-3">
            <a href="{{ route('products') }}" class="btn-ink w-full !px-3 !py-2 text-xs">View collection</a>
        </div>
    </div>
</article>
