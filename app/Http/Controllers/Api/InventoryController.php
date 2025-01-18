<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory;

class InventoryController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Inventory
    protected $inventory;

    #Bind the Model SlugServices
    protected $slugServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory,SlugServices $slugServices)
    {
        $this->inventory       = $inventory;
        $this->slugServices    = $slugServices;
        $this->logServices     = $logServices;
    }
}
