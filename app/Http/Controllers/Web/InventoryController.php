<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InventoryController extends Controller
{
    //Bind the Inventory Mdel
    protected $inventory;

    #Bind the log services
    protected $logServices;

    // controller name
    protected $controller = "InventoryController";

    public function __construct(Inventory $inventory,LogServices $logServices)
    {
        $this->inventory          = $inventory;
        $this->logServices        = $logServices;
    }

    public function inventoryUpdate($slug)
    {
        try{
            
         }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->withErrors($notification);
         }
    }
}
