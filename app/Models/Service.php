<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

#[Fillable(['user_id', 'category_id', 'name', 'slug', 'description', 'price', 'location', 'capacity', 'features', 'images', 'logo', 'status', 'reject_reason_admin'])]

class Service extends Model
{
    use HasFactory, Notifiable;
    protected function casts(): array
    {
        //التحويل عشان مصفوفة الصور 
        return [
            'images'   => 'array',
            'features' => 'array',
        ];
    }
    public function user ()
    {
        return $this->belongsTo(User::class);
    }
    public function category ()
    {
        return $this->belongsto(Category::class);
    }

    
    public function bookings ()
    {
        return $this->hasMany(Booking::class);
    }
    public function reviews ()
    {
        return $this->hasMany(Review::class);
    }
    public function favorites ()
    {
        return $this->hasMany(Favorite::class);
    }
    
}
