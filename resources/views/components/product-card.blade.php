@props(['product'])

@php
    $image = \App\Support\ProductImage::url($product->id, $product->images->first()->image_path ?? null);
@endphp

<article {{ $attributes->merge(['class' => 'product-card group']) }}>
    <a href="{{ route('product.details', $product->id) }}" class="product-card-media block">
        <img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy" referrerpolicy="no-referrer">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/40 via-transparent to-transparent opacity-0 transition group-hover:opacity-100"></div>
    </a>

    <div class="flex flex-1 flex-col gap-2 p-4">
        @if ($product->category)
            <a href="{{ route('products', ['category' => $product->category->name]) }}" class="text-xs uppercase tracking-[0.18em] text-mist hover:text-gold-dim">
                {{ $product->category->name }}
            </a>
        @endif

        <h3 class="product-card-title">
            <a href="{{ route('product.details', $product->id) }}" class="block hover:text-gold-dim">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto flex items-end justify-between gap-3 pt-2">
            <div class="flex items-baseline gap-2">
                <span class="font-display text-base font-semibold text-ink">₹{{ number_format($product->price, 2) }}</span>
                @if ($product->old_price)
                    <span class="text-sm text-mist line-through">₹{{ number_format($product->old_price, 2) }}</span>
                @endif
            </div>
        </div>

        <div class="mt-3 flex gap-2">
            <button type="button" class="btn-ink add_to_cart1 flex-1 !px-3 !py-2 text-xs" data-id="{{ $product->id }}">
                Add to cart
            </button>
            <button type="button" class="add_to_wishlist inline-flex h-10 w-10 items-center justify-center border border-ink/10 text-ink transition hover:border-gold hover:text-gold-dim" data-id="{{ $product->id }}" title="Add to wishlist" aria-label="Add to wishlist">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
            </button>
        </div>
    </div>
</article>
