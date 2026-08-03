<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrainerRegistration;
use App\Models\User;
use App\Models\Coach;
use App\Models\Lanah;
use App\Models\Sk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrainerRegistrationController extends Controller
{

    public function create()
    {
        $provinces = \App\Services\NiathService::getProvinces();
        return view('registration', compact('provinces'));
    }

    public function generateNiath(Request $request)
    {
        $validated = $request->validate([
            'kode_prov' => 'required|string|size:2',
            'tanggal_lahir' => 'required|string',
        ]);

        try {
            $niath = \App\Services\NiathService::generate(
                '02', // Pelatih
                $validated['kode_prov'],
                $validated['tanggal_lahir'],
                date('Y')
            );

            return response()->json([
                'success' => true,
                'niat' => $niath
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'provinsi_code' => 'required|string|size:2',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat_lengkap' => 'required|string',
            'domisili' => 'required|string|max:255',
            'tahun_latihan' => 'required|integer',
            'tingkatan' => 'required|string|max:255',
            'lanah' => 'required|string', // Validasi JSON string dari client
            'email' => 'required|email|unique:users,email|unique:coaches,email|unique:trainer_registrations,email',
            'whatsapp' => 'required|string|max:20|unique:trainer_registrations,whatsapp',
            'password' => 'required|string|min:8',
        ]);

        // Auto generate NIATH on backend submission
        $niath = \App\Services\NiathService::generate(
            '02', // Pelatih
            $validated['provinsi_code'],
            $validated['tanggal_lahir'],
            date('Y')
        );
        $validated['niat_nik'] = $niath;

        // Decode JSON lanah untuk validasi minimal 1 tag
        $lanahArray = json_decode($validated['lanah'], true);
        if (!is_array($lanahArray) || count($lanahArray) === 0) {
            return back()->withErrors(['lanah' => 'Minimal wajib mengisi 1 Lanah.'])->withInput();
        }

        // Konversi kembali array Lanah ke JSON untuk disimpan
        $validated['lanah'] = json_encode($lanahArray);
        $validated['status'] = 'pending';

        $registration = DB::transaction(function () use ($validated, $lanahArray) {
            $reg = TrainerRegistration::create($validated);

            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);

            $coach = Coach::create([
                'kode_pelatih' => $validated['niat_nik'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'nik' => $validated['niat_nik'],
                'email' => $validated['email'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'nomor_hp' => $validated['whatsapp'],
                'alamat' => $validated['alamat_lengkap'],
                'domisili' => $validated['domisili'],
                'pendidikan_terakhir' => '-',
                'status' => 'nonaktif',
                'user_id' => $user->id,
            ]);

            foreach ($lanahArray as $namaLanah) {
                $lanah = Lanah::firstOrCreate(
                    ['nama_lanah' => $namaLanah],
                    ['kode_lanah' => 'LNH-' . Str::upper(Str::random(5)), 'jenjang' => 'Umum', 'status' => 'aktif']
                );
                $coach->lanahs()->attach($lanah->id);
            }

            // Otomatis membuat draf SK
            Sk::create([
                'nomor_sk' => 'SK/ZHO-KATABA/' . date('Y') . '/' . Str::upper(Str::random(5)),
                'tahun' => date('Y'),
                'coach_id' => $coach->id,
                'daftar_lanah' => $lanahArray,
                'tanggal_terbit' => now(),
                'masa_berlaku_mulai' => now(),
                'masa_berlaku_selesai' => now()->addYear(),
                'status' => 'draft',
            ]);

            return $reg;
        });

        return redirect()->route('register.success')->with([
            'registration_id' => $registration->id,
            'success_email' => $validated['email']
        ]);
    }

    public function success()
    {
        $id = session('registration_id');
        if (!$id) {
            return redirect()->route('register.create');
        }

        $registration = TrainerRegistration::findOrFail($id);
        $registration->lanah_list = json_decode($registration->lanah, true) ?: [];

        return view('registration_success', compact('registration'));
    }
}
