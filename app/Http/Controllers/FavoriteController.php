<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ ضرورية للـ Sessions

class FavoriteController extends Controller
{
    // عرض مفضلة اليوزر الحالي بس
    public function index()
    {
        $user = Auth::user();

        // الـ Middleware بالراوت المفروض يمنع الزوار، بس هاد صمام أمان إضافي
        if (!$user) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        // استخدمنا paginate بدل get عشان لو العريس ضاف 50 قاعة ما يعلق الموقع
        $favorites = Favorite::with('service')
            ->where('user_id', $user->id)
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    // إضافة خدمة للمفضلة
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id'
        ]);

        $user = Auth::user();

        // ✅ منع التكرار
        $exists = Favorite::where('user_id', $user->id)
            ->where('service_id', $request->service_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'هذه الخدمة موجودة بالمفضلة مسبقاً!');
        }

        Favorite::create([
            'user_id'    => $user->id,
            'service_id' => $request->service_id,
        ]);

        return redirect()->back()->with('success', 'تمت الإضافة للمفضلة ❤️');
    }

    // حذف من المفضلة
    public function destroy($id)
    {
        $favorite = Favorite::findOrFail($id);
        $user = Auth::user();

        // ✅ تحقق من الملكية
        if ($favorite->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بحذف هذه المفضلة!');
        }

        $favorite->delete();

        return redirect()->back()->with('success', 'تمت إزالة القاعة من المفضلة ');
    }
}