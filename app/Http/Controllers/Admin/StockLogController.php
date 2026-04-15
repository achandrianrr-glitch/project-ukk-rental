<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockLogController extends Controller
{
    public function index(Request $request): Response
    {
        $stockLogs = StockLog::query()
            ->with([
                'product:id,name,slug',
                'rental:id,rental_code',
            ])
            ->when($request->filled('action'), fn($q) => $q->where('action', $request->action))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/StockLogs/Index', [
            'stockLogs' => $stockLogs,
            'filters' => $request->only(['action']),
        ]);
    }
}
