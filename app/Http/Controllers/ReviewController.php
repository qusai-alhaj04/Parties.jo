<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ ضرورية لنظام الـ Sessions

class ReviewController extends Controller
{
    // عرض كل التقييمات 
    public function index()
    {
        // استخدام paginate أفضل من get عشان لو زادت التقييمات ما يعلق الموقع
        $reviews = Review::with(['user:id,name', 'service:id,name'])->paginate(20);
        return view('reviews.index', compact('reviews'));
    }

    // إضافة تقييم جديد
    public function store(Request $request)
    {
        $user = Auth::user();

        // 🛡️ حماية: العريس بس اللي بيقيم
        if (!$user || $user->role !== 'customer') {
            return redirect()->back()->with('error', 'غير مصرح لك بإضافة تقييم');
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string'
        ]);

        // ✅ تحقق إنه حجز الخدمة وتأكد الحجز
        $booked = Booking::where('user_id', $user->id)
            ->where('service_id', $request->service_id)
            ->where('status', 'approved')
            ->exists();

        if (!$booked) {
            return redirect()->back()->with('error', 'لا يمكنك تقييم خدمة لم تحجزها أو لم يتم تأكيد حجزك!');
        }

        // ✅ منع التكرار
        $exists = Review::where('user_id', $user->id)
            ->where('service_id', $request->service_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'لقد قيّمت هذه الخدمة مسبقاً!');
        }

        Review::create([
            'user_id'    => $user->id,
            'service_id' => $request->service_id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        // التوجيه لنفس صفحة الخدمة مع رسالة شكر
        return redirect()->back()->with('success', 'شكراً لتقييمك!');
    }

    // عرض تقييم معين (نادراً ما تستخدم كصفحة لحالها بس خليناها للترتيب)
    public function show($id)
    {
        $review = Review::with(['user:id,name', 'service:id,name'])->findOrFail($id);
        return view('reviews.show', compact('review'));
    }

    // 🆕 عرض فورم تعديل التقييم
    public function edit($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        // 🛡️ حماية مصلحة (الآدمن أو صاحب التقييم)
        if ($user->role !== 'admin' && $review->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بتعديل هذا التقييم!');
        }

        return view('reviews.edit', compact('review'));
    }

    // تعديل التقييم (صاحبه بس أو الأدمن)
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        // 🛡️ حماية مصلحة (الآدمن أو صاحب التقييم)
        if ($user->role !== 'admin' && $review->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بتعديل هذا التقييم!');
        }

        $validatedData = $request->validate([
            'rating'  => 'sometimes|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $review->update($validatedData);

        return redirect()->route('reviews.index')->with('success', 'تم تعديل التقييم بنجاح!');
    }

    // حذف التقييم (صاحبه بس أو الأدمن)
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        // 🛡️ حماية مصلحة (الآدمن أو صاحب التقييم)
        if ($user->role !== 'admin' && $review->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بحذف هذا التقييم!');
        }

        $review->delete();

        return redirect()->back()->with('success', 'تم حذف التقييم بنجاح!');
    }
}
