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
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class InhouseController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;
    protected $notificationHistoryServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices,Notification_history $notificationHistoryServices)
    {
        $this->logServices                 = $logServices;
        $this->apiMaskedServices           = $apiMaskedServices;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    public function sendWhatsappMessage(Request $request)
{
    $response = Http::attach(
        'media', // 🔑 form-data field name
        file_get_contents('https://plvofc.s3.ap-south-1.amazonaws.com/profile/1CMljs5XMdhdVskXwhLVuEOhIfEfmGvRP59uccRj.jpg'), // 🔗 file content
        'profile.jpg' // 📄 file name
    )->post('https://web.wabridge.com/api/createtextmessage', [
        'app-key' => '670e44d7-e6f5-4e86-9b83-3bfdb2fd3a24',
        'auth-key' => '07374a2fde22a493f6f4e5a5c00ba10e7414b4ad06390b1e68',
        'destination_number' => '9315188094',
        'template_id' => '538688782460445',
        'device_id' => '67175381c1010bcbd78fb8ed',
        'message' => 'Hello from Laravel!'
    ]);
dd($response->json());
    return response()->json([
        'status' => $response->status(),
        'body' => $response->json(),
    ]);
}
    public function punchOrderListInhouse()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('inhouse_status', [1, 2, 3, 4, 5, 7, 8])
                ->with(['customer', 'ordersdetail', 'item.getOrder', 'item.getTrailer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->orderBy('updated_at', 'desc');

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
                        'order_id' => optional($orderStatus->item)->order_id ?? 'N/A',
                        'order_no' => optional($orderStatus->item->getOrder)->order_no ?? 'N/A',
                        'item_received'  => $orderStatus->inhouse_status == '1' ? false : true,
                        'item_name'      => optional($orderStatus->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                        'salesman_contact'  => optional($orderStatus->salesman)->contact ?? 'N/A',
                        'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                        'trailer_name' => optional($orderStatus->item->getTrailer)->name ?? 'N/A',
                        'reciving_date' => optional($orderStatus)->inhouse_receiving_date  ?? 'N/A',
                        // 'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        // 'fabric_image'   => $imageUrl ?? 'N/A',
                        'order_by'       => ($orderStatus->item->getOrder->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                        'order_date' => optional($orderStatus->item)->created_at ?? 'N/A',
                        'outsidefabric' => $orderStatus->ordersdetail->order_add_from  == '1' ? false : true,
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
            Log::channel('Exception')->info("punchOrderListInhouse FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" punchOrderListInhouse Response: " . json_encode($response));
        return $response;
    }
    public function punchOrderInhouseReciving($qr)
    {
        try {
            $fabricImage = [];
            $garmentPhoto = [];
            $checkStatus = OrderItemStatus::where('item_qr', $qr)->with(['customer', 'ordersdetail', 'item.getOrder', 'item.getTrailer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();
            if ($checkStatus) {
                $totalItem = Order::where('id', $checkStatus->order_id)->select('total_item','delivery_date','order_no')->first();
                $leftItemcount = OrderDetail::where('order_id', $checkStatus->order_id)->where('status', '!=', 0)->count();

                $images = optional($checkStatus->item->getInventory)->images ?? '[]';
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


                $garmentImages = optional($checkStatus->item)->garment_photo ?? '[]';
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
                $data = [
                    'order_id' => optional($checkStatus->item)->order_id ?? 'N/A',
                    'order_no' => optional($checkStatus->item->getOrder)->order_no ?? 'N/A',
                    'item_received'  => $checkStatus->quality_status == '1' ? false : true,
                    'item_name'      => optional($checkStatus->item->getGarments)->name ?? 'N/A',
                    'item_id'        => optional($checkStatus->item)->id ?? 'N/A',
                    'salesman_name'  => optional($checkStatus->salesman)->name ?? 'N/A',
                    'salesman_contact'  => optional($checkStatus->salesman)->contact ?? 'N/A',
                    'role'  => optional($checkStatus->salesman->role)->name ?? 'N/A',
                    'customer_id'    => optional($checkStatus->customer)->customer_id ?? 'N/A',
                    'customer_name'  => optional($checkStatus->customer)->name ?? 'N/A',
                    'delivery_date'  => optional($checkStatus->item)->delivery_date ?? 'N/A',
                    'mf_id'          => optional($checkStatus->item)->mfid ?? 'N/A',
                    'trailer_name' => optional($checkStatus->item->getTrailer)->name ?? 'N/A',
                    // 'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                    // 'fabric_image'   => $imageUrl ?? 'N/A',
                    'order_by'       => ($checkStatus->item->getOrder->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                    'order_date' => optional($checkStatus->item)->created_at ?? 'N/A',
                    'total_item' => $totalItem->total_item,
                    'left_item' => $leftItemcount,
                    'outsidefabric' => $checkStatus->ordersdetail->order_add_from  == '1' ? false : true,
                    'fabric_img' => $fabricImage,
                    'garment_img' => $garmentPhoto,
                    'block_assign' => isset($checkStatus->ordersdetail->inhouse_order_block_no) ? true : false,
                    'block_no' => isset($checkStatus->ordersdetail->inhouse_order_block_no) ? $checkStatus->ordersdetail->inhouse_order_block_no : '',
                    'reciving_date' => optional($checkStatus)->inhouse_receiving_date  ?? now(),
                    'item_no'        => optional($checkStatus->item)->item_no ?? 'N/A',

                ];
                if ($checkStatus->inhouse_status == '1') {
                    $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['inhouse_status' => 2, 'quality_status' => 4, "item_current_status" => 8, 'inhouse_receiving_date' => now()]);

                    if ($updateRecive) {
                       
                        if($totalItem->delivery_date ==  $checkStatus->delivery_date ){
                            $itemcount = OrderItemStatus::where('order_id', $checkStatus->order_id)->whereIn('inhouse_status',[2,3,4,5,6,7,8,9])->count();
                            if( $totalItem->total_item == $itemcount ){
                                $response = Http::post('https://web.wabridge.com/api/createtextmessage', [
                                    'app-key' => '670e44d7-e6f5-4e86-9b83-3bfdb2fd3a24',
                                    'auth-key' => '07374a2fde22a493f6f4e5a5c00ba10e7414b4ad06390b1e68',
                                    'destination_number' => $checkStatus->customer->contact,
                                    'template_id' => '1385069376174644',
                                    'device_id' => '67175381c1010bcbd78fb8ed',
                                    "variables"=>[$checkStatus->customer->contact,$totalItem->order_no],
                                ]);
                            }
                           
                        }else{
                            $response = Http::post('https://web.wabridge.com/api/createmessage', [
                               'app-key' => '670e44d7-e6f5-4e86-9b83-3bfdb2fd3a24',
                                    'auth-key' => '07374a2fde22a493f6f4e5a5c00ba10e7414b4ad06390b1e68',
                                    'destination_number' => $checkStatus->customer->contact,
                                    'template_id' => '1385069376174644',
                                    'device_id' => '67175381c1010bcbd78fb8ed',
                                    "variables"=>[$checkStatus->customer->contact,$totalItem->order_no],
                            ]);
                        }
                        #Create Notification History when item recieved by inhouse which was assigned by qc
                        $this->notificationHistoryServices->receivedByInhouse($checkStatus->order_id,$checkStatus->item_id);


                        $response =  apiResponse(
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
                } elseif ($checkStatus->inhouse_status == '2' || $checkStatus->inhouse_status == '3') {
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Item already received ",
                        $data
                    );
                } else {
                    $response =  apiResponse(
                        $this->error_code,
                        $this->error,
                        "This item is not assign to Inhouse",

                    );
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Invalid Qr Code");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("punchOrderInhouseReciving FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" punchOrderInhouseReciving Response: " . json_encode($response));
        return $response;
    }
    public function blockAssing(Request $request)
    {
        Log::channel('Inhouse')->info(" blockAssing Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'block_no' => 'required',
            'customer_id' => 'required',
            'order_no' => 'required',
            'item_id' => 'required|exists:order_details,id'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $orderId = $request->order_id;
            $blockNo = $request->block_no;
            $itemId = $request->item_id;
            $update = Order::where('id', $orderId)->update(['inhouse_order_block_no' => $blockNo]);
            if ($update) {
                OrderItemStatus::where('id', $itemId)->update(['inhouse_status' => 3]);
                $data = [
                    'order_no' => $request->order_no,
                    'customer_id' => $request->customer_id,
                    'block_no' => $request->block_no,

                ];
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    "Block assign successfully",
                    $data
                );
            } else {
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    "Block not assign successfully",

                );
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("blockAssing FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" blockAssing Response: " . json_encode($response));
        return $response;
    }
    public function trailOrderList()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('inhouse_status', [4, 5])
                ->with('customer')
                ->select('customer_id') // Select only customer_id to avoid MySQL errors
                ->distinct();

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
                $orderIds = OrderItemStatus::whereIn('customer_id', $fabricCollecterRequestData->pluck('customer_id'))
                    ->whereIn('inhouse_status', [4, 5])
                    ->pluck('order_id')
                    ->toArray();
                $orderCounts = Order::whereIn('id', $orderIds)->whereIn('customer_id', $fabricCollecterRequestData->pluck('customer_id'))
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, COUNT(*) as order_count')
                    ->pluck('order_count', 'customer_id');
                $data = $fabricCollecterRequestData->getCollection()->map(function ($orderStatus) use ($orderCounts) {

                    return [
                        'customer_id'            => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_id_primarykey' => optional($orderStatus->customer)->id ?? 'N/A',
                        'customer_name'          => optional($orderStatus->customer)->name ?? 'N/A',
                        'date'                   => optional($orderStatus->customer)->created_at ?? 'N/A',
                        'customer_contact'                   => optional($orderStatus->customer)->contact  ?? 'N/A',
                        'customer_profile' => optional($orderStatus->customer)->avtar ? getS3urls($orderStatus->customer->avtar) : 'N/A',
                        'order_count' => $orderCounts[$orderStatus->customer->id] ?? 0,


                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'current_page' => $fabricCollecterRequestData->currentPage(),
                    'total_pages'  => $fabricCollecterRequestData->lastPage(),
                    'per_page'     => $fabricCollecterRequestData->perPage(),
                ];

                $message = $data->isNotEmpty() ? "Data retrieved successfully" : "No data found";
            } else {
                $responseData = [];
                $message = "No unique customers found";
            }


            $response = apiResponse($this->success_code, $this->success, $message, $responseData);
        } catch (\Exception $e) {
            Log::channel('Exception')->error("trailOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Something went wrong", []);
        }

        // Log final response
        Log::channel('Inhouse')->info("trailOrderList Response: " . json_encode($response));
        return $response;
    }
    public function trailOrderIdList(Request $request)
    {
        Log::channel('Inhouse')->info(" trailOrderIdList Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;
            $orderIds = OrderItemStatus::where('customer_id', $customerId)
                ->whereIn('inhouse_status', [4, 5])
                ->pluck('order_id')
                ->toArray();
            $orderAllDetails = Order::whereIn('id', $orderIds)->with('orderDetail')->orderBy('id', 'DESC')->get();
            if (!$orderAllDetails->isEmpty()) {
                foreach ($orderAllDetails as $ordr) {
                    $count = $ordr->orderDetail->where('status', '!=', 0)->count();
                    $ordrdetails[] = [
                        'order_id' => $ordr->id,
                        'order_no' => $ordr->order_no,
                        'total_item' => $ordr->total_item,
                        'booking_date' => $ordr->created_at,
                        'delivery_date' => $ordr->delivery_date,
                        'left_items' => $count
                    ];
                }
                $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $ordrdetails);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No order list find for this customer");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("trailOrderIdList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" trailOrderIdList Response: " . json_encode($response));
        return $response;
    }
    public function trailOrderdetails(Request $request)
    {
        Log::channel('Inhouse')->info(" trailOrderdetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $customerId = $request->customer_id;
            $orderId = $request->order_id;
            $orders = Order::where('customer_id', $customerId)->where('id', $orderId)
                ->with('orderDetail.getGarmentscount', 'orderDetail.getInventory', 'salesman')
                ->get();
            $orderDetailsArray = [];

            foreach ($orders as $order) {
                $count = $order->orderDetail->where('status', '!=', 0)->count();
                $garmentCounts = [];

                foreach ($order->orderDetail as $detail) {


                    $garmentName = $detail->getGarmentscount->name ?? 'Unknown';
                    $garmentCounts[$garmentName] = isset($garmentCounts[$garmentName]) ?
                        $garmentCounts[$garmentName] + 1 : 1;
                }

                $orderDetailsArray = [
                    'order_id' => $order->id,
                    'order_no' => $order->order_no,
                    'total_item' => $order->total_item,
                    'left_items' => $count,
                    'selsman_name' => $order->salesman->name,
                    'booking_date' => $order->created_at,
                    'delivery_date' => $order->delivery_date,
                    'plateform_no' => $order->inhouse_order_block_no,
                    'garments' => $garmentCounts,

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->whereIn('inhouse_status', [4, 5])->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
            $itemDetails = [];

            foreach ($checkStatus as $itemdata) {
                $garmentPhoto = [];
                $fabricImage = [];

                // ************************** fabric photo ************************************//
                $images = optional($itemdata->item->getInventory)->images ?? '[]';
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
                // // ****************************** garment photo ***********************************///
                $garmentImages = optional($itemdata->item)->garment_photo ?? '[]';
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
                $audio = optional($itemdata->item)->garment_audio ?? '[]';
                $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $audioArray = [];
                }

                $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'approve_status' => $itemdata->inhouse_status == 5 ? true : false,
                    'garment_photo' => $garmentPhoto,
                    'febric_photo' => $fabricImage,
                    'garment_audio' => $audioUrl,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response =  apiResponse($this->success_code, $this->success, "Order garment counts retrieved successfully",  $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("trailOrderdetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" trailOrderdetails Response: " . json_encode($response));
        return $response;
    }
    public function trailOrderConform(Request $request, $qr)
    {
        Log::channel('Inhouse')->info(" trailOrderConform Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $item = OrderItemStatus::where('item_qr', $qr)->where('order_id', $request->order_id)->whereIn('inhouse_status', [4, 5])->first();
            if ($item) {
                $update =  $item->update([
                    'inhouse_status' => 5,
                    'trail_status' => 2
                ]);
                if ($update) {
                    #Create Notification and History when Inhouse approves request of trial
                    $this->notificationHistoryServices->requestedApprovedByInhouse($item->order_id,$item->item_id);

                    $response = apiResponse($this->success_code, $this->success, "Order Approve successfully");
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Order not  approve successfully please try again");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Invalid qr code for approve item");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("trailOrderConform FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" trailOrderConform Response: " . json_encode($response));
        return $response;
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
    public function deliveryOrderList()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('inhouse_status', [7, 8])
                ->with('customer')
                ->select('customer_id') // Select only customer_id to avoid MySQL errors
                ->distinct();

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
                $orderIds = OrderItemStatus::whereIn('customer_id', $fabricCollecterRequestData->pluck('customer_id'))
                    ->whereIn('inhouse_status', [7, 8])
                    ->pluck('order_id')
                    ->toArray();
                $orderCounts = Order::whereIn('id', $orderIds)->whereIn('customer_id', $fabricCollecterRequestData->pluck('id'))
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, COUNT(*) as order_count')
                    ->pluck('order_count', 'customer_id');
                $data = $fabricCollecterRequestData->getCollection()->map(function ($orderStatus) use ($orderCounts) {
                    return [
                        'customer_id'            => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_id_primarykey' => optional($orderStatus->customer)->id ?? 'N/A',
                        'customer_name'          => optional($orderStatus->customer)->name ?? 'N/A',
                        'date'                   => optional($orderStatus->customer)->created_at ?? 'N/A',
                        'customer_contact'                   => optional($orderStatus->customer)->contact  ?? 'N/A',
                        'customer_profile' => optional($orderStatus->customer)->avtar ? getS3urls($orderStatus->customer->avtar) : 'N/A',
                        'order_count' => $orderCounts[$orderStatus->customer->id] ?? 0,
                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'current_page' => $fabricCollecterRequestData->currentPage(),
                    'total_pages'  => $fabricCollecterRequestData->lastPage(),
                    'per_page'     => $fabricCollecterRequestData->perPage(),
                ];

                $message = $data->isNotEmpty() ? "Data retrieved successfully" : "No data found";
            } else {
                $responseData = [];
                $message = "No unique customers found";
            }


            $response = apiResponse($this->success_code, $this->success, $message, $responseData);
        } catch (\Exception $e) {
            Log::channel('Exception')->error("deliveryOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Something went wrong", []);
        }

        // Log final response
        Log::channel('Inhouse')->info("deliveryOrderList Response: " . json_encode($response));
        return $response;
    }
    public function deliveryOrderIdList(Request $request)
    {
        Log::channel('Inhouse')->info(" deliveryOrderIdList Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;

            $orderIds = OrderItemStatus::where('customer_id', $customerId)
                ->whereIn('inhouse_status', [7, 8])
                ->pluck('order_id')
                ->toArray();
            $orderAllDetails = Order::whereIn('id', $orderIds)->with('orderDetail')->orderBy('id', 'DESC')->get();
            if (!$orderAllDetails->isEmpty()) {
                foreach ($orderAllDetails as $ordr) {
                    $count = $ordr->orderDetail->where('status', '!=', 0)->count();
                    $ordrdetails[] = [
                        'order_id' => $ordr->id,
                        'order_no' => $ordr->order_no,
                        'total_item' => $ordr->total_item,
                        'booking_date' => $ordr->created_at,
                        'delivery_date' => $ordr->delivery_date,
                        'left_items' => $count
                    ];
                }
                $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $ordrdetails);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No order list find for this customer");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryOrderIdList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" deliveryOrderIdList Response: " . json_encode($response));
        return $response;
    }
    public function deliveryOrderdetails(Request $request)
    {
        Log::channel('Inhouse')->info(" deliveryOrderdetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $customerId = $request->customer_id;
            $orderId = $request->order_id;
            $orders = Order::where('customer_id', $customerId)->where('id', $orderId)
                ->with('orderDetail.getGarmentscount', 'orderDetail.getInventory', 'salesman') // Load related garments
                ->get();
            $orderDetailsArray = [];

            foreach ($orders as $order) {
                $count = $order->orderDetail->where('status', '!=', 0)->count();
                $garmentCounts = [];

                foreach ($order->orderDetail as $detail) {


                    $garmentName = $detail->getGarmentscount->name ?? 'Unknown';
                    $garmentCounts[$garmentName] = isset($garmentCounts[$garmentName]) ?
                        $garmentCounts[$garmentName] + 1 : 1;
                }

                $orderDetailsArray = [
                    'order_id' => $order->id,
                    'order_no' => $order->order_no,
                    'total_item' => $order->total_item,
                    'left_items' => $count,
                    'selsman_name' => $order->salesman->name,
                    'booking_date' => $order->created_at,
                    'delivery_date' => $order->delivery_date,
                    'plateform_no' => $order->inhouse_order_block_no,
                    'garments' => $garmentCounts,

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->whereIn('inhouse_status', [7, 8])->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
            $itemDetails = [];

            foreach ($checkStatus as $itemdata) {
                $garmentPhoto = [];
                $fabricImage = [];

                // ************************** fabric photo ************************************//
                $images = optional($itemdata->item->getInventory)->images ?? '[]';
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
                // // ****************************** garment photo ***********************************///
                $garmentImages = optional($itemdata->item)->garment_photo ?? '[]';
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
                $audio = optional($itemdata->item)->garment_audio ?? '[]';
                $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $audioArray = [];
                }

                $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'approve_status' => $itemdata->inhouse_status == 8 ? true : false,
                    'garment_photo' => $garmentPhoto,
                    'febric_photo' => $fabricImage,
                    'garment_audio' => $audioUrl,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryOrderdetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" deliveryOrderdetails Response: " . json_encode($response));
        return $response;
    }
    public function deliveryOrderConform(Request $request, $qr)
    {
        Log::channel('Inhouse')->info(" deliveryOrderConform Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $item = OrderItemStatus::where('item_qr', $qr)->where('order_id', $request->order_id)->whereIn('inhouse_status', [7, 8])->first();
            if ($item) {
                $update =  $item->update([
                    'inhouse_status' => 8,
                    'delivery_status' => 2
                ]);
                if ($update) {
                    #Create notification and history when inhouse approves request of relivery man
                    $this->notificationHistoryServices->requestSendByDeliveryApprovedByInhouse($item->order_id,$item->item_id);

                    $response = apiResponse($this->success_code, $this->success, "Order Approve successfully");
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Order not  approve successfully please try again");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Invalid qr code for approve item");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryOrderConform FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" deliveryOrderConform Response: " . json_encode($response));
        return $response;
    }

    public function delayedOrderList()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Get distinct customers with delayed orders
            $query = Order::whereNotNull('customer_id')
            ->where('status','0')
            ->where('delivery_date', '<', now())
              ->with('customer')
                ->select('customer_id') // Fetch only customer_id for unique records
                ->distinct();

            if ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }

            $delayedCustomers = $query->paginate($pageLength, ['*'], 'page', $page);

            if ($delayedCustomers->isNotEmpty()) {
                // Get delayed order count for each customer
                $orderCounts = Order::whereIn('customer_id', $delayedCustomers->pluck('customer_id')->filter())
                    ->where('delivery_date', '<', now()) // Ensure only delayed orders are counted
                    ->where('status','0')
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, COUNT(*) as order_count')
                    ->pluck('order_count', 'customer_id');

                // Map data with customer details
                $data = $delayedCustomers->getCollection()->map(function ($orderStatus) use ($orderCounts) {
                    $customer = optional($orderStatus->customer);

                    return [
                        'customer_id'            => $customer->customer_id ?? 'N/A',
                        'customer_id_primarykey' => $customer->id ?? 'N/A',
                        'customer_name'          => $customer->name ?? 'N/A',
                        'date'                   => $customer->created_at ?? 'N/A',
                        'customer_contact'       => $customer->contact ?? 'N/A',
                        'customer_profile'       => $customer->avtar ? getS3urls($customer->avtar) : 'N/A',
                        'order_count'            => $orderCounts[$customer->id] ?? 0,
                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'current_page' => $delayedCustomers->currentPage(),
                    'total_pages'  => $delayedCustomers->lastPage(),
                    'per_page'     => $delayedCustomers->perPage(),
                ];

                $message = $data->isNotEmpty() ? "Data retrieved successfully" : "No data found";
            } else {
                $responseData = [];
                $message = "No unique customers found";
            }

            $response = apiResponse($this->success_code, $this->success, $message, $responseData);
        } catch (\Exception $e) {
            Log::channel('Exception')->error("delayedOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, $e->getMessage(), []);
        }

        // Log final response
        Log::channel('Inhouse')->info("delayedOrderList Response: " . json_encode($response));
        return $response;
    }

    public function dslayedOrderIdList(Request $request)
    {
        Log::channel('Inhouse')->info(" dslayedOrderIdList Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;

            $orderAllDetails = Order::where('customer_id', $customerId)->where('status','0')
                ->where('delivery_date', '<', now())->orderBy('id', 'DESC')
                ->with('orderDetail')->get();
            if (!$orderAllDetails->isEmpty()) {
                foreach ($orderAllDetails as $ordr) {
                    $count = $ordr->orderDetail->where('status', '!=', 0)->count();
                    $ordrdetails[] = [
                        'order_id' => $ordr->id,
                        'order_no' => $ordr->order_no,
                        'total_item' => $ordr->total_item,
                        'booking_date' => $ordr->created_at,
                        'delivery_date' => $ordr->delivery_date,
                        'plateform_no' => $ordr->inhouse_order_block_no,
                        'left_items' => $count
                    ];
                }
                $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $ordrdetails);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No order list find for this customer");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("dslayedOrderIdList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" dslayedOrderIdList Response: " . json_encode($response));
        return $response;
    }
    public function delayedOrderdetails(Request $request)
    {
        Log::channel('Inhouse')->info(" delayedOrderdetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $customerId = $request->customer_id;
            $orderId = $request->order_id;
            $orders = Order::where('customer_id', $customerId)->where('id', $orderId)
                ->with('orderDetail.getGarmentscount', 'orderDetail.getInventory', 'salesman', 'customer') // Load related garments
                ->get();
            $orderDetailsArray = [];

            foreach ($orders as $order) {
                $count = $order->orderDetail->where('status', '!=', 0)->count();
                $garmentCounts = [];

                foreach ($order->orderDetail as $detail) {


                    $garmentName = $detail->getGarmentscount->name ?? 'Unknown';
                    $garmentCounts[$garmentName] = isset($garmentCounts[$garmentName]) ?
                        $garmentCounts[$garmentName] + 1 : 1;
                }

                $orderDetailsArray = [
                    'order_id' => $order->id,
                    'order_no' => $order->order_no,
                    'total_item' => $order->total_item,
                    'left_items' => $count,
                    'selsman_name' => $order->salesman->name,
                    'customer_name' => $order->customer->name,
                    'customer_contact' => $order->customer->contact,
                    'booking_date' => $order->created_at,
                    'delivery_date' => $order->delivery_date,
                    'plateform_no' => $order->inhouse_order_block_no,
                    'garments' => $garmentCounts,

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getTrailer'])->get();
            $itemDetails = [];
            $statusLabels = [
                1 => 'Advance Bill Completed',
                2 => 'Inventory',
                3 => 'Fabric Collector',
                4 => 'Pattern Cutter',
                5 => 'Trims',
                6 => 'Factory Head',
                7 => 'Quality Check',
                8 => 'Inhouse',
                9 => 'Trial',
                10 => 'Alteration',
                11 => 'Delivery',
                12 => 'Billing',
                13 => 'Billing Compleated',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];

            foreach ($checkStatus as $itemdata) {
                $garmentPhoto = [];
                $fabricImage = [];

                // ************************** fabric photo ************************************//
                $images = optional($itemdata->item->getInventory)->images ?? '[]';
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
                // // ****************************** garment photo ***********************************///
                $garmentImages = optional($itemdata->item)->garment_photo ?? '[]';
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
                $audio = optional($itemdata->item)->garment_audio ?? '[]';
                $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $audioArray = [];
                }

                $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'trailer_name' => optional($itemdata->item->getTrailer)->name,
                    'current_status' => $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'garment_photo' => $garmentPhoto,
                    'febric_photo' => $fabricImage,
                    'garment_audio' => $audioUrl,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A'

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("delayedOrderdetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" delayedOrderdetails Response: " . json_encode($response));
        return $response;
    }

    public function orderSentToTrail(Request $request)
    {
        Log::channel('Inhouse')->info(" orderSentToTrail Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|array', // Ensure item_id is an array
            'item_id.*' => 'exists:order_details,id' // Validate that each item_id exists in the orders table
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $update = OrderItemStatus::whereIn('item_id', $request->item_id)->update([
                'inhouse_status' => 6, // Assuming 9 = "Inhouse" status
            ]);
            if ($update) {
                $response = apiResponse($this->success_code, $this->success, "Order sent to trail successfully ");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Order not sent successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("orderSentToTrail FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" orderSentToTrail Response: " . json_encode($response));
        return $response;
    }
    public function orderSentToDelivery(Request $request)
    {
        Log::channel('Inhouse')->info(" orderSentToDelivery Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|array', // Ensure item_id is an array
            'item_id.*' => 'exists:order_details,id' // Validate that each item_id exists in the orders table
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $update = OrderItemStatus::whereIn('id', $request->item_id)->update([
                'inhouse_status' => 9, // Assuming 9 = "Inhouse" status
            ]);
            if ($update) {
                $response = apiResponse($this->success_code, $this->success, "Order sent to trail successfully ");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Order not sent successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("orderSentToDelivery FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" orderSentToDelivery Response: " . json_encode($response));
        return $response;
    }

    public function inhouseCustomerOrderList(Request $request)
    {
        Log::channel('Inhouse')->info(" inhouseCustomerOrderList Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;
            // $orderIds = OrderItemStatus::where('customer_id', $customerId)
            //     ->whereIn('inhouse_status', [4, 5])
            //     ->pluck('order_id')
            //     ->toArray();
            $orderAllDetails = Order::where('customer_id', $customerId)->where('status',0)->with('orderItemStatus')->orderBy('id', 'DESC')->get();
            if (!$orderAllDetails->isEmpty()) {
                foreach ($orderAllDetails as $ordr) {
                    $itemReciveToInhouseCount = $ordr->orderItemStatus->whereIn('inhouse_status', [2, 3, 4, 5, 6, 7, 8, 9])->count();
                    $itemLeftForReciveToInhouseCount = $ordr->orderItemStatus->whereIn('inhouse_status', [0, 1])->count();
                    $ordrdetails[] = [
                        'order_id' => $ordr->id,
                        'order_no' => $ordr->order_no,
                        'total_item' => $ordr->total_item,
                        'booking_date' => $ordr->created_at,
                        'delivery_date' => $ordr->delivery_date,
                        'left_items_for_receive' => $itemLeftForReciveToInhouseCount,
                        'items_received' => $itemReciveToInhouseCount,
                    ];
                }
                $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $ordrdetails);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No order list find for this customer");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("inhouseCustomerOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" inhouseCustomerOrderList Response: " . json_encode($response));
        return $response;
    }
    public function inhouseCustomerOrderDetails(Request $request)
    {
        Log::channel('Inhouse')->info(" inhouseCustomerOrderDetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $customerId = $request->customer_id;
            $orderId = $request->order_id;
            $orders = Order::where('customer_id', $customerId)->where('id', $orderId)
                ->with('orderDetail.getGarmentscount', 'orderDetail.getInventory', 'salesman', 'orderItemStatus')
                ->get();
            $orderDetailsArray = [];
            $statusLabels = [
                1 => 'Advance Bill Completed',
                2 => 'Inventory',
                3 => 'Fabric Collector',
                4 => 'Pattern Cutter',
                5 => 'Trims',
                6 => 'Factory Head',
                7 => 'Quality Check',
                8 => 'Inhouse',
                9 => 'Trial',
                10 => 'Alteration',
                11 => 'Delivery',
                12 => 'Billing',
                13 => 'Billing Compleated',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];


            foreach ($orders as $order) {
                $itemReciveToInhouseCount = $order->orderItemStatus->whereIn('inhouse_status', [2, 3, 4, 5, 6, 7, 8, 9])->count();
                $itemLeftForReciveToInhouseCount = $order->orderItemStatus->whereIn('inhouse_status', [0, 1])->count();
                $garmentCounts = [];

                foreach ($order->orderDetail as $detail) {


                    $garmentName = $detail->getGarmentscount->name ?? 'Unknown';
                    $garmentCounts[$garmentName] = isset($garmentCounts[$garmentName]) ?
                        $garmentCounts[$garmentName] + 1 : 1;
                }

                $orderDetailsArray = [
                    'order_id' => $order->id,
                    'order_no' => $order->order_no,
                    'total_item' => $order->total_item,
                    'left_items_for_receive' => $itemLeftForReciveToInhouseCount,
                    'items_received' => $itemReciveToInhouseCount,
                    'selsman_name' => $order->salesman->name,
                    'booking_date' => $order->created_at,
                    'delivery_date' => $order->delivery_date,
                    'plateform_no' => $order->inhouse_order_block_no,
                    'garments' => $garmentCounts,

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments','item.getTrailer','item.getUserpatternCutterDetail'])->get();
            $itemDetails = [];

            foreach ($checkStatus as $itemdata) {
                $garmentPhoto = [];
                $fabricImage = [];

                // ************************** fabric photo ************************************//
                $images = optional($itemdata->item->getInventory)->images ?? '[]';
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
                // // ****************************** garment photo ***********************************///
                $garmentImages = optional($itemdata->item)->garment_photo ?? '[]';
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
                $audio = optional($itemdata->item)->garment_audio ?? '[]';
                $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $audioArray = [];
                }
                $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id'          => optional($itemdata->item)->mfid ?? 'N/A',
                    'approve_status' => $itemdata->inhouse_status == 8 ? true : false,
                    'garment_photo' => $garmentPhoto,
                    'febric_photo' => $fabricImage,
                    'garment_audio' => $audioUrl,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',
                    'current_status' =>  $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'delivery_date'        => optional($itemdata->item)->delivery_date  ?? 'N/A',
                    'order_date'        => optional($itemdata->item)->created_at ?? 'N/A',
                    'pattern_cutter_name'  => optional($itemdata->item->getUserpatternCutterDetail)->name ?? 'N/A',
                    'tailor_name'  => optional($itemdata->item->getTrailer)->name ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("inhouseCustomerOrderDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" inhouseCustomerOrderDetails Response: " . json_encode($response));
        return $response;
    }
}
