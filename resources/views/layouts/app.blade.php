<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PSB SMK Jaya')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: #064635;
            padding: 15px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1,
        .navbar a.brand {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            text-decoration: none;
        }

        .nav-btn a,
        .nav-btn button {
            text-decoration: none;
            color: #fff;
            margin-left: 15px;
            padding: 8px 18px;
            border-radius: 30px;
            transition: 0.3s;
            font-size: 14px;
            border: none;
            cursor: pointer;
            background: transparent;
        }

        .btn-login {
            border: 1px solid #fff;
        }

        .btn-daftar {
            background: #0f9d58;
        }

        .btn-dashboard {
            background: #f1c40f;
            color: #064635;
        }

        .btn-logout {
            background: #c0392b;
        }

        .nav-btn a:hover,
        .nav-btn button:hover {
            opacity: 0.85;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #0f9d58, #064635);
            padding: 100px 20px;
            text-align: center;
            color: #fff;
        }

        .hero h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero h3 {
            font-size: 20px;
            font-weight: 400;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 35px;
        }

        .hero-btn a {
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 600;
            margin: 0 8px;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-primary {
            background: #f1c40f;
            color: #064635;
        }

        .btn-secondary {
            border: 2px solid #fff;
            color: #fff;
        }

        .hero-btn a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        /* Features */
        .features {
            padding: 80px 60px;
            text-align: center;
        }

        .features h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .features p {
            color: #777;
            margin-bottom: 50px;
        }

        .feature-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 35px 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 60px;
            margin-bottom: 20px;
        }

        .card h4 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .card p {
            font-size: 14px;
            color: #666;
        }

        footer {
            background: #064635;
            color: #fff;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="/" class="brand">PSB SMK Jaya</a>

    <div class="nav-btn">
        @auth
            @php $user = auth()->user(); @endphp

            @if($user->role === 'siswa')
                <a href="/dashboard-siswa" class="btn-dashboard">Dashboard</a>
            @elseif($user->role === 'admin')
                <a href="/dashboard-admin" class="btn-dashboard">Admin</a>
            @endif

            <form method="POST" action="{{ url('/logout') }}" style="display:inline;">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        @else
            <a href="/login" class="btn-login">Login</a>
            <a href="/register" class="btn-daftar">Daftar</a>
        @endauth
    </div>
</div>

@yield('content')

<footer>
    © {{ date('Y') }} Al-Hadis
</footer>

</body>
</html>
