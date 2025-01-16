<?php 
namespace App\Services;

use Log;

class LogServices{

    /**
     * @method Create Error log
     * @param
     * @return
     */ 
    public static function createInfoLog($details)
    {
        Log::channel('MFD_Api')->info($details); 
        return true;
    } 

    /**
     * @method Create Error log
     * @param
     * @return
     */ 
	public static function createErrorLog($details)
	{
        
        Log::channel('MFD_Api')->error($details); 
        return true ;
	} 

    /**
     * @method Create Warning log
     * @param
     * @return
     */ 
    public static function createWarningLog($details)
    {
        Log::channel('MFD_Api')->warning($details); 
        return true ;
    } 
}
?>