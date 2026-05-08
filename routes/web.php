<?php
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $services = \App\Models\Service::where('status', 'approved')->latest()->limit(8)->get();
    return view('home', compact('services'));
})->name('home');




// ==========================================
// الزوار بيقدروا يتصفحوا القاعات والأقسام ويقرأوا التقييمات بدون تسجيل دخول
// ==========================================


// Route::post('/register', [UserController::class, 'register']);
// Route::post('/login', [UserController::class, 'login']);

// 2. تصفح الأقسام (Categories)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// 3. تصفح الخدمات/القاعات (Services)
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');

// 4. قراءة التقييمات (Reviews) (تم نقلها للمسؤولين فقط)
// Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
// Route::get('/reviews/{id}', [ReviewController::class, 'show'])->name('reviews.show');
Route::get('/about', function () {
    return view('AboutUs');
})->name('about');

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact Us', 'heading' => 'Get in Touch']);
})->name('contact');

Route::post('/contact', [\App\Http\Controllers\ContactMessageController::class, 'store'])->name('contact.store');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

// Route::get('/my-services', [ServiceController::class, 'myServices'])->name('services.my_services');

// ==========================================
//  - للزبائن والمزودين
// ==========================================

Route::middleware('auth')->group(function () {
    
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ الأقسام - متاح فقط للـ Admin
    Route::middleware('isAdmin')->group(function () {
        Route::get('/categories-create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    // ✅ الخدمات - متاح فقط لمزودي الخدمات
    Route::middleware('isServiceProvider')->group(function () {
        Route::get('/my-services', [ServiceController::class, 'myServices'])->name('services.my_services');
        Route::get('/services-create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    });

    // 📅 الحجوزات (الكل بيقدر يدخلها، بس الكنترولر بيفصل صلاحيات العريس عن المزود)
    Route::resource('bookings', BookingController::class);

    // ❤️ المفضلة (للعرسان)
    // استخدمنا only عشان نحدد بس الدوال اللي برمجناها وتمنع أي روابط وهمية
    Route::resource('favorites', FavoriteController::class)->only(['index', 'store', 'destroy']);

    // ⭐ التقييمات (إضافة، تعديل، وحذف التقييمات)
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});



// ==========================================
// لازم يكون الحساب بصلاحية admin
// ==========================================



Route::middleware(['auth', 'isAdmin'])->group(function () {
    
    // إضافة مدير جديد
    Route::post('/register-admin', [UserController::class, 'registerAdmin']);
    
    // إدارة المستخدمين (الآدمن بيقدر يشوفهم، يعدلهم، أو يحذفهم)
    Route::resource('users', UserController::class); 
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/services/{id}/approve', [AdminDashboardController::class, 'approveService'])->name('admin.services.approve');
    Route::patch('/admin/services/{id}/reject', [AdminDashboardController::class, 'rejectService'])->name('admin.services.reject');
    
    // ⭐ إدارة التقييمات
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}', [ReviewController::class, 'show'])->name('reviews.show');

    // رسائل اتصل بنا
    Route::get('/admin/messages', [\App\Http\Controllers\ContactMessageController::class, 'index'])->name('admin.messages.index');
    Route::patch('/admin/messages/{message}/read', [\App\Http\Controllers\ContactMessageController::class, 'markAsRead'])->name('admin.messages.read');
});




// ==========================================
// صفحات الويب العادية (غير API) - ممكن نستخدمها للوحة التحكم أو صفحات عامة
// ==========================================   

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__.'/auth.php';
