    </main>

    <footer class="mt-20 border-t border-ink/10 bg-ink text-stone-soft">
        <div class="container-store grid gap-10 py-16 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="font-display text-2xl font-bold tracking-tight">
                    SK <span class="text-gold">Ornaments</span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-stone/70">
                    Jaipur-crafted jewelry for everyday elegance and heirloom moments — rings, necklaces, and fine pieces shaped with care.
                </p>
            </div>

            <div>
                <h3 class="font-display text-sm font-semibold uppercase tracking-[0.2em] text-gold">Shop</h3>
                <ul class="mt-4 space-y-2 text-sm text-stone/75">
                    <li><a href="{{ route('products') }}" class="hover:text-gold">All jewelry</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-gold">Wishlist</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-gold">Cart</a></li>
                    <li><a href="{{ route('orders.index') }}" class="hover:text-gold">Orders</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-display text-sm font-semibold uppercase tracking-[0.2em] text-gold">Account</h3>
                <ul class="mt-4 space-y-2 text-sm text-stone/75">
                    <li><a href="{{ route('profile.show') }}" class="hover:text-gold">My profile</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-gold">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-gold">Register</a></li>
                    <li><a href="{{ route('checkout') }}" class="hover:text-gold">Checkout</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container-store flex flex-col gap-3 py-6 text-xs text-stone/50 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} SK Ornaments. All rights reserved.</p>
                <p class="tracking-wide">Crafted in Jaipur</p>
            </div>
        </div>
    </footer>

    <div id="toast" class="pointer-events-none fixed bottom-6 right-6 z-[70] hidden max-w-sm rounded-sm bg-ink px-4 py-3 text-sm text-white shadow-xl"></div>

    <script>
        document.getElementById('mobile-nav-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-nav')?.classList.remove('hidden');
        });
        document.querySelectorAll('[data-close-nav]').forEach((el) => {
            el.addEventListener('click', () => {
                document.getElementById('mobile-nav')?.classList.add('hidden');
            });
        });

        function showToast(message) {
            const toast = document.getElementById('toast');
            if (!toast) return;
            toast.textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
        }

        document.addEventListener('click', async (e) => {
            const cartBtn = e.target.closest('.add_to_cart1');
            const wishBtn = e.target.closest('.add_to_wishlist');

            if (cartBtn) {
                e.preventDefault();
                const productId = cartBtn.dataset.id;
                try {
                    const res = await window.axios.post("{{ route('cart.add') }}", { product_id: productId });
                    if (res.data.status === 'success') {
                        document.getElementById('cart_count').textContent = res.data.cart_count;
                        showToast(res.data.message || 'Added to cart');
                    } else {
                        showToast(res.data.message || 'Could not add to cart');
                    }
                } catch (err) {
                    showToast('Error adding to cart');
                }
            }

            if (wishBtn) {
                e.preventDefault();
                const productId = wishBtn.dataset.id;
                try {
                    const res = await window.axios.post("{{ route('wishlist.add') }}", { product_id: productId });
                    if (res.data.status === 'success' || res.data.status === 'info') {
                        document.getElementById('wishlist_count').textContent = res.data.wishlist_count;
                        showToast(res.data.message || 'Added to wishlist');
                    } else {
                        showToast(res.data.message || 'Could not add to wishlist');
                    }
                } catch (err) {
                    showToast('Error adding to wishlist');
                }
            }
        });
    </script>
</body>
</html>
