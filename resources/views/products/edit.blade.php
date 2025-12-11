<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500;600&display=swap');

        body {
            margin:0;
            padding:0;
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
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.25s ease;
        }

        .navbar a:hover {
            color: #d4b98c;
        }

        /* CONTAINER */
        .container {
            width: 90%;
            max-width: 650px;
            margin: 50px auto;
            padding: 35px;
            border-radius: 18px;

            background: rgba(255,245,240,0.12);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(212,185,140,0.35);
            box-shadow: 0 12px 35px rgba(0,0,0,0.25), inset 0 0 25px rgba(255,255,255,0.05);

            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }

        h2 {
            color: #fbeee6;
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
        }

        /* FORM */
        label {
            font-weight: 600;
            color: #fbeee6;
            display: block;
            margin-bottom: 5px;
            margin-top: 12px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            color: #fbeee6;
            font-size: 15px;
            margin-bottom: 20px;
            backdrop-filter: blur(6px);
            transition: 0.25s ease;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #d4b98c;
            box-shadow: 0 0 6px rgba(212,185,140,0.4);
            outline: none;
        }

        input::placeholder,
        textarea::placeholder {
            color: #f2d8b3;
        }

        /* BUTTON */
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #7c1625, #4c0f18);
            color: #f9f3ef;
            border: none;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #5c0d17, #330a10);
            transform: translateY(-2px);
        }

        /* BACK BUTTON */
        .back-btn {
            display: block;
            margin-top: 18px;
            text-align: center;
            text-decoration: none;
            color: #d4b98c;
            font-weight: 600;
            font-size: 15px;
            transition: 0.25s ease;
        }

        .back-btn:hover {
            color: #fbeee6;
            text-decoration: underline;
        }

        /* ERROR */
        .error {
            color: #ff6b6b;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <strong>Edit Produk</strong>
    <div>
        <a href="{{ route('products.index') }}">Kembali</a>
        <a href="{{ route('logout') }}">Logout</a>
    </div>
</div>

<div class="container">
    <h2>✏️ Edit Produk</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Nama Produk" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Harga Produk</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" placeholder="Harga Produk" required>
        @error('price') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi</label>
        <textarea name="description" rows="4" placeholder="Deskripsi Produk" required>{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror

        <label>Toko</label>
        <select name="toko_id" required>
            <option value="">-- Pilih Toko --</option>
            @foreach($tokos as $t)
                <option value="{{ $t->id }}" {{ old('toko_id', $product->toko_id)==$t->id ? 'selected' : '' }}>
                    {{ $t->nama }}
                </option>
            @endforeach
        </select>
        @error('toko_id') <div class="error">{{ $message }}</div> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $product->stok->jumlah ?? 0) }}" min="0" placeholder="Jumlah Stok" required>
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Update Produk</button>
    </form>

    <a href="{{ route('products.index') }}" class="back-btn">← Kembali ke Daftar Produk</a>
</div>

</body>
</html>