<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSiswa;
use App\Models\Pendaftaran;
use App\Models\BerkasPendaftaran;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $calonSiswa = CalonSiswa::where('user_id', $user->id)->first();
        $pendaftaran = $calonSiswa ? $calonSiswa->pendaftarans()->with('jurusan','berkas','nilaiSeleksi')->first() : null;

        return view('siswa.dashboard', compact('calonSiswa','pendaftaran'));
    }

    public function form()
    {
        return view('siswa.form');
    }

    public function simpan(Request $request)
    {
        // Simpan data pendaftaran calon siswa
    }

    public function uploadForm()
    {
        return view('siswa.upload');
    }

    public function uploadBerkas(Request $request)
    {
        // Upload berkas
    }
}
