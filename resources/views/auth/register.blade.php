<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap');

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #3a0f14, #6e1f2b, #4c0f18);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            background-size: 200% 200%;
            animation: bgMove 6s ease infinite;
        }

        @keyframes bgMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .card {
            width: 92%;
            max-width: 400px;

            backdrop-filter: blur(14px);
            background: rgba(255,245,240,0.13);

            padding: 45px 35px;
            border-radius: 22px;

            border: 1px solid rgba(212,185,140,0.45);
            box-shadow:
                0 15px 35px rgba(0,0,0,0.3),
                inset 0 0 20px rgba(255,255,255,0.05);
        }

        .title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #f2e6df;
            margin-bottom: 25px;
            font-weight: 500;
        }

        label {
            display: block;
            font-family: 'Poppins', sans-serif;
            color: #fbece2;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;

            border-radius: 12px;
            border: 1px solid rgba(212,185,140,0.55);
            background: rgba(255,255,255,0.15);
            color: #fffbe9;

            margin-bottom: 16px;
            transition: 0.3s ease;
        }

        input::placeholder {
            color: #fdeee0cc;
        }

        input:focus {
            outline: none;
            border-color: #d4b98c;
            box-shadow: 0 0 10px rgba(212,185,140,0.6);
        }

        button {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: none;

            background: linear-gradient(135deg, #7c1625, #4c0f18);
            color: #f9f3ef;

            font-size: 16px;
            font-weight: 600;
            cursor: pointer;

            box-shadow:
                0 8px 18px rgba(0,0,0,0.25),
                inset 0 0 8px rgba(255,255,255,0.07);
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #5c0d17, #3a0b12);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.35);
        }

        .link {
            text-align: center;
            margin-top: 18px;
            display: block;

            font-family: 'Poppins', sans-serif;
            color: #fbe9d9;
            font-size: 14px;

            text-decoration: none;
            transition: 0.25s ease;
        }

        .link:hover {
            color: #d4b98c;
        }

        .error {
            background: rgba(255,180,185,0.2);
            border-left: 4px solid #d77a7a;
            color: #ffecec;

            padding: 10px;
            font-size: 13px;
            border-radius: 8px;
            margin-top: -5px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <div class="title">Create Account</div>

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" placeholder="Nama lengkap">
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" placeholder="Email">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password" placeholder="Password">
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi password">

        <button type="submit">Daftar</button>
    </form>

    <a href="{{ route('login') }}" class="link">Sudah punya akun? Login</a>
</div>

</body>
</html>