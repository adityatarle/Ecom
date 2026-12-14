@include('layout.header')

<section class="border-b border-ink/5 bg-mesh py-12">
    <div class="container-store">
        <p class="font-display text-xs font-semibold uppercase tracking-[0.25em] text-gold-dim">Catalog</p>
        <h1 class="mt-2 font-display text-4xl font-semibold tracking-tight">All jewelry</h1>
        <p class="mt-3 max-w-xl text-mist">Filter by category and price to find the right piece.</p>
    </div>
</section>

<section class="py-12">
    <div class="container-store grid gap-10 lg:grid-cols-[16rem_1fr]">
        <aside class="space-y-8">
            <div>
                <h2 class="font-display text-sm font-semibold uppercase tracking-[0.2em] text-ink">Categories</h2>
                <ul class="mt-4 space-y-1">
                    <li>
                        <button type="button" class="category-filter w-full px-3 py-2 text-left text-sm transition hover:bg-white {{ !request('category') ? 'bg-white font-semibold text-ink' : 'text-mist' }}" data-category="">
                            All
                        </button>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <button type="button" class="category-filter w-full px-3 py-2 text-left text-sm transition hover:bg-white {{ request('category') === $category->name ? 'bg-white font-semibold text-ink' : 'text-mist' }}" data-category="{{ $category->name }}">
                                {{ $category->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="font-display text-sm font-semibold uppercase tracking-[0.2em] text-ink">Price</h2>
                <form id="price-filter-form" class="mt-4 space-y-4" action="{{ route('products') }}" method="GET">
                    <input type="hidden" name="category" id="filter-category" value="{{ request('category') }}">
                    <div class="grid grid-cols-2 gap-3">
                        <label class="block text-xs text-mist">
                            Min
                            <input type="number" id="min_price" name="min_price" value="{{ request('min_price', 0) }}" min="0" class="input-store mt-1 !py-2 text-sm">
                        </label>
                        <label class="block text-xs text-mist">
                            Max
                            <input type="number" id="max_price" name="max_price" value="{{ request('max_price', 100000) }}" min="0" class="input-store mt-1 !py-2 text-sm">
                        </label>
                    </div>
                    <button type="submit" class="btn-ink w-full !py-2.5 text-xs">Apply filter</button>
                </form>
            </div>
        </aside>

        <div id="product-grid-container">
            @include('partials.product_grid')
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.category-filter').forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.category || '';
            document.getElementById('filter-category').value = category;
            updateProducts(category, document.getElementById('min_price').value, document.getElementById('max_price').value);
            document.querySelectorAll('.category-filter').forEach((b) => {
                b.classList.toggle('bg-white', b === btn);
                b.classList.toggle('font-semibold', b === btn);
                b.classList.toggle('text-ink', b === btn);
                b.classList.toggle('text-mist', b !== btn);
            });
        });
    });

    document.getElementById('price-filter-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        updateProducts(
            document.getElementById('filter-category').value,
            document.getElementById('min_price').value,
            document.getElementById('max_price').value
        );
    });

    async function updateProducts(category, min_price, max_price) {
        try {
            const { data } = await window.axios.get("{{ route('products') }}", {
                params: { category, min_price, max_price },
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            document.getElementById('product-grid-container').innerHTML = data;
        } catch (err) {
            console.error(err);
        }
    }
</script>

@include('layout.footer')
