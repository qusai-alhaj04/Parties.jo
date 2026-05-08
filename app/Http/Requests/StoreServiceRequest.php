<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        // ✅ service_provider بس يضيف خدمة
        return $user && $user->role === 'service_provider';
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0', 
            'location'    => 'nullable|string',
            'capacity'    => 'nullable|integer|min:1',
            'features'    => 'nullable|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            
            
            // status ، لأن الكنترولر بيعطيها pending تلقائياً
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'يرجى اختيار التصنيف',
            'category_id.exists'   => 'التصنيف المختار غير موجود',
            'name.required'        => 'اسم الخدمة مطلوب',
            'price.required'       => 'سعر الخدمة مطلوب',
            'price.min'            => 'السعر يجب أن يكون 0 أو أكثر',
            'images'          => 'الملف المرفق يجب أن يكون صورة',
        ];
    }
}
