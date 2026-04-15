<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function show(Request $request, string $code): Response
    {
        $rental = Rental::query()
            ->with(['items', 'payment'])
            ->where('user_id', $request->user()->id)
            ->where('rental_code', $code)
            ->firstOrFail();

        $payment = $rental->payment;

        if (! $payment || ! $payment->snap_token || ! in_array($payment->status, ['pending', 'expired', 'failed'], true)) {
            $payment = $this->paymentService->createPayment($rental);
        }

        return Inertia::render('Payment/Index', [
            'rental' => $rental->fresh(['items', 'payment']),
            'payment' => $payment,
            'midtransClientKey' => config('services.midtrans.client_key'),
        ]);
    }

    public function retry(Request $request, string $code)
    {
        $rental = Rental::query()
            ->with('payment')
            ->where('user_id', $request->user()->id)
            ->where('rental_code', $code)
            ->firstOrFail();

        if ($rental->status !== 'pending_payment') {
            return back()->with('error', 'Rental tidak bisa dibayar ulang.');
        }

        $this->paymentService->createPayment($rental, true);

        return redirect()->route('payment.show', $rental->rental_code)
            ->with('success', 'Token pembayaran baru berhasil dibuat.');
    }

    public function success(): Response
    {
        return Inertia::render('Payment/Success');
    }

    public function failed(): Response
    {
        return Inertia::render('Payment/Failed');
    }
}
