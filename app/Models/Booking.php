<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'service_id', 'booking_date', 'booking_time', 'total_price', 'notes', 'guest_count', 'payment_status', 'status','rejection_reason'])]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
        ];
    }
    public function user()
    {
        return $this->belongsto(User::class);
    }
    public function service()
    {
        return $this->belongsto(Service::class);
    }
}
