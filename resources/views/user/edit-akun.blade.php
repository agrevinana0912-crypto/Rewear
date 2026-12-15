<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - ReWear</title>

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

        .main {
            margin-left: 260px;
            padding: 35px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 750px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce2d9;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus, textarea:focus {
            border-color: #526b43;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .cancel {
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #526b43;
            color: white;
        }

        .cancel {
            background: #e9ede7;
            color: #29372f;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 768px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; padding: 20px; }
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
            <button type="submit" style="width:100%;text-align:left;background:transparent;color:#dce5dc;padding:14px 16px;">
                ↪ Logout
            </button>
        </form>
    </div>
</div>

<div class="main">
    <h1 style="margin-bottom:10px;">Edit Profil</h1>
    <p style="color:#7b857b;margin-bottom:30px;">
        Perbarui informasi akun ReWear kamu.
    </p>

    <div class="card">
        <h2 style="margin-bottom:25px;">Informasi Pribadi</h2>

        <form action="{{ route('user.akun.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="NAMA"
                    value="{{ old('NAMA', $user->NAMA) }}" required>
                @error('NAMA')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="EMAIL"
                    value="{{ old('EMAIL', $user->EMAIL) }}" required>
                @error('EMAIL')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="NO_HP"
                    value="{{ old('NO_HP', $user->NO_HP) }}">
                @error('NO_HP')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="ALAMAT">{{ old('ALAMAT', $user->ALAMAT) }}</textarea>
                @error('ALAMAT')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('user.akun') }}" class="cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
