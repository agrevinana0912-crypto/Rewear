<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - ReWear</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5f1;
            color: #29372f;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #29372f;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .menu a {
            display: block;
            color: #dce5dc;
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 10px;
        }

        .menu a:hover,
        .menu a.active {
            background: #526b43;
            color: white;
        }

        .logout-button {
            width: 100%;
            text-align: left;
            background: transparent;
            color: #dce5dc;
            padding: 14px 16px;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 27px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 850px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            background: #526b43;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 30px;
            font-weight: bold;
        }

        .profile-top h2 {
            margin-bottom: 7px;
        }

        .role {
            color: #718071;
            font-size: 14px;
        }

        .info-row {
            padding: 18px 0;
            border-top: 1px solid #edf0eb;
        }

        .info-label {
            color: #788278;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
        }

        .edit-button {
            display: inline-block;
            background: #526b43;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 25px;
        }

        .edit-button:hover {
            background: #405638;
        }

        .success {
            background: #e5efe2;
            color: #405638;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">♻ ReWear</div>

    <div class="menu">
        <a href="{{ route('dashboard') }}">▦ Dashboard</a>
        <a href="{{ route('user.katalog') }}">▣ Katalog Produk</a>
        <a href="{{ route('user.keranjang') }}">🛒 Keranjang</a>
        <a href="{{ route('user.akun') }}" class="active">♙ Akun Saya</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">↪ Logout</button>
        </form>
    </div>
</div>

<div class="main">

    <div class="header">
        <div>
            <h1>Akun Saya</h1>
            <p style="color:#7b857b;margin-top:8px;">
                Informasi akun pengguna ReWear.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-top">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->NAMA, 0, 1)) }}
            </div>

            <div>
                <h2>{{ Auth::user()->NAMA }}</h2>
                <p class="role">{{ ucfirst(Auth::user()->ROLE) }}</p>
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Nama Lengkap</div>
            <div class="info-value">{{ Auth::user()->NAMA }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">Email</div>
            <div class="info-value">{{ Auth::user()->EMAIL }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">Nomor Telepon</div>
            <div class="info-value">
                {{ Auth::user()->NO_HP ?: '-' }}
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Alamat</div>
            <div class="info-value">
                {{ Auth::user()->ALAMAT ?: '-' }}
            </div>
        </div>

        <div class="info-row">
            <div class="info-label">Role Akun</div>
            <div class="info-value">
                {{ ucfirst(Auth::user()->ROLE) }}
            </div>
        </div>

        <a href="{{ route('user.akun.edit') }}" class="edit-button">
            ✎ Edit Profil
        </a>

    </div>

</div>

</body>
</html>
