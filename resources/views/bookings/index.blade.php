<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Parties.jo</title>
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

        .page-shell { max-width: 100%; margin: 0 auto; padding: 28px  5px; }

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
            color: var(--ink);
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
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 24px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        .hero-main,
        .summary-panel,
        .booking-card,
        .empty-state {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
        }

        .hero-main {
            min-height: 250px;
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

        .summary-panel {
            border-radius: 24px;
            padding: 24px;
            display: grid;
            gap: 14px;
        }

        .summary-item {
            padding: 16px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background: rgba(255, 250, 242, .68);
        }

        .summary-label {
            color: var(--muted);
            font-size: .8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            margin-bottom: 8px;
        }

        .summary-value {
            font-size: 1.65rem;
            font-weight: 900;
            color: var(--ink);
        }

        .toolbar {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
            margin: 22px 0;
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

        .filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .filter-btn {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            color: var(--ink-soft);
            border-radius: 999px;
            padding: 11px 14px;
            cursor: pointer;
            font-weight: 800;
            transition: .2s ease;
        }

        .filter-btn.is-active {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .bookings-list { display: grid; gap: 16px; }

        .booking-card {
            border-radius: 20px;
            padding: 20px;
            overflow: hidden;
        }

        .booking-head {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 16px;
            align-items: start;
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
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 106px;
            padding: 9px 12px;
            border-radius: 999px;
            font-weight: 900;
            font-size: .84rem;
            text-transform: capitalize;
        }

        .status-pending { color: var(--amber); background: rgba(183, 121, 31, .12); }
        .status-approved { color: var(--green); background: rgba(47, 143, 98, .12); }
        .status-rejected { color: var(--red); background: rgba(185, 74, 72, .12); }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 18px 0;
        }

        .info-box {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 13px;
            background: rgba(255, 255, 255, .58);
        }

        .info-label {
            color: var(--muted);
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .info-value {
            color: var(--ink);
            font-weight: 850;
            overflow-wrap: anywhere;
        }

        .details {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            display: grid;
            gap: 14px;
        }

        .description {
            color: var(--muted);
            line-height: 1.75;
        }

        .feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .feature-chip {
            border-radius: 999px;
            padding: 8px 11px;
            background: rgba(185, 139, 46, .10);
            color: #7c5b19;
            font-weight: 800;
            font-size: .88rem;
        }

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
        }

        .inline-form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .select-control {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 10px 12px;
            background: #fff;
            color: var(--ink);
            outline: none;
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
            .hero { grid-template-columns: 1fr; }
            .toolbar { grid-template-columns: 1fr; }
            .filters { justify-content: flex-start; }
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 620px) {
            .top-bar, .booking-head, .card-actions { grid-template-columns: 1fr; display: grid; }
            .nav-actions { justify-content: flex-start; }
            .hero-main { padding: 24px; }
            .card-grid { grid-template-columns: 1fr; }
            .status-pill { justify-self: start; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col w-full">
@php
    $role = auth()->user()->role ?? 'customer';
    $totalBookings = $bookings->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
    $approvedCount = $bookings->where('status', 'approved')->count();
    $totalPrice = $bookings->sum('total_price');
@endphp

    <!-- Navbar - Full Width -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 w-full">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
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
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('favorites.index') }}">My Favorites</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/services') }}">Browse Services</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('about') }}">About Us</a>                
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/contact') }}">Contact Us</a>

                    @endif
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="font-bold text-gray-700 bg-red-100 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center text-red-600" type="submit">Logout</button>
                    </form>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/services') }}">Browse Services</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('login') }}">Login</a>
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

