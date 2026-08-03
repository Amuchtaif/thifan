<?php

namespace App\Http\Controllers;

use App\Models\UniformProduct;
use Illuminate\Http\Request;

class UniformProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role === 'pelatih') {
                abort(403, 'Aksi ini dilarang untuk role Pelatih.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = UniformProduct::query();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        }
        $products = $query->paginate(10)->withQueryString();
        return view('uniform_products.index', compact('products'));
    }

    public function create()
    {
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        return view('uniform_products.create', compact('sizes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok_per_ukuran' => 'required|array',
            'stok_per_ukuran.*' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,pre_order',
        ]);

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $stokMap = [];
        foreach ($sizes as $size) {
            $stokMap[$size] = isset($validated['stok_per_ukuran'][$size]) ? (int) $validated['stok_per_ukuran'][$size] : 0;
        }

        $validated['stok_per_ukuran'] = $stokMap;
        $validated['stok'] = array_sum($stokMap);

        if ($validated['stok'] <= 0 && $validated['status'] === 'tersedia') {
            $validated['status'] = 'habis';
        }

        UniformProduct::create($validated);

        return redirect()->route('uniform-products.index', $request->query())->with('success', 'Produk Seragam ditambahkan.');
    }

    public function show(UniformProduct $uniformProduct)
    {
        return view('uniform_products.show', compact('uniformProduct'));
    }

    public function edit(UniformProduct $uniformProduct)
    {
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        return view('uniform_products.edit', compact('uniformProduct', 'sizes'));
    }

    public function update(Request $request, UniformProduct $uniformProduct)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok_per_ukuran' => 'required|array',
            'stok_per_ukuran.*' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,pre_order',
        ]);

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $stokMap = [];
        foreach ($sizes as $size) {
            $stokMap[$size] = isset($validated['stok_per_ukuran'][$size]) ? (int) $validated['stok_per_ukuran'][$size] : 0;
        }

        $validated['stok_per_ukuran'] = $stokMap;
        $validated['stok'] = array_sum($stokMap);

        if ($validated['stok'] <= 0 && $validated['status'] === 'tersedia') {
            $validated['status'] = 'habis';
        } elseif ($validated['stok'] > 0 && $validated['status'] === 'habis') {
            $validated['status'] = 'tersedia';
        }

        $uniformProduct->update($validated);

        return redirect()->route('uniform-products.index', $request->query())->with('success', 'Produk Seragam diperbarui.');
    }

    public function destroy(Request $request, UniformProduct $uniformProduct)
    {
        $uniformProduct->delete();
        return redirect()->route('uniform-products.index', $request->query())->with('success', 'Produk Seragam dihapus.');
    }
}
