<?php 
namespace App\Services;

use Illuminate\Support\Str;
use Hash;
use Carbon\Carbon;

class SlugServices{
   
    /**
     * @method Create Small Slug
     * @param
     * @return Small Slug
     */ 
    public static function smallSlug()
    {
        return Str::random(15);
    }
    
    /**
     * @method Create Medium Slug
     * @param
     * @return Medium Slug
     */ 
    public static function mediumSlug()
    {
    	return Str::random(25);
    }
    
    /**
     * @method Create Large Slug
     * @param
     * @return Large Slug
     */ 
    public static function largeSlug()
    {
        return Str::random(35);
    }
    
    /**
     * @method Create Large Slug
     * @param
     * @return very Large Slug
     */ 
    public static function veryLargeSlug()
    {
        return Str::random(80);
    }

    
    /**
     * @method
     * @param
     * @return
     */
    public static function createCompanyKey()
    {
       return "MFD-".Str::random(9);
    }

    
    /**
     * @method Get current year
     * @param 
     * @return
     */
    public static function getCurrentYear()
    {
        return Carbon::now()->format('Y');
    }
    

    /**
     * @method Get current date
     * @param 
     * @return
     */
    public static function getCurrentDate()
    {
        return Carbon::now()->format('Y-m-d');
    }

}

?>