<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - ReWear</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f5f1;
            color: #303b34;
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #29372f;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 29px;
            font-weight: bold;
            padding: 20px 0 38px;
            border-bottom: 1px solid #526157;
        }

        .brand-icon {
            font-size: 35px;
        }

        .menu {
            margin-top: 35px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 19px 20px;
            margin-bottom: 10px;
            border-radius: 14px;
            color: #f4f6f3;
            text-decoration: none;
            font-size: 16px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #4b6253;
        }

        .menu-icon {
            width: 25px;
            text-align: center;
            font-size: 20px;
        }

        .logout-form {
            margin-top: 25px;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 19px 20px;
            border: none;
            border-radius: 14px;
            background: transparent;
            color: white;
            font-size: 16px;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: #4b6253;
        }

        .main {
            margin-left: 280px;
            padding: 45px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 38px;
            gap: 20px;
        }

        .heading h1 {
            font-size: 36px;
            margin: 0 0 10px;
        }

        .heading p {
            margin: 0;
            color: #788477;
            font-size: 17px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 13px;
            font-weight: bold;
        }

        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #29372f;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            border-radius: 15px;
            background: #f0f3ef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            color: #526b5b;
        }

        .stat-label {
            color: #788477;
            margin-bottom: 7px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: bold;
        }

        .section-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 23px;
        }

        .see-all {
            color: #526b43;
            text-decoration: none;
            font-weight: bold;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            border: 1px solid #edf0eb;
            border-radius: 13px;
            overflow: hidden;
            background: white;
        }

        .product-card img {
            width: 100%;
            height: 210px;
            object-fit: contain;
            padding: 10px;
            background: #f8f9f6;
        }

        .product-info {
            padding: 16px;
        }

        .product-info h3 {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .price {
            color: #526b43;
            font-weight: bold;
            font-size: 17px;
        }

        .detail {
            color: #788477;
            font-size: 13px;
            margin-top: 8px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            background: #f8f9f6;
            border-radius: 12px;
            color: #788477;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 30px 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .heading h1 {
                font-size: 28px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .brand {
                padding: 10px 0 20px;
            }

            .menu {
                margin-top: 15px;
            }

            .menu a {
                padding: 12px;
            }

            .main {
                margin-left: 0;
                padding: 25px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <span class="brand-icon">♻</span>
        <span>ReWear</span>
    </div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}" class="active">
            <span class="menu-icon">▦</span>
            Dashboard
        </a>

        <a href="{{ route('user.katalog') }}">
            <span class="menu-icon">▣</span>
            Katalog Produk
        </a>

        <a href="{{ route('user.keranjang') }}">
            <span class="menu-icon">♧</span>
            Keranjang
        </a>

        <a href="{{ route('user.akun') }}">
            <span class="menu-icon">♙</span>
            Akun Saya
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">
                <span class="menu-icon">⇥</span>
                Logout
            </button>
        </form>
    </nav>

</aside>

<main class="main">

    <header class="topbar">

        <div class="heading">
            <h1>Dashboard User</h1>
            <p>Selamat datang kembali di ReWear!</p>
        </div>

        <div class="user-profile">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->NAMA ?? 'U', 0, 1)) }}
            </div>

            <span>{{ Auth::user()->NAMA }}</span>
        </div>

    </header>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">♧</div>
            <div>
                <div class="stat-label">Produk Tersedia</div>
                <div class="stat-number">{{ $products->count() }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">♙</div>
            <div>
                <div class="stat-label">Status Akun</div>
                <div class="stat-number" style="font-size:22px;">
                    {{ ucfirst(Auth::user()->ROLE ?? 'User') }}
                </div>
            </div>
        </div>

    </section>

    <section class="section-card">

        <div class="section-header">
            <h2>Produk Terbaru</h2>

            <a href="{{ route('user.katalog') }}" class="see-all">
                Lihat Semua →
            </a>
        </div>

        @if($products->count() > 0)

            <div class="product-grid">

                @foreach($products as $product)

                    <div class="product-card">

                        @if($product->foto)
                            <img
                                src="{{ asset('storage/' . $product->foto) }}"
                                alt="{{ $product->nama_produk }}"
                            >
                        @else
                            <img
                                src="https://placehold.co/400x300?text=ReWear"
                                alt="Foto produk"
                            >
                        @endif

                        <div class="product-info">

                            <h3>{{ $product->nama_produk }}</h3>

                            <div class="price">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </div>

                            <div class="detail">
                                Kategori: {{ $product->kategori ?? '-' }}
                            </div>

                            <div class="detail">
                                Kondisi: {{ $product->kondisi ?? '-' }}
                            </div>

                            <div class="detail">
                                Stok: {{ $product->stok }}
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada produk tersedia saat ini.
            </div>

        @endif

    </section>

</main>

</body>
</html>
