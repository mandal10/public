<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use App\Models\User;
use App\Models\Role;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Garments;
use App\Models\Customer;
use App\Models\OrderDetail;
use App\Models\OrderHistory;
use App\Models\Inventory;
use App\Models\MeasurmentTime;
use App\Services\SlugServices;
use App\Models\GarmentPreparationTime;
use App\Http\Requests\Api\CreateOrderRequest;
use App\Models\OrderItemStatus;
use App\Models\Notification;
use App\Services\OrderActivity;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Services\Notification_history;

class OrderController extends Controller
{
    use StatusTrait;
    
    #Bind model user
    protected $user;
    
    #Bind the Model Garments
    protected $garments;

    #Bind model Role
    protected $role;

    #Bind log services
    protected $logServices;
    
    #Bind Model Customer
    protected $customer;
    
    #Bind Model Payment
    protected $payment;

    #Bind Model Order
    protected $order;
    
    #Bind the Model Inventory
    protected $inventory;
    
    #Bind Model GarmentPreparationTime
    protected $garmentPreparationTime;

    #Bind Model OrderDetail
    protected $orderDetail;
   
    #Bind Model OrderHistory
    protected $orderHistory;

    #Bind ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind the SlugServices
    protected $slugServices;
    
    #Bind Model MeasurmentTime
    protected $measurmentTime;
    
    #Bind the FabricSelling
    protected $fabricSelling;
    
    #Bind Model FabricSellingItem
    protected $fabricSellingItem;
    
