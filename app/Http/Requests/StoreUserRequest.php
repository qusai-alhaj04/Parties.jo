<?php
// StoreUserRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // هاي للأدمن بس — لو بدك تأمنها أكثر
        $user = $this->user();
        return $user && $user->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed', // ✅ أضفنا confirmed
            'phone'    => 'required|numeric|digits:10',
            'role'     => 'required|in:admin,customer,service_provider', // ✅ customer
            // ✅ حذفنا status — الكنترولر هو اللي بحددها
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'الاسم مطلوب',
            'email.required'     => 'البريد الإلكتروني مطلوب',
            'email.unique'       => 'البريد الإلكتروني مسجل مسبقاً',
            'password.required'  => 'كلمة المرور مطلوبة',
            'password.min'       => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'كلمة المرور غير متطابقة',
            'phone.digits'       => 'رقم الهاتف يجب أن يكون 10 أرقام',
            'role.in'            => 'الدور المختار غير صحيح',
        ];
    }
}