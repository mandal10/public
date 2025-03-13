<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\OrderDetail;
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
    
    public function __construct(LogServices $logServices,Role $role,User $user,OrderDetail $orderDetail)
    {
        $this->logServices = $logServices;
        $this->role        = $role;
        $this->user        = $user;
        $this->orderDetail = $orderDetail;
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
    public function PatternCutterPandingList(Request $request)
    {
        try{
            return view('Admin.Reports.patternCutter.pattern-cutter-panding-list');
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
    public function PatternCutterCompleteList(Request $request)
    {
        try{
            return view('Admin.Reports.patternCutter.pattern-cutter-complete-list');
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
    
    
    public function partialPendingView()
    {
        $table_view = view('Admin.Reports.patternCutter.pending-view')->render();
        return response()->json(['status' => true, 'table_view' => $table_view]);
    }

    public function pendingViewTable(Request $request)
    {
        $patternCutterRoleId  =  $this->role->whereRaw('LOWER(name) = ?', ['Pattern cutter'])->value('id');
       $allPatternCutterUsers =  $this->user->with('getOrderDetail')->where('role_id',$patternCutterRoleId)->get();
       $incentives            =  $this->orderDetail->where(['type' => 2,'order_type' => 1])->with('beneficiaryInfo')->distinct('beneficiary_id')->groupBy('beneficiary_id');
        if(!$patternCutterRoleId)
        {
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
             return redirect()->back()->with($notification);
        }
        dd($request->all(),"jsvdhgsd",$patternCutterRoleId,$allPatternCutterUsers);
    }


    public function partialCompleteView()
    {
        $table_view = view('Admin.Reports.patternCutter.complete-view')->render();
        return response()->json(['status' => true, 'table_view' => $table_view]);
    }
}
