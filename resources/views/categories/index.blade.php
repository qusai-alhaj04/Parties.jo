<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink: #172026;
            --ink-soft: #33424c;
            --muted: #6c7680;
            --surface: rgba(255, 255, 255, .84);
            --line: rgba(23, 32, 38, .12);
            --gold: #b98b2e;
            --gold-soft: #ead2a8;
            --mist: #eef3f2;
            --green: #2f8f62;
            --amber: #b7791f;
            --red: #b94a48;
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
                padding:0px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        [x-cloak] { display: none !important; }

        .page-shell { max-width: 100%; margin: 0 auto; padding: 12px 20px; }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 34px;
            margin-left: 5px;
            margin-right: 5px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
            color: var(--ink);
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

        .pill-link, .btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 11px 16px;
            background: rgba(255, 255, 255, .68);
            color: var(--ink);
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary {
            background: var(--ink);
            border-color: var(--ink);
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
            border-radius: 24px;
            padding: 34px;
            margin-bottom: 24px;
        }

        .hero h1 { font-size: 2rem; color: var(--ink); margin-bottom: 8px; }
        .hero p { color: var(--muted); line-height: 1.6; }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .filters {
            display: flex;
            gap: 8px;
        }

        .filter-btn {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            color: var(--ink-soft);
            border-radius: 999px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            transition: .2s ease;
        }

        .filter-btn.is-active {
            background: var(--ink);
            color: #fff;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .category-card {
            border: 1px solid rgba(185, 139, 46, .24);
            background: var(--surface);
            box-shadow: 0 24px 56px rgba(23, 32, 38, .11);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .category-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--gold-soft), var(--mist));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .category-body {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .category-name {
            font-weight: 900;
            font-size: 1.1rem;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .category-section {
            display: inline-block;
            background: rgba(185, 139, 46, .12);
            color: #7c5b19;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 800;
            margin-bottom: 8px;
            width: fit-content;
        }

        .category-desc {
            color: var(--muted);
            font-size: .9rem;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
        }

        .small-btn {
            flex: 1;
            padding: 9px 12px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .7);
            color: var(--ink);
            cursor: pointer;
            font-weight: 800;
            font-size: .85rem;
            transition: .2s ease;
        }

        .small-btn:hover { background: var(--ink); color: #fff; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .flash {
            margin-bottom: 18px;
            border-radius: 16px;
            padding: 14px 16px;
            font-weight: 800;
        }

        .flash-success { color: var(--green); background: rgba(47, 143, 98, .10); border: 1px solid rgba(47, 143, 98, .22); }

        @media (max-width: 900px) {
            body { padding-inline: 18px; }
            .categories-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
        }

        @media (max-width: 620px) {
            .top-bar { flex-direction: column; }
            .toolbar { flex-direction: column; align-items: flex-start; }
            .categories-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main class="page-shell" x-data="categoriesManager()">
    <!-- Navbar -->
    <header class=" backdrop-blur-md sticky top-0 z-40 border-b border-gray-200 w-full" style="margin-bottom: 34px;">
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
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition rounded-full py-2 pill-link"  href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition rounded-full py-2 pill-link"  href="{{ route('admin.messages.index') }}">Manage Messages</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition rounded-full py-2 pill-link"  href="{{ route('reviews.index') }}">Manage Reviews</a>    
                    @else
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('favorites.index') }}">My Favorites</a>`n                        
                        <a class="font-bold text-gray-700 hover:text-amber-700 transition" style="color: #374151; font-weight: 700; text-decoration: none; padding: 0 10px;" href="{{ route('bookings.index') }}">My Bookings</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline" style="display: inline;">
                        @csrf
                        <button class="font-bold text-gray-700 hover:text-red-700 hover:bg-white transition bg-red-600 text-white border-red-600 border rounded-full py-2 px-4" type="submit">Logout</button>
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

    @if (session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <section class="hero">
        <h1>Manage Categories</h1>
        <p>Create, edit, and manage service categories for Groom, Bride, and Client sections.</p>
    </section>

    <section class="toolbar">
        <div class="filters">
            <button class="filter-btn" @click="filter = 'all'" :class="{ 'is-active': filter === 'all' }">All</button>
            <button class="filter-btn" @click="filter = 'groom'" :class="{ 'is-active': filter === 'groom' }">Groom</button>
            <button class="filter-btn" @click="filter = 'bride'" :class="{ 'is-active': filter === 'bride' }">Bride</button>
            <button class="filter-btn" @click="filter = 'client'" :class="{ 'is-active': filter === 'client' }">Client</button>
        </div>
        <a class="btn btn-primary" href="{{ route('categories.create') }}">+ Add Category</a>
    </section>

    @if ($categories->isEmpty())
        <section class="empty-state">
            <h3 style="font-size: 1.5rem; margin-bottom: 10px; color: var(--ink);">No Categories Yet</h3>
            <p>Create your first category to get started.</p>
            <a class="btn btn-primary" href="{{ route('categories.create') }}" style="margin-top: 20px; display: inline-block;">+ Create Category</a>
        </section>
    @else
        <section class="categories-grid">
            @foreach ($categories as $category)
                <div class="category-card" x-show="matchesFilter('{{ $category->section }}')">
                    <div class="category-image">
                        @if ($category->images && is_array($category->images) && count($category->images) > 0)
                            <img src="{{ asset('storage/' . $category->images[0]) }}" alt="{{ $category->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            📁
                        @endif
                    </div>
                    <div class="category-body">
                        <div>
                            <div class="category-section">{{ ucfirst($category->section) }}</div>
                            <h3 class="category-name">{{ $category->name }}</h3>
                            <p class="category-desc">{{ $category->description }}</p>
                        </div>
                        <div class="card-actions">
                            <a class="small-btn" href="{{ route('categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" style="flex: 1;" onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button class="small-btn btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</main>

<script>
    function categoriesManager() {
        return {
            filter: 'all',
            matchesFilter(section) {
                return this.filter === 'all' || section === this.filter;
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
