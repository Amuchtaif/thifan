<?php

namespace App\Http\Controllers;

use App\Models\Sk;
use App\Models\Coach;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class SkController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            $query = Sk::where('coach_id', $coach ? $coach->id : 0);
        } else {
            $query = Sk::with('coach');
        }
        
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nomor_sk', 'like', "%{$search}%");
                if (auth()->user()->role !== 'pelatih') {
                    $q->orWhereHas('coach', function($cq) use ($search) {
                        $cq->where('nama_lengkap', 'like', "%{$search}%");
                    });
                }
            });
        }

        $sks = $query->paginate(10)->withQueryString();
        return view('sks.index', compact('sks'));
    }

    public function create()
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }
        $coaches = Coach::where('status', 'aktif')->get();
        return view('sks.create', compact('coaches'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }
        $validated = $request->validate([
            'nomor_sk' => 'required|unique:sks',
            'tahun' => 'required|digits:4',
            'coach_id' => 'required|exists:coaches,id',
            'tanggal_terbit' => 'nullable|date',
            'masa_berlaku_mulai' => 'nullable|date',
            'masa_berlaku_selesai' => 'nullable|date',
            'status' => 'required|in:draft,menunggu_approval,disetujui,sk_terbit,aktif',
            'daftar_lanah' => 'nullable|string'
        ]);

        // Parse JSON for daftar_lanah if provided as string
        if (!empty($validated['daftar_lanah'])) {
            $validated['daftar_lanah'] = json_decode($validated['daftar_lanah'], true) ?? explode(',', $validated['daftar_lanah']);
        }

        Sk::create($validated);

        return redirect()->route('sks.index', $request->query())->with('success', 'SK berhasil dibuat.');
    }

    public function show(Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || $sk->coach_id !== $coach->id) {
                abort(403, 'Anda tidak memiliki akses ke SK ini.');
            }
        }
        return view('sks.show', compact('sk'));
    }

    public function edit(Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }
        $coaches = Coach::where('status', 'aktif')->get();
        return view('sks.edit', compact('sk', 'coaches'));
    }

    public function update(Request $request, Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }
        $validated = $request->validate([
            'nomor_sk' => 'required|unique:sks,nomor_sk,' . $sk->id,
            'tahun' => 'required|digits:4',
            'coach_id' => 'required|exists:coaches,id',
            'tanggal_terbit' => 'nullable|date',
            'masa_berlaku_mulai' => 'nullable|date',
            'masa_berlaku_selesai' => 'nullable|date',
            'status' => 'required|in:draft,menunggu_approval,disetujui,sk_terbit,aktif',
            'daftar_lanah' => 'nullable|string'
        ]);

        if (!empty($validated['daftar_lanah'])) {
            $validated['daftar_lanah'] = json_decode($validated['daftar_lanah'], true) ?? explode(',', $validated['daftar_lanah']);
        }

        $sk->update($validated);

        return redirect()->route('sks.index', $request->query())->with('success', 'SK berhasil diperbarui.');
    }

    public function destroy(Request $request, Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }
        $sk->delete();
        return redirect()->route('sks.index', $request->query())->with('success', 'SK berhasil dihapus.');
    }

    public function generatePdf(Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            $coach = auth()->user()->coach;
            if (!$coach || $sk->coach_id !== $coach->id) {
                abort(403, 'Anda tidak memiliki akses ke SK ini.');
            }
        }
        $sk->load('coach');
        $pdf = Pdf::loadView('sks.pdf', compact('sk'));
        return $pdf->download('SK_Pelatih_' . str_replace('/', '_', $sk->nomor_sk) . '.pdf');
    }

    public function approve(Request $request, Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        DB::transaction(function () use ($sk) {
            $sk->update([
                'status' => 'aktif',
                'catatan_penolakan' => null,
                'tanggal_terbit' => now(),
                'masa_berlaku_mulai' => now(),
                'masa_berlaku_selesai' => now()->addYear(),
            ]);

            if ($sk->coach) {
                $sk->coach->update(['status' => 'aktif']);
                $reg = \App\Models\TrainerRegistration::where('email', $sk->coach->email)->first();
                if ($reg) {
                    $reg->update(['status' => 'approved']);
                }
            }
        });

        return redirect()->route('sks.index', $request->query())->with('success', 'SK berhasil disetujui dan diaktifkan.');
    }

    public function reject(Request $request, Sk $sk)
    {
        if (auth()->user()->role === 'pelatih') {
            abort(403, 'Aksi ini dilarang untuk role Pelatih.');
        }

        $request->validate([
            'catatan_penolakan' => 'required|string'
        ]);

        DB::transaction(function () use ($request, $sk) {
            $sk->update([
                'status' => 'ditolak',
                'catatan_penolakan' => $request->input('catatan_penolakan')
            ]);

            if ($sk->coach) {
                $reg = \App\Models\TrainerRegistration::where('email', $sk->coach->email)->first();
                if ($reg) {
                    $reg->update(['status' => 'rejected']);
                }
            }
        });

        return redirect()->route('sks.index', $request->query())->with('success', 'SK berhasil ditolak.');
    }
}
