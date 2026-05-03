<?php
// UpdateUserRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|string|max:255',
            'last_name'  => 'sometimes|string|max:255',
            'email'    => 'sometimes|email|unique:users,email,' . $this->route('user'),
            'password' => 'sometimes|min:8|confirmed',
            'phone'    => 'sometimes|numeric|digits:10',
            'role'     => 'sometimes|in:admin,customer,service_provider',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'       => 'البريد الإلكتروني مسجل مسبقاً',
            'password.min'       => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'كلمة المرور غير متطابقة',
            'phone.digits'       => 'رقم الهاتف يجب أن يكون 10 أرقام',
            'role.in'            => 'الدور المختار غير صحيح',
            'status.in'          => 'الحالة غير صحيحة',
        ];
    }
}
