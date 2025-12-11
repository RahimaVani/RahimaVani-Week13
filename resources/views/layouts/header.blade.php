<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Rahima Vani</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f4f7f9, #e9f5f1);
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(10px);
            padding: 18px 0;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #2d4458;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            letter-spacing: 1px;
        }

        .menu {
            margin-top: 8px;
        }

        .menu a {
            color: #2d4458;
            margin: 0 22px;
            font-size: 18px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            padding-bottom: 5px;
        }

        .menu a:hover {
            color: #1b998b;
            border-bottom: 2px solid #1b998b;
        }

        /* CARD (biar semua card sama) */
        .card {
            max-width: 750px;
            margin: 60px auto;
            padding: 40px;
            background: rgba(255,255,255,0.85);
            border-radius: 20px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.12);
            backdrop-filter: blur(8px);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* PROFILE PIC */
        .profile-pic {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1b998b;
            box-shadow: 0 4px 15px rgba(27,153,139,0.3);
            transition: 0.3s;
        }

        .profile-pic:hover {
            transform: scale(1.08);
        }
    </style>
</head>

<body>

<div class="navbar">
    Portofolio Rahima Vani
    <div class="menu">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </div>
</div>