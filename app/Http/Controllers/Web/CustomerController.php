<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CustomerUpdateRequest;
use App\Models\Customer;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    #Bind Customer Model
    protected $customer;

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "CustomerController";

    # Bind s3
    protected $s3;

    # Bind UploadImage service
    protected $upload;

    # Bind orderDetail Model
    protected $orderDetail;

    # Bind orderDetail Model
    protected $order;

    # Bind measurementDetail Model
    protected $measurementDetails;

    # Bind measurement Model
    protected $measurement;

    public function __construct(Customer $customer,LogServices $logServices,UploadImage $upload,OrderDetail $orderDetail,MeasurmentDetail $measurementDetails,Order $order,Measurment $measurement)
    {
        $this->customer           = $customer;
        $this->logServices        = $logServices;
        $this->s3                 = Storage::disk('s3');
        $this->upload             = $upload;
        $this->orderDetail        = $orderDetail;
        $this->measurementDetails = $measurementDetails;
        $this->order              = $order;
        $this->measurement        = $measurement;
    }
    /**
     * @method helps to update customer profile(POST)
     * @param slug or requests data
     * @return message
     */
    public function updateCustomerController(CustomerUpdateRequest $request,$slug)
    {
        try{
            $getCustomer = $this->customer->firstWhere(['slug' => $slug]);
            if (!$getCustomer) {
                return redirect()->back()->with([
                    'message' => 'User not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $avtar = $getCustomer->avtar;
            if ($request->hasFile('profile')) {
                if ($avtar && $avtar != '' && $this->s3->exists($avtar)) {
                    $this->s3->delete($avtar);
                }
                $avtar = $this->upload->uploadToS3('customer/profile', $request->file('profile')) ?? '';
            }
            $data = [
                'name'     => $request->name ?? $getCustomer->name,
                'contact'  => $request->contact ?? $getCustomer->contact,
                'avtar'    => $avtar,
            ];
            $updateSuccess = $getCustomer->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Profile updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update customer order items(POST)
     * @param slug or requests data
     * @return message
     */
    public function updateCustomerOrderItems(Request $request,$slug)
    {
            $measurementDetails = [];
            $totalStichingPrice = 0;
            $totalAmount        = 0;
            $order = $this->order->firstWhere(['id' => $request->order_id]);
            $upperBodyMeasurementDetails = $this->measurementDetails->where(['order_id' => $request->order_id, 'measurement_type' => 2])->pluck('value', 'key')->toArray();
            $lowerBodyMeasurementDetails = $this->measurementDetails->where(['order_id' => $request->order_id, 'measurement_type' => 3])->pluck('value', 'key')->toArray();

            // Upper body data
            $upperBodyData = [
                'BL'     => $request->BL ?? 0,
                'SL'     => $request->SL ?? 0,
                'S.SL'   => $request->S_SL ?? 0,
                'SH'     => $request->SH ?? 0,
                'N'      => $request->N ?? 0,
                'C'      => $request->C ?? 0,
                'LC'     => $request->LC ?? 0,
                'W'      => $request->W ?? 0,
                'H'      => $request->H ?? 0,
                'AC'     => $request->AC ?? 0,
                'B'      => $request->B ?? 0,
                'BC'     => $request->BC ?? 0,
                'RB'     => $request->RB ?? 0,
                'SB'     => $request->SB ?? 0,
                'RS'     => $request->RS ?? 0,
                'LS'     => $request->LS ?? 0,
                'E'      => $request->E ?? 0
            ];

            // dd($upperBodyData);
            // Lower body data
            $lowerBodyData = [
                'L'      => $request->lower_body_L ?? 0,
                'IL'     => $request->lower_body_IL ?? 0,
                'W'      => $request->lower_body_W ?? 0,
                'H'      => $request->lower_body_H ?? 0,
                'C'      => $request->lower_body_C ?? 0,
                'B'      => $request->lower_body_B ?? 0,
                'S'      => $request->lower_body_S ?? 0,
                'TH'     => $request->lower_body_TH ?? 0,
                'K'      => $request->lower_body_K ?? 0,
            ];

            // Update measurement details
            foreach ($upperBodyMeasurementDetails as $key => $value) {
                if (array_key_exists($key, $upperBodyData)) {
                    $upperBodyMeasurementDetails[$key] = $upperBodyData[$key];
                }
            }

            foreach ($lowerBodyMeasurementDetails as $key => $value) {
                if (array_key_exists($key, $lowerBodyData)) {
                    $lowerBodyMeasurementDetails[$key] = $lowerBodyData[$key];
                }
            }
            $updateSuccess = false;
            try {
                // Updating the measurement details in the database
                foreach ($upperBodyMeasurementDetails as $key => $value) {
                    $this->measurementDetails->where(['order_id' => $request->order_id, 'measurement_type' => 2, 'key' => $key])
                        ->update(['value' => $value]);
                }
                
                // Update lower body measurement details
                foreach ($lowerBodyMeasurementDetails as $key => $value) {
                    $this->measurementDetails->where(['order_id' => $request->order_id, 'measurement_type' => 3, 'key' => $key])
                        ->update(['value' => $value]);
                }

                // Update order items
                if (isset($request->orderItems) && sizeof($request->orderItems) > 0) {
                    foreach ($request->orderItems as $item) {
                        $orderItems = $this->orderDetail->firstWhere('slug', $item['slug']); 

                        $measurementDetails = [
                            'id'     => $item['measurement_detail_id'],
                            'length' => $item['length_value'] ?? 0,
                        ];

                        $measureLength = $this->measurementDetails->firstWhere(['id' => $measurementDetails['id']]);
                        $mData = [
                            'value' => $measurementDetails['length'],
                        ];

                        // Prepare order item data
                        $data = [
                            'delivery_date'     => $item['delivery_date'] ?? $orderItems->delivery_date,
                            'stitching_amount'  => $item['stitching_amount'] ?? $orderItems->stitching_amount,
                            'embroidery_amount' => $item['embroidery_amount'] ?? $orderItems->embroidery_amount,
                            'qty'               => $item['qty'] ?? $orderItems->qty,
                            'buttons'           => $item['buttons'] ?? $orderItems->buttons,
                            'quality'           => isset($item['good_quality']) ? 1 : 0,
                            'extra_amount'      => $item['extra_amount'] ?? $orderItems->orderItems,
                            'total_amount'      => ($item['embroidery_amount'] + $item['stitching_amount'] + $item['extra_amount'] + $orderItems->fabric_amount) * $item['qty'],
                        ];

                        // Update total stitching price and amount
                        $totalStichingPrice += $item['stitching_amount'];
                        $orderItems->update($data);
                        if(isset($measureLength))
                        {
                            $measureLength->update($mData);
                        }
                        // Calculate total amount for this order item
                        $totalAmount += $orderItems->total_amount;
                    }
                }

                // Update the main order table
                $oData = [
                    'delivery_date' => isset($request->deliveryDate) ? $request->deliveryDate : $order->delivery_date,
                    'total_payment' => $totalAmount ?? $order->total_payment,
                ];
                $order->update($oData);

                $updateSuccess = true;
            } catch (\Throwable $e) {
                    $updateSuccess = false;
                    $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                    $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }

            $notification = [
                'message'    => $updateSuccess ? 'Order updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error',
            ];

            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
    }
}
