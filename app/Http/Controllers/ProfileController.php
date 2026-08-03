<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Coach;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = auth()->user();
        $coach = $user->coach;
        $tingkatans = ['Fuen', 'Loin houkun', 'Kotlu', 'Tureiyt', 'Konlut', 'Fuenloin', 'Tawgi kotlu', 'Fun tureiyt', 'Konlut fuen konlut', 'Fun fuen fun', 'Tughi onlu tughi'];
        $pendidikans = ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'];
        
        return view('profile.settings', compact('user', 'coach', 'tingkatans', 'pendidikans'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id . ($user->coach ? '|unique:coaches,email,' . $user->coach->id : ''),
            'nomor_hp' => 'nullable|string|max:50',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'domisili' => 'nullable|string|max:255',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'tingkatan' => 'nullable|string|max:100',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $coachData = [
            'nama_lengkap' => $validated['name'],
            'email' => $validated['email'],
            'nomor_hp' => $validated['nomor_hp'] ?? null,
            'tempat_lahir' => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'domisili' => $validated['domisili'] ?? null,
            'pendidikan_terakhir' => $validated['pendidikan_terakhir'] ?? null,
            'tingkatan' => $validated['tingkatan'] ?? null,
        ];

        if ($user->coach) {
            $user->coach->update($coachData);
        } elseif ($user->role === 'pelatih') {
            $lastId = Coach::max('id') + 1;
            $coachData['user_id'] = $user->id;
            $coachData['kode_pelatih'] = 'PLT-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
            $coachData['status'] = 'aktif';
            Coach::create($coachData);
        }

        return redirect()->route('profile.settings')->with('success', 'Detail profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.settings')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
