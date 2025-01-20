<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InventoryController extends Controller
{
    //Bind the Inventory Mdel
    protected $inventory;

    public function __construct(Inventory $inventory)
    {
        $this->inventory = $inventory;
    }
    public function inventoryUpdate($slug)
    {
        try{
            
         }catch(\Exception $e){
             Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->withErrors($notification);
         }
    }
}
