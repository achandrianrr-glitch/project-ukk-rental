<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Inertia\Inertia;
use Inertia\Response;

class PromoController extends Controller
{
    public function index(): Response
    {
        $promos = Promo::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
            })
            ->latest()
            ->get();

        return Inertia::render('Promos/Index', [
            'promos' => $promos,
        ]);
    }
}
