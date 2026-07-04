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
        $products = $query->paginate(10);
        return view('uniform_products.index', compact('products'));
    }

    public function create()
    {
        return view('uniform_products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,pre_order',
        ]);
        UniformProduct::create($validated);
        return redirect()->route('uniform-products.index')->with('success', 'Produk Seragam ditambahkan.');
    }

    public function show(UniformProduct $uniformProduct)
    {
        return view('uniform_products.show', compact('uniformProduct'));
    }

    public function edit(UniformProduct $uniformProduct)
    {
        return view('uniform_products.edit', compact('uniformProduct'));
    }

    public function update(Request $request, UniformProduct $uniformProduct)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,pre_order',
        ]);
        $uniformProduct->update($validated);
        return redirect()->route('uniform-products.index')->with('success', 'Produk Seragam diperbarui.');
    }

    public function destroy(UniformProduct $uniformProduct)
    {
        $uniformProduct->delete();
        return redirect()->route('uniform-products.index')->with('success', 'Produk Seragam dihapus.');
    }
}
