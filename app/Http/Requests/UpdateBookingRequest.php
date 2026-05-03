<?php
// UpdateBookingRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user !== null;
    }

    public function rules(): array
    {
        return [
            'booking_date'   => 'sometimes|date|after_or_equal:today',
            'booking_time'   => 'nullable|date_format:H:i',
            'notes'          => 'sometimes|string',
            'guest_count'    => 'sometimes|integer|min:1',  
            'status'         => 'sometimes|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|required_if:status,rejected|string|max:1000',
            'payment_status' => 'sometimes|in:unpaid,deposit_paid,fully_paid',
        ];
    }

    public function messages(): array
    {
        return [
            'booking_date.after_or_equal' => 'لا يمكن الحجز بتاريخ سابق لليوم',
            'guest_count.min'             => 'عدد الضيوف يجب أن يكون على الأقل 1',
            'status.in'                   => 'حالة الحجز غير صحيحة',
            'payment_status.in'           => 'حالة الدفع غير صحيحة',
        ];
    }
}
