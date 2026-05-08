<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Booking | Parties.jo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink: #172026;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .88);
            --line: rgba(23, 32, 38, .13);
            --gold: #b98b2e;
            --green: #2f8f62;
            --red: #b94a48;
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
        button, input, textarea { font: inherit; }

        .page-shell { max-width: 980px; margin: 0 auto; padding: 28px 5% 56px; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .brand { font-weight: 950; }

        .pill-link,
        .submit-btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 850;
        }

        .booking-card {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 0;
            border: 1px solid rgba(185, 139, 46, .24);
            border-radius: 26px;
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            overflow: hidden;
        }

        .summary {
            padding: 30px;
            background: linear-gradient(135deg, rgba(23,32,38,.96), rgba(23,32,38,.82));
            color: #fff;
        }

        .summary h1 { font-size: 2.2rem; line-height: 1.1; margin-bottom: 14px; }
        .summary p { color: rgba(255,255,255,.74); line-height: 1.75; }
        .price { color: var(--green); font-size: 1.8rem; font-weight: 950; margin-top: 22px; }

        .form-panel { padding: 30px; }

        .field { display: grid; gap: 8px; margin-bottom: 16px; }

        label {
            color: #33424c;
            font-size: .78rem;
            font-weight: 900;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        input, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 13px 14px;
            background: rgba(255,255,255,.8);
            color: var(--ink);
            outline: none;
        }

        textarea { min-height: 120px; resize: vertical; }

        input:focus, textarea:focus {
            border-color: rgba(185,139,46,.62);
            box-shadow: 0 0 0 4px rgba(185,139,46,.12);
        }

        .error-text { color: var(--red); font-size: .86rem; font-weight: 700; }

        .submit-btn {
            width: 100%;
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
            cursor: pointer;
        }

        @media (max-width: 780px) {
            body { padding-inline: 18px; }
            .booking-card { grid-template-columns: 1fr; }
            .top-bar { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
<main class="page-shell">
    <!-- Navbar -->
    <header class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 w-full" style="margin-bottom: 28px;">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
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
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('services.my_services') }}">My Services</a>
                    @elseif (auth()->user()->role === 'admin')
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('admin.dashboard') }}">My Dashboard</a>    
                    @else
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('favorites.index') }}">My Favorites</a>`n                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('bookings.index') }}">My Bookings</a>
                    @endif
                    <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ url('/services') }}">Browse Services</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline" style="display: inline;">
                        @csrf
                        <button class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; background: none; border: none; cursor: pointer; padding: 0 10px;" type="submit">Logout</button>
                    </form>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ url('/services') }}">Browse Services</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 transition px-4 py-2" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('login') }}">Login</a>
                    <a class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-2.5 rounded-full font-bold transition shadow-lg" style="background-color: #111827; color: white; padding: 10px 24px; border-radius: 9999px; text-decoration: none; font-weight: 700;" href="{{ route('register') }}">Sign Up</a>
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

    <section class="booking-card">
        <aside class="summary">
            <h1>Request {{ $service->name }}</h1>
            <p>{{ $service->description }}</p>
            <div class="price">{{ number_format($service->price ?? 0, 0) }} JOD</div>
        </aside>

        <form class="form-panel" method="POST" action="{{ route('bookings.store') }}">
            @csrf
            <input type="hidden" name="service_id" value="{{ $service->id }}">

            <div class="field">
                <label for="booking_date">Booking Date</label>
                <input id="booking_date" type="date" name="booking_date" value="{{ old('booking_date') }}" required>
                @error('booking_date') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="booking_time">Preferred Time</label>
                <input id="booking_time" type="time" name="booking_time" value="{{ old('booking_time') }}">
                @error('booking_time') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="guest_count">Guest Count</label>
                <input id="guest_count" type="number" name="guest_count" min="1" value="{{ old('guest_count', $service->capacity) }}">
                @error('guest_count') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" placeholder="Tell the provider anything important about your event...">{{ old('notes') }}</textarea>
                @error('notes') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            @error('service_id') <p class="error-text" style="margin-bottom: 14px;">{{ $message }}</p> @enderror

            <button class="submit-btn" type="submit">Send Booking Request</button>
        </form>
    </section>
</main>

<!-- Customer Footer -->
<div class="w-full">
    <x-footer-customer />
</div>
</body>
</html>

