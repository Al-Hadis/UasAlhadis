@extends('layouts.app')

@section('content')
<h3>Dashboard Admin PSB</h3>

<table class="table table-bordered table-striped mt-3">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Calon Siswa</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $d)
    <tr>
      <td>{{ $d->id }}</td>
      <td>{{ $d->calon_siswa_id }}</td>
      <td>
        <span class="badge bg-warning">{{ $d->status }}</span>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
