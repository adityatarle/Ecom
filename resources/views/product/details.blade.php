@include('layout.header')

@php
    $mainImage = \App\Support\ProductImage::url($product->id, $product->images->first()->image_path ?? null);
    $placeholders = config('storefront.placeholder_images');
    $gallery = collect($placeholders)->take(4)->values();
    $price = $pricingBreakup['grand_total'] ?? $product->price;
    $avgRating = isset($reviews) && $reviews->count()
        ? round($reviews->avg('rating'), 1)
        : 4.8;
    $reviewCount = isset($reviews) ? $reviews->count() : 0;
@endphp

<section class="border-b border-ink/5 py-5">
    <div class="container-store">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-mist">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
            <span>/</span>
            <a href="{{ route('products') }}" class="hover:text-ink">Shop</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('products', ['category' => $product->category->name]) }}" class="hover:text-ink">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-ink">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<section class="py-10 lg:py-14">
    <div class="container-store grid gap-10 lg:grid-cols-2 lg:gap-14">
        {{-- Gallery --}}
        <div>
            <div class="relative aspect-[4/5] overflow-hidden bg-stone">
                <img id="main-product-image" src="{{ $mainImage }}" alt="{{ $product->name }}" class="h-full w-full object-cover" referrerpolicy="no-referrer">
                <span class="absolute left-4 top-4 bg-ink px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-white">Bestseller</span>
            </div>
            <div class="mt-4 flex gap-3 overflow-x-auto pb-1">
                @foreach ($gallery as $index => $url)
                    @php $thumb = $index === 0 ? $mainImage : $url; @endphp
                    <button type="button" class="thumb-btn h-20 w-20 shrink-0 overflow-hidden border-2 transition {{ $index === 0 ? 'border-gold' : 'border-transparent hover:border-ink/20' }}" data-image="{{ $thumb }}">
                        <img src="{{ $thumb }}" alt="" class="h-full w-full object-cover" referrerpolicy="no-referrer">
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Buy box --}}
        <div>
            @if($product->category)
                <p class="text-xs uppercase tracking-[0.22em] text-mist">{{ $product->category->name }}</p>
            @endif
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight sm:text-4xl">{{ $product->name }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-3 text-sm">
                <div class="flex items-center gap-1 text-gold-dim" aria-label="{{ $avgRating }} out of 5">
                    @for($i = 1; $i <= 5; $i++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= round($avgRating) ? 'fill-current' : 'fill-none opacity-40' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                        </svg>
                    @endfor
                </div>
                <span class="text-mist">{{ $avgRating }} · {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</span>
                <a href="#reviews" class="text-gold-dim hover:underline">Read reviews</a>
            </div>

            <div class="mt-6 border-y border-ink/10 py-5">
                <div class="flex flex-wrap items-end gap-3">
                    <p class="font-display text-3xl font-semibold text-ink">₹{{ number_format($price, 2) }}</p>
                    @if($product->old_price)
                        <p class="text-lg text-mist line-through">₹{{ number_format($product->old_price, 2) }}</p>
                    @endif
                </div>
                <p class="mt-1 text-sm text-mist">Inclusive of all taxes · Transparent metal & stone breakup</p>
            </div>

            <div class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                <div class="border border-ink/8 bg-white px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-mist">Availability</p>
                    <p class="mt-1 font-semibold text-emerald-700">In stock · Ready to ship</p>
                </div>
                <div class="border border-ink/8 bg-white px-4 py-3">
                    <p class="text-xs uppercase tracking-wide text-mist">Delivery</p>
                    <p class="mt-1 font-semibold text-ink">7–10 business days</p>
                </div>
                @if($product->sku)
                    <div class="border border-ink/8 bg-white px-4 py-3">
                        <p class="text-xs uppercase tracking-wide text-mist">SKU</p>
                        <p class="mt-1 font-semibold text-ink">{{ $product->sku }}</p>
                    </div>
                @endif
                @if($product->location)
                    <div class="border border-ink/8 bg-white px-4 py-3">
                        <p class="text-xs uppercase tracking-wide text-mist">Available in</p>
                        <p class="mt-1 font-semibold text-ink">{{ $product->location }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 space-y-4">
                <div class="flex flex-wrap items-center gap-4">
                    <label class="text-sm font-medium text-mist" for="qty">Qty</label>
                    <div class="inline-flex items-center border border-ink/10">
                        <button type="button" class="px-3 py-2 hover:bg-stone" data-qty-change="-1" aria-label="Decrease">−</button>
                        <input id="qty" type="number" min="1" max="10" value="1" class="w-12 border-0 bg-transparent text-center text-sm font-semibold focus:outline-none" readonly>
                        <button type="button" class="px-3 py-2 hover:bg-stone" data-qty-change="1" aria-label="Increase">+</button>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button" class="btn-gold add_to_cart1 flex-1 sm:flex-none" data-id="{{ $product->id }}">Add to cart</button>
                    <button type="button" class="btn-ink add_to_wishlist" data-id="{{ $product->id }}">Add to wishlist</button>
                    <a href="{{ route('checkout') }}" class="btn-ghost" onclick="document.querySelector('.add_to_cart1[data-id=\'{{ $product->id }}\']')?.click()">Buy now</a>
                </div>
            </div>

            <div class="prose prose-sm mt-8 max-w-none text-mist">
                {!! $product->description ?: '<p>Handcrafted jewelry from the SK Ornaments atelier in Jaipur — designed for everyday elegance and heirloom moments.</p>' !!}
            </div>

            <div class="mt-8 space-y-3">
                <details class="border border-ink/10 bg-white open:pb-4" open>
                    <summary class="cursor-pointer list-none px-4 py-4 font-display text-sm font-semibold tracking-wide">Price breakup</summary>
                    <div class="overflow-x-auto px-4 pb-2">
                        <table class="w-full min-w-[28rem] text-left text-sm">
                            <thead class="border-b border-ink/10 text-mist">
                                <tr>
                                    <th class="py-2 font-medium">Component</th>
                                    <th class="py-2 font-medium">Weight</th>
                                    <th class="py-2 font-medium">Rate</th>
                                    <th class="py-2 font-medium">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($pricingBreakup['components'] ?? []) as $component)
                                    <tr class="border-b border-ink/5">
                                        <td class="py-2">{{ $component->component }}</td>
                                        <td class="py-2">{{ $component->weight ?? '—' }}</td>
                                        <td class="py-2">{{ $component->rate ? '₹' . number_format($component->rate, 2) : '—' }}</td>
                                        <td class="py-2">₹{{ number_format($component->total_value, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr class="border-b border-ink/5">
                                        <td class="py-3 text-mist" colspan="4">Detailed breakup will appear once pricing components are added for this piece.</td>
                                    </tr>
                                @endforelse
                                <tr class="border-b border-ink/5">
                                    <td class="py-2" colspan="3">Subtotal</td>
                                    <td class="py-2">₹{{ number_format($pricingBreakup['subtotal'] ?? $product->price, 2) }}</td>
                                </tr>
                                <tr class="border-b border-ink/5">
                                    <td class="py-2" colspan="3">Labour</td>
                                    <td class="py-2">₹{{ number_format($pricingBreakup['labour_charges'] ?? 0, 2) }}</td>
                                </tr>
                                <tr class="border-b border-ink/5">
                                    <td class="py-2" colspan="3">GST ({{ $pricingBreakup['gst_percentage'] ?? 0 }}%)</td>
                                    <td class="py-2">₹{{ number_format($pricingBreakup['gst_amount'] ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-3 font-semibold" colspan="3">Grand total</td>
                                    <td class="py-3 font-semibold">₹{{ number_format($price, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </details>

                <details class="border border-ink/10 bg-white">
                    <summary class="cursor-pointer list-none px-4 py-4 font-display text-sm font-semibold tracking-wide">Shipping & returns</summary>
                    <div class="space-y-2 px-4 pb-4 text-sm text-mist">
                        <p>Complimentary shipping across India.</p>
                        <p>Estimated delivery in 7–10 business days.</p>
                        <p>Easy 7-day returns / exchange on unused pieces with original packaging.</p>
                    </div>
                </details>

                <details class="border border-ink/10 bg-white">
                    <summary class="cursor-pointer list-none px-4 py-4 font-display text-sm font-semibold tracking-wide">Care guide</summary>
                    <div class="space-y-2 px-4 pb-4 text-sm text-mist">
                        <p>Store in a soft pouch away from moisture.</p>
                        <p>Avoid perfume and chemicals directly on the piece.</p>
                        <p>Wipe gently with a soft cloth after wear.</p>
                    </div>
                </details>
            </div>

            <div class="mt-8">
                @include('partials.store-trust')
            </div>

            <div class="mt-6 flex flex-wrap gap-4 text-sm">
                <a href="{{ route('product.review.create', $product->id) }}" class="font-medium text-gold-dim hover:underline">Write a review</a>
                <span class="text-ink/20">|</span>
                <button type="button" class="text-mist hover:text-ink" onclick="navigator.clipboard?.writeText(window.location.href); this.textContent='Link copied';">Share product</button>
            </div>
        </div>
    </div>
</section>

{{-- Reviews --}}
<section id="reviews" class="border-t border-ink/5 bg-white py-14">
    <div class="container-store">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="section-title">Customer reviews</h2>
                <p class="section-copy">{{ $avgRating }} average from {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</p>
            </div>
            <a href="{{ route('product.review.create', $product->id) }}" class="btn-ghost">Write a review</a>
        </div>

        <div class="mt-8 grid gap-4">
            @forelse(($reviews ?? collect()) as $review)
                <article class="border border-ink/8 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-display font-semibold">{{ $review->name }}</p>
                        <p class="text-xs text-mist">{{ optional($review->created_at)->format('d M Y') }}</p>
                    </div>
                    <div class="mt-2 flex gap-0.5 text-gold-dim">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="text-sm">{{ $i <= ($review->rating ?? 0) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <p class="mt-3 text-sm text-mist">{{ $review->review_text }}</p>
                </article>
            @empty
                <div class="border border-dashed border-ink/15 px-6 py-10 text-center">
                    <p class="font-display text-lg font-semibold">No reviews yet</p>
                    <p class="mt-2 text-sm text-mist">Be the first to share how this piece feels.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@if(isset($relatedProducts) && $relatedProducts->count())
<section class="border-t border-ink/5 bg-mesh py-16">
    <div class="container-store">
        <h2 class="section-title">You may also like</h2>
        <p class="section-copy">Related pieces from the same collection.</p>
        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($relatedProducts as $related)
                <x-product-card :product="$related" />
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    document.querySelectorAll('.thumb-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('main-product-image').src = btn.dataset.image;
            document.querySelectorAll('.thumb-btn').forEach((b) => {
                b.classList.toggle('border-gold', b === btn);
                b.classList.toggle('border-transparent', b !== btn);
            });
        });
    });

    const qtyInput = document.getElementById('qty');
    document.querySelectorAll('[data-qty-change]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const delta = Number(btn.dataset.qtyChange);
            const next = Math.min(10, Math.max(1, Number(qtyInput.value || 1) + delta));
            qtyInput.value = next;
        });
    });
</script>

@include('layout.footer')
