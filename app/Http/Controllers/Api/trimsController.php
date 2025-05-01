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
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\OrderItemStatus;
use App\Models\User;
use App\Models\OrderDetail;
use App\Services\Notification_history;
use App\Services\UploadImage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TrimsController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;
    protected $notificationHistoryServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices,Notification_history $notificationHistoryServices)
    {
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    public function punchOrderListTrims()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query with conditions
            // $query = OrderItemStatus::whereNotIn('trims_status', [0, 4])
            //     ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments','item.getUserpatternCutterDetail'])
            //     ->orderBy('updated_at', 'desc');
                $query = OrderItemStatus::whereNotIn('trims_status', [0, 4])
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
                        'item_received'  => $orderStatus->trims_status == '1' ? false : true,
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
                       'pattern_cuttor'=>optional($orderStatus->item->getUserpatternCutterDetail)->name ?? 'N/A',
                       'item_no'        => optional($orderStatus->item)->item_no ?? 'N/A',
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
            Log::channel('Exception')->info("punchOrderListTrims FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Trims')->info(" punchOrderListTrims Response: " . json_encode($response));
        return $response;
    }
    public function recivedOrderListTrims($qr)
    {
        try {
            $userId = $this->apiMaskedServices->userId();
            $checkStatus = OrderItemStatus::where('item_qr', $qr)->first();
            if($checkStatus){
                if ($checkStatus->trims_status == '1') {
                    $data = ['next_step' => 1];
                    $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['trims_status' => 2,'pattern_cutter_status' => 4, "item_current_status" => 5,'trims_received_date' => now()]);
                    if ($updateRecive) {
                        #create notification and history when order recieved by trims given by pattern cutter
                       $this->notificationHistoryServices->receivedByTrim($checkStatus->order_id,$checkStatus->item_id);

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
                } elseif ($checkStatus->trims_status == '2' || $checkStatus->trims_status == '3') {
                    $customerPhoto = [];
                    $fabricImage = [];
                    $garmentPhoto = [];
                    $garmentVedios = [];
    
                    $query = OrderItemStatus::where('item_qr', $qr)
                        ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments','item.getUserpatternCutterDetail'])->first();
                    $images = optional($query->item->getInventory)->images ?? '[]';
                    $imagesArray = is_string($images) ? json_decode($images, true) : $images;
    
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $imagesArray = [];
                    }
    
                    $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
                    if (isset($allImage)) {
                        foreach ($allImage as $img) {
                            if (!empty($img)) {  // Add this check
                                $fabricImage[] = getS3urls($img);
                            }
                        }
                    }
                    /// ******************************** customer photo **************************************///////
                    $customeImage = optional($query->customer)->physique_image ?? '[]';
                    $customeImage = json_decode($customeImage, true);
                    $customeImage = array_filter($customeImage, function ($img) {
                        return !empty($img);
                    });
                    $customerImagesArray = is_string($customeImage) ? json_decode($customeImage, true) : $customeImage;
    
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $customerImagesArray = [];
                    }
    
                    $customerAllImage = is_array($customerImagesArray) && !empty($customerImagesArray) ? $customerImagesArray : null;
                    if (isset($customerAllImage)) {
                        foreach ($customerAllImage as $img) {
                            $customerPhoto[] =  isset($img) ? getS3urls($img) : null;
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
                    //garment vedio *******************************************
    
                    $garmentVedio = optional($query->item)->garment_video ?? '[]';
    
                    $GarmentvedioArray = is_string($garmentVedio) ? json_decode($garmentVedio, true) : $garmentVedio;
    
    
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $GarmentvedioArray = [];
                    }
    
                    $garmentAllVedio = is_array($GarmentvedioArray) && !empty($GarmentvedioArray) ? $GarmentvedioArray : null;
    
                    if (isset($garmentAllVedio)) {
                        foreach ($garmentAllVedio as $img) {
                            $garmentVedios[] =  isset($img) ? getS3urls($img) : null;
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
                    $selsManInformation = [
                        'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                        'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                        'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($query->customer)->name ?? 'N/A',
                        'customer_photo' => $customerPhoto
                    ];
                    $garmentInformation = [
                        'fabric_image' => $fabricImage,
                        'garment_photo' => $garmentPhoto,
                        'garment_vedio' => $garmentVedios,
                        'garment_audio' => $audioUrl,
                        'button_no' => optional($query->item)->buttons  ?? 'N/A',
                        'good_quality' => $query->item->good_quality == '1' ? true : false,
                        'pattern_cuttor'=>optional($query->item->getUserpatternCutterDetail)->name ?? 'N/A',
    
                    ];
    
                    $data = [
                        'order_id' => $query->order_id,
                        'item_id' => $query->item_id,
                        'item_received'  => $query->trims_status == '1' ? false : true,
                        'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                        'salseman_informaton' => $selsManInformation,
                        'garment_information' => $garmentInformation,
                        'next_step' => 2,
                        'item_no'        => optional($query->item)->item_no ?? 'N/A',
    
    
                    ];
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Data retrieved successfully",
                        $data
                    );
                }elseif($checkStatus->trims_status == '4'){
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This item is collected by factory head",
                    );
                }else{
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This item has not been assigned to the trims yet",
                    );
                }
            }else{
                $response = apiResponse($this->error_code, $this->error, "Invalid Qr Code");
            }
           
        } catch (\Exception $e) {
            Log::channel('Exception')->info("recivedOrderListTrims FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error,  $e->getLine(), []);
        }
        Log::channel('Trims')->info(" recivedOrderListTrims Response: " . json_encode($response));
        return $response;
    }
    public function fcAssign(Request $request)
    {
        Log::channel('Trims')->info(" fcAssign Response: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|exists:order_details,id',
            'mf_id' => 'required'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        //  $orderUpdate = OrderDetail::where('id', $request->item_id)->where('order_id', $request->order_id)->update(['pattern_cutter_assign_to' => $request->assign_to]);
        try {
            $orderitemStatus = OrderItemStatus::where('item_id', $request->item_id)->where('order_id', $request->order_id)->update(['trims_status' => 3, 'factory_head_status' => 2,'factory_head_assign_date' => now()]);
            if ($orderitemStatus) {
                #Create notification and history when item assigned to factory head
                $this->notificationHistoryServices->assignToFactoryHead($request->order_id,$request->item_id);

                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    "Item Assigned to Factory Head",
                    ['mf_id' => $request->mf_id]

                );
            } else {
                $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Factory Head  successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("fcAssign FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Trims')->info(" fcAssign Response: " . json_encode($response));
        return $response;
    }
    public function getHistoryOrderTrims()
    {
        try{
        $search = request()->input('search');
        $page = request()->input('page', 1);
        $pageLength = request()->input('page_length', 10);

        $today = Carbon::now();
        // if ($search) {
            $query = OrderItemStatus::where('trims_status', '4')
                ->with(['customer', 'salesman.role', 'item.getInventory'])->orderBy('created_at', 'desc');
        // } else {
        //     $query = OrderItemStatus::where('trims_status', '4')->whereDate('updated_at', $today)
        //         ->with(['customer', 'salesman.role', 'item.getInventory','item.getUserpatternCutterDetail']);
        // }

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('id', 'LIKE', "%$search%")
                    ->orWhere('customer_id', 'LIKE', "%$search%")
                    ->orWhere('name', 'LIKE', "%$search%")
                    ->orWhere('contact', 'LIKE', "%$search%");
            });
        }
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
                    'item_id'        => optional($orderStatus->item->getGarments)->id ?? 'N/A',
                    'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                    'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                    'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                    'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                    'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                    'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                    'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                    'fabric_image'   => $imageUrl ?? 'N/A',
                    'pattern_cuttor'=>optional($orderStatus->item->getUserpatternCutterDetail)->name ?? 'N/A',
                    'order_by'       => ($orderStatus->ordersdetail->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                    'item_no'        => optional($orderStatus->item)->item_no ?? 'N/A',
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
        Log::channel('Exception')->info("getHistoryOrderTrims FUNCTION EXCEPTION : " . $e->getMessage());
        $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
    }
    Log::channel('Trims')->info(" getHistoryOrderTrims Response: " . json_encode($response));
    return $response;;
    }
    // public function getS3urls($file)
    // {
    //     if (isset($file)) {
    //         $url = Storage::disk('s3')->url($file);
    //     } else {
    //         $url = null;
    //     }
    //     return $url;
    // }

     /**
     * @method helps to upload audio of qc
     * @param takes request
     * @return response in json
     */
    public function qcAddAudio(Request $request)
    {
            $validator = Validator::make($request->all(),[
                'qc_audio'   => 'required|mimes:mp3,mpeg,wav,ogg,aac,x-hx-aac-adts|max:2048',
            ]);
            if ($validator->fails()) {
                return apiResponse($this->error_code, $this->error, $validator->errors()->first());
            }
        try {
            if ($request->hasFile('qc_audio')) {
                $qcAudio = UploadImage::uploadImagesToS3('qc/audio', $request->file('qc_audio')) ?? '';
            }
            return response()->json([
                'meta'    => [
                    'code'    =>  200,
                    'status'  => 'success',
                    'message' => 'Files saved successfully',
                    'data'    => [
                        'qcAudio' => isset($qcAudio) ? $qcAudio : '',
                    ]
                   ]
            ]);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog("In trimsController -> qcAddAudioAndImage()".$e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ],$this->error_code);
        }
    }
     /**
     * @method helps to upload image of qc
     * @param takes request
     * @return response in json
     */
    public function qcAddImage(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'qc_image'  => 'required|file|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
    try {
       
        if($request->hasFile('qc_image'))
        {
            $qcImage = UploadImage::uploadImagesToS3('qc/image', $request->file('qc_image')) ?? '';
        }
        return response()->json([
            'meta'    => [
                'code'    =>  200,
                'status'  => 'success',
                'message' => 'Files saved successfully',
                'data'    => [
                    'qcImage' => isset($qcImage) ? $qcImage : '',
                ]
               ]
        ]);
    }catch(\Exception $e)
    {
        $this->logServices->createErrorLog("In trimsController -> qcAddAudioAndImage()".$e->getMessage());
        return response()->json([
                                    'status_code'  => $this->error_code,
                                    'status'       => $this->error,
                                    'message'      => 'Something went wrong',
                                ],$this->error_code);
    }
    }
}
