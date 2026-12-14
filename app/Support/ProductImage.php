<?php

namespace App\Support;

class ProductImage
{
    public static function url(?int $productId = null, ?string $storedPath = null): string
    {
        // Temporarily always use online placeholders so the storefront looks correct
        // even when local product image files are missing.
        $placeholders = config('storefront.placeholder_images', []);

        if (empty($placeholders)) {
            return 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80';
        }

        $index = abs((int) ($productId ?? 0)) % count($placeholders);

        return $placeholders[$index];
    }
}
