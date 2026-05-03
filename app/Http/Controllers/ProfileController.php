<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Booking; // ضفنا الموديل
use App\Models\Service; // ضفنا الموديل

class ProfileController extends Controller
{
    /**
     * عرض صفحة البروفايل (ذكية: بتبعث داتا حسب نوع اليوزر عشان السكاشن الـ 3)
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        // الداتا الأساسية اللي رح نبعثها للـ View
        $data = [
            'user' => $user,
        ];

        // 🌟 نجهز الداتا للسكاشن الخاصة بالمزود فقط
        if ($user->role === 'service_provider') {
            // 1. سحب خدمات المزود
            $data['services'] = Service::with('category')->where('user_id', $user->id)->latest()->get();
            
            // 2. سحب طلبات الحجز اللي واصلة لقاعاته
            $data['incoming_bookings'] = Booking::with(['service', 'user'])
                ->whereHas('service', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->latest()->get();

            // 3. الإحصائيات
            $data['stats'] = [
                'total_services'     => $data['services']->count(),
                'pending_bookings'   => $data['incoming_bookings']->where('status', 'pending')->count(),
                'approved_bookings' => $data['incoming_bookings']->where('status', 'approved')->count(),
            ];
        }

        return view('profile.edit', $data);
    }

    /**
     * تحديث بيانات المستخدم (الاسم، الإيميل، رقم التلفون، والعنوان)
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * حذف حساب المستخدم نهائياً
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
