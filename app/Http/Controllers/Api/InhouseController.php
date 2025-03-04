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

class InhouseController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices)
    {
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    public function punchOrderListInhouse()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query with conditions
            $query = OrderItemStatus::whereIn('inhouse_status', [1, 2, 3, 4, 5, 7, 8])
                ->with(['customer', 'ordersdetail', 'item.getOrder', 'item.getTrailer', 'salesman.role', 'item.getInventory', 'item.getGarments']); // Use `inventory`, NOT `getInventory`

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
                    $imageUrl = isset($firstImage) ? $this->getS3urls($firstImage) : null;

                    return [
                        'order_id' => optional($orderStatus->item)->order_id ?? 'N/A',
                        'order_no' => optional($orderStatus->item->getOrder)->order_no ?? 'N/A',
                        'item_received'  => $orderStatus->quality_status == '1' ? false : true,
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
                        // 'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        // 'fabric_image'   => $imageUrl ?? 'N/A',
                        'order_by'       => ($orderStatus->item->getOrder->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                        'order_date' => optional($orderStatus->item)->created_at ?? 'N/A',
                        'outsidefabric' => $orderStatus->ordersdetail->order_add_from  == '1' ? false : true,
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
            Log::channel('Exception')->info("punchOrderListQuality FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Inhouse')->info(" punchOrderListInhouse Response: " . json_encode($response));
        return $response;
    }
    public function punchOrderInhouseReciving($qr)
    {
        $fabricImage = [];
        $garmentPhoto = [];
        $checkStatus = OrderItemStatus::where('item_qr', $qr)->with(['customer', 'ordersdetail', 'item.getOrder', 'item.getTrailer', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();
        if ($checkStatus) {
            $images = optional($checkStatus->item->getInventory)->images ?? '[]';
            $imagesArray = is_string($images) ? json_decode($images, true) : $images;

            if (json_last_error() !== JSON_ERROR_NONE) {
                $imagesArray = [];
            }

            $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
            if (isset($allImage)) {
                foreach ($allImage as $img) {
                    $fabricImage[] =  isset($img) ? $this->getS3urls($img) : null;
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
                    $garmentPhoto[] =  isset($img) ? $this->getS3urls($img) : null;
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
                'outsidefabric' => $checkStatus->ordersdetail->order_add_from  == '1' ? false : true,
                'fabric_img' => $allImage,
                'garment_img' => $garmentAllImage,
                'block_assign' => isset($checkStatus->ordersdetail->inhouse_order_block_no) ? true : false,
                'block_no' => isset($checkStatus->ordersdetail->inhouse_order_block_no) ? $checkStatus->ordersdetail->inhouse_order_block_no : 'N/A',
            ];

            if ($checkStatus->inhouse_status == '1') {
                $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['inhouse_status' => 2, "item_current_status" => 8]);

                if ($updateRecive) {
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
            } else {
                $response =  apiResponse(
                    $this->success_code,
                    $this->success,
                    "Data fetch successfully",
                    $data
                );
            }
        } else {
            $response = apiResponse($this->error_code, $this->error, "Invalid Qr Code");
        }

        return $response;
    }
    public function blockAssing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'block_no' => 'required',
            'customer_id' => 'required',
            'order_no' => 'required'

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        $orderId = $request->order_id;
        $blockNo = $request->block_no;
        $update = Order::where('id', $orderId)->update(['inhouse_order_block_no' => $blockNo]);
        if ($update) {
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
        return $response;
    }
    public function trailOrderList()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
            $query = OrderItemStatus::whereIn('inhouse_status', [4])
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
                $data = $fabricCollecterRequestData->getCollection()->map(function ($orderStatus) {
                    return [
                        'customer_id'            => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_id_primarykey' => optional($orderStatus->customer)->id ?? 'N/A',
                        'customer_name'          => optional($orderStatus->customer)->name ?? 'N/A',
                        'date'                   => optional($orderStatus->customer)->created_at ?? 'N/A',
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
    public function trailOrderdetails(Request $request) {}
    public function getS3urls($file)
    {
        if (isset($file)) {
            $url = Storage::disk('s3')->url($file);
        } else {
            $url = null;
        }
        return $url;
    }
}
