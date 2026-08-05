<?php

namespace App\Http\Controllers;

use App\Models\Lanah;
use Illuminate\Http\Request;

class LanahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $query = $coach ? $coach->lanahs() : Lanah::whereRaw('1=0');
        } else {
            $query = Lanah::query();
        }
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama_lanah', 'like', "%{$search}%")
                  ->orWhere('kode_lanah', 'like', "%{$search}%")
                  ->orWhere('jenjang', 'like', "%{$search}%");
            });
        }

        $lanahs = $query->paginate(10)->withQueryString();
        return view('lanahs.index', compact('lanahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nextKodeLanah = self::generateNextKodeLanah();
        return view('lanahs.create', compact('nextKodeLanah'));
    }

    /**
     * Generate auto-increment code for Lanah based on latest record.
     */
    public static function generateNextKodeLanah()
    {
        $latest = Lanah::orderBy('id', 'desc')->first();
        if (!$latest || !$latest->kode_lanah) {
            return 'LNH-001';
        }

        if (preg_match('/(\d+)$/', $latest->kode_lanah, $matches)) {
            $num = intval($matches[1]) + 1;
            $prefix = preg_replace('/\d+$/', '', $latest->kode_lanah);
            if (empty($prefix)) {
                $prefix = 'LNH-';
            }
            $length = max(3, strlen($matches[1]));
            return $prefix . str_pad($num, $length, '0', STR_PAD_LEFT);
        }

        $nextId = (Lanah::max('id') ?? 0) + 1;
        return 'LNH-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lanah' => 'required|unique:lanahs',
            'nama_lanah' => 'required|string|max:255',
            'jenjang' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $lanah = Lanah::create($validated);

        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if ($coach) {
                $coach->lanahs()->attach($lanah->id);
            }
        }

        return redirect()->route('lanahs.index', $request->query())->with('success', 'Data Lanah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lanah $lanah)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || !$coach->lanahs->contains($lanah->id)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }
        return view('lanahs.show', compact('lanah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lanah $lanah)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || !$coach->lanahs->contains($lanah->id)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }
        return view('lanahs.edit', compact('lanah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lanah $lanah)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || !$coach->lanahs->contains($lanah->id)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }

        $validated = $request->validate([
            'kode_lanah' => 'required|unique:lanahs,kode_lanah,' . $lanah->id,
            'nama_lanah' => 'required|string|max:255',
            'jenjang' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $lanah->update($validated);

        return redirect()->route('lanahs.index', $request->query())->with('success', 'Data Lanah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Lanah $lanah)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || !$coach->lanahs->contains($lanah->id)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }

        // Check if there are related tamids or coaches before delete (can add logic here)
        $lanah->delete();
        return redirect()->route('lanahs.index', $request->query())->with('success', 'Data Lanah berhasil dihapus.');
    }

    /**
     * Remove multiple specified resources from storage.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:lanahs,id',
        ]);

        $ids = $validated['ids'];

        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $allowedIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            $ids = array_intersect($ids, $allowedIds);
        }

        if (!empty($ids)) {
            $lanahs = Lanah::whereIn('id', $ids)->get();
            foreach ($lanahs as $lanah) {
                $lanah->delete();
            }
            $count = count($ids);
            return redirect()->route('lanahs.index', $request->query())->with('success', "{$count} Data Lanah berhasil dihapus.");
        }

        return redirect()->route('lanahs.index', $request->query())->with('error', 'Tidak ada data Lanah yang dapat dihapus.');
    }
}
