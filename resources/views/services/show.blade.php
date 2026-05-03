<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->name }} | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .88);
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
        .page-shell { max-width: 1180px; margin: 0 auto; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, var(--ink), #2e3e4a);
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

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) 390px;
            gap: 24px;
            align-items: start;
        }

        .media-panel,
        .content-panel,
        .booking-panel {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            border-radius: 24px;
            overflow: hidden;
        }

        .media-panel {
            min-height: 460px;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: 32px;
            color: #fff;
        }

        .media-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(23, 32, 38, .12), rgba(23, 32, 38, .78));
        }

        .media-content { position: relative; z-index: 1; }

        .eyebrow {
            color: var(--gold-soft);
            font-size: .78rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 900;
            margin-bottom: 12px;
        }

        h1 {
            font-size: clamp(2.1rem, 5vw, 4rem);
            line-height: 1.05;
            max-width: 760px;
        }

        .media-content p {
            color: rgba(255,255,255,.78);
            line-height: 1.75;
            margin-top: 14px;
        }

        .content-panel { margin-top: 24px; padding: 28px; }

        .section-title {
            font-size: 1rem;
            color: var(--ink);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 950;
            margin-bottom: 12px;
        }

        .description {
            color: var(--muted);
            line-height: 1.85;
            margin-bottom: 22px;
        }

        .feature-list {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .feature-chip {
            border-radius: 999px;
            padding: 9px 12px;
            background: rgba(185, 139, 46, .10);
            color: #7c5b19;
            font-weight: 850;
        }

        .review-list { display: grid; gap: 12px; margin-top: 14px; }

        .review-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 14px;
            background: rgba(255,255,255,.58);
        }

        .booking-panel {
            padding: 24px;
            position: sticky;
            top: 24px;
        }

        .price {
            color: var(--green);
            font-size: 2rem;
            font-weight: 950;
            margin-bottom: 16px;
        }

        .info-grid { display: grid; gap: 10px; margin-bottom: 20px; }

        .info-box {
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 13px;
            background: rgba(255,255,255,.58);
        }

        .info-label {
            color: var(--muted);
            font-size: .76rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-value { font-weight: 850; color: var(--ink); overflow-wrap: anywhere; }

        @media (max-width: 940px) {
            body { padding-inline: 18px; }
            .detail-layout { grid-template-columns: 1fr; }
            .booking-panel { position: static; }
        }
    </style>
</head>
<body>
@php
    $providerName = trim(($service->user?->first_name ?? '') . ' ' . ($service->user?->last_name ?? '')) ?: 'Provider';
    $images = collect($service->images ?? [])->filter()->values();
    $image = $images->first()
        ? asset('storage/' . $images->first())
        : 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=1200&auto=format&fit=crop';
    $features = collect($service->features ?? [])->filter()->values();
    $rating = $service->reviews_avg_rating ? number_format($service->reviews_avg_rating, 1) : 'New';
@endphp

<main class="page-shell">
    <header class="top-bar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark">P</span>
            <span>Parties.jo</span>
        </a>
        <nav class="nav-actions">
            @auth
                @if (auth()->user()->role === 'service_provider')
                    <a class="pill-link" href="{{ route('services.my_services') }}">My Services</a>
                @elseif (auth()->user()->role === 'admin')
                    <a class="pill-link" href="{{ route('admin.dashboard') }}">My Dashboard</a>    
                @else
                    <a class="pill-link" href="{{ route('bookings.index') }}">My Bookings</a>
                    <a class="pill-link" href="{{ url('/services') }}">All Services</a>
                @endif    
            @else
                <a class="pill-link" href="{{ route('login') }}">Sign In</a>
            @endauth
        </nav>
    </header>

    <section class="detail-layout">
        <div>
            <section class="media-panel" style="background-image: url('{{ $image }}')">
                <div class="media-content">
                    <div class="eyebrow">{{ $service->category?->name ?? 'Service Details' }}</div>
                    <h1>{{ $service->name }}</h1>
                    <p>{{ $service->location ? $service->location . ' - ' : '' }}Provided by {{ $providerName }}</p>
                </div>
            </section>

            <section class="content-panel">
                <h2 class="section-title">Service Overview</h2>
                <p class="description">{{ $service->description }}</p>

                @if ($features->isNotEmpty())
                    <h2 class="section-title">Included Features</h2>
                    <div class="feature-list">
                        @foreach ($features as $feature)
                            <span class="feature-chip">{{ $feature }}</span>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top: 26px;">
                    <h2 class="section-title">Reviews</h2>
                    @if ($service->reviews->isEmpty())
                        <p class="description">No reviews yet for this service.</p>
                    @else
                        <div class="review-list">
                            @foreach ($service->reviews as $review)
                                <article class="review-card">
                                    <strong>{{ trim(($review->user?->first_name ?? '') . ' ' . ($review->user?->last_name ?? '')) ?: 'Customer' }}</strong>
                                    <span style="color: var(--gold); font-weight: 900;">{{ $review->rating }}/5</span>
                                    @if ($review->comment)
                                        <p class="description" style="margin: 8px 0 0;">{{ $review->comment }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <aside class="booking-panel">
            <div class="price">{{ number_format($service->price ?? 0, 0) }} JOD</div>
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Provider</div>
                    <div class="info-value">{{ $providerName }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Rating</div>
                    <div class="info-value">{{ $rating }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Capacity</div>
                    <div class="info-value">{{ $service->capacity ?? 'Not specified' }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Contact</div>
                    <div class="info-value">{{ $service->user?->phone ?? $service->user?->email ?? 'Available after booking' }}</div>
                </div>
            </div>

            @auth
                @if (auth()->user()->role === 'customer')
                    <a class="btn btn-primary" style="display:block; text-align:center;" href="{{ route('bookings.create', ['service_id' => $service->id]) }}">Request Booking</a>
               
                @endif
            @else
                <a class="btn btn-primary" style="display:block; text-align:center;" href="{{ route('login') }}">Sign in to book</a>
            @endauth
        </aside>
    </section>
</main>
</body>
</html>