    #Bind notificationHistory Services
    protected $notificationHistory;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory, ApiMaskedServices $apiMaskedServices,SlugServices $slugServices, User $user, Role $role, Customer $customer, Order $order,OrderItemStatus $orderItemStatus, OrderDetail $orderDetail, OrderHistory $orderHistory, GarmentPreparationTime $garmentPreparationTime,MeasurmentTime $measurmentTime,FabricSelling $fabricSelling,FabricSellingItem $fabricSellingItem,Payment $payment,Notification_history $notificationHistory,Garments $garments)
    {
        $this->user                   = $user;
        $this->role                   = $role;
        $this->garments               = $garments;
        $this->order                  = $order;
        $this->inventory              = $inventory;
        $this->customer               = $customer;
        $this->payment                = $payment;
        $this->orderDetail            = $orderDetail;
        $this->orderHistory           = $orderHistory;
        $this->logServices            = $logServices;
        $this->slugServices           = $slugServices;
        $this->fabricSelling          = $fabricSelling;
        $this->fabricSellingItem      = $fabricSellingItem;
        $this->orderItemStatus        = $orderItemStatus;
        $this->measurmentTime         = $measurmentTime;
        $this->apiMaskedServices      = $apiMaskedServices;
        $this->garmentPreparationTime = $garmentPreparationTime;
        $this->notificationHistory    = $notificationHistory;
    }
    
    /**
     * @method Get Salesman List for Order 
     * @param  pagination and search
     * @return
     */
    public function index(Request $request)
    {
        try{
            $getRole = $this->role->select('id')->where('name','Salesman')->first();
            $usersQuery = $this->user->where('role_id',$getRole->id);

            $searchKey = $request->search;
            if($searchKey){
                $usersQuery->where(function($usersQuery) use ($searchKey){
                    $usersQuery->where('name','like',"%{$searchKey}%");
                });
            }
            
            $users = $usersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $userData= [];
            foreach($users as $user){
                
                $newOrderCount = $this->orderItemStatus->join('order_details','order_details.id','=','order_item_statuses.item_id')
                                                        ->join('customers','customers.id','=','order_item_statuses.customer_id')
                                                        ->join('orders','orders.id','=','order_item_statuses.order_id')
                                                        ->whereIn('order_item_statuses.inventory_status',[1,2,3])
                                                        ->where([
                                                                        'orders.added_by' => $user->id,
                                                                        'customers.is_measurment_done_once' => 1,
                                                                        'orders.advance_payment_status' => 1,
                                                            ])->groupBy('order_details.order_id')
                                                            ->get();

                $orderCount = $this->order->where('added_by',$user->id)->count(); 
                $latestOrder = $this->order->where('added_by',$user->id)->latest()->first();

                if(count($newOrderCount)){

                    $userData[] = [
                                    'id'            => $user->id ??'',
                                    'name'          => $user->name ??'',
                                    'avtar'         => $user->avtar ??'',
                                    'orders'        => $orderCount ??'',
                                    'newOrderCount' => count($newOrderCount) ??'',
                                    'order_time'   => Carbon::parse($latestOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]),
                                    #'order_time'    => $latestOrder->created_at,
                                  ];
                }
            }  
            
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Get Salesman Order !!', 
                                        'data'               => $userData,
                                        'totalOrder'         => $this->order->count(),
                                        'totalSalesman'      => $users->total(),
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method get Salesman Customer Order 
     * @param  salesman id
     * @return 
     */
    public function getSalesmanCustomerOrder(Request $request,$salesmanId)
    {
        try{
            $orderQuery = $this->orderItemStatus->join('order_details','order_details.id','=','order_item_statuses.item_id')
                                              ->join('customers','customers.id','=','order_item_statuses.customer_id')
                                              ->join('orders','orders.id','=','order_item_statuses.order_id')
                                              ->whereIn('order_item_statuses.inventory_status',[1,2,3])
                                              ->where([
                                                        'orders.added_by' => $salesmanId,
                                                        'customers.is_measurment_done_once' => 1,
                                                        'orders.advance_payment_status' => 1,
                                                    ])->groupBy('order_details.order_id')
                                              ->select('order_item_statuses.*')
                                              ->latest('order_details.created_at');

            $searchKey = $request->search;
            if($searchKey){
                $orderQuery->where(function($orderQuery) use ($searchKey){
                    $orderQuery->where('customers.customer_id','like',"%{$searchKey}%")
                              ->orWhere('customers.contact','like',"%{$searchKey}%")
                              ->orWhere('customers.name','like',"%{$searchKey}%");
                });
            }
            
            $getOrders = $orderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
           
            $customerOrderData = [];
            foreach($getOrders as $getOrder){

                $customerOrderData[] = [
                                            'id'            =>$getOrder->order_id ??'',
                                            'name'          =>$getOrder->customer->name ??'',
                                            'customer_id'   =>$getOrder->customer->customer_id ??'',
                                            'avtar'         =>$getOrder->customer->avtar ??'',
                                            'created_at'    =>Carbon::parse($getOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]),
                                       ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Customer Fetched successfully !!', 
                                        'data'               => $customerOrderData,
                                        'totalOrders'        => $getOrders->total(),
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method get Customer Order 
     * @param  order Id 
     * @return order details with items
     */
    public function getCustomerOrder($orderId)
    {
        try{
            $getOrderDetails = $this->orderDetail->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')->where(['order_details.order_id'=>$orderId,['order_item_statuses.inventory_status','<=','3']])->get();
            if(!empty($getOrderDetails)){
                $getOrders = $this->order->whereId($orderId)->first();
                
                $customerData =[
                                'name'         => $getOrders->getCustomer->name??'',
                                'customer_id'  => $getOrders->getCustomer->customer_id??'',
                                'avtar'        => $getOrders->getCustomer->avtar??'',
                               ];
                #getVendor
                $orderDetails = [];
                foreach($getOrderDetails as $getOrderDetail){
                $orderDetails[] = [
                                    'order_item_id'        => $getOrderDetail->id ??'',
                                    'article_image'        => json_decode($getOrderDetail->getInventory->images ??'') ??'',
                                    'item_name'            => $getOrderDetail->getGarments->name ??'',
                                    'article_no'           => $getOrderDetail->getInventory->article_no ??'',
                                    'mfid'                 => $getOrderDetail->getInventory->mfid ??'',
                                    'qty'                  => $getOrderDetail->getInventory->qty ??'',
                                    'vendor_name'          => $getOrderDetail->getInventory->vendor->company_name ??'',
                                    'garment_photo'        => json_decode($getOrderDetail->garment_photo) ??'',
                                    'selling_price'        => $getOrderDetail->getInventory->selling_price ??'',
                                    'order_qty'            => $getOrderDetail->qty ??'',
                                    'block_no'             => $getOrderDetail->getInventory->block_no ??'',
                                    'item_qr'              => $getOrderDetail->item_qr ??'',
                                    'item_receive_status'  => $getOrderDetail->item_receive_status ??'',
                                    'customer_id'          => $getOrderDetail->getOrder->customer->customer_id ??'',
                                    'embroidery'           => ($getOrderDetail->embroidery_amount > 0) ? 1 : 0,
                                    'delivery_date'        => $getOrderDetail->delivery_date ??'',
                                    'item_no'              => $getOrderDetail->item_no ??'',
                                  ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Order Fetched successfully !!', 
                                            'order_no'           => $getOrders->order_no ??"",
                                            'data'               => $orderDetails,
                                            'customerData'       => $customerData
                                        ],$this->success_code); 

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Details Not Found', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Customer Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Generate order item qr code
     * @param order item id
     * @return qrcode
     */
    public function generateOrderItmeQr($orderItemId)
    {
        try{
            $getOrderDetails = $this->orderDetail->with(['getInventory'])->whereId($orderItemId)->first();
            
            if(!empty($getOrderDetails)){
                if(empty($getOrderDetails->item_qr)){
                    $getOrders = $this->order->whereId($getOrderDetails->order_id)->first();

                    $getQrCode = $this->slugServices->smallSlug() ??'';
                    $qrCodeDetails = [
                                       'item_qr'    => $getQrCode ??'',
                                       'updated_by' => $this->apiMaskedServices->userId() ??'',
                                     ];
                                     
                    #Update order details
                    $this->orderDetail->whereId($orderItemId)->update($qrCodeDetails);
                    $getItemStatus = $this->orderItemStatus->where('item_id',$orderItemId)->first();
                    $getItemStatus->update([
                                                'item_qr'                       => $getQrCode ??'',
                                                'inventory_status'              => 3 ??'',
                                                'fabric_collector_status'       => 1 ??'',
                                                'item_current_status'           => 2 ??'',
                                                'fabric_collector_assign_date'  => $this->apiMaskedServices->getCurrentDate() ??'',
                                            ]);
                    
                    #Create notification for fabric collector
                    // $this->notificationHistory->sendNotificationToFabricCollector($getOrders->id,$getOrderDetails->id);
                    #$this->notificationHistory->sendNotificationToFabricCollector($getOrderDetails->order_id,$getOrderDetails->id);

                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'QR Generated Successfully !!', 
                                                'name'               => $getOrderDetails->getGarments->name ?? "",
                                                'article_no'         => $getOrderDetails->getInventory->article_no ?? '',
                                                'mfid'               => $getOrderDetails->getInventory->mfid ??'',
                                                'customer_id'        => $getOrders->getCustomer->customer_id ??'',
                                                'embroidery'         => ($getOrderDetails->embroidery_amount > 0) ? 1 : 0,
                                                'item_qr'            => $qrCodeDetails['item_qr'] ??'',
                                                'order_item_id'      => $getOrderDetails->id ?? "",
                                                'delivery_date'      => $getOrderDetails->delivery_date ??'',
                                                'current_status'     => $this->apiMaskedServices->getOrderStaus($getItemStatus->item_current_status) ??'',
                                                'item_no'            => $getOrderDetails->item_no ?? '',
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Qr Code Already Generated.',
                                                'item_qr'      => $getOrderDetails->item_qr ??'',

                                            ],$this->error_code); 
                }
                 
            }else{
                
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Details Not Found', 
                                        ],$this->error_code); 
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Generate order item qr code Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    

    /**
     * @method update Order Receive Status before ge  generating qr
     * @param update Order item Receive Status to 1
     * @return response
     */
    public function updateOrderReceiveStatus($orderItemId,$inventoryQrCode)
    {
        try{
            $getInventoryDetails = $this->inventory->where('qr_code',$inventoryQrCode)->first();
            if(!empty($getInventoryDetails)){
                $getOrderItemDetails = $this->orderDetail->whereId($orderItemId)->first();
                if(!empty($getOrderItemDetails)){
                    if($getOrderItemDetails->artical_no == $getInventoryDetails->article_no){
                        $getOrderItemDetails->update(['item_receive_status'=>1]);
                        
                        #Update order item status to 2 order item confirm and current status to  inventory
                        $this->orderItemStatus->where('item_id',$orderItemId)->update([
                                                                                        'inventory_status'   => 2 ??'',
                                                                                        'item_current_status'=> 2 ??'',
                                                                                      ]);

                        return response()->json([
                                                    'status_code'           => $this->success_code,
                                                    'status'                => $this->success,
                                                    'message'               => 'Fabric Details Processed Successfully !!', 
                                                    'item_receive_status'   => 1 ??"",
                                                 ],$this->success_code); 
                    }else{
                        return response()->json([
                                                    'status_code'  => $this->error_code,
                                                    'status'       => $this->error,
                                                    'message'      => 'Fabric Details Not Valid for Processing !!', 
                                                ],$this->error_code); 
                    }
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Order Item Detail Not Found !!', 
                                            ],$this->error_code); 
                }
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric Detail Not Found !!', 
                                        ],$this->error_code); 
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Salesman Customer order
     * @param  only pending orders
     * @return response
     */
    public function getOrders(Request $request)
    {
        try{
                $getOrdersQuery =DB::table('orders')->select('orders.customer_id',DB::raw('count(orders.id) as orders'))->whereNotNull('orders.customer_id')->where(['orders.status' => 0, 'orders.added_by' => $this->apiMaskedServices->userId()])->orderBy('orders.id', 'desc');
                $searchKey = $request->search;
                if($searchKey){
                    $getOrdersQuery->join('customers','customers.id','=','orders.customer_id')->where(function($getOrdersQuery)  use($searchKey){
                          $getOrdersQuery->where('customers.contact','like','%' . $searchKey . '%')
                                        ->orWhere('customers.customer_id','like','%' . $searchKey . '%')
                                        ->orWhere('customers.name','like','%' . $searchKey . '%');
                    });
                }
                $getOrdersQuery = $getOrdersQuery->groupBy('orders.customer_id');
                $getOrders = $getOrdersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
                $customerData = [];
                foreach($getOrders as $orderData){
                    $getCustomerDetails = $this->customer->select('id','name','contact','avtar','customer_id')->whereId($orderData->customer_id)->first();
                    $getOrders =$this->order->where('customer_id',$orderData->customer_id)->latest()->first();

                    $customerTotalOrders = DB::table('orders')->where([
                                                                        'customer_id'     => $orderData->customer_id,
                                                                        'orders.added_by' => $this->apiMaskedServices->userId()
                                                                       ])->get();
                    $totalOrders = $customerTotalOrders->count();
                    $totalPaidOrders = $customerTotalOrders->where('advance_payment_status',1)->count();

                    $customerData[] = [
                                            'id'                  =>$getCustomerDetails->id ??'',
                                            'name'                =>$getCustomerDetails->name ??'',  
                                            'contact'             =>$getCustomerDetails->contact ??'',
                                            'avtar'               =>$getCustomerDetails->avtar ??'',
                                            'customer_id'         =>$getCustomerDetails->customer_id ??'',
                                            'total_Order'         =>$orderData->orders ??"",
                                            'latest_order_date'   =>Carbon::parse($getOrders->created_at)->format('Y-m-d') ??"",
                                            'orders_advance_paid' => ($totalOrders == $totalPaidOrders)? true : false ??'',
                                      ];
                }
                return response()->json([
                                            'status_code'           => $this->success_code,
                                            'status'                => $this->success,
                                            'message'               => 'Salesman Customers Order Fetched Successfully.', 
                                            'data'                  => $customerData ??"",
                                        ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Customer Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Order list of customer
     * @param Customer Id
     * @return order list
     */
    public function getOrdersList($customerId)
    {
        try{

            $getOrderLists =$this->order->where(['customer_id'=>$customerId,'status'=>0])->latest()->get(); 
            $getCustomerDetails = $this->customer->select('id','name','contact','avtar','customer_id','physique_image')->whereId($customerId)->first();
            $customerDetail = [
                                'id'             =>$getCustomerDetails->id ??'',
                                'name'           =>$getCustomerDetails->name ??'',
                                'contact'        =>$getCustomerDetails->contact ??'',
                                'avtar'          =>$getCustomerDetails->avtar ??'',
                                'customer_id'    =>$getCustomerDetails->customer_id ??'',
                                'physique_image' =>json_decode($getCustomerDetails->physique_image) ??'',
                              ];

            $orderList = [];
            foreach($getOrderLists as $getOrderList){
                $totalItems  = $this->orderDetail->where('order_id',$getOrderList->id)->count();
                $leftItem    = $this->orderDetail->where('order_id',$getOrderList->id)->where('status','!=',0)->count();
                #Get Payment details
                $getTotalPayment = $this->payment->select('id','order_id','paid_amount')->where('order_id',$getOrderList->id)->get();
                $orderList[] = [
                                  'id'            => $getOrderList->id ??"",
                                  'order_no'      => $getOrderList->order_no ??"",
                                  'totalItems'    => $totalItems ?? 0,
                                  'leftItem'      => $leftItem ?? 0,
                                  'deliveryDate'  => $getOrderList->delivery_date ??"",
                                  'bookingDate'   => $getOrderList->created_at ?? '',
                                  'total_amount'  => $getOrderList->total_payment ?? '',
                                  'paid_amount'   => $getTotalPayment->sum('paid_amount') ?? '',
                               ];
            }

            return response()->json([
                                        'status_code'           => $this->success_code,
                                        'status'                => $this->success,
                                        'message'               => 'Order List Details !!', 
                                        'data'                  => $orderList ??"",
                                        'customer'              => $customerDetail ??"",
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order List Salesman App Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Order details 
     * @param order Id
     * @return order details
     */
    public function getOrdersDetails($orderId)
    {
        try{
            $getOrderDetails =$this->order->whereId($orderId)->first(); 
            $orderItems = $getOrderDetails->orderDetail()->with(['getOrderDetailStatus'])->get();
            
            $getOrderItems = [];
            foreach($orderItems as $orderItem){
               $getOrderItems [] = [
                                        'id'               => $orderItem->id??'',
                                        'item_name'        => $orderItem->getGarments->name??'',
                                        'artical_no'       => $orderItem->artical_no??'',
                                        'mfid'             => $orderItem->getInventory->mfid??'',
                                        'fabric_amount'    => $orderItem->fabric_amount??'',
                                        'embroidery_amount'=> $orderItem->embroidery_amount??'',
                                        'stitching_amount' => $orderItem->stitching_amount??'',
                                        'current_status'   => $this->apiMaskedServices->getOrderStaus($orderItem->getOrderDetailStatus->item_current_status ?? "") ??'',
                                        'qty'              => $orderItem->qty ??'',
                                        'item_qr'          => $orderItem->item_qr ??'',
                                        'delivery_date'    => $orderItem->delivery_date ??'',
                                        'booking_date'     => $orderItem->booking_date ??'',
                                        'total_amount'     => $orderItem->total_amount ??'',
                                        'images'           => json_decode($orderItem->getInventory->images ??'') ??'',
                                        'fabric_image'     => json_decode($orderItem->fabric_image) ??'', #in case of order created from measurement
                                        'garment_image'    => json_decode($orderItem->garment_photo) ??'',
                                        'fabric_out_status' => ($getOrderDetails->order_type == 1)? "False" : "True" ??'',
                                        'item_no'            => $orderItem->item_no ??'',
                                   ];
            }
            return response()->json([
                                        'status_code'             => $this->success_code,
                                        'status'                  => $this->success,
                                        'message'                 => 'Order List Details !!', 
                                        'data'                    => $getOrderItems ??"",
                                        'order_no'                => $getOrderDetails->order_no ??"",
                                        'customer_name'           => $getOrderDetails->getCustomer->name ??"",
                                        'customer_id'             => $getOrderDetails->getCustomer->customer_id ??"",
                                        'adavance_payment_status' => $getOrderDetails->advance_payment_status ?? 0,
                                        'total_payment'           => $getOrderDetails->total_payment ?? 0,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order details Salesman App Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    

    /**
     * @method Create Order Salesman & Measurment App
     * @param Order Details
     * @return  response with order id
     */
    public function createOrder(CreateOrderRequest $request)
    {
        try{
            DB::beginTransaction();
            $getFinalDeliveryDate= Carbon::parse($request->final_delivery_date); #Final order delivery date
            
                #Validate item delivery date must be samller then final delivery date
                foreach($request->item as $item){
                    #Check final delivery date must be greater then item delivery date
                    if($item['delivery_date']){
                        $status = $getFinalDeliveryDate->gt(Carbon::parse($item['delivery_date'])) ? 1 : 0;
                        if($status == 0){
                            return response()->json([
                                                        'status_code'  => $this->error_code,
                                                        'status'       => $this->error,
                                                        'message'      => 'Order delivery date must be greater then item delivery date.', 
                                                    ],$this->error_code);
                        }
                    }
                    
                }
            #Create order code below
            #1 For order from salesman and 2 for order from measurment
            if($request->order_type == 1){
                $customerOrder = [
                                    'slug'              => $this->slugServices->mediumSlug() ??"",
                                    'customer_id'       => $request->customer_id ?? null,
                                    'order_no'          => str_pad($this->order->count()+1, 4, '0', STR_PAD_LEFT) ??"",
                                    'order_type'        => 1 ??"", #Here order_type represent normal order by salesman(1) or fabric selling(2)
                                    'order_add_from'    => $request->order_type ??"", #Here order_type represent order added by salesman or measurment
                                    'status'            => 0 ??"",
                                    'total_item'        => $request->total_item ?? 0,
                                    'fabric_amount'     => $request->fabric_amount ?? 0,
                                    'stitching_amount'  => $request->stitching_amount ?? 0,
                                    'discount_coupon'   => $request->discount_coupon ??"",
                                    'discount_amount'   => $request->discount_amount ?? 0,
                                    'delivery_date'     => $getFinalDeliveryDate ??"",
                                    'total_payment'     => $request->total_payment ?? 0,
                                    'added_by'          => $this->apiMaskedServices->userId() ??'',
                                 ];
                $getOrderDetails = $this->order->create($customerOrder);
                
                foreach($request->item as $item){
                    
                    #Get final delivery date for order
                    if($item['delivery_date']){
                        $item_delivery_date = $getFinalDeliveryDate->gt(Carbon::parse($item['delivery_date'])) ? Carbon::parse($item['delivery_date']) : $getFinalDeliveryDate ;
                    }else{
                        $item_delivery_date = $getFinalDeliveryDate;
                    }
                    #Get garment details
                    $getGarmentDetail = $this->garments->whereId($item['garment_type'])->first();
                    $customerOrderItem = [
                                            'slug'                  => $this->slugServices->mediumSlug() ??"",
                                            'order_id'              => $getOrderDetails->id ??'', 
                                            'item_no'               => substr($getGarmentDetail->name,0,2)."_".str_pad($this->orderDetail->count()+1, 4, '0', STR_PAD_LEFT) ??"",
                                            'vendor_id'             => $item['vendor_id'] ??'', 
                                            'inventory_id'          => $item['inventory_id'] ??'', 
                                            'artical_no'            => $item['artical_no'] ??'', 
                                            'mfid'                  => $item['mfid'] ??'', 
                                            'garment_type'          => $item['garment_type'] ??'', 
                                            'qty'                   => $item['qty'] ?? 0,   
                                            'stitching_amount'      => $item['stitching_amount'] ?? 0, 
                                            'buttons'               => $item['buttons'] ?? 0, 
                                            // 'quality'               => $item['quality'] ?? 0, 
                                            'good_quality'          => $item['good_quality'] ?? 0, 
                                            'kacha_quality'         => $item['kacha_quality'] ?? 0, 
                                            'embroidery_amount'     => $item['embroidery_amount'] ??0, 
                                            'extra_amount'          => $item['extra_amount'] ?? 0, 
                                            'fabric_amount'         => $item['fabric_amount'] ?? 0, 
                                            'total_amount'          => $item['total_amount'] ?? 0, 
                                            'booking_date'          => Carbon::now()->format('Y-m-d') ??'', 
                                            'delivery_date'         => $item_delivery_date ?? Null, 
                                            'garment_photo'         => $item['garment_photo'] ?? NULL, 
                                            'garment_video'         => $item['garment_video'] ?? NULL,
                                            'garment_audio'         => $item['garment_audio'] ?? NULL,
                                            'added_by'              => $this->apiMaskedServices->userId() ??'',
                                         ];
                    #Create order item 
                    $getItemDetail = $this->orderDetail->create($customerOrderItem);

                    #Create order item status
                    $this->orderItemStatus->create([
                                                        'order_id'             => $getOrderDetails->id ??'',
                                                        'item_id'              => $getItemDetail->id??'',
                                                        'customer_id'          => $request->customer_id ?? null,
                                                        'salesman_id'          => $this->apiMaskedServices->userId() ??'',
                                                   ]);

                    
                    #Create order history activity
                    OrderActivity::createOrderActivity($getOrderDetails->id,$getItemDetail->id,$this->apiMaskedServices->userId(),$request->customer_id);
                    

                }

                #Update final delivery date
                #$getOrderDetails->update(['delivery_date'=>$getFinalDeliveryDate]);

            }else{
                $customerOrder = [
                                    'slug'              => $this->slugServices->mediumSlug() ??"",
                                    'customer_id'       => $request->customer_id ?? Null,
                                    'order_no'          => str_pad($this->order->count()+1, 4, '0', STR_PAD_LEFT) ??"",
                                    'order_type'        => 1 ??"", #Here order_type represent normal order by salesman(1) or fabric selling(2)
                                    'order_add_from'    => $request->order_type ??"", #here order_type represent order added by salesman or measurment
                                    'status'            => 0 ??"",
                                    'total_item'        => $request->total_item ?? 0,
                                    'stitching_amount'  => $request->stitching_amount ?? 0,
                                    'discount_coupon'   => $request->discount_coupon ??"",
                                    'discount_amount'   => $request->discount_amount ?? 0,
                                    'delivery_date'     => $getFinalDeliveryDate ?? Null,
                                    'total_payment'     => $request->total_payment ?? 0,
                                    'added_by'          => $this->apiMaskedServices->userId() ??'',
                                 ];
                $getOrderDetails = $this->order->create($customerOrder);

                foreach($request->item as $item){

                    #Get final delivery date for order
                    if($item['delivery_date']){
                        $item_delivery_date = $getFinalDeliveryDate->gt(Carbon::parse($item['delivery_date'])) ? Carbon::parse($item['delivery_date']) : $getFinalDeliveryDate ;
                    }else{
                        $item_delivery_date = $getFinalDeliveryDate;
                    }
                    
                    #Get garment details
                    $getGarmentDetail = $this->garments->whereId($item['garment_type'])->first();
                    
                    $customerOrderItem = [
                                            'slug'                  => $this->slugServices->mediumSlug() ??"",
                                            'order_id'              => $getOrderDetails->id ??'', 
                                            'item_no'               => substr($getGarmentDetail->name,0,2)."_".str_pad($this->orderDetail->count()+1, 4, '0', STR_PAD_LEFT) ??"",
                                            'garment_type'          => $item['garment_type'] ??'', 
                                            'qty'                   => $item['qty'] ?? 0,   
                                            'stitching_amount'      => $item['stitching_amount'] ?? 0, 
                                            'buttons'               => $item['buttons'] ?? 0, 
                                            //'quality'               => $item['quality'] ?? 0, 
                                            'good_quality'          => $item['good_quality'] ?? 0, 
                                            'kacha_quality'         => $item['kacha_quality'] ?? 0,  
                                            'embroidery_amount'     => $item['embroidery_amount'] ??0, 
                                            'extra_amount'          => $item['extra_amount'] ?? 0, 
                                            'total_amount'          => $item['total_amount'] ?? 0, 
                                            'booking_date'          => Carbon::now()->format('Y-m-d') ??'', 
                                            'delivery_date'         => $item_delivery_date ?? Null, 
                                            'garment_photo'         => $item['garment_photo'] ?? NULL, 
                                            'garment_video'         => $item['garment_video'] ?? NULL, 
                                            'garment_audio'         => $item['garment_audio'] ?? NULL,
                                            'fabric_image'          => $item['fabric_image'] ?? NULL,  
                                            'added_by'              => $this->apiMaskedServices->userId() ??'',
                                         ];
                    #Create order item 
                    $getItemDetail = $this->orderDetail->create($customerOrderItem);

                    #Create order item status
                    $this->orderItemStatus->create([
                                                        'order_id'             => $getOrderDetails->id ??'',
                                                        'item_id'              => $getItemDetail->id??'',
                                                        'customer_id'          => $request->customer_id ?? NULL,
                                                        'salesman_id'          => $this->apiMaskedServices->userId() ??'',
                                                    ]);

                    #Create order history activity
                    OrderActivity::createOrderActivity($getOrderDetails->id,$getItemDetail->id,$this->apiMaskedServices->userId(),$request->customer_id);

                }
                #Update final delivery date
                #$getOrderDetails->update(['delivery_date'=>$getFinalDeliveryDate]);

            }

            DB::commit();
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Order Created Successfully !!', 
                                        'orderNo'       => $getOrderDetails->order_no ??'',
                                        'id'            => $getOrderDetails->id ??'',   
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order details Salesman & Measurment App Function".$e->getMessage().'---'.$e->getLine()); 
            DB::rollBack();
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Delivery date from garment preparation table
     * @param  Garment id
     * @return return delivery date
     */
    public function getGarmentDeliveryDate($garmentId)
    {
        try{
            $getGarmentPreparationTime = $this->garmentPreparationTime->whereId($garmentId)->first();
            if(!empty($getGarmentPreparationTime)){
                // if($getGarmentPreparationTime->status == 1){
                    
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Delivery date fetched successfully.', 
                                                #'data'              => Carbon::parse(Carbon::createFromFormat('Y-m-d',$getGarmentPreparationTime->till_booked_date)->addDay())->format('Y-m-d') ??'',
                                                'data'               => $getGarmentPreparationTime->till_booked_date ??'',
                                            ],$this->success_code);
                // }else{
                
                //     $getGarmentOrderDetail = $this->orderDetail->where('garment_type',$garmentId)->where('status','!=',0)->count();
                    
                //     $getGarmentPrepartionPerDay = $getGarmentPreparationTime->total_garment ?? 1;
                    
                    
                //     #If no. of order is less then per day preparation
                //     if($getGarmentPrepartionPerDay > $getGarmentOrderDetail){
                //        $deliveryDate = Carbon::parse(Carbon::now())->format('Y-m-d');
                //     }else{
                //         $perDayOrder = $getGarmentOrderDetail/$getGarmentPrepartionPerDay ?? 1;
                //         $deliveryDate = Carbon::parse(Carbon::now()->addDay(floor($perDayOrder)))->format('Y-m-d');
                //     }
                    
                //     return response()->json([
                //                                 'status_code'        => $this->success_code,
                //                                 'status'             => $this->success,
                //                                 'message'            => 'Delivery date fetched successfully.', 
                //                                 'data'               => $deliveryDate,
                //                             ],$this->success_code);
                // }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Garment Preparation Time Not Found.', 
                                        ],$this->error_code);
            } 
            

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Delivery date from garment date (Delivery date) Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
    
    /**
     * @method Fetch Tailor Availability For Measurment
     * @param 
     * @return tailor list
     */
    public function fetchTailorAvailabilityForMeasurment()
    {
        try{
            $getAllTailorsTakingMeasurements = $this->measurmentTime->select('tailor_id')
            ->whereHas('getUserDetail', function ($query) {
                $query->where('status', 1)->where('role_id', 3);
            })
            ->groupBy('tailor_id')->get();
            #store tailor details
            $tailorDetails = [];
            if(count($getAllTailorsTakingMeasurements)){

                foreach($getAllTailorsTakingMeasurements as $getAllTailorsTakingMeasurement){
                   

                    $getTailorMeasurmentDetails = $this->measurmentTime->select('time','body_type')->where(['tailor_id'=>$getAllTailorsTakingMeasurement->tailor_id])->get();
                    
                    
                    $tailorPerOrderMeasurmentTime = $getTailorMeasurmentDetails->sum('time');
                    $getCustomerDetails = $this->customer->where([
                                                                  'measurment_assign_to' =>$getAllTailorsTakingMeasurement->tailor_id,
                                                                  'measurment_status'    =>0
                                                                 ])->get();
                    if(count($getCustomerDetails)){
                        $tailorDetails[] = [
                                                'tailor_id'      => $getAllTailorsTakingMeasurement->tailor_id ??'',
                                                'tailor_name'    => $getAllTailorsTakingMeasurement->getUserDetail->name ??'',
                                                'occupuied_time' => $tailorPerOrderMeasurmentTime * count($getCustomerDetails) ??'',
                                            ];
                     
                    }else{
                        $tailorDetails[] = [
                                                'tailor_id'      => $getAllTailorsTakingMeasurement->tailor_id ??'',
                                                'tailor_name'    => $getAllTailorsTakingMeasurement->getUserDetail->name ??'',
                                                'occupuied_time' => 0 ??'',
                                            ];
                    }                                             
                }

                return ['status'=>true,'data'=>$tailorDetails];
            }else{
                return ['status'=>false,'data'=>$tailorDetails];
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Fetch Tailor Availability For Measurment Function".$e->getMessage()); 
            return ['status'=>false,'data'=>[]];
        }
    }
    
    /**
     * @method Get All tailor taking measurment
     * @param 
     * @return tailor list
     */
    public function getAllTailorTakingMeasurment()
    {
        try{
            #Get tailor availability
            $getTailorData = $this->fetchTailorAvailabilityForMeasurment();
            
            if($getTailorData['status']){
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Tailors Details Fetched Successfully.', 
                                            'data'               => $getTailorData['data'],
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Oops Tailors Not Found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get All tailor taking measurment Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }


    /**
     * @method Assign tailor for measurment
     * @param tailor id, order id, type(1 for Mannual/ 2 for Auto)
     * @return current order List
     */
    public function assignTailorForMeasurment(Request $request)
    {
        try{
            if($request->type == 1){
                #$getOrderDetail = $this->order->where(['id'=>$request->orderId])->first();

                $getCustomer = $this->customer->whereId($request->customer_id)->first();

                #$getOrderDetail->update(['measurment_assign_to'=>$request->tailorId]);

                if($getCustomer){
                    $this->customer->whereId($request->customer_id)->update([
                                                                        'measurment_assign_by'=>$this->apiMaskedServices->userId(),
                                                                        'measurment_assign_to'=>$request->tailorId,
                                                                        'measurment_status'   =>0
                                                                    ]);
                    #Create notification on assign for measurment
                    #Notification::create(['type' => 2 ??'','order_id' => $request->orderId ??'','description'  => $getOrderDetail->order_no."-Order assigned for measurment." ??'','assign_to'=>$request->tailorId]);

                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Tailor Assigned For Measurment.', 
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'        => $this->error_code,
                                                'status'             => $this->error,
                                                'message'            => 'Customer detail not found.', 
                                            ],$this->error_code);
                }
                
            }else{  
                #Get tailor availability
                $getTailorData = $this->fetchTailorAvailabilityForMeasurment();
                if($getTailorData['status']){
                    
                    #Get the tailor getting least time
                    $smallestOccupiedTime = min(array_column($getTailorData['data'], 'occupuied_time'));
                    
                    
                    foreach($getTailorData['data'] as $data){
                        if($data['occupuied_time'] == $smallestOccupiedTime){
                            
                            $getCustomer = $this->customer->whereId($request->customer_id)->first();

                            if($getCustomer){
                                $this->customer->whereId($request->customer_id)->update([
                                                                                            'measurment_assign_by'=>$this->apiMaskedServices->userId(),
                                                                                            'measurment_assign_to'=>$data['tailor_id'],
                                                                                            'measurment_status'   =>0
                                                                                        ]);


                                #Create notification on assign for measurment
                                # Notification::create(['type' => 2 ??'','order_id' => $request->orderId ??'','description'  => $getOrderDetail->order_no."-Order assigned for measurment." ??'','assign_to'=>$request->tailorId]);
            
                                return response()->json([
                                                            'status_code'        => $this->success_code,
                                                            'status'             => $this->success,
                                                            'message'            => 'Tailor Assigned For Measurment.',
                                                            'tailor_name'        => $data['tailor_name'] ??'',
                                                        ],$this->success_code);
                            }else{
                                return response()->json([
                                                            'status_code'        => $this->error_code,
                                                            'status'             => $this->error,
                                                            'message'            => 'Customer detail not found.', 
                                                        ],$this->error_code);
                            }
                        }
                    }
                    
                    
                }else{
                    return response()->json([
                                                'status_code'        => $this->error_code,
                                                'status'             => $this->error,
                                                'message'            => 'Tailor Not Found.', 
                                            ],$this->error_code);
                }
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Assign tailor for measurment Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }


    /**
     * @method Get Salesman Current Order
     * @param customer id
     * @return current order List
     */
    public function getCurrentOrder($customerId)
    {
        try{
            $getCustomerDetails = $this->customer->select('name','contact','avtar','customer_id')->whereId($customerId)->first();
            $customerDetail = [
                                'name'       =>$getCustomerDetails->name ??'',
                                'contact'    =>$getCustomerDetails->contact ??'',   
                                'avtar'      =>$getCustomerDetails->avtar ??'',
                                'customer_id'=>$getCustomerDetails->customer_id ??'',
                              ];
            $getCurrentOrders = DB::table('orders')->join('order_details', 'orders.id', '=', 'order_details.order_id') 
                                                   ->select(
                                                                'orders.id',
                                                                'order_no',
                                                                'orders.delivery_date',
                                                                'orders.created_at',
                                                                'orders.customer_id',
                                                                'orders.total_payment',
                                                                DB::raw('count(order_details.id) as total_items'),  // Count the number of order details (items)
                                                                DB::raw('count(CASE WHEN order_details.status != 0 THEN 1 END) as pending_items')  // Count the number of order details (items)
                                                           )->where([
                                                                        'orders.status'      => 0,
                                                                        #'orders.added_by'    => $this->apiMaskedServices->userId(),
                                                                        'orders.customer_id' => $customerId
                                                                    ])->groupBy('orders.id', 'order_no', 'orders.delivery_date', 'orders.created_at', 'orders.customer_id')
                                                                      ->latest()->get();
            $currentOrder = [];                                            
            foreach($getCurrentOrders as $getCurrentOrder){
                #Get Payment details
                $getTotalPayment = $this->payment->select('id','order_id','paid_amount')->where('order_id',$getCurrentOrder->id)->get();
                $currentOrder[] = [
                                    'id'                 =>  $getCurrentOrder->id ??'',
                                    'order_no'           =>  $getCurrentOrder->order_no ??'',
                                    'delivery_date'      =>  $getCurrentOrder->delivery_date ??'',
                                    'order_date'         => carbon::parse($getCurrentOrder->created_at)->format('Y-m-d') ??'',
                                    'total_items'        =>  $getCurrentOrder->total_items ??'',
                                    'pending_items'      =>  $getCurrentOrder->pending_items ??'',
                                    'total_amount'       =>  $getCurrentOrder->total_payment ?? '',
                                    'paid_amount'        =>  $getTotalPayment->sum('paid_amount') ?? '',
                                  ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Current Order Fetched Successfully !!', 
                                        'data'               => $currentOrder,
                                        'customerDetail'     => $customerDetail
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Current Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Salesman History Order
     * @param customer id
     * @return current order List
     */
    public function getHistoryOrder($customerId)
    {
        try{
            $getCustomerDetails = $this->customer->select('name','contact','avtar','customer_id')->whereId($customerId)->first();
            $customerDetail = [
                                'name'       =>$getCustomerDetails->name ??'',
                                'contact'    =>$getCustomerDetails->contact ??'',
                                'avtar'      =>$getCustomerDetails->avtar ??'',
                                'customer_id'=>$getCustomerDetails->customer_id ??'',
                              ];
            $getHistoryOrders = DB::table('orders')->join('order_details', 'orders.id', '=', 'order_details.order_id') 
                                                   ->select('orders.id','order_no','orders.delivery_date','orders.created_at','orders.customer_id','orders.total_payment',DB::raw('count(order_details.id) as items'))->where([
                                                            'orders.status' => 1,
                                                            #'orders.added_by' => $this->apiMaskedServices->userId(),
                                                            'orders.customer_id' => $customerId
                                                            ])->groupBy('orders.id', 'order_no', 'orders.delivery_date', 'orders.created_at', 'orders.customer_id')
                                                              ->latest()->get();
            $orderHistory = [];                                            
            foreach($getHistoryOrders as $getHistoryOrder){
                
                #Get Payment details
                $getTotalPayment = $this->payment->select('id','order_id','paid_amount')->where('order_id',$getHistoryOrder->id)->get();

                $orderHistory[] = [
                                    'id'           =>  $getHistoryOrder->id ??'',
                                    'order_no'     =>  $getHistoryOrder->order_no ??'',
                                    'delivery_date'=>  $getHistoryOrder->delivery_date ??'',
                                    'order_date'   => carbon::parse($getHistoryOrder->created_at)->format('Y-m-d') ??'',
                                    'items'        =>  $getHistoryOrder->items ??'',
                                    'total_amount' =>  $getHistoryOrder->total_payment ?? '',
                                    'paid_amount'  => $getTotalPayment->sum('paid_amount') ?? '',
                                  ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'History Order Fetched Successfully !!', 
                                        'data'               => $orderHistory,
                                        'customerDetail'     => $customerDetail
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman History Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Salesman Order without Customer
     * @param 
     * @return order witout customer list List
     */
    public function getOrderWithoutCustomer(Request $request)
    {
        try{
            $getOrderListQuery = $this->order->select('id','order_no','total_item','created_at')->whereNull('customer_id')->where('added_by',$this->apiMaskedServices->userId())->latest();
            $searchKey = $request->search;
                if($searchKey){
                    $getOrderListQuery->where(function($getOrderListQuery)  use($searchKey){
                          $getOrderListQuery->where('order_no','like','%' . $searchKey . '%');
                    });
                }

                $getOrders = $getOrderListQuery->paginate($request->per_page,['*'],'page',$request->page_no);
                $getOrderList = [];
                foreach($getOrders as $orderData){
                    $getOrderList[] = [
                                        'id'         =>$orderData->id ??'',
                                        'order_no'   =>$orderData->order_no ??'',
                                        'total_item' =>$orderData->total_item ??'',
                                        'created_at' =>$orderData->created_at ??'',
                                      ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Order without customer Fetched Successfully !!', 
                                            'data'               => $getOrderList,
                                        ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Orders without customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Assign Customer to order
     * @param order id and customer id
     * @return response
     */
    public function assignCustomerToOrder($orderId,$customerId)
    {
        try{
            $getOrderDetails= $this->order->whereId($orderId)->whereNull('customer_id')->first();
            if(!empty($getOrderDetails)){
                $getCustomerDetails = $this->customer->whereId($customerId)->first();
                if(!empty($getCustomerDetails)){
                    $this->order->whereId($orderId)->update(['customer_id'=>$customerId]);
                    $this->orderHistory->where('order_id',$orderId)->update(['customer_id'=>$customerId]);
                    $this->orderItemStatus->where('order_id',$orderId)->update(['customer_id'=>$customerId]);
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Order Updated Successfully !!', 
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'        => $this->error_code,
                                                'status'             => $this->error,
                                                'message'            => 'Customer Details Not Found.', 
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'        => $this->error_code,
                                            'status'             => $this->error,
                                            'message'            => 'Order Details Not Found.', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Assign Customer to Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Salesman List for fabric selling
     * @param  pagination and search
     * @return list
     */
    public function salesmanListForFbSelling(Request $request)
    {
        try{
            $getRole = $this->role->select('id')->where('name','Salesman')->first();
            $usersQuery = $this->user->where('role_id',$getRole->id);

            $searchKey = $request->search;
            if($searchKey){
                $usersQuery->where(function($usersQuery) use ($searchKey){
                    $usersQuery->where('name','like',"%{$searchKey}%");
                });
            }
            
            $users = $usersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $userData= [];
            foreach($users as $user){
                $fbSellingOrderCount = $this->fabricSelling->where([  
                                                                        'added_by'         =>$user->id,
                                                                    ])->count(); 
                $latestFbSellingOrder = $this->fabricSelling->where([
                                                                        'added_by'         =>$user->id,
                                                                        'payment_status'   =>1,
                                                                        'status'           =>0,
                                                                    ])->latest()->first();
                $newOrderCount = $this->fabricSelling->where([
                                                                'added_by'         =>$user->id,
                                                                'payment_status'   =>1,
                                                            ])->whereIn('status',[0,1])->count(); 
                if(!empty($latestFbSellingOrder)){

                    $userData[] = [
                                    'id'            => $user->id ??'',
                                    'name'          => $user->name ??'',
                                    'avtar'         => $user->avtar ??'',
                                    'orders'        => $fbSellingOrderCount ??'',
                                    'newOrderCount' => $newOrderCount ??'',
                                    'order_time'   => (!empty($latestFbSellingOrder))?Carbon::parse($latestFbSellingOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]):""??'',
                                  ];
                }
            }  
            
            return response()->json([
                                        'status_code'          => $this->success_code,
                                        'status'               => $this->success,
                                        'message'              => 'Get Salesman List', 
                                        'data'                 => $userData,
                                        'totalFbSellingOrder'  => $this->fabricSelling->count(),
                                        'totalSalesman'        => $users->total(),
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman List For Fabric Selling Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Salesman fabric selling Order list
     * @param  pagination and search
     * @return list
     */
    public function getSalesmanFbSellingOrder(Request $request,$salesmanId)
    {
        try{
            $orderQuery = $this->fabricSelling->select('fabric_sellings.id as orders_id','fabric_sellings.customer_id as customer_id','fabric_sellings.added_by as orders_added_by','fabric_sellings.created_at as created_at','fabric_sellings.status as status')
                                                ->where([
                                                            'fabric_sellings.status'         => 0,
                                                            'fabric_sellings.added_by'       => $salesmanId,
                                                            'fabric_sellings.payment_status' => 1,
                                                        ])->latest();
                                                        #])->whereIn('fabric_sellings.status',[0,1,2,3])->latest();

                $searchKey = $request->search;
                if($searchKey){
                    $orderQuery->join('customers','fabric_sellings.customer_id','=','customers.id')->where(function($orderQuery) use ($searchKey){
                            $orderQuery->where('customers.customer_id','like',"%{$searchKey}%")
                            ->orWhere('customers.name','like',"%{$searchKey}%");
                        });
                }

                $getOrders = $orderQuery->paginate($request->per_page,['*'],'page',$request->page_no);

                $customerOrderData = [];
                foreach($getOrders as $getOrder){

                $customerOrderData[] = [
                                            'id'            => $getOrder->orders_id ??'',
                                            'name'          => $getOrder->customer->name ??'',
                                            'customer_id'   => $getOrder->customer->customer_id ??'',
                                            'avtar'         => $getOrder->customer->avtar ??'',
                                            'created_at'    => Carbon::parse($getOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]),
                                        ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Customer Fetched successfully.', 
                                            'data'               => $customerOrderData,
                                            'totalOrders'        => $getOrders->total(),
                                        ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get customer order List For Fabric Selling Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Fabric selling Order details 
     * @param fb selling order Id
     * @return fb selling order details
     */
    public function getFbricSellingOrdersDetails($fbOrderId)
    {
        try{
            $getOrderDetails = $this->fabricSellingItem->where('fabric_selling_id',$fbOrderId)->get();
            if(!empty($getOrderDetails)){
                $getOrders = $this->fabricSelling->whereId($fbOrderId)->first();
                
                $customerData =[
                                'name'         => $getOrders->customer->name??'',
                                'customer_id'  => $getOrders->customer->customer_id??'',
                                'avtar'        => $getOrders->customer->avtar??'',
                               ];
                #get Fabric selling order item details
                $orderDetails = [];
                foreach($getOrderDetails as $getOrderDetail){
                $orderDetails[] = [
                                    'order_item_id'        => $getOrderDetail->id ??'',
                                    'article_image'        => json_decode($getOrderDetail->getInventory->images ??'') ??'',
                                    'article_no'           => $getOrderDetail->getInventory->article_no ??'',
                                    'mfid'                 => $getOrderDetail->getInventory->mfid ??'',
                                    'qty'                  => $getOrderDetail->getInventory->qty ??'',
                                    'vendor_name'          => $getOrderDetail->getInventory->vendor->company_name ??'',
                                    'selling_price'        => $getOrderDetail->getInventory->selling_price ??'',
                                    'order_qty'            => $getOrderDetail->qty ??'',
                                    'block_no'             => $getOrderDetail->getInventory->block_no ??'',
                                    'item_qr'              => $getOrderDetail->item_qr ??'',
                                    'item_receive_status'  => $getOrderDetail->receive_by_inventory ??'',
                                    'customer_id'          => $getOrderDetail->getFabricSelling->customer->customer_id ??'',
                                  ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Fabric selling Details.', 
                                            'order_id'           => $getOrders->id ??"",
                                            'order_no'           => $getOrders->order_no ??"",
                                            'delivery_status'    => $getOrders->status ??"",
                                            'data'               => $orderDetails,
                                            'customerData'       => $customerData
                                        ],$this->success_code); 

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric selling Order Details Not Found', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Fabric Selling Order details Inverntory  App Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method update Order Receive Status before ge  generating qr
     * @param update Order item Receive Status to 1
     * @return response
     */
    public function updateFbOrderReceiveStatus($fbOrderItemId,$inventoryQrCode)
    {
        try{
            $getInventoryDetails = $this->inventory->where('qr_code',$inventoryQrCode)->first();
            if(!empty($getInventoryDetails)){
                $getFbOrderItemDetails = $this->fabricSellingItem->whereId($fbOrderItemId)->first();
                if(!empty($getFbOrderItemDetails)){
                    if($getFbOrderItemDetails->article_no == $getInventoryDetails->article_no){
                        $getFbOrderItemDetails->update(['receive_by_inventory'=>1]);
                         return response()->json([
                                                    'status_code'           => $this->success_code,
                                                    'status'                => $this->success,
                                                    'message'               => 'Fabric Details Processed Successfully !!', 
                                                    'item_receive_status'   => 1 ??"",
                                                 ],$this->success_code); 
                    }else{
                        return response()->json([
                                                    'status_code'  => $this->error_code,
                                                    'status'       => $this->error,
                                                    'message'      => 'Fabric Details Not Valid for Processing !!', 
                                                ],$this->error_code); 
                    }
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Fabric Item Detail Not Found !!', 
                                            ],$this->error_code); 
                }
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric Detail Not Found !!', 
                                        ],$this->error_code); 
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Generate fabric selling item qr code
     * @param fabric selling order item id
     * @return qrcode
     */
    public function generateFbOrderItmeQr($orderItemId)
    {
        try{
            $getOrderDetails = $this->fabricSellingItem->with(['getInventory'])->whereId($orderItemId)->first();
            
            if(!empty($getOrderDetails)){
                if(empty($getOrderDetails->item_qr)){
                    $getQrCode = $this->slugServices->smallSlug() ??'';
                    $qrCodeDetails = [
                                       'item_qr'    => $getQrCode ??'',
                                       'updated_by' => $this->apiMaskedServices->userId() ??'',
                                     ];
                                     
                    #Update order details
                    $getOrderDetails->update($qrCodeDetails);
                    
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'QR Generated Successfully !!', 
                                                'article_no'         => $getOrderDetails->getInventory->article_no ?? '',
                                                'mfid'               => $getOrderDetails->getInventory->mfid ??'',
                                                'customer_id'        => $getOrderDetails->getFabricSelling->customer->customer_id ??'',
                                                'item_qr'            => $qrCodeDetails['item_qr'] ??'',
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Qr Code Already Generated.',
                                                'item_qr'      => $getOrderDetails->item_qr ??'',

                                            ],$this->error_code); 
                }
                 
            }else{
                
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric Selling Details Not Found', 
                                        ],$this->error_code); 
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Generate Fabric Selling order item qr code Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Send Fabric selling Order to delivery App
     * @param fabrix selling order id
     * @return response
     */
    public function sendFabricSellingOrderForDelivery($fbOrderId)
    {
        try{
            $getOrders = $this->fabricSelling->whereId($fbOrderId)->first();
            if(!empty($getOrders)){
                #Send to delivery app
                $getOrders->update(['status'=>1]);
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Order Send For Delivery.', 
                                            'order_no'           => $getOrders->order_no ?? '',
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric Selling Details Not Found', 
                                        ],$this->error_code); 
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Send Fabric selling Order to delivery App".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }



    #---------------------------------------History order list in Inventory salesman wise--------------------
    
    /** 
     * @method  Get salesman list, having delivered  orders
     * @param  page_no, per_page, search
     * @return  salesman list
     */
    public function getSalesmanDeleveredOrderList(Request $request)
    {
        try{
                $getRole = $this->role->select('id')->where('name','Salesman')->first();
                $usersQuery = $this->user->where('role_id',$getRole->id);

                $searchKey = $request->search;
                if($searchKey){
                    $usersQuery->where(function($usersQuery) use ($searchKey){
                        $usersQuery->where('name','like',"%{$searchKey}%");
                    });
                }
                
                $users = $usersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
                $userData= [];
                foreach($users as $user){
                    $orderCount = $this->order->where('added_by',$user->id)->count(); 

                    $deliveredOrderCount = $this->orderItemStatus->select('order_item_statuses.*','order_details.*')
                                                                ->join('order_details','order_details.id','=','order_item_statuses.item_id')
                                                                ->where('order_item_statuses.inventory_status',4)
                                                                ->where('order_details.added_by', $user->id)
                                                                ->groupBy('order_item_statuses.order_id')
                                                                ->get();
                    if(count($deliveredOrderCount) > 0){
                        $userData[] = [
                                        'id'                       => $user->id ??'',
                                        'name'                     => $user->name ??'',
                                        'avtar'                    => $user->avtar ??'',
                                        'total_salesman_orders'    => $orderCount ??'',
                                        'delivered_order'          => count($deliveredOrderCount) ??'',
                                      ];
                    }

                }  
                
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Salesman Delivered Orders.', 
                                            'data'               => $userData,
                                            'totalOrder'         => $this->order->count(),
                                            'totalSalesman'      => $users->total(),
                                        ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman delivered Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Salesman Customer Delivered Orders 
     * @param salesman id
     * @return 
     */
    public function getSalesmanCustomerDeliveredOrder(Request $request,$salesmanId)
    {
        try{

            $orderQuery = $this->orderItemStatus->select('order_item_statuses.*')
                                                ->join('order_details','order_details.id','=','order_item_statuses.item_id')
                                                ->join('customers','customers.id','=','order_item_statuses.customer_id')
                                                ->where('order_item_statuses.inventory_status',4)
                                                ->where('order_details.added_by', $salesmanId)
                                                ->groupBy('order_item_statuses.order_id')
                                                ->latest('order_details.created_at');

            $searchKey = $request->search;
            if($searchKey){
                $orderQuery->where(function($orderQuery) use ($searchKey){
                    $orderQuery->where('customers.customer_id','like',"%{$searchKey}%")
                    ->orWhere('customers.name','like',"%{$searchKey}%");
                });
            }
            
            $getOrders = $orderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
           
            $customerOrderData = [];
            foreach($getOrders as $getOrder){

                $customerOrderData[] = [
                                            'id'            =>$getOrder->order_id ??'',
                                            'name'          =>$getOrder->customer->name ??'',
                                            'customer_id'   =>$getOrder->customer->customer_id ??'',
                                            'avtar'          =>$getOrder->customer->avtar ??'',
                                            'created_at'    =>Carbon::parse($getOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]),
                                       ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Customer Fetched successfully.', 
                                        'data'               => $customerOrderData,
                                        'totalOrders'        => $getOrders->total(),
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Customer Delivered Orders Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method get Customer Delivered Order 
     * @param  order Id 
     * @return order details with items
     */
    public function getCustomerDeliveredOrder($orderId)
    {
        try{
            $getOrderDetails = $this->orderDetail->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')
                                                 ->where([
                                                            'order_details.order_id'=>$orderId,
                                                            'order_item_statuses.inventory_status'=>4
                                                         ])
                                                 ->get();
            if(count($getOrderDetails)){
                $getOrders = $this->order->where('id',$orderId)->first();
                if(!empty($getOrders)){
                    $customerData =[
                                        'name'         => $getOrders->getCustomer->name??'',
                                        'customer_id'  => $getOrders->getCustomer->customer_id??'',
                                        'avtar'        => $getOrders->getCustomer->avtar??'',
                                   ];
                    #getVendor
                    $orderDetails = [];
                    foreach($getOrderDetails as $getOrderDetail){
                    $orderDetails[] = [
                                        'order_item_id'        => $getOrderDetail->id ??'',
                                        'article_image'        => json_decode($getOrderDetail->getInventory->images ??'') ??'',
                                        'item_name'            => $getOrderDetail->getGarments->name ??'',
                                        'item_no'              => $getOrderDetail->item_no ??'',
                                        'article_no'           => $getOrderDetail->getInventory->article_no ??'',
                                        'mfid'                 => $getOrderDetail->getInventory->mfid ??'',
                                        'qty'                  => $getOrderDetail->getInventory->qty ??'',
                                        'vendor_name'          => $getOrderDetail->getInventory->vendor->company_name ??'',
                                        'garment_photo'        => json_decode($getOrderDetail->garment_photo) ??'',
                                        'selling_price'        => $getOrderDetail->getInventory->selling_price ??'',
                                        'order_qty'            => $getOrderDetail->qty ??'',
                                        'block_no'             => $getOrderDetail->getInventory->block_no ??'',
                                        'item_qr'              => $getOrderDetail->item_qr ??'',
                                        'item_receive_status'  => $getOrderDetail->item_receive_status ??'',
                                        'customer_id'          => $getOrderDetail->getOrder->customer->customer_id ??'',
                                        'embroidery'           => ($getOrderDetail->embroidery_amount > 0) ? 1 : 0,
                                        'delivery_date'        => $getOrderDetail->delivery_date ??'',
                                        'current_status'       => $this->apiMaskedServices->getOrderStaus($getOrderDetail->getOrderDetailStatus->item_current_status) ??'',
                                    ];
                    }
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Order Fetched successfully.', 
                                                'order_no'           => $getOrders->order_no ??"",
                                                'data'               => $orderDetails,
                                                'customerData'       => $customerData
                                            ],$this->success_code); 

                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Order Details Not Found', 
                                            ],$this->error_code);
                }
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Details Not Found', 
                                        ],$this->error_code);
            }
                
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Customer Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get order item history
     * @param order item id
     * @return history List
     */
    public function gerOrderHistory($itemQrCode)
    {
        try{
            $getOrderDetails = $this->orderDetail->select('id')->where('item_qr',$itemQrCode)->first();   
            if(!empty($getOrderDetails)){
                $getOrderHistory = $this->orderHistory->select('id','order_id','item_id','description','created_at')->where('item_id',$getOrderDetails->id)->orderBy('created_at','desc')->get();
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Order Fetched successfully.', 
                                            'data'               => $getOrderHistory,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Item History Not Found', 
                                        ],$this->error_code); 
            }               
             
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order Item History List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }


    /**
     * @method Get Salesman List for fabric selling history
     * @param  pagination and search
     * @return list
     */
    public function salesmanListForFbSellingHistory(Request $request)
    {
        try{
            $getRole = $this->role->select('id')->where('name','Salesman')->first();
            $usersQuery = $this->user->where('role_id',$getRole->id);

            $searchKey = $request->search;
            if($searchKey){
                $usersQuery->where(function($usersQuery) use ($searchKey){
                    $usersQuery->where('name','like',"%{$searchKey}%");
                });
            }
            
            $users = $usersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $userData= [];
            foreach($users as $user){
                $fbSellingOrderCount = $this->fabricSelling->where([  
                                                                        'added_by'         =>$user->id,
                                                                    ])->count(); 

                $newOrderCount = $this->fabricSelling->where([
                                                                'added_by'         =>$user->id,
                                                                'payment_status'   =>1,
                                                                'status'           =>1,
                                                            ])->count(); 
                if(!empty($newOrderCount)){

                    $userData[] = [
                                    'id'            => $user->id ??'',
                                    'name'          => $user->name ??'',
                                    'avtar'         => $user->avtar ??'',
                                    'orders'        => $fbSellingOrderCount ??'',
                                    'newOrderCount' => $newOrderCount ??'',
                                  ];
                }
            }  
            
            return response()->json([
                                        'status_code'          => $this->success_code,
                                        'status'               => $this->success,
                                        'message'              => 'Get Salesman List', 
                                        'data'                 => $userData,
                                        'totalFbSellingOrder'  => $this->fabricSelling->count(),
                                        'totalSalesman'        => $users->total(),
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman List For History Of Fabric Selling Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Salesman fabric selling Order History list
     * @param  pagination and search
     * @return list
     */
    public function getSalesmanFbSellingOrderHistory(Request $request,$salesmanId)
    {
        try{
            $orderQuery = $this->fabricSelling->select('fabric_sellings.id as orders_id','fabric_sellings.customer_id as customer_id','fabric_sellings.added_by as orders_added_by','fabric_sellings.status','fabric_sellings.created_at as created_at')
                                                ->where([
                                                            'fabric_sellings.added_by'         => $salesmanId,
                                                            'fabric_sellings.payment_status'   => 1,
                                                            'fabric_sellings.status'           => 1,
                                                        ])->latest();
                                                        

                $searchKey = $request->search;
                if($searchKey){
                    $orderQuery->join('customers','fabric_sellings.customer_id','=','customers.id')->where(function($orderQuery) use ($searchKey){
                            $orderQuery->where('customers.customer_id','like',"%{$searchKey}%")
                            ->orWhere('customers.name','like',"%{$searchKey}%");
                        });
                }

                $getOrders = $orderQuery->paginate($request->per_page,['*'],'page',$request->page_no);

                $customerOrderData = [];
                foreach($getOrders as $getOrder){

                $customerOrderData[] = [
                                            'id'            => $getOrder->orders_id ??'',
                                            'name'          => $getOrder->customer->name ??'',
                                            'customer_id'   => $getOrder->customer->customer_id ??'',
                                            'avtar'         => $getOrder->customer->avtar ??'',
                                            'created_at'    => Carbon::parse($getOrder->getRawOriginal('created_at'))->diffForHumans(['options'=>Carbon::ONE_DAY_WORDS]),
                                        ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Customer Fetched successfully.', 
                                            'data'               => $customerOrderData,
                                            'totalOrders'        => $getOrders->total(),
                                        ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get customer history order List For Fabric Selling Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Fabric selling Order History details 
     * @param fb selling order Id
     * @return fb selling order details
     */
    public function getFbricSellingOrdersHistoryDetails($fbOrderId)
    {
        try{
            $getOrderDetails = $this->fabricSellingItem->where('fabric_selling_id',$fbOrderId)->get();
            if(!empty($getOrderDetails)){
                $getOrders = $this->fabricSelling->whereId($fbOrderId)->first();
                
                $customerData =[
                                'name'         => $getOrders->customer->name??'',
                                'customer_id'  => $getOrders->customer->customer_id??'',
                                'avtar'        => $getOrders->customer->avtar??'',
                               ];
                #get Fabric selling order item details
                $orderDetails = [];
                foreach($getOrderDetails as $getOrderDetail){
                $orderDetails[] = [
                                    'order_item_id'        => $getOrderDetail->id ??'',
                                    'article_image'        => json_decode($getOrderDetail->getInventory->images ??'') ??'',
                                    'article_no'           => $getOrderDetail->getInventory->article_no ??'',
                                    'mfid'                 => $getOrderDetail->getInventory->mfid ??'',
                                    'qty'                  => $getOrderDetail->getInventory->qty ??'',
                                    'vendor_name'          => $getOrderDetail->getInventory->vendor->company_name ??'',
                                    'selling_price'        => $getOrderDetail->getInventory->selling_price ??'',
                                    'order_qty'            => $getOrderDetail->qty ??'',
                                    'block_no'             => $getOrderDetail->getInventory->block_no ??'',
                                    'item_qr'              => $getOrderDetail->item_qr ??'',
                                    'item_receive_status'  => $getOrderDetail->receive_by_inventory ??'',
                                    'customer_id'          => $getOrderDetail->getFabricSelling->customer->customer_id ??'',
                                  ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Fabric selling Details.', 
                                            'order_id'           => $getOrders->id ??"",
                                            'order_no'           => $getOrders->order_no ??"",
                                            'delivery_status'    => $getOrders->status ??"",
                                            'data'               => $orderDetails,
                                            'customerData'       => $customerData
                                        ],$this->success_code); 

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric selling Order Details Not Found', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Fabric Selling Order History details Inverntory  App Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}