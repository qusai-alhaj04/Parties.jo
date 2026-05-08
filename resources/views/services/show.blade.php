<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->name }} | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
        }

        a { color: inherit; text-decoration: none; }
        .page-shell { max-width: 1400px; margin: 0 auto; padding: 28px 5% 56px; }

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
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            line-height: 1.05;
            max-width: 850px;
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
            font-size: 1.15rem;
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
            font-size: 2.3rem;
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

<!-- Full-Width Navbar -->
<header class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 w-full">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'service_provider' ? route('services.my_services') : url('/'))) : url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-amber-800 rounded-lg flex items-center justify-center shadow-lg text-white font-black text-xl">P</div>
                <div class="flex flex-col leading-none" style="text-decoration: none;">
                    <span class="text-xl font-black text-gray-900" style="color: #111827;">Parties</span>
                    <span class="text-xs font-black text-amber-700 tracking-wider" style="color: #b45309;">.jo</span>
                </div>
            </a>
            
            <nav class="hidden md:flex items-center gap-4">
                @auth
                    @if (auth()->user()->role === 'service_provider')
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center"  href="{{ route('services.my_services') }}">My Services</a>
                    @elseif (auth()->user()->role === 'admin')
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center  " href="{{ route('admin.dashboard') }}">My Dashboard</a>    
                    @else
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('favorites.index') }}">My Favorites</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('bookings.index') }}">My Bookings</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline" style="display: inline;">
                        @csrf
                        <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                    </form>
                @else

                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('login') }}">Login</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('register') }}">Sign Up</a>
                @endauth
            </nav>
            
            <!-- Mobile Menu Toggle -->
            <div class="md:hidden flex items-center">
                <button class="text-gray-900 hover:text-amber-600 focus:outline-none" style="background: none; border: none; cursor: pointer;">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
</header>

<main class="page-shell">
    <!-- Back Button -->
    @if(!(auth()->check() && auth()->user()->role === 'service_provider'))
    <div style="margin-bottom: 20px;">
        <a href="{{ url('/services') }}" class="pill-link" style="display:inline-flex; align-items:center; gap:6px; font-size:.9rem;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Services
        </a>
    </div>
    @endif

    <section class="detail-layout">
        <div>
            <section class="media-panel" style="background-image: url('{{ $image }}')">
                <div class="media-content">
                    <div class="eyebrow">{{ $service->category?->name ?? 'Service Details' }}</div>
                    <h1>{{ $service->name }}</h1>
                    <p>{{ $service->location ? $service->location . ' - ' : '' }}Provided by {{ $providerName }}</p>
                </div>
            </section>

            {{-- Multiple Images Gallery --}}
            @if($images->count() > 1)
            <section style="margin-top: 16px; display:grid; grid-template-columns: repeat(auto-fill, minmax(160px,1fr)); gap: 12px;">
                @foreach($images as $img)
                <div style="border-radius:14px; overflow:hidden; border:1px solid rgba(185,139,46,.2); box-shadow:0 4px 12px rgba(23,32,38,.08);">
                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $service->name }}" style="width:100%; height:130px; object-fit:cover; display:block; transition:.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
                @endforeach
            </section>
            @endif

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

                    @auth
                        @if (auth()->user()->role === 'customer')
                            @php
                                $hasBooked = \App\Models\Booking::where('user_id', auth()->id())->where('service_id', $service->id)->where('status', 'approved')->exists();
                                $hasReviewed = \App\Models\Review::where('user_id', auth()->id())->where('service_id', $service->id)->exists();
                            @endphp
                            @if ($hasBooked && !$hasReviewed)
                                <div class="review-card" style="margin-bottom: 20px; background: rgba(185, 139, 46, .05); border-color: rgba(185, 139, 46, .3);">
                                    <h3 style="font-size: 1.1rem; font-weight: 900; margin-bottom: 12px;">Write a Review</h3>
                                    <form action="{{ route('reviews.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                                        
                                        <div style="margin-bottom: 12px;">
                                            <label style="display: block; font-size: .85rem; font-weight: 800; margin-bottom: 6px;">Rating (1-5)</label>
                                            <select name="rating" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line);">
                                                <option value="5">5 - Excellent ⭐️⭐️⭐️⭐️⭐️</option>
                                                <option value="4">4 - Very Good ⭐️⭐️⭐️⭐️</option>
                                                <option value="3">3 - Good ⭐️⭐️⭐️</option>
                                                <option value="2">2 - Fair ⭐️⭐️</option>
                                                <option value="1">1 - Poor ⭐️</option>
                                            </select>
                                        </div>
                                        
                                        <div style="margin-bottom: 12px;">
                                            <label style="display: block; font-size: .85rem; font-weight: 800; margin-bottom: 6px;">Comment</label>
                                            <textarea name="comment" rows="3" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--line);" placeholder="Share your experience with this service..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">Submit Review</button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    @endauth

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
            {{-- Service Logo --}}
            @if($service->logo)
            <div style="text-align:center; margin-bottom: 16px;">
                <img src="{{ asset('storage/' . $service->logo) }}" alt="{{ $service->name }} logo"
                    style="width:80px;height:80px;object-fit:contain;border-radius:16px;border:2px solid rgba(185,139,46,.3);background:#fff;padding:6px;box-shadow:0 4px 16px rgba(23,32,38,.1);display:inline-block;">
            </div>
            @endif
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
                    @php
                        $favorite = \App\Models\Favorite::where('user_id', auth()->id())->where('service_id', $service->id)->first();
                    @endphp
                    <div style="display: flex; gap: 10px; flex-direction: column;">
                        <a class="btn btn-primary" style="display:block; text-align:center;" href="{{ route('bookings.create', ['service_id' => $service->id]) }}">Request Booking</a>
                        @if ($favorite)
                            <form action="{{ route('favorites.destroy', $favorite->id) }}" method="POST" style="display:block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="width: 100%; text-align:center; border-color: var(--red); color: var(--red);">❤️ Favorited</button>
                            </form>
                        @else
                            <form action="{{ route('favorites.store') }}" method="POST" style="display:block;">
                                @csrf
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <button type="submit" class="btn" style="width: 100%; text-align:center;">🤍 Add to Favorites</button>
                            </form>
                        @endif
                    </div>
                @endif
            @else
                <a class="btn btn-primary" style="display:block; text-align:center;" href="{{ route('login') }}">Sign in to book</a>
            @endauth
        </aside>
    </section>
</main>

<!-- Customer Footer -->
<div class="w-full">
    <x-footer-customer />
</div>
</body>
</html>

