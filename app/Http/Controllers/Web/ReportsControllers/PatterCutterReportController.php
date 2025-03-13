<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LogServices;
use Yajra\DataTables\Facades\DataTables;

class PatterCutterReportController extends Controller
{
    #Bind LogServices
    protected $logServices;

    public function __construct(LogServices $logServices)
    {
        $this->logServices = $logServices;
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
}
