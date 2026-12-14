@include('layout.header')

@php
    $recommended = \App\Models\Product::with(['images', 'category'])->inRandomOrder()->take(4)->get();
    $count = count($wishlistItems);
@endphp

<section class="border-b border-ink/5 bg-mesh py-10">
    <div class="container-store">
        <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Saved for later</p>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">Wishlist</h1>
        <p class="mt-3 text-mist">{{ $count }} {{ Str::plural('piece', $count) }} waiting for you</p>
    </div>
</section>

<section class="py-12">
    <div class="container-store">
        @if($count > 0)
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border border-ink/8 bg-white px-5 py-4">
                <div>
                    <p class="font-display font-semibold">Your curated list</p>
                    <p class="mt-1 text-sm text-mist">Move pieces to cart when you’re ready, or keep exploring.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('products') }}" class="btn-ghost !py-2.5 text-xs">Continue shopping</a>
                    <a href="{{ route('cart.index') }}" class="btn-ink !py-2.5 text-xs">Go to cart</a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @if (Auth::check())
                    @foreach($wishlistItems as $item)
                        @php $product = $item->product; @endphp
                        @if($product)
                            <article class="product-card group border border-ink/8">
                                <div class="relative overflow-hidden">
                                    <a href="{{ route('product.details', $product->id) }}" class="product-card-media block">
                                        <img src="{{ \App\Support\ProductImage::url($product->id) }}" alt="{{ $product->name }}" loading="lazy" referrerpolicy="no-referrer">
                                    </a>
                                    <span class="absolute left-3 top-3 z-10 bg-white/95 px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-700">In stock</span>
                                </div>
                                <div class="flex flex-1 flex-col gap-3 overflow-visible p-4">
                                    @if($product->category)
                                        <p class="text-xs uppercase tracking-[0.18em] text-mist">{{ $product->category->name }}</p>
                                    @endif
                                    <h3 class="product-card-title">
                                        <a href="{{ route('product.details', $product->id) }}" class="block hover:text-gold-dim">{{ $product->name }}</a>
                                    </h3>
                                    <p class="font-display text-base font-semibold leading-normal">₹{{ number_format($product->price, 2) }}</p>
                                    <p class="text-xs leading-normal text-mist">Free shipping · 7-day returns</p>
                                    <div class="mt-auto flex gap-2 pt-2">
                                        <button type="button" class="btn-ink add_to_cart1 flex-1 !px-3 !py-2 text-xs" data-id="{{ $product->id }}">Add to cart</button>
                                        <form action="{{ route('wishlist.remove', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-ghost !px-3 !py-2 text-xs" title="Remove">✕</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @endforeach
                @else
                    @foreach($wishlistItems as $key => $item)
                        <article class="product-card border border-ink/8">
                            <div class="relative overflow-hidden">
                                <div class="product-card-media">
                                    <img src="{{ \App\Support\ProductImage::url((int) $key, $item['image'] ?? null) }}" alt="{{ $item['name'] }}" loading="lazy" referrerpolicy="no-referrer">
                                </div>
                                <span class="absolute left-3 top-3 z-10 bg-white/95 px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-700">In stock</span>
                            </div>
                            <div class="flex flex-1 flex-col gap-3 overflow-visible p-4">
                                <h3 class="product-card-title">{{ $item['name'] }}</h3>
                                <p class="font-display text-base font-semibold leading-normal">₹{{ number_format($item['price'], 2) }}</p>
                                <p class="text-xs leading-normal text-mist">Free shipping · 7-day returns</p>
                                <div class="mt-auto flex gap-2 pt-2">
                                    <button type="button" class="btn-ink add_to_cart1 flex-1 !px-3 !py-2 text-xs" data-id="{{ $key }}">Add to cart</button>
                                    <form action="{{ route('wishlist.remove', $key) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-ghost !px-3 !py-2 text-xs">✕</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>

            <div class="mt-10">
                @include('partials.store-trust')
            </div>
        @else
            <div class="mx-auto max-w-xl border border-dashed border-ink/15 bg-white px-6 py-16 text-center">
                <p class="font-display text-2xl font-semibold">Your wishlist is empty</p>
                <p class="mt-3 text-mist">Tap the heart on any piece to save it here for later.</p>
                <a href="{{ route('products') }}" class="btn-gold mt-8">Browse jewelry</a>
            </div>
        @endif

        @if($recommended->count())
            <section class="mt-16 border-t border-ink/5 pt-12">
                <h2 class="section-title">{{ $count > 0 ? 'More to explore' : 'Pieces you might love' }}</h2>
                <p class="section-copy">Fresh picks from the SK Ornaments collection.</p>
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($recommended as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</section>

@include('layout.footer')
