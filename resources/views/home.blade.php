<!DOCTYPE html>
<html>
<head>
    <title>Home - PLMun Archives</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        /* --- Navigation Bar Styles --- */
        nav {
            background: #0d1f36;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 14px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .nav-links a {
            color: #e0e6ed;
            text-decoration: none;
            font-size: 0.95rem;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s, color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #142d4e;
            color: white;
        }

        .nav-links .nav-btn {
            background: #2b5894;
            color: white;
            font-weight: bold;
        }

        .nav-links .nav-btn:hover {
            background: #3a72bd;
        }

        /* --- Top-Right Profile & Logout --- */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .profile-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #142d4e;
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .profile-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #2b5894;
            color: #ffffff;
            font-weight: bold;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .profile-username {
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: bold;
        }

        .profile-student-num {
            color: #b8c7da;
            font-size: 0.74rem;
        }

        .btn-logout {
            background: #c0392b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.25s;
        }

        .btn-logout:hover {
            background: #e74c3c;
        }
        /* ---------------------------------- */

        /* HERO */
        .hero {
            background: linear-gradient(
                rgba(10, 30, 55, 0.72),
                rgba(10, 30, 55, 0.72)
            ),
            url("{{ asset('images/plmun1.jpg') }}");

            background-size: cover;
            background-position: center;
            min-height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 50px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h1 {
            font-size: 45px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            background: #e6ad24;
            color: #10243e;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn:hover {
            background: #ffd45c;
        }

        /* ABOUT */
        .about {
            padding: 65px 30px;
            text-align: center;
            max-width: 1000px;
            margin: auto;
        }

        .about h2 {
            color: #10243e;
            margin-bottom: 20px;
            font-size: 30px;
        }

        .about p {
            line-height: 1.8;
            color: #555;
            font-size: 16px;
        }

        /* FEATURES */
        .features {
            padding: 50px 30px;
            background: white;
            text-align: center;
        }

        .features h2 {
            color: #10243e;
            margin-bottom: 30px;
        }

        .feature-container {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        .feature-card {
            padding: 30px 20px;
            background: #f4f5f7;
            border-radius: 10px;
        }

        .feature-card h3 {
            color: #10243e;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* FOOTER */
        footer {
            background: #10243e;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 30px;
        }

        @media(max-width: 600px) {
            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->
<nav>
    <div class="nav-left">
        <a href="{{ route('home') }}" class="nav-brand">PLMun Archives</a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="active">Home</a></li>
            <li><a href="{{ route('photos.index') }}">Gallery</a></li>
            <li><a href="#">Events</a></li>
            <li><a href="#">School Years</a></li>
            @auth
                <li><a href="{{ route('photos.create') }}" class="nav-btn">+ Upload Photo</a></li>
            @endauth
        </ul>
    </div>

    <div class="nav-right">
        @auth
            <div class="profile-badge">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <span class="profile-username">{{ Auth::user()->username }}</span>
                    <span class="profile-student-num">{{ Auth::user()->student_number }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @else
            <ul class="nav-links">
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}" class="nav-btn">Register</a></li>
            </ul>
        @endauth
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <h1>
            Welcome to PLMun Archives
        </h1>

        <p>
            Preserving Memories, Celebrating History.

            Explore the photographs, events, and unforgettable
            moments of Pamantasan ng Lungsod ng Muntinlupa.
        </p>

        <a href="{{ route('photos.index') }}" class="btn">
            EXPLORE GALLERY
        </a>

    </div>

</section>

<!-- ABOUT SECTION -->
<section class="about">

    <h2>About PLMun Archives</h2>

    <p>
        PLMun School Network for Archives and Photography
        is a digital platform designed to preserve and organize
        school photographs and memorable events.

        It provides a centralized archive where users can
        explore, view, and appreciate the history and memories
        of the university through photography.
    </p>

</section>

<!-- FEATURES SECTION -->
<section class="features">

    <h2>Explore Our Archives</h2>

    <div class="feature-container">

        <div class="feature-card">
            <h3>📸 Photo Gallery</h3>
            <p>
                Browse and explore memorable school photographs.
            </p>
        </div>

        <div class="feature-card">
            <h3>🎓 School Events</h3>
            <p>
                Discover important university events and activities.
            </p>
        </div>

        <div class="feature-card">
            <h3>📚 Digital Archives</h3>
            <p>
                Preserve and organize important university memories.
            </p>
        </div>

        <div class="feature-card">
            <h3>🖼️ Photography</h3>
            <p>
                Celebrate university life through photographs.
            </p>
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <p>
        © 2026 PLMun School Network for Archives and Photography
    </p>

    <p>
        Pamantasan ng Lungsod ng Muntinlupa
    </p>

</footer>

</body>
</html>
