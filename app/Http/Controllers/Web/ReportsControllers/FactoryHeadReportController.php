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
use App\Trait\StatusTrait;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class FactoryHeadReportController extends Controller
{
     use StatusTrait;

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
    public function FactoryHeadTailor(Request $request,$tailorSlug)
    {
        try{
            $tailor = $this->tailor->firstWhere('slug',$tailorSlug);
            if(!$tailor)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => "Tailor not found !!"
                ];
                return redirect()->back()->with($notification);
            }
            $orderItemsInfo = $this->orderDetail->with('tailorIncentive','getOrder:id,order_no,customer_id,added_by','getGarments:id,name','getOrder.getCustomer:customer_id,id,name,contact,customer_id','getOrder.salesman')->where('assign_to',$tailor->id);
            if(isset($request->fromDate) && isset($request->toDate))
            {
                $orderItemsInfo = $orderItemsInfo->whereDate('created_at','>=',$request->fromDate)
                                                     ->whereDate('created_at','<=',$request->toDate);
            }  
            if($request->ajax())
            {
               $tailorReport =  DataTables::of($orderItemsInfo)
                                ->editColumn('order_no',function($row){
                                                    return isset($row->getOrder) ? $row->getOrder->order_no : '---';
                                                })
                                                ->editColumn('item_name',function($row){
                                                    return isset($row->getGarments) ? $row->getGarments->name : '---';
                                                })
                                                ->editColumn('customer_id',function($row){
                                                    return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->customer_id : '---';
                                                })
                                                ->editColumn('customer_name',function($row){
                                                    return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->name : '---';
                                                })
                                                ->editColumn('salesman',function($row){
                                                    return isset($row->getOrder->salesman) ? $row->getOrder->salesman->name : '---';
                                                })
                                                ->editColumn('stitching_amount',function($row){
                                                    return isset($row->tailorIncentive) ? " ₹". number_format($row->tailorIncentive->tailor_amount,2) : " ₹". 0;
                                                })
                                                ->editColumn('article_extra_amount',function($row){
                                                    return isset($row->tailorIncentive) ? " ₹". number_format($row->tailorIncentive->tailor_article_amount,2) : " ₹". 0;
                                                })
                                                ->editColumn('extra_amount',function($row){
                                                    return isset($row->tailorIncentive) ? " ₹". $row->tailorIncentive->tailor_extra_amount : " ₹". 0;
                                                })
                                                ->addColumn('design_image',function($row){
                                                    $html = '<div class="Trial_Image set_img">';
                                                    if (isset($row->garment_photo) && !empty($row->garment_photo) && (is_array($row->garment_photo) || str()->isJson($row->garment_photo)) && ($row->garment_photo != "null")) {
                                                        foreach (json_decode($row->garment_photo, true) as $image) {
                                                            $html .= '<img class="Design_Image_td" src="'. $this->imageBaseurl.$image .'" alt="Design Image" onclick="imageEnlarge(this.src)" style="cursor: pointer" >';
                                                                }
                                                            } else {
                                                                $html .= 'No Images';
                                                            }
                                                            $html .= '</div>';
                                                    
                                                    return $html;
                                                 })
                                       ->rawColumns(['item_name','customer_id','customer_name','salesman','design_image','stitching_amount','article_extra_amount','extra_amount'])
                                       ->make(true);
               return $tailorReport;
            }
            return view('Admin.Reports.factoryHead.factory-head-tailor-report')->with(['tailor' => $tailor]);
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
    public function FactoryHeadAlteration(Request $request,$alterationManAsUserSlug)
    {
        try{
            $userAsAlteration = $this->user->firstWhere('slug',$alterationManAsUserSlug);
            if(!$userAsAlteration)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => "Alteration Man not found!!"
                ];
                return redirect()->back()->with($notification);
            }
            $orderDetailInfos = $this->orderDetail->with('getOrder:id,order_no,customer_id,added_by','getGarments:id,name','getOrder.getCustomer:customer_id,id,name,contact,customer_id','getOrder.salesman')->where('altration_assign_to',$userAsAlteration->id);
            if(isset($request->fromDate) && isset($request->toDate))
            {
                $orderDetailInfos = $orderDetailInfos->whereDate('created_at','>=',$request->fromDate)
                                                     ->whereDate('created_at','<=',$request->toDate);
            }  
            if($request->ajax())
            {
                $alterationReport =  DataTables::of($orderDetailInfos)
                ->editColumn('order_no',function($row){
                                    return isset($row->getOrder) ? $row->getOrder->order_no : '---';
                                })
                                ->addColumn('item_name',function($row){
                                    return isset($row->getGarments) ? $row->getGarments->name : '---';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->customer_id : '---';
                                })
                                ->addColumn('customer_name',function($row){
                                    return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->name : '---';
                                })
                                ->addColumn('salesman',function($row){
                                    return isset($row->getOrder->salesman) ? $row->getOrder->salesman->name : '---';
                                })
                                ->addColumn('design_image',function($row){
                                    $html = '<div class="Trial_Image">';
                                    if (isset($row->garment_photo) && !empty($row->garment_photo) && (is_array($row->garment_photo) || str()->isJson($row->garment_photo)) && ($row->garment_photo != "null")) {
                                        foreach (json_decode($row->garment_photo, true) as $image) {
                                            $html .= '<img class="Design_Image_td" src="'. $this->imageBaseurl.$image .'" alt="Design Image">';
                                                }
                                            } else {
                                                $html .= 'No Images';
                                            }
                                            $html .= '</div>';
                                    
                                    return $html;
                                 })
                       ->rawColumns(['item_name','customer_id','customer_name','salesman','design_image'])
                       ->make(true);
               return $alterationReport;
            }
            return view('Admin.Reports.factoryHead.factory-head-alteration-report')->with(['userAsAlteration' => $userAsAlteration]);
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
            $searchValue = $request->input('search.value');

            $allTailors = $this->tailor->with(['getItemDetail','getIncentive'])
                ->withSum('getIncentive as t_stich_amount','tailor_amount')
                ->withSum(['getIncentive as t_advance_amount' => function($q){
                    $q->where('transaction_type',2);
                }],'amount')
                ->withSum('getIncentive as tail_extra_amount','tailor_extra_amount')
                ->withSum('getIncentive as t_article_amount','tailor_article_amount')
                ->withSum(['getIncentive as t_amount' => function($q1){
                    $q1->where('transaction_type',1);
                }],'amount')
                ->withCount('getItemDetail as article_count');

                if(isset($request->fromDate) && isset($request->toDate))
                {
                    $allTailors = $allTailors->whereDate('created_at','>=',$request->fromDate)
                                             ->whereDate('created_at','<=',$request->toDate);
                }   
                $result      = $allTailors->get();

                if(isset($searchValue))
                {
                    $result  = $allTailors->where('name','like',"%{$searchValue}%")->get();
                }

                $totalAmount              = number_format($result->sum('t_amount'), 2);
                $totalStichAmount         = number_format($result->sum('t_stich_amount'), 2);
                $totalExtraAmount         = number_format($result->sum('tail_extra_amount'), 2);
                $totalAdvanceAmount       = number_format($result->sum('t_advance_amount'), 2);
                $totalBalanceAmount       = number_format($result->sum('balance'), 2);
                $totalExtraArticleAmount  = number_format($result->sum('t_article_amount'), 2);


       
                if($request->ajax())
                {
                   $tailorReports =  DataTables::of($allTailors)
                   ->addColumn('t_stich_amount',function($row)
                   {
                        return " ₹".number_format($row->t_stich_amount);
                   })
                   ->addColumn('article_count',function($row){
                    return $row->article_count;
                   })
                   ->addColumn('t_advance_amount',function($row)
                   {
                        return " ₹".number_format($row->t_advance_amount);
                   })
                   ->addColumn('t_amount',function($row)
                   {
                        return " ₹".number_format($row->t_amount);
                   })
                   ->addColumn('extra_amount',function($row)
                   {
                        return " ₹".number_format($row->tail_extra_amount);
                   })
                    ->addColumn('t_article_extra_amount',function($row)
                    {
                        return " ₹".number_format($row->t_article_amount);
                    })
                   ->addColumn('action',function($row){
                    return '  <div class="table_view_icon">
                                <a class="view_icon_table" title="View"
                                    href="'. route('factory-head-tailor-report',[$row->slug]) .'">
                                    <img src="'. url('/assets/images/view-icon.svg') .'"
                                        alt="view-icon">
                                </a>
                            </div>';
                   })
                   ->with(['t_amount' => $totalAmount,'totalStichAmount' => $totalStichAmount,'totalExtraAmount' => $totalExtraAmount,'totalAdvanceAmount' => $totalAdvanceAmount,'totalBalanceAmount' => $totalBalanceAmount,'totalExtraArticleAmount' => $totalExtraArticleAmount])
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

     /**
     * @method helps to make alteration report (GET)
     * @param request
     * @return DataTable
     */
    public function alterationReportData(Request $request)
    {
        try{
            $searchValue      = $request->input('search.value');
            $alterationRole   = $this->role->whereRaw('LOWER(name) = (?)', [strtolower('Alteration')])->first();
            $allAlterationMan = $this->user->with('getAlterationOrderDetail','getIncentive')
                                            ->withSum(['getIncentive as t_advance_amount' => function($q){
                                                $q->where('transaction_type',2)->where('type',3);
                                            }],'amount')
                                            ->withSum(['getIncentive as t_amount' => function($q1){
                                                $q1->where('transaction_type',1)->where('type',3);
                                            }],'amount')
                                            ->where('role_id',$alterationRole->id);

            if(isset($request->fromDate) && isset($request->toDate))
            {
                $allAlterationMan = $allAlterationMan->whereDate('created_at','>=',$request->fromDate)
                                                     ->whereDate('created_at','<=',$request->toDate);
            }  

            $result      = $allAlterationMan->get();
            if(isset($searchValue))
            {
                $result  = $allAlterationMan->where('name','like',"%{$searchValue}%")->get();
            }

            $totalAmount        = number_format($result->sum('t_amount'), 2);
            $totalAdvanceAmount = number_format($result->sum('t_advance_amount'), 2);
            $totalBalanceAmount = number_format($result->sum('balance'), 2);

            if($request->ajax())
            {
               $alterationData =  DataTables::of($allAlterationMan)
                                                ->addColumn('article_count',function($row){
                                                       return isset($row->getAlterationOrderDetail) ? sizeof($row->getAlterationOrderDetail) : '---';
                                                })
                                                ->addColumn('t_amount',function($row){
                                                    return isset($row->t_amount) ? " ₹". $row->t_amount : " ₹". 0;
                                                })
                                                ->addColumn('t_advance_amount',function($row){
                                                    return isset($row->t_advance_amount) ? " ₹". $row->t_advance_amount : " ₹". 0;
                                                })
                                                ->addColumn('balance',function($row){
                                                    return isset($row->balance) ? " ₹". $row->balance : " ₹". 0;
                                                })
                                                ->addColumn('action',function($row){
                                                    return '  <div class="table_view_icon">
                                                                    <a class="view_icon_table" title="View"
                                                                        href="'. route('factory-head-alteration-report',$row->slug) .'">
                                                                        <img src="'. url('/assets/images/view-icon.svg') .'"
                                                                            alt="view-icon">
                                                                    </a>
                                                                </div>';
                                                })
                                                ->with(['t_amount' => $totalAmount,'totalAdvanceAmount' => $totalAdvanceAmount,'totalBalanceAmount' => $totalBalanceAmount])
                                                ->rawColumns(['article_count','action','t_amount','t_advance_amount','balance'])
                                                ->make(true);
               return $alterationData;
            }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in alterationReportData()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

}
