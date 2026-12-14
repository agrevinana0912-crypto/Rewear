<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - ReWear</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f7ef;
            color: #344a35;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #506a43;
            padding: 30px 18px;
            color: white;
        }

        .logo {
            font-size: 27px;
            font-weight: 700;
            margin: 0 10px 5px;
        }

        .tagline {
            margin: 0 10px 55px;
            font-size: 12px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 16px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #3e5536;
        }

        .main {
            margin-left: 250px;
            padding: 40px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #858b7f;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 17px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
            background: #506a43;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #3e5536;
        }

        .btn-edit {
            background: #e7eddf;
            color: #40573b;
        }

        .btn-delete {
            background: #f9e2e2;
            color: #bd3434;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 9px;
            margin-top: 7px;
            margin-bottom: 17px;
            outline-color: #506a43;
        }

        label {
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e7eddf;
            padding: 16px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .alert {
            background: #e2f2df;
            color: #355b31;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .error {
            color: #bd3434;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .summary {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary .card {
            flex: 1;
            margin-bottom: 0;
        }

        .summary h2 {
            font-size: 30px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 180px;
            }

            .main {
                margin-left: 180px;
                padding: 20px;
            }

            .summary {
                flex-direction: column;
            }

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">ReWear ♡</div>
        <div class="tagline">Wear Again, Love Again</div>

        <a href="/dashboard">🏠 Dashboard</a>
        <a href="{{ route('kategori.index') }}"
           class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            📁 Kategori
        </a>
        <a href="/products">👕 Produk</a>
        <a href="/pesanan">🛍️ Pesanan</a>
        <a href="#">👥 Pengguna</a>
        <a href="#">📊 Laporan</a>
    </aside>

    <main class="main">
        @yield('content')
    </main>

</body>
</html>