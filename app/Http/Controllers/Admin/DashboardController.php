<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $today = now()->toDateString();
        $monthStart = now()->copy()->startOfMonth();
        $monthEnd = now()->copy()->endOfMonth();

        $thresholdValue = Setting::query()
            ->where('key', 'low_stock_threshold')
            ->value('value');

        $threshold = is_numeric($thresholdValue) ? (int) $thresholdValue : 2;

        $stats = [
            'rentals_today' => Rental::query()
                ->whereDate('created_at', $today)
                ->count(),

            'revenue_month' => (float) DB::table('payments')
                ->where('status', 'paid')
                ->whereBetween('paid_at', [$monthStart, $monthEnd])
                ->sum('amount'),

            'active_rentals' => Rental::query()
                ->where('status', 'active')
                ->count(),

            'low_stock_count' => Product::query()
                ->where('is_active', true)
                ->where('stock_available', '<=', $threshold)
                ->count(),
        ];

        $statusRows = Rental::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $statusChart = [
            'labels' => $statusRows
                ->map(fn($row) => ucwords(str_replace('_', ' ', (string) $row->status)))
                ->values()
                ->all(),
            'values' => $statusRows
                ->map(fn($row) => (int) $row->total)
                ->values()
                ->all(),
        ];

        $monthlyRevenueRows = DB::table('payments')
            ->select('paid_at', 'amount')
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', now()->copy()->subMonths(11)->startOfMonth())
            ->orderBy('paid_at')
            ->get();

        $months = collect(range(0, 11))
            ->map(fn($offset) => now()->copy()->subMonths(11 - $offset)->startOfMonth());

        $monthlyRevenueMap = $monthlyRevenueRows
            ->groupBy(fn($row) => Carbon::parse($row->paid_at)->format('Y-m'))
            ->map(fn($group) => (float) collect($group)->sum('amount'));

        $revenueChart = [
            'labels' => $months
                ->map(fn($date) => $date->translatedFormat('M Y'))
                ->values()
                ->all(),
            'values' => $months
                ->map(fn($date) => (float) ($monthlyRevenueMap[$date->format('Y-m')] ?? 0))
                ->values()
                ->all(),
        ];

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => $stats,
            'revenueChart' => $revenueChart,
            'statusChart' => $statusChart,
        ]);
    }
}
