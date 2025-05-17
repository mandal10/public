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
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Services\Notification_history;

class DeliveryController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;
    protected $notificationHistoryServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices, Notification_history $notificationHistoryServices)
    {
        $this->logServices                 = $logServices;
        $this->apiMaskedServices           = $apiMaskedServices;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    public function customerListDelivery()
    {
        try {
            $userId = $this->apiMaskedServices->userId();

            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $uniqueCustomerIds = Order::whereNotNull('customer_id')
                ->distinct()
                ->pluck('customer_id');
            $query = Customer::whereIn('id', $uniqueCustomerIds);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }
            $customersPaginated = $query->orderBy('id', 'desc')->paginate($pageLength, ['*'], 'page', $page);

            if ($customersPaginated->isNotEmpty()) {
                $orderCounts = Order::whereIn('customer_id', $customersPaginated->pluck('customer_id'))
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, COUNT(*) as order_count')
                    ->pluck('order_count', 'customer_id');

                $responseData = $customersPaginated->map(function ($customer) use ($orderCounts) {
                    return [
                        'customer_id_primarykey' => $customer->id,
                        'customer_id' => $customer->customer_id,
                        'customer_name' => $customer->name,
                        'customer_mob' => $customer->contact,
                        'profile_picture' => getS3urls($customer->avtar),
                        'created_at' => $customer->created_at,
                        'order_count' => $orderCounts[$customer->id] ?? 0,
                    ];
                });

                $response = [
                    'customerData' => $responseData->toArray(),
                    'total_order_count' => $customersPaginated->total(),
                    'user_id' => $userId,
                    'current_page' => $customersPaginated->currentPage(),
                    'total_pages' => $customersPaginated->lastPage(),
                    'per_page' => $customersPaginated->perPage(),
                ];

                $response = apiResponse($this->success_code, $this->success, "Data retrieved successfully", $response);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No orders found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("customerListDelivery FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Something went wrong", []);
        }

        Log::channel('Delivery')->info(" customerListDelivery Response: " . json_encode($response));
        return $response;
    }
    public function deliveryOrderDetails(Request $request)
    {
        Log::channel('Delivery')->info(" deliveryOrderDetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;

            $orderAllDetails = Order::where('customer_id', $customerId)->with('orderDetail')->get();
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
            Log::channel('Exception')->info("deliveryOrderDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" deliveryOrderDetails Response: " . json_encode($response));
        return $response;
    }
    public function deliveryOrderItemDetails(Request $request)
    {
        Log::channel('Delivery')->info(" deliveryOrderItemDetails Request: " . json_encode($request->all()));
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
                13 => 'Billing Completed',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];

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
                    'garments' => $garmentCounts,

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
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
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'out_fabric'       => ($itemdata->item->inventory_id) ? "No" : "Yes" ?? '',
                    'embroidery'       => ($itemdata->item->embroidery_amount > 0) ? "Yes" : "No" ?? '',
                    'approve_status' => $itemdata->inhouse_status == 5 ? true : false,
                    'delivery_date' => $itemdata->item->delivery_date,
                    'garment_photo' => $garmentPhoto,
                    'current_status' => $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'febric_photo' => $fabricImage,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response =  apiResponse($this->success_code, $this->success, "Order garment counts retrieved successfully",  $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryOrderItemDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" deliveryOrderItemDetails Response: " . json_encode($response));
        return $response;
    }
    public function itemRequestForDelivery(Request $request)
    {
        Log::channel('Delivery')->info(" itemRequestForDelivery Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|array',
            'item_id.*' => 'exists:order_details,id'
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $orderId = $request->order_id;
            $itemId = $request->item_id;
            $update =  OrderItemStatus::where('order_id', $orderId)->whereIn('item_id', $itemId)->update(['delivery_status' => '2', 'inhouse_status' => '7', 'delivery_request_date' => now()]);
            if ($update) {
                #create notification and history when delivery man request for items to inhouse
                $this->notificationHistoryServices->requestedByDelivery($orderId, $itemId);

                $response =  apiResponse($this->success_code, $this->success, "Order request send successfully");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Order request not send successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("itemRequestForDelivery FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" itemRequestForDelivery Response: " . json_encode($response));
        return $response;
    }
    public function deliveryRequestOredr()
    {

        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('delivery_status', [1, 2, 3, 4])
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
                    ->whereIn('delivery_status',  [1, 2, 3, 4])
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
                        'customer_mob'                   => optional($orderStatus->customer)->contact  ?? 'N/A',
                        'profile_picture' => optional($orderStatus->customer)->avtar ? getS3urls($orderStatus->customer->avtar) : 'N/A',
                        'order_count' => $orderCounts[$orderStatus->customer->id] ?? 0,


                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'total_order_count' => $fabricCollecterRequestData->total(),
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
            Log::channel('Exception')->info("deliveryRequestOredr FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" deliveryRequestOredr Response: " . json_encode($response));
        return $response;
    }
    public function requestFordeliveryOrderDetails(Request $request)
    {
        Log::channel('Delivery')->info(" requestFordeliveryOrderDetails Request: " . json_encode($request->all()));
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
                ->whereIn('delivery_status',  [1, 2, 3, 4])
                ->pluck('order_id')
                ->toArray();
            $orderAllDetails = Order::whereIn('id', $orderIds)->where('customer_id', $customerId)->with('orderDetail')->get();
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
            Log::channel('Exception')->info("requestFordeliveryOrderDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" requestFordeliveryOrderDetails Response: " . json_encode($response));
        return $response;
    }
    public function deliveryRequestOredrDetails(Request $request)
    {
        Log::channel('Delivery')->info(" deliveryRequestOredrDetails Request: " . json_encode($request->all()));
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
                13 => 'Billing Completed',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];
            $aproveStatus = [
                1 => 'Request to Inhouse',
                2 => 'Approved by Inhouse',
                3 => 'Received',
                4 => 'Sent from trail'
            ];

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
                    'garments' => $garmentCounts,
                    'total_amount' => $order->total_payment,
                    'advance_amount' => $order->advance_payment,
                    'panding_amount' => ($order->total_payment) - ($order->advance_payment),

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->whereIn('delivery_status',  [1, 2, 3, 4])
                ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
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
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'out_fabric'       => ($itemdata->item->inventory_id) ? "No" : "Yes" ?? '',
                    'embroidery'       => ($itemdata->item->embroidery_amount > 0) ? "Yes" : "No" ?? '',
                    'approve_status' => $aproveStatus[$itemdata->delivery_status] ?? 'Unknown Status',
                    //'approve_status' => ($itemdata->delivery_status == 3) ? true : false,
                    'delivery_date' => $itemdata->item->delivery_date,
                    'garment_photo' => $garmentPhoto,
                    'current_status' => $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'febric_photo' => $fabricImage,
                    'embroidery_amount'       => optional($itemdata->item)->embroidery_amount,
                    'steaching_amount'       => optional($itemdata->item)->stitching_amount,
                    'fev_quantity'       => optional($itemdata->item)->qty,
                    'total_amount'       => optional($itemdata->item)->total_amount,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response =  apiResponse($this->success_code, $this->success, "Order garment counts retrieved successfully",  $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryRequestOredrDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" deliveryRequestOredrDetails Response: " . json_encode($response));
        return $response;
    }

    public function deliveryRequestOrderReciving(Request $request, $qr)
    {
        try {
            Log::channel('Delivery')->info(" deliveryRequestOrderReciving Request: " . json_encode($request->all()));
            $validator = Validator::make($request->all(), [
                'order_id' => 'required|exists:orders,id',
            ]);

            if ($validator->fails()) {
                return apiResponse($this->error_code, $this->error, $validator->errors()->first());
            }
            $checkStatus = OrderItemStatus::where('item_qr', $qr)->where('order_id', $request->order_id)->first();
            if ($checkStatus) {
                if ($checkStatus->delivery_status == '1' || $checkStatus->delivery_status == '2' || $checkStatus->delivery_status == '3' || $checkStatus->delivery_status == '4') {
                    if ($checkStatus->delivery_status == '2') {
                        $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['delivery_status' => 3, "item_current_status" => 11, 'inhouse_status' => 8, 'delivery_received_date' => now()]);
                    } elseif ($checkStatus->delivery_status == '4') {
                        $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['delivery_status' => 3, "item_current_status" => 11, "trail_status" => 7, 'delivery_received_date' => now()]);
                    } else {
                        $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['delivery_status' => 3, "item_current_status" => 11, 'delivery_received_date' => now()]);
                    }
                    if ($updateRecive) {

                        #create notification and history when delivery man recieves item 
                        $this->notificationHistoryServices->receivedByDelivery($checkStatus->order_id, $checkStatus->item_id);

                        $response = apiResponse(
                            $this->success_code,
                            $this->success,
                            "Item received successfully",
                        );
                    } else {
                        $response =  apiResponse(
                            $this->success_code,
                            $this->success,
                            "Item  not received successfully please try again",
                        );
                    }
                } else {
                    $response = apiResponse($this->error_code, $this->error, "This item is not in request list");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Invalid Qr code for selcted order item");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deliveryRequestOrderReciving FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" deliveryRequestOrderReciving Response: " . json_encode($response));
        return $response;
    }
    public function itemSendForBilling(Request $request)
    {
        Log::channel('Delivery')->info(" itemSendForBilling Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|array',
            'item_id.*' => 'exists:order_details,id'
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $orderId = $request->order_id;
            $itemId = $request->item_id;
            $update =  OrderItemStatus::where('order_id', $orderId)->whereIn('item_id', $itemId)->update(['delivery_status' => '5', "item_current_status" => 12, 'billing_status' => 1, 'billing_assign_date' => now()]);
            if ($update) {
                #Create notofication and history when item are sent for billing by delivery
                $this->notificationHistoryServices->itemSentForBillingByDeliveryMan($orderId, $itemId);

                $response =  apiResponse($this->success_code, $this->success, "Order send for billing successfully");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Order  not send for billing  successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("itemRequestForDelivery FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" itemSendForBilling Response: " . json_encode($response));
        return $response;
    }
    public function allBillingList(Request $request)
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('delivery_status', [5, 6])
                ->with('customer')
                ->select('customer_id')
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
                $orderCounts = Order::whereIn('customer_id', $fabricCollecterRequestData->pluck('id'))
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, COUNT(*) as order_count')
                    ->pluck('order_count', 'customer_id');
                $data = $fabricCollecterRequestData->getCollection()->map(function ($orderStatus) use ($orderCounts) {
                    return [
                        'customer_id'            => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_id_primarykey' => optional($orderStatus->customer)->id ?? 'N/A',
                        'customer_name'          => optional($orderStatus->customer)->name ?? 'N/A',
                        'date'                   => optional($orderStatus->customer)->created_at ?? 'N/A',
                        'customer_mob'                   => optional($orderStatus->customer)->contact  ?? 'N/A',
                        'profile_picture' => optional($orderStatus->customer)->avtar ? getS3urls($orderStatus->customer->avtar) : 'N/A',
                        'order_count' => $orderCounts[$orderStatus->customer->id] ?? 0,

                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'total_order_count' => $fabricCollecterRequestData->total(),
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
            Log::channel('Exception')->info("allBillingList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" allBillingList Response: " . json_encode($response));
        return $response;
    }
    public function allBillingOrderList(Request $request)
    {
        Log::channel('Delivery')->info(" allBillingOrderList Request: " . json_encode($request->all()));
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
                ->whereIn('delivery_status',  [5, 6])
                ->pluck('order_id')
                ->toArray();

            $orderAllDetails = Order::whereIn('id', $orderIds)->where('customer_id', $customerId)->with('orderDetail')->get();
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
            Log::channel('Exception')->info("allBillingOrderList FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" allBillingOrderList Response: " . json_encode($response));
        return $response;
    }
    public function allBillingOrderItemDetails(Request $request)
    {
        Log::channel('Delivery')->info(" allBillingOrderItemDetails Request: " . json_encode($request->all()));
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
                12 => 'Billing Pending',
                13 => 'Billing Completed',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];
            $aproveStatus = [
                6 => 'Send to billing',
                7 => 'Billing Completed',

            ];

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
                    'garments' => $garmentCounts,
                    'total_amount' => $order->total_payment,
                    'advance_amount' => $order->advance_payment,
                    'panding_amount' => ($order->total_payment) - ($order->advance_payment),

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->whereIn('delivery_status',  [5, 6])->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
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
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'out_fabric'       => ($itemdata->item->inventory_id) ? "No" : "Yes" ?? '',
                    'embroidery'       => ($itemdata->item->embroidery_amount > 0) ? "Yes" : "No" ?? '',
                    'send_to_billing_status' => $aproveStatus[$itemdata->delivery_status] ?? '',
                    'delivery_date' => $itemdata->item->delivery_date,
                    'garment_photo' => $garmentPhoto,
                    'current_status' => $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'febric_photo' => $fabricImage,
                    'embroidery_amount'       => optional($itemdata->item)->embroidery_amount,
                    'steaching_amount'       => optional($itemdata->item)->stitching_amount,
                    'fev_quantity'       => optional($itemdata->item)->qty,
                    'total_amount'       => optional($itemdata->item)->total_amount,
                    'billing_completed' => $itemdata->billing_status == 2,
                    'pull_back_button' => $itemdata->billing_status == 1,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response =  apiResponse($this->success_code, $this->success, "Order garment counts retrieved successfully",  $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("allBillingOrderItemDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" allBillingOrderItemDetails Response: " . json_encode($response));
        return $response;
    }
    public function pullBackBillingItem($itemid)
    {
        try {
            $update =   OrderItemStatus::where('item_id', $itemid)->update(['delivery_status' => 3, 'item_current_status' => 12]);
            if ($update) {
                $response =  apiResponse($this->success_code, $this->success, "Item pullback successfully");
            } else {
                $response =  apiResponse($this->error_code, $this->error, "Item not pullback successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("pullBackBillingItem FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" pullBackBillingItem Response: " . json_encode($response));
        return $response;
    }
    public function historyArticalDetails(Request $request)
    {
        Log::channel('Delivery')->info(" historyArticalDetails Request: " . json_encode($request->all()));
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
                13 => 'Billing Completed',
                0 => 'Delivered to Customer',
                15 => 'Order Initiated'
            ];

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
                    'garments' => $garmentCounts,
                    'total_amount' => $order->total_payment,
                    'advance_amount' => $order->advance_payment,
                    'panding_amount' => ($order->total_payment) - ($order->advance_payment),

                ];
            }
            $checkStatus = OrderItemStatus::where('order_id',  $orderId)->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->get();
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
                $itemDetails[] = [
                    'item_name' => optional($itemdata->item->getGarments)->name,
                    'item_id' => $itemdata->item->id,
                    'mf_id' => $itemdata->item->mfid,
                    'out_fabric'       => ($itemdata->item->inventory_id) ? "No" : "Yes" ?? '',
                    'embroidery'       => ($itemdata->item->embroidery_amount > 0) ? "Yes" : "No" ?? '',
                    // 'send_to_billing_status' => $aproveStatus[$itemdata->delivery_status]?? '',
                    'delivery_date' => $itemdata->item->delivery_date,
                    'garment_photo' => $garmentPhoto,
                    'current_status' => $statusLabels[$itemdata->item_current_status] ?? 'Unknown Status',
                    'febric_photo' => $fabricImage,
                    'item_no'        => optional($itemdata->item)->item_no ?? 'N/A',

                ];
            }
            $data = [
                "order_details" => $orderDetailsArray,
                "item_details" => $itemDetails
            ];
            $response =  apiResponse($this->success_code, $this->success, "Order garment counts retrieved successfully",  $data);
        } catch (\Exception $e) {
            Log::channel('Exception')->info("historyArticalDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" historyArticalDetails Response: " . json_encode($response));
        return $response;
    }
    public function fabricSellingCustomer()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = FabricSelling::whereIn('status', [1, 2, 3])
                ->with('customer')
                ->select('customer_id')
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
                $data = $fabricCollecterRequestData->getCollection()->map(function ($orderStatus) {
                    return [
                        'customer_id'            => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_id_primarykey' => optional($orderStatus->customer)->id ?? 'N/A',
                        'customer_name'          => optional($orderStatus->customer)->name ?? 'N/A',
                        'date'                   => optional($orderStatus->customer)->created_at ?? 'N/A',
                        'customer_mob'                   => optional($orderStatus->customer)->contact  ?? 'N/A',
                        'profile_picture' => optional($orderStatus->customer)->avtar ? getS3urls($orderStatus->customer->avtar) : 'N/A',

                    ];
                });

                $responseData = [
                    'item_data'    => $data,
                    'total_order_count' => $fabricCollecterRequestData->total(),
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
            Log::channel('Exception')->info("fabricSellingCustomer FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" fabricSellingCustomer Response: " . json_encode($response));
        return $response;
    }
    public function fabricSellingDetails(Request $request)
    {
        Log::channel('Delivery')->info(" fabricSellingDetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $ordrdetails = [];
            $customerId = $request->customer_id;

            $orderAllDetails = FabricSelling::where('customer_id', $customerId)->whereIn('status', [1, 2, 3])
                ->with('customer')->get();
            if (!$orderAllDetails->isEmpty()) {
                foreach ($orderAllDetails as $ordr) {
                    $ordrdetails[] = [
                        'order_id' => $ordr->id,
                        'order_no' => $ordr->order_no,
                        'total_item' => $ordr->total_item,
                        'booking_date' => $ordr->created_at,
                    ];
                }
                $response = apiResponse($this->success_code, $this->success, "Get order list successfully", $ordrdetails);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No order list find for this customer");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("fabricSellingDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" fabricSellingDetails Response: " . json_encode($response));
        return $response;
    }
    public function fcOrderItemDetails(Request $request)
    {
        Log::channel('Delivery')->info(" fabricSellingDetails Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $orderItemData = [];
            $data = [];
            $fabricImage = [];
            $orderAllDetails = FabricSellingItem::where('fabric_selling_id', $request->order_id)->with('getInventory')->get();

            if (count($orderAllDetails) > 0) {
                $orderDetails = FabricSelling::where('id', $request->order_id)->first();
                $orderData = [
                    'total_item' => $orderDetails->total_item ? $orderDetails->total_item : "N/A",
                    'total_amount' => $orderDetails->total_amount ? $orderDetails->total_amount : "N/A",
                    'discount' =>  $orderDetails->discount ? $orderDetails->discount : "N/A",
                    'coupon' => $orderDetails->discount_voucher  ? $orderDetails->discount_voucher : "N/A",
                    'status'  => isset($orderDetails) ? $orderDetails->status : null,
                ];
                foreach ($orderAllDetails as $ordr) {
                    // ************************** fabric photo ************************************//
                    $images = optional($ordr->getInventory)->images ?? '[]';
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

                    // $firstImage = is_array($imagesArray) && !empty($imagesArray) ? reset($imagesArray) : null;

                    //  $fabricImage = isset($firstImage) ? getS3urls($firstImage) : null;
                    $orderItemData[] = [
                        'mf_id' => $ordr->mfid,
                        'fabric_img' => $fabricImage,
                        'article_id' => $ordr->article_no,
                        'recived_status' => $ordr->receive_by_delivery == 1 ? true : false,
                        'qyt' => $ordr->qty,
                        'amount' => $ordr->fabric_amt,
                    ];
                }
                $data = [
                    'item_details' => $orderItemData,
                    'order_detail' => $orderData
                ];
                $response = apiResponse($this->success_code, $this->success, "Get order details successfully", $data);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No item find for this order", $data);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("fcOrderItemDetails FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" fcOrderItemDetails Response: " . json_encode($response));
        return $response;
    }
    public function reciveFcItem(Request $request)
    {

        Log::channel('Delivery')->info(" reciveFcItem Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:fabric_sellings,id',
            'qr' => 'required'
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $qr = $request->qr;
            $orderId = $request->order_id;

            $checkStatus = FabricSellingItem::where('item_qr', $qr)->where('fabric_selling_id', $request->order_id)->first();
            if ($checkStatus) {
                //  if ($checkStatus->delivery_status == '1' || $checkStatus->delivery_status == '2' || $checkStatus->delivery_status == '3' || $checkStatus->delivery_status == '4') {
                $updateRecive = FabricSellingItem::where('item_qr', $qr)->update(['receive_by_delivery' => 1]);
                if ($updateRecive) {
                    $response = apiResponse(
                        $this->success_code,
                        $this->success,
                        "Item received successfully",
                    );
                } else {
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Item  not received successfully please try again",
                    );
                }
                // } else {
                //     $response = apiResponse($this->error_code, $this->error, "This item is not in request list");
                // }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Invalid Qr code for selcted order item");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("reciveFcItem FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" reciveFcItem Response: " . json_encode($response));
        return $response;
    }
    public function deliveryCompleat($orderId)
    {
        $update = FabricSelling::where('id', $orderId)->update(['status' => 3]);
        if ($update) {
            $response = apiResponse($this->success_code, $this->success, "Order deliverd successfully");
        } else {
            $response = apiResponse($this->error_code, $this->error, "Order not deliverd please try again");
        }
        return $response;
    }

    public function markCompleteDelivery(Request $request)
    {
        Log::channel('Delivery')->info(" markCompleteDelivery Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'item_id' => 'required|exists:order_details,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $itemId = $request->item_id;
            $orderId = $request->order_id;
            $update =   OrderItemStatus::where('item_id', $itemId)->update(['delivery_status' => 7, 'item_current_status' => 0]);
            if ($update) {
                $orderDetailInfo = OrderDetail::firstWhere('id', $itemId);
                #create history when delivery completes of billed items
                $this->notificationHistoryServices->onDeliveredNotifySalesman($orderDetailInfo->order_id, $orderDetailInfo->id);
                $totalCount = OrderItemStatus::where('order_id', $orderId)->count();
                $sevenCount = OrderItemStatus::where('order_id', $orderId)
                    ->where('delivery_status', 7)
                    ->count();

                if ($totalCount > 0 && $totalCount === $sevenCount) {
                    Order::where('id', $orderId)->update(['status' => 1]);
                }
                $response = apiResponse($this->success_code, $this->success, "Item deliverd successfully");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Item not deliverd successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("markCompleteDelivery FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Delivery')->info(" markCompleteDelivery Response: " . json_encode($response));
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
}
