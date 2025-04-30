<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\Incentive;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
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

    #Bind Incentive Model
    protected $incentive;

    #controller name
    protected $controller = "SalesmanReportController";

    public function __construct(User $user,LogServices $logServices,Role $role,Order $order,Incentive $incentive)
    {
        $this->logServices = $logServices;
        $this->user        = $user;
        $this->role        = $role;
        $this->order       = $order;
        $this->incentive   = $incentive;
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
            $salesmanData  = isset($salesmanRoleId) ? $this->user->with(['getOrders' => function($q){
                                                                            $q->whereNotNull('customer_id');
                                                                        }])->where('role_id',$salesmanRoleId) : [];
            if(isset($request->fromDate) && isset($request->toDate))
            {   
                $salesmanData = $salesmanData->whereDate('created_at', '>=',$request->fromDate)
                                                                 ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax())
            {
              $salesman = DataTables::of($salesmanData)
              ->addColumn('total_order',function($row){
                return isset($row->getOrders) ? $row->getOrders->count() : 0;
              })
              ->addColumn('total_amount',function($row)
              {
                return isset($row->getOrders) ? " ₹" . number_format($row->getOrders->sum('total_payment'),2) : 0;
              })
              ->addColumn('action',function($row){
                return '<div class="table_view_icon">
                            <a class="view_icon_table" title="View" href="'.route('salesman-report-list',['id' => $row->slug]).'">
                                <img src="'. url('/assets/images/view-icon.svg') .'"
                                    alt="view-icon"></a>
                        </div>';
              })
              ->rawColumns(['total_order','total_amount','action'])
              ->make(true);
              return $salesman;
            }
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
    public function SalesmanReportList($salesmanSlug,Request $request)
    {
        try{
            $salesman = $this->user->firstWhere('slug',$salesmanSlug);
            if(!$salesman)
            {
                $notification = [
                    'message'    => "Salesman not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
            $orderRelatedToSalesman = $this->order->whereHas('customer')->with('customer')->where('added_by',$salesman->id);
            if(isset($request->fromDate) && isset($request->toDate))
            {   
                $orderRelatedToSalesman = $orderRelatedToSalesman->whereDate('created_at', '>=',$request->fromDate)
                                                                 ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax())
            {
                $allOrder = DataTables::of($orderRelatedToSalesman)
                           ->editColumn('created_at',function($row){
                                return date('d-m-Y',strtotime($row->created_at));
                           })
                           ->addColumn('customer_id',function($row){
                             return isset($row->customer) ? $row->customer->customer_id : 'NA';
                           })
                           ->editColumn('advance_payment',function($row){
                             return isset($row->advance_payment) ? " ₹".number_format($row->advance_payment) : '---';
                           })
                           ->editColumn('total_payment',function($row){
                            return isset($row->total_payment) ? " ₹".number_format($row->total_payment) : '---';
                          })
                           ->addColumn('customer_name',function($row){
                             return isset($row->customer) ? $row->customer->name : 'NA';
                           })
                           ->addColumn('delivery_date',function($row){
                            return isset($row->delivery_date) ? date('d-m-Y',strtotime($row->delivery_date)) : 'NA';
                          })
                           ->rawColumns(['created_at','customer_id','customer_name','advance_payment','delivery_date','total_payment'])
                           ->make(true);
                return $allOrder;
            }
            return view('Admin.Reports.Salesman.salesman-report-list')->with(['salesman' => $salesman]);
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
     * @method helps to fetch salesman incentive (GET)
     * @param request
     * @return dataTable
     */
    public function SalesmanIncentiveReport(Request $request)
    {
        try{
            $incentives = $this->incentive->where(['type' => 2,'order_type' => 1])->with('beneficiaryInfo')->distinct('beneficiary_id')->groupBy('beneficiary_id');
            if(isset($request->fromDate) && isset($request->toDate))
            {   
                $incentives = $incentives->whereDate('created_at', '>=',$request->fromDate)
                                                                 ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax())
            {
                $incentivesData = DataTables::of($incentives)
                ->addColumn('name',function($row){
                    return isset($row->beneficiaryInfo) ? $row->beneficiaryInfo->name : 'NA';
                })
                ->editColumn('amount',function($row){
                    return '<td class="text_green_td">₹'.$this->incentive->where(['transaction_type' => 1,'beneficiary_id' => $row->beneficiary_id])->sum('amount').'</td>';
                })
                ->addColumn('paid_amount',function($row){
                    return '<td class="text_red_td">₹'.$this->incentive->where(['transaction_type' => 2,'beneficiary_id' => $row->beneficiary_id])->sum('amount').'</td>' ;
                })
                ->addColumn('balance',function($row){
                    return isset($row->beneficiaryInfo) ? $row->beneficiaryInfo->balance : 0;
                })
                ->addColumn('action',function($row){
                    return  '<div class="table_view_icon">
                                <a class="view_icon_table" title="View" href="'.route('salesman-incentive-list',['id'=> $row->beneficiaryInfo->slug]).'">
                                    <img src="'. url('/assets/images/view-icon.svg') .'"
                                        alt="view-icon"></a>
                            </div>';
                })
                ->rawColumns(['name','amount','paid_amount','balance','action'])
                ->make(true);
                return $incentivesData;
            }
            return view('Admin.Reports.Salesman.salesman-incentive-report');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in SalesmanIncentiveReport()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to fetch salesman incentive (GET)
     * @param request
     * @return dataTable
     */
    public function SalesmanIncentiveReportList($salesmanAsUserSlug,Request $request)
    {
        try{
            $salesman = $this->user->firstWhere('slug',$salesmanAsUserSlug);
            if(!$salesman)
            {
                $notification = [
                    'message'    => "Salesman not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
           $allOrdersOfSalesman =  $this->order->with('getIncentive','customer:customer_id,id')->where('added_by',$salesman->id);
           if(isset($request->fromDate) && isset($request->toDate))
           {   
               $allOrdersOfSalesman = $allOrdersOfSalesman->whereDate('created_at', '>=',$request->fromDate)
                                                            ->whereDate('created_at','<=',$request->toDate);
           }
           if($request->ajax())
           {
              $relateOrders = DataTables::of($allOrdersOfSalesman)
              ->addColumn('customer_id',function($row){
                return isset($row->customer) ? $row->customer->customer_id : 'NA';
              })
              ->addColumn('amount',function($row){
                  return isset($row->getIncentive) ? (($row->getIncentive->transaction_type == 1) ? '<td class="text_green_td">'." ₹".number_format($row->getIncentive->amount).'</td>' : 0)  : 0;
              })
              ->editColumn('advance_payment',function($row){
                return isset($row->advance_payment) ? " ₹".number_format($row->advance_payment) : '---';
              })
              ->editColumn('total_payment',function($row){
                return isset($row->total_payment) ? " ₹".number_format($row->total_payment) : '---';
              })
              ->addColumn('status',function($row){
                return isset($row->getIncentive) && $row->getIncentive->status == 0 ? '<p class="td_status">Pending</p>' : '<p class="paid_status">Paid</p>';
              })
              ->rawColumns(['customer_id','status','customer_id','amount','advance_payment','total_payment'])
                              ->make(true);
              return $relateOrders;
           }
            return view('Admin.Reports.Salesman.salesman-incentive-report-list')->with(['salesman' => $salesman]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in SalesmanIncentiveReportList()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
}
