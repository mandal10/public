<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Inventory;
use App\Services\UploadImage;
use App\Models\Notification;
use App\Http\Requests\Api\UpdateProfileRequest;
use Illuminate\Support\Facades\DB;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\OrderDetail;

class LoginController extends Controller
{
    use StatusTrait;
    
    #Bind the user model
    protected $user;

    #Bind the State model
    protected $state;

    #Bind the City model
    protected $city;
    
    #Bind the log services
    protected $logServices;

    #Bind OrderDetail Model
    protected $orderDetail;

    #Bind Order Model
    protected $order;
    
    #Bind the Model Inventory
    protected $inventory;
    
    #Bind the Model Notification
    protected $notification;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,ApiMaskedServices $apiMaskedServices,User $user,UploadImage $uploadImage,Order $order,OrderDetail $orderDetail, Inventory $inventory,Notification $notification,State $state,City $city)
    {
        $this->user               = $user;
        $this->city               = $city;
        $this->state              = $state;
        $this->order              = $order;
        $this->orderDetail        = $orderDetail;
        $this->inventory          = $inventory;
        $this->logServices        = $logServices;
        $this->uploadImage        = $uploadImage;
        $this->notification       = $notification;
        $this->apiMaskedServices  = $apiMaskedServices;
    }

    /**
     * @method Login 
     * @param email, password
     * @return 
     */
    public function login(Request $request)
    {
        try{
            if(Auth::attempt(['username' => $request->username, 'password' => $request->password])){ 
                if(Auth::user()->role_id == 1){
                    Auth::logout();
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Enter valid credential.', 
                                            ],$this->error_code);
                }else{
                    if(Auth::user()->status == 1){
                        $user = Auth::user(); 
                        $token =  $user->createToken($this->appname)->accessToken; 
                        $data['name']  =  $user->name;
                        $data['role']  =  $user->getRole->name; 
                        $data['id']    =  $user->id;
                        $this->logServices->createInfoLog("Logged in successfully.-".$user->name); 
                        return response()->json([
                                                    'status_code'  => $this->success_code,
                                                    'status'       => $this->success,
                                                    'message'      => 'Logged in successfully',
                                                    'token'        => $token,
                                                    'data'         => $data
                                                ],$this->success_code);
                    }else{
                        Auth::logout();
                        #$this->logServices->createErrorLog("User is blocked"); 
                        return response()->json([
                                                    'status_code'  => $this->error_code,
                                                    'status'       => $this->error,
                                                    'message'      => 'Account is blocked.', 
                                                ],$this->error_code);
                    }
                }
                
    
            }else{ 
                $this->logServices->createErrorLog("Enter valid credential."); 
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Enter valid credential', 
                                         ],$this->error_code);
    
            } 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Login Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
        
    }
    
    /**
     * @method Get dashboard Details
     * @param
     * @return response dashboard details
     */
    public function dashboard(Request $request)
    {
        try{
            $inventoryDetails = $this->inventory->select('id','vendor_id','mfid','article_no','qty','selling_price','images','total_price')->where('status',1)->get();
            $inventory['totalPrice']   = round($inventoryDetails->sum('total_price'),2);
            $inventory['totalItems']   = count($inventoryDetails);
            $inventory['totalQty']     = $inventoryDetails->sum('qty');
            
            $getOrders = $this->order->select('id','total_payment')->get();
            $orderSummary['orders']      = count($getOrders);
            $orderSummary['totalQty']    = $this->orderDetail->select('id','qty')->sum('qty');
            $orderSummary['totalValue']  = $getOrders->sum('total_payment');
            
            $getInventoryItems = DB::table('inventories')->join('items', 'inventories.item_id', '=', 'items.id')
                                                         ->select('items.id','item_id','items.name', DB::raw('count(*) as orders'),DB::raw('SUM(selling_price*qty ) as total_value'))
                                                         ->groupBy('inventories.item_id','items.name')
                                                         ->get();
           
            $inventoryItemDetails =[];
            foreach($getInventoryItems as $getInventoryItem){
                $inventoryItemDetails[] =[
                                           'id'         => $getInventoryItem->id ??'',
                                           'name'       => $getInventoryItem->name ??'',
                                           'orders'     => $getInventoryItem->orders??'',
                                           'totalValue' => round($getInventoryItem->total_value,2)??'',
                                         ];
            }

            return response()->json([
                                        'status_code'            => $this->success_code,
                                        'status'                 => $this->success,
                                        'message'                => 'Dashboard Details Fetched Successfully',
                                        'inventoryDetail'        => $inventory,
                                        'orderSummary'           => $orderSummary,
                                        'inventoryItemDetails'   => $inventoryItemDetails,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get dashboard Detail Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get user Details
     * @param
     * @return response with user details
     */
    public function getUserProfile(Request $request)
    {
        try{

            $userDetails = [
                                'name'       => $this->apiMaskedServices->userName() ??'',
                                'email'      => $this->apiMaskedServices->userEmail() ??'',
                                'contact'    => $this->apiMaskedServices->userContact() ??'',
                                'avtar'      => $this->apiMaskedServices->userAvtar() ??'',
                                'base_url'   => $this->imageBaseurl ??'',
                           ];
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Details Fetched Successfully',
                                        'data'         => $userDetails, 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get user Detail Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get user Details
     * @param
     * @return response with user details
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try{

            $userDetails = [
                                'name'    => $request->name ??'',
                                'contact' => $request->contact ??'',
                                'avtar'   => ($request->hasFile('avtar')) ? $this->uploadImage->uploadToS3('Profile',$request->avtar) : $this->apiMaskedServices->userAvtar() ??'',
                           ];
            $this->user->whereId($this->apiMaskedServices->userId())->update($userDetails);
            return response()->json([
                                        'status_code'  => $this->success_code,   
                                        'status'       => $this->success,
                                        'message'      => 'Profile Updated Successfully',
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update user profile function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get notification
     * @param 
     * @return response
     */
    public function notification()
    {
        try{

            if($this->apiMaskedServices->getUserRole() == "Inventory"){
               
                $getNotifications = $this->notification->whereNull('assign_to')->latest()->get();
                $notificationLists=[];
                foreach($getNotifications as $getNotification){
                    $notificationLists[] =  [
                                              'type'        =>$getNotification->type ??"",
                                              'inventory_id'=>$getNotification->inventory_id ??"",
                                              'order_id'    =>$getNotification->order_id ??"",
                                              'notification'=>$getNotification->description ??"",
                                              'is_read'     =>$getNotification->is_read ??"",
                                              'created_at'  =>Carbon::parse($getNotification->created_at ??"")->format('Y-m-d H:i') ??"",
                                            ];
                }
                $isRead = $getNotifications->where('is_read', 0)->count();
            }elseif($this->apiMaskedServices->getUserRole() == "Measurement"){
                $getNotifications = $this->notification->where('assign_to',$this->apiMaskedServices->userId())->latest()->get();
                $notificationLists=[];
                foreach($getNotifications as $getNotification){
                    $notificationLists[] =  [
                                               'type'        =>$getNotification->type ??"",
                                               'order_id'    =>$getNotification->order_id ??"",
                                               'notification'=>$getNotification->description ??"",
                                               'is_read'     =>$getNotification->is_read ??"",
                                               'created_at'  =>Carbon::parse($getNotification->created_at ??"")->format('Y-m-d H:i') ??"",
                                            ];
                }
                $isRead = $getNotifications->where('is_read', 0)->count();
            }else{
                $getNotifications = $this->notification->where(['type'=>1])->latest()->get();

                $notificationLists=[];
                foreach($getNotifications as $getNotification){
                    $notificationLists[] = [
                                             'type'        =>$getNotification->type ??"",
                                             'inventory_id'=>$getNotification->inventory_id ??"",
                                             'notification'=>$getNotification->description ??"",
                                             'is_read'     =>$getNotification->is_read ??"",
                                             'created_at'  =>Carbon::parse($getNotification->created_at ??"")->format('Y-m-d H:i') ??"",
                                           ];
                }
                $isRead = $getNotifications->where('is_read', 0)->count();
            }
            
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Notifications !!',
                                        'data'         => $notificationLists,
                                        'unread'       => $isRead,
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Notification list Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Update notification is_read to 1
     * @param 
     * @return response
     */
    public function updateNotification()
    {
        try{
            $this->notification->where(['is_read'=>0])->update(['is_read'=>1]);
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Notifications Updated!!',
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update notification is_read to 1 Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Logout authenticate user
     * @param 
     * @return response
     */
    public function logout(Request $request)
    {
        try{
            $user = Auth::guard('api')->user();
            $user->token()->revoke();
            $this->logServices->createInfoLog("Logout user"); 
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      =>'Logout successfully.'
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Logout Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get State List
     * @param 
     * @return response
     */
    public function getStates()
    {
        try{
            $stateList = $this->state->select('id','name','status')->where(['status'=>1])->get();
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      =>'State List Fetched successfully.',
                                        'data'         =>$stateList
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get state list Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get City List
     * @param 
     * @return response
     */
    public function getCity($stateId)
    {
        try{
            
            $cityList = $this->city->select('id','name','status')->where(['state_id'=>$stateId])->get();
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      =>'City List Fetched successfully.',
                                        'data'         =>$cityList
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get City List Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Delete assets from s3
     * @param  asset path
     * @return response
     */
    public function deleteAssets(Request $request)
    {
        try{
            if(!empty($request->file)){
                if(Storage::disk('s3')->exists($request->file)){
                    Storage::disk('s3')->delete($request->file);
                    return response()->json([
                                                'status_code'  => $this->success_code,
                                                'status'       => $this->success,
                                                'message'      =>'Deleted Successfully.',
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      =>'File Not Found.',
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'File Not Found.', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Delete assets from s3 -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
}
