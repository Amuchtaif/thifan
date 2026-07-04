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
        $totalSales = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
        $totalRevenue = UniformOrder::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->sum('total_harga');

        $stats = [
            'total_pelatih' => Coach::where('status', 'aktif')->count(),
            'total_lanah' => Lanah::where('status', 'aktif')->count(),
            'total_tamid' => $totalTamid,
            'tamid_growth' => round($tamidGrowth, 1),
            'this_month_tamids' => $thisMonthTamids,
            'sk_menunggu' => Sk::where('status', 'menunggu_approval')->count(),
            'sk_aktif' => Sk::whereIn('status', ['aktif', 'sk_terbit'])->count(),
            'total_sales' => $totalSales,
            'total_revenue' => $totalRevenue,
            'waiting_payments' => UniformOrder::where('status_pembayaran', 'belum_bayar')->count(),
            'total_orders' => UniformOrder::count(),
            'recent_orders' => UniformOrder::where('status_pesanan', '!=', 'dibatalkan')->orderBy('created_at', 'desc')->take(10)->get() // For trend line
        ];

        return view('home', compact('stats'));
    }
}
