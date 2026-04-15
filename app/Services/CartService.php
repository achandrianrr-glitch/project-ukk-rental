<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function addItem(
        int $userId,
        string $itemType,
        ?int $productId,
        ?int $packageId,
        int $quantity,
        string $rentalStart,
        string $rentalEnd
    ): CartItem {
        if (! in_array($itemType, ['product', 'package'], true)) {
            throw ValidationException::withMessages([
                'item_type' => 'Tipe item tidak valid.',
            ]);
        }

        $start = Carbon::parse($rentalStart)->startOfDay();
        $end = Carbon::parse($rentalEnd)->startOfDay();

        if ($end->lt($start)) {
            throw ValidationException::withMessages([
                'rental_end' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah minimal 1.',
            ]);
        }

        if ($itemType === 'product' && empty($productId)) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk wajib dipilih.',
            ]);
        }

        if ($itemType === 'package' && empty($packageId)) {
            throw ValidationException::withMessages([
                'package_id' => 'Paket wajib dipilih.',
            ]);
        }

        $expireHours = (float) Setting::value('cart_expire_hours', 4);
        $expiresAt = now()->addSeconds((int) round($expireHours * 3600));

        return DB::transaction(function () use (
            $userId,
            $itemType,
            $productId,
            $packageId,
            $quantity,
            $start,
            $end,
            $expiresAt
        ) {
            $existing = CartItem::query()
                ->where('user_id', $userId)
                ->where('item_type', $itemType)
                ->where('product_id', $productId)
                ->where('package_id', $packageId)
                ->whereDate('rental_start', $start->toDateString())
                ->whereDate('rental_end', $end->toDateString())
                ->first();

            $finalQuantity = ($existing?->quantity ?? 0) + $quantity;

            if ($itemType === 'product') {
                $product = Product::active()->findOrFail($productId);

                $availableStock = max(0, (int) $product->stock_available);

                if ($availableStock < 1) {
                    throw ValidationException::withMessages([
                        'product_id' => 'Produk sedang tidak tersedia.',
                    ]);
                }

                if ($finalQuantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok {$product->name} tidak mencukupi. Tersedia {$availableStock} unit.",
                    ]);
                }
            }

            if ($itemType === 'package') {
                $package = ProductPackage::active()
                    ->with(['items.product'])
                    ->findOrFail($packageId);

                $availablePackageStock = $this->getAvailablePackageStock($package);

                if ($availablePackageStock < 1) {
                    throw ValidationException::withMessages([
                        'package_id' => 'Paket sedang tidak tersedia.',
                    ]);
                }

                if ($finalQuantity > $availablePackageStock) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok paket {$package->name} tidak mencukupi. Tersedia {$availablePackageStock} paket.",
                    ]);
                }
            }

            if ($existing) {
                $existing->update([
                    'quantity' => $finalQuantity,
                    'expires_at' => $expiresAt,
                ]);

                return $existing->refresh();
            }

            return CartItem::create([
                'user_id' => $userId,
                'item_type' => $itemType,
                'product_id' => $productId,
                'package_id' => $packageId,
                'quantity' => $quantity,
                'rental_start' => $start,
                'rental_end' => $end,
                'expires_at' => $expiresAt,
            ]);
        });
    }

    public function updateQty(CartItem $cartItem, int $quantity): CartItem
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah minimal 1.',
            ]);
        }

        if ($cartItem->item_type === 'product') {
            $product = Product::active()->findOrFail($cartItem->product_id);

            $availableStock = max(0, (int) $product->stock_available);

            if ($availableStock < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Produk sedang tidak tersedia.',
                ]);
            }

            if ($quantity > $availableStock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Tersedia {$availableStock} unit.",
                ]);
            }
        }

        if ($cartItem->item_type === 'package') {
            $package = ProductPackage::active()
                ->with(['items.product'])
                ->findOrFail($cartItem->package_id);

            $availablePackageStock = $this->getAvailablePackageStock($package);

            if ($availablePackageStock < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Paket sedang tidak tersedia.',
                ]);
            }

            if ($quantity > $availablePackageStock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok paket {$package->name} tidak mencukupi. Tersedia {$availablePackageStock} paket.",
                ]);
            }
        }

        $cartItem->update([
            'quantity' => $quantity,
        ]);

        return $cartItem->refresh();
    }

    public function removeItem(CartItem $cartItem): void
    {
        $cartItem->delete();
    }

    public function getActiveItems(int $userId)
    {
        return CartItem::query()
            ->with(['product.images', 'package.items.product'])
            ->where('user_id', $userId)
            ->active()
            ->get();
    }

    public function ensureNoExpiredItems(int $userId): void
    {
        $hasExpired = CartItem::query()
            ->where('user_id', $userId)
            ->expired()
            ->exists();

        if ($hasExpired) {
            throw ValidationException::withMessages([
                'cart' => 'Ada item keranjang yang sudah kedaluwarsa.',
            ]);
        }
    }

    protected function getAvailablePackageStock(ProductPackage $package): int
    {
        $package->loadMissing(['items.product']);

        if ($package->items->isEmpty()) {
            return 0;
        }

        $possibleStocks = [];

        foreach ($package->items as $item) {
            $requiredQty = max(1, (int) $item->quantity);
            $product = $item->product;

            if (! $product || ! $product->is_active) {
                return 0;
            }

            $productStock = max(0, (int) $product->stock_available);
            $possibleStocks[] = (int) floor($productStock / $requiredQty);
        }

        return max(0, min($possibleStocks));
    }
}
