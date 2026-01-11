<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PSB SMK Jaya')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f9d58;
            --dark: #064635;
            --accent: #f1c40f;
            --light: #f4f7f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--light);
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: var(--dark);
            padding: 16px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .brand {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-btn a,
        .nav-btn button {
            text-decoration: none;
            color: #fff;
            margin-left: 10px;
            padding: 9px 20px;
            border-radius: 30px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-login {
            border: 1.5px solid #fff;
            background: transparent;
        }

        .btn-daftar {
            background: var(--primary);
        }

        .btn-dashboard {
            background: var(--accent);
            color: var(--dark);
            font-weight: 600;
        }

        .btn-logout {
            background: #c0392b;
        }

        .nav-btn a:hover,
        .nav-btn button:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--dark));
            padding: 110px 20px;
            text-align: center;
            color: #fff;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 17px;
            opacity: 0.95;
            max-width: 600px;
            margin: auto;
        }

        /* Content */
        .content {
            padding: 70px 60px;
            min-height: 60vh;
        }

        /* Card (opsional untuk isi konten) */
        .card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: #fff;
            text-align: center;
            padding: 18px;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 25px;
                flex-direction: column;
                gap: 10px;
            }

            .content {
                padding: 40px 25px;
            }

            .hero h1 {
                font-size: 32px;
            }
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
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @else
            <a href="/login" class="btn-login">Login</a>
            <a href="/register" class="btn-daftar">Daftar</a>
        @endauth
    </div>
</div>

<!-- Hero -->
@yield('hero')

<!-- Content -->
<div class="content">
    @yield('content')
</div>

<!-- Footer -->
<footer>
    © {{ date('Y') }} Muhammad Riscky Firdaus — PSB SMK Jaya
</footer>

</body>
</html>
