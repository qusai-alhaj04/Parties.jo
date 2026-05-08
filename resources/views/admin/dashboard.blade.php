<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Parties.jo</title>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 8% 8%, rgba(234, 210, 168, .45), transparent 30%),
                radial-gradient(circle at 94% 18%, rgba(47, 111, 145, .12), transparent 28%),
                linear-gradient(135deg, #fffaf2 0%, #eef3f2 55%, #e8edef 100%);
        }

        .page-shell {
            max-width: 100%;
            margin: 0 auto;
            padding: 28px 5% 56px;
            flex: 1;
            width: 100%;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--muted);
            font-size: .9rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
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

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 800;
        }

        .badge-pending {
            background: rgba(183, 121, 31, .12);
            color: var(--amber);
        }

        .badge-approved {
            background: rgba(47, 143, 98, .12);
            color: var(--green);
        }

        .badge-rejected {
            background: rgba(185, 74, 72, .12);
            color: var(--red);
        }

        .badge-customer {
            background: rgba(47, 111, 145, .12);
            color: var(--blue);
        }

        .badge-provider {
            background: rgba(185, 139, 46, .12);
            color: var(--gold);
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

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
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

            .stats-grid {
                grid-template-columns: 1fr;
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
                <a class="pill-link" href="{{ route('admin.messages.index') }}">Messages</a>
                <a class="pill-link" href="{{ route('reviews.index') }}">Manage Reviews</a>
                <a class="pill-link" href="{{ route('categories.index') }}">Manage Categories</a>
                <a class="pill-link" href="{{ route('profile.edit') }}">Profile</a>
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
                <div class="eyebrow">Administration</div>
                <h1>Dashboard</h1>
                <p style="color: white;">Monitor platform activity, approve services, manage categories, and ensure quality control.</p>
            </div>
        </section>

        <!-- Statistics Cards -->
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-value">{{ $stats['total_customers'] }}</div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['total_providers'] }}</div>
                <div class="stat-label">Service Providers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['active_services'] }}</div>
                <div class="stat-label">Active Services</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $stats['pending_services'] }}</div>
                <div class="stat-label">Pending Review</div>
            </div>
        </section>

        <!-- Main Content -->
        <section class="content-grid">
            <!-- Pending Services -->
            <div class="panel">

                <h2 class="panel-title">Pending Services</h2>
                @if ($pendingServicesList->isEmpty())
                <div class="empty-state">

                    <p>No pending services. All services have been reviewed!</p>

                </div>
                @else

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Provider</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingServicesList as $service)
                            <tr>
                                <td><strong>{{ $service->name }}</strong></td>
                                <td>{{ $service->user?->first_name }} {{ $service->user?->last_name }}</td>
                                <td>{{ number_format($service->price, 0) }} JOD</td>
                                <td>
                                    
                                        <div class="action-buttons">
                                            <form method="POST" action="{{ route('admin.services.approve', $service) }}" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button class="small-btn btn-success" type="submit">✓ Approve</button>
                                            </form>
                                            <button class="small-btn btn-danger" onclick="showRejectModal( '{{$service->id}}' )">✗ Reject</button>
                                            <a class="small-btn" href="{{ route('services.show', $service) }}" target="_blank">View</a>
                                        </div>

                                    
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            <!-- Recent Bookings -->
            <div class="panel">
                <h2 class="panel-title">Recent Bookings</h2>
                @if ($recentBookings->isEmpty())
                <div class="empty-state">
                    <p>No bookings yet.</p>
                </div>
                @else
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        
                            <tr>
                                
                                @foreach ($recentBookings as $booking)
                                <tr>
                                <td>{{ $booking->user?->first_name }} {{ $booking->user?->last_name }}</td>
                                <td>{{ $booking->service?->name }}</td>
                                <td>{{ optional($booking->booking_date)->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                                </td>
                                </tr>
                                @endforeach
                                
                            </tr>
                           
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

        </section>
    </main>

    <!-- Admin Footer (Slim Bar) -->
    <x-footer-admin />
</body>

</html>