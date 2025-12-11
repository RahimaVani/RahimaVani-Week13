@include('layouts.header')

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }
        
        .navbar {
            width: 100%;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 999;
        }

        .logo {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(120deg, #5e5df0, #9a8cff);
            -webkit-background-clip: text;
            color: transparent;
        }

        .menu a {
            margin: 0 18px;
            text-decoration: none;
            font-size: 17px;
            font-weight: 500;
            color: #333;
            transition: 0.3s ease;
        }

        .menu a:hover {
            color: #5e5df0;
            transform: translateY(-2px);
        }

        /* Spacer agar konten tidak nabrak navbar */
        .nav-space {
            height: 20px;
        }
    </style>

<div class="card">
    <img src="{{ asset('images/Pani.jpeg') }}" class="profile-pic">

    <h2>Welcome to My Portofolio!</h2>

    <p>
        Halo! Aku <b>Rahima Vani</b>, mahasiswa Teknologi Informasi yang suka desain,
        website, dan hal-hal kreatif.
    </p>
</div>

@include('layouts.footer')