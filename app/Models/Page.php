<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    public function categories()
    {
        return $this->hasMany(PageCategory::class, 'page_id');
    }
}
