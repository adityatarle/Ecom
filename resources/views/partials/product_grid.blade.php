<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
    @forelse($products as $product)
        <x-product-card :product="$product" />
    @empty
        @foreach(config('storefront.demo_products') as $demo)
            <x-demo-product-card :product="$demo" />
        @endforeach
    @endforelse
</div>
