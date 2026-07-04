<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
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

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Coach::query();
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('kode_pelatih', 'like', "%{$search}%")
                  ->orWhere('domisili', 'like', "%{$search}%");
        }

        $coaches = $query->paginate(10);
        return view('coaches.index', compact('coaches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('coaches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pelatih' => 'required|unique:coaches',
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|unique:coaches|string|max:20',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:coaches',
            'alamat' => 'required|string',
            'domisili' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'tingkatan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Coach::create($validated);

        return redirect()->route('coaches.index')->with('success', 'Data Pelatih berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coach $coach)
    {
        return view('coaches.show', compact('coach'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coach $coach)
    {
        return view('coaches.edit', compact('coach'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'kode_pelatih' => 'required|unique:coaches,kode_pelatih,' . $coach->id,
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:coaches,nik,' . $coach->id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nomor_hp' => 'required|string|max:20',
            'email' => 'required|email|unique:coaches,email,' . $coach->id,
            'alamat' => 'required|string',
            'domisili' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:255',
            'tingkatan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $coach->update($validated);

        return redirect()->route('coaches.index')->with('success', 'Data Pelatih berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coach $coach)
    {
        $coach->delete();
        return redirect()->route('coaches.index')->with('success', 'Data Pelatih berhasil dihapus.');
    }
}
