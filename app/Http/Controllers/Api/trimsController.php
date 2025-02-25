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

class TrimsController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices)
    {
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    public function punchOrderList()
    {
        $search = request()->input('search');
        $page = request()->input('page', 1);
        $pageLength = request()->input('page_length', 10);

        // Build query with conditions
        $query = OrderItemStatus::whereNotIn('trims_status', [0, 4])
            ->with(['customer', 'salesman.role', 'item.getInventory', 'item.getGarments']); // Use `inventory`, NOT `getInventory`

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
                    'order_by'       => ($orderStatus->item->getOrder->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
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

        return $response;
    }
    public function recivedOrderList($qr)
    {
        $userId = $this->apiMaskedServices->userId();
        // $users = OrderDetail::whereNotNull('pattern_cutter_assign_to')
        //     ->with('getUser:id,name') // Load only id & name from User model
        //     ->selectRaw('pattern_cutter_assign_to, COUNT(*) as count')
        //     ->groupBy('pattern_cutter_assign_to')
        //     ->get()
        //     ->map(function ($order) {
        //         return [
        //             'name' => $order->getUser->name ?? 'Unknown',
        //             'count' => $order->count
        //         ];
        //     });
        // dd($users);
        $checkStatus = OrderItemStatus::where('item_qr', $qr)->first();
        if ($checkStatus->trims_status == '1') {
            $data = ['next_step' => 1];
            $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['trimsController' => 2, "item_current_status" => 5]);
            if ($updateRecive) {
                return apiResponse(
                    $this->success_code,
                    $this->success,
                    "Item received successfully",
                    $data
                );
            } else {
                return apiResponse(
                    $this->success_code,
                    $this->success,
                    "Item  not received successfully please try again",
                );
            }
        } elseif ($checkStatus->fabric_collector_status == '2' || $checkStatus->fabric_collector_status == '3') {
            $customerPhoto = [];
            $fabricImage = [];
            $garmentPhoto = [];
            $garmentVedio = [];
            // $patternCutterList = User::where('role_id', '6')->select('name', 'id', 'role_id')->get()->toArray();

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
                    $fabricImage[] =  isset($img) ? $this->getS3urls($img) : null;
                }
            }
            /// ******************************** customer photo **************************************///////

            $customeImage = optional($query->customer)->physique_image ?? '[]';
            $customerImagesArray = is_string($customeImage) ? json_decode($customeImage, true) : $customeImage;

            if (json_last_error() !== JSON_ERROR_NONE) {
                $customerImagesArray = [];
            }

            $customerAllImage = is_array($customerImagesArray) && !empty($customerImagesArray) ? $customerImagesArray : null;
            if (isset($customerAllImage)) {
                foreach ($customerAllImage as $img) {
                    $customerPhoto[] =  isset($img) ? $this->getS3urls($img) : null;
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
                    $garmentPhoto[] =  isset($img) ? $this->getS3urls($img) : null;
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
                    $garmentVedio[] =  isset($img) ? $this->getS3urls($img) : null;
                }
            }

            //// garment audio**************************
            $audio = optional($query->item)->garment_audio ?? '[]';
            $audioArray = is_string($audio) ? json_decode($audio, true) : $images;

            if (json_last_error() !== JSON_ERROR_NONE) {
                $audioArray = [];
            }

            $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
            $audioUrl = isset($firstAudio) ? $this->getS3urls($firstAudio) : null;

            // if ($query->item->getGarments->body_type == 'UB') {
            //     $details =  MeasurmentDetail::where('order_id', $checkStatus->order_id)->where('measurement_type', '2')->select('key', 'value')->get();
            // } elseif ($query->item->getGarments->body_type == 'UB') {
            //     $details =  MeasurmentDetail::where('order_id', $checkStatus->order_id)->where('measurement_type', '3')->select('key', 'value')->get();
            // }
            // $length =  MeasurmentDetail::where('order_id', $checkStatus->order_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
            // foreach ($details as $da) {
            //     $upper_body[$da->key] = $da->value;
            // }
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
                'garment_vedio' => $garmentAllVedio,
                'garment_audio' => $audioUrl,
                'button_no' => optional($query->item)->buttons  ?? 'N/A',
                'good_quality' => $query->item->quality == '1' ? true : false

            ];

            $data = [
                'order_id' => $query->order_id,
                // 'fabric_id' => optional($query->item->getInventory)->article_no,
                // 'garment_icon' => isset(optional($query->item->getGarments)->image) ? $this->getS3urls(optional($query->item->getGarments)->image) : null,
                // 'fabric_img' => $fabricImage,
                // 'garment_img' => $garmentPhoto,
                // 'audio' => $audioUrl,
                'item_received'  => $query->trims_status == '1' ? false : true,
                // 'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                // 'item_id'        => optional($query->item)->id ?? 'N/A',
                // 'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                // 'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                // 'role'  => optional($query->salesman->role)->name ?? 'N/A',
                // 'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                // 'customer_name'  => optional($query->customer)->name ?? 'N/A',
                // 'delivery_date'  => optional($query->item)->delivery_date ?? 'N/A',
                 'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                // 'delivery_date' =>  optional($query->item)->delivery_date ?? 'N/A',
                // 'embroidery'     => !empty($orderStatus->item) && $query->item->embroidery_amount != 0,
                // 'body_measurement' => $upper_body,
                // 'lenght' => $length->value,
                // 'pattern_cutter_list' => $patternCutterList,
                'salseman_informaton'=>$selsManInformation,
                'garment_information'=>$garmentInformation,
                'next_step' => 2


            ];
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Data retrieved successfully",
                $data
            );
            return $response;
        }
    }
    public function patternCutterAssign(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|exists:order_details,id',
            'mf_id'=>'required'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
      //  $orderUpdate = OrderDetail::where('id', $request->item_id)->where('order_id', $request->order_id)->update(['pattern_cutter_assign_to' => $request->assign_to]);
        $orderitemStatus = OrderItemStatus::where('item_id', $request->item_id)->where('order_id', $request->order_id)->update(['trims_status' => 3, 'factory_head_status' => 2]);
        if ( $orderitemStatus) {
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Item Assigned to Factory Head",
                ['mf_id'=>$request->mf_id]
                
            );
        } else {
            $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Factory Head  successfully");
        }
        return $response;
    }
    public function getHistoryOrder()
    {
        $search = request()->input('search');
        $page = request()->input('page', 1);
        $pageLength = request()->input('page_length', 10);

        $today = Carbon::now();
        //  dd($today);
        if ($search) {
            $query = OrderItemStatus::where('trims_status', '4')
                ->with(['customer', 'salesman.role', 'item.getInventory']);
        } else {
            $query = OrderItemStatus::where('trims_status', '4')->whereDate('updated_at', $today)
                ->with(['customer', 'salesman.role', 'item.getInventory']);
        }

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
                    'item_received'  => $orderStatus->fabric_collector_status == '1' ? false : true,
                    'item_name'      => optional($orderStatus->item)->item_name ?? 'N/A',
                    'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                    'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                    'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                    'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                    'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                    'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                    'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                    'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                    'fabric_image'   => $imageUrl ?? 'N/A',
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

        return $response;
    }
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
