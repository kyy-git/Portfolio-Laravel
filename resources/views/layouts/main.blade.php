<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rizky Dharma Setia - Portfolio')</title>
    {{-- Memanggil CSS dari folder public/css/ --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
   
</head>
<body>
    <div class="sidebar">
    <img src="assets/profile1.png" alt="Profile" class="profile-img">
    <h4>Rizky Dharma Setia</h4>
    <p>Informatics Student</p>

    <div class="social-links">
        <a href="https://github.com/kyy-git"><i class="fab fa-github"></i></a>
        <a href="https://instagram.com/exablood"><i class="fab fa-instagram"></i></a>
        <a href="https://linkedin.com/in/rizkydharmasetia"><i class="fab fa-linkedin"></i></a>
    </div>

    <nav>
            <a href="{{ route('index') }}" class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                <i class="fas fa-user"></i> About Me
            </a>
            <a href="{{ route('portfolio') }}" class="nav-link {{ request()->routeIs('portfolio') ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i> Portfolio
            </a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Contact
            </a>
        </nav>
    </div>
    
    <nav>
        <a href="{{ route('index') }}">Home</a>
        <a href="{{ route('about') }}">About Me</a>
        <a href="{{ route('portfolio') }}">Portfolio</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>