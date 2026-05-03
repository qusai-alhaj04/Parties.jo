<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Database\Eloquent\Model;
#[Fillable(['user_id', 'service_id', 'rating', 'comment'])]
class Review extends Model
{
    public function user()
    {
        return $this->belongsto(User::class);
    }
    public function service()
    {
        return $this->belongsto(Service::class);
    }
}
