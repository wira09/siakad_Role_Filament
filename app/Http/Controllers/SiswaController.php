<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $nilais = $user->nilais()->with('mataPelajaran')->get();

        // Siapkan data untuk grafik (misal pakai Chart.js)
        $labels = $nilais->pluck('mataPelajaran.nama');
        $data = $nilais->pluck('nilai');

        return view('siswa.dashboard', compact('nilais', 'labels', 'data'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        auth()->user()->update(['name' => $request->name]);
        return back()->with('success', 'Profil diperbarui!');
    }
}
