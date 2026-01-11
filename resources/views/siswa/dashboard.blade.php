@extends('layouts.app')

@section('content')
<h3>Dashboard Calon Siswa</h3>

<div class="row mt-4">
  <div class="col-md-4">
    <div class="card text-white bg-info shadow">
      <div class="card-body">
        <h5>Isi Formulir</h5>
        <a href="/form-pendaftaran" class="btn btn-light btn-sm">Isi</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-white bg-warning shadow">
      <div class="card-body">
        <h5>Status Pendaftaran</h5>
        <p>Menunggu Verifikasi</p>
      </div>
    </div>
  </div>
</div>
@endsection
