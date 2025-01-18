<?php 
namespace App\Services;
use Illuminate\Support\Facades\Auth;

class ApiMaskedServices{
   
    /**
     * @method
     * @param
     * @return
     */
    public static function userId()
    {
       return Auth::guard('api')->user()->id;
    }
}

?>