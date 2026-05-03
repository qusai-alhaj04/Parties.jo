<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

    #[Fillable(['first_name', 'last_name', 'email', 'password', 'phone', 'role', 'address'])]
    #[Hidden(['password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            
            'password' => 'hashed',
        ];
    }
    public function services()
    {
        return $this->hasMany(Service::class);
    } 
   
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    } 
   
    public function reviews()
    {
        return $this->hasMany(Review::class);
    } 
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    } 
   
}
