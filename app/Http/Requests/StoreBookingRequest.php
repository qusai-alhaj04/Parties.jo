<?php
// StoreBookingRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && $user->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'service_id'   => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'nullable|date_format:H:i',
            'notes'        => 'nullable|string',
            'guest_count'  => 'nullable|integer|min:1',
            
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required'         => 'يرجى اختيار الخدمة',
            'service_id.exists'           => 'الخدمة المختارة غير موجودة',
            'booking_date.required'       => 'يرجى تحديد تاريخ الحجز',
            'booking_date.after_or_equal' => 'لا يمكن الحجز بتاريخ سابق لليوم',
            'guest_count.min'             => 'عدد الضيوف يجب أن يكون على الأقل 1',
        ];
    }
}
