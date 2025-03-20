<?php

namespace App\Http\Controllers\Web\REportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\Tailor;
use App\Models\User;
use App\Services\LogServices;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class FactoryHeadReportController extends Controller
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
 
      #Bind order Model
      protected $order;

      #Bind Tailor Model
      protected $tailor;
 
      #Bind the class Name as controller name
      protected $controller = "FactoryHeadReportController";
      
      public function __construct(LogServices $logServices,Role $role,User $user,OrderDetail $orderDetail,OrderItemStatus $orderItemStatus,Order $order,Tailor $tailor)
      {
          $this->logServices     = $logServices;
          $this->role            = $role;
          $this->user            = $user;
          $this->orderDetail     = $orderDetail;
          $this->orderItemStatus = $orderItemStatus;
          $this->order           = $order;
          $this->tailor          = $tailor;
      }
    /**
     * @method helps to get FactoryHead report(GET)
     * @param request
     * @return 
     */
    public function FactoryHead(Request $request)
    {
        try{
            return view('Admin.Reports.factoryHead.factory-head');
        }catch(\Throwable $e) {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in FactoryHead()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get FactoryHead Tailor report(GET)
     * @param request
     * @return DataTable
     */
    public function FactoryHeadTailor(Request $request)
    {
        try{
            return view('Admin.Reports.factoryHead.factory-head-tailor-report');
        }catch(\Throwable $e) {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in FactoryHeadTailor()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
      /**
     * @method helps to get FactoryHead Alteration report(GET)
     * @param request
     * @return DataTable
     */
    public function FactoryHeadAlteration(Request $request)
    {
        try{
            return view('Admin.Reports.factoryHead.factory-head-alteration-report');
        }catch(\Throwable $e) {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in FactoryHeadAlteration()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to render partial views
     */
    public function renderPartialView(Request $request)
    {
        try{

            if($request->id == "alteration")
            {
                $table_view = view('Admin.Reports.factoryHead.alterationPartial')->render();
                return response()->json(['status' => true, 'id' => 'alteration', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Admin.Reports.factoryHead.tailorPartial')->render();
                return response()->json(['status' => true, 'id' => 'tailor', 'table_view' => $table_view]);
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

    /**
     * @method helps to make tailor report (GET)
     * @param request
     * @return DataTable
     */
    public function tailorReportData(Request $request)
    {
        try{
            $allTailors = $this->tailor->with(['getItemDetail','getIncentive'])
                ->withSum('getIncentive as t_stich_amount','tailor_amount')
                ->withSum(['getIncentive as t_advance_amount' => function($q){
                    $q->where('comment','Advance')->where('transaction_type',2);
                }],'amount')
                ->withSum(['getIncentive as t_amount' => function($q1){
                    $q1->where('comment','Incentive')->where('transaction_type',1);
                }],'amount')
                ->withCount('getItemDetail as article_count');

                $totalAmount        = number_format($allTailors->get()->sum('t_amount'), 2);
                $totalStichAmount   = number_format($allTailors->get()->sum('t_stich_amount'), 2);
                $totalExtraAmount   = number_format($allTailors->get()->sum('extra_amount'), 2);
                $totalAdvanceAmount = number_format($allTailors->get()->sum('t_advance_amount'), 2);
                $totalBalanceAmount = number_format($allTailors->get()->sum('balance'), 2);
       
                if($request->ajax())
                {
                   $tailorReports =  DataTables::of($allTailors)
                   ->editColumn('t_stich_amount',function($row)
                   {
                        return " ₹".number_format($row->t_stich_amount);
                   })
                   ->editColumn('t_advance_amount',function($row)
                   {
                        return " ₹".number_format($row->t_advance_amount);
                   })
                   ->editColumn('t_amount',function($row)
                   {
                        return " ₹".number_format($row->t_amount);
                   })
                   ->editColumn('extra_amount',function($row)
                   {
                        return " ₹".number_format($row->extra_amount);
                   })
                   ->addColumn('action',function($row){
                    return '  <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="'. route('factory-head-tailor-report',[$row->slug]) .'">
                                    <img src="'. url('/assets/images/view-icon.svg') .'"
                                        alt="view-icon">
                                </a>
                            </div>';
                   })
                   ->with(['t_amount' => $totalAmount,'totalStichAmount' => $totalStichAmount,'totalExtraAmount' => $totalExtraAmount,'totalAdvanceAmount' => $totalAdvanceAmount,'totalBalanceAmount' => $totalBalanceAmount])
                   ->rawColumns(['action','t_stich_amount','t_advance_amount','t_amount','extra_amount'])
                       ->make(true);
                   return $tailorReports;
                }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in tailorReportData()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

}
