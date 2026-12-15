<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - ReWear</title>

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

        .cart-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .cart-header {
            margin-bottom: 25px;
        }

        .cart-header h2 {
            margin: 0 0 8px;
            font-size: 23px;
        }

        .cart-header p {
            margin: 0;
            color: #788477;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 22px;
            align-items: center;
            padding: 22px 0;
            border-bottom: 1px solid #edf0eb;
        }

        .cart-image {
            width: 120px;
            height: 120px;
            object-fit: contain;
            padding: 8px;
            background: #f8f9f6;
            border-radius: 10px;
        }

        .item-info h3 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .item-detail {
            color: #788477;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .item-price {
            color: #526b43;
            font-size: 17px;
            font-weight: bold;
            margin-top: 10px;
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-input {
            width: 65px;
            padding: 9px;
            border: 1px solid #dce3d9;
            border-radius: 7px;
            text-align: center;
        }

        .update-button,
        .delete-button {
            border: none;
            border-radius: 7px;
            padding: 9px 13px;
            cursor: pointer;
            font-size: 13px;
        }

        .update-button {
            background: #526b43;
            color: white;
        }

        .delete-button {
            background: #f2e8e5;
            color: #874b3d;
        }

        .summary {
            margin-top: 25px;
            padding: 22px;
            background: #f8f9f6;
            border-radius: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .summary-total {
            border-top: 1px solid #dce3d9;
            padding-top: 17px;
            font-size: 20px;
            font-weight: bold;
        }

        .continue-button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #526b43;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .continue-button:hover,
        .update-button:hover {
            background: #344b3b;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
            background: #f8f9f6;
            border-radius: 12px;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty p {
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

            .cart-item {
                grid-template-columns: 90px 1fr;
            }

            .cart-image {
                width: 90px;
                height: 100px;
            }

            .item-actions {
                grid-column: 2;
                align-items: flex-start;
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

            .cart-card {
                padding: 18px;
            }

            .cart-item {
                grid-template-columns: 75px 1fr;
                gap: 12px;
            }

            .cart-image {
                width: 75px;
                height: 85px;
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

        <a href="{{ route('user.katalog') }}">
            <span class="menu-icon">▣</span>
            Katalog Produk
        </a>

        <a href="{{ route('user.keranjang') }}" class="active">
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
            <h1>Keranjang Saya</h1>
            <p>Periksa kembali produk pilihanmu sebelum melanjutkan.</p>
        </div>

        <div class="user-profile">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->NAMA ?? 'U', 0, 1)) }}
            </div>
            <span>{{ Auth::user()->NAMA }}</span>
        </div>
    </header>

    <section class="cart-card">

        <div class="cart-header">
            <h2>Produk di Keranjang</h2>
            <p>Daftar produk yang ingin kamu beli.</p>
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

        @if($cart->items->count() > 0)

            @php
                $total = 0;
            @endphp

            @foreach($cart->items as $item)

                @if($item->product)

                    @php
                        $subtotal = $item->product->harga * $item->quantity;
                        $total += $subtotal;
                    @endphp

                    <div class="cart-item">

                        @if($item->product->foto)
                            <img
                                class="cart-image"
                                src="{{ asset('storage/' . $item->product->foto) }}"
                                alt="{{ $item->product->nama_produk }}"
                            >
                        @else
                            <img
                                class="cart-image"
                                src="https://placehold.co/300x300?text=ReWear"
                                alt="Foto produk"
                            >
                        @endif

                        <div class="item-info">
                            <h3>{{ $item->product->nama_produk }}</h3>

                            <div class="item-detail">
                                Kategori: {{ $item->product->kategori ?? '-' }}
                            </div>

                            <div class="item-detail">
                                Kondisi: {{ $item->product->kondisi ?? '-' }}
                            </div>

                            <div class="item-detail">
                                Harga satuan:
                                Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                            </div>

                            <div class="item-price">
                                Subtotal:
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="item-actions">

                            <form
                                action="{{ route('user.keranjang.update', $item->id) }}"
                                method="POST"
                                class="quantity-form"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="number"
                                    name="quantity"
                                    class="quantity-input"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ $item->product->stok }}"
                                    required
                                >

                                <button type="submit" class="update-button">
                                    Update
                                </button>
                            </form>

                            <form
                                action="{{ route('user.keranjang.destroy', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Hapus Produk
                                </button>
                            </form>

                        </div>

                    </div>

                @endif

            @endforeach

            <div class="summary">

                <div class="summary-row">
                    <span>Total Produk</span>
                    <strong>{{ $cart->items->count() }} item</strong>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Belanja</span>
                    <span>
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

            </div>

            <a href="{{ route('user.katalog') }}" class="continue-button">
                ← Lanjut Belanja
            </a>

        @else

            <div class="empty">
                <div class="empty-icon">♧</div>
                <h3>Keranjang Masih Kosong</h3>
                <p>
                    Kamu belum menambahkan produk ke keranjang.
                    Yuk, temukan produk favoritmu!
                </p>

                <a href="{{ route('user.katalog') }}" class="continue-button">
                    Lihat Katalog Produk
                </a>
            </div>

        @endif

    </section>

</main>

</body>
</html>
