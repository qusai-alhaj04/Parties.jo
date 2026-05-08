<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        // ✅ service_provider أو admin
        return $user && in_array($user->role, ['service_provider', 'admin']);
    }

    public function rules(): array
    {
        return [
            'category_id' => 'sometimes|exists:categories,id',
            'name'        => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price'       => 'sometimes|numeric|min:0',
            'location'    => 'sometimes|string',
            'capacity'    => 'sometimes|integer|min:1',
            'features'    => 'nullable|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'sometimes|in:pending,approved,rejected', 
        ];
    }

    public function messages(): array
    {
        return [
            'price.min'    => 'السعر يجب أن يكون 0 أو أكثر',
            'capacity.min' => 'السعة يجب أن تكون على الأقل 1',
            'status.in'    => 'حالة الخدمة غير صحيحة',
        ];
    }
}
