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

class trailerController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices)
    {
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    public function trailerData($qr)
    {
        try {
            $customerPhoto = [];
            $fabricImage = [];
            $garmentPhoto = [];
            $garmentVedios = [];
            $measurementDetails = [];
            $measurementImage = [];
            $allMeasuremetDetails = [];


            $query = OrderItemStatus::where('item_qr', $qr)
                ->with(['customer', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments'])->first();

            //**************************fabric img**********//////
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
                // 'customer_photo' => $customerPhoto,
                'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                'item_id'        => optional($query->item)->id ?? 'N/A',
                'order_id' => optional($query->item)->order_id ?? 'N/A',
                'order_no' => optional($query->item->getOrder)->order_no ?? 'N/A',
                'item_no'        => optional($query->item)->item_no ?? 'N/A',
            ];
            $garmentInformation = [
                'fabric_image' => $fabricImage,
                'garment_photo' => $garmentPhoto,
                'garment_vedio' => $garmentVedios,
                'garment_audio' => $audioUrl,
                // 'button_no' => optional($query->item)->buttons  ?? 'N/A',
                // 'good_quality' => $query->item->quality == '1' ? true : false

            ];
            if ($query->item->getGarments->body_type == 'UB') {
                $details =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '2')->select('key', 'value')->get();
                $body_type = 'Upper Body';
            } elseif ($query->item->getGarments->body_type == 'LB') {
                $details =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '3')->select('key', 'value')->get();
                $body_type = 'Lower Body';
            }
            $length =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
            foreach ($details as $da) {
                $measurementDetails[$da->key] = $da->value;
            }
            $img =  Measurment::where('customer_id', $query->customer_id)->where('value', '3')->select('file')->get();
            foreach ($img as $image) {
                if (isset($image->file)) {
                    $measurementImage[] =  getS3urls($image->file);
                }
            }
            $audio =  Measurment::where('customer_id', $query->customer_id)->where('value', '4')->select('file')->first();
            if (isset($audio->file)) {
                $measurementaudio = getS3urls($audio->file);
            } else {
                $measurementaudio = null;
            }
            $allMeasuremetDetails = [
                'body_type' => $body_type,
                'Body_measurement' => $measurementDetails,
                'length' => $length->value ?? 'N/A',
                'measurement_image' => $measurementImage,
                'measuremet_audio' => $measurementaudio
            ];
            $data = [
                'order_id' => $query->order_id,
                'item_received'  => $query->trims_status == '1' ? false : true,
                'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                'salseman_informaton' => $generalInformation,
                'garment_information' => $garmentInformation,
                'measurement_information' => $allMeasuremetDetails,


            ];
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Data retrieved successfully",
                $data
            );
        } catch (\Exception $e) {
            Log::channel('Exception')->info("trailerData FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Trims')->info(" trailerData Response: " . json_encode($response));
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
    public function allInformationForPapaji($qr)
    {
        try {
            $customerPhoto = [];
            $fabricImage = [];
            $garmentPhoto = [];
            $garmentVedios = [];
            $measurementDetails = [];
            $measurementImage = [];
            $allMeasuremetDetails = [];
            $trailPhoto = [];


            $query = OrderItemStatus::where('item_qr', $qr)
                ->with(['customer.getmeasurementManDetails', 'item.getOrder', 'salesman.role', 'item.getInventory', 'item.getGarments', 'item.getUserpatternCutterDetail', 'item.getTrailer', 'item.getAltrationAssignTo'])->first();

            //**************************fabric img**********//////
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
            $audioArray = is_string($audio) ? json_decode($audio, true) : $audio;

            if (json_last_error() !== JSON_ERROR_NONE) {
                $audioArray = [];
            }

            $firstAudio = is_array($audioArray) && !empty($audioArray) ? $audioArray[0] : null;
            $garmentaudioUrl = isset($firstAudio) ? getS3urls($firstAudio) : null;

            ////////// trail photo //////////////////////////////////
            $trailImages = optional($query->item)->alteration_images ?? '[]';
            $GarmentImagesArray = is_string($trailImages) ? json_decode($trailImages, true) : $trailImages;

            if (json_last_error() !== JSON_ERROR_NONE) {
                $GarmentImagesArray = [];
            }

            $garmentAllImage = is_array($GarmentImagesArray) && !empty($GarmentImagesArray) ? $GarmentImagesArray : null;
            if (isset($garmentAllImage)) {
                foreach ($garmentAllImage as $img) {
                    $trailPhoto[] =  isset($img) ? getS3urls($img) : null;
                }
            }


            //// trail audio**************************
            $audio = optional($query->item)->alteration_audio ?? null;
            if (isset($audio)) {
                $audio = trim($audio, '"');
                $audioUrl = isset($audio) ? getS3urls($audio) : null;
            } else {
                $audioUrl = null;
            }

            // all measurement information ?????????????????????????
            if ($query->item->getGarments->body_type == 'UB') {
                $details =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '2')->select('key', 'value')->get();
                $body_type = 'Upper Body';
            } elseif ($query->item->getGarments->body_type == 'LB') {
                $details =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '3')->select('key', 'value')->get();
                $body_type = 'Lower Body';
            }
            $length =  MeasurmentDetail::where('customer_id', $query->customer_id)->where('measurement_type', '1')->where('key', $query->item->getGarments->name)->select('key', 'value')->first();
            foreach ($details as $da) {
                $measurementDetails[$da->key] = $da->value;
            }
            $img =  Measurment::where('customer_id', $query->customer_id)->where('value', '3')->select('file')->get();
            foreach ($img as $image) {
                if (isset($image->file)) {
                    $measurementImage[] =  getS3urls($image->file);
                }
            }
            $audio =  Measurment::where('customer_id', $query->customer_id)->where('value', '4')->select('file')->first();
            if (isset($audio->file)) {
                $measurementaudio = getS3urls($audio->file);
            } else {
                $measurementaudio = null;
            }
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
            $itemInformation = [
                'button_no' => optional($query->item)->buttons  ?? 'N/A',
                'good_quality' => $query->item->good_quality  == '1' ? true : false,
                'kachha_try' => $query->item->kacha_quality == '1' ? true : false,
                'item_name'      => optional($query->item->getGarments)->name ?? 'N/A',
                'garment_icon'      => isset($query->item->getGarments->image) ? getS3urls($query->item->getGarments->image) :"N/A",
                'item_id'        => optional($query->item)->id ?? 'N/A',
                'order_id' => optional($query->item)->order_id ?? 'N/A',
                'order_no' => optional($query->item->getOrder)->order_no ?? 'N/A',
                'item_no'        => optional($query->item)->item_no ?? 'N/A',
                'delivery_date'        => optional($query->item)->delivery_date  ?? 'N/A',
                'order_date'        => optional($query->item)->created_at ?? 'N/A',
                'mf_id'          => optional($query->item)->mfid ?? 'N/A',
                'artical_amount' => optional($query->item)->total_amount ?? 'N/A',
                'emboidory' => ($query->item->embroidery_amount == 0) ?  false : true,
                'emboidory_amount' => optional($query->item)->embroidery_amount ?? 'N/A',
                'extra_amount' => optional($query->item)->extra_amount ?? 'N/A',
                'stiching_amount' => optional($query->item)->stitching_amount ?? 'N/A',
                'fabric_amount' => optional($query->item)->fabric_amount ?? 'N/A',
                'current_status' => $statusLabels[$query->item_current_status] ?? 'Unknown Status',

            ];
            $customerInformation = [

                'customer_id'    => optional($query->customer)->customer_id ?? 'N/A',
                'customer_name'  => optional($query->customer)->name ?? 'N/A',
                'customer_city'  => optional($query->customer)->city ?? 'N/A',
                'customer_mob'  => optional($query->customer)->contact ?? 'N/A',
                'customer_photo' => $customerPhoto,


            ];
            $assignedPersonName = [
                'salesman_name'  => optional($query->salesman)->name ?? 'N/A',
                'salesman_number'  => optional($query->salesman)->contact ?? 'N/A',
                'measurement_name'  => optional($query->customer->getmeasurementManDetails)->name ?? 'N/A',
                'pattern_cutter_name'  => optional($query->item->getUserpatternCutterDetail)->name ?? 'N/A',
                'tailor_name'  => optional($query->item->getTrailer)->name ?? 'N/A',
                'alterman_name'  => optional($query->item->getAltrationAssignTo)->name ?? 'N/A',
            ];
            $garmentInformation = [
                'fabric_image' => $fabricImage,
                'garment_photo' => $garmentPhoto,
                'garment_vedio' => $garmentVedios,
                'garment_audio' =>  $garmentaudioUrl,

            ];

            $alterationInformation = [
                'audio' => $audioUrl,
                'photo' => $trailPhoto
            ];

            $allMeasuremetDetails = [
                'body_type' => $body_type,
                'Body_measurement' => $measurementDetails,
                'length' => $length->value ?? 'N/A',
                'measurement_image' => $measurementImage,
                'measuremet_audio' => $measurementaudio
            ];
            $data = [
                'item_information'=>$itemInformation,
                'customer_informaton' => $customerInformation,
                'assigned_persons' => $assignedPersonName,
                'garment_information' => $garmentInformation,
                'alteration_information' => $alterationInformation,
                'measurement_information' => $allMeasuremetDetails,
            ];
            $response =  apiResponse(
                $this->success_code,
                $this->success,
                "Data retrieved successfully",
                $data
            );
        } catch (\Exception $e) {
            Log::channel('Exception')->info("allInformationForPapaji FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Trims')->info(" allInformationForPapaji Response: " . json_encode($response));
        return $response;
    }
}
