<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\FabricSelling;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Services\BillDashboard;
use App\Services\LogServices;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class BillingReportController extends Controller
{
    //
      #Bind LogServices
      protected $logServices;
  
      #Bind orderDetail
      protected $orderDetail;
 
      #Bind order Model
      protected $order;

      #Bind Customer Model
      protected $customer;

      #Bind Class BillingDashBoardController
      protected $billingDashboard;

      #Bind fabric Selling model
      protected $fabricSellingOrder;
 
      #Bind the class Name as controller name
      protected $controller = "BillingReportController";

      #Bind BillDashBoard Service
      protected $billDashboard;
      
      public function __construct(LogServices $logServices,OrderDetail $orderDetail,Order $order,Customer $customer,BillDashboard $billDashboard,FabricSelling $fabricSellingOrder)
      {
          $this->logServices        = $logServices;
          $this->orderDetail        = $orderDetail;
          $this->order              = $order;
          $this->customer           = $customer;
          $this->billDashboard      = $billDashboard;
          $this->fabricSellingOrder = $fabricSellingOrder;
      }

    /**
     * @method helps to get billing report(GET)
     * @param request
     * @return  
     */
    public function BillingReport(Request $request)
    {
        try{
            $data =  $this->billDashboard->getBillDashboard($request);
            if($request->ajax())
            {
                    return $data;
            }
            return view('Admin.Reports.billing.billing-report')->with(['cashPayment' => $data['cashPayment'],'cardPayment' => $data['cardPayment'] ,'upiPayment' => $data['upiPayment']]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' BillingReport() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get Customers list with its pending amount(GET)
     * @param request
     * @return Datatable
     */
    public function CreditOutstanding(Request $request)
    {
        try{
            $allCustomer = $this->customer->with('getPayments','orders','fabricOrders')
                                          ->withSum('orders as total_payment','total_payment')
                                          ->withSum('fabricOrders as f_tot_amount','total_amount')
                                          ->withSum('getPayments as t_paid_amount','paid_amount')
                                          ->orderBy('created_at','DESC');

            if(isset($request->fromDate) && isset($request->toDate))
            {
                $allCustomer = $allCustomer->whereDate('created_at','>=',$request->fromDate)
                                           ->whereDate('created_at','<=',$request->toDate);
            }


            if($request->ajax())
            {
               $customers =  DataTables::of($allCustomer)
                                ->addColumn('due_amount',function($row){
                                    return " ₹".number_format((((int)$row->total_payment + (int)$row->f_tot_amount) - (int)$row->t_paid_amount),2) ?? 0;
                                })
                                ->addColumn('action',function($row){
                                    return    '<div class="table_view_icon">
                                                    <a class="view_icon_table" title="View"
                                                        href="'. route('credit-outstanding-details',$row->slug) .'">
                                                        <img src="'. url('/assets/images/view-icon.svg') .'"
                                                            alt="view-icon">
                                                    </a>
                                                </div>';
                                })
                                ->rawColumns(['due_amount','action'])
                                ->make(true);
               return $customers;
            }
            return view('Admin.Reports.billing.creditOutstanding.credit-outstanding');
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditOutstanding() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to render partial views of credit outstanding
     * @param request
     * @return views
     */
    public function rederPartialCreditOutstandingViews(Request $request)
    {
        try{
            if($request->id == "pending_tab")
            {
                $table_view = view('Admin.Reports.billing.creditOutstanding.credit-outstanding-fabric-order')->render();
                return response()->json(['status' => true, 'id' => 'pending_tab', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Admin.Reports.billing.creditOutstanding.credit-outstanding-order')->render();
                return response()->json(['status' => true, 'id' => 'complete_tab', 'table_view' => $table_view]);
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' rederPartialCreditOutstandingViews() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get customer specific order lists with its pending amount(GET)
     * @param customerSlug
     * @return Datatable
     */
    public function CreditOutstandingDetails(Request $request,$customerSlug)
    {
        try{
            $backUrl = $request->header('referer');
            $customer = $this->customer->firstWhere('slug',$customerSlug);
            if(!$customer)
            {
                $notification = [
                    'alert-type' => 'error',
                    'message'    => "Customer not found !!"
                ];
                return redirect()->back()->with($notification);
            }
            $orders = $this->order->with('salesman','getPayments')->withSum('getPayments as t_paid_amount','paid_amount')->where('customer_id',$customer->id)->orderBy('created_at','DESC');
            if(isset($request->toDate) && isset($request->fromDate))
            {
                $orders = $orders->whereDate('created_at','>=',$request->fromDate)
                                       ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax()) 
            {
               $orderInfo =  DataTables::of($orders)
                                        ->addColumn('due_amount',function($row){
                                            return  " ₹".((int)$row->total_payment - (int)$row->t_paid_amount) ?? 0;
                                        })
                                        ->editColumn('created_at',function($row){
                                            return date('Y-m-d',strtotime($row->created_at));
                                        })
                                        ->editColumn('total_payment',function($row){
                                            return  " ₹".$row->total_payment;
                                        })
                                        ->addColumn('salesman',function($row){
                                            return isset($row->salesman) ? $row->salesman->name : '---';
                                        })
                                        ->rawColumns(['salesman','due_amount','salesman','created_at'])
                                        ->make(true);
               return $orderInfo;
            }
            return view('Admin.Reports.billing.creditOutstanding.credit-outstanding-details')->with(['backUrl' => $backUrl]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditOutstandingDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get credit outstanding fabric order details
     * @param customerSlug
     * @return dataTable
     */
    public function creditOutstandingFabricOrderInfo($customerSlug,Request $request)
    {
        try{
            $backUrl = $request->header('referer');
            $customer = $this->customer->firstWhere('slug',$customerSlug);
            if(!$customer)
            {
                $notification = [
                    'alert-type' => 'error',
                    'message'    => "Customer not found !!"
                ];
                return redirect()->back()->with($notification);
            }
            $fabricSellingOrders = $this->fabricSellingOrder->with('getSalesman','getPayments')->withSum('getPayments as t_paid_amount','paid_amount')->where('customer_id',$customer->id)->orderBy('created_at','DESC');
            if(isset($request->toDate) && isset($request->fromDate))
            {
                $fabricSellingOrders = $fabricSellingOrders->whereDate('created_at','>=',$request->fromDate)
                                              ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax())
            {
               $orderInfo =  DataTables::of($fabricSellingOrders)
                                        ->addColumn('due_amount',function($row){
                                            return  " ₹".((int)$row->total_amount - (int)$row->t_paid_amount) ?? 0;
                                        })
                                        ->editColumn('total_amount',function($row){
                                            return  " ₹".$row->total_amount;
                                        })
                                        ->editColumn('created_at',function($row){
                                            return date('Y-m-d',strtotime($row->created_at));
                                        })
                                        ->addColumn('salesman',function($row){
                                            return isset($row->getSalesman) ? $row->getSalesman->name : '---';
                                        })
                                        ->rawColumns(['salesman','due_amount','salesman','created_at'])
                                        ->make(true);
               return $orderInfo;
            }
            return view('Admin.Reports.billing.creditOutstanding.credit-outstanding-fabric-order')->with(['backUrl' => $backUrl]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' creditOutstandingFabricOrderInfo() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Cash Listing
     /**
      *@method helps to get cash listing page (GET)
      *@param nothing
      * @return nothing
      */
    public function BillingReportCashListing()
    {
        try{
            $data =  $this->billDashboard->cashListingOtherData();
            return view('Admin.Reports.billing.cashListing.billing-report-cash-listing')->with(
                                                                [
                                                                'totalAdvanceCash'  => $data['totalAdvanceCash'],
                                                                'totalDeliveryCash' => $data['totalDeliveryCash'],
                                                                'totalCreditCash'   => $data['totalCreditCash'],
                                                                'totalCashAmountIs' => $data['totalCashAmountIs']
                                                            ]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' BillingReportCashListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
      *@method helps to render the cash listing partial view of dataTables (GET)
      *@param nothing
      * @return nothing
      */
    public function renderCashPartialViews()
    {
        try{
            $advance_table_view   = view('Admin.Reports.billing.cashListing.advance')->render();
            $delivery_table_view  = view('Admin.Reports.billing.cashListing.delivery')->render();
            $credit_table_view    = view('Admin.Reports.billing.cashListing.credit')->render();
            return response()->json(['status' => true, 'advance_table_view' => $advance_table_view,'delivery_table_view' => $delivery_table_view,'credit_table_view' => $credit_table_view]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' renderCashPartialViews() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function partialAdvanceCashListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->advancePartialData($request);
            if($request->ajax())
            {
                return $data;
            }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialAdvanceCashListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function partialDeliveryCashListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->deliveryPartialData($request);
            if($request->ajax())
            {
                 return $data;
            }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialDeliveryCashListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialCreditCashListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->creditPartialData($request);
            if($request->ajax())
            {
                return $data;
            }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialCreditCashListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Card Listing 
    public function BillingReportCardListing()
    {
        try{
            $data =  $this->billDashboard->cardListingOtherData();
            return view('Admin.Reports.billing.cardListing.card')->with(
                                                                       [
                                                                           'totalAdvanceCard'  => $data['totalAdvanceCard'],
                                                                           'totalDeliveryCard' => $data['totalDeliveryCard'],
                                                                           'totalCreditCard'   => $data['totalCreditCard'],
                                                                           'totalCardAmountIs' => $data['totalCardAmountIs']
                                                                       ]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' BillingReportCardListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function renderCardPartialViews(Request $request)
    {
        try{
            $advance_table_view   = view('Admin.Reports.billing.cardListing.advance')->render();
            $delivery_table_view  = view('Admin.Reports.billing.cardListing.delivery')->render();
            $credit_table_view    = view('Admin.Reports.billing.cardListing.credit')->render();
            return response()->json(['status' => true, 'advance_table_view' => $advance_table_view,'delivery_table_view' => $delivery_table_view,'credit_table_view' => $credit_table_view]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' renderCardPartialViews() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialAdvanceCardListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->cardPartialAdvanceData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialAdvanceCardListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialDeliveryCardListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->cardPartialDeliveryData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialDeliveryCardListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialCreditCardListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->cardPartialCreditData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialCreditCardListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Upi Listing
    public function BillingReportUpiListing()
    {
        try{
            $data =  $this->billDashboard->upiListingOtherData();
            return view('Admin.Reports.billing.upiListing.upi')->with(
                                                                       [
                                                                           'totalAdvanceUpi'  => $data['totalAdvanceUpi'],
                                                                           'totalDeliveryUpi' => $data['totalDeliveryUpi'],
                                                                           'totalCreditUpi'   => $data['totalCreditUpi'],
                                                                           'totalUpiAmountIs' => $data['totalUpiAmountIs']
                                                                       ]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' BillingReportUpiListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function renderUpiPartialViews(Request $request)
    {
        try{
            $advance_table_view   = view('Admin.Reports.billing.upiListing.advance')->render();
            $delivery_table_view  = view('Admin.Reports.billing.upiListing.delivery')->render();
            $credit_table_view    = view('Admin.Reports.billing.upiListing.credit')->render();
            return response()->json(['status' => true, 'advance_table_view' => $advance_table_view,'delivery_table_view' => $delivery_table_view,'credit_table_view' => $credit_table_view]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' renderUpiPartialViews() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function partialAdvanceUpiListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->upiPartialAdvanceData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialAdvanceUpiListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialDeliveryUpiListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->upiPartialDeliveryData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialDeliveryUpiListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function partialCreditUpiListing(Request $request)
    {
        try{
            $data =  $this->billDashboard->upiPartialCreditData($request);
            if($request->ajax())
            {
                return $data;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' partialCreditUpiListing() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

        /**
     * @method helps to get pdf of dashboard of billing
     * @param 
     * @return 
     */
    public function generateDashboardPdf(Request $request)
    {
        try{
            $request['fromDate'] = session('fromDate') ?? '';
            $request['toDate']    = session('toDate') ?? ''; 
            $data = $this->billDashboard->getBillDashboardDataForPdf($request);
      
            // Set DomPDF options as an array
            Pdf::setOptions([
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans', 
            ]);
            $pdf = Pdf::loadView('Admin.Reports.billing.dashboardBillPdf.dashboard-pdf', [
                'dashboardData' => $data
            ]);
            return $pdf->download('bill-dashboard.pdf');
       }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' generateDashboardPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to genrate cash listing pdf 
     * @param request
     * @return generatedPdf of cash listing
     */
    public function generateCashListingPdf(Request $request)
    {
        try{
            $request['fromDate']     = session('fromDate') ?? '';
            $request['toDate']       = session('toDate') ?? ''; 

            $cashListingCardData     = $this->billDashboard->cashListingOtherData();

            $cashListingAdvaceData   = $this->billDashboard->cashListingAdvanceDataForPdf($request);
            $cashListingDeliveryData = $this->billDashboard->cashListingDeliveryDataForPdf($request);
            $cashListingAtCreditData = $this->billDashboard->cashListingAtCreditDataForPdf($request);
      
            // Set DomPDF options as an array
            Pdf::setOptions([
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans', 
            ]);
            $pdf = Pdf::loadView('Admin.Reports.billing.dashboardBillPdf.cash-listing-pdf',
                                        [
                                            'cashListingCardData'     => $cashListingCardData,
                                            'cashListingAdvaceData'   => $cashListingAdvaceData,
                                            'cashListingDeliveryData' => $cashListingDeliveryData,
                                            'cashListingAtCreditData' => $cashListingAtCreditData,
                                            'fromDate'                => $request->fromDate,
                                            'toDate'                  => $request->toDate,
                                        ]);
            return $pdf->download('cash_listing_pdf.pdf');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' generateCashListingPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     *@method helps to generate card listing pdf 
     */
    public function generateCardListingPdf(Request $request)
    {
        try{
            $request['fromDate']  = session('fromDate') ?? '';
            $request['toDate']    = session('toDate') ?? ''; 
            $cardListingOtherData = $this->billDashboard->cardListingOtherData();

            $cardListingAdvaceData   = $this->billDashboard->cardListingAdvanceDataForPdf($request);
            $cardListingDeliveryData = $this->billDashboard->cardListingDeliveryDataForPdf($request);
            $cardListingAtCreditData = $this->billDashboard->cardListingAtCreditDataForPdf($request);
              
            // Set DomPDF options as an array
            Pdf::setOptions([
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans', 
            ]);
            $pdf = Pdf::loadView('Admin.Reports.billing.dashboardBillPdf.card-listing-pdf',
                                        [
                                            'cardListingOtherData'     => $cardListingOtherData,
                                            'cardListingAdvaceData'    => $cardListingAdvaceData,
                                            'cardListingDeliveryData'  => $cardListingDeliveryData,
                                            'cardListingAtCreditData'  => $cardListingAtCreditData,
                                            'fromDate'                 => $request->fromDate,
                                            'toDate'                   => $request->toDate,
                                        ]);
            return $pdf->download('card_listing_pdf.pdf');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' generateCardListingPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }   
    }
    /**
     * @method helps to generate credit bill listing pdf
     */
    public function generateUpiListingPdf(Request $request)
    {
        try{
            $request['fromDate']        = session('fromDate') ?? '';
            $request['toDate']          = session('toDate') ?? ''; 
            $upiListingOtherData     = $this->billDashboard->upiListingOtherData();   
            $upiListingAdvaceData    = $this->billDashboard->upiListingAdvanceDataForPdf($request);
            $upiListingDeliveryData  = $this->billDashboard->upiListingOfPaymentAtDelivery($request);
            $upiListingOfCreditBill  = $this->billDashboard->upiListingOfPaymentAtCreditBill($request);
            // Set DomPDF options as an array
            Pdf::setOptions([
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans', 
            ]);
            $pdf = Pdf::loadView('Admin.Reports.billing.dashboardBillPdf.upi-listing-pdf',
                                        [
                                            'upiListingOtherData'    => $upiListingOtherData,
                                            'upiListingAdvaceData'   => $upiListingAdvaceData,
                                            'upiListingDeliveryData' => $upiListingDeliveryData,
                                            'upiListingOfCreditBill' => $upiListingOfCreditBill,
                                            'fromDate'               => $request->fromDate,
                                            'toDate'                 => $request->toDate,
                                        ]);
            return $pdf->download('upi_listing_pdf.pdf');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' generateCreditBillListingPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
