<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --paper: #fffdf8;
            --surface: rgba(255, 255, 255, .84);
            --line: rgba(23, 32, 38, .12);
            --gold: #b98b2e;
            --gold-soft: #ead2a8;
            --mist: #eef3f2;
            --green: #2f8f62;
            --amber: #b7791f;
            --red: #b94a48;
            --blue: #2f6f91;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
                
        }

        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 1180px; margin: 0 auto; padding: 28px 5% 56px; }

        .btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn:hover { transform: translateY(-1px); border-color: rgba(185, 139, 46, .45); }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 24px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        .hero-main,
        .booking-card,
        .empty-state {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
        }

        .hero-main {
            border-radius: 24px;
            padding: 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .hero-main::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23, 32, 38, .96), rgba(23, 32, 38, .74)),
                url("https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=1400&auto=format&fit=crop");
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .eyebrow {
            color: var(--gold-soft);
            font-size: .78rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 900;
            margin-bottom: 14px;
        }

        .hero h1 {
            color: #fff;
            font-size: clamp(2.15rem, 5vw, 4rem);
            line-height: 1.04;
            max-width: 720px;
        }

        .hero p {
            color: rgba(255, 255, 255, .76);
            max-width: 680px;
            line-height: 1.8;
            margin-top: 16px;
        }

        .booking-card {
            border-radius: 20px;
            overflow: hidden;
            transition: .3s ease;
        }
        
        .booking-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 32px 64px rgba(23, 32, 38, .16);
        }

        .service-title {
            font-size: 1.25rem;
            line-height: 1.25;
            margin-bottom: 8px;
            color: var(--ink);
        }

        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            color: var(--muted);
            font-size: .94rem;
            line-height: 1.5;
            font-weight: 800;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin: 18px 0;
        }

        .empty-state {
            border-radius: 24px;
            padding: 42px;
            text-align: center;
        }

        .empty-state h2 { font-size: 1.8rem; margin-bottom: 10px; }
        .empty-state p { color: var(--muted); line-height: 1.7; margin-bottom: 22px; }

        .flash {
            margin-bottom: 18px;
            border-radius: 16px;
            padding: 14px 16px;
            font-weight: 800;
        }

        .flash-success { color: var(--green); background: rgba(47, 143, 98, .10); border: 1px solid rgba(47, 143, 98, .22); }
        .flash-error { color: var(--red); background: rgba(185, 74, 72, .10); border: 1px solid rgba(185, 74, 72, .22); }

        @media (max-width: 900px) {
            body { padding-inline: 18px; }
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 620px) {
            .card-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col w-full">

    <!-- Navbar - Full Width -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 w-full">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'service_provider' ? route('services.my_services') : url('/'))) : url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-amber-800 rounded-lg flex items-center justify-center shadow-lg text-white font-black text-xl">P</div>
                <div class="flex flex-col leading-none">
                    <span class="text-xl font-black text-gray-900">Parties</span>
                    <span class="text-xs font-black text-amber-700 tracking-wider">.jo</span>
                </div>
            </a>
            
            <nav class="hidden md:flex items-center gap-4">
                @auth
                    @if (auth()->user()->role === 'service_provider')
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('services.my_services') }}">My Services</a>
                    @elseif (auth()->user()->role === 'admin')
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @else
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('home') }}">Home</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('bookings.index') }}">My Bookings</a>
                    @endif
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('about') }}">About Us</a>                
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('contact') }}">Contact Us</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/services') }}">Browse Services</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" type="submit">Logout</button>
                    </form>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/services') }}">Browse Services</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 transition px-4 py-2" href="{{ route('login') }}">Login</a>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-2.5 rounded-full font-bold transition shadow-lg" href="{{ route('register') }}">Sign Up</a>
                @endauth
            </nav>
            
            <div class="md:hidden flex items-center">
                <button class="text-gray-900 hover:text-amber-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

<main class="page-shell flex-grow">

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    <section class="hero" aria-labelledby="page-title">
        <div class="hero-main">
            <div>
                <div class="eyebrow">My Wishlist</div>
                <h1 id="page-title">Saved Services</h1>
                <p>Services you've bookmarked for your special event. You can easily find them here and book them when you're ready.</p>
            </div>
        </div>
    </section>

    @if ($favorites->isEmpty())
        <section class="empty-state">
            <h2>Your wishlist is empty</h2>
            <p>Browse our services and click the heart icon to save your favorites here.</p>
            <a class="btn btn-primary" href="{{ url('/services') }}">Explore Services</a>
        </section>
    @else
        <section class="card-grid" aria-label="Favorites">
            @foreach ($favorites as $favorite)
                @php
                    $service = $favorite->service;
                    if(!$service) continue;
                    $images = collect($service->images ?? [])->filter()->values();
                    $image = $images->first()
                        ? asset('storage/' . $images->first())
                        : 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=1200&auto=format&fit=crop';
                @endphp
                <a href="{{ route('services.show', $service) }}" class="booking-card" style="display: flex; flex-direction: column; padding: 0; text-decoration: none;">
                    <div style="height: 220px; background-image: url('{{ $image }}'); background-size: cover; background-position: center; border-bottom: 1px solid var(--line);"></div>
                    <div style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
                        <h2 class="service-title" style="flex-grow: 1;">{{ $service->name }}</h2>
                        <div class="meta-row" style="margin-bottom: 16px;">
                            <span style="color: var(--amber);">{{ number_format($service->price ?? 0, 0) }} JOD</span>
                            @if ($service->category)
                                <span>{{ $service->category->name }}</span>
                            @endif
                        </div>
                        <form action="{{ route('favorites.destroy', $favorite->id) }}" method="POST" style="width: 100%;" onclick="event.preventDefault(); this.submit();">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="width: 100%; text-align:center; border-color: rgba(185, 74, 72, .4); color: var(--red); background: rgba(185, 74, 72, .05);">❤️ Remove from Favorites</button>
                        </form>
                    </div>
                </a>
            @endforeach
        </section>
        
        @if ($favorites->hasPages())
            <div style="margin-top: 24px;">
                {{ $favorites->links() }}
            </div>
        @endif
    @endif
</main>

<!-- Customer Footer -->
<div class="w-full">
    <x-footer-customer />
</div>
</body>
</html>
