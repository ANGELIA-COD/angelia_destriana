@extends('layout.app')

@section('judul', 'Data Anggota')

@section('konten')
<h2 class="mb-4 text-success fw-bold">👥 Daftar Anggota</h2>
<div class="table-responsive">
  <table class="table table-striped table-hover shadow-sm">
    <thead class="table-dark text-white">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Alamat</th>
      </tr>
    </thead>
    <tbody>
      @php $no = 1; @endphp
      @foreach($anggota as $item)
      <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->email }}</td>
        <td>{{ $item->alamat }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
