<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\LogServices;
use Illuminate\Http\Request;

class TransportController extends Controller
{

     # Bind LogServices
     protected $logServices;
     
     #Bind Transport Model
     protected $transport;

     protected $controller = "TransportController";

     public function __construct(LogServices $logServices)
     {
        $this->logServices = $logServices;
     }
    /**
     * @method helps to get index page of transport (GET)
     * @param request
     * @return DataTable
     */
    public function index(Request $request)
    {

    }
     /**
     * @method helps to get add page of transport (GET)
     * @param request
     * @return 
     */
    public function addTransport(Request $request)
    {

    }
     /**
     * @method helps to get edit page of transport (GET)
     * @param transportSlug
     * @return 
     */
    public function editTransport(Request $request)
    {

    }
}
