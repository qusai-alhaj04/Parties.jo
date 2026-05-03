<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['name', 'slug', 'description', 'images', 'status','section_type','section'])] 
class Category extends Model
{
    protected function casts(): array
    {
        return [
            'images' => 'array',
        ];
    }
   public function services()
    {
        return $this->hasMany(Service::class);
    }
}
