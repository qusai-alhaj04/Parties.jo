<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // ✅ ضرورية للتحقق من الآدمن

class CategoryController extends Controller
{
    // 1. عرض كل التصنيفات (مع فلترة الأقسام للـ Blade)
    public function index(Request $request)
    {
        $query = Category::withCount('services');

        // 🌟 التعديل الأول: غيرنا الاسم لـ section عشان يطابق الداتا بيس اللي عملناها
        // (عريس، عروس، عميل)
        if ($request->has('section')) {
            $query->where('section', $request->section);
        }

        $categories = $query->paginate(15);

        return view('categories.index', compact('categories'));
    }

    // 🆕 2. دالة جديدة: عرض فورم إضافة تصنيف (للآدمن فقط)
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك! هذه الصفحة للإدارة فقط.');
        }

        return view('categories.create');
    }

    // 3. إضافة تصنيف (للآدمن فقط)
    public function store(StoreCategoryRequest $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك!');
        }

        $data = $request->validated();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('images')) {
            $data['images'] = collect($request->file('images'))
                ->map(fn ($image) => $image->store('categories', 'public'))
                ->values()
                ->all();
        }
        
        // $data صار جواتها الـ section تلقائياً من الـ Request

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'تم إضافة القسم بنجاح!');
    }

    // 4. عرض تفاصيل تصنيف معين مع خدماته
    public function show(string $id)
    {
        $category = Category::withCount('services')
            ->with('services')
            ->findOrFail($id); // استخدمنا findOrFail عشان لو مش موجود يعطي صفحة 404 جاهزة

        return view('categories.show', compact('category'));
    }

    // 🆕 5. دالة جديدة: عرض فورم تعديل التصنيف (للآدمن فقط)
    public function edit(string $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك!');
        }

        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    // 6. تعديل التصنيف (للأدمن فقط)
    public function update(UpdateCategoryRequest $request, string $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك!');
        }

        $category = Category::findOrFail($id);
        $data = $request->validated();

        if ($request->has('name')) {
            $data['slug'] = Str::slug($request->name);
        }

        if ($request->hasFile('images')) {
            foreach ($category->images ?? [] as $image) {
                Storage::disk('public')->delete($image);
            }

            $data['images'] = collect($request->file('images'))
                ->map(fn ($image) => $image->store('categories', 'public'))
                ->values()
                ->all();
        }

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'تم التعديل بنجاح!');
    }

    // 7. حذف التصنيف (للأدمن فقط)
    public function destroy(string $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك!');
        }

        $category = Category::findOrFail($id);

        // 🚦 ممنوع حذف تصنيف فيه خدمات
        if ($category->services()->count() > 0) {
            return redirect()->back()->with('error', 'لا يمكنك حذف هذا التصنيف لأنه يحتوي على خدمات مرتبطة به.');
        }

        foreach ($category->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'تم حذف التصنيف بنجاح!');
    }
}
