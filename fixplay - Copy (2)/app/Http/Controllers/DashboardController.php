<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // === Ringkasan hari ini (zona WITA Makassar) ===
        $start = Carbon::today('Asia/Makassar')->startOfDay();
        $end   = (clone $start)->endOfDay();

        $totals = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN sale_items.product_id IS NULL THEN sale_items.subtotal ELSE 0 END),0) AS ps,
                COALESCE(SUM(CASE WHEN sale_items.product_id IS NOT NULL THEN sale_items.subtotal ELSE 0 END),0) AS prod
            ")
            ->whereBetween('sales.sold_at', [$start, $end])
            ->first();

        $todayPs    = (int) ($totals->ps   ?? 0);
        $todayProd  = (int) ($totals->prod ?? 0);
        $todayTotal = $todayPs + $todayProd;

        // === Grafik pendapatan: 10 hari terakhir (total per hari) ===
        $daysBack     = 10;
        $chartStart   = Carbon::today('Asia/Makassar')->subDays($daysBack - 1)->startOfDay();
        $chartEnd     = Carbon::today('Asia/Makassar')->endOfDay();

        $rows = DB::table('sales')
            ->selectRaw('DATE(sold_at) as d, SUM(total) as t')
            ->whereBetween('sold_at', [$chartStart, $chartEnd])
            ->groupBy(DB::raw('DATE(sold_at)'))
            ->pluck('t', 'd'); // ['2025-11-08' => 150000, ...]

        $chartLabels = [];
        $chartData   = [];
        $cursor = $chartStart->copy();
        while ($cursor->lte($chartEnd)) {
            $ymd = $cursor->toDateString();
            $chartLabels[] = $cursor->format('d-m');
            $chartData[]   = (int) ($rows[$ymd] ?? 0);
            $cursor->addDay();
        }

        // === Transaksi terakhir (10 terbaru) ===
        $lastSales = DB::table('sales')
            ->orderByDesc('sold_at')
            ->limit(10)
            ->get();

        $lastTx = [];
        foreach ($lastSales as $s) {
            // Ambil hingga 3 nama item (product.name atau sale_items.description)
            $names = DB::table('sale_items')
                ->leftJoin('products', 'products.id', '=', 'sale_items.product_id')
                ->where('sale_items.sale_id', $s->id)
                ->limit(3)
                ->pluck(DB::raw('COALESCE(products.name, sale_items.description) as name'))
                ->toArray();

            $title = !empty($names) ? implode(', ', $names) : ($s->note ?? 'Penjualan');
            $itemsCount = DB::table('sale_items')->where('sale_id', $s->id)->count();
            if ($itemsCount > 3) {
                $title .= ' +' . ($itemsCount - 3) . ' item';
            }

            $lastTx[] = [
                'id'          => $s->id,
                'date'        => Carbon::parse($s->sold_at)->format('d-m-Y H:i'),
                'date_iso'    => Carbon::parse($s->sold_at)->toDateString(),
                'title'       => $title,
                'total'       => (int) ($s->total ?? 0),
                'method'      => $s->payment_method ?? 'Tunai',
                'paid_amount' => (int) ($s->paid_amount ?? 0),
                'note'        => $s->note ?? '',
            ];
        }

        return view('dashboard', compact(
            'todayPs', 'todayProd', 'todayTotal',
            'chartLabels', 'chartData',
            'lastTx'
        ));
    }
}
