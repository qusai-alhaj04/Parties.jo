<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. إحصائيات الكروت العلوية (أرقام سريعة)
        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_providers' => User::where('role', 'service_provider')->count(),
            'active_services' => Service::where('status', 'approved')->count(),
            'pending_services' => Service::where('status', 'pending')->count(), // رقم مهم جداً للآدمن
        ];

        // 2. الخدمات اللي بتحتاج مراجعة (عشان الآدمن يوافق عليها أو يرفضها)
        $pendingServicesList = Service::with(['user', 'category'])
                                    ->where('status', 'pending')
                                    ->latest()
                                    ->get();

        // 3. أحدث 5 حجوزات صارت بالموقع (للمراقبة السريعة)
        $recentBookings = Booking::with(['user', 'service'])
                                 ->latest()
                                 ->take(5)
                                 ->get();

        // نبعث كل هاي الداتا لصفحة فرونت إند خاصة بالآدمن
        return view('admin.dashboard', compact('stats', 'pendingServicesList', 'recentBookings'));
    }

    public function approveService($id)
    {
        $service = Service::findOrFail($id);
        
        // تغيير الحالة لمقبول
        $service->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'تمت الموافقة على الخدمة بنجاح، وهي الآن معروضة بالموقع.');
    }
    /**
     * رفض الآدمن للخدمة مع ذكر السبب
     */
    public function rejectService(Request $request, $id)
    {
        // 1. إجبار الآدمن يكتب سبب الرفض
        $request->validate([
            'reject_reason_admin' => 'required|string|max:1000',
        ], [
            'reject_reason_admin.required' => 'يرجى كتابة سبب الرفض لتوضيحه لمزود الخدمة.',
        ]);

        $service = Service::findOrFail($id);
        
        // 2. تغيير الحالة لمرفوض وحفظ السبب
        $service->update([
            'status' => 'rejected',
            'reject_reason_admin' => $request->reject_reason_admin,
        ]);

        return redirect()->back()->with('success', 'تم رفض الخدمة وإرسال السبب للمزود.');
    }
}
