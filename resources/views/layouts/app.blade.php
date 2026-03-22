<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartFood') – Order Delicious Food Online</title>
    <meta name="description" content="@yield('meta_description', 'Order fresh, delicious food online with SmartFood. Fast delivery, great prices.')">

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ═══════════════════════════════════════════════════
           CSS VARIABLES – Theme Color System
        ═══════════════════════════════════════════════════ */
        :root {
            --primary:       #FF6B35;   /* vibrant orange  */
            --primary-dark:  #E84F1C;   /* deeper orange   */
            --primary-light: #FF8C5A;   /* soft orange     */
            --secondary:     #C0392B;   /* rich red        */
            --accent:        #FFC107;   /* golden yellow   */
            --dark:          #1A1A2E;   /* near black      */
            --dark-soft:     #2D2D44;
            --grey:          #6B7280;
            --grey-light:    #F3F4F6;
            --white:         #FFFFFF;
            --success:       #10B981;
            --warning:       #F59E0B;
            --danger:        #EF4444;
            --info:          #3B82F6;

            --shadow-sm:     0 2px 8px rgba(255,107,53,.12);
            --shadow:        0 8px 30px rgba(255,107,53,.18);
            --shadow-lg:     0 20px 60px rgba(255,107,53,.22);
            --radius:        14px;
            --radius-sm:     8px;
            --transition:    all .3s cubic-bezier(.4,0,.2,1);
        }

        /* ═══════════════════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; font-size: 16px; }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background: var(--white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        img { max-width: 100%; display: block; }
        a   { text-decoration: none; color: inherit; }
        ul  { list-style: none; }

        /* ═══════════════════════════════════════════════════
           UTILITY CLASSES
        ═══════════════════════════════════════════════════ */
        .container       { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .section-pad     { padding: 80px 0; }
        .text-center     { text-align: center; }
        .text-primary    { color: var(--primary); }
        .text-grey       { color: var(--grey); }
        .bg-light        { background: var(--grey-light); }
        .flex            { display: flex; }
        .flex-center     { display: flex; align-items: center; justify-content: center; }
        .flex-between    { display: flex; align-items: center; justify-content: space-between; }
        .gap-1           { gap: 8px; }
        .gap-2           { gap: 16px; }
        .gap-3           { gap: 24px; }
        .mt-1            { margin-top: 8px; }
        .mt-2            { margin-top: 16px; }
        .mt-3            { margin-top: 24px; }
        .mb-1            { margin-bottom: 8px; }
        .mb-2            { margin-bottom: 16px; }
        .d-none          { display: none; }

        /* Section Heading */
        .section-tag {
            display: inline-block;
            background: rgba(255,107,53,.1);
            color: var(--primary);
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .section-title {
            font-size: clamp(1.6rem, 3.5vw, 2.4rem);
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 16px;
        }
        .section-title span { color: var(--primary); }
        .section-subtitle   { color: var(--grey); font-size: 1rem; max-width: 560px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 50px;
            font-family: 'Poppins', sans-serif;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            border: 2px solid transparent;
            transition: var(--transition);
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 20px rgba(255,107,53,.4);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,107,53,.5);
        }
        .btn-outline {
            background: transparent;
            color: var(--primary);
            border-color: var(--primary);
        }
        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }
        .btn-dark {
            background: var(--dark);
            color: var(--white);
        }
        .btn-dark:hover { background: var(--dark-soft); transform: translateY(-2px); }
        .btn-sm { padding: 8px 18px; font-size: .82rem; }
        .btn-lg { padding: 16px 40px; font-size: 1rem; }
        .btn:disabled { opacity: .6; cursor: not-allowed; transform: none !important; }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: .72rem;
            font-weight: 700;
        }
        .badge-success   { background: rgba(16,185,129,.15); color: var(--success); }
        .badge-warning   { background: rgba(245,158,11,.15); color: var(--warning); }
        .badge-danger    { background: rgba(239,68,68,.15);  color: var(--danger); }
        .badge-info      { background: rgba(59,130,246,.15); color: var(--info); }
        .badge-primary   { background: rgba(255,107,53,.15); color: var(--primary); }
        .badge-secondary { background: rgba(107,114,128,.15);color: var(--grey); }

        /* Alert / Flash */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: rgba(16,185,129,.1);  color: #065F46; border-left: 4px solid var(--success); }
        .alert-danger  { background: rgba(239,68,68,.1);   color: #7F1D1D; border-left: 4px solid var(--danger); }
        .alert-warning { background: rgba(245,158,11,.1);  color: #78350F; border-left: 4px solid var(--warning); }
        .alert-info    { background: rgba(59,130,246,.1);  color: #1E3A5F; border-left: 4px solid var(--info); }

        /* Rating Stars */
        .stars { color: var(--accent); font-size: .85rem; }
        .rating-text { font-size: .8rem; color: var(--grey); margin-left: 4px; }

        /* ═══════════════════════════════════════════════════
           NAVBAR
        ═══════════════════════════════════════════════════ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,107,53,.1);
            padding: 0;
            transition: var(--transition);
        }
        .navbar.scrolled {
            box-shadow: 0 4px 30px rgba(0,0,0,.1);
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            gap: 24px;
        }
        /* Logo */
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--dark);
        }
        .nav-logo .logo-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .nav-logo span { color: var(--primary); }
        /* Nav Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links a {
            padding: 8px 16px;
            border-radius: 50px;
            font-size: .88rem;
            font-weight: 500;
            color: var(--dark);
            transition: var(--transition);
        }
        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255,107,53,.1);
            color: var(--primary);
        }
        /* Nav Right */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        /* Cart Button */
        .cart-btn {
            position: relative;
            padding: 10px 14px;
            border-radius: 50px;
            background: var(--grey-light);
            color: var(--dark);
            font-size: .9rem;
            transition: var(--transition);
            display: flex; align-items: center; gap: 8px;
        }
        .cart-btn:hover { background: rgba(255,107,53,.15); color: var(--primary); }
        .cart-count {
            position: absolute;
            top: -4px; right: -4px;
            background: var(--primary);
            color: var(--white);
            font-size: .65rem;
            font-weight: 700;
            width: 18px; height: 18px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            line-height: 1;
        }
        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
        }
        .mobile-toggle span {
            display: block;
            width: 24px; height: 2px;
            background: var(--dark);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* ═══════════════════════════════════════════════════
           FOOD CARD  (shared across pages)
        ═══════════════════════════════════════════════════ */
        .food-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 2px 20px rgba(0,0,0,.07);
            transition: var(--transition);
            position: relative;
        }
        .food-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }
        .food-card-img {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .food-card-img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }
        .food-card:hover .food-card-img img { transform: scale(1.08); }
        .food-card-badge {
            position: absolute;
            top: 12px; left: 12px;
            background: var(--primary);
            color: var(--white);
            font-size: .7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 50px;
            text-transform: uppercase;
        }
        .food-card-badge.veg { background: var(--success); }
        .food-card-badge.sale { background: var(--secondary); }
        .food-card-body { padding: 18px; }
        .food-card-cat {
            font-size: .72rem;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 6px;
        }
        .food-card-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .food-card-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }
        .food-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .food-price {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary);
        }
        .food-price-old {
            font-size: .8rem;
            color: var(--grey);
            text-decoration: line-through;
            margin-left: 4px;
        }
        .add-cart-btn {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--white);
            border: none;
            cursor: pointer;
            font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            transition: var(--transition);
            flex-shrink: 0;
        }
        .add-cart-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.1);
        }

        /* ═══════════════════════════════════════════════════
           FOOTER
        ═══════════════════════════════════════════════════ */
        footer {
            background: var(--dark);
            color: rgba(255,255,255,.7);
            padding: 60px 0 0;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
            padding-bottom: 50px;
        }
        .footer-brand .nav-logo { color: var(--white); margin-bottom: 16px; }
        .footer-desc { font-size: .88rem; line-height: 1.8; margin-bottom: 24px; }
        .footer-social { display: flex; gap: 10px; }
        .social-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,.1);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            transition: var(--transition);
        }
        .social-btn:hover { background: var(--primary); color: var(--white); transform: translateY(-3px); }
        .footer-heading {
            color: var(--white);
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .footer-links { display: flex; flex-direction: column; gap: 10px; }
        .footer-links a {
            font-size: .87rem;
            transition: var(--transition);
        }
        .footer-links a:hover { color: var(--primary); padding-left: 4px; }
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            font-size: .87rem;
        }
        .contact-item i {
            color: var(--primary);
            margin-top: 3px;
            width: 16px;
            flex-shrink: 0;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding: 20px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .82rem;
        }

        /* ═══════════════════════════════════════════════════
           TOAST NOTIFICATION
        ═══════════════════════════════════════════════════ */
        #toast-container {
            position: fixed;
            bottom: 24px; right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast {
            background: var(--dark);
            color: var(--white);
            padding: 14px 20px;
            border-radius: var(--radius-sm);
            box-shadow: 0 8px 30px rgba(0,0,0,.3);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: .88rem;
            font-weight: 500;
            min-width: 280px;
            max-width: 360px;
            animation: slideIn .3s ease forwards;
            border-left: 4px solid var(--primary);
        }
        .toast.success { border-left-color: var(--success); }
        .toast.error   { border-left-color: var(--danger); }
        .toast .toast-icon { font-size: 1.1rem; flex-shrink: 0; }
        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to   { transform: translateX(120%); opacity: 0; }
        }

        /* ═══════════════════════════════════════════════════
           LOADING SPINNER
        ═══════════════════════════════════════════════════ */
        .spinner-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,.8);
            z-index: 9998;
            display: flex; align-items: center; justify-content: center;
        }
        .spinner {
            width: 48px; height: 48px;
            border: 4px solid var(--grey-light);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ═══════════════════════════════════════════════════
           PAGINATION
        ═══════════════════════════════════════════════════ */
        .pagination { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 40px; }
        .pagination a,
        .pagination span {
            display: flex; align-items: center; justify-content: center;
            width: 40px; height: 40px;
            border-radius: 10px;
            font-size: .88rem;
            font-weight: 600;
            transition: var(--transition);
        }
        .pagination a { background: var(--grey-light); color: var(--dark); }
        .pagination a:hover { background: var(--primary); color: var(--white); }
        .pagination span.active { background: var(--primary); color: var(--white); }
        .pagination span.disabled { opacity: .4; }

        /* ═══════════════════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════════════════ */
        @media (max-width: 992px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .nav-links { display: none; flex-direction: column; position: absolute; top: 70px; left: 0; right: 0; background: var(--white); padding: 20px; box-shadow: 0 8px 30px rgba(0,0,0,.1); border-top: 1px solid var(--grey-light); }
            .nav-links.open { display: flex; }
            .mobile-toggle { display: flex; }
            .section-pad { padding: 50px 0; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ═══════════════════════════════════════════════════
         NAVBAR
    ═══════════════════════════════════════════════════ --}}
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-inner">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="nav-logo">
                    <div class="logo-icon">🍔</div>
                    Smart<span>Food</span>
                </a>

                {{-- Desktop nav links --}}
                <div class="nav-links" id="navLinks">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu*') ? 'active' : '' }}">Menu</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                </div>

                {{-- Nav right --}}
                <div class="nav-right">
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="cart-btn" id="cartBtn">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="d-none d-sm-inline">Cart</span>
                        <span class="cart-count" id="cartCount">0</span>
                    </a>

                    {{-- Auth --}}
                    @auth
                        <div style="position:relative;" id="userMenu">
                            <button onclick="document.getElementById('userDropdown').classList.toggle('open')"
                                    style="background:var(--grey-light);border:none;cursor:pointer;padding:8px 16px;border-radius:50px;font-family:Poppins;font-size:.87rem;font-weight:600;display:flex;align-items:center;gap:8px;">
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="Avatar"
                                     style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
                                {{ auth()->user()->name }}
                                <i class="fa-solid fa-chevron-down" style="font-size:.65rem;"></i>
                            </button>
                            <div id="userDropdown" style="display:none;position:absolute;top:calc(100% + 10px);right:0;background:var(--white);border-radius:var(--radius-sm);box-shadow:0 8px 30px rgba(0,0,0,.12);min-width:180px;overflow:hidden;z-index:100;">
                                <a href="{{ route('dashboard.index') }}" style="display:flex;align-items:center;gap:10px;padding:12px 16px;font-size:.87rem;transition:var(--transition);" onmouseover="this.style.background='var(--grey-light)'" onmouseout="this.style.background='none'">
                                    <i class="fa-solid fa-gauge"></i> Dashboard
                                </a>
                                <a href="{{ route('dashboard.profile') }}" style="display:flex;align-items:center;gap:10px;padding:12px 16px;font-size:.87rem;" onmouseover="this.style.background='var(--grey-light)'" onmouseout="this.style.background='none'">
                                    <i class="fa-solid fa-user"></i> Profile
                                </a>
                                <div style="border-top:1px solid var(--grey-light);"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:10px;padding:12px 16px;font-size:.87rem;color:var(--danger);font-family:Poppins;" onmouseover="this.style.background='rgba(239,68,68,.05)'" onmouseout="this.style.background='none'">
                                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
                    @endauth

                    {{-- Mobile toggle --}}
                    <button class="mobile-toggle" id="mobileToggle" onclick="toggleNav()" aria-label="Menu">
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Page offset for fixed navbar --}}
    <div style="height:70px;"></div>

    {{-- ═══════════════════════════════════════════════════
         FLASH MESSAGES
    ═══════════════════════════════════════════════════ --}}
    @if(session('success') || session('error') || session('warning'))
    <div class="container" style="margin-top:16px;">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ session('error') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {{ session('warning') }}
            </div>
        @endif
    </div>
    @endif

    {{-- Main content --}}
    <main>
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════════════════ --}}
    <footer id="contact">
        <div class="container">
            <div class="footer-grid">
                {{-- Brand --}}
                <div class="footer-brand">
                    <div class="nav-logo">
                        <div class="logo-icon">🍔</div>
                        Smart<span>Food</span>
                    </div>
                    <p class="footer-desc">
                        Your favorite food, delivered fast. Fresh ingredients, great taste, and the best prices — all in one app.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="footer-heading">Quick Links</h4>
                    <nav class="footer-links">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('menu') }}">Menu</a>
                        <a href="{{ route('cart.index') }}">Cart</a>
                        @auth
                            <a href="{{ route('dashboard.index') }}">My Orders</a>
                        @else
                            <a href="{{ route('login') }}">Login</a>
                            <a href="{{ route('register') }}">Register</a>
                        @endauth
                    </nav>
                </div>

                {{-- Food Categories --}}
                <div>
                    <h4 class="footer-heading">Categories</h4>
                    <nav class="footer-links">
                        <a href="{{ route('menu', ['category' => 'burgers']) }}">🍔 Burgers</a>
                        <a href="{{ route('menu', ['category' => 'pizza']) }}">🍕 Pizza</a>
                        <a href="{{ route('menu', ['category' => 'biryani']) }}">🍛 Biryani</a>
                        <a href="{{ route('menu', ['category' => 'chicken']) }}">🍗 Chicken</a>
                        <a href="{{ route('menu', ['category' => 'desserts']) }}">🍰 Desserts</a>
                        <a href="{{ route('menu', ['category' => 'drinks']) }}">🥤 Drinks</a>
                    </nav>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="footer-heading">Contact Us</h4>
                    <div class="contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>House 42, Road 11, Dhanmondi, Dhaka-1209, Bangladesh</span>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>+880 1700-000000</span>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>hello@smartfood.com.bd</span>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-clock"></i>
                        <span>Open Daily: 10:00 AM – 11:00 PM</span>
                    </div>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="footer-bottom">
                <span>© {{ date('Y') }} SmartFood. All rights reserved.</span>
                <span>Made with ❤️ for University Project</span>
            </div>
        </div>
    </footer>

    {{-- Toast Container --}}
    <div id="toast-container"></div>

    {{-- Global JavaScript --}}
    <script>
    // ── Navbar scroll effect ───────────────────────────────
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 20);
    });

    // ── Mobile nav toggle ──────────────────────────────────
    function toggleNav() {
        document.getElementById('navLinks').classList.toggle('open');
    }

    // ── Close dropdown on outside click ───────────────────
    document.addEventListener('click', (e) => {
        const menu = document.getElementById('userMenu');
        const drop = document.getElementById('userDropdown');
        if (menu && drop && !menu.contains(e.target)) {
            drop.style.display = 'none';
        }
    });
    const dropBtn = document.querySelector('#userMenu > button');
    const drop = document.getElementById('userDropdown');
    if (dropBtn && drop) {
        dropBtn.addEventListener('click', () => {
            drop.style.display = drop.style.display === 'none' ? 'block' : 'none';
        });
    }

    // ── Cart count from server ─────────────────────────────
    function updateCartCount() {
        fetch('{{ route("cart.count") }}')
            .then(r => r.json())
            .then(d => {
                const el = document.getElementById('cartCount');
                if (el) el.textContent = d.count;
                el.style.display = d.count > 0 ? 'flex' : 'none';
            });
    }
    updateCartCount();

    // ── Toast notification ─────────────────────────────────
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', info: 'fa-circle-info' };
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `<i class="fa-solid ${icons[type] || icons.success} toast-icon"></i><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOut .3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    // ── AJAX Add to Cart ───────────────────────────────────
    // Called from food cards and detail page
    function addToCart(foodId, quantity = 1) {
        const btn = document.querySelector(`[data-food-id="${foodId}"]`);
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>'; }

        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ food_id: foodId, quantity }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                document.getElementById('cartCount').textContent = data.cartCount;
                document.getElementById('cartCount').style.display = 'flex';
                // Bounce animation on cart icon
                const cartBtn = document.getElementById('cartBtn');
                cartBtn.classList.add('bounce');
                setTimeout(() => cartBtn.classList.remove('bounce'), 400);
            } else {
                showToast('Failed to add item.', 'error');
            }
        })
        .catch(() => showToast('Network error. Please try again.', 'error'))
        .finally(() => {
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-plus"></i>'; }
        });
    }
    </script>

    <style>
        @keyframes bounce {
            0%  { transform: scale(1); }
            50% { transform: scale(1.25); }
            100%{ transform: scale(1); }
        }
        .bounce { animation: bounce .4s ease; }
        #cartCount { display: none; }
    </style>

    @stack('scripts')
</body>
</html>
