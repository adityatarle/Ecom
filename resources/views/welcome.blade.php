@include('layout.header')

@php
    $demoProducts = config('storefront.demo_products');
    $hasProducts = collect($productsByCategory['All'] ?? [])->isNotEmpty();
@endphp

{{-- Full-bleed hero --}}
<section class="relative isolate min-h-[88vh] overflow-hidden bg-atelier text-white">
    <div class="absolute inset-0 opacity-45">
        <img src="{{ config('storefront.hero_image') }}" alt="" class="h-full w-full object-cover mix-blend-luminosity" referrerpolicy="no-referrer">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/80 to-ink/20"></div>
    <div class="absolute -right-20 top-24 h-64 w-64 rounded-full bg-gold/20 blur-3xl animate-soft-pulse"></div>

    <div class="container-store relative flex min-h-[88vh] flex-col justify-end pb-16 pt-28 sm:justify-center sm:pb-24">
        <p class="animate-fade-up font-display text-sm font-semibold uppercase tracking-[0.35em] text-gold">SK Ornaments</p>
        <h1 class="animate-fade-up-delay mt-4 max-w-3xl font-display text-5xl font-bold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
            Jewelry shaped for light, made to last.
        </h1>
        <p class="animate-fade-up-late mt-5 max-w-lg text-base text-stone/80 sm:text-lg">
            Discover Jaipur-crafted rings, necklaces, and heirloom pieces — quiet luxury for every day.
        </p>
        <div class="animate-fade-up-late mt-8 flex flex-wrap gap-3">
            <a href="{{ route('products') }}" class="btn-gold">Shop collection</a>
            <a href="#collections" class="btn-ghost-light">Browse categories</a>
        </div>
    </div>
</section>

{{-- Collections --}}
<section id="collections" class="relative bg-mesh py-20">
    <div class="container-store">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="section-title">The collection</h2>
                <p class="section-copy">Explore pieces by category — curated for clarity, not clutter.</p>
            </div>
            <a href="{{ route('products') }}" class="nav-link text-gold-dim">View all →</a>
        </div>

        @if ($hasProducts)
            <div class="mt-10 flex flex-wrap gap-2 border-b border-ink/10 pb-4" role="tablist">
                <button type="button" class="collection-tab rounded-sm bg-ink px-4 py-2 font-display text-sm font-semibold text-white transition" data-tab="all" data-active="true">All</button>
                @foreach ($categories as $category)
                    <button type="button" class="collection-tab rounded-sm px-4 py-2 font-display text-sm font-semibold text-mist transition hover:text-ink" data-tab="{{ Str::slug($category->name) }}" data-active="false">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div class="mt-10">
                <div class="collection-panel grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-panel="all">
                    @foreach (($productsByCategory['All'] ?? []) as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                @foreach ($categories as $category)
                    <div class="collection-panel mt-10 hidden grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" data-panel="{{ Str::slug($category->name) }}">
                        @forelse (($productsByCategory[$category->name] ?? []) as $product)
                            <x-product-card :product="$product" />
                        @empty
                            <p class="col-span-full text-mist">No products in {{ $category->name }} yet.</p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-6 text-sm text-mist">Preview with sample jewelry photos — replace with your catalog anytime.</p>
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($demoProducts as $demo)
                    <x-demo-product-card :product="$demo" />
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Atmosphere band --}}
<section class="relative overflow-hidden bg-ink py-24 text-white">
    <div class="absolute inset-0 opacity-35">
        <img src="{{ config('storefront.band_image') }}" alt="" class="h-full w-full object-cover" referrerpolicy="no-referrer">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/85 to-transparent"></div>
    <div class="container-store relative">
        <p class="font-display text-sm font-semibold uppercase tracking-[0.3em] text-gold">Jaipur atelier</p>
        <h2 class="mt-4 max-w-2xl font-display text-4xl font-semibold tracking-tight sm:text-5xl">
            New season forms, same quiet craft.
        </h2>
        <p class="mt-4 max-w-md text-stone/75">
            Gold tones, precise stones, and silhouettes designed to move with you.
        </p>
        <a href="{{ route('products') }}" class="btn-gold mt-8">Shop now</a>
    </div>
</section>

{{-- Promise strip --}}
<section class="border-y border-ink/5 bg-white py-14">
    <div class="container-store grid gap-8 sm:grid-cols-3">
        <div>
            <h3 class="font-display text-lg font-semibold">Complimentary shipping</h3>
            <p class="mt-2 text-sm text-mist">On every order across India.</p>
        </div>
        <div>
            <h3 class="font-display text-lg font-semibold">7-day returns</h3>
            <p class="mt-2 text-sm text-mist">Easy exchange if the fit isn’t right.</p>
        </div>
        <div>
            <h3 class="font-display text-lg font-semibold">Hallmarked craft</h3>
            <p class="mt-2 text-sm text-mist">Transparent pricing with metal & stone breakup.</p>
        </div>
    </div>
</section>

@if ($hasProducts)
<script>
    document.querySelectorAll('.collection-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            const id = tab.dataset.tab;
            document.querySelectorAll('.collection-tab').forEach((t) => {
                t.dataset.active = t === tab ? 'true' : 'false';
                t.classList.toggle('bg-ink', t === tab);
                t.classList.toggle('text-white', t === tab);
                t.classList.toggle('text-mist', t !== tab);
            });
            document.querySelectorAll('.collection-panel').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.panel !== id);
            });
        });
    });
</script>
@endif

@include('layout.footer')
