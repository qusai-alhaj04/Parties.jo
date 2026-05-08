<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews | Parties.jo</title>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
            padding: 28px 5% 120px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        [x-cloak] {
            display: none !important;
        }

        .page-shell {
            max-width: 1280px;
            margin: 0 auto;
        }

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
        .btn:hover {
            transform: translateY(-1px);
            border-color: rgba(185, 139, 46, .45);
        }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        .btn-success {
            background: var(--green);
            border-color: var(--green);
            color: #fff;
        }

        .btn-danger {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .hero {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 34px;
            margin-bottom: 24px;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(23, 32, 38, .96), rgba(23, 32, 38, .74)),
                url("https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=1400&auto=format&fit=crop");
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

        .panel {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 24px;
        }

        .panel-title {
            font-size: 1.3rem;
            font-weight: 900;
            margin-bottom: 16px;
            color: var(--ink);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .9rem;
        }

        thead {
            background: rgba(23, 32, 38, .06);
            border-bottom: 2px solid var(--line);
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 900;
            color: var(--ink-soft);
            text-transform: uppercase;
            font-size: .8rem;
            letter-spacing: .5px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
        }

        tbody tr:hover {
            background: rgba(23, 32, 38, .03);
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .small-btn {
            padding: 6px 10px;
            font-size: .85rem;
            border-radius: 6px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .7);
            color: var(--ink);
            cursor: pointer;
            transition: .2s ease;
        }

        .small-btn:hover {
            background: var(--ink);
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--muted);
        }

        .flash {
            margin-bottom: 18px;
            border-radius: 16px;
            padding: 14px 16px;
            font-weight: 800;
        }

        .flash-success {
            color: var(--green);
            background: rgba(47, 143, 98, .10);
            border: 1px solid rgba(47, 143, 98, .22);
        }

        .flash-error {
            color: var(--red);
            background: rgba(185, 74, 72, .10);
            border: 1px solid rgba(185, 74, 72, .22);
        }

        @media (max-width: 1000px) {
            body {
                padding-inline: 18px;
            }
        }

        @media (max-width: 620px) {

            .top-bar,
            .nav-actions {
                flex-direction: column;
            }

            .nav-actions {
                justify-content: flex-start;
            }

            .table-container {
                font-size: .8rem;
            }

            th,
            td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>
    <main class="page-shell">
        <header class="top-bar " style="margin-bottom: 18px;">
            <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'service_provider' ? route('services.my_services') : url('/'))) : url('/') }}" class="brand" aria-label="Parties home">
                <span class="brand-mark">P</span>
                <span>Parties.jo</span>
            </a>
            <nav class="nav-actions" aria-label="Primary navigation">
                <a class="pill-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="pill-link" href="{{ route('categories.index') }}">Categories</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button class="pill-link" type="submit">Logout</button>
                </form>
            </nav>
        </header>

        @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
        @endif

        <section class="hero">
            <div>
                <div class="eyebrow">Moderation</div>
                <h1>Customer Reviews</h1>
                <p style="color: white;">Monitor and manage customer feedback across the platform.</p>
            </div>
        </section>

        <!-- Main Content -->
        <section class="panel">
            <h2 class="panel-title">All Reviews</h2>
            @if ($reviews->isEmpty())
            <div class="empty-state">
                <p>No reviews have been submitted yet.</p>
            </div>
            @else

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                        <tr>
                            <td>{{ $review->user?->first_name }} {{ $review->user?->last_name }}</td>
                            <td><a href="{{ route('services.show', $review->service_id) }}" target="_blank" style="color: var(--blue); text-decoration: underline;">{{ $review->service?->name }}</a></td>
                            <td style="color: var(--amber); font-weight: 900;">{{ $review->rating }}/5</td>
                            <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $review->comment ?: 'No comment' }}</td>
                            <td>{{ optional($review->created_at)->format('M d, Y') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <form method="POST" action="{{ url('/reviews/'.$review->id) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-btn btn-danger" type="submit" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if ($reviews->hasPages())
                <div style="margin-top: 24px;">
                    {{ $reviews->links() }}
                </div>
            @endif
            @endif
        </section>

    </main>

    <!-- Admin Footer (Slim Bar) -->
    @vite('resources/css/app.css')
    <x-footer-admin />
</body>

</html>
