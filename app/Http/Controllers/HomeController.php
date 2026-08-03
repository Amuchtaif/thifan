<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coach;
use App\Models\Lanah;
use App\Models\Tamid;
use App\Models\Sk;
use App\Models\UniformOrder;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            
            $totalLanah = count($lanahIds);
            $totalTamid = Tamid::whereIn('lanah_id', $lanahIds)->count();
            
            $lastOrder = UniformOrder::with('uniformProduct')
                ->where('coach_id', $coach ? $coach->id : 0)
                ->orderBy('created_at', 'desc')
                ->first();
                
            $sk = $coach ? Sk::where('coach_id', $coach->id)->latest()->first() : null;

            $stats = [
                'role' => 'pelatih',
                'total_lanah' => $totalLanah,
                'total_tamid' => $totalTamid,
                'last_order' => $lastOrder,
                'sk' => $sk,
            ];
            
            return view('home', compact('stats'));
        }

        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();
        $thisMonthStart = Carbon::now()->startOfMonth();

        // Users / Tamids stats
        $totalTamid = Tamid::count();
        $lastMonthTamids = Tamid::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $thisMonthTamids = Tamid::where('created_at', '>=', $thisMonthStart)->count();
        $tamidGrowth = $lastMonthTamids > 0 ? (($thisMonthTamids - $lastMonthTamids) / $lastMonthTamids) * 100 : ($thisMonthTamids > 0 ? 100 : 0);

        // Sales / Orders stats
        $totalSalesOrders = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
        $totalRevenue = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->sum('total_harga');
        $totalOrders = UniformOrder::count();
        $conversionRate = $totalOrders > 0 ? round(($totalSalesOrders / $totalOrders) * 100) : 0;

        // Dynamic growth calculations
        $lastMonthOrders = UniformOrder::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $thisMonthOrders = UniformOrder::where('created_at', '>=', $thisMonthStart)->count();
        $ordersGrowth = $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : ($thisMonthOrders > 0 ? 100 : 0);

        $lastMonthRevenue = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('total_harga');
        $thisMonthRevenue = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->where('created_at', '>=', $thisMonthStart)
            ->sum('total_harga');
        $revenueGrowth = $lastMonthRevenue > 0 ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : ($thisMonthRevenue > 0 ? 100 : 0);

        // Total sales (pcs) dynamic calculations
        $successfulOrders = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->get();
        $totalSales = 0;
        foreach ($successfulOrders as $order) {
            if (is_array($order->rekap_ukuran)) {
                $totalSales += array_sum($order->rekap_ukuran);
            }
        }

        $lastMonthSuccessfulOrders = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->get();
        $lastMonthSales = 0;
        foreach ($lastMonthSuccessfulOrders as $order) {
            if (is_array($order->rekap_ukuran)) {
                $lastMonthSales += array_sum($order->rekap_ukuran);
            }
        }

        $thisMonthSuccessfulOrders = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->where('created_at', '>=', $thisMonthStart)
            ->get();
        $thisMonthSales = 0;
        foreach ($thisMonthSuccessfulOrders as $order) {
            if (is_array($order->rekap_ukuran)) {
                $thisMonthSales += array_sum($order->rekap_ukuran);
            }
        }
        $salesGrowth = $lastMonthSales > 0 ? (($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100 : ($thisMonthSales > 0 ? 100 : 0);

        // Pelatih (Coach) dynamic calculations
        $totalPelatih = Coach::count();
        $lastMonthPelatih = Coach::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $thisMonthPelatih = Coach::where('created_at', '>=', $thisMonthStart)->count();
        $pelatihGrowth = $lastMonthPelatih > 0 ? (($thisMonthPelatih - $lastMonthPelatih) / $lastMonthPelatih) * 100 : ($thisMonthPelatih > 0 ? 100 : 0);

        // 7 months trend calculations for active tamid
        $trendCategories = [];
        $trendData = [];
        for ($i = 6; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $trendCategories[] = $month->translatedFormat('M');
            $count = Tamid::where('status', 'aktif')
                ->where('created_at', '<=', $month->endOfMonth())
                ->count();
            $trendData[] = $count;
        }

        $stats = [
            'total_pelatih' => Coach::where('status', 'aktif')->count(),
            'total_suhu_pelatih' => $totalPelatih,
            'pelatih_growth' => round($pelatihGrowth, 1),
            'total_lanah' => Lanah::where('status', 'aktif')->count(),
            'total_tamid' => $totalTamid,
            'tamid_growth' => round($tamidGrowth, 1),
            'this_month_tamids' => $thisMonthTamids,
            'sk_menunggu' => Sk::where('status', 'menunggu_approval')->count(),
            'sk_aktif' => Sk::whereIn('status', ['aktif', 'sk_terbit'])->count(),
            'total_sales' => $totalSales,
            'sales_growth' => round($salesGrowth, 1),
            'total_revenue' => $totalRevenue,
            'revenue_growth' => round($revenueGrowth, 1),
            'waiting_payments' => UniformOrder::where('status_pembayaran', 'belum_bayar')->count(),
            'total_orders' => $totalOrders,
            'orders_growth' => round($ordersGrowth, 1),
            'conversion_rate' => $conversionRate,
            'recent_orders' => UniformOrder::where('status_pesanan', '!=', 'dibatalkan')->orderBy('created_at', 'desc')->take(10)->get(),
            'trend_categories' => $trendCategories,
            'trend_data' => $trendData,
        ];

        return view('home', compact('stats'));
    }
}
