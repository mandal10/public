<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SalesmanReportController extends Controller
{
    #Bind User Model
    protected $user;

    #Bind LogServices
    protected $logServices;

    #Bind Role Model
    protected $role;

    #Bind Order model
    protected $order;

    #controller name
    protected $controller = "SalesmanReportController";

    public function __construct(User $user,LogServices $logServices,Role $role,Order $order)
    {
        $this->logServices = $logServices;
        $this->user        = $user;
        $this->role        = $role;
        $this->order       = $order;
    }
    /**
     * @method helps to get salesman List(GET)
     * @param
     * @return 
     */
    public function SalesmanReport(Request $request)
    {
        try{
            $salesmanRoleId = $this->role->whereRaw('LOWER(name) = ?', ['salesman'])->value('id');
            if(!$salesmanRoleId)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                 return redirect()->back()->with($notification);
            }
            $allSalesmanIds    = isset($salesmanRoleId) ? $this->user->where('role_id',$salesmanRoleId)->pluck('id')->toArray() : [];
            $salesmanData      = isset($salesmanRoleId) ? $this->user->where('role_id',$salesmanRoleId)->get() : [];
            
            dd($salesmanData);
            $salesmanOrders  = $this->order->with('salesman')->whereIn('added_by',$allSalesmanIds);
            if($request->ajax())
            {
                DataTables::of($salesmanOrders)->make(true);
            }
            
            // dd($orders);
                dd($allSalesman,$orders);



            return view('Admin.Reports.Salesman.salesman-report');
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
             return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get salesmanReport List(GET)
     * @param
     * @return 
     */
    public function SalesmanReportList()
    {
        try{
            return view('Admin.Reports.Salesman.salesman-report-list');
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
             return redirect()->back()->with($notification);
        }
    }
}
