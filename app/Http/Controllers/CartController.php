<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductPackage;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Cart/Index', [
            'items' => $this->cartService->getActiveItems($request->user()->id),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_type' => ['required', 'in:product,package'],
            'product_id' => ['nullable', 'exists:products,id'],
            'package_id' => ['nullable', 'exists:product_packages,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'rental_start' => ['required', 'date'],
            'rental_end' => ['required', 'date', 'after_or_equal:rental_start'],
        ]);

        if ($data['item_type'] === 'product' && empty($data['product_id'])) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk wajib dipilih.',
            ]);
        }

        if ($data['item_type'] === 'package' && empty($data['package_id'])) {
            throw ValidationException::withMessages([
                'package_id' => 'Paket wajib dipilih.',
            ]);
        }

        $this->validateStockBeforeStore(
            userId: (int) $request->user()->id,
            itemType: $data['item_type'],
            productId: $data['product_id'] ?? null,
            packageId: $data['package_id'] ?? null,
            quantity: (int) $data['quantity'],
            rentalStart: $data['rental_start'],
            rentalEnd: $data['rental_end'],
        );

        $this->cartService->addItem(
            userId: $request->user()->id,
            itemType: $data['item_type'],
            productId: $data['product_id'] ?? null,
            packageId: $data['package_id'] ?? null,
            quantity: $data['quantity'],
            rentalStart: $data['rental_start'],
            rentalEnd: $data['rental_end'],
        );

        return back()->with('success', 'Item berhasil masuk ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $this->validateStockBeforeUpdate(
            cartItem: $cartItem,
            quantity: (int) $data['quantity'],
        );

        $this->cartService->updateQty($cartItem, $data['quantity']);

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $this->cartService->removeItem($cartItem);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    protected function validateStockBeforeStore(
        int $userId,
        string $itemType,
        ?int $productId,
        ?int $packageId,
        int $quantity,
        string $rentalStart,
        string $rentalEnd
    ): void {
        if ($itemType === 'product') {
            $product = Product::query()
                ->select(['id', 'name', 'stock_available', 'is_active'])
                ->findOrFail($productId);

            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk sedang tidak aktif.',
                ]);
            }

            $existingQty = $this->getActiveCartQtyForProduct(
                userId: $userId,
                productId: (int) $product->id,
                rentalStart: $rentalStart,
                rentalEnd: $rentalEnd
            );

            $finalQty = $existingQty + $quantity;
            $availableStock = max(0, (int) $product->stock_available);

            if ($finalQty > $availableStock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Tersedia {$availableStock} unit.",
                ]);
            }

            return;
        }

        $package = ProductPackage::query()
            ->with(['items.product:id,name,stock_available,is_active'])
            ->findOrFail($packageId);

        if (! $package->is_active) {
            throw ValidationException::withMessages([
                'package_id' => 'Paket sedang tidak aktif.',
            ]);
        }

        $availablePackageStock = $this->getAvailablePackageStock($package);

        $existingQty = $this->getActiveCartQtyForPackage(
            userId: $userId,
            packageId: (int) $package->id,
            rentalStart: $rentalStart,
            rentalEnd: $rentalEnd
        );

        $finalQty = $existingQty + $quantity;

        if ($finalQty > $availablePackageStock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok paket {$package->name} tidak mencukupi. Tersedia {$availablePackageStock} paket.",
            ]);
        }
    }

    protected function validateStockBeforeUpdate(CartItem $cartItem, int $quantity): void
    {
        if ($cartItem->item_type === 'product') {
            $product = Product::query()
                ->select(['id', 'name', 'stock_available', 'is_active'])
                ->findOrFail($cartItem->product_id);

            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'quantity' => 'Produk sedang tidak aktif.',
                ]);
            }

            $otherQty = CartItem::query()
                ->where('user_id', $cartItem->user_id)
                ->where('item_type', 'product')
                ->where('product_id', $cartItem->product_id)
                ->whereDate('rental_start', $cartItem->rental_start)
                ->whereDate('rental_end', $cartItem->rental_end)
                ->where('id', '!=', $cartItem->id)
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', Carbon::now());
                })
                ->sum('quantity');

            $finalQty = (int) $otherQty + $quantity;
            $availableStock = max(0, (int) $product->stock_available);

            if ($finalQty > $availableStock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi. Tersedia {$availableStock} unit.",
                ]);
            }

            return;
        }

        if ($cartItem->item_type === 'package') {
            $package = ProductPackage::query()
                ->with(['items.product:id,name,stock_available,is_active'])
                ->findOrFail($cartItem->package_id);

            if (! $package->is_active) {
                throw ValidationException::withMessages([
                    'quantity' => 'Paket sedang tidak aktif.',
                ]);
            }

            $availablePackageStock = $this->getAvailablePackageStock($package);

            $otherQty = CartItem::query()
                ->where('user_id', $cartItem->user_id)
                ->where('item_type', 'package')
                ->where('package_id', $cartItem->package_id)
                ->whereDate('rental_start', $cartItem->rental_start)
                ->whereDate('rental_end', $cartItem->rental_end)
                ->where('id', '!=', $cartItem->id)
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', Carbon::now());
                })
                ->sum('quantity');

            $finalQty = (int) $otherQty + $quantity;

            if ($finalQty > $availablePackageStock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok paket {$package->name} tidak mencukupi. Tersedia {$availablePackageStock} paket.",
                ]);
            }
        }
    }

    protected function getActiveCartQtyForProduct(
        int $userId,
        int $productId,
        string $rentalStart,
        string $rentalEnd
    ): int {
        return (int) CartItem::query()
            ->where('user_id', $userId)
            ->where('item_type', 'product')
            ->where('product_id', $productId)
            ->whereDate('rental_start', $rentalStart)
            ->whereDate('rental_end', $rentalEnd)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->sum('quantity');
    }

    protected function getActiveCartQtyForPackage(
        int $userId,
        int $packageId,
        string $rentalStart,
        string $rentalEnd
    ): int {
        return (int) CartItem::query()
            ->where('user_id', $userId)
            ->where('item_type', 'package')
            ->where('package_id', $packageId)
            ->whereDate('rental_start', $rentalStart)
            ->whereDate('rental_end', $rentalEnd)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            })
            ->sum('quantity');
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
