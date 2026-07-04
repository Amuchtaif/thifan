<?php

namespace App\Http\Controllers;

use App\Models\UniformOrder;
use App\Models\UniformProduct;
use App\Models\Coach;
use Illuminate\Http\Request;

class UniformOrderController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $query = UniformOrder::with(['coach', 'uniformProduct'])->where('coach_id', $coach ? $coach->id : 0);
        } else {
            $query = UniformOrder::with(['coach', 'uniformProduct']);
        }

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nomor_pesanan', 'like', "%{$search}%");
        }
        
        $orders = $query->latest()->paginate(10);
        return view('uniform_orders.index', compact('orders'));
    }

    public function create()
    {
        $products = UniformProduct::where('status', '!=', 'habis')->get();
        $coaches = Coach::where('status', 'aktif')->get();
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        return view('uniform_orders.create', compact('products', 'coaches', 'sizes'));
    }

    public function store(Request $request)
    {
        $rules = [
            'nomor_pesanan' => 'required|unique:uniform_orders',
            'uniform_product_id' => 'required|exists:uniform_products,id',
            'rekap_ukuran' => 'required|array',
            'rekap_ukuran.*' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string'
        ];

        if (auth()->user()->role !== 'pelatih') {
            $rules['coach_id'] = 'required|exists:coaches,id';
            $rules['status_pembayaran'] = 'required|in:belum_bayar,cicilan,lunas';
            $rules['status_pesanan'] = 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan';
        }

        $validated = $request->validate($rules);

        // Map and sanitize quantities to integer
        $rekap = [];
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        foreach ($sizes as $size) {
            $rekap[$size] = isset($validated['rekap_ukuran'][$size]) ? (int)$validated['rekap_ukuran'][$size] : 0;
        }

        $totalQty = array_sum($rekap);
        if ($totalQty <= 0) {
            return back()->withErrors(['rekap_ukuran' => 'Minimal wajib memesan 1 seragam.'])->withInput();
        }

        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach) {
                abort(403, 'Profil pelatih Anda tidak ditemukan.');
            }
            $validated['coach_id'] = $coach->id;
            $validated['status_pembayaran'] = 'belum_bayar';
            $validated['status_pesanan'] = 'menunggu_pembayaran';
        }

        $product = UniformProduct::findOrFail($validated['uniform_product_id']);
        $validated['total_harga'] = $product->harga * $totalQty;
        $validated['rekap_ukuran'] = $rekap;

        UniformOrder::create($validated);

        return redirect()->route('uniform-orders.index')->with('success', 'Pesanan seragam berhasil dibuat.');
    }

    public function show(UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || $uniformOrder->coach_id !== $coach->id) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }
        
        $rekap = $uniformOrder->rekap_ukuran ?: [];
        $totalSeragam = array_sum($rekap);

        return view('uniform_orders.show', compact('uniformOrder', 'rekap', 'totalSeragam'));
    }

    public function edit(UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $products = UniformProduct::all();
        $coaches = Coach::all();
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

        return view('uniform_orders.edit', compact('uniformOrder', 'products', 'coaches', 'sizes'));
    }

    public function update(Request $request, UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $validated = $request->validate([
            'uniform_product_id' => 'required|exists:uniform_products,id',
            'coach_id' => 'required|exists:coaches,id',
            'rekap_ukuran' => 'required|array',
            'rekap_ukuran.*' => 'nullable|integer|min:0',
            'status_pembayaran' => 'required|in:belum_bayar,cicilan,lunas',
            'status_pesanan' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan',
            'catatan' => 'nullable|string'
        ]);

        $rekap = [];
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        foreach ($sizes as $size) {
            $rekap[$size] = isset($validated['rekap_ukuran'][$size]) ? (int)$validated['rekap_ukuran'][$size] : 0;
        }

        $totalQty = array_sum($rekap);
        if ($totalQty <= 0) {
            return back()->withErrors(['rekap_ukuran' => 'Minimal wajib memesan 1 seragam.'])->withInput();
        }

        $product = UniformProduct::findOrFail($validated['uniform_product_id']);
        $validated['total_harga'] = $product->harga * $totalQty;
        $validated['rekap_ukuran'] = $rekap;

        $uniformOrder->update($validated);

        return redirect()->route('uniform-orders.index')->with('success', 'Pesanan seragam berhasil diperbarui.');
    }

    public function destroy(UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $uniformOrder->delete();
        return redirect()->route('uniform-orders.index')->with('success', 'Pesanan seragam berhasil dihapus.');
    }
}
