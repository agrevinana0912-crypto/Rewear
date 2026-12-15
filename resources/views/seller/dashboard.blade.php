
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Seller - ReWear</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #F4F6F3;
            color: #2C352D;
        }

        .seller-dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .seller-sidebar {
            width: 20%;
            min-width: 190px;
            max-width: 250px;
            flex-shrink: 0;
            background: #2C352D;
            color: white;
            padding: 30px 14px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 25px;
            font-weight: 700;
            padding: 10px 0 30px;
        }

        .sidebar-brand i {
            font-size: 30px;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,.25);
            margin: 0 10px 28px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 16px;
            border-radius: 12px;
            color: #F4F6F3;
            text-decoration: none;
            transition: .2s;
        }

        .menu-item i {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #4A5D4E;
            color: white;
        }

        /* KONTEN DASHBOARD */
        .seller-main {
            flex: 1;
            min-width: 0;
            padding: 35px 28px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
        }

        .dashboard-header p {
            margin: 6px 0 0;
            color: #667269;
        }

        .seller-account {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .seller-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #2C352D;
            color: white;
        }

        /* STATISTIK */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e6eae6;
            border-radius: 14px;
            padding: 22px 16px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(44,53,45,.04);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #F0F3EF;
            color: #4A5D4E;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .stat-card p {
            color: #667269;
            font-size: 14px;
            margin: 0 0 5px;
        }

        .stat-card h2 {
            font-size: 27px;
            font-weight: 700;
            margin: 0;
        }

        /* PANEL */
        .dashboard-panel {
            background: white;
            border: 1px solid #e6eae6;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(44,53,45,.04);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-heading h2 {
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .panel-heading h2 i {
            color: #4A5D4E;
            margin-right: 8px;
        }

        .panel-heading a {
            color: #4A5D4E;
            text-decoration: none;
            white-space: nowrap;
        }

        /* GRAFIK */
        .chart-placeholder {
            min-height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #8F9E8B;
            background: #F8F9F7;
            border-radius: 12px;
            text-align: center;
            padding: 20px;
        }

        .chart-placeholder i {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .chart-placeholder p {
            margin: 0;
            color: #667269;
        }

        /* PRODUK DAN PESANAN */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .bottom-grid .dashboard-panel {
            margin-bottom: 0;
        }

        .product-row,
        .order-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0ed;
        }

        .product-row:last-child,
        .order-row:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            background: #F0F3EF;
            border-radius: 10px;
            display: grid;
            place-items: center;
            overflow: hidden;
            color: #4A5D4E;
            font-size: 23px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info h3,
        .order-row h3 {
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 5px;
        }

        .product-info p,
        .order-row p {
            font-size: 13px;
            color: #667269;
            margin: 0;
        }

        .order-row {
            justify-content: space-between;
        }

        .order-status {
            background: #E8EEE7;
            color: #2C352D;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .empty-message {
            text-align: center;
            color: #89938B;
            padding: 25px 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 750px) {
            .seller-dashboard {
                flex-direction: column;
            }

            .seller-sidebar {
                width: 100%;
                max-width: none;
                min-width: 0;
                padding: 15px;
            }

            .sidebar-brand {
                justify-content: flex-start;
                padding: 5px 10px 15px;
            }

            .sidebar-divider {
                margin-bottom: 12px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .menu-item {
                padding: 10px;
                font-size: 13px;
            }

            .seller-main {
                padding: 24px 16px;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header h1 {
                font-size: 25px;
            }

            .seller-account {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="seller-dashboard">

    <!-- SIDEBAR -->
    <aside class="seller-sidebar">

        <div class="sidebar-brand">
            <i class="fas fa-tshirt"></i>
            <span>ReWear</span>
        </div>

        <div class="sidebar-divider"></div>

        <nav class="sidebar-menu">

            <a href="{{ route('seller.dashboard') }}" class="menu-item active">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('products.index') }}" class="menu-item">
                <i class="fas fa-box"></i>
                <span>Produk Saya</span>
            </a>

            <a href="{{ route('seller.orders') }}" class="menu-item">
                <i class="fas fa-shopping-bag"></i>
                <span>Kelola Pesanan</span>
            </a>

            <a href="{{ url('/kategori') }}" class="menu-item">
                <i class="fas fa-tags"></i>
                <span>Kategori</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-bell"></i>
                <span>Notifikasi</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </a>

        </nav>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="seller-main">

        <div class="dashboard-header">
            <div>
                <h1>Dashboard Seller</h1>
                <p>Selamat datang kembali di ReWear!</p>
            </div>

            <div class="seller-account">
                <div class="seller-avatar">S</div>
                <span>Seller</span>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>

        <!-- STATISTIK -->
        <section class="stat-grid">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div>
                    <p>Total Produk</p>
                    <h2>{{ $totalProduk }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <div>
                    <p>Total Stok</p>
                    <h2>{{ $totalStok }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <p>Total Pesanan</p>
                    <h2>{{ $totalPesanan }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p>Pesanan Diproses</p>
                    <h2>{{ $pesananDiproses }}</h2>
                </div>
            </div>

        </section>

        <!-- GRAFIK PENJUALAN -->
        <section class="dashboard-panel">

            <div class="panel-heading">
                <h2>
                    <i class="fas fa-chart-bar"></i>
                    Grafik Penjualan
                </h2>
            </div>

            <div class="chart-placeholder">
                <i class="fas fa-chart-line"></i>
                <p>Grafik penjualan akan ditampilkan setelah data tersedia.</p>
            </div>

        </section>

        <!-- PRODUK DAN PESANAN -->
        <section class="bottom-grid">

            <div class="dashboard-panel">

                <div class="panel-heading">
                    <h2>
                        <i class="fas fa-box"></i>
                        Produk Terbaru
                    </h2>

                    <a href="{{ route('products.index') }}">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                @forelse($produkTerbaru as $produk)

                    <div class="product-row">

                        <div class="product-image">
                            @if(!empty($produk->foto))
                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                     alt="{{ $produk->nama_produk }}">
                            @else
                                <i class="fas fa-tshirt"></i>
                            @endif
                        </div>

                        <div class="product-info">
                            <h3>{{ $produk->nama_produk }}</h3>
                            <p>
                                Stok: {{ $produk->stok }}
                                • Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                @empty
                    <p class="empty-message">
                        Belum ada produk yang ditambahkan.
                    </p>
                @endforelse

            </div>

            <div class="dashboard-panel">

                <div class="panel-heading">
                    <h2>
                        <i class="fas fa-shopping-bag"></i>
                        Pesanan Terbaru
                    </h2>

                    <a href="{{ route('seller.orders') }}">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                @forelse($pesananTerbaru as $pesanan)

                    <div class="order-row">

                        <div>
                            <h3>#{{ $pesanan->ID_PESANAN }}</h3>
                            <p>
                                {{ $pesanan->userRewear->NAMA ?? 'Pembeli' }}
                            </p>
                        </div>

                        <span class="order-status">
                            {{ $pesanan->STATUS }}
                        </span>

                    </div>

                @empty
                    <p class="empty-message">
                        Belum ada pesanan masuk.
                    </p>
                @endforelse

            </div>

        </section>

    </main>

</div>

</body>
</html>