<main class="page-shell flex-grow" x-data="bookingList()">

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif


    <section class="hero" aria-labelledby="page-title">
        <div class="hero-main">
            <div>
                <div class="eyebrow">
                    {{ $role === 'service_provider' ? 'Provider Requests' : ($role === 'admin' ? 'All Reservations' : 'My Booking List') }}
                </div>
                <h1 id="page-title">
                    {{ $role === 'service_provider' ? 'Manage incoming service bookings.' : ($role === 'admin' ? 'Track every booking across the platform.' : 'Your requested services, clearly organized.') }}
                </h1>
                <p>
                    Review each service request, booking date, current status, payment progress, provider details, and the notes attached to the reservation.
                </p>
            </div>
        </div>

        <aside class="summary-panel" aria-label="Booking summary">
            <div class="summary-item">
                <div class="summary-label">Total Requests</div>
                <div class="summary-value">{{ $totalBookings }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Pending</div>
                <div class="summary-value">{{ $pendingCount }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Approved</div>
                <div class="summary-value">{{ $approvedCount }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Estimated Total</div>
                <div class="summary-value">{{ number_format($totalPrice, 0) }} JOD</div>
            </div>
        </aside>
    </section>

    <section class="toolbar" aria-label="Booking filters">
        <input class="search-box" type="search" x-model.debounce.150ms="query" placeholder="Search by service, provider, location, status...">
        <div class="filters">
            <button class="filter-btn" type="button" @click="status = 'all'" :class="{ 'is-active': status === 'all' }">All</button>
            <button class="filter-btn" type="button" @click="status = 'pending'" :class="{ 'is-active': status === 'pending' }">Pending</button>
            <button class="filter-btn" type="button" @click="status = 'approved'" :class="{ 'is-active': status === 'approved' }">Approved</button>
            <button class="filter-btn" type="button" @click="status = 'rejected'" :class="{ 'is-active': status === 'rejected' }">Rejected</button>
        </div>
    </section>

    @if ($bookings->isEmpty())
        <section class="empty-state">
            <h2>No bookings yet</h2>
            <p>Once you request a service, it will appear here with its date, status, price, and service details.</p>
            <a class="btn btn-primary" href="{{ url('/services') }}">Explore Services</a>
        </section>
    @else
        <section class="bookings-list" aria-label="Bookings">
            @foreach ($bookings as $booking)
                @php
                    $service = $booking->service;
                    $provider = $service?->user;
                    $customer = $booking->user;
                    $features = collect($service?->features ?? [])->filter()->values();
                    $searchText = strtolower(implode(' ', [
                        $service?->name,
                        $provider?->first_name,
                        $provider?->last_name,
                        $customer?->first_name,
                        $customer?->last_name,
                        $service?->location,
                        $service?->category?->name,
                        $booking->status,
                        $booking->payment_status,
                    ]));
                @endphp

                <article
                    class="booking-card"
                    x-show="matches('{{ $booking->status }}', @js($searchText))"
                    x-transition
                    data-status="{{ $booking->status }}"
                >
                    <div class="booking-head">
                        <div>
                            <h2 class="service-title">{{ $service?->name ?? 'Deleted service' }}</h2>
                            <div class="meta-row">
                                <span>Requested {{ optional($booking->created_at)->format('M d, Y - h:i A') }}</span>
                                @if ($service?->category)
                                    <span>{{ $service->category->name }}</span>
                                @endif
                                @if ($service?->location)
                                    <span>{{ $service->location }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="status-pill status-{{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span>
                    </div>

                    <div class="card-grid">
                        <div class="info-box">
                            <div class="info-label">Booking Date</div>
                            <div class="info-value">{{ optional($booking->booking_date)->format('M d, Y') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Time</div>
                            <div class="info-value">{{ $booking->booking_time ? \Illuminate\Support\Carbon::parse($booking->booking_time)->format('h:i A') : 'Not specified' }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Price</div>
                            <div class="info-value">{{ number_format($booking->total_price ?? $service?->price ?? 0, 0) }} JOD</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Payment</div>
                            <div class="info-value">{{ str_replace('_', ' ', $booking->payment_status ?? 'unpaid') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">{{ $role === 'service_provider' ? 'Customer' : 'Provider' }}</div>
                            <div class="info-value">
                                @if ($role === 'service_provider')
                                    {{ trim(($customer?->first_name ?? '') . ' ' . ($customer?->last_name ?? '')) ?: 'Customer' }}
                                @else
                                    {{ trim(($provider?->first_name ?? '') . ' ' . ($provider?->last_name ?? '')) ?: 'Provider' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-actions">
                        <button class="btn" type="button" @click="toggle({{ $booking->id }})">
                            <span x-text="openId === {{ $booking->id }} ? 'Hide details' : 'View details'"></span>
                        </button>

                        @if ($role === 'service_provider' || $role === 'admin')
                            <form class="inline-form" method="POST" action="{{ route('bookings.update', $booking) }}">
                                @csrf
                                @method('PUT')
                                <select class="select-control" name="status" aria-label="Update booking status">
                                    <option value="pending" @selected($booking->status === 'pending')>Pending</option>
                                    <option value="approved" @selected($booking->status === 'approved')>Approved</option>
                                    <option value="rejected" @selected($booking->status === 'rejected')>Rejected</option>
                                </select>
                                <input class="select-control" type="text" name="rejection_reason" placeholder="Reason if rejected" value="{{ old('rejection_reason', $booking->rejection_reason) }}">
                                <button class="btn btn-primary" type="submit">Update Status</button>
                            </form>
                        @endif
                    </div>

                    <div class="details" x-cloak x-show="openId === {{ $booking->id }}" x-transition>
                        @if ($service?->description)
                            <p class="description">{{ $service->description }}</p>
                        @endif

                        @if ($features->isNotEmpty())
                            <div class="feature-list">
                                @foreach ($features as $feature)
                                    <span class="feature-chip">{{ $feature }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="card-grid">
                            <div class="info-box">
                                <div class="info-label">Guests</div>
                                <div class="info-value">{{ $booking->guest_count ?? $service?->capacity ?? 'Not specified' }}</div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Provider Phone</div>
                                <div class="info-value">{{ $provider?->phone ?? 'Not available' }}</div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Provider Email</div>
                                <div class="info-value">{{ $provider?->email ?? 'Not available' }}</div>
                            </div>
                            <div class="info-box">
                                <div class="info-label">Booking No.</div>
                                <div class="info-value">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>

                        @if ($booking->notes)
                            <p class="description"><strong>Notes:</strong> {{ $booking->notes }}</p>
                        @endif

                        @if ($booking->rejection_reason)
                            <p class="description"><strong>Reason:</strong> {{ $booking->rejection_reason }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</main>

<script>
    function bookingList() {
        return {
            query: '',
            status: 'all',
            openId: null,
            matches(itemStatus, text) {
                const statusMatch = this.status === 'all' || itemStatus === this.status;
                const queryMatch = !this.query.trim() || text.includes(this.query.trim().toLowerCase());
                return statusMatch && queryMatch;
            },
            toggle(id) {
                this.openId = this.openId === id ? null : id;
            }
        }
    }
</script>

<!-- Customer Footer -->
<div class="w-full">
    <x-footer-customer />
</div>
</body>
</html>

