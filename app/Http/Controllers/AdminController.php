<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendaftarans = Pendaftaran::with('calonSiswa','jurusan','berkas','nilaiSeleksi')->get();
        return view('admin.dashboard', compact('pendaftarans'));
    }
}
