<?php 
namespace App\Services;

use Illuminate\Support\Facades\Log as FacadesLog;
use Log;

class LogServices{

    /**
     * @method Create Error log
     * @param
     * @return
     */ 
    public static function createInfoLog($details,$default ='MFD_Api')
    {
        FacadesLog::channel($default)->info($details); 
        return true;
    } 

    /**
     * @method Create Error log
     * @param
     * @return
     */ 
	public static function createErrorLog($details,$default ='MFD_Api')
	{
        
        FacadesLog::channel($default)->error($details); 
        return true ;
	} 

    /**
     * @method Create Warning log
     * @param
     * @return
     */ 
    public static function createWarningLog($details,$default ='MFD_Api')
    {
        FacadesLog::channel($default)->warning($details); 
        return true ;
    } 

}
?>