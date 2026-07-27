# Layout Website Perpustakaan Laravel Blade

## 1. Buat File Layout

Lokasi:

```text
resources/views/layouts/app.blade.php
```

Isi file:

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f6f9;
        }

        /* HEADER */
        header {
            background: #1e3a5f;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 28px;
        }

        /* CONTAINER */
        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #243b55;
            padding-top: 20px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .sidebar ul li:hover {
            background: #1abc9c;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;
        }

        .welcome {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .welcome h2 {
            font-size: 35px;
            margin-bottom: 15px;
            color: #243b55;
        }

        .welcome p {
            color: #666;
            font-size: 18px;
        }

        /* CARD */
        .cards {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            font-size: 22px;
            color: #243b55;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 30px;
            color: #1abc9c;
            font-weight: bold;
        }

        /* FOOTER */
        footer {
            background: #1e3a5f;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>

<header>
    <h1>📚 Perpustakaan Digital</h1>
    <p>Dashboard Admin</p>
</header>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <ul>
            <li><a href="#">🏠 Dashboard</a></li>
            <li><a href="#">📖 Data Buku</a></li>
            <li><a href="#">👤 Data Anggota</a></li>
            <li><a href="#">📝 Peminjaman</a></li>
            <li><a href="#">📦 Pengembalian</a></li>
            <li><a href="#">⚙ Pengaturan</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>

<footer>
    <p>© 2026 Perpustakaan Digital</p>
</footer>

</body>
</html>
```

---

# 2. Buat Halaman Home

Lokasi:

```text
resources/views/home.blade.php
```

Isi file:

```php
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="welcome">
    <h2>Selamat Datang di Beranda</h2>
    <p>Sistem Informasi Perpustakaan Digital</p>
</div>

<div class="cards">

    <div class="card">
        <h3>Total Buku</h3>
        <p>120</p>
    </div>

    <div class="card">
        <h3>Total Anggota</h3>
        <p>75</p>
    </div>

    <div class="card">
        <h3>Peminjaman</h3>
        <p>40</p>
    </div>

    <div class="card">
        <h3>Pengembalian</h3>
        <p>35</p>
    </div>

</div>

@endsection
