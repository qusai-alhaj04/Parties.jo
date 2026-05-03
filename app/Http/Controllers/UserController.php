<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    
    // التحكم بمين بيدخل عالموقع، شو صلاحياته، وتعديل بياناته أو حذفه
    

    //بتعرض جدول فيه كل الناس المسجلة بالموقع
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك بدخول هذه الصفحة.');
        }

        // نجيب كل اليوزرات مع الترقيم (Pagination) عشان لو صاروا كثار
        $users = User::paginate(20);

        
        return view('admin.users.index', compact('users'));
    }

    //إضافة مدير جديد للسيستم
    public function registerAdmin(Request $request)
    {
        // فقط الآدمن بيقدر يضيف آدمن ثاني
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك!');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'required|numeric|digits:10',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // استخدمنا Hash::make بدل bcrypt
            'phone'    => $request->phone,
            'role'     => 'admin',
        ]);

        return redirect()->route('users.index')->with('success', 'تم إضافة المشرف الجديد بنجاح!');
    }

    /**
     * عرض تفاصيل مستخدم معين
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * تعديل بيانات مستخدم (مثلاً تغيير حالته لـ Blocked أو تغيير الصلاحية)
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->validated());

        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح!');
    }

    /**
     * حذف مستخدم نهائياً
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        // منع الآدمن يحذف حاله!
        if (Auth::id() == $user->id) {
            return redirect()->back()->with('error', 'لا يمكنك حذف حسابك الخاص!');
        }

        $user->delete();
        
        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم من النظام.');
    }
}
