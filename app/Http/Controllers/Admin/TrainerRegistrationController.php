<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainerRegistration;
use App\Models\User;
use App\Models\Coach;
use App\Models\Sk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TrainerRegistrationController extends Controller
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

    public function index()
    {
        $registrations = TrainerRegistration::latest()->paginate(10);
        return view('admin.trainer-registrations.index', compact('registrations'));
    }

    public function show(TrainerRegistration $trainerRegistration)
    {
        $coach = Coach::where('email', $trainerRegistration->email)->first();
        $sk = $coach ? Sk::where('coach_id', $coach->id)->first() : null;
        return view('admin.trainer-registrations.show', compact('trainerRegistration', 'sk'));
    }

    public function approve(TrainerRegistration $trainerRegistration)
    {
        DB::transaction(function () use ($trainerRegistration) {
            $coach = Coach::where('email', $trainerRegistration->email)->first();
            if (!$coach) {
                $password = Str::random(8);
                $email = Str::slug($trainerRegistration->nama_lengkap) . $trainerRegistration->id . '@thifan.or.id';
                $user = User::create([
                    'name' => $trainerRegistration->nama_lengkap,
                    'email' => $email,
                    'password' => bcrypt($password),
                ]);

                $coach = Coach::create([
                    'kode_pelatih' => $trainerRegistration->niat_nik,
                    'nama_lengkap' => $trainerRegistration->nama_lengkap,
                    'nik' => $trainerRegistration->niat_nik,
                    'email' => $email,
                    'tempat_lahir' => $trainerRegistration->tempat_lahir,
                    'tanggal_lahir' => $trainerRegistration->tanggal_lahir,
                    'nomor_hp' => $trainerRegistration->whatsapp ?? '-',
                    'alamat' => $trainerRegistration->alamat_lengkap,
                    'domisili' => $trainerRegistration->domisili,
                    'pendidikan_terakhir' => $trainerRegistration->pendidikan_terakhir ?? '-',
                    'tingkatan' => $trainerRegistration->tingkatan,
                    'status' => 'aktif',
                    'user_id' => $user->id,
                ]);

                // Sync lanahs
                $lanahArray = json_decode($trainerRegistration->lanah, true);
                if (is_array($lanahArray)) {
                    foreach ($lanahArray as $namaLanah) {
                        $lanah = \App\Models\Lanah::firstOrCreate(
                            ['nama_lanah' => $namaLanah],
                            ['kode_lanah' => 'LNH-' . Str::upper(Str::random(5)), 'jenjang' => 'Umum', 'status' => 'aktif']
                        );
                        $coach->lanahs()->attach($lanah->id);
                    }
                }
            } else {
                $coach->update(['status' => 'aktif']);
            }

            // Find or create draft Sk
            $sk = Sk::where('coach_id', $coach->id)->first();
            if (!$sk) {
                $lanahArray = json_decode($trainerRegistration->lanah, true) ?: [];
                $sk = Sk::create([
                    'nomor_sk' => 'SK/' . date('Y') . '/' . Str::upper(Str::random(5)),
                    'tahun' => date('Y'),
                    'coach_id' => $coach->id,
                    'daftar_lanah' => $lanahArray,
                    'tanggal_terbit' => now(),
                    'masa_berlaku_mulai' => now(),
                    'masa_berlaku_selesai' => now()->addYear(),
                    'status' => 'draft',
                ]);
            }

            // Update SK status to 'aktif'
            $sk->update([
                'status' => 'aktif',
                'catatan_penolakan' => null,
                'tanggal_terbit' => now(),
                'masa_berlaku_mulai' => now(),
                'masa_berlaku_selesai' => now()->addYear(),
            ]);

            // Set registration status
            $trainerRegistration->update(['status' => 'approved']);
        });

        return redirect()->route('trainer-registrations.index')
            ->with('success', 'Pendaftaran pelatih dan SK telah disetujui.');
    }

    public function reject(Request $request, TrainerRegistration $trainerRegistration)
    {
        $request->validate([
            'catatan_penolakan' => 'required|string'
        ]);

        DB::transaction(function () use ($request, $trainerRegistration) {
            $trainerRegistration->update(['status' => 'rejected']);
            
            // Find coach and their SK to update
            $coach = Coach::where('email', $trainerRegistration->email)->first();
            if ($coach) {
                $sk = Sk::where('coach_id', $coach->id)->first();
                if ($sk) {
                    $sk->update([
                        'status' => 'ditolak',
                        'catatan_penolakan' => $request->input('catatan_penolakan')
                    ]);
                }
            }
        });

        return redirect()->route('trainer-registrations.index')
            ->with('success', 'Pendaftaran ditolak dengan catatan.');
    }

    public function destroy(TrainerRegistration $trainerRegistration)
    {
        $trainerRegistration->delete();
        return redirect()->route('trainer-registrations.index')
            ->with('success', 'Data pendaftaran dihapus.');
    }
}
