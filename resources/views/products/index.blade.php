<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500;600&display=swap');

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #3a0f14, #6e1f2b, #4c0f18);
            background-size: 200% 200%;
            animation: bgMove 6s ease infinite;
            font-family: 'Poppins', sans-serif;
        }

        @keyframes bgMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255,245,240,0.08);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212,185,140,0.35);
            padding: 18px 40px;

            color: #f2e6df;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar strong {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            letter-spacing: 0.5px;
        }

        .navbar a {
            color: #f9e8da;
            margin-right: 18px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.25s ease;
        }

        .navbar a:hover {
            color: #d4b98c;
        }

        .navbar button {
            background: none;
            border: none;
            color: #f9e8da;
            cursor: pointer;
            font-weight: bold;
            transition: 0.25s ease;
        }

        .navbar button:hover {
            color: #d4b98c;
            transform: translateY(-2px);
        }

        /* CONTAINER */
        .container {
            width: 90%;
            max-width: 1150px;
            margin: 45px auto;

            background: rgba(255,245,240,0.12);
            backdrop-filter: blur(18px);
            padding: 35px;
            border-radius: 18px;

            border: 1px solid rgba(212,185,140,0.35);
            box-shadow:
                0 12px 35px rgba(0,0,0,0.25),
                inset 0 0 25px rgba(255,255,255,0.05);
        }

        h2 {
            color: #fbeee6;
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
            font-size: 28px;
        }

        /* BUTTON TAMBAH */
        .add-btn {
            background: linear-gradient(135deg, #7c1625, #4c0f18);
            color: #f9f3ef;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }

        .add-btn:hover {
            background: linear-gradient(135deg, #5c0d17, #330a10);
            transform: translateY(-3px);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;

            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            overflow: hidden;
            color: #f8e9dd;
        }

        th {
            background: rgba(212,185,140,0.12);
            padding: 14px;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        td {
            padding: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        tr:hover {
            background: rgba(255,255,255,0.08);
            transition: 0.25s ease;
        }

        /* EDIT & DELETE */
        td a {
            color: #d4b98c;
            text-decoration: none;
            font-weight: 600;
            margin-right: 10px;
            transition: 0.2s ease;
        }

        td a:hover {
            text-decoration: underline;
        }

        td button {
            background: #af2e2e;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            color: #fff1ee;
            cursor: pointer;
            font-weight: bold;
            transition: 0.25s ease;
        }

        td button:hover {
            background: #8e1f1f;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<div class="navbar">
    <strong>Dashboard Produk</strong>

    <div>
        <a href="{{ route('products.index') }}">Home</a>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button>Logout</button>
        </form>
    </div>
</div>

<div class="container">
    <h2>📦 Daftar Produk</h2>

    <a href="{{ route('products.create') }}" class="add-btn">+ Tambah Produk</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Toko</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price,0,',','.') }}</td>
            <td>{{ $p->description }}</td>
            <td>{{ $p->toko->nama_toko ?? '-' }}</td>
            <td>{{ $p->stok->jumlah ?? 0 }}</td>
            <td>
                <a href="{{ route('products.edit', $p->id) }}">Edit</a>

                <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>