<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * عرض جميع الحجوزات (ذكية حسب الـ role)
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $bookings = Booking::with(['service.user', 'service.category', 'user'])
                ->latest()
                ->get();

        } elseif ($user->role === 'customer') {
            $bookings = Booking::with(['service.user', 'service.category'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

        } elseif ($user->role === 'service_provider') {
            $bookings = Booking::with(['service.category', 'user'])
                ->whereHas('service', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->latest()
                ->get();
        } else {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك بعرض الحجوزات!');
        }

        return view('bookings.index', compact('bookings'));
    }

    /**
     * 🆕 عرض صفحة/فورم طلب الحجز (للعريس)
     */
    public function create(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return redirect()->back()->with('error', 'فقط العملاء يمكنهم إنشاء حجز!');
        }

        $service_id = $request->query('service_id');
        $service = Service::findOrFail($service_id);

        return view('bookings.create', compact('service'));
    }

    /**
     * إضافة حجز جديد (للعريس فقط)
     */
    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return redirect()->back()->with('error', 'فقط العملاء يمكنهم إنشاء حجز!');
        }

        $data['user_id'] = $user->id;
        $data['status'] = 'pending';
        $data['payment_status'] = 'unpaid';

        $service = Service::findOrFail($data['service_id']);
        $data['total_price'] = $service->price;

        $isBooked = Booking::where('service_id', $data['service_id'])
            ->where('booking_date', $data['booking_date'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($isBooked) {
            return redirect()->back()->withInput()->with('error', 'عذراً، القاعة محجوزة أو قيد الانتظار بهذا التاريخ! اختر يوماً آخر.');
        }

        Booking::create($data);

        return redirect()->route('bookings.index')->with('success', 'تم استلام طلب الحجز بنجاح، وهو قيد الانتظار لحين موافقة المزود!');
    }

    /**
     * عرض تفاصيل حجز معين (مع تحقق من الصلاحية)
     */
    public function show(string $id)
    {
        $booking = Booking::with(['service', 'user'])->findOrFail($id);
        $user = Auth::user();

        $isOwner    = $booking->user_id === $user->id;
        $isProvider = $booking->service->user_id === $user->id;
        $isAdmin    = $user->role === 'admin';

        if (!$isOwner && !$isProvider && !$isAdmin) {
            return redirect()->route('bookings.index')->with('error', 'غير مصرح لك بعرض هذا الحجز!');
        }

        return view('bookings.show', compact('booking'));
    }

    /**
     * 🆕 عرض صفحة تعديل الحجز
     */
    public function edit(string $id)
    {
        $booking = Booking::with('service')->findOrFail($id);
        $user = Auth::user();

        $isOwner    = $booking->user_id === $user->id;
        $isProvider = $booking->service->user_id === $user->id;
        $isAdmin    = $user->role === 'admin';

        if (!$isOwner && !$isProvider && !$isAdmin) {
            return redirect()->route('bookings.index')->with('error', 'غير مصرح لك بتعديل هذا الحجز!');
        }

        return view('bookings.edit', compact('booking'));
    }

    /**
     * تعديل الحجز (تغيير حالة للمزود، أو تغيير تاريخ للعريس، أو أي شي للأدمن)
     */
    public function update(UpdateBookingRequest $request, $id)
    {
        $booking = Booking::with('service')->findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'admin') {
            $booking->update($request->validated());
            return redirect()->route('bookings.index')->with('success', 'تم التعديل بنجاح! (صلاحية الأدمن)');
        }

        // ✅ التعديل الرئيسي هنا: دعم ميزة "سبب الرفض" للمزود
        if ($request->has('status')) {
            if ($user->role !== 'service_provider' || $booking->service->user_id !== $user->id) {
                return redirect()->back()->with('error', 'غير مصرح لك بتغيير حالة الحجز!');
            }

            // إذا المزود رفض الحجز، لازم يبعث سبب الرفض
            if ($request->status === 'rejected' && !$request->filled('rejection_reason')) {
                 return redirect()->back()->with('error', 'يجب إدخال سبب الرفض!');
            }
            
            // تحديث الحالة وسبب الرفض (إن وجد)
            $booking->update([
                'status' => $request->status,
                'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
            ]);

            return redirect()->back()->with('success', 'تم تحديث حالة الحجز بنجاح.');
        }

        if ($request->has('booking_date') || $request->has('booking_time') || $request->has('notes')) {
            if ($user->role !== 'customer' || $booking->user_id !== $user->id) {
                return redirect()->back()->with('error', 'غير مصرح لك بتعديل تفاصيل هذا الحجز!');
            }

            if ($request->has('booking_date')) {
                $isBooked = Booking::where('service_id', $booking->service_id)
                    ->where('booking_date', $request->booking_date)
                    ->where('id', '!=', $id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->exists();

                if ($isBooked) {
                    return redirect()->back()->with('error', 'عذراً، القاعة محجوزة بهذا التاريخ الجديد!');
                }
            }
        }

        $booking->update($request->except(['status', 'rejection_reason'])); // منع العريس من تعديل الحالة

        return redirect()->route('bookings.index')->with('success', 'تم تعديل بيانات الحجز بنجاح!');
    }

    /**
     * إلغاء أو حذف الحجز
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->id !== $booking->user_id) {
            return redirect()->back()->with('error', 'لا يمكنك حذف حجز لا يخصك!');
        }

        if ($booking->status === 'approved' && $user->role !== 'admin') {
            return redirect()->back()->with('error', 'لا يمكنك حذف حجز تم تأكيده، يرجى التواصل مع الإدارة لإلغائه.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'تم مسح الحجز من النظام بنجاح');
    }
}
