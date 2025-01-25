<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use App\Models\User;
use App\Models\Role;
use App\Models\Order;
use App\Models\Customer;
use App\Models\OrderDetail;
use App\Models\OrderHistory;
use Carbon\Carbon;

class OrderController extends Controller
{
    use StatusTrait;
    
    #Bind model user
    protected $user;
    
    #Bind model Role
    protected $role;

    #Bind log services
    protected $logServices;
    
    #Bind Model Customer
    protected $customer;

    #Bind Model Order
    protected $order;
    
    #Bind Model OrderDetail
    protected $orderDetail;

    #Bind Model OrderHistory
    protected $orderHistory;

    #Bind ApiMaskedServices 
    protected $apiMaskedServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices, User $user, Role $role, Customer $customer, Order $order, OrderDetail $orderDetail, OrderHistory $orderHistory)
    {
        $this->user               = $user;
        $this->role               = $role;
        $this->order              = $order;
        $this->customer           = $customer;
        $this->orderDetail        = $orderDetail;
        $this->orderHistory       = $orderHistory;
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    
    /**
     * @method
     * @param
     * @return
     */
    public function index()
    {
        try{
            $getRole = $this->role->select('id')->where('name','Salesman')->first();
            $users = $this->user->where('role_id',$getRole->id)->get();

            $userData= [];
            foreach($users as $user){
                $orderCount = $this->order->where('added_by',$user->id)->count(); 
                $newOrderCount = $this->order->where([
                                                        'added_by'=>$user->id,
                                                        'advance_payment_status'=>1,
                                                        'measurment_status'=>0
                                                      ])->count(); 
                $userData[] = [
                                'id'            => $user->id ??'',
                                'name'          => $user->name ??'',
                                'orders'        => $orderCount ??'',
                                'newOrderCount' => $newOrderCount ??'',
                             ];
            }  
           
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Get Salesman Order !!', 
                                        'data'               => $userData,
                                        'totalOrder'         => $this->order->count()
                                    ],$this->success_code); 
        }catch(\Exception $e){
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
     * @param 
     * @return
     */
    public function getSalesmanCustomerOrder($salesmanId)
    {
        try{
            $getOrders = $this->order->where([
                                                 'added_by'               => $salesmanId,
                                                 'advance_payment_status' => 1,
                                                 'measurment_status'      => 0
                                                ])->get();
           
            $customerOrderData = [];
            foreach($getOrders as $getOrder){

                $customerOrderData[] = [
                                            'id'            =>$getOrder->id ??'',
                                            'name'          =>$getOrder->getCustomer->name ??'',
                                            'customer_id'   =>$getOrder->getCustomer->customer_id ??'',
                                            'created_at'    =>Carbon::parse($getOrder->created_at)->format('H:i') ??'',
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Customer Fetched successfully !!', 
                                        'data'               => $customerOrderData,
                                    ],$this->success_code); 
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Salesman Customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
