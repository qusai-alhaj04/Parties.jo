<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parties.jo - Event Planning & Services</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-950 flex flex-col min-h-screen w-full transition-colors duration-300">

    <!-- Navbar -->
    @include('layouts.navigation')

    <main class="flex-grow w-full">
        <!-- Hero Section -->
        <section class="relative w-full bg-gray-900 overflow-hidden" x-data="promoAnimation()">
            <!-- Background Image -->
            <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover opacity-40" alt="Wedding Background">
                <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
            </div>
            
            <div class="relative max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-48 flex items-center">
                <div class="max-w-3xl w-full flex flex-col justify-start relative">
                    <div class="text-amber-500 font-black tracking-[0.2em] uppercase text-sm md:text-base mb-6 drop-shadow-md">Welcome to Parties.jo</div>
                    
                    <div class="relative min-h-[280px] md:min-h-[320px]">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="current === index" 
                                x-transition:enter="transition ease-out duration-700 transform"
                                x-transition:enter-start="opacity-0 translate-y-8"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-300 transform absolute top-0 left-0 w-full"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-8"
                                class="w-full"
                            >
                                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white leading-[1.1] tracking-tight mb-8 drop-shadow-lg" x-html="slide.title"></h1>
                                <p class="text-lg md:text-2xl text-gray-300 leading-relaxed mb-6 max-w-2xl font-medium drop-shadow" x-text="slide.desc"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex gap-3 mb-10 relative z-20">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button @click="current = index; resetInterval()" 
                                    class="h-2 rounded-full transition-all duration-300 shadow-md"
                                    :class="current === index ? 'w-10 bg-amber-500' : 'w-3 bg-white/40 hover:bg-white/70'">
                            </button>
                        </template>
                    </div>

                    <div class="flex flex-wrap gap-4 relative z-20">
                        <a href="{{ url('/services') }}" class="bg-amber-600 hover:bg-amber-500 text-white px-8 py-4 rounded-full font-black text-lg transition shadow-xl hover:shadow-amber-600/30 transform hover:-translate-y-1 inline-flex items-center gap-2">
                            Explore Services
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="w-full py-24 bg-gray-50 border-b border-gray-200">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Choose Your Event Type</h2>
                    <p class="text-xl text-gray-600 font-medium">Browse our handpicked services tailored for your specific role in the celebration.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                    @foreach ([
                        ['slug' => 'groom', 'title' => 'Groom Services', 'desc' => 'Suits, styling, grooming & more', 'emoji' => '👔', 'color' => 'from-blue-900 to-slate-800'],
                        ['slug' => 'bride', 'title' => 'Bride Services', 'desc' => 'Dresses, makeup, beauty & spas', 'emoji' => '👗', 'color' => 'from-rose-500 to-pink-700'],
                        ['slug' => 'client', 'title' => 'Event Services', 'desc' => 'Venues, catering, decor & entertainment', 'emoji' => '🎉', 'color' => 'from-amber-600 to-orange-700']
                    ] as $section)
                    <a href="{{ route('services.index', ['section' => $section['slug']]) }}" class="group block relative rounded-3xl overflow-hidden shadow-xl transform transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $section['color'] }} opacity-90 group-hover:opacity-100 transition duration-500 z-10"></div>
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20 z-10 mix-blend-overlay"></div>
                        
                        <div class="relative z-20 p-10 lg:p-14 h-full flex flex-col items-center text-center">
                            <div class="w-24 h-24 bg-white/20 backdrop-blur-xl rounded-full flex items-center justify-center text-5xl mb-8 shadow-inner border border-white/30 transform group-hover:scale-110 transition duration-500">
                                {{ $section['emoji'] }}
                            </div>
                            <h3 class="text-3xl font-black text-white mb-4">{{ $section['title'] }}</h3>
                            <p class="text-white/80 text-lg font-medium mb-8 flex-grow">{{ $section['desc'] }}</p>
                            <span class="inline-flex items-center justify-center bg-white text-gray-900 font-black px-6 py-3 rounded-full group-hover:bg-amber-400 group-hover:text-amber-950 transition duration-300">
                                Browse Category &rarr;
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>



        <!-- Animated Presentation Section -->
        <section class="w-full py-24 bg-white overflow-hidden">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <div class="w-full lg:w-1/2">
                        <div class="text-amber-600 font-black tracking-widest uppercase text-sm mb-4">Why Choose Us</div>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-tight">Discover Your Perfect Day with <span class="text-amber-600">Parties.jo</span></h2>
                        <p class="text-xl text-gray-600 mb-10 leading-relaxed font-medium">We've revolutionized the way you plan events in Jordan. Everything you need is just a few clicks away.</p>
                        
                        <ul class="space-y-8">
                            <li class="flex items-start gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center flex-shrink-0 mt-1 text-amber-600 shadow-sm">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">Centralized Network of Vendors</h4>
                                    <p class="text-gray-600 leading-relaxed">Access hundreds of verified professionals, venues, and services all in one convenient platform.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center flex-shrink-0 mt-1 text-green-600 shadow-sm">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">Easy & Instant Booking</h4>
                                    <p class="text-gray-600 leading-relaxed">Check real-time availability, compare prices, and book your favorite vendors instantly without the hassle.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center flex-shrink-0 mt-1 text-blue-600 shadow-sm">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">Trusted & Reliable</h4>
                                    <p class="text-gray-600 leading-relaxed">Read authentic reviews from previous clients to ensure you're making the best choice for your special event.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Video Presentation Box -->
                    <div class="w-full lg:w-1/2 relative h-[450px] lg:h-[550px]">
                        <div class="absolute -inset-4 bg-gradient-to-r from-amber-400 to-amber-600 rounded-[2.5rem] transform rotate-3 scale-105 z-0 opacity-20 blur-lg"></div>
                        <div class="relative z-10 bg-gray-900 rounded-3xl overflow-hidden shadow-2xl h-full border border-gray-800">
                            <!-- Video Placeholder -->
                            <video class="w-full h-full object-cover" controls autoplay muted loop playsinline>
                                <source src="{{ asset('parties-jo Anm..mp4') }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            function promoAnimation() {
                return {
                    current: 0,
                    intervalId: null,
                    slides: [
                        {
                            title: 'Plan Your <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">Perfect Event</span>',
                            desc: 'Discover trusted event services, from catering to photography, decorations to venues. Find everything you need to make your celebration unforgettable.'
                        },
                        {
                            title: 'Welcome to a <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">Complete World</span>',
                            desc: 'Parties.jo is your premier platform to organize the most wonderful events in Jordan with ease and creativity.'
                        },
                        {
                            title: 'Looking for the <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">Best Vendors?</span>',
                            desc: 'A venue? A photographer? Equipment? Whatever you need for your next event, you will find it here with one click.'
                        },
                        {
                            title: 'Save Your <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">Time & Effort</span>',
                            desc: 'Browse diverse services, compare prices, and book your favorite provider instantly without hassle.'
                        }
                    ],
                    init() {
                        this.startInterval();
                    },
                    startInterval() {
                        this.intervalId = setInterval(() => {
                            this.current = (this.current + 1) % this.slides.length;
                        }, 4000);
                    },
                    resetInterval() {
                        clearInterval(this.intervalId);
                        this.startInterval();
                    }
                }
            }
        </script>
        
        <!-- Featured Services Section -->
        <section class="w-full py-24 bg-gray-50 border-t border-gray-200">
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                    <div class="max-w-2xl">
                        <h2 class="text-4xl font-black text-gray-900 mb-4">Featured Services</h2>
                        <p class="text-xl text-gray-600 font-medium">Top-rated providers ready to make your event special.</p>
                    </div>
                    <a href="{{ url('/services') }}" class="text-amber-600 font-bold hover:text-amber-700 transition flex items-center gap-2 bg-amber-50 px-6 py-3 rounded-full hover:bg-amber-100">
                        View All Services &rarr;
                    </a>
                </div>

                @if ($services->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($services as $service)
                    <a href="{{ route('services.show', $service) }}" class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                        <div class="relative h-64 bg-gray-200 overflow-hidden">
                            @if ($service->images && is_array($service->images) && count($service->images) > 0)
                            <img src="{{ asset('storage/' . $service->images[0]) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-amber-100 to-amber-50 text-6xl">
                                📸
                            </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-black text-amber-700 shadow-md">
                                {{ number_format($service->price ?? 0, 0) }} JOD
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-black text-gray-900 mb-3 line-clamp-1 group-hover:text-amber-600 transition">{{ $service->name }}</h3>
                            <div class="mt-auto pt-4 flex flex-wrap gap-2 text-sm text-gray-500 font-medium">
                                @if ($service->category)
                                <span class="bg-gray-100 px-3 py-1.5 rounded-md">{{ $service->category->name }}</span>
                                @endif
                                @if ($service->location)
                                <span class="bg-gray-100 px-3 py-1.5 rounded-md flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                    {{ $service->location }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="bg-white rounded-3xl p-16 text-center border border-gray-200 shadow-sm">
                    <div class="text-6xl mb-6">🔍</div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">No Services Available Yet</h3>
                    <p class="text-lg text-gray-500 max-w-lg mx-auto">Check back soon for available services, or become a service provider to list your offerings.</p>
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