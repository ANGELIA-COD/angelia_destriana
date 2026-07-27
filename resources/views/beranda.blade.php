@extends('layout.app')

@section('judul', 'Beranda')

@section('konten')
<!-- Hero Section -->
<div class="row align-items-center p-5 mb-4 rounded-3 shadow-lg fade-in" 
     style="background: linear-gradient(90deg, #ffecd2 0%, #fcb69f 100%);">
  <div class="col-md-6 text-center">
    <h1 class="display-5 fw-bold">Selamat Datang di Eperpus-Kabasa</h1>
    <p class="lead">Kelola buku dan anggota dengan tampilan modern dan elegan.</p>
    <a href="/buku" class="btn btn-outline-primary btn-lg me-2">📖 Data Buku</a>
    <a href="/anggota" class="btn btn-outline-success btn-lg">👥 Data Anggota</a>
  </div>
  <div class="col-md-6 text-center fade-in-delay">
    <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" 
         alt="Books" class="img-fluid" style="max-height:200px;">
  </div>
</div>

<!-- Feature Cards -->
<div class="row text-center mt-5 fade-in-delay">
  <div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">📚 Kelola Buku</h5>
        <p class="card-text">Tambah, lihat, dan atur koleksi buku dengan mudah.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">👥 Kelola Anggota</h5>
        <p class="card-text">Pantau data anggota dengan tampilan rapi dan modern.</p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <h5 class="card-title">🔍 Cari Koleksi</h5>
        <p class="card-text">Temukan buku favoritmu dengan cepat dan mudah.</p>
      </div>
    </div>
  </div>
</div>

<!-- Quote Section -->
<div class="mt-5 text-center fade-in-delay">
  <blockquote class="blockquote">
    <footer class="blockquote-footer">Anonim</footer>
  </blockquote>
</div>

<!-- Statistik dengan animasi -->
<div class="row text-center mt-5 fade-in-delay">
  <div class="col-md-6">
    <h2 id="bookCount" class="fw-bold text-primary">0</h2>
    <p>Buku tersedia</p>
  </div>
  <div class="col-md-6">
    <h2 id="memberCount" class="fw-bold text-success">0</h2>
    <p>Anggota terdaftar</p>
  </div>
</div>

<!-- Animasi interaktif -->
<style>
  .card:hover {
    transform: translateY(-5px) scale(1.02);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }

  .fade-in {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s forwards;
  }

  .fade-in-delay {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s forwards;
    animation-delay: 0.5s;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<script>
  // Fungsi animasi angka
  function animateValue(id, start, end, duration) {
    let obj = document.getElementById(id);
    let range = end - start;
    let stepTime = Math.abs(Math.floor(duration / range));
    let current = start;
    let timer = setInterval(function() {
      current++;
      obj.textContent = current + "+";
      if (current >= end) clearInterval(timer);
    }, stepTime);
  }

  // Jalankan animasi saat halaman dimuat
  animateValue("bookCount", 0, 120, 2000);
  animateValue("memberCount", 0, 50, 2000);
</script>
@endsection
