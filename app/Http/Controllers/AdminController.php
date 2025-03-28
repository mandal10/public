<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\FreightAmount;
use App\Models\GarmentPreparationTime;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\Item;
use App\Models\Measurment;
use App\Models\MeasurmentTime;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Role;
use App\Models\Tailor;
use App\Models\User;
use App\Models\Vendor;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

use function PHPUnit\Framework\isEmpty;

class AdminController extends Controller
{
    use StatusTrait;

    # Bind User Model
    protected $user;

    # Bind User Model
    protected $role;

    # Bind User AuthInfo service
    protected $authinfo;

    # Bind LogServices
    protected $logServices;
 
    # Bind Controller Name
    protected $controller = "AdminController";

    public function __construct(User $user,Role $role,AuthInfo $authInfo,LogServices $logServices)
    {
        $this->user             = $user;
        $this->role             = $role;
        $this->authinfo         = $authInfo;
        $this->logServices      = $logServices;
    }

    public function login()
    {
        return view('layouts.login');
    }
    public function dashboard()
    {
        try{
            $user = Auth::user();
            return view('Admin.Dashboard.dashboard')->with([
                'user' => $user
            ]);
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
        $notification = [
         'message'    => 'An error occurred. Please try again later.',
         'alert-type' => 'error'
        ];
         return redirect()->back()->with($notification);
     }
    }
    public function AdminProfile()
    {
        try{
            $user = Auth::user();
            return view('Admin.AdminProfile.admin-profile')->with([
                'user' => $user
            ]);
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
        $notification = [
         'message'    => 'An error occurred. Please try again later.',
         'alert-type' => 'error'
        ];
         return redirect()->back()->with($notification);
     }
    }
 
 
  
  
    
   
    
  

   


   


    


   

    
    public function BillingReport()
    {
        return view('Admin.Reports.billing-report');
    }
    public function BillingReportCashListing()
    {
        return view('Admin.Reports.billing-report-cash-listing');
    }
  
   
}
