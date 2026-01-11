@extends('layouts.app')

@section('title', 'Landing Page PSB SMK Jaya')

@section('content')
<!-- Hero Section -->
<section class="hero text-center">
    <div class="container">
        <h1>Penerimaan Siswa Baru</h1>
        <h4 class="mt-2">SMK Jaya Tahun Ajaran 2026</h4>
        <p class="mt-3">
            Daftar sekolah secara online dengan mudah, cepat, dan transparan
        </p>
        <div class="mt-4">
            <a href="/register" class="btn btn-light btn-lg me-2">Daftar Sekarang</a>
            <a href="/login" class="btn btn-outline-light btn-lg">Login</a>
        </div>
    </div>
</section>

<!-- Fitur PSB -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm p-3">
                    <div class="card-body">
                        <h5 class="card-title">Form Pendaftaran</h5>
                        <p class="card-text">Isi data calon siswa lengkap untuk proses seleksi.</p>
                        <a href="/form-pendaftaran" class="btn btn-primary btn-sm">Daftar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm p-3">
                    <div class="card-body">
                        <h5 class="card-title">Upload Berkas</h5>
                        <p class="card-text">Upload dokumen dan file yang diperlukan untuk pendaftaran.</p>
                        <a href="/upload-berkas" class="btn btn-primary btn-sm">Upload</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card shadow-sm p-3">
                    <div class="card-body">
                        <h5 class="card-title">Cek Status</h5>
                        <p class="card-text">Lihat status pendaftaran, verifikasi berkas, dan nilai seleksi.</p>
                        <a href="/dashboard-siswa" class="btn btn-primary btn-sm">Cek Status</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
