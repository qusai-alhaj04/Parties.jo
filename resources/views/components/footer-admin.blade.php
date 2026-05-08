<!-- Slim Admin/Service Provider Footer - Minimal & Clean -->
<footer class="footer-admin shadow-2xl z-50 mt-auto" style="background: linear-gradient(to right, #78350f, #713f12, #b45309); border-top: 4px solid rgba(255, 255, 255, 0.5);">
    <div class="mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center justify-between text-sm">
            <!-- Left: Logo & Brand -->
            <div class="flex items-center gap-2">
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                @elseif(auth()->check() && auth()->user()->role === 'service_provider')
                    <a href="{{ route('services.my_services') }}" class="flex items-center gap-2">
                @else
                    <a href="{{ url('/') }}" class="flex items-center gap-2">
                @endif
                        <div class="w-8 h-8 bg-gradient-to-br from-white to-amber-100 rounded flex items-center justify-center shadow-lg">
                            <span class="text-amber-900 font-bold text-sm">P</span>
                        </div>
                        <span class="text-white font-semibold hidden sm:inline drop-shadow">Parties.jo</span>
                    </a>
            </div>

            <!-- Center: Quick Links -->
            <div class="flex items-center gap-4 text-amber-50 drop-shadow">
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white transition text-xs sm:text-sm">Dashboard</a>
                @elseif(auth()->check() && auth()->user()->role === 'service_provider')
                    <a href="{{ route('services.my_services') }}" class="hover:text-white transition text-xs sm:text-sm">My Services</a>
                @endif
                <span class="text-white/50">|</span>
                <a href="{{ route('profile.edit') }}" class="hover:text-white transition text-xs sm:text-sm">Profile</a>
            </div>

            <!-- Right: Copyright & Actions -->
            <div class="flex items-center gap-4">
                <span class="text-amber-100 text-xs hidden md:inline drop-shadow">&copy; {{ date('Y') }} Parties.jo</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-amber-50 hover:text-white transition text-xs sm:text-sm px-2 py-1 rounded hover:bg-white/10 drop-shadow">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</footer>
