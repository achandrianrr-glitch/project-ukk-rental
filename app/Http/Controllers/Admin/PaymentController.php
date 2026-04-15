<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Services\RentalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function __construct(
        protected RentalService $rentalService
    ) {}

    public function index(Request $request): Response
    {
        $payments = Payment::query()
            ->with([
                'rental:id,rental_code,user_id,status,grand_total',
                'rental.user:id,name,email',
            ])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('method'), fn($q) => $q->where('method', $request->method))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Payments/Index', [
            'payments' => $payments,
            'filters' => $request->only(['status', 'method']),
        ]);
    }

    public function confirmStore(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'method' => ['required', 'in:cash,transfer_manual'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($payment, $data, $request) {
            $payment = Payment::query()
                ->with('rental')
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($payment->status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah dikonfirmasi.',
                ]);
            }

            $payment->update([
                'method' => $data['method'],
                'amount' => $data['amount'],
                'status' => 'paid',
                'paid_at' => now(),
                'confirmed_by' => $request->user()->id,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($payment->rental && $payment->rental->status === 'pending_payment') {
                $this->rentalService->confirmRental($payment->rental, $request->user()->id);
            }
        });

        return back()->with('success', 'Pembayaran toko berhasil dikonfirmasi.');
    }
}
