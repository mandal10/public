<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\LogServices;
use Yajra\DataTables\Facades\DataTables;

class PatterCutterReportController extends Controller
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
    
    public function __construct(LogServices $logServices,Role $role,User $user,OrderDetail $orderDetail,OrderItemStatus $orderItemStatus)
    {
        $this->logServices     = $logServices;
        $this->role            = $role;
        $this->user            = $user;
        $this->orderDetail     = $orderDetail;
        $this->orderItemStatus = $orderItemStatus;
    }

    # controller name
    protected $controller = "PatterCutterReportController";
    /**
     * @method helps to get report of patter cutter (GET)
     * @param request
     * @return Datatable
     */
    public function PatternCutter(Request $request)
    {
        try{
            
            return view('Admin.Reports.patternCutter.pattern-cutter');
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in PatternCutter()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get report of patter cutter pending list (GET)
     * @param request
     * @return 
     */
    public function PatternCutterPandingList(Request $request,$patterCutterAsUserSlug)
    {
        try{
            $patternCutter =  $this->user->with('getOrderDetail:slug,mfid,artical_no,inventory_id,order_id,pattern_cutter_assign_to,id')->firstWhere('slug',$patterCutterAsUserSlug);
            if(!$patternCutter)
            {
                $notification = [
                    'messafe'    => "Pattern cutter not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
             $itemIds  = isset($patternCutter) ? $patternCutter->getOrderDetail->pluck('id')->toArray() : [];
             $fromDate = session('fromDate');  
             $toDate   = session('toDate');
             $query    = isset($itemIds) && !empty($itemIds) ?  $this->orderItemStatus->with('item.getGarments')->whereIn('item_id',$itemIds)->whereNot('pattern_cutter_status',4) : [];
             if(isset($fromDate) && isset($toDate))
             {
                $query = $query->whereNotNull('pattern_cutter_received_date')
                                ->whereDate('pattern_cutter_received_date', '>=', $fromDate)
                                ->whereDate('pattern_cutter_received_date', '<=', $toDate);
             }
             $totalCompleteArticle = $query;
             if($request->ajax())
             {
               $garmentDetail = DataTables::of($totalCompleteArticle)
                                 ->addColumn('garment_name',function($row)
                                 {
                                    $name = isset($row->item) && isset($row->item->getGarments) ? $row->item->getGarments->name : 'NA';
                                    return $name;
                                 })
                                 ->addColumn('qty',function($row){
                                    $qty = isset($row->item) && isset($row->item) ? $row->item->qty : 'NA';
                                    return $qty;
                                 }) 
                                 ->rawColumns(['garment_name','qty'])
                                 ->make(true);
               return $garmentDetail;
             }
            return view('Admin.Reports.patternCutter.pattern-cutter-panding-list')->with(['patternCutter' => $patternCutter]);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in PatternCutterPandingList()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get report of patter cutter pending complete list (GET)
     * @param request
     * @return 
     */
    public function PatternCutterCompleteList(Request $request,$patterCutterAsUserSlug)
    {
        try{
            $patternCutter =  $this->user->with('getOrderDetail:slug,mfid,artical_no,inventory_id,order_id,pattern_cutter_assign_to,id')->firstWhere('slug',$patterCutterAsUserSlug);
            if(!$patternCutter)
            {
                $notification = [
                    'messafe'    => "Pattern cutter not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
             $itemIds = isset($patternCutter) ? $patternCutter->getOrderDetail->pluck('id')->toArray() : [];
             $query   = isset($itemIds) && !empty($itemIds) ?  $this->orderItemStatus->with('item.getGarments')->whereIn('item_id',$itemIds)->where('pattern_cutter_status',4) : [];
             $fromDate = session('fromDate');  
             $toDate   = session('toDate');
             if(isset($fromDate) && isset($toDate))
             {
                $query = $query->whereNotNull('pattern_cutter_received_date')
                                ->whereDate('pattern_cutter_received_date', '>=', $fromDate)
                                ->whereDate('pattern_cutter_received_date', '<=', $toDate);
             }
             $totalCompleteArticle = $query;
             if($request->ajax())
             {
               $garmentDetail = DataTables::of($totalCompleteArticle)
                                 ->addColumn('garment_name',function($row)
                                 {
                                    $name = isset($row->item) && isset($row->item->getGarments) ? $row->item->getGarments->name : 'NA';
                                    return $name;
                                 })
                                 ->addColumn('qty',function($row){
                                    $qty = isset($row->item) && isset($row->item) ? $row->item->qty : 'NA';
                                    return $qty;
                                 }) 
                                 ->rawColumns(['garment_name','qty'])
                                 ->make(true);
               return $garmentDetail;
             }
            return view('Admin.Reports.patternCutter.pattern-cutter-complete-list')->with(['patternCutter' => $patternCutter]);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in PatternCutterCompleteList()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    
    
    /**
     * @method helps to get data of pattern cutter pending list (GET)
     * @param request
     * @return dataTable 
     */
    public function pendingViewTable(Request $request)
    {
        try{
            $patternCutterRoleId   =  $this->getPatternCutterRoleId();
            if(!$patternCutterRoleId)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
            $allPatternCutterUsers = $this->getAllPatternCutters($patternCutterRoleId,$request);
            if($request->ajax())
            {
                $completeArticles = DataTables::of($allPatternCutterUsers)
                   ->addColumn('total_article',function($row) use ($request){
                        $itemIds                  = isset($row->getOrderDetail) && !empty($row->getOrderDetail) ? $row->getOrderDetail->pluck('id')->toArray() : [];
                        $totalCompleteArticleCount = $this->getCountOfItem($itemIds,$request,"pending");
                        return $totalCompleteArticleCount ?? 0;
                   })
                   ->addColumn('action',function($row){
                        return    '<div class="table_view_icon">
                                        <a class="view_icon_table" title="View"
                                            href="'. route('pattern-cutter-panding-list',['id' => $row->slug]) .'">
                                            <img src="'. url('/assets/images/view-icon.svg') .'"
                                                alt="view-icon">
                                        </a>
                                   </div>';
                   })
                   ->rawColumns(['total_article','action'])
                   ->make(true);
                return $completeArticles;
            }
            return view('Admin.Reports.patternCutter.pattern-cutter');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in pendingViewTable()','MFD_Web');
            $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get data of pattern cutter complete list (GET)
     * @param request
     * @return dataTable 
     */
    public function completeViewTable(Request $request)
    {
        try{
        
            $patternCutterRoleId   =  $this->getPatternCutterRoleId();
            if(!$patternCutterRoleId)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
            $allPatternCutterUsers = $this->getAllPatternCutters($patternCutterRoleId,$request);
          
            if($request->ajax())
            {
                $completeArticles = DataTables::of($allPatternCutterUsers)
                    ->addColumn('total_article', function($row) use ($request) {
                        $itemIds = isset($row->getOrderDetail) && !empty($row->getOrderDetail)
                            ? $row->getOrderDetail->pluck('id')->toArray()
                            : [];
                
                        $totalCompleteArticleCount = $this->getCountOfItem($itemIds,$request,"complete");
                        return $totalCompleteArticleCount ?? 0;
                    })
                   ->addColumn('action',function($row){
                        return    '<div class="table_view_icon">
                                        <a class="view_icon_table" title="View"
                                            href="'. route('pattern-cutter-complete-list',['id' => $row->slug]) .'">
                                            <img src="'. url('/assets/images/view-icon.svg') .'"
                                                alt="view-icon">
                                        </a>
                                   </div>';
                   })
                   ->rawColumns(['total_article','action'])
                   ->make(true);
                return $completeArticles;
            }
            return view('Admin.Reports.patternCutter.pattern-cutter');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in completeViewTable()','MFD_Web');
            $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    
    /**
     * @method helps to render partial view of complete and pending tab (GET)
     * @param request
     * @return view
     */
    public function renderPartialView(Request $request)
    {
        try{
            if($request->id == "pending_tab")
            {
                $table_view = view('Admin.Reports.patternCutter.pending-view')->render();
                return response()->json(['status' => true, 'id' => 'pending_tab', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Admin.Reports.patternCutter.complete-view')->render();
                return response()->json(['status' => true, 'id' => 'complete_tab', 'table_view' => $table_view]);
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
     * @method helps to get pattern cutter role id
     */
    public function getPatternCutterRoleId()
    {
        try{    
          return  $this->role->whereRaw('LOWER(name) = ?', ['Pattern cutter'])->value('id');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in getPatternCutterRoleId()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
           return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get all Pattern Cutter 
     */
    public function getAllPatternCutters($patternCutterRoleId,$request)
    {
        try{
            $allPatternCutterUsers =  $this->user->with('getOrderDetail:slug,mfid,artical_no,inventory_id,order_id,pattern_cutter_assign_to,id','getOrderDetail.getOrderDetailStatus')->where('role_id',$patternCutterRoleId);
            if(isset($request->fromDate) && isset($request->toDate))
            {
                session(['fromDate' => $request->fromDate ?? '']);
                session(['toDate'   => $request->toDate ?? '']);
                $allPatternCutterUsers = $allPatternCutterUsers->whereHas('getOrderDetail.getOrderDetailStatus')->with(['getOrderDetail.getOrderDetailStatus' => function($q2) use ($request)
                {
                    $q2->whereNotNull('pattern_cutter_received_date')
                        ->whereDate('pattern_cutter_received_date','>=',$request->fromDate)
                    ->whereDate('pattern_cutter_received_date','<=',$request->toDate);
                }]);
                return $allPatternCutterUsers;
            }else{
                session(['fromDate' => null]);
                session(['toDate'   => null]);
                return $allPatternCutterUsers;
            }
      
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in getAllPatternCutters()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
           return redirect()->back()->with($notification);
     }
    }

    /**
     * @method helps to get Count of item over pattern cutter recieved date
     */
    public function getCountOfItem($itemIds,$request,$tab)
    {
        try{
            $totalCompleteArticleCount = 0;
            if (!empty($itemIds)) {
                $query = $this->orderItemStatus->whereIn('item_id', $itemIds);
                if($tab == "pending")
                {
                    $query = $query->whereNot('pattern_cutter_status', 4);
                }
                $query  = $query->where('pattern_cutter_status', 4);
                if (isset($request->fromDate) && isset($request->toDate)) {
                    $query = $query->whereNotNull('pattern_cutter_received_date')
                        ->whereDate('pattern_cutter_received_date', '>=', $request->fromDate)
                        ->whereDate('pattern_cutter_received_date', '<=', $request->toDate);
                }
                return $query->count() ?? $totalCompleteArticleCount;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in getAllPatternCutters()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
          return redirect()->back()->with($notification);
        }
    }
}
