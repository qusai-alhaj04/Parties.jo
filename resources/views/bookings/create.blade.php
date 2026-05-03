<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Booking | Parties.jo</title>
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
            padding: 28px 5% 56px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, textarea { font: inherit; }

        .page-shell { max-width: 980px; margin: 0 auto; }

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
    <header class="top-bar">
        <a class="brand" href="{{ url('/') }}">Parties.jo</a>
        <a class="pill-link" href="{{ url('/services/' . $service->id) }}">Back to Service</a>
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
</body>
</html>
