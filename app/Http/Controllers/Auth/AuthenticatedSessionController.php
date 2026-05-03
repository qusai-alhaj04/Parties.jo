<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.auth');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $role = $request->user()->role;

        // 2. نوجهه حسب الرتبة تبعته
        if ($role === 'admin') {
            // توجيه الأدمن للداشبورد
            return redirect()->route('admin.dashboard');

        } elseif ($role === 'service_provider') {
            // توجيه مزود الخدمة لصفحة خدماته
            return redirect()->route('services.my_services');

        } else {
            // توجيه الزبون (customer) للصفحة الرئيسية
            return redirect()->route('home');
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function redirectPath(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'service_provider' => route('services.my_services'),
            default => url('/services'),
        };
    }
}
