@extends('layouts.app')

@section('content')
<div class="card shadow">
  <div class="card-header bg-primary text-white">
    Form Pendaftaran
  </div>

  <div class="card-body">
    <form method="POST" action="/form-pendaftaran">
      @csrf

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>NISN</label>
          <input name="nisn" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
          <label>Nama Lengkap</label>
          <input name="nama" class="form-control">
        </div>
      </div>

      <div class="mb-3">
        <label>Asal Sekolah</label>
        <input name="asal" class="form-control">
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label>Jurusan</label>
        <select name="jurusan" class="form-select">
          <option value="1">RPL</option>
          <option value="2">TKJ</option>
        </select>
      </div>

      <button class="btn btn-success">Simpan Pendaftaran</button>
    </form>
  </div>
</div>
@endsection
