<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\OrderItemStatus;
use App\Models\User;
use App\Models\OrderDetail;
use App\Services\Notification_history;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Fabriccollectorcontroller extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;

    #Bind Notification History 
    protected $notificationHistoryServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices,Notification_history $notificationHistoryServices)
    {
        $this->logServices                 = $logServices;
        $this->apiMaskedServices           = $apiMaskedServices;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    public function punchOrderList()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query with conditions
            $query = OrderItemStatus::whereNotIn('fabric_collector_status', [0, 4])
                ->join('order_details', 'order_item_statuses.item_id', '=', 'order_details.id') // Join order_details table
                ->with(['customer', 'ordersdetail', 'salesman.role', 'item.getInventory', 'item.getGarments','item.getUserpatternCutterDetail'])
                ->orderBy('order_details.delivery_date', 'asc') // Correct column reference
                ->orderBy('order_item_statuses.updated_at', 'desc')
                ->select('order_item_statuses.*');

            if ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }
            // Get paginated results
            $fabricCollecterRequestData = $query->paginate($pageLength, ['*'], 'page', $page);

            if ($fabricCollecterRequestData->isNotEmpty()) {
                $data = $fabricCollecterRequestData->getCollection()->transform(function ($orderStatus) {
                    $images = optional($orderStatus->item->getInventory)->images ?? '[]';
                    $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $imagesArray = [];
                    }

                    $firstImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray[0] : null;
                    $imageUrl = isset($firstImage) ? getS3urls($firstImage) : null;

                    return [
                        'item_received'  => $orderStatus->fabric_collector_status == '1' ? false : true,
                        'item_name'      => optional($orderStatus->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                        'item_no'        => optional($orderStatus->item)->item_no ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                        'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                        'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        'fabric_image'   => $imageUrl ?? 'N/A',
                        'order_by'       => ($orderStatus->ordersdetail->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                        'assigned_pattern_cutter' => optional($orderStatus->item->getUserpatternCutterDetail)->name ?? 'N/A',
                        'order_add_from'     => isset($orderStatus->ordersdetail) ? $orderStatus->ordersdetail->order_add_from   : null,
                    ];
                });
                $responseData = [
                    'item_data' => $data, 
                    'current_page' => $fabricCollecterRequestData->currentPage(),
                    'total_pages' => $fabricCollecterRequestData->lastPage(),
                    'per_page' => $fabricCollecterRequestData->perPage()
                ];
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    $data->isNotEmpty() ? "Data retrieved successfully" : "No data found",
                    $responseData
                );
            } else {
                $response = apiResponse($this->success_code, $this->success, "No orders found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("punchOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Fabric_Collector')->info(" punchOrderList Response: " . json_encode($response));
        return $response;
    }
    public function recivedOrderList($qr)
    {
        try {
            $userId = $this->apiMaskedServices->userId();
            $checkStatus = OrderItemStatus::where('item_qr', $qr)->first();
            if ($checkStatus) {
                if ($checkStatus->fabric_collector_status == '1') {
                    $data = ['next_step' => 1];
                    $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['fabric_collector_status' => 2,'inventory_status'=> 4, "item_current_status" => 3,'fabric_collector_received_date'=>now()]);
                    if ($updateRecive) {
                        return apiResponse(
                            $this->success_code,
                            $this->success,
                            "Item received successfully",
                            $data
                        );
                    } else {
                        $response =  apiResponse(
                            $this->success_code,
                            $this->success,
                            "Item  not received successfully please try again",
                        );
                    }
                } elseif ($checkStatus->fabric_collector_status == '2') {
                    $upper_body = [];
                    $fabricImage = [];
                    $garmentPhoto = [];
                    // $patternCutterList = User::where('role_id', '6')->select('name', 'id', 'role_id')->get()->toArray();
                    $patternCutterList = User::where('role_id', 6)
                        ->leftJoin('order_details', 'users.id', '=', 'order_details.pattern_cutter_assign_to')
                        ->select('users.id', 'users.name', DB::raw('COUNT(order_details.id) as assigned_orders'))
                        ->groupBy('users.id', 'users.name')
                        ->get();
                    $query = OrderItemStatus::where('item_qr', $qr)
                        ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();
                    $images = optional($query->item->getInventory)->images ?? '[]';
                    $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $imagesArray = [];
                    }

                    $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
                    if (isset($allImage)) {
                        foreach ($allImage as $img) {
                            $fabricImage[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }


                    ///************* garment phot0 */


                    $garmentImages = optional($query->item)->garment_photo ?? '[]';
                    $GarmentImagesArray = is_string($garmentImages) ? json_decode($garmentImages, true) : $garmentImages;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $GarmentImagesArray = [];
                    }

                    $garmentAllImage = is_array($GarmentImagesArray) && !empty($GarmentImagesArray) ? $GarmentImagesArray : null;
                    if (isset($garmentAllImage)) {
                        foreach ($garmentAllImage as $img) {
                            $garmentPhoto[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }

                    //// garment audio**************************
                    $audio = optional($query->item)->garment_audio ?? '[]';
                    $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $audioArray = [];
                    }

                    $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                    $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;

                    if ($query->item->getGarments->body_type == 'UB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '2')->select('key', 'value')->get();
                    } elseif ($query->item->getGarments->body_type == 'LB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '3')->select('key', 'value')->get();
                    }
                    $length =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
                    //  dd( $details,$length);
                    if (count($details) > 0) {
                        foreach ($details as $da) {
                            $upper_body[$da->key] = $da->value;
                        }
                    }else{
                        $upper_body = "";
                    }
                    $data = [
                        'order_id' => $query->order_id,
                        'fabric_id' => optional($query->item->getInventory)->article_no,
                        'garment_icon' => isset(optional($query->item->getGarments)->image) ? getS3urls(optional($query->item->getGarments)->image) : null,
                        'fabric_img' => $fabricImage,
                        'garment_img' => $garmentPhoto,
                        'audio' => $audioUrl,
                        'item_received'  => $query->fabric_collector_status == '1' ? false : true,
                        'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($query->item)->id ?? 'N/A',
                        'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                        'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                        'role'  => optional($query->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($query->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($query->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                        'delivery_date' =>  optional($query->item)->delivery_date ?? 'N/A',
                        'embroidery'     => !empty($query->item) && $query->item->embroidery_amount != 0,
                        'body_measurement' => $upper_body,
                        'lenght' => $length->value ?? 'N/A',
                        'pattern_cutter_list' => $patternCutterList,
                        'next_step' => 2,
                        'item_no'        => optional($query->item)->item_no ?? 'N/A',

                    ];
                    #Added for creating notification and history
                    $this->notificationHistoryServices->receivedByFabricCollector($query->order_id,($query->item)->id);
                    
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Data retrieved successfully",
                        $data
                    );
                } elseif ($checkStatus->fabric_collector_status == '3') {
                    // $patternCutter = OrderDetail::where('id', $checkStatus->item_id)->select('pattern_cutter_assign_to')->first();
                    // $patternCutterList = User::where('role_id', '6')->select('name', 'id', 'role_id')->get()->toArray();
                    $patternCutter = OrderDetail::where('id', $checkStatus->item_id)->with('getUserpatternCutterDetail')
                        ->select('pattern_cutter_assign_to')
                        ->first();

                    $patternCutterList = User::where('role_id', 6)
                        ->leftJoin('order_details', 'users.id', '=', 'order_details.pattern_cutter_assign_to')
                        ->select('users.id', 'users.name', DB::raw('COUNT(order_details.id) as assigned_orders'))
                        ->groupBy('users.id', 'users.name');
                    if ($patternCutter && $patternCutter->pattern_cutter_assign_to) {
                        $patternCutterList->where('users.id', '!=', $patternCutter->pattern_cutter_assign_to);
                    }

                    $patternCutterList = $patternCutterList->get()->toArray();
                    $query = OrderItemStatus::where('item_qr', $qr)
                        ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();
                    $images = optional($query->item->getInventory)->images ?? '[]';
                    $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $imagesArray = [];
                    }

                    $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
                    if (isset($allImage)) {
                        foreach ($allImage as $img) {
                            $fabricImage[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }

                    ///************* garment phot0 */


                    $garmentImages = optional($query->item)->garment_photo ?? '[]';
                    $GarmentImagesArray = is_string($garmentImages) ? json_decode($garmentImages, true) : $garmentImages;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $GarmentImagesArray = [];
                    }

                    $garmentAllImage = is_array($GarmentImagesArray) && !empty($GarmentImagesArray) ? $GarmentImagesArray : null;
                    if (isset($garmentAllImage)) {
                        foreach ($garmentAllImage as $img) {
                            $garmentPhoto[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }

                    //// garment audio**************************
                    $audio = optional($query->item)->garment_audio ?? '[]';
                    $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $audioArray = [];
                    }

                    $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                    $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;

                    if ($query->item->getGarments->body_type == 'UB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '2')->select('key', 'value')->get();
                    } elseif ($query->item->getGarments->body_type == 'LB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '3')->select('key', 'value')->get();
                    }
                    $length =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
                    if (count($details) > 0) {
                        foreach ($details as $da) {
                            $upper_body[$da->key] = $da->value;
                        }
                    }else{
                        $upper_body = "";
                    }
                    $data = [
                        'order_id' => $query->order_id,
                        'fabric_id' => optional($query->item->getInventory)->article_no,
                        'garment_icon' => isset(optional($query->item->getGarments)->image) ? getS3urls(optional($query->item->getGarments)->image) : null,
                        'fabric_img' => $fabricImage,
                        'garment_img' => $garmentPhoto,
                        'audio' => $audioUrl,
                        'item_received'  => $query->fabric_collector_status == '1' ? false : true,
                        'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($query->item)->id ?? 'N/A',
                        'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                        'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                        'role'  => optional($query->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($query->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($query->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                        'delivery_date' =>  optional($query->item)->delivery_date ?? 'N/A',
                        'embroidery'     => !empty($query->item) && $query->item->embroidery_amount != 0,
                        'body_measurement' => $upper_body,
                        'lenght' => $length->value ?? 'N/A',
                        'pattern_cutter_list' => $patternCutterList,
                        'next_step' => 3,
                        'assigned_name' => $patternCutter->getUserpatternCutterDetail->name,
                        'item_no'        => optional($query->item)->item_no ?? 'N/A',

                    ];
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Data retrieved successfully",
                        $data
                    );
                } elseif ($checkStatus->fabric_collector_status == '4') {
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This item is collected by pattern cutter",
                    );
                } else {
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This item has not been assigned to the fabric collector yet.",
                    );
                }
            } else {
                $response =  apiResponse(
                    $this->error_code,
                    $this->error,
                    "Invalid Qr Code",

                );
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("recivedOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Fabric_Collector')->info(" recivedOrderList Response: " . json_encode($response));
        return $response;
    }
    public function patternCutterAssign(Request $request)
    {
        Log::channel('Fabric_Collector')->info(" patternCutterAssign request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|exists:order_details,id',
            'assign_to' => 'required|exists:users,id',
            'assign_to_name' => 'required',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $orderUpdate = OrderDetail::where('id', $request->item_id)->where('order_id', $request->order_id)->update(['pattern_cutter_assign_to' => $request->assign_to]);
            $orderitemStatus = OrderItemStatus::where('item_id', $request->item_id)->where('order_id', $request->order_id)->update(['fabric_collector_status' => 3, 'pattern_cutter_status' => 1,'pattern_cutter_assign_date' => now()]);
            if ($orderUpdate && $orderitemStatus) {

                $this->notificationHistoryServices->assignToPatternCutter($request->order_id,$request->item_id);
                
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    "Pattern cutter assigned successfully",
                    ['assign_to_name' => $request->assign_to_name]
                );
            } else {
                $response = apiResponse($this->error_code, $this->error, "Pattern cutter not assigned  successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("patternCutterAssign FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Fabric_Collector')->info(" patternCutterAssign Response: " . json_encode($response));
        return $response;
    }
    public function getHistoryOrder()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            $today = Carbon::now();
            //   if ($search) {
            $query = OrderItemStatus::where('fabric_collector_status', '4')
                ->join('order_details', 'order_item_statuses.item_id', '=', 'order_details.id') // Join order_details table
                ->with(['customer', 'ordersdetail', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getUserpatternCutterDetail'])
                ->orderBy('order_details.delivery_date', 'asc') // Correct column reference
                ->orderBy('order_item_statuses.updated_at', 'desc')
                ->select('order_item_statuses.*');

            //  } else {
            // $query = OrderItemStatus::where('fabric_collector_status', '4')
            // ->whereDate('order_item_statuses.updated_at', $today) // Specify table name
            // ->join('order_details', 'order_item_statuses.item_id', '=', 'order_details.id')
            // ->with(['customer', 'ordersdetail', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getUserpatternCutterDetail'])
            // ->orderBy('order_details.delivery_date', 'asc')
            // ->orderBy('order_item_statuses.updated_at', 'desc') // Specify table name
            // ->select('order_item_statuses.*');

            //    }

            if ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }

            // Get paginated results
            $fabricCollecterRequestData = $query->paginate($pageLength, ['*'], 'page', $page);

            if ($fabricCollecterRequestData->isNotEmpty()) {
                $data = $fabricCollecterRequestData->getCollection()->transform(function ($orderStatus) {
                    $images = optional($orderStatus->item->getInventory)->images ?? '[]';
                    $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $imagesArray = [];
                    }

                    $firstImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray[0] : null;
                    $imageUrl = isset($firstImage) ? getS3urls($firstImage) : null;

                    return [
                        'item_received'  => $orderStatus->fabric_collector_status == '1' ? false : true,
                        'item_name'      => optional($orderStatus->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                        'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                        'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        'fabric_image'   => $imageUrl ?? 'N/A',
                        'order_by'       => ($orderStatus->ordersdetail->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                        'assigned_pattern_cutter' => optional($orderStatus->item->getUserpatternCutterDetail)->name ?? 'N/A',
                        'order_id'=>optional($orderStatus)->order_id,
                        'reassign_pattern_cutter' => ($orderStatus->pattern_cutter_status == 1 || $orderStatus->pattern_cutter_status == 2),
                        'item_no'         => optional($orderStatus->item)->item_no ?? 'N/A',
                        'order_add_from'  => isset($orderStatus->ordersdetail) ? $orderStatus->ordersdetail->order_add_from   : null,
                    ];
                });
                $responseData = [
                    'item_data' => $data, // Correct way to get paginated items
                    'current_page' => $fabricCollecterRequestData->currentPage(),
                    'total_pages' => $fabricCollecterRequestData->lastPage(),
                    'per_page' => $fabricCollecterRequestData->perPage()
                ];
                // Return API response
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    $data->isNotEmpty() ? "Data retrieved successfully" : "No data found",
                    $responseData
                );
            } else {
                $response = apiResponse($this->success_code, $this->success, "No orders found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("getHistoryOrder FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Fabric_Collector')->info(" getHistoryOrder Response: " . json_encode($response));
        return $response;
    }
    public function patternCutterList($id)
    {
        try {
            $patternCutter = OrderDetail::where('id', $id)->with('getUserpatternCutterDetail')
                ->select('pattern_cutter_assign_to')
                ->first();

            $patternCutterList = User::where('role_id', 6)
                ->leftJoin('order_details', 'users.id', '=', 'order_details.pattern_cutter_assign_to')
                ->select('users.id', 'users.name', DB::raw('COUNT(order_details.id) as assigned_orders'))
                ->groupBy('users.id', 'users.name');
            if ($patternCutter && $patternCutter->pattern_cutter_assign_to) {
                $patternCutterList->where('users.id', '!=', $patternCutter->pattern_cutter_assign_to);
            }
            $patternCutterList = $patternCutterList->get()->toArray();
            if (count($patternCutterList) > 0) {
                $response = apiResponse($this->success_code, $this->success, "Fetch data successfully",  $patternCutterList);
            } else {
                $response = apiResponse($this->error_code, $this->error, "No data found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("patternCutterList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Fabric_Collector')->info(" patternCutterList Response: " . json_encode($response));
        return $response;
    }
}
