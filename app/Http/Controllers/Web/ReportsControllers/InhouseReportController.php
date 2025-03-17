<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Yajra\DataTables\Facades\DataTables;

class InhouseReportController extends Controller
{
     #Bind LogServices
     protected $logServices;

     #Bind Role Model
     protected $role;
 
     #Bind Role Model
     protected $user;
 
     #Bind orderDetail
     protected $orderDetail;
 
     #Bind order item status model
     protected $orderItemStatus;

     #Bind the class Name as controller name
     protected $controller = "InhouseReportController";
     
     public function __construct(LogServices $logServices,Role $role,User $user,OrderDetail $orderDetail,OrderItemStatus $orderItemStatus)
     {
         $this->logServices     = $logServices;
         $this->role            = $role;
         $this->user            = $user;
         $this->orderDetail     = $orderDetail;
         $this->orderItemStatus = $orderItemStatus;
     }
    /**
     * @method helps to get the inhouse reports
     */
    public function Inhouse()
    {
        try{
            return view('Admin.Reports.inhouse.inhouse');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get the detail page of non expiry delivery (GET)
     * @param orderSlug
     * @return view
     */
    public function InhouseNonExpiryView()
    {
        try{
            return view('Admin.Reports.inhouse.inhouse-non-expiry-view');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get the detail page of expiry delivery (GET)
     * @param orderSlug
     * @return view
     */
    public function InhouseExpiryView()
    {
        try{
            return view('Admin.Reports.inhouse.inhouse-expiry-view');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
       /**
     * @method helps to render partial view of expiery and non expiry tab (GET)
     * @param request
     * @return view
     */
    public function renderPartialView(Request $request)
    {
        try{
       
            if($request->id == "expiry")
            {
                $table_view = view('Admin.Reports.inhouse.partialExpiryView')->render();
                return response()->json(['status' => true, 'id' => 'expiry', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Admin.Reports.inhouse.partialNonExpiryView')->render();
                return response()->json(['status' => true, 'id' => 'non_expiry', 'table_view' => $table_view]);
            }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in renderPartialView()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
}
