<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

   public static function search($query){
      if(!is_null($query) && $query != ''){
          $str = '%'.$query.'%';
      }
       return self::whereRaw("CONCAT(`name`, `slug`) LIKE ?", $str)->with(['permissions'])->paginate();
    }

    protected $fillable = [
      'name',
      'slug',
      'is_admin',
      'created_by'
   ];

    public function permissions() {

        return $this->belongsToMany(Permission::class,'roles_permissions');
            
     }
     
     public function users() {
     
        return $this->hasMany(User::class,'role_id');
            
     }
}
