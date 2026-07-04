<?php

namespace App\Http\Controllers;

use App\Models\Tamid;
use App\Models\Lanah;
use Illuminate\Http\Request;

class TamidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            $query = Tamid::with('lanah')->whereIn('lanah_id', $lanahIds);
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $query = Tamid::with('lanah');
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis_internal', 'like', "%{$search}%");
            });
        }

        if ($request->has('lanah_id') && $request->input('lanah_id') != '') {
            $query->where('lanah_id', $request->input('lanah_id'));
        }

        $tamids = $query->paginate(10);
        return view('tamids.index', compact('tamids', 'lanahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        return view('tamids.create', compact('lanahs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($request->input('lanah_id'), $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke Lanah ini.');
            }
        }

        $validated = $request->validate([
            'nis_internal' => 'required|unique:tamids',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'nomor_hp_orang_tua' => 'required|string|max:20',
            'alamat' => 'required|string',
            'lanah_id' => 'required|exists:lanahs,id',
            'status' => 'required|in:aktif,nonaktif,alumni',
        ]);

        Tamid::create($validated);

        return redirect()->route('tamids.index')->with('success', 'Data Tamid berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
        }
        return view('tamids.show', compact('tamid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
            $lanahs = $coach ? $coach->lanahs()->where('status', 'aktif')->get() : collect();
        } else {
            $lanahs = Lanah::where('status', 'aktif')->get();
        }
        return view('tamids.edit', compact('tamid', 'lanahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds) || !in_array($request->input('lanah_id'), $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid atau Lanah ini.');
            }
        }

        $validated = $request->validate([
            'nis_internal' => 'required|unique:tamids,nis_internal,' . $tamid->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'nomor_hp_orang_tua' => 'required|string|max:20',
            'alamat' => 'required|string',
            'lanah_id' => 'required|exists:lanahs,id',
            'status' => 'required|in:aktif,nonaktif,alumni',
        ]);

        $tamid->update($validated);

        return redirect()->route('tamids.index')->with('success', 'Data Tamid berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tamid $tamid)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $lanahIds = $coach ? $coach->lanahs->pluck('id')->toArray() : [];
            if (!in_array($tamid->lanah_id, $lanahIds)) {
                abort(403, 'Anda tidak memiliki akses ke data Tamid ini.');
            }
        }
        $tamid->delete();
        return redirect()->route('tamids.index')->with('success', 'Data Tamid berhasil dihapus.');
    }
}
