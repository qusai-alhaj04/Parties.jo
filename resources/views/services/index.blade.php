<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | Parties.jo</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col w-full transition-colors duration-300">

<!-- Navbar -->
@include('layouts.navigation')

@php $activeSection = request('section', 'all'); @endphp

<main class="flex-grow w-full">

    <!-- Hero -->
    <section class="relative w-full bg-gray-900 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?q=80&w=1500&auto=format&fit=crop" class="w-full h-full object-cover opacity-30" alt="Services">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
        </div>
        <div class="relative max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <p class="text-amber-400 font-black tracking-widest uppercase text-sm mb-4">Browse Services</p>
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-4">Choose the Right Team<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">for Your Event.</span></h1>
            <p class="text-gray-300 text-lg max-w-2xl">Explore approved venues, photography, styling, and event services. Find what you need and book your date.</p>
        </div>
    </section>

    <!-- Filter Bar -->
    <section class="w-full bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 sticky top-20 z-30 shadow-sm" x-data>
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <form action="{{ url('/services') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center" x-ref="filterForm">
                @if(request('section'))
                    <input type="hidden" name="section" value="{{ request('section') }}">
                @endif
                <!-- Search -->
                <div class="relative w-full md:flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, location, category..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 transition" @input.debounce.800ms="$refs.filterForm.submit()">
                </div>

                <!-- Category Filter -->
                <select name="category" @change="$refs.filterForm.submit()" class="w-full md:w-48 py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-amber-500 transition">
                    <option value="">All Categories</option>
                    @php
                        $categoriesQuery = \App\Models\Category::orderBy('name');
                        if ($activeSection !== 'all') {
                            $categoriesQuery->where('section', $activeSection);
                        }
                    @endphp
                    @foreach($categoriesQuery->get() as $cat)
                        <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <!-- Max Price Filter -->
                <div class="w-full md:w-56 flex items-center gap-3">
                    <span class="text-sm font-semibold text-gray-500 dark:text-gray-400 whitespace-nowrap">Max:</span>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" @input.debounce.800ms="$refs.filterForm.submit()" placeholder="Any price (JOD)" class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-amber-500 transition" min="0">
                </div>

                <!-- Section Tabs -->
                <div class="flex gap-2">
                    <a class="px-4 py-2.5 rounded-full text-sm font-bold transition {{ $activeSection === 'all' ? 'bg-gray-900 dark:bg-amber-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}" href="{{ url('/services') }}">All</a>
                    <a class="px-4 py-2.5 rounded-full text-sm font-bold transition {{ $activeSection === 'groom' ? 'bg-gray-900 dark:bg-amber-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}" href="{{ url('/services?section=groom') }}">Groom</a>
                    <a class="px-4 py-2.5 rounded-full text-sm font-bold transition {{ $activeSection === 'bride' ? 'bg-gray-900 dark:bg-amber-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}" href="{{ url('/services?section=bride') }}">Bride</a>
                    <a class="px-4 py-2.5 rounded-full text-sm font-bold transition {{ $activeSection === 'client' ? 'bg-gray-900 dark:bg-amber-600 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}" href="{{ url('/services?section=client') }}">Events</a>
                </div>
            </form>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="w-full py-12">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($services->isEmpty())
                <div class="bg-white dark:bg-gray-900 rounded-3xl p-16 text-center border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="text-6xl mb-6">🔍</div>
                    <h3 class="text-2xl font-black text-gray-900 dark:text-white mb-4">No Services Available Yet</h3>
                    <p class="text-lg text-gray-500 max-w-lg mx-auto">Check back soon for available services.</p>
                </div>
            @else
                <!-- Results count -->
                <div class="flex items-center justify-between mb-8">
                    <p class="text-gray-500 dark:text-gray-400 font-medium">
                        Showing <span class="font-black text-gray-900 dark:text-white">{{ $services->count() }}</span> services
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($services as $service)
                        @php
                            $providerName = trim(($service->user?->first_name ?? '') . ' ' . ($service->user?->last_name ?? '')) ?: 'Provider';
                            $images = collect($service->images ?? [])->filter()->values();
                            $image = $images->first()
                                ? asset('storage/' . $images->first())
                                : 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?q=80&w=900&auto=format&fit=crop';
                            $rating = $service->reviews_avg_rating ? number_format($service->reviews_avg_rating, 1) : null;
                            $searchText = strtolower(implode(' ', [
                                $service->name,
                                $service->description,
                                $service->location,
                                $service->category?->name,
                                $service->category?->section,
                                $providerName,
                            ]));
                            $categoryText = strtolower($service->category?->name ?? '');
                            $servicePrice = (float)($service->price ?? 0);
                        @endphp
                        <article
                            class="group bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700 flex flex-col h-full transform hover:-translate-y-2"
                        >
                            <!-- Image -->
                            <a href="{{ url('/services/' . $service->id) }}" class="relative block h-56 overflow-hidden bg-gray-200 dark:bg-gray-800">
                                <img src="{{ $image }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <!-- Price Badge -->
                                <div class="absolute top-3 right-3 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm px-3 py-1.5 rounded-full text-sm font-black text-amber-700 dark:text-amber-400 shadow-md">
                                    {{ number_format($servicePrice, 0) }} JOD
                                </div>
                                <!-- Category Badge -->
                                @if($service->category)
                                <div class="absolute top-3 left-3 bg-gray-900/80 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-bold">
                                    {{ $service->category->name }}
                                </div>
                                @endif
                            </a>

                            <!-- Body -->
                            <div class="p-5 flex flex-col flex-grow">
                                <h2 class="text-lg font-black text-gray-900 dark:text-white mb-1 line-clamp-1 group-hover:text-amber-600 transition">
                                    {{ $service->name }}
                                </h2>

                                <div class="flex flex-wrap gap-2 text-xs text-gray-500 dark:text-gray-400 mb-3">
                                    <span class="flex items-center gap-1.5">
                                        @if($service->logo)
                                            <img src="{{ asset('storage/' . $service->logo) }}" alt="{{ $service->name }} logo" class="w-5 h-5 rounded-full object-cover border border-gray-200">
                                        @else
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        @endif
                                        {{ $providerName }}
                                    </span>
                                    @if($service->location)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                        {{ $service->location }}
                                    </span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-2 flex-grow mb-4">
                                    {{ $service->description }}
                                </p>

                                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                    @if($rating)
                                    <div class="flex items-center gap-1 text-amber-500">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $rating }}</span>
                                    </div>
                                    @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500 font-medium">New</span>
                                    @endif
                                    <a href="{{ url('/services/' . $service->id) }}" class="bg-gray-900 dark:bg-amber-600 hover:bg-amber-600 dark:hover:bg-amber-500 text-white text-sm font-bold px-4 py-2 rounded-full transition">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $services->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>
</main>

<!-- Customer Footer -->
<div class="w-full">
    <x-footer-customer />
</div>



</body>
</html>
