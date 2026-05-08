<header x-data="{ mobileMenuOpen: false }" class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200 w-full shadow-sm">
    <div class="mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'service_provider' ? route('services.my_services') : url('/'))) : url('/') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-amber-800 rounded-lg flex items-center justify-center shadow-lg text-white font-black text-xl transform group-hover:scale-105 transition-transform">P</div>
            <div class="flex flex-col leading-none">
                <span class="text-xl font-black text-gray-900">Parties</span>
                <span class="text-xs font-black text-amber-700 tracking-wider">.jo</span>
            </div>
        </a>
        
        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-2">
            @auth
                @if (auth()->user()->role === 'service_provider')
                    @if(request()->routeIs('services.my_services'))
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('bookings.index') }}">Bookings</a>
                        <a class="bg-amber-700 hover:bg-amber-800 text-white px-3 py-1.5 rounded-full font-bold transition shadow-sm" href="{{ route('services.create') }}">+ New Service</a>
                    @elseif(request()->routeIs('bookings.index'))
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('services.my_services') }}">My Services</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('profile.edit') }}">Profile</a>
                    @elseif(request()->routeIs('services.show'))
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('services.my_services') }}">My Services</a>
                    @else
                        {{-- Default for other provider pages --}}
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('services.my_services') }}">My Services</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                    @endif
                @elseif (auth()->user()->role === 'admin')
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('admin.dashboard') }}">My Dashboard</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                    </form>
                @else
                    @if(!request()->routeIs('home'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ url('/') }}">Home</a>
                    @endif
                    @if(!request()->routeIs('services.index'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ url('/services') }}">Browse Services</a>
                    @endif
                    @if(!request()->routeIs('favorites.index'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('favorites.index') }}">My Favorites</a>
                    @endif
                    @if(!request()->routeIs('bookings.index'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('bookings.index') }}">My Bookings</a>
                    @endif
                    @if(!request()->routeIs('about'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('about') }}">About Us</a>                
                    @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/') }}">Home</a>
                    @endif
                    @if(!request()->routeIs('contact'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/contact') }}">Contact Us</a>
                    @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/') }}">Home</a>
                    @endif
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="font-bold text-red-600 hover:text-red-800 transition bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-full" type="submit">Logout</button>
                    </form>
                @endif

            @else
                <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/services') }}">Browse Services</a>
                <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/contact') }}">Contact Us</a>
                @if(request()->routeIs('about'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ url('/') }}">Home</a>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all flex items-center" href="{{ route('about') }}">About Us</a>
                @endif
                <a class="font-bold text-gray-700 hover:text-amber-700 transition px-4 py-2 flex items-center" href="{{ route('login') }}">Login</a>
                <a class="bg-gray-900 hover:bg-gray-800 text-white px-6 py-2.5 rounded-full font-bold transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center" href="{{ route('register') }}">Sign Up</a>
            @endauth
        </nav>
        
        <!-- Mobile Menu Toggle Button -->
        <div class="md:hidden flex items-center">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-900 hover:text-amber-600 focus:outline-none p-2 rounded-md hover:bg-gray-100 transition">
                <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="mobileMenuOpen" x-collapse class="md:hidden bg-white border-t border-gray-100 shadow-inner">
        <div class="px-4 pt-2 pb-6 space-y-2 flex flex-col">
            @auth
                <div class="pb-3 border-b border-gray-100 mb-3 px-2">
                    <div class="font-bold text-gray-900">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                @if (auth()->user()->role === 'service_provider')
                    @if(request()->routeIs('services.my_services'))
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full mt-1">
                            @csrf
                            <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('bookings.index') }}">Bookings</a>
                        <a class="bg-amber-700 hover:bg-amber-800 text-white px-3 py-1.5 mt-2 rounded-full font-bold transition text-center block" href="{{ route('services.create') }}">+ New Service</a>
                    @elseif(request()->routeIs('bookings.index'))
                        <form method="POST" action="{{ route('logout') }}" class="w-full mt-1">
                            @csrf
                            <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('services.my_services') }}">My Services</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('profile.edit') }}">Profile</a>
                    @elseif(request()->routeIs('services.show'))
                        <form method="POST" action="{{ route('logout') }}" class="w-full mt-1">
                            @csrf
                            <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('services.my_services') }}">My Services</a>
                    @else
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('services.my_services') }}">My Services</a>
                        <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full mt-1">
                            @csrf
                            <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                        </form>
                    @endif
                @elseif (auth()->user()->role === 'admin')
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('admin.dashboard') }}">My Dashboard</a>    
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full mt-2">
                        @csrf
                        <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                    </form>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ url('/services') }}">Browse Services</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('favorites.index') }}">My Favorites</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('bookings.index') }}">My Bookings</a>
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('profile.edit') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full mt-2">
                        @csrf
                        <button class="w-full text-left font-bold text-red-600 hover:bg-red-100 border border-red-200 transition px-3 py-1.5 rounded-full" type="submit">Logout</button>
                    </form>
                @endif
            @else
                <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ url('/services') }}">Browse Services</a>
                @if(request()->routeIs('about'))
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ url('/') }}">Home</a>
                @else
                    <a class="font-bold text-gray-700 hover:text-amber-700 hover:bg-amber-100 border border-gray-200 px-3 py-1.5 rounded-full transition-all block" href="{{ route('about') }}">About Us</a>
                @endif
                <div class="pt-4 flex flex-col gap-3">
                    <a class="font-bold text-center text-gray-700 hover:text-amber-700 border border-gray-300 rounded-full py-2 transition" href="{{ route('login') }}">Login</a>
                    <a class="text-center bg-gray-900 hover:bg-gray-800 text-white rounded-full py-2 font-bold transition shadow-md" href="{{ route('register') }}">Sign Up</a>
                </div>
            @endauth
        </div>
    </div>
</header>
