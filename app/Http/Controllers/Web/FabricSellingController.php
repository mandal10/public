<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Models\Payment;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FabricSellingController extends Controller
{
    use StatusTrait;

    #Bind LogServices
    protected $logServices;

    #Bind Fabric Selling Model
    protected $fabricSelling;

    #Bind Fabric Selling Item Model
    protected $fabricSellingItem;

    #Bind Customer Model
    protected $customer;

    #Bind Payment Model
    protected $payment;

    #Name of Controller
    protected $controller = "FabricSellingController";

    public function __construct(FabricSelling $fabricSelling,FabricSellingItem $fabricSellingItem,LogServices $logServices,Customer $customer,Payment $payment)
    {
        $this->logServices       = $logServices;
        $this->fabricSelling     = $fabricSelling;
        $this->fabricSellingItem = $fabricSellingItem;
        $this->customer          = $customer;
        $this->payment           = $payment;
    }

    /**
     * @method helps to get index page(GET)
     * @param
     * @return 
     */
    public function FabricSelling(Request $request)
    {
        try{

            $fabricSelling = $this->fabricSelling->with('getSalesman','customer');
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
                ->addColumn('profile',function($row){
                    $imageUrl = isset($row->customer->avtar) ? $this->imageBaseurl.$row->customer->avtar : url('/assets/images/profile2.jpg');
                    return '
                    <div class="Trial_Image">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" onclick="imageEnlarge(\''.$imageUrl.'\')">
                            <img class="Design_Image_td" src="'.$imageUrl.'" alt="Customer Image" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                        </a>
                    </div>';
                })
                ->addColumn('customer_name',function($row){
                    return isset($row->customer) ? $row->customer->name : '--';
                })
                ->editColumn('contact',function($row){
                    return isset($row->customer) ? $row->customer->contact : '--'; 
                })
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
                                    ->rawColumns(['action','added_by','payment_status','customer_name','contact','profile'])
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
    public function FabricSellingView($fabricSellingSlug)
    {
        try{
            $fabricSellingData = $this->fabricSelling->with('getFabricSellingItems','getFabricSellingItems.getInventory','customer')->firstWhere('slug',$fabricSellingSlug);
            if(!$fabricSellingData)
            {
                $notification = [
                    'message'    => 'Fabric details not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);
            }
            return view('Admin.Fabric.fabric-selling-view')->with(['fabricItems' => $fabricSellingData]);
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
    public function FabricSellingBillHistory(Request $request,$customerSlug)
    {
        try{
            $backUrl = $request->header('referer');
            $customer = $this->customer->with('fabricOrders','fabricOrders.getFabricSellingItems')
                                        ->withSum(['getPayments as t_paid_amount' => function($query){
                                                $query->whereNotNull('fabric_selling_order_id');
                                            }],'paid_amount')
                                       ->firstWhere('slug',$customerSlug);

            if(!$customer)
            {
                    $notification = [
                        'message'    => "Customer not found!!",
                        'alert-type' => "error",
                    ];
                  return redirect()->back()->with($notification);
            }

            $fabricSellingBillHistory = $this->payment->with('fabricSellingOrder','fabricSellingOrder.getFabricSellingItems')->where('customer_id',$customer->id)->whereNotNull('fabric_selling_order_id');

            if($request->ajax())
            {
            $billData = DataTables::of($fabricSellingBillHistory)
                                    ->editColumn('total_item',function($row){
                                                    return isset($row->fabricSellingOrder->getFabricSellingItems) ? count($row->fabricSellingOrder->getFabricSellingItems) : 0;
                                    })
                                   ->editColumn('payment_type',function($row){
                                    if(isset($row->payment_type) && !empty($row->payment_type))
                                    {
                                        $paymentType = json_decode($row->payment_type,true);
                                        $paymentMode = [];
                                        foreach($paymentType as $type)
                                        {
                                            $paymentMode[] = $type == '1' ? "Cash Payment" :
                                            ($type == '2' ? "Card Payment" : 
                                            ($type == '3' ? "Upi Payment" :
                                            "Credit Coupon payment"));
                                        }
                                        return $paymentMode;
                                    }  
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no : '--';
                               })
                                ->editColumn('created_at',function($row){
                                            return date('d-m-Y',strtotime($row->created_at));
                                })
                                ->editColumn('total_amount',function($row){
                                                return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->total_amount : 0;
                                })
                                ->addColumn ('action',function($row){
                                return  '<div class="table_view_icon">
                                            <a class="view_icon_table" title="View"
                                                href="#">
                                                <img src="'. url('/assets/images/printer.svg') .'"
                                                    alt="view-icon">
                                            </a>
                                           
                                    </div>';
                                })
                            //     <a class="view_icon_table"
                            //     href="#">
                            //     <img src="'. url('/assets/images/view-icon.svg') .'"
                            //         alt="view-icon">
                            // </a>
                                ->rawColumns(['total_item','total_amount','payment_type','created_at','action','fabric_selling_order_id'])
                                ->make(true);
                            return $billData;
                        }
             return view('Admin.Fabric.bill-history-fabric')->with(['backUrl' => $backUrl]);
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
