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
            $query = UniformOrder::with(['coach', 'uniformProduct', 'payments'])->where('coach_id', $coach ? $coach->id : 0);
        } else {
            $query = UniformOrder::with(['coach', 'uniformProduct', 'payments']);
        }

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nomor_pesanan', 'like', "%{$search}%");
        }
        
        $orders = $query->latest()->paginate(10)->withQueryString();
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
            'bukti_pembayaran' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:4096',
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

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti_pembayaran'), $filename);
            $validated['bukti_pembayaran'] = $filename;
        }

        $product = UniformProduct::findOrFail($validated['uniform_product_id']);

        // Check stock availability per size
        $stokMap = $product->stok_per_ukuran ?: [];
        $errorsStok = [];
        foreach ($rekap as $size => $qtyNeeded) {
            if ($qtyNeeded > 0) {
                $available = isset($stokMap[$size]) ? (int)$stokMap[$size] : 0;
                if ($qtyNeeded > $available) {
                    $errorsStok[] = "Ukuran {$size} (Tersedia: {$available}, Dipesan: {$qtyNeeded}).";
                }
            }
        }
        if (!empty($errorsStok)) {
            return back()->withErrors(['rekap_ukuran' => 'Stok produk tidak mencukupi: ' . implode(' ', $errorsStok)])->withInput();
        }

        $validated['total_harga'] = $product->harga * $totalQty;
        $validated['rekap_ukuran'] = $rekap;

        UniformOrder::create($validated);

        // Deduct stock per size
        $product->potongStok($rekap);

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Pesanan seragam berhasil dibuat.');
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
            'bukti_pembayaran' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:4096',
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

        if ($request->hasFile('bukti_pembayaran')) {
            if ($uniformOrder->bukti_pembayaran && file_exists(public_path('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran))) {
                @unlink(public_path('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran));
            }
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti_pembayaran'), $filename);
            $validated['bukti_pembayaran'] = $filename;
        }

        // Restore old order's stock first before evaluating new product stock
        $oldProduct = $uniformOrder->uniformProduct;
        $oldRekap = $uniformOrder->rekap_ukuran ?: [];
        $wasCanceled = ($uniformOrder->status_pesanan === 'dibatalkan');

        if ($oldProduct && !$wasCanceled) {
            $oldProduct->kembalikanStok($oldRekap);
        }

        $newProduct = UniformProduct::findOrFail($validated['uniform_product_id']);
        $newIsCanceled = ($validated['status_pesanan'] === 'dibatalkan');

        // Check stock availability if new status is not canceled
        if (!$newIsCanceled) {
            $stokMap = $newProduct->fresh()->stok_per_ukuran;
            $errorsStok = [];
            foreach ($rekap as $size => $qtyNeeded) {
                if ($qtyNeeded > 0) {
                    $available = isset($stokMap[$size]) ? (int)$stokMap[$size] : 0;
                    if ($qtyNeeded > $available) {
                        $errorsStok[] = "Ukuran {$size} (Tersedia: {$available}, Dipesan: {$qtyNeeded}).";
                    }
                }
            }
            if (!empty($errorsStok)) {
                // Re-deduct old order's stock if validation fails
                if ($oldProduct && !$wasCanceled) {
                    $oldProduct->fresh()->potongStok($oldRekap);
                }
                return back()->withErrors(['rekap_ukuran' => 'Stok produk tidak mencukupi: ' . implode(' ', $errorsStok)])->withInput();
            }

            // Deduct new stock
            $newProduct->fresh()->potongStok($rekap);
        }

        $validated['total_harga'] = $newProduct->harga * $totalQty;
        $validated['rekap_ukuran'] = $rekap;

        $uniformOrder->update($validated);

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Pesanan seragam berhasil diperbarui.');
    }

    public function uploadBukti(Request $request, UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || $uniformOrder->coach_id !== $coach->id) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        $request->validate([
            'bukti_pembayaran' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:4096'
        ], [
            'bukti_pembayaran.required' => 'Mohon pilih file bukti pembayaran.',
            'bukti_pembayaran.image' => 'File bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 4 MB.'
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($uniformOrder->bukti_pembayaran && file_exists(public_path('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran))) {
                @unlink(public_path('uploads/bukti_pembayaran/' . $uniformOrder->bukti_pembayaran));
            }
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti_pembayaran'), $filename);
            
            $uniformOrder->update([
                'bukti_pembayaran' => $filename
            ]);
        }

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Bukti pembayaran berhasil di-upload.');
    }

    public function destroy(Request $request, UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $product = $uniformOrder->uniformProduct;
        $rekap = $uniformOrder->rekap_ukuran ?: [];
        if ($product && $uniformOrder->status_pesanan !== 'dibatalkan') {
            $product->kembalikanStok($rekap);
        }

        $uniformOrder->delete();
        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Pesanan seragam berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:uniform_orders,id',
        ]);

        $ids = $validated['ids'];
        if (!empty($ids)) {
            $orders = UniformOrder::whereIn('id', $ids)->get();
            foreach ($orders as $order) {
                $product = $order->uniformProduct;
                $rekap = $order->rekap_ukuran ?: [];
                if ($product && $order->status_pesanan !== 'dibatalkan') {
                    $product->kembalikanStok($rekap);
                }
                $order->delete();
            }
            $count = count($ids);
            return redirect()->route('uniform-orders.index', $request->query())->with('success', "{$count} Pesanan seragam berhasil dihapus.");
        }

        return redirect()->route('uniform-orders.index')->with('error', 'Tidak ada pesanan seragam yang dapat dihapus.');
    }

    public function updateStatus(Request $request, UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $validated = $request->validate([
            'status_pembayaran' => 'nullable|in:belum_bayar,cicilan,lunas',
            'status_pesanan' => 'nullable|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan',
        ]);

        $updateData = array_filter($validated, function ($value) {
            return !is_null($value) && $value !== '';
        });

        if (!empty($updateData)) {
            $oldStatusPesanan = $uniformOrder->status_pesanan;
            $newStatusPesanan = $updateData['status_pesanan'] ?? $oldStatusPesanan;

            $product = $uniformOrder->uniformProduct;
            $rekap = $uniformOrder->rekap_ukuran ?: [];

            // Handle stock deduction / restoration on status change
            if ($oldStatusPesanan !== 'dibatalkan' && $newStatusPesanan === 'dibatalkan') {
                if ($product) {
                    $product->kembalikanStok($rekap);
                }
            } elseif ($oldStatusPesanan === 'dibatalkan' && $newStatusPesanan !== 'dibatalkan') {
                if ($product) {
                    // Check availability before restoring from canceled status
                    $stokMap = $product->stok_per_ukuran;
                    foreach ($rekap as $size => $qtyNeeded) {
                        if ($qtyNeeded > 0) {
                            $available = isset($stokMap[$size]) ? (int)$stokMap[$size] : 0;
                            if ($qtyNeeded > $available) {
                                return back()->with('error', "Gagal mengubah status: Stok ukuran {$size} tidak mencukupi (Tersedia: {$available}, Dipesan: {$qtyNeeded}).");
                            }
                        }
                    }
                    $product->potongStok($rekap);
                }
            }

            $uniformOrder->update($updateData);
        }

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function storePayment(Request $request, UniformOrder $uniformOrder)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'nullable|string|max:100',
            'bukti_pembayaran' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:4096',
            'catatan' => 'nullable|string'
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti_pembayaran'), $filename);
            $validated['bukti_pembayaran'] = $filename;
        }

        $uniformOrder->payments()->create($validated);
        $uniformOrder->syncStatusPembayaran();

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Pembayaran cicilan berhasil dicatat.');
    }

    public function destroyPayment(Request $request, UniformOrder $uniformOrder, \App\Models\UniformOrderPayment $payment)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        if ($payment->uniform_order_id !== $uniformOrder->id) {
            abort(404);
        }

        if ($payment->bukti_pembayaran && file_exists(public_path('uploads/bukti_pembayaran/' . $payment->bukti_pembayaran))) {
            @unlink(public_path('uploads/bukti_pembayaran/' . $payment->bukti_pembayaran));
        }

        $payment->delete();
        $uniformOrder->syncStatusPembayaran();

        return redirect()->route('uniform-orders.index', $request->query())->with('success', 'Catatan pembayaran cicilan berhasil dihapus.');
    }
}


