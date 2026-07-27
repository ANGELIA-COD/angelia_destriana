<!DOCTYPE html>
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