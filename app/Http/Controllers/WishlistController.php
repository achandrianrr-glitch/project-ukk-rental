<?php

namespace App\Http\Controllers;

use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlistService
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $result = $this->wishlistService->toggle(
            $request->user()->id,
            (int) $data['product_id']
        );

        return back()->with([
            'success' => $result['wishlisted']
                ? 'Produk berhasil ditambahkan ke wishlist.'
                : 'Produk berhasil dihapus dari wishlist.',
            'wishlist' => [
                'product_id' => (int) $data['product_id'],
                'wishlisted' => (bool) $result['wishlisted'],
            ],
        ]);
    }
}
