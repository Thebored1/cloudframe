<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'parent_category_id',
        'description',
        'image',
        'created_by'
    ];

    public function parent_category(){
        return $this->belongsTo(Category::class, 'parent_category_id');
    }

    public function children(){
        return $this->hasMany(Category::class, 'parent_category_id');
    }

    public function children_recursive(){
        return $this->children()->with('children_recursive');
    }
	
	
}
