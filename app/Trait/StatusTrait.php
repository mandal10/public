<?php 
namespace App\Trait;

trait StatusTrait{
   
    #Success code
    protected $success_code ="200";
    
    #Error code
    protected $error_code ="300";
    
    #Unauthenticat code
    protected $unauthenticated_code ="401";

    #Success message
    protected $success ="success";
    
    #Error message
    protected $error ="error";

    #Unauthenticat code
    protected $unauthenticated ="unauthenticated";

    #Application Name
    protected $appname = "mfdarzi_app";

    #base url
    protected $baseurl = "";
   
}
?> 