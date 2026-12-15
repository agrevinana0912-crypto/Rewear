<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - ReWear</title>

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
            top: 0;
            left: 0;
            background: #29372f;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            display: flex;
            justify-content: center;
            align-items: center;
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

        .menu a,
        .logout-button {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 19px 20px;
            margin-bottom: 10px;
            border-radius: 14px;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .menu a:hover,
        .menu a.active,
        .logout-button:hover {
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
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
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
            margin-bottom: 35px;
            gap: 20px;
        }

        .heading h1 {
            font-size: 36px;
            margin: 0 0 10px;
        }

        .heading p {
            color: #788477;
            margin: 0;
            font-size: 16px;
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

        .catalog-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .catalog-header {
            margin-bottom: 25px;
        }

        .catalog-header h2 {
            margin: 0 0 8px;
            font-size: 23px;
        }

        .catalog-header p {
            margin: 0;
            color: #788477;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 22px;
        }

        .product-card {
            background: white;
            border: 1px solid #edf0eb;
            border-radius: 13px;
            overflow: hidden;
        }

        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            padding: 10px;
            background: #f8f9f6;
        }

        .product-info {
            padding: 17px;
        }

        .product-info h3 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .price {
            color: #526b43;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .detail {
            color: #788477;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .add-button {
            width: 100%;
            margin-top: 13px;
            padding: 11px;
            border: none;
            border-radius: 7px;
            background: #526b43;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .add-button:hover {
            background: #344b3b;
        }

        .empty {
            padding: 35px;
            text-align: center;
            background: #f8f9f6;
            border-radius: 12px;
            color: #788477;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            background: #e5ece3;
            color: #344b3b;
        }

        .alert.error {
            background: #f5e9e5;
            color: #874b3d;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 30px 20px;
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

            .menu a,
            .logout-button {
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

            .catalog-card {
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
        <a href="{{ route('dashboard') }}">
            <span class="menu-icon">▦</span>
            Dashboard
        </a>

        <a href="{{ route('user.katalog') }}" class="active">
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
            <h1>Katalog Produk</h1>
            <p>Temukan produk preloved favoritmu di ReWear!</p>
        </div>

        <div class="user-profile">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->NAMA ?? 'U', 0, 1)) }}
            </div>
            <span>{{ Auth::user()->NAMA }}</span>
        </div>
    </header>

    <section class="catalog-card">

        <div class="catalog-header">
            <h2>Semua Produk</h2>
            <p>Pilihan pakaian, tas, dan sepatu preloved berkualitas.</p>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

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
                                Ukuran: {{ $product->ukuran ?? '-' }}
                            </div>

                            <div class="detail">
                                Stok: {{ $product->stok }}
                            </div>

                            <form action="{{ route('user.keranjang.store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">

                                <button type="submit" class="add-button">
                                    + Tambah ke Keranjang
                                </button>
                            </form>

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
