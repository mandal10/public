<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FabricSellingController extends Controller
{
    #Bind LogServices
    protected $logServices;

    #Bind Fabric Selling Model
    protected $fabricSelling;

    #Bind Fabric Selling Item Model
    protected $fabricSellingItem;

    #Name of Controller
    protected $controller = "FabricSellingController";

    public function __construct(FabricSelling $fabricSelling,FabricSellingItem $fabricSellingItem,LogServices $logServices)
    {
        $this->logServices       = $logServices;
        $this->fabricSelling     = $fabricSelling;
        $this->fabricSellingItem = $fabricSellingItem;
    }

    /**
     * @method helps to get index page(GET)
     * @param
     * @return 
     */
    public function FabricSelling(Request $request)
    {
        try{
            $fabricSelling = $this->fabricSelling->with('getSalesman');
            if(!$fabricSelling)
            {
                $notification = [
                    'message'    => 'Data Not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            if ($request->ajax()) {
                $fabricSellingData = DataTables::of($fabricSelling)
                                    ->editColumn('added_by',function($row){
                                        return $row->getSalesman->name;
                                    })
                                    ->editColumn('payment_status', function($row) {
                                        if ($row->payment_status == 0) {
                                            return '<p class="panding_status">Pending</p>';
                                        } else {
                                            return '<p class="paid_status">Paid</p>';
                                        }
                                    })
                                    ->addColumn ('action',function($row){
                                        return '<div class="table_view_icon">
                                                    <a href="' . route('fabric-selling-view', ['id' => $row->slug]) . '">
                                                        <img src="' . url('/assets/images/view-icon.svg') . '" alt="edit-icon">
                                                    </a>
                                                </div>';
                                    })
                                    ->rawColumns(['action','added_by','payment_status'])
                                    ->make(true);
                return $fabricSellingData;
            }
           return view('Admin.Fabric.fabric-selling');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' FabricSelling() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get view page(GET)
     * @param
     * @return 
     */
    public function FabricSellingView($slug)
    {
        try{
            $fabricItems = $this->fabricSelling->with('getFabricSellingItems','getFabricSellingItems.getInventory')->firstWhere('slug',$slug);
            if(!$fabricItems)
            {
                $notification = [
                    'message'    => 'Fabric details not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);
            }
            return view('Admin.Fabric.fabric-selling-view')->with(['fabricItems' => $fabricItems]);
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' FabricSellingView() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get history page of fabric selling(GET)
     * @param
     * @return 
     */
    public function FabricSellingBillHistory()
    {
        try{
            return view('Admin.Fabric.fabric-selling-bill-history');
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' FabricSellingBillHistory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
