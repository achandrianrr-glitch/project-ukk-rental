<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Services\RentalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RentalController extends Controller
{
    public function __construct(
        protected RentalService $rentalService
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $rental = $this->rentalService->createFromCart(
            userId: $request->user()->id,
            promoCode: $data['promo_code'] ?? null,
            notes: $data['notes'] ?? null
        );

        return redirect()
            ->route('payment.show', $rental->rental_code)
            ->with('success', 'Checkout berhasil dibuat.');
    }

    public function index(Request $request): Response
    {
        $rentals = Rental::query()
            ->with([
                'items',
                'payment',
            ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('MyRentals/Index', [
            'rentals' => $rentals,
        ]);
    }

    public function show(Request $request, string $code): Response
    {
        $rental = Rental::query()
            ->with([
                'items.product.images',
                'items.package.items.product.images',
                'payment',
                'invoice',
                'guarantee',
            ])
            ->where('user_id', $request->user()->id)
            ->where('rental_code', $code)
            ->firstOrFail();

        return Inertia::render('MyRentals/Show', [
            'rental' => $rental,
            'reorderSuggestions' => in_array($rental->status, ['returned', 'cancelled'], true)
                ? $this->rentalService->reorderSuggestions($rental)
                : [],
        ]);
    }

    public function cancel(Request $request, string $code): RedirectResponse
    {
        $rental = Rental::query()
            ->where('user_id', $request->user()->id)
            ->where('rental_code', $code)
            ->firstOrFail();

        if ($rental->status !== 'pending_payment') {
            return back()->with('error', 'Rental tidak bisa dibatalkan.');
        }

        $rental->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Rental dibatalkan.');
    }
}
