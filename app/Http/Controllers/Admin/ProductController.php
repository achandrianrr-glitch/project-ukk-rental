<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\CacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'search' => (string) $request->string('search')->toString(),
            'category' => (string) $request->string('category')->toString(),
            'status' => (string) $request->string('status')->toString(),
            'featured' => $request->has('featured') ? (string) $request->input('featured') : '',
        ];

        $lowStockThreshold = 2;

        $query = Product::query()
            ->with(['category:id,name,slug', 'images'])
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('short_desc', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] !== '', function ($query) use ($filters) {
                $category = $filters['category'];

                if (is_numeric($category)) {
                    $query->where('category_id', (int) $category);
                    return;
                }

                $query->whereHas('category', function ($categoryQuery) use ($category) {
                    $categoryQuery->where('slug', $category);
                });
            })
            ->when($filters['status'] === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($filters['status'] === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->when($filters['featured'] !== '', function ($query) use ($filters) {
                $query->where('is_featured', (bool) $filters['featured']);
            })
            ->latest('id');

        $paginator = $query->paginate(12)->withQueryString();

        $products = [
            'data' => collect($paginator->items())
                ->map(fn(Product $product) => $this->transformProductForIndex($product, $lowStockThreshold))
                ->values()
                ->all(),
            'links' => $paginator->linkCollection()->values()->all(),
        ];

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'categories' => Category::active()
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug']),
            'filters' => $filters,
            'stats' => [
                'total' => Product::query()->count(),
                'active' => Product::query()->where('is_active', true)->count(),
                'featured' => Product::query()->where('is_featured', true)->count(),
                'low_stock' => Product::query()->where('stock_available', '<=', $lowStockThreshold)->count(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Products/Create', [
            'categories' => Category::active()
                ->orderBy('sort_order')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')],
            'description' => ['nullable', 'string'],
            'short_desc' => ['nullable', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'stock_available' => ['required', 'integer', 'min:0'],
            'weight_gram' => ['nullable', 'integer', 'min:0'],
            'condition' => ['required', 'string', 'max:100'],
            'condition_notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $this->ensureValidStock((int) $data['stock_total'], (int) $data['stock_available']);

        DB::transaction(function () use ($data, $request) {
            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'sku' => $data['sku'] ?: null,
                'description' => $data['description'] ?? null,
                'short_desc' => $data['short_desc'] ?? null,
                'price_per_day' => $data['price_per_day'],
                'deposit_amount' => $data['deposit_amount'],
                'stock_total' => $data['stock_total'],
                'stock_available' => $data['stock_available'],
                'weight_gram' => $data['weight_gram'] ?? null,
                'condition' => $data['condition'],
                'condition_notes' => $data['condition_notes'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? true),
                'is_featured' => (bool) ($data['is_featured'] ?? false),
            ]);

            if ($request->hasFile('image')) {
                $filename = $this->storeProcessedImage($request);

                $product->images()->create([
                    'image_path' => $filename,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }
        });

        CacheService::bustProducts();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): Response
    {
        $product->load(['images', 'category:id,name']);

        return Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => Category::active()
                ->orderBy('sort_order')
                ->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product->id)],
            'description' => ['nullable', 'string'],
            'short_desc' => ['nullable', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'stock_available' => ['required', 'integer', 'min:0'],
            'weight_gram' => ['nullable', 'integer', 'min:0'],
            'condition' => ['required', 'string', 'max:100'],
            'condition_notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $this->ensureValidStock((int) $data['stock_total'], (int) $data['stock_available']);

        DB::transaction(function () use ($data, $product, $request) {
            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $product->slug ?: $this->generateUniqueSlug($data['name'], $product->id),
                'sku' => $data['sku'] ?: null,
                'description' => $data['description'] ?? null,
                'short_desc' => $data['short_desc'] ?? null,
                'price_per_day' => $data['price_per_day'],
                'deposit_amount' => $data['deposit_amount'],
                'stock_total' => $data['stock_total'],
                'stock_available' => $data['stock_available'],
                'weight_gram' => $data['weight_gram'] ?? null,
                'condition' => $data['condition'],
                'condition_notes' => $data['condition_notes'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? false),
                'is_featured' => (bool) ($data['is_featured'] ?? false),
            ]);

            if ($request->hasFile('image')) {
                $filename = $this->storeProcessedImage($request);

                $product->images()->update(['is_primary' => false]);

                $product->images()->create([
                    'image_path' => $filename,
                    'alt_text' => $product->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }
        });

        CacheService::bustProducts();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->loadMissing('images');

            DB::transaction(function () use ($product) {
                foreach ($product->images as $image) {
                    if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                }

                $product->delete();
            });

            CacheService::bustProducts();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::channel('app_error')->error('AdminProductController::destroy', [
                'error' => $e->getMessage(),
                'product_id' => $product->id,
            ]);

            return back()->with('error', 'Gagal menghapus produk.');
        }
    }

    protected function transformProductForIndex(Product $product, int $lowStockThreshold): array
    {
        $primaryImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

        $primaryImagePath = $primaryImage ? (string) ($primaryImage->image_path ?? '') : '';

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category_name' => $product->category?->name ?? '-',
            'price_label' => 'Rp ' . number_format((float) $product->price_per_day, 0, ',', '.'),
            'stock_label' => ((int) $product->stock_available) . '/' . ((int) $product->stock_total),
            'stock_available' => (int) $product->stock_available,
            'stock_total' => (int) $product->stock_total,
            'is_active' => (bool) $product->is_active,
            'is_featured' => (bool) $product->is_featured,
            'is_low_stock' => (int) $product->stock_available <= $lowStockThreshold,
            'primary_image_url' => $primaryImagePath !== ''
                ? asset('storage/' . ltrim($primaryImagePath, '/'))
                : null,
        ];
    }

    protected function ensureValidStock(int $stockTotal, int $stockAvailable): void
    {
        if ($stockAvailable > $stockTotal) {
            throw ValidationException::withMessages([
                'stock_available' => 'Stok tersedia tidak boleh melebihi stok total.',
            ]);
        }
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : Str::lower(Str::random(8));

        $counter = 1;

        while (
            Product::query()
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function storeProcessedImage(Request $request): string
    {
        $manager = new ImageManager(new Driver());

        $image = $manager->read($request->file('image')->getRealPath())
            ->scale(width: 800);

        $filename = 'products/' . Str::uuid() . '.jpg';

        Storage::disk('public')->put($filename, (string) $image->toJpeg(80));

        return $filename;
    }
}
