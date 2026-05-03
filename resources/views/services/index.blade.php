<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .86);
            --line: rgba(23, 32, 38, .13);
            --gold: #b98b2e;
            --gold-soft: #ead2a8;
            --green: #2f8f62;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .44), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
            padding: 28px 5% 56px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 1200px; margin: 0 auto; }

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
            gap: 12px;
            font-weight: 900;
            letter-spacing: .4px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, var(--ink), #2e3e4a);
            box-shadow: 0 14px 28px rgba(23, 32, 38, .16);
        }

        .nav-actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }

        .pill-link,
        .btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .pill-link:hover,
        .btn:hover { transform: translateY(-1px); border-color: rgba(185, 139, 46, .48); }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .hero {
            min-height: 330px;
            border-radius: 28px;
            border: 1px solid rgba(185, 139, 46, .24);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .12);
            padding: 38px;
            color: #fff;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: flex-end;
            margin-bottom: 24px;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23, 32, 38, .96), rgba(23, 32, 38, .58)),
                url("https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?q=80&w=1500&auto=format&fit=crop");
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
            max-width: 760px;
            font-size: clamp(2.35rem, 6vw, 4.8rem);
            line-height: 1;
        }

        .hero p {
            max-width: 650px;
            color: rgba(255, 255, 255, .76);
            line-height: 1.8;
            margin-top: 16px;
        }

        .toolbar {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
            margin-bottom: 22px;
        }

        .search-box {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, .78);
            outline: none;
            color: var(--ink);
        }

        .search-box:focus {
            border-color: rgba(185, 139, 46, .58);
            box-shadow: 0 0 0 4px rgba(185, 139, 46, .12);
        }

        .filters { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }

        .filter-btn {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            color: var(--ink-soft);
            border-radius: 999px;
            padding: 11px 14px;
            cursor: pointer;
            font-weight: 850;
        }

        .filter-btn.is-active {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .service-card {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 20px 48px rgba(23, 32, 38, .10);
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            transition: .24s ease;
        }

        .service-card:hover { transform: translateY(-4px); box-shadow: 0 26px 56px rgba(23, 32, 38, .14); }

        .service-media {
            min-height: 190px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .service-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            border-radius: 999px;
            padding: 8px 11px;
            background: rgba(23, 32, 38, .82);
            color: #fff;
            font-size: .8rem;
            font-weight: 900;
            backdrop-filter: blur(8px);
        }

        .service-body { padding: 20px; display: grid; gap: 14px; }

        .service-title {
            color: var(--ink);
            font-size: 1.28rem;
            line-height: 1.25;
        }

        .service-desc {
            color: var(--muted);
            line-height: 1.65;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 12px;
            color: var(--muted);
            font-size: .92rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            border-top: 1px solid var(--line);
            padding-top: 14px;
        }

        .price {
            color: var(--green);
            font-size: 1.35rem;
            font-weight: 950;
        }

        .empty-state {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            border-radius: 24px;
            padding: 42px;
            text-align: center;
            box-shadow: 0 20px 48px rgba(23, 32, 38, .10);
        }

        .pagination { margin-top: 24px; }

        @media (max-width: 780px) {
            body { padding-inline: 18px; }
            .top-bar, .toolbar { grid-template-columns: 1fr; display: grid; }
            .nav-actions, .filters { justify-content: flex-start; }
            .hero { padding: 26px; min-height: 360px; }
        }
    </style>
</head>
<body>
@php
    $activeSection = request('section', 'all');
@endphp

<main class="page-shell" x-data="servicesPage('{{ $activeSection }}')">
    <header class="top-bar">
        <a href="{{ url('/') }}" class="brand" aria-label="Parties home">
            <span class="brand-mark">P</span>
            <span>Parties.jo</span>
        </a>
        <nav class="nav-actions" aria-label="Primary navigation">
            @auth
                <a class="pill-link" href="{{ route('bookings.index') }}">My Bookings</a>
            
            
                <a class="pill-link" href="{{ url('/') }}">Home</a>
            
            @else
             <a class="pill-link" href="{{ url('/') }}">Home</a>
                <a class="pill-link" href="{{ route('login') }}">Sign In</a>
            @endauth
        </nav>
    </header>

    <section class="hero">
        <div>
            <div class="eyebrow">Browse Services</div>
            <h1>Choose the right team for your event.</h1>
            <p>Explore approved venues, photography, styling, catering, and event services. Open a service to review details, then request your booking date.</p>
        </div>
    </section>

    <section class="toolbar" aria-label="Service filters">
        <input class="search-box" type="search" x-model.debounce.150ms="query" placeholder="Search by name, provider, location, category...">
        <div class="filters">
            <a class="filter-btn {{ $activeSection === 'all' ? 'is-active' : '' }}" href="{{ url('/services') }}">All</a>
            <a class="filter-btn {{ $activeSection === 'groom' ? 'is-active' : '' }}" href="{{ url('/services?section=groom') }}">Groom</a>
            <a class="filter-btn {{ $activeSection === 'bride' ? 'is-active' : '' }}" href="{{ url('/services?section=bride') }}">Bride</a>
            <a class="filter-btn {{ $activeSection === 'client' ? 'is-active' : '' }}" href="{{ url('/services?section=client') }}">Client</a>
        </div>
    </section>

    @if ($services->isEmpty())
        <section class="empty-state">
            <h2>No services available yet</h2>
            <p style="color: var(--muted); margin-top: 8px;">Approved services will appear here as soon as providers publish them.</p>
        </section>
    @else
        <section class="services-grid" aria-label="Services">
            @foreach ($services as $service)
                @php
                    $providerName = trim(($service->user?->first_name ?? '') . ' ' . ($service->user?->last_name ?? '')) ?: 'Provider';
                    $images = collect($service->images ?? [])->filter()->values();
                    $image = $images->first()
                        ? asset('storage/' . $images->first())
                        : 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=900&auto=format&fit=crop';
                    $rating = $service->reviews_avg_rating ? number_format($service->reviews_avg_rating, 1) : 'New';
                    $searchText = strtolower(implode(' ', [
                        $service->name,
                        $service->description,
                        $service->location,
                        $service->category?->name,
                        $service->category?->section,
                        $providerName,
                    ]));
                @endphp
                <article class="service-card" x-show="matches(@js($searchText))" x-transition>
                    <a class="service-media" href="{{ url('/services/' . $service->id) }}" style="background-image: url('{{ $image }}')">
                        <span class="service-badge">{{ $service->category?->name ?? 'Service' }}</span>
                    </a>
                    <div class="service-body">
                        <div>
                            <h2 class="service-title">{{ $service->name }}</h2>
                            <div class="meta-row" style="margin-top: 8px;">
                                <span>{{ $providerName }}</span>
                                @if ($service->location)
                                    <span>{{ $service->location }}</span>
                                @endif
                                <span>Rating {{ $rating }}</span>
                            </div>
                        </div>
                        <p class="service-desc">{{ $service->description }}</p>
                        <div class="price-row">
                            <span class="price">{{ number_format($service->price ?? 0, 0) }} JOD</span>
                            <a class="btn btn-primary" href="{{ url('/services/' . $service->id) }}">View Details</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="pagination">
            {{ $services->withQueryString()->links() }}
        </div>
    @endif
</main>

<script>
    function servicesPage(section) {
        return {
            section,
            query: '',
            matches(text) {
                return !this.query.trim() || text.includes(this.query.trim().toLowerCase());
            }
        }
    }
</script>
</body>
</html>
