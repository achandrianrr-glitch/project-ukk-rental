<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Setting;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalService
{
    public function __construct(
        protected CartService $cartService,
        protected PromoService $promoService
    ) {}

    public function createFromCart(int $userId, ?string $promoCode = null, ?string $notes = null): Rental
    {
        $this->cartService->ensureNoExpiredItems($userId);

        return DB::transaction(function () use ($userId, $promoCode, $notes) {
            $items = CartItem::query()
                ->with(['product', 'package.items.product'])
                ->where('user_id', $userId)
                ->active()
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kosong.',
                ]);
            }

            $first = $items->first();
            $rentalStart = $first->rental_start;
            $rentalEnd = $first->rental_end;

            $this->ensureSameRentalPeriod($items, $rentalStart, $rentalEnd);

            $days = max(1, $rentalStart->diffInDays($rentalEnd) + 1);

            $subtotal = 0;
            $depositTotal = 0;
            $normalizedItems = [];

            foreach ($items as $item) {
                if ($item->item_type === 'product') {
                    $product = Product::query()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ((int) $product->stock_available < (int) $item->quantity) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok {$product->name} tidak mencukupi.",
                        ]);
                    }

                    $itemSubtotal = (int) $item->quantity * (float) $product->price_per_day * $days;
                    $itemDeposit = (int) $item->quantity * (float) $product->deposit_amount;

                    $subtotal += $itemSubtotal;
                    $depositTotal += $itemDeposit;

                    $normalizedItems[] = [
                        'item_type' => 'product',
                        'product_id' => $product->id,
                        'package_id' => null,
                        'product_name' => $product->name,
                        'quantity' => (int) $item->quantity,
                        'price_per_day' => (float) $product->price_per_day,
                        'deposit_amount' => (float) $product->deposit_amount,
                        'subtotal' => $itemSubtotal,
                    ];
                } else {
                    $package = $item->package()->with('items.product')->firstOrFail();

                    foreach ($package->items as $packageItem) {
                        $product = Product::query()
                            ->whereKey($packageItem->product_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $neededQty = (int) $packageItem->quantity * (int) $item->quantity;

                        if ((int) $product->stock_available < $neededQty) {
                            throw ValidationException::withMessages([
                                'cart' => "Stok {$product->name} untuk paket {$package->name} tidak mencukupi.",
                            ]);
                        }
                    }

                    $itemSubtotal = (int) $item->quantity * (float) $package->price_per_day * $days;
                    $itemDeposit = (int) $item->quantity * (float) $package->deposit_total;

                    $subtotal += $itemSubtotal;
                    $depositTotal += $itemDeposit;

                    $normalizedItems[] = [
                        'item_type' => 'package',
                        'product_id' => null,
                        'package_id' => $package->id,
                        'product_name' => $package->name,
                        'quantity' => (int) $item->quantity,
                        'price_per_day' => (float) $package->price_per_day,
                        'deposit_amount' => (float) $package->deposit_total,
                        'subtotal' => $itemSubtotal,
                    ];
                }
            }

            $promo = null;
            $discountAmount = 0;

            if ($promoCode) {
                $promoResult = $this->promoService->validatePromo($promoCode, $userId, $subtotal);
                $promo = $promoResult['promo'];
                $discountAmount = (float) ($promoResult['discount'] ?? 0);
            }

            $totalRental = max(0, $subtotal - $discountAmount);
            $grandTotal = $totalRental + $depositTotal;

            $rental = Rental::create([
                'rental_code' => 'GH-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'user_id' => $userId,
                'status' => 'pending_payment',
                'rental_start' => $rentalStart,
                'rental_end' => $rentalEnd,
                'total_days' => $days,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'promo_id' => $promo?->id,
                'total_rental' => $totalRental,
                'deposit_total' => $depositTotal,
                'grand_total' => $grandTotal,
                'late_fee' => 0,
                'notes' => $notes,
            ]);

            foreach ($normalizedItems as $normalizedItem) {
                $rental->items()->create($normalizedItem);
            }

            if (method_exists($rental, 'invoice')) {
                $rental->invoice()->create([
                    'invoice_number' => 'INV-' . now()->format('Y') . '-' . str_pad((string) $rental->id, 4, '0', STR_PAD_LEFT),
                    'type' => 'invoice',
                ]);
            }

            if ($promo) {
                $this->promoService->applyUsage($promo, $userId, $rental->id);
            }

            CartItem::query()
                ->where('user_id', $userId)
                ->delete();

            return $rental->load('items');
        });
    }

    public function confirmRental(Rental $rental, ?int $confirmedBy = null): Rental
    {
        return DB::transaction(function () use ($rental, $confirmedBy) {
            $rental = Rental::query()
                ->lockForUpdate()
                ->findOrFail($rental->id);

            if ($rental->status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'rental' => 'Rental tidak bisa dikonfirmasi dari status saat ini.',
                ]);
            }

            $rental->load('items.package.items.product');

            foreach ($rental->items as $item) {
                if ($item->item_type === 'product') {
                    $product = Product::query()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ((int) $product->stock_available < (int) $item->quantity) {
                        throw ValidationException::withMessages([
                            'rental' => "Stok {$product->name} tidak cukup saat konfirmasi.",
                        ]);
                    }

                    $before = (int) $product->stock_available;
                    $after = $before - (int) $item->quantity;

                    $product->update([
                        'stock_available' => $after,
                    ]);

                    StockLog::create([
                        'product_id' => $product->id,
                        'rental_id' => $rental->id,
                        'action' => 'rent_out',
                        'quantity_change' => - ((int) $item->quantity),
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'note' => 'Konfirmasi rental',
                        'created_by' => $confirmedBy,
                        'created_at' => now(),
                    ]);
                } else {
                    $package = $item->package()->with('items.product')->firstOrFail();

                    foreach ($package->items as $packageItem) {
                        $product = Product::query()
                            ->whereKey($packageItem->product_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $neededQty = (int) $packageItem->quantity * (int) $item->quantity;

                        if ((int) $product->stock_available < $neededQty) {
                            throw ValidationException::withMessages([
                                'rental' => "Stok {$product->name} untuk paket tidak cukup.",
                            ]);
                        }

                        $before = (int) $product->stock_available;
                        $after = $before - $neededQty;

                        $product->update([
                            'stock_available' => $after,
                        ]);

                        StockLog::create([
                            'product_id' => $product->id,
                            'rental_id' => $rental->id,
                            'action' => 'rent_out',
                            'quantity_change' => -$neededQty,
                            'stock_before' => $before,
                            'stock_after' => $after,
                            'note' => 'Konfirmasi rental paket',
                            'created_by' => $confirmedBy,
                            'created_at' => now(),
                        ]);
                    }
                }
            }

            $rental->update([
                'status' => 'confirmed',
            ]);

            return $rental->refresh();
        });
    }

    public function activateRental(Rental $rental): Rental
    {
        return DB::transaction(function () use ($rental) {
            $rental = Rental::query()
                ->with('guarantee')
                ->lockForUpdate()
                ->findOrFail($rental->id);

            if ($rental->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'rental' => 'Rental tidak bisa diaktifkan dari status saat ini.',
                ]);
            }

            if (! $rental->guarantee) {
                throw ValidationException::withMessages([
                    'guarantee' => 'Jaminan belum diinput.',
                ]);
            }

            $rental->update([
                'status' => 'active',
            ]);

            return $rental->refresh();
        });
    }

    public function processReturn(Rental $rental, ?int $returnedBy = null): Rental
    {
        return DB::transaction(function () use ($rental, $returnedBy) {
            $rental = Rental::query()
                ->with('guarantee')
                ->lockForUpdate()
                ->findOrFail($rental->id);

            if (! in_array($rental->status, ['active', 'overdue'], true)) {
                throw ValidationException::withMessages([
                    'rental' => 'Rental tidak bisa diproses return dari status saat ini.',
                ]);
            }

            $rental->load('items.package.items.product');

            foreach ($rental->items as $item) {
                if ($item->item_type === 'product') {
                    $product = Product::query()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $before = (int) $product->stock_available;
                    $after = $before + (int) $item->quantity;

                    $product->update([
                        'stock_available' => $after,
                    ]);

                    StockLog::create([
                        'product_id' => $product->id,
                        'rental_id' => $rental->id,
                        'action' => 'return',
                        'quantity_change' => (int) $item->quantity,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'note' => 'Return rental',
                        'created_by' => $returnedBy,
                        'created_at' => now(),
                    ]);
                } else {
                    $package = $item->package()->with('items.product')->firstOrFail();

                    foreach ($package->items as $packageItem) {
                        $product = Product::query()
                            ->whereKey($packageItem->product_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $returnQty = (int) $packageItem->quantity * (int) $item->quantity;

                        $before = (int) $product->stock_available;
                        $after = $before + $returnQty;

                        $product->update([
                            'stock_available' => $after,
                        ]);

                        StockLog::create([
                            'product_id' => $product->id,
                            'rental_id' => $rental->id,
                            'action' => 'return',
                            'quantity_change' => $returnQty,
                            'stock_before' => $before,
                            'stock_after' => $after,
                            'note' => 'Return rental paket',
                            'created_by' => $returnedBy,
                            'created_at' => now(),
                        ]);
                    }
                }
            }

            $lateDays = $this->calculateLateDays($rental);
            $lateFeeMultiplier = $this->getLateFeeMultiplier();

            $lateFee = 0;
            if ($lateDays > 0) {
                foreach ($rental->items as $item) {
                    $lateFee += $lateDays * (float) $item->price_per_day * $lateFeeMultiplier;
                }
            }

            $rental->update([
                'status' => 'returned',
                'late_fee' => round($lateFee, 2),
            ]);

            if ($rental->guarantee) {
                $rental->guarantee->update([
                    'is_returned' => true,
                    'returned_at' => now(),
                    'returned_by' => $returnedBy,
                ]);
            }

            return $rental->refresh();
        });
    }

    public function reorderSuggestions(Rental $rental): array
    {
        $rental->load('items.product', 'items.package.items.product');

        $result = [];

        foreach ($rental->items as $item) {
            if ($item->item_type === 'product') {
                $available = $item->product && (int) $item->product->stock_available >= (int) $item->quantity;

                $result[] = [
                    'type' => 'product',
                    'name' => $item->product_name,
                    'product_id' => $item->product_id,
                    'quantity' => (int) $item->quantity,
                    'available' => $available,
                ];
            } else {
                $package = $item->package;
                $available = true;

                if ($package) {
                    foreach ($package->items as $packageItem) {
                        if (
                            ! $packageItem->product ||
                            (int) $packageItem->product->stock_available < ((int) $packageItem->quantity * (int) $item->quantity)
                        ) {
                            $available = false;
                            break;
                        }
                    }
                } else {
                    $available = false;
                }

                $result[] = [
                    'type' => 'package',
                    'name' => $item->product_name,
                    'package_id' => $item->package_id,
                    'quantity' => (int) $item->quantity,
                    'available' => $available,
                ];
            }
        }

        return $result;
    }

    protected function ensureSameRentalPeriod($items, $rentalStart, $rentalEnd): void
    {
        foreach ($items as $item) {
            $sameStart = $item->rental_start && $item->rental_start->equalTo($rentalStart);
            $sameEnd = $item->rental_end && $item->rental_end->equalTo($rentalEnd);

            if (! $sameStart || ! $sameEnd) {
                throw ValidationException::withMessages([
                    'cart' => 'Semua item di keranjang harus memiliki tanggal sewa yang sama.',
                ]);
            }
        }
    }

    protected function calculateLateDays(Rental $rental): int
    {
        $rentalEnd = $rental->rental_end;

        if (! $rentalEnd) {
            return 0;
        }

        return max(
            0,
            now()->startOfDay()->diffInDays($rentalEnd->copy()->startOfDay(), false) * -1
        );
    }

    protected function getLateFeeMultiplier(): float
    {
        $value = Setting::query()
            ->where('key', 'late_fee_multiplier')
            ->value('value');

        return (float) ($value ?: 1.5);
    }
}
