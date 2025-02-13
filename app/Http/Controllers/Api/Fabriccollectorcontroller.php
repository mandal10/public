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
use App\Models\Orderitemstatus;

class Fabriccollectorcontroller extends Controller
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
        $userId = $this->apiMaskedServices->userId();
    
        $fabricCollecterRequestData = Orderitemstatus::where('fabric_collector_status', '1')
            ->with(['customer', 'salesman', 'item']) // Ensure these relationships exist
            ->get()
            ->map(function ($orderStatus) {
                return [
                    'item_name'     => optional($orderStatus->item)->item_name ?? 'N/A', 
                    'salesman_name' => optional($orderStatus->salesman)->name ?? 'N/A', 
                    'customer_id'   => optional($orderStatus->customer)->customer_id ?? 'N/A', 
                    'customer_name' => optional($orderStatus->customer)->name ?? 'N/A', 
                    'delivery_date' => optional($orderStatus->item)->delivery_date ?? 'N/A',
                    'mf_id'         => optional($orderStatus->item)->mfid ?? 'N/A',
                    'embroidery'    => !empty($orderStatus->item) && $orderStatus->item->embroidery_amount != 0,
                ];
            });
    
            return apiResponse(
                $this->success_code, 
                $this->success, 
                $fabricCollecterRequestData->isNotEmpty() ? "Data retrieved successfully" : "No data found", 
                $fabricCollecterRequestData->values()->toArray() // Ensure it's an array, not a collection
            );
    

    }
    public function recivedOrderList($qr){
        $userId = $this->apiMaskedServices->userId();
       $updateRecive = Orderitemstatus::where('item_qr',$qr)->update(['fabric_collector_status'=> 2]);
        $data = Orderitemstatus::where('fabric_collector_status', '2')
    ->with(['customer', 'salesman', 'item']) // Ensure these are correct relationships
    ->get() // Fetch the results first
    ->map(function ($orderStatus) {
        return [
            'item_name'      => $orderStatus->item->item_name ?? 'N/A', 
            'salesman_name'  => $orderStatus->salesman->name ?? 'N/A', 
            'customer_id'    => $orderStatus->customer->customer_id ?? 'N/A', 
            'customer_name'  => $orderStatus->customer->name ?? 'N/A', 
            'delivery_date'  => $orderStatus->item->delivery_date ?? 'N/A',
            'mf_id'  => $orderStatus->item->mfid  ?? 'N/A',
            'embroidery'     => ($orderStatus->item->embroidery_amount != 0) ? true : false,
        ];
    });

    return apiResponse(
        $this->success_code, 
        $this->success, 
        $data->isNotEmpty() ? "Data retrieved successfully" : "No data found", 
        $data->values()->toArray() // Ensure it's an array, not a collection
    );
    }
}
