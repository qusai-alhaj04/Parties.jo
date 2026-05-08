<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Services | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite('resources/css/app.css')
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
            padding: 0;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 100%; margin: 0 auto; padding: 28px 5% 56px; }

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
        .service-card,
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
                url("https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1400&auto=format&fit=crop");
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

        .services-list { display: grid; gap: 16px; }

        .service-card {
            border-radius: 20px;
            padding: 20px;
            overflow: hidden;
        }

        .service-head {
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

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: flex-start;
            margin-top: 16px;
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

        .description {
            color: var(--muted);
            line-height: 1.75;
            font-size: .95rem;
        }

        @media (max-width: 900px) {
            body { padding-inline: 18px; }
            .hero { grid-template-columns: 1fr; }
            .toolbar { grid-template-columns: 1fr; }
            .filters { justify-content: flex-start; }
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 620px) {
            .top-bar, .service-head, .card-actions { grid-template-columns: 1fr; display: grid; }
            .nav-actions { justify-content: flex-start; }
            .hero-main { padding: 24px; }
            .card-grid { grid-template-columns: 1fr; }
            .status-pill { justify-self: start; }
        }
    </style>
</head>
<body>
@php
    $totalServices = $services->count();
    $pendingCount = $services->where('status', 'pending')->count();
    $approvedCount = $services->where('status', 'approved')->count();
    $rejectedCount = $services->where('status', 'rejected')->count();
@endphp

<div class="w-full">
    @include('layouts.navigation')
</div>

<main class="page-shell" x-data="servicesList()" style="margin-top: 34px;">

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    <section class="hero" aria-labelledby="page-title">
        <div class="hero-main">
            <div>
                <div class="eyebrow">Your Services</div>
                <h1 id="page-title">Manage your event offerings.</h1>
                <p>View, edit, and manage all the services you provide. Track their approval status and monitor bookings for each service.</p>
            </div>
        </div>

        <aside class="summary-panel" aria-label="Services summary">
            <div class="summary-item">
                <div class="summary-label">Total Services</div>
                <div class="summary-value">{{ $totalServices }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Pending Review</div>
                <div class="summary-value">{{ $pendingCount }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Approved</div>
                <div class="summary-value">{{ $approvedCount }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Rejected</div>
                <div class="summary-value">{{ $rejectedCount }}</div>
            </div>
        </aside>
    </section>

    <section class="toolbar" aria-label="Service filters">
        <input class="search-box" type="search" x-model.debounce.150ms="query" placeholder="Search by name, category...">
        <div class="filters">
            <button class="filter-btn" type="button" @click="status = 'all'" :class="{ 'is-active': status === 'all' }">All</button>
            <button class="filter-btn" type="button" @click="status = 'pending'" :class="{ 'is-active': status === 'pending' }">Pending</button>
            <button class="filter-btn" type="button" @click="status = 'approved'" :class="{ 'is-active': status === 'approved' }">Approved</button>
            <button class="filter-btn" type="button" @click="status = 'rejected'" :class="{ 'is-active': status === 'rejected' }">Rejected</button>
        </div>
    </section>

    @if ($services->isEmpty())
        <section class="empty-state">
            <h2>No services yet</h2>
            <p>Start by adding your first service offering to help customers find you.</p>
            <a class="btn btn-primary" href="{{ route('services.create') }}">+ Create Service</a>
        </section>
    @else
        <section class="services-list" aria-label="Services">
            @foreach ($services as $service)
                @php
                    $searchText = strtolower(implode(' ', [
                        $service->name,
                        $service->category?->name,
                        $service->status,
                    ]));
                @endphp
                <article
                    class="service-card"
                    x-show="matches('{{ $service->status }}', @js($searchText))"
                    x-transition
                    data-status="{{ $service->status }}"
                >
                    <div class="service-head">
                        <div>
                            <h2 class="service-title">{{ $service->name }}</h2>
                            <div class="meta-row">
                                @if ($service->category)
                                    <span>{{ $service->category->name }}</span>
                                @endif
                                @if ($service->location)
                                    <span>{{ $service->location }}</span>
                                @endif
                                <span>{{ number_format($service->price ?? 0, 0) }} JOD</span>
                            </div>
                        </div>
                        <span class="status-pill status-{{ $service->status }}">{{ str_replace('_', ' ', $service->status) }}</span>
                    </div>

                    <div class="card-grid">
                        <div class="info-box">
                            <div class="info-label">Status</div>
                            <div class="info-value">{{ ucfirst($service->status) }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Price</div>
                            <div class="info-value">{{ number_format($service->price ?? 0, 0) }} JOD</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Bookings</div>
                            <div class="info-value">{{ $service->bookings->count() }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Rating</div>
                            <div class="info-value">
                                @if($service->reviews && $service->reviews->count() > 0)
                                    <span style="color: var(--amber);">{{ number_format($service->reviews->avg('rating'), 1) }} ⭐️</span> ({{ $service->reviews->count() }})
                                @else
                                    New
                                @endif
                            </div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Created</div>
                            <div class="info-value">{{ optional($service->created_at)->format('M d, Y') }}</div>
                        </div>
                    </div>

                    @if ($service->reject_reason_admin && $service->status === 'rejected')
                        <p class="description"><strong>Rejection Reason:</strong> {{ $service->reject_reason_admin }}</p>
                    @endif

                    <div class="card-actions">
                        <a class="btn" href="{{ route('services.edit', $service) }}">Edit</a>
                        <a class="btn" href="{{ route('services.show', $service) }}">View</a>
                        <form method="POST" action="{{ route('services.destroy', $service) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn" type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</main>

<script>
    function servicesList() {
        return {
            query: '',
            status: 'all',
            matches(itemStatus, text) {
                const statusMatch = this.status === 'all' || itemStatus === this.status;
                const queryMatch = !this.query.trim() || text.includes(this.query.trim().toLowerCase());
                return statusMatch && queryMatch;
            }
        }
    }
</script>

<!-- Admin/Provider Footer (Slim) -->
<x-footer-admin />
</body>
</html>
