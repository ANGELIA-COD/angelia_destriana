@extends('layout.app')

@section('judul', 'Data Buku')

@section('konten')
<h2 class="mb-4 text-primary fw-bold">📖 Koleksi Buku</h2>
<div class="row">
  @foreach($buku as $item)
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm h-100 book-card">
      <div class="card-body">
        <h5 class="card-title">{{ $item->judul }}</h5>
        <p class="card-text">
          ✍️ <strong>{{ $item->penulis }}</strong><br>
          📅 Tahun: {{ $item->tahun }}<br>
          📦 Stok: 
          <span class="badge bg-{{ $item->stok > 0 ? 'success' : 'danger' }}">
            {{ $item->stok }}
          </span>
        </p>
      </div>
    </div>
  </div>
  @endforeach
</div>

<!-- CSS tambahan -->
<style>
  .book-card:hover {
    transform: translateY(-5px) scale(1.02);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }
</style>
@endsection
