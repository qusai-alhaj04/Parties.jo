<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest; 
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * عرض جميع الخدمات (ذكية: بتقدر تفلتر حسب العريس، العروس، أو العميل)
     */
    public function index(Request $request)
    {
        // بنبني الاستعلام الأساسي (فقط الخدمات الموافق عليها)
        $query = Service::with(['category', 'user:id,first_name,last_name,email,phone'])
            ->withAvg('reviews', 'rating')
            ->where('status', 'approved');

        // 🌟 التعديل الأول: الفلترة حسب القسم الرئيسي (Groom, Bride, Client)
        if ($request->has('section')) {
            $section = $request->section;
            // بنفلتر الخدمات بناءً على قسم الـ Category تبعها
            $query->whereHas('category', function ($q) use ($section) {
                $q->where('section', $section);
            });
        }

        // 🌟 التعديل الإضافي: الفلترة حسب اسم التصنيف
        if ($request->has('category') && !empty($request->category)) {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('name', 'like', "%{$category}%");
            });
        }

        // الفلترة حسب البحث (اسم الخدمة أو الموقع أو الوصف)
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', function($qCat) use ($search) {
                      $qCat->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // الفلترة حسب السعر الأقصى
        if ($request->has('max_price') && !empty($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        $services = $query->paginate(15);

        return view('services.index', compact('services'));
    }

    /**
     * 🆕 دالة جديدة: عرض خدمات المزود نفسه (عشان بروفايل المزود)
     */
    public function myServices()
    {
        $user = Auth::user();

        if ($user->role !== 'service_provider') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك.');
        }

        // المزود بشوف كل خدماته (الموافق عليها، المرفوضة، واللي قيد الانتظار)
        $services = Service::with('category')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('services.my_services', compact('services'));
    }

    /**
     * عرض فورم إضافة خدمة جديدة (للمزودين)
     */
    public function create()
    {
        // 🌟 التعديل الثاني: تجميع الأقسام عشان الفرونت إند يرتبهم بسهولة
        $categories = Category::all()->groupBy('section');
        
        return view('services.create', compact('categories'));
    }

    /**
     * إضافة خدمة جديدة (مربوطة بالمزود أوتوماتيكياً)
     */
    public function store(StoreServiceRequest $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'service_provider') {
            return redirect()->back()->with('error', 'غير مصرح لك بإضافة خدمات');
        }

        $data = $request->validated();
        $data['user_id'] = $user->id;
        $data['slug'] = Str::slug($request->name);
        $data['status'] = 'pending'; // تنزل قيد الانتظار

        // تحويل features من string لـ array
        if (isset($data['features']) && is_string($data['features'])) {
            $data['features'] = array_filter(array_map('trim', explode(',', $data['features'])));
        }

        if ($request->hasFile('images')) {
            $data['images'] = collect($request->file('images'))
                ->map(fn ($image) => $image->store('services', 'public'))
                ->values()
                ->all();
        } elseif ($request->hasFile('image')) {
            $data['images'] = [$request->file('image')->store('services', 'public')];
        }

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('services/logos', 'public');
        }

        Service::create($data);

        return redirect()->route('services.my_services')->with('success', 'تم إضافة الخدمة بنجاح، وهي قيد المراجعة من الإدارة!');
    }

    /**
     * عرض تفاصيل قاعة/خدمة معينة مع تقييماتها
     */
    public function show(string $id)
    {
        $service = Service::with([
                'category',
                'user:id,first_name,last_name,email,phone',
                'reviews.user:id,first_name,last_name' 
            ])
            ->withAvg('reviews', 'rating')
            ->findOrFail($id); 

        return view('services.show', compact('service'));
    }

    /**
     * عرض فورم تعديل الخدمة
     */
    public function edit(string $id)
    {
        $service = Service::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $service->user_id !== $user->id) {
            return redirect()->route('services.index')->with('error', 'غير مصرح لك بتعديل هذه الخدمة!');
        }

        // 🌟 التعديل الثاني (مكرر للتعديل): تجميع الأقسام
        $categories = Category::all()->groupBy('section');
        
        return view('services.edit', compact('service', 'categories'));
    }

    /**
     * تعديل بيانات الخدمة
     */
    public function update(UpdateServiceRequest $request, string $id)
    {
        $service = Service::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $service->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بتعديل هذه الخدمة!');
        }

        $data = $request->validated();

        if ($request->has('name')) {
            $data['slug'] = Str::slug($request->name);
        }

        // تحويل features من string لـ array
        if (isset($data['features']) && is_string($data['features'])) {
            $data['features'] = array_filter(array_map('trim', explode(',', $data['features'])));
        }

        if ($request->hasFile('images')) {
            foreach ($service->images ?? [] as $image) {
                Storage::disk('public')->delete($image);
            }

            $data['images'] = collect($request->file('images'))
                ->map(fn ($image) => $image->store('services', 'public'))
                ->values()
                ->all();
        } elseif ($request->hasFile('image')) {
            foreach ($service->images ?? [] as $image) {
                Storage::disk('public')->delete($image);
            }

            $data['images'] = [$request->file('image')->store('services', 'public')];
        }

        if ($request->hasFile('logo')) {
            if ($service->logo) {
                Storage::disk('public')->delete($service->logo);
            }
            $data['logo'] = $request->file('logo')->store('services/logos', 'public');
        }

        $service->update($data);

        return redirect()->back()->with('success', 'تم تعديل بيانات الخدمة بنجاح!');
    }

    /**
     * حذف الخدمة
     */
    public function destroy(Request $request, string $id)
    {
        $service = Service::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $service->user_id !== $user->id) {
            return redirect()->back()->with('error', 'غير مصرح لك بحذف هذه الخدمة!');
        }

        if (
            $user->role !== 'admin' &&
            $service->bookings()->whereIn('status', ['pending', 'approved'])->count() > 0
        ) {
            return redirect()->back()->with('error', 'لا يمكنك حذف الخدمة لوجود حجوزات نشطة عليها! يرجى إنهاء الحجوزات أولاً.');
        }

        foreach ($service->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }

        if ($service->logo) {
            Storage::disk('public')->delete($service->logo);
        }

        $service->delete();

        return redirect()->back()->with('success', 'تم حذف الخدمة بنجاح!');
    }
}
