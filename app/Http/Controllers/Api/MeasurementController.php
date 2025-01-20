<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use App\Trait\StatusTrait;
use App\Services\LogServices;

class MeasurementController extends Controller
{
     use StatusTrait;
    protected $logServices;

    public function __construct(LogServices $logServices)
    {
        $this->logServices = $logServices;
    }
    

    public function mesurementCustomerList(){
       
    }
    
}
