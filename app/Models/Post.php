<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',	
        'slug',	
        'image',
        'pdf',
        'body',	
        'body_text',
        'create_datetime',	
        'description',
        'meta_keywords',
        'meta_description',
        'status',
        'is_press_release',
        'created_by'
    ];

    public function tags(){
        return $this->hasMany(PostTag::class, 'post_id');
    }

    public function categories(){
        return $this->hasMany(PostCategory::class, 'post_id');
    }

    public function created_by_user(){
        return $this->belongsTo(User::class, 'created_by');
    }
}
