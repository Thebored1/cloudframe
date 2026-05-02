<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait CheckPermission
{
   
    public function hasPermission($slug)
    {
       
        $permissions = $this->role->permissions->pluck('slug')->toArray();
        
        if(is_array($slug)){

            if(count(array_intersect($permissions, $slug)) > 0){
                return true;
            }

        }else{
            
            if (in_array($slug, $permissions)){
                return true;
            }
        }
          
        
         return false;
    }

    public function isAdmin()
    {
        
        if($this->role->is_admin == 1){
            return true;
        }
        
        return false;
    }

    public function isAuthorized($slug){

        if($this->isAdmin()){

            return true;

        }else{

            if($this->hasPermission($slug)){

                return true;

            }
        }
        
        return false;
    }
	
	

}