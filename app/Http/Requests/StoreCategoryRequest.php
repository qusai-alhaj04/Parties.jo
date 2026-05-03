<?php
// StoreCategoryRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'images'      => 'nullable|string',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'section' => 'required|in:groom,bride,client',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'اسم التصنيف مطلوب',
            //'status.in'        => 'حالة التصنيف يجب أن تكون active أو inactive',
            'images'   => 'يجب أن تكون الصورة ملف صورة صحيح',
            'images.*.max'     => 'حجم الصورة يجب أن لا يتجاوز 2MB',
            'images.*.mimes'   => 'صيغة الصورة يجب أن تكون jpeg أو png أو jpg',
        ];
    }
}
