<?php
// UpdateCategoryRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'        => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'images'      => 'sometimes|string',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'section' => 'sometimes|in:groom,bride,client',
        ];
    }

    public function messages(): array
    {
        return [
            'status.in'      => 'حالة التصنيف يجب أن تكون active أو inactive',
            'images'   => 'يجب أن تكون الصورة ملف صورة صحيح',
            'images.*.max'   => 'حجم الصورة يجب أن لا يتجاوز 2MB',
            'images.*.mimes' => 'صيغة الصورة يجب أن تكون jpeg أو png أو jpg',
        ];
    }
}
