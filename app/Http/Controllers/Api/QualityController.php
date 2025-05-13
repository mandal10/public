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

class QualityController extends Controller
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
    public function punchOrderListQuality()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query with conditions
            $query = OrderItemStatus::whereIn('quality_status', [1, 2, 3])
                ->with(['customer', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getTrailer','item.getUserpatternCutterDetail'])->orderBy('updated_at', 'desc');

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
                        'item_received'  => $orderStatus->quality_status == '1' ? false : true,
                        'item_name'      => optional($orderStatus->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                        'salesman_contact'  => optional($orderStatus->salesman)->contact ?? 'N/A',
                        'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                        'trailer_name' => optional($orderStatus->item->getTrailer)->name ?? 'N/A',
                        'outsidefabric' => $orderStatus->ordersdetail->order_add_from  == '1' ? false : true,
                        'delivery_date' => optional($orderStatus->ordersdetail)->delivery_date,
                        'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                        'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                        'patternCutter_name' => optional($orderStatus->item->getUserpatternCutterDetail)->name ?? 'N/A',
                        // 'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        // 'fabric_image'   => $imageUrl ?? 'N/A',
                        'order_by'       => ($orderStatus->ordersdetail->order_add_from == 1) ? "Salesman " : "Measurment"  ?? 'N/A',
                       // 'reassign_order' => $orderStatus->quality_status == '5' ? false : true,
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
            Log::channel('Exception')->info("punchOrderListQuality FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" punchOrderListQuality Response: " . json_encode($response));
        return $response;
    }
    public function recivedOrderListQuality($qr)
    {
        try {
            $userId = $this->apiMaskedServices->userId();

            $checkStatus = OrderItemStatus::where('item_qr', $qr)->first();
            if ($checkStatus) {
                if ($checkStatus->quality_status == '1') {
                    $data = ['next_step' => 1];
                    $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['quality_status' => 2, "factory_head_status" => 7, "item_current_status" => 7 , 'quality_received_date' => now()]);
                    if ($updateRecive) {
                        #Create notification and history when qc recieves item
                        $this->notificationHistoryServices->receivedByQualityCheck($checkStatus->order_id,$checkStatus->item_id);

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
                } elseif ($checkStatus->quality_status  == '2' || $checkStatus->quality_status == '5') {
                    $customerPhoto = [];
                    $fabricImage = [];
                    $garmentPhoto = [];
                    $garmentVedio = [];
                    $measurementDetails = [];
                    $measurementImage = [];
                    $allMeasuremetDetails = [];

                    $query = OrderItemStatus::where('item_qr', $qr)
                        ->with(['customer', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getTrailer','item.getUserpatternCutterDetail'])->first();

                    ////**************************fabric img**********//////
                    // $images = optional($query->item->getInventory)->images ?? '[]';
                    // $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    // if (json_last_error() !== JSON_ERROR_NONE) {
                    //     $imagesArray = [];
                    // }

                    // $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
                    // if (isset($allImage)) {
                    //     foreach ($allImage as $img) {
                    //         $fabricImage[] =  isset($img) ? $this->getS3urls($img) : null;
                    //     }
                    // }
                    /// ******************************** customer photo **************************************///////

                    $customeImage = optional($query->customer)->physique_image ?? '[]';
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

                    $garmentVedios = optional($query->item)->garment_video ?? '[]';
                    $GarmentvedioArray = is_string($garmentVedio) ? json_decode($garmentVedios, true) : $garmentVedios;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $GarmentvedioArray = [];
                    }

                    $garmentAllVedio = is_array($GarmentvedioArray) && !empty($GarmentvedioArray) ? $GarmentvedioArray : null;
                    if (isset($garmentAllVedio)) {
                        foreach ($garmentAllVedio as $img) {
                            $garmentVedio[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }

                    //// garment audio**************************
                    $audio = optional($query->item)->garment_audio ?? '[]';
                    $audioArray = is_string($audio) ? json_decode($audio, true) : $audio;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $audioArray = [];
                    }

                    $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                    $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                    $generalInformation = [
                        'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                        'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                        'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($query->customer)->name ?? 'N/A',
                        'customer_photo' => $customerPhoto,
                        'trailer_name' => optional($query->item->getTrailer)->name ?? 'N/A',
                        'outsidefabric' => $query->ordersdetail->order_add_from  == '1' ? false : true,
                        'delivery_date' => optional($query->ordersdetail)->delivery_date,
                        'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($query->item)->id ?? 'N/A',
                        'order_id' => optional($query->item)->order_id ?? 'N/A',
                        'order_no' => optional($query->item->getOrder)->order_no ?? 'N/A',
                        'patternCutter_name' => optional($query->item->getUserpatternCutterDetail)->name ?? 'N/A',
                        'garment_icon'     => isset($query->item->getGarments->image) ? getS3urls($query->item->getGarments->image):'N/A',
                        'item_no'        => optional($query->item)->item_no ?? 'N/A',
                    ];
                    $garmentInformation = [
                        // 'fabric_image' => $fabricImage,
                        'garment_photo' => $garmentPhoto,
                        'garment_vedio' => $garmentVedio,
                        'garment_audio' => $audioUrl,
                    
                        // 'button_no' => optional($query->item)->buttons  ?? 'N/A',
                        // 'good_quality' => $query->item->quality == '1' ? true : false

                    ];
                    if ($query->item->getGarments->body_type == 'UB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '2')->select('key', 'value')->get();
                        $body_type = 'Upper Body';
                    } elseif ($query->item->getGarments->body_type == 'LB') {
                        $details =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '3')->select('key', 'value')->get();
                        $body_type = 'Lower Body';
                    }
                    $length =  MeasurmentDetail::where('customer_id', $checkStatus->customer_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
                    if(count($details) > 0){
                        foreach ($details as $da) {
                            $upper_body[$da->key] = $da->value;
                        }
                    } else{
                        $upper_body = "";
                    }
                    $img =  Measurment::where('customer_id', $checkStatus->customer_id)->where('value', '3')->select('file')->get();
                    if (!$img->isEmpty()) {
                        foreach ($img as $image) {
                            if (isset($image->file)) {
                                $measurementImage[] =   getS3urls($image->file);
                            }
                        }
                    }
                    $audio =  Measurment::where('customer_id', $checkStatus->customer_id)->where('value', '4')->select('file')->first();
                    if (isset($audio->file)) {
                        $measurementaudio = getS3urls($audio->file);
                    } else {
                        $measurementaudio = null;
                    }
                    $allMeasuremetDetails = [
                        'body_type' => $body_type,
                        'Body_measurement' => $upper_body,
                       'lenght' => $length->value ?? 'N/A',
                        'measurement_image' => $measurementImage,
                        'measuremet_audio' => $measurementaudio
                    ];
                    $data = [
                        'order_id' => $query->order_id,
                        'item_received'  => $query->trims_status == '1' ? false : true,
                        'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                        'salseman_informaton' => $generalInformation,
                        'garment_information' => $garmentInformation,
                        'measuremet_information' => $allMeasuremetDetails,
                        'next_step' => 2


                    ];
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Data retrieved successfully",
                        $data
                    );
                } elseif($checkStatus->quality_status == '3' ){
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This item has already been assigned to to inhouse",
                    );
                }
                elseif ($checkStatus->quality_status  == '4') {
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "This Item recived from inhouse",
                    );
                } else {
                    $response =  apiResponse(
                        $this->error_code,
                        $this->error,
                        "This item may be re-assign to factory head list",

                    );
                }
            } else {
                $response =  apiResponse(
                    $this->error_code,
                    $this->error,
                    "Invaid Qr Code",

                );
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("recivedOrderListQuality FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" recivedOrderListQuality Response: " . json_encode($response));
        return $response;
    }
    public function fcAudioUpload(Request $request)
    {
        Log::channel('Quality')->info(" fcReassign Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'audio_file' => 'required'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        $decodedFile =  $request->file('audio_file');
        if ($decodedFile) {
            $mimeType = $decodedFile->getMimeType();
            $validAudioMimeTypes = ['audio/mp3', 'audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/aac', 'audio/x-hx-aac-adts'];
            if (!in_array($mimeType, $validAudioMimeTypes)) {
                return apiResponse($this->error_code, $this->error, 'Invalid audio file format. Only MP3, WAV, and OGG are allowed.');
            }
            $extension = explode('/', $mimeType)[1];
            $fileName = date('mdYHis') . uniqid() . '.' . $extension;
            $audioPath = env('QC_FILE_S3_PATH') . $fileName;
            $audioUpload = Storage::disk('s3')->put($audioPath, fopen($decodedFile, 'r+'));
        }
        if ($audioUpload) {
            $url = Storage::disk('s3')->url($audioPath); // Get the S3 URL of the uploaded file
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Audio Uploaded successfully",
                [$url]
            );
        } else {
            $response =  apiResponse(
                $this->error_code,
                $this->error,
                "Audio not uploade successfully",

            );
        }
        return $response;
    }
    public function fileDelete(Request $request)
    {
        Log::channel('Quality')->info(" fcReassign Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'url' => 'required|url',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        $url = $request->url;
        $parsedUrl = parse_url($url, PHP_URL_PATH); // Extracts only the path
        $relativePath = ltrim($parsedUrl, '/');

        // Delete the file from S3
        if (Storage::disk('s3')->exists($relativePath)) {
            Storage::disk('s3')->delete($relativePath);
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "file deleted successfully ",
            );
        } else {
            $response =  apiResponse(
                $this->error_code,
                $this->error,
                "Audio not deleted successfully",

            );
        }
        return $response;
    }
    public function uploadFcImage(Request $request)
    {
        Log::channel('Quality')->info(" uploadFcImage Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'photo' => 'file|mimes:jpg,jpeg,png|max:2048'
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        $file = $request->photo;
        $f = finfo_open();
        $mimeType = finfo_buffer($f, file_get_contents($file), FILEINFO_MIME_TYPE);
        finfo_close($f);

        $extension = explode('/', $mimeType)[1] ?? 'jpg'; // Default to jpg if no valid extension
        $fileName = date('mdYHis') . uniqid() . '.' . $extension;
        $path = env('QC_FILE_S3_PATH') . $fileName;

        $checkstore = Storage::disk('s3')->put($path, file_get_contents($file));
        if ($checkstore) {
            $url = Storage::disk('s3')->url($path); // Get the S3 URL of the uploaded file
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Image Uploaded successfully",
                [$url]
            );
        } else {
            $response =  apiResponse(
                $this->error_code,
                $this->error,
                "Image not uploade successfully",

            );
        }
        return $response;
    }
    public function fcReassign(Request $request)
    {
        Log::channel('Quality')->info(" fcReassign Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|exists:order_details,id',
            // 'audio_url' => 'required|url',
            // 'image_url' => 'required|array',
            // 'image_url.*' => 'required|url',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $audioUrl = $request->audio_url;
            $imageUrl = $request->image_url;
            if ($audioUrl) {
                $parsedUrlAudio = parse_url($audioUrl, PHP_URL_PATH); // Extracts only the path
                $relativePathAudio = ltrim($parsedUrlAudio, '/');
            } else {
                $relativePathAudio = null;
            }
            if (isset($imageUrl) && count($imageUrl) > 0) {
                $photoPaths = [];
                $photoPaths = implode(',', array_map(function ($imu) {
                    return ltrim(parse_url($imu, PHP_URL_PATH), '/');
                }, $imageUrl));
                $photoArray = explode(',', $photoPaths);
                $photoArray =  json_encode($photoArray, JSON_UNESCAPED_SLASHES);
            } else {
                $photoArray = null;
            }
            $update = OrderDetail::where('id', $request->item_id)->update([
                "qc_images" => $photoArray ?? null,
                "qc_audio" =>  $relativePathAudio ?? null,
            ]);
            if ($update) {
                $orderitemStatus = OrderItemStatus::where('item_id', $request->item_id)->where('order_id', $request->order_id)->update(['quality_status' => 5]);
                if ($orderitemStatus) {
                    #created notification and history when qc reassign item to factory head
                    $this->notificationHistoryServices->reassignToFactoryHeadByQualityCheck($request->order_id,$request->item_id);

                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Item Re-Assigned to Factory Head",

                    );
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Factory Head  successfully");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Factory Head  successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("fcReassign FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" fcReassign Response: " . json_encode($response));
        return $response;
    }
    public function inhouseAssign(Request $request)
    {
        Log::channel('Quality')->info(" inhouseAssign Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'item_id' => 'required|exists:order_details,id',
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $audioUrl = $request->audio_url;
            $imageUrl = $request->image_url;
            if ($audioUrl) {
                $parsedUrlAudio = parse_url($audioUrl, PHP_URL_PATH); // Extracts only the path
                $relativePathAudio = ltrim($parsedUrlAudio, '/');
            } else {
                $relativePathAudio = null;
            }
            if (isset($imageUrl) && count($imageUrl) > 0) {
                $photoPaths = [];
                $photoPaths = implode(',', array_map(function ($imu) {
                    return ltrim(parse_url($imu, PHP_URL_PATH), '/');
                }, $imageUrl));
                $photoArray = explode(',', $photoPaths);
                $photoArray =  json_encode($photoArray, JSON_UNESCAPED_SLASHES);
            } else {
                $photoArray = null;
            }
            $update = OrderDetail::where('id', $request->item_id)->update([
                "qc_images" => $photoArray ?? null,
                "qc_audio" =>  $relativePathAudio ?? null,
            ]);
            //  $orderUpdate = OrderDetail::where('id', $request->item_id)->where('order_id', $request->order_id)->update(['pattern_cutter_assign_to' => $request->assign_to]);
            if ($update) {
                $orderitemStatus = OrderItemStatus::where('item_id', $request->item_id)->where('order_id', $request->order_id)->update(['quality_status' => 3, 'inhouse_status' => 1,'inhouse_assign_date' => now()]);

                if ($orderitemStatus) {
                    #Create notification and history when Qc assigns item to inhouse
                    $this->notificationHistoryServices->assignToInhouse($request->order_id,$request->item_id);
                    
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Item Assigned to Inhouse",
    
                    );
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Inhouse  successfully");
                }
            }else {
                $response = apiResponse($this->error_code, $this->error, "Item not  Assigned to Inhouse  successfully");
            }
           
            
        } catch (\Exception $e) {
            Log::channel('Exception')->info("inhouseAssign FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" inhouseAssign Response: " . json_encode($response));
        return $response;
    }
    public function reassingFromQcToFactoryHead()
    {
        try {
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query with conditions
            $query = OrderItemStatus::whereIn('quality_status', [5, 6])
                ->with(['customer', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getTrailer'])->orderBy('updated_at', 'desc');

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
                        'item_received'  => $orderStatus->quality_status == 8 ? true : false,
                        'item_name'      => optional($orderStatus->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($orderStatus->item)->id ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->name ?? 'N/A',
                        'salesman_name'  => optional($orderStatus->salesman)->contact ?? 'N/A',
                        'role'  => optional($orderStatus->salesman->role)->name ?? 'N/A',
                        'customer_id'    => optional($orderStatus->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($orderStatus->customer)->name ?? 'N/A',
                        'delivery_date'  => optional($orderStatus->item)->delivery_date ?? 'N/A',
                        'trailer_name' => optional($orderStatus->item->getTrailer)->name ?? 'N/A',
                        'outsidefabric' => $orderStatus->ordersdetail->order_add_from  == '1' ? false : true,
                        'delivery_date' => optional($orderStatus->ordersdetail)->delivery_date,
                        'mf_id'          => optional($orderStatus->item)->mfid ?? 'N/A',
                        // 'embroidery'     => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                        // 'fabric_image'   => $imageUrl ?? 'N/A',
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
            Log::channel('Exception')->info("reassingFromQcToFactoryHead FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" reassingFromQcToFactoryHead Response: " . json_encode($response));
        return $response;
    }
    public function reassingfromQcToFactoryHeadReciving($qr)
    {
        try {
            $userId = $this->apiMaskedServices->userId();
            $checkStatus = OrderItemStatus::where('item_qr', $qr)->first();
            if ($checkStatus) {
                if ($checkStatus->quality_status == '5') {
                    $data = ['next_step' => 1];
                    $updateRecive = OrderItemStatus::where('item_qr', $qr)->update(['quality_status' => 6, "item_current_status" => 7]);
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
                } elseif ($checkStatus->quality_status  == '6') {
                    $customerPhoto = [];
                    $fabricImage = [];
                    $garmentPhoto = [];
                    $garmentVedio = [];

                    $query = OrderItemStatus::where('item_qr', $qr)
                        ->with(['customer', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();

                    ////**************************fabric img**********//////
                    // $images = optional($query->item->getInventory)->images ?? '[]';
                    // $imagesArray = is_string($images) ? json_decode($images, true) : $images;

                    // if (json_last_error() !== JSON_ERROR_NONE) {
                    //     $imagesArray = [];
                    // }

                    // $allImage = is_array($imagesArray) && !empty($imagesArray) ? $imagesArray : null;
                    // if (isset($allImage)) {
                    //     foreach ($allImage as $img) {
                    //         $fabricImage[] =  isset($img) ? $this->getS3urls($img) : null;
                    //     }
                    // }
                    /// ******************************** customer photo **************************************///////

                    $customeImage = optional($query->customer)->physique_image ?? '[]';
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

                    $garmentVedios = optional($query->item)->garment_video ?? '[]';
                    $GarmentvedioArray = is_string($garmentVedio) ? json_decode($garmentVedios, true) : $garmentVedios;

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $GarmentvedioArray = [];
                    }

                    $garmentAllVedio = is_array($GarmentvedioArray) && !empty($GarmentvedioArray) ? $GarmentvedioArray : null;
                    if (isset($garmentAllVedio)) {
                        foreach ($garmentAllVedio as $img) {
                            $garmentVedio[] =  isset($img) ? getS3urls($img) : null;
                        }
                    }

                    //// garment audio**************************
                    $audio = optional($query->item)->garment_audio ?? '[]';
                    $audioArray = is_string($audio) ? json_decode($audio, true) : [];

                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $audioArray = [];
                    }

                    $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
                    $audioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;
                    $generalInformation = [
                        'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                        'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                        'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                        'customer_name'  => optional($query->customer)->name ?? 'N/A',
                        'customer_photo' => $customerPhoto,
                        'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                        'item_id'        => optional($query->item)->id ?? 'N/A',
                        'order_id' => optional($query->item)->order_id ?? 'N/A',
                        'order_no' => optional($query->ordersdetail)->order_no ?? 'N/A',
                        'item_no'        => optional($query->item)->item_no ?? 'N/A',
                    ];
                    $garmentInformation = [
                        // 'fabric_image' => $fabricImage,
                        'garment_photo' => $garmentPhoto,
                        'garment_vedio' => $garmentAllVedio,
                        'garment_audio' => $audioUrl,
                        // 'button_no' => optional($query->item)->buttons  ?? 'N/A',
                        // 'good_quality' => $query->item->quality == '1' ? true : false

                    ];

                    $data = [
                        'order_id' => $query->order_id,
                        'item_received'  => $query->trims_status == '1' ? false : true,
                        'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                        'salseman_informaton' => $generalInformation,
                        'garment_information' => $garmentInformation,
                        'next_step' => 2


                    ];
                    $response =  apiResponse(
                        $this->success_code,
                        $this->success,
                        "Data retrieved successfully",
                        $data
                    );
                } else {
                    $response =  apiResponse(
                        $this->error_code,
                        $this->error,
                        "This item not in reassign order item list",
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
            Log::channel('Exception')->info("reassingfromQcToFactoryHeadReciving FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Quality')->info(" reassingfromQcToFactoryHeadReciving Response: " . json_encode($response));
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
