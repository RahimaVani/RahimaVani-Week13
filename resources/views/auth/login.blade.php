<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Poppins:wght@300;400;500&display=swap');

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #3a0f14, #6e1f2b, #4c0f18);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            /* soft texture effect */
            background-size: 200% 200%;
            animation: bgMove 6s ease infinite;
        }

        @keyframes bgMove {
            0%   {background-position: 0% 50%;}
            50%  {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .card {
            width: 92%;
            max-width: 390px;

            backdrop-filter: blur(14px);
            background: rgba(255, 245, 240, 0.13);

            padding: 45px 35px;
            border-radius: 22px;

            border: 1px solid rgba(212,185,140,0.45);
            box-shadow:
                0 15px 35px rgba(0,0,0,0.3),
                inset 0 0 20px rgba(255,255,255,0.05);

            animation: fadeUp 0.7s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(35px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            letter-spacing: 1px;
            color: #f2e6df;
            margin-bottom: 25px;
            font-weight: 500;
        }

        label {
            display: block;
            font-family: 'Poppins', sans-serif;
            color: #f8e9df;
            font-size: 14px;
            margin-bottom: 6px;
            font-weight: 400;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;

            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(212,185,140,0.55);
            color: #fffbe9;

            margin-bottom: 18px;
            transition: 0.3s ease;
        }

        input::placeholder {
            color: #ffeedecc;
        }

        input:focus {
            outline: none;
            border-color: #d4b98c;
            box-shadow: 0px 0px 10px rgba(212,185,140,0.6);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 10px;

            font-size: 16px;
            font-weight: 600;

            border-radius: 12px;
            border: none;

            background: linear-gradient(135deg, #7c1625, #4c0f18);
            color: #f9f3ef;

            cursor: pointer;
            transition: 0.3s ease;

            box-shadow:
                0 8px 18px rgba(0,0,0,0.25),
                inset 0 0 8px rgba(255,255,255,0.07);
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
            text-decoration: none;

            font-family: 'Poppins', sans-serif;
            font-size: 14px;

            color: #fbe9d9;
            transition: 0.25s ease;
        }

        .link:hover {
            color: #d4b98c;
        }

        .error {
            background: rgba(255, 180, 185, 0.2);
            border-left: 4px solid #d77a7a;
            color: #ffdddd;
            padding: 10px;
            font-size: 13px;
            margin-bottom: 15px;
            border-radius: 8px;
            text-align: center;
        }
    </style>

</head>

<body>

<div class="card">

    <div class="title">Welcome Back</div>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email">

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password">

        <button type="submit">Login</button>
    </form>

    <a href="{{ route('register') }}" class="link">
        Belum punya akun? Register
    </a>
</div>

</body>
</html>