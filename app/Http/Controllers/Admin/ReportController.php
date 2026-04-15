<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        [$startDate, $endDate, $filters] = $this->resolveFilters($request);

        $reportType = $filters['report_type'];

        return Inertia::render('Admin/Reports/Index', [
            'filters' => $filters,
            'summary' => $this->buildSummary($startDate, $endDate),
            'revenueChart' => $this->buildRevenueChart($startDate, $endDate),
            'statusChart' => $this->buildStatusChart($startDate, $endDate, $reportType),
            'topProductsChart' => $this->buildTopProductsChart($startDate, $endDate),
            'reportRows' => $this->buildReportRows($request, $startDate, $endDate, $reportType),
        ]);
    }

    public function export(Request $request)
    {
        $format = strtolower((string) $request->input('format', 'excel'));

        if ($format === 'pdf') {
            return $this->exportPdf($request);
        }

        return $this->exportExcel($request);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [$startDate, $endDate, $filters] = $this->resolveFilters($request);

        $rows = $this->collectExportRows($startDate, $endDate, $filters['report_type']);

        $filename = 'gearhike-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Referensi',
                'User',
                'Email',
                'Status',
                'Total',
                'Tanggal',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['reference'],
                    $row['user_name'],
                    $row['user_email'],
                    $row['status'],
                    $row['amount_raw'],
                    $row['date_raw'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate, $filters] = $this->resolveFilters($request);

        $rows = $this->collectExportRows($startDate, $endDate, $filters['report_type']);
        $summary = $this->buildSummary($startDate, $endDate);

        $html = $this->buildPdfHtml($rows, $summary, $filters);

        $pdf = Pdf::loadHTML($html);

        return $pdf->download('gearhike-report-' . now()->format('Ymd-His') . '.pdf');
    }

    protected function resolveFilters(Request $request): array
    {
        $startInput = $request->input('date_from', $request->input('start_date'));
        $endInput = $request->input('date_to', $request->input('end_date'));

        $startDate = $startInput
            ? Carbon::parse($startInput)->startOfDay()
            : now()->copy()->startOfMonth();

        $endDate = $endInput
            ? Carbon::parse($endInput)->endOfDay()
            : now()->copy()->endOfMonth();

        return [
            $startDate,
            $endDate,
            [
                'date_from' => $startDate->toDateString(),
                'date_to' => $endDate->toDateString(),
                'report_type' => (string) $request->input('report_type', 'rentals'),
            ],
        ];
    }

    protected function buildSummary(Carbon $startDate, Carbon $endDate): array
    {
        $rentalsTable = (new Rental())->getTable();
        $paymentsTable = (new Payment())->getTable();

        $summary = [
            'total_revenue' => 0,
            'total_transactions' => 0,
            'average_order_value' => 0,
            'total_deposit' => 0,
            'total_late_fee' => 0,
        ];

        if (Schema::hasTable($paymentsTable)) {
            $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
                ? 'paid_at'
                : 'created_at';

            $paidPayments = Payment::query()
                ->where('status', 'paid')
                ->whereBetween($paymentDateColumn, [$startDate, $endDate]);

            $summary['total_revenue'] = (float) (clone $paidPayments)->sum('amount');
        }

        if (Schema::hasTable($rentalsTable)) {
            $rentalsBase = Rental::query()
                ->whereBetween('created_at', [$startDate, $endDate]);

            $summary['total_transactions'] = (clone $rentalsBase)->count();

            if (Schema::hasColumn($rentalsTable, 'deposit_total')) {
                $summary['total_deposit'] = (float) (clone $rentalsBase)->sum('deposit_total');
            }

            if (Schema::hasColumn($rentalsTable, 'late_fee')) {
                $summary['total_late_fee'] = (float) (clone $rentalsBase)->sum('late_fee');
            }
        }

        $summary['average_order_value'] = $summary['total_transactions'] > 0
            ? $summary['total_revenue'] / $summary['total_transactions']
            : 0;

        return $summary;
    }

    protected function buildRevenueChart(Carbon $startDate, Carbon $endDate): array
    {
        $paymentsTable = (new Payment())->getTable();

        if (! Schema::hasTable($paymentsTable)) {
            return [
                'labels' => [],
                'values' => [],
            ];
        }

        $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
            ? 'paid_at'
            : 'created_at';

        $payments = Payment::query()
            ->where('status', 'paid')
            ->whereBetween($paymentDateColumn, [$startDate, $endDate])
            ->get();

        $period = collect(range(0, max(0, $startDate->diffInDays($endDate))))
            ->map(fn($offset) => $startDate->copy()->addDays($offset)->format('Y-m-d'));

        $revenueMap = $payments
            ->groupBy(function ($payment) use ($paymentDateColumn) {
                $date = $payment->{$paymentDateColumn} ?? $payment->created_at;

                return $date
                    ? Carbon::parse($date)->format('Y-m-d')
                    : null;
            })
            ->map(fn($group) => (float) $group->sum('amount'));

        return [
            'labels' => $period
                ->map(fn($date) => Carbon::parse($date)->translatedFormat('d M'))
                ->values()
                ->all(),
            'values' => $period
                ->map(fn($date) => (float) ($revenueMap[$date] ?? 0))
                ->values()
                ->all(),
        ];
    }

    protected function buildStatusChart(Carbon $startDate, Carbon $endDate, string $reportType): array
    {
        if ($reportType === 'payments') {
            $paymentsTable = (new Payment())->getTable();

            if (! Schema::hasTable($paymentsTable)) {
                return [
                    'labels' => [],
                    'values' => [],
                ];
            }

            $paymentDateColumn = Schema::hasColumn($paymentsTable, 'paid_at')
                ? 'paid_at'
                : 'created_at';

            $statusCounts = Payment::query()
                ->whereBetween($paymentDateColumn, [$startDate, $endDate])
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            return [
                'labels' => $statusCounts->keys()
                    ->map(fn($status) => ucwords(str_replace('_', ' ', (string) $status)))
                    ->values()
                    ->all(),
                'values' => $statusCounts->values()
                    ->map(fn($count) => (int) $count)
                    ->values()
                    ->all(),
            ];
        }

        $rentalsTable = (new Rental())->getTable();

        if (! Schema::hasTable($rentalsTable)) {
            return [
                'labels' => [],
                'values' => [],
            ];
        }

        $query = Rental::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($reportType === 'returns') {
            $query->where('status', 'returned');
        }

        $statusCounts = $query
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => $statusCounts->keys()
                ->map(fn($status) => ucwords(str_replace('_', ' ', (string) $status)))
                ->values()
                ->all(),
            'values' => $statusCounts->values()
                ->map(fn($count) => (int) $count)
                ->values()
                ->all(),
        ];
    }

    protected function buildTopProductsChart(Carbon $startDate, Carbon $endDate): array
    {
        if (
            ! Schema::hasTable('rental_items') ||
            ! Schema::hasTable('products') ||
            ! Schema::hasColumn('rental_items', 'product_id') ||
            ! Schema::hasColumn('rental_items', 'quantity') ||
            ! Schema::hasColumn('products', 'id') ||
            ! Schema::hasColumn('products', 'name')
        ) {
            return [
                'labels' => [],
                'values' => [],
            ];
        }

        $query = DB::table('rental_items')
            ->join('products', 'rental_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(rental_items.quantity) as total_qty'));

        if (
            Schema::hasTable('rentals') &&
            Schema::hasColumn('rental_items', 'rental_id') &&
            Schema::hasColumn('rentals', 'id') &&
            Schema::hasColumn('rentals', 'created_at')
        ) {
            $query->join('rentals', 'rental_items.rental_id', '=', 'rentals.id')
                ->whereBetween('rentals.created_at', [$startDate, $endDate]);
        }

        $rows = $query
            ->groupBy('products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return [
            'labels' => $rows->pluck('name')->values()->all(),
            'values' => $rows->pluck('total_qty')->map(fn($qty) => (int) $qty)->values()->all(),
        ];
    }

    protected function buildReportRows(Request $request, Carbon $startDate, Carbon $endDate, string $reportType): array
    {
        if ($reportType === 'payments') {
            $query = Payment::query();

            if (method_exists(new Payment(), 'rental')) {
                $query->with(['rental.user']);
            }

            $paymentDateColumn = Schema::hasColumn((new Payment())->getTable(), 'paid_at')
                ? 'paid_at'
                : 'created_at';

            $paginator = $query
                ->whereBetween($paymentDateColumn, [$startDate, $endDate])
                ->latest('id')
                ->paginate(15)
                ->withQueryString();

            return [
                'data' => $paginator->getCollection()->map(function ($payment) {
                    $rental = $payment->rental ?? null;
                    $user = $rental?->user;

                    return [
                        'reference' => $payment->payment_code ?? ('PAY-' . $payment->id),
                        'user_name' => $user?->name ?? '-',
                        'user_email' => $user?->email ?? '-',
                        'status' => $payment->status ?? '-',
                        'amount_label' => $this->formatMoney($payment->amount ?? 0),
                        'date_label' => optional($payment->created_at)->format('d M Y H:i'),
                    ];
                })->values()->all(),
                'links' => $paginator->linkCollection()->values()->all(),
            ];
        }

        $query = Rental::query();

        if (method_exists(new Rental(), 'user')) {
            $query->with('user:id,name,email');
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        if ($reportType === 'returns') {
            $query->where('status', 'returned');
        }

        $paginator = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return [
            'data' => $paginator->getCollection()->map(function ($rental) {
                return [
                    'reference' => $rental->rental_code ?? ('RNT-' . $rental->id),
                    'user_name' => $rental->user?->name ?? '-',
                    'user_email' => $rental->user?->email ?? '-',
                    'status' => $rental->status ?? '-',
                    'amount_label' => $this->formatMoney($rental->grand_total ?? 0),
                    'date_label' => optional($rental->created_at)->format('d M Y H:i'),
                ];
            })->values()->all(),
            'links' => $paginator->linkCollection()->values()->all(),
        ];
    }

    protected function collectExportRows(Carbon $startDate, Carbon $endDate, string $reportType): Collection
    {
        if ($reportType === 'payments') {
            $query = Payment::query();

            if (method_exists(new Payment(), 'rental')) {
                $query->with(['rental.user']);
            }

            $paymentDateColumn = Schema::hasColumn((new Payment())->getTable(), 'paid_at')
                ? 'paid_at'
                : 'created_at';

            return $query
                ->whereBetween($paymentDateColumn, [$startDate, $endDate])
                ->latest('id')
                ->get()
                ->map(function ($payment) {
                    $rental = $payment->rental ?? null;
                    $user = $rental?->user;

                    return [
                        'reference' => $payment->payment_code ?? ('PAY-' . $payment->id),
                        'user_name' => $user?->name ?? '-',
                        'user_email' => $user?->email ?? '-',
                        'status' => $payment->status ?? '-',
                        'amount_raw' => (float) ($payment->amount ?? 0),
                        'date_raw' => optional($payment->created_at)->format('Y-m-d H:i:s'),
                    ];
                })
                ->values();
        }

        $query = Rental::query();

        if (method_exists(new Rental(), 'user')) {
            $query->with('user:id,name,email');
        }

        $query->whereBetween('created_at', [$startDate, $endDate]);

        if ($reportType === 'returns') {
            $query->where('status', 'returned');
        }

        return $query
            ->latest('id')
            ->get()
            ->map(function ($rental) {
                return [
                    'reference' => $rental->rental_code ?? ('RNT-' . $rental->id),
                    'user_name' => $rental->user?->name ?? '-',
                    'user_email' => $rental->user?->email ?? '-',
                    'status' => $rental->status ?? '-',
                    'amount_raw' => (float) ($rental->grand_total ?? 0),
                    'date_raw' => optional($rental->created_at)->format('Y-m-d H:i:s'),
                ];
            })
            ->values();
    }

    protected function buildPdfHtml(Collection $rows, array $summary, array $filters): string
    {
        $rowsHtml = $rows->map(function ($row) {
            return '<tr>
                <td style="border:1px solid #d1d5db;padding:8px;">' . e($row['reference']) . '</td>
                <td style="border:1px solid #d1d5db;padding:8px;">' . e($row['user_name']) . '</td>
                <td style="border:1px solid #d1d5db;padding:8px;">' . e($row['user_email']) . '</td>
                <td style="border:1px solid #d1d5db;padding:8px;">' . e($row['status']) . '</td>
                <td style="border:1px solid #d1d5db;padding:8px;text-align:right;">' . e($this->formatMoney($row['amount_raw'])) . '</td>
                <td style="border:1px solid #d1d5db;padding:8px;">' . e($row['date_raw']) . '</td>
            </tr>';
        })->implode('');

        return '
            <html>
                <head>
                    <meta charset="utf-8">
                    <title>GearHike Report</title>
                </head>
                <body style="font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827;">
                    <h2 style="margin-bottom: 4px;">GearHike Report</h2>
                    <p style="margin-top: 0; color: #6b7280;">
                        Periode: ' . e($filters['date_from']) . ' - ' . e($filters['date_to']) . '
                    </p>

                    <table style="width:100%; border-collapse: collapse; margin-bottom: 16px;">
                        <tr>
                            <td style="padding:6px 0;">Total Revenue</td>
                            <td style="padding:6px 0; text-align:right;">' . e($this->formatMoney($summary['total_revenue'])) . '</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;">Total Transaksi</td>
                            <td style="padding:6px 0; text-align:right;">' . e((string) $summary['total_transactions']) . '</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;">Average Order Value</td>
                            <td style="padding:6px 0; text-align:right;">' . e($this->formatMoney($summary['average_order_value'])) . '</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;">Total Deposit</td>
                            <td style="padding:6px 0; text-align:right;">' . e($this->formatMoney($summary['total_deposit'])) . '</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 0;">Late Fee</td>
                            <td style="padding:6px 0; text-align:right;">' . e($this->formatMoney($summary['total_late_fee'])) . '</td>
                        </tr>
                    </table>

                    <table style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background:#f3f4f6;">
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:left;">Referensi</th>
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:left;">User</th>
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:left;">Email</th>
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:left;">Status</th>
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:right;">Total</th>
                                <th style="border:1px solid #d1d5db;padding:8px;text-align:left;">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            ' . $rowsHtml . '
                        </tbody>
                    </table>
                </body>
            </html>
        ';
    }

    protected function formatMoney($value): string
    {
        return 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');
    }
}
