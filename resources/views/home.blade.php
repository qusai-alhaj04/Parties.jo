<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parties.jo - Event Planning & Services</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
            padding: 28px 5% 56px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 1180px; margin: 0 auto; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 34px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: var(--ink);
            letter-spacing: .4px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-main {
            font-size: 1.15rem;
            font-weight: 900;
        }

        .brand-suffix {
            font-size: 0.75rem;
            color: var(--amber);
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--amber), #d97706);
            box-shadow: 0 8px 16px rgba(185, 139, 46, .25);
            font-weight: 900;
            font-size: 1.1rem;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .pill-link,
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

        .pill-link:hover,
        .btn:hover { transform: translateY(-1px); border-color: rgba(185, 139, 46, .45); }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .hero {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 42px;
            margin-bottom: 24px;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23, 32, 38, .94), rgba(23, 32, 38, .72)),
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

        .sections-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .section-card {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 0;
            overflow: hidden;
            cursor: pointer;
            transition: transform .3s ease, box-shadow .3s ease;
            text-align: center;
            display: flex;
            flex-direction: column;
            min-height: 240px;
        }

        .section-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 32px 72px rgba(23, 32, 38, .18);
        }

        .section-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--gold-soft), var(--mist));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .section-info {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 900;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .section-desc {
            font-size: .94rem;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .section-link {
            display: inline-block;
            color: var(--gold);
            font-weight: 800;
            font-size: .88rem;
            text-decoration: underline;
        }

        .categories-section {
            margin-bottom: 32px;
        }

        .section-header {
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 1.8rem;
            margin-bottom: 8px;
            color: var(--ink);
        }

        .section-header p {
            color: var(--muted);
            line-height: 1.6;
        }

        .categories-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 12px;
        }

        .category-tag {
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, .72);
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
            text-decoration: none;
            color: var(--ink-soft);
            font-weight: 800;
            font-size: .94rem;
        }

        .category-tag:hover {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .services-section {
            margin-bottom: 32px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        .service-card {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: transform .3s ease, box-shadow .3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 64px rgba(23, 32, 38, .15);
        }

        .service-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--gold-soft), var(--mist));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .service-info {
            padding: 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .service-name {
            font-weight: 900;
            font-size: 1.05rem;
            color: var(--ink);
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .service-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
            font-size: .8rem;
            color: var(--muted);
        }

        .service-meta span {
            display: inline-flex;
            align-items: center;
        }

        .service-price {
            font-weight: 900;
            font-size: 1.15rem;
            color: var(--gold);
        }

        .empty-state {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 42px;
            text-align: center;
            margin-bottom: 32px;
        }

        .empty-state h3 { font-size: 1.5rem; margin-bottom: 10px; }
        .empty-state p { color: var(--muted); line-height: 1.7; }

        @media (max-width: 900px) {
            body { padding-inline: 18px; }
            .sections-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .categories-list { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
            .services-grid { grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); }
        }

        @media (max-width: 620px) {
            .top-bar, .nav-actions { flex-direction: column; }
            .nav-actions { justify-content: flex-start; }
            .hero { padding: 24px; }
            .sections-grid { grid-template-columns: 1fr; }
            .categories-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .services-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main class="page-shell">
    <header class="top-bar">
        <a href="{{ url('/') }}" class="brand" aria-label="Parties home">
            <span class="brand-mark">P</span>
            <span class="brand-text">
                <span class="brand-main">Parties</span>
                <span class="brand-suffix">.jo</span>
            </span>
        </a>
        <nav class="nav-actions" aria-label="Primary navigation">
            @auth
                <a class="pill-link" href="{{ route('services.my_services') }}">My Services</a>
                <a class="pill-link" href="{{ route('bookings.index') }}">Bookings</a>
                <a class="pill-link" href="{{ route('profile.edit') }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button class="pill-link" type="submit">Logout</button>
                </form>
            @else
                <a class="pill-link" href="{{ url('/services') }}">Browse Services</a>
                <a class="pill-link" href="{{ route('login') }}">Login</a>
                <a class="pill-link btn-primary" href="{{ route('register') }}">Sign Up</a>
            @endauth
        </nav>
    </header>

    <section class="hero" aria-labelledby="hero-title">
        <div>
            <div class="eyebrow">Welcome to Parties.jo</div>
            <h1 id="hero-title">Plan Your Perfect Event</h1>
            <p>Discover trusted event services, from catering to photography, decorations to venues. Find everything you need to make your celebration unforgettable.</p>
        </div>
    </section>

    <!-- الأقسام الرئيسية -->
    <section class="categories-section">
        <div class="section-header">
            <h2>Choose Your Event Type</h2>
            <p>Browse services by event category</p>
        </div>

        <div class="sections-grid">
            @foreach ([
                ['slug' => 'groom', 'title' => 'Groom Services', 'desc' => 'Suits, styling & grooming', 'emoji' => '👔'],
                ['slug' => 'bride', 'title' => 'Bride Services', 'desc' => 'Dresses, makeup & beauty', 'emoji' => '👗'],
                ['slug' => 'client', 'title' => 'Event Services', 'desc' => 'Venues, catering & decor', 'emoji' => '🎉']
            ] as $section)
                <a href="{{ route('services.index', ['section' => $section['slug']]) }}" class="section-card">
                    <div class="section-image">{{ $section['emoji'] }}</div>
                    <div class="section-info">
                        <h3 class="section-title">{{ $section['title'] }}</h3>
                        <p class="section-desc">{{ $section['desc'] }}</p>
                        <span class="section-link">Browse →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- الخدمات المشهورة -->
    @if ($services->isNotEmpty())
        <section class="services-section">
            <div class="section-header">
                <h2>Featured Services</h2>
                <p>Top-rated services available now</p>
            </div>

            <div class="services-grid">
                @foreach ($services as $service)
                    <a href="{{ route('services.show', $service) }}" class="service-card">
                        <div class="service-image">
                            @if ($service->images && is_array($service->images) && count($service->images) > 0)
                                <img src="{{ asset('storage/' . $service->images[0]) }}" alt="{{ $service->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                📸
                            @endif
                        </div>
                        <div class="service-info">
                            <div>
                                <h3 class="service-name">{{ $service->name }}</h3>
                                <div class="service-meta">
                                    @if ($service->category)
                                        <span>{{ $service->category->name }}</span>
                                    @endif
                                    @if ($service->location)
                                        <span>📍 {{ $service->location }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="service-price">
                                {{ number_format($service->price ?? 0, 0) }} JOD
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @else
        <section class="empty-state">
            <h3>No Services Available Yet</h3>
            <p>Check back soon for available services, or become a service provider to list your offerings.</p>
        </section>
    @endif
</main>
</body>
</html>
