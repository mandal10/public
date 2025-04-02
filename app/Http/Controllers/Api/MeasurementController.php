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
use App\Models\OrderDetail;
use App\Http\Controllers\Api\OrderController;
use App\Models\OrderItemStatus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Models\Garments;
use App\Models\Payment;


class MeasurementController extends Controller
{
    use StatusTrait;
    protected $logServices;
    protected $apiMaskedServices;

    public function __construct(LogServices $logServices, ApiMaskedServices $apiMaskedServices)
    {
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }


    public function mesurementCustomerList()
    {
        try {

            $userId = $this->apiMaskedServices->userId();
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);

            // Build query
            $query = Customer::where('measurment_status', '0')
                ->where('measurment_assign_to', $userId)
                ->with('getsalesManDetails')
                ->orderByDesc('updated_at');
            if ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }

            // Get paginated results
            $ordersPaginated = $query->paginate($pageLength, ['*'], 'page', $page);
            $orderCount = $ordersPaginated->total();

            $customerOrders = $ordersPaginated->map(function ($order) {
                return [
                    'customer_id_primarykey' => optional($order)->id,
                    'customer_id' => optional($order)->customer_id,
                    'customer_name' => optional($order)->name,
                    'customer_mob' => optional($order)->contact,
                    'profile_picture' => $this->getS3urls(optional($order)->avtar),
                    'date_time' => $order->updated_at,
                    // 'order_id' => $order->id,
                    'salesman_name' => optional($order->getsalesManDetails)->name,
                ];
            });

            if ($customerOrders->isNotEmpty()) {
                $responseData = [
                    'customerData' => $customerOrders->values()->toArray(),
                    'total_order_count' => $orderCount,
                    'user_id' => $userId,
                    'current_page' => $ordersPaginated->currentPage(),
                    'total_pages' => $ordersPaginated->lastPage(),
                    'per_page' => $ordersPaginated->perPage(),
                ];

                $response = apiResponse($this->success_code, $this->success, "Data retrieved successfully", $responseData);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No orders found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->error("MeasurementCustomerList FUNCTION EXCEPTION: " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Something went wrong", []);
        }

        Log::channel('Measurement')->info("MeasurementCustomerList Response: " . json_encode($response));
        return $response;
    }
    public function customerPicture(Request $request)
    {
        Log::channel('Measurement')->info(" customerPicture REQUEST: " . json_encode($request->all()));

        $validator = Validator::make($request->all(), [
            'custumer_id' => 'required|integer|exists:customers,id,status,1',  // Validate customer_id exists and has active status (status = 1)
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $custId = $request->custumer_id;
            if ($request->order_id) {
                $orderId = $request->order_id;
                $orderData =  Order::where('order_no', $orderId)->where('order_add_from', '2')->with('salesman')->first();
                if ($orderData) {
                    $orData = [
                        "date_time" => $orderData->created_at,
                        "order_no" => $orderId,
                        "selsman_name" => $orderData->salesman->name,
                        "delivery_date" => $orderData->delivery_date,
                        "total_item" => $orderData->total_item,
                        "order_id"   => $orderData->id
                    ];
                } else {
                    $orData = [];
                }
            } 
            else {
                $orderId = $request->order_id;
                $orderData = Order::where('customer_id', $custId)->where('order_add_from', '2')
                                  ->with('salesman')
                                  ->orderByDesc('id')
                                  ->get();
            
                $orData = []; // Ensure array is initialized
            
                if ($orderData->isNotEmpty()) { // Check if the result is not empty
                    foreach ($orderData as $orderDatas) { // Add curly braces here
                        $totalPaid = Payment::where('order_id', $orderDatas->id)->sum('paid_amount');
            
                        $orData[] = [
                            "date_time"     => $orderDatas->created_at,
                            "order_no"      => $orderDatas->order_no,
                            "selsman_name"  => $orderDatas->salesman->name ?? 'N/A', // Prevent error if no salesman
                            "delivery_date" => $orderDatas->delivery_date,
                            "total_item"    => $orderDatas->total_item,
                            "order_id"      => $orderDatas->id,
                            "total_amount"  => $orderDatas->total_payment, // Fixed incorrect value (was $orderDatas->id)
                            "paid_amount"   => $totalPaid
                        ];
                    }
                } else {
                    $orData = [];
                }
            }
            
            $custPicture = Customer::where('id', $custId)
                ->where('status', '1') // Ensure the customer is active
                ->first();

            // Check if the customer has a physique image
            if ($custPicture) {

                $physiqueImage = $custPicture->physique_image;

                if (!empty($physiqueImage)) {
                    // Decode JSON string into an array
                    $imageArray = json_decode($physiqueImage, true);

                    // Ensure decoding was successful and $imageArray is an array
                    if (is_array($imageArray)) {
                        // Remove empty values
                        $imageArray = array_filter($imageArray, function ($imagePath) {
                            return !empty($imagePath);
                        });

                        // Reindex array (optional)
                        $imageArray = array_values($imageArray);

                        // Generate S3 URLs for each image
                        $imageUrls = array_map(function ($imagePath) {
                            return $this->getS3urls($imagePath);
                        }, $imageArray);

                        // Debugging output
                    } else {
                        $imageUrls = [];
                    }
                } else {
                    $imageUrls = [];
                }

                // Convert JSON string to an array


                $responseData = [
                    'physique_image' => $imageUrls,
                    'customer_id_primarykey' => $custPicture->id,
                    'customer_id' => $custPicture->customer_id,
                    'customer_mob' => $custPicture->contact,
                    'customer_name' => $custPicture->name,
                    'profile_picture' => $this->getS3urls($custPicture->avtar),
                    'order' => $orData
                ];
                $response = apiResponse($this->success_code, $this->success, "Get data successfully", $responseData);
            } else {
                $responseData = [];
                $response = apiResponse($this->success_code, $this->success, "No Image found", $responseData);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("customerPicture FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" customerPicture Response: " . json_encode($response));
        return $response;
    }
    public function lengthMesurement(Request $request)
    {
        Log::channel('Measurement')->info(" lengthMesurement REQUEST: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'user_id' => 'required|exists:users,id',
            // 'order_id' => 'required|exists:orders,id', 
            'item_lenght' => 'required|array',
            'item_lenght.*' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return apiResponse($this->error_code, $this->error, $firstError);
        }
        try {
            $data = [
                "customer_id" => $request->customer_id,
                "user_id" => $request->user_id,
                // "order_id" => $request->order_id,
                "measurment_type" => "1",
            ];

            // Update or create measurement record
            $measurement = Measurment::updateOrCreate(
                ['customer_id' => $request->customer_id, 'measurment_type' => '1'], // search criteria
                $data
            );

            if ($measurement->wasRecentlyCreated) {
                $measurement->added_by = $request->user_id;
            } else {
                $measurement->updated_by = $request->user_id;
            }
            $measurement->save();

            $id = $measurement->id;

            if (isset($id)) {
                foreach ($request->item_lenght as $key => $value) {
                    $itemDetailData = [
                        "customer_id" => $request->customer_id,
                        "measurement_type" => "1",
                        // "order_id" => $request->order_id,
                        "customer_id" => $request->customer_id,
                        "measurment_id" => $id,
                        "key" => $key,
                        "value" => $value,
                    ];

                    // Update or create measurement detail record
                    $itemDetail = MeasurmentDetail::updateOrCreate(
                        ['measurment_id' => $id, 'customer_id' => $request->customer_id, 'key' => $key], // search criteria
                        $itemDetailData
                    );
                    if ($itemDetail->wasRecentlyCreated) {
                        $itemDetail->added_by = $request->user_id;
                    } else {
                        $itemDetail->updated_by = $request->user_id;
                    }

                    $save =  $itemDetail->save();
                }
                if ($save) {
                    $resData = [
                        "customer_id" => $request->customer_id,
                        "user_id" => $request->user_id,
                        // "order_id" => $request->order_id,
                        "items_length" => $request->item_lenght
                    ];
                    $response = apiResponse($this->success_code, $this->success, "Data saved or updated successfully", $resData);
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Data not saved successfully");
                }
            } else {
                // Return error response if something goes wrong
                $response = apiResponse($this->error_code, $this->error, "Data not saved successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("lengthMesurement FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" lengthMesurement Response: " . json_encode($response));
        return $response;
    }


    public function uperbodyMesurement(Request $request)
    {
        Log::channel('Measurement')->info(" uperbodyMesurement REQUEST: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',
            // 'order_id' => 'required|integer|exists:orders,id', 
            'user_id' => 'required|integer|exists:users,id',
            'body_details' => 'required|array',
            'body_details.*' => 'required|numeric',
        ]);

        // If validation fails, return the first error message
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();  // Get the first error message
            return apiResponse($this->error_code, $this->error, $firstError);
        }
        try {
            // Prepare measurement data
            $data = [
                "customer_id" => $request->customer_id,
                // "order_id" => $request->order_id,
                "user_id" => $request->user_id,
                "measurment_type" => "2", // Adjusting the measurement type
            ];

            // Use updateOrCreate for the Measurment model to either create or update
            $measurement = Measurment::updateOrCreate(
                ['customer_id' => $request->customer_id,  'measurment_type' => '2'],
                $data // data to update or insert
            );

            $id = $measurement->id;

            // Check if the measurement was created or updated
            if ($measurement->wasRecentlyCreated) {
                // If newly created, set created_by
                $measurement->added_by = $request->user_id;
            } else {
                // If updated, set updated_by
                $measurement->updated_by = $request->user_id;
            }
            $measurement->save(); // Save changes to the measurement

            if ($id) {
                foreach ($request->body_details as $key => $value) {
                    $itemDetailData = [
                        "customer_id" => $request->customer_id,
                        "measurement_type" => "2",
                        // "order_id" => $request->order_id,
                        "measurment_id" => $id,
                        "key" => $key,
                        "value" => $value,
                    ];

                    // Use updateOrCreate for MeasurmentDetail to either create or update
                    $itemDetail = MeasurmentDetail::updateOrCreate(
                        ['measurment_id' => $id, 'customer_id' => $request->customer_id, 'key' => $key], // search criteria
                        $itemDetailData // data to update or insert
                    );

                    // Check if the detail was created or updated and set the respective fields
                    if ($itemDetail->wasRecentlyCreated) {
                        $itemDetail->added_by = $request->user_id;
                    } else {
                        $itemDetail->updated_by = $request->user_id;
                    }

                    $itemDetail->save();
                }

                // Return success response with measurement data
                $response =  apiResponse($this->success_code, $this->success, "Data saved or updated successfully", $request->body_details);
            } else {
                // Return error response if something goes wrong
                $response = apiResponse($this->error_code, $this->error, "Data not saved successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("uperbodyMesurement FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" uperbodyMesurement Response: " . json_encode($response));
        return $response;
    }
    public function lowerBodyMesurement(Request $request)
    {
        Log::channel('Measurement')->info(" lowerBodyMesurement REQUEST: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            // 'order_id' => 'required|exists:orders,id',  
            'user_id' => 'required|exists:users,id',  
            'body_details' => 'required|array',  
            'body_details.*' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();  
            return apiResponse($this->error_code, $this->error, $firstError);  
        }
        try {
            $data = [
                "customer_id" => $request->customer_id,
                // "order_id" => $request->order_id,
                "user_id" => $request->user_id,
                "measurement_type" => "3", 
            ];
            dd($data);
            $measurement = Measurment::updateOrCreate(
                ['customer_id' => $request->customer_id, 'measurment_type' => '3'], // search criteria
                $data // data to update or insert
            );

            $id = $measurement->id;

            // Check if the measurement was created or updated
            if ($measurement->wasRecentlyCreated) {
                // If newly created, set created_by
                $measurement->added_by = $request->user_id;
            } else {
                // If updated, set updated_by
                $measurement->updated_by = $request->user_id;
            }
            $measurement->save(); // Save changes to the measurement

            if ($id) {
                // Loop through body_details to update or create MeasurmentDetail
                foreach ($request->body_details as $key => $value) {
                    $itemDetailData = [
                        "customer_id" => $request->customer_id,
                        "measurment_id" => $id,
                        "key" => $key,
                        "value" => $value,
                        "measurment_type" => "3",
                        // "order_id" => $request->order_id,
                    ];

                    // Use updateOrCreate for MeasurmentDetail to either create or update
                    $itemDetail = MeasurmentDetail::updateOrCreate(
                        ['measurment_id' => $id, 'customer_id' => $request->customer_id, 'key' => $key], // search criteria
                        $itemDetailData // data to update or insert
                    );

                    if ($itemDetail->wasRecentlyCreated) {
                        $itemDetail->added_by = $request->user_id;
                    } else {
                        $itemDetail->updated_by = $request->user_id;
                    }

                    $itemDetail->save();
                }

                // Return success response
                $response =  apiResponse($this->success_code, $this->success, "Data saved or updated successfully", $request->body_details);
            } else {
                // Return error response if something goes wrong
                $response =  apiResponse($this->error_code, $this->error, "Data not saved successfully");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("lowerBodyMesurement FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" lowerBodyMesurement response: " . json_encode($response));
        return $response;
    }

    public function addBodyTypeSolderType(Request $request)
    {
        Log::channel('Measurement')->info("addBodyTypeSolderType REQUEST: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',  // customer_id must exist in the customers table
            'user_id' => 'required|exists:users,id',  // user_id must exist in the users table
            //  'order_id' => 'required|exists:orders,id',  // order_id must exist in the orders table
            'body_type' => 'required',  // body_type must be a valid URL
            'solder_type' => 'required',  // solder_type must be a valid URL
        ]);

        // If validation fails, return the first error message
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();  // Get the first error message
            return apiResponse($this->error_code, $this->error, $firstError);  // Return the error message
        }
        try {
            // Data preparation for both entries
            $data = [
                [
                    "customer_id" => $request->customer_id,
                    "user_id" => $request->user_id,
                    "value" => "1",
                    //  "order_id" => $request->order_id,
                    "file" => $request->body_type
                ],
                [
                    "customer_id" => $request->customer_id,
                    "user_id" => $request->user_id,
                    "value" => "2",
                    //  "order_id" => $request->order_id,
                    "file" => $request->solder_type
                ]
            ];

            $results = [];
            $allSaved = true;  // Flag to check if both data are saved successfully
            // Process each entry
            foreach ($data as $index => $item) {
                try {
                    // Use updateOrCreate for the Measurment model to either create or update the measurement entry
                    $measurement = Measurment::updateOrCreate(
                        ['customer_id' => $request->customer_id, 'value' => $item['value']], // Search criteria (customer_id, value)
                        $item // Data to insert or update
                    );
                    // Check if the measurement was created or updated
                    if ($measurement->wasRecentlyCreated) {
                        // If newly created, set created_by
                        $measurement->added_by = $request->user_id;
                    } else {
                        // If updated, check if files field has changed
                        if ($measurement->file != $item['file']) {
                            $measurement->file = $item['file']; // Update the files if different
                        }
                        $measurement->updated_by = $request->user_id;
                    }
                    $measurement->save(); // Save the measurement entry

                    // If no error, add success result
                    $results[] = [
                        'index' => $index,
                        'status' => 'success',
                        'message' => 'Data saved or updated successfully',
                        $request->solder_type
                    ];
                } catch (\Exception $e) {
                    // If any exception occurs, mark it as failure
                    $results[] = [
                        'index' => $index,
                        'status' => 'failure',
                        'message' => 'Data not saved: ' . $e->getMessage()
                    ];
                    $allSaved = false;  // If any data fails to save, set the flag to false
                }
            }

            // Based on whether all data was saved successfully, return the response
            if ($allSaved) {
                $response = apiResponse($this->success_code, $this->success, "All data saved successfully", $data);
            } else {
                $response = apiResponse($this->error_code, $this->error, "Some data not saved successfully", $results);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("addBodyTypeSolderType FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" addBodyTypeSolderType Response: " . json_encode($request->all()));
        return $response;
    }
    public function addImage(Request $request)
    {
        Log::channel('Measurement')->info(" addImage Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'user_id' => 'required|exists:users,id',
            // 'order_id' => 'required|exists:orders,id',
            'file' => 'required|string',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            // Get the base64 encoded file data
            $file = $request->file;
            $decodedFile = base64_decode($file);

            // Check if the file is properly decoded
            if (!$decodedFile) {
                return apiResponse($this->error_code, $this->error, 'Invalid file data');
            }

            // Get MIME type of the file
            $f = finfo_open();
            $mimeType = finfo_buffer($f, $decodedFile, FILEINFO_MIME_TYPE);
            finfo_close($f);

            // Validate MIME type
            if (!in_array($mimeType, ['image/jpeg', 'image/png', 'application/pdf'])) {
                $response =  apiResponse($this->error_code, $this->error, 'Invalid file type. Only JPEG, PNG, or PDF are allowed.');
            }

            // Get the file extension based on MIME type
            $extension = explode('/', $mimeType)[1];

            // Generate a unique file name
            $fileName = date('mdYHis') . uniqid() . '.' . $extension;
            $path = env('MEASUREMENT_IMAGE_S3_PATH') . $fileName;

            // Upload the file to S3
            $storage_User_profile = Storage::disk('s3')->put($path,  $decodedFile);

            // Check if the file was uploaded successfully
            if ($storage_User_profile) {
                // Prepare data for measurement record
                $data = [
                    "customer_id" => $request->customer_id,
                    "user_id" => $request->user_id,
                    "added_by" => $request->user_id,
                    // "order_id" => $request->order_id,
                    "value" => "3",
                    "file" => $path
                ];

                // Insert data into the Measurment model
                $insertMeasurement = Measurment::create($data);

                // Check if the insertion was successful
                if ($insertMeasurement) {
                    $url = $this->getS3urls($path);
                    $data = [
                        'image_id' => $insertMeasurement->id,
                        "img_url" => $url
                    ];
                    $response =  apiResponse($this->success_code, $this->success, "Data saved successfully", $data);
                } else {
                    $response =  apiResponse($this->error_code, $this->error, "Data not saved successfully");
                }
            } else {
                $response =  apiResponse($this->error_code, $this->error, "File upload failed");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("addImage FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" addImage Response: " . json_encode($response));
        return $response;
    }
    public function deleteMeasurementImg(Request $request)
    {
        Log::channel('Measurement')->info(" deleteMeasurementImg Request : " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',  // Validate customer_id exists in the 'customers' table
            'user_id' => 'required|integer|exists:users,id',           // Validate user_id exists in the 'users' table
            'image_id' => 'required|integer|exists:measurments,id',    // Validate image_id exists in the 'measurments' table
            // 'order_id' => 'required|integer|exists:orders,id',         // Validate order_id exists in the 'orders' table
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            // Extract customer_id, image_id, and order_id from the request
            $custId = $request->customer_id;
            $userId = $request->user_id;
            $imgId = $request->image_id;
            $order_id = $request->order_id;

            // Retrieve the measurement record based on customer_id, image_id, and order_id
            $imageData = Measurment::where('customer_id', $custId)
                ->where('id', $imgId)
                // ->where('order_id', $order_id)
                ->first();

            // Check if the imageData exists
            if (!$imageData) {
                return apiResponse($this->error_code, $this->error, "No image data found for the provided image ID and customer/order ID.");
            }

            // Validate if the image has a file path and if it exists on S3
            if ($imageData->file && Storage::disk('s3')->exists($imageData->file)) {
                // Attempt to delete the file from S3
                $delete = Storage::disk('s3')->delete($imageData->file);
                if ($delete) {
                    // Delete the measurement record from the database
                    $imageData->delete();
                    // Return success response
                    $response = apiResponse($this->success_code, $this->success, "Image deleted successfully");
                } else {
                    // If file deletion fails
                    $response = apiResponse($this->error_code, $this->error, "Image not deleted successfully");
                }
            } else {
                // If the image does not exist on S3 or the file path is missing
                $response = apiResponse($this->error_code, $this->error, "Image file does not exist on S3 or invalid image ID.");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deleteMeasurementImg FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" deleteMeasurementImg Response: " . json_encode($response));
        return $response;
    }
    public function saveAudioNotes(Request $request)
    {
        Log::channel('Measurement')->info(" saveAudioNotes Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',  // Ensure customer exists in the database
            'user_id' => 'required|integer|exists:users,id', // Ensure user exists in the database
            // 'order_id' => 'required|integer|exists:orders,id', // Ensure order exists in the database
            'audio_file' => 'required',  // Validate base64 audio file is provided
        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $decodedFile =  $request->file('audio_file');

            $mimeType = $decodedFile->getMimeType();
            // Check if the MIME type is valid audio
            $validAudioMimeTypes = ['audio/mp3', 'audio/mpeg', 'audio/wav', 'audio/ogg', 'audio/aac', 'audio/x-hx-aac-adts'];
            if (!in_array($mimeType, $validAudioMimeTypes)) {
                return apiResponse($this->error_code, $this->error, 'Invalid audio file format. Only MP3, WAV, and OGG are allowed.');
            }

            // Get the file extension based on MIME type
            $extension = explode('/', $mimeType)[1];
            // Generate a unique file name for the audio file
            $fileName = date('mdYHis') . uniqid() . '.' . $extension;
            $path = env('MEASUREMENT_IMAGE_S3_PATH') . $fileName;
            // Upload the decoded file to S3
            $storage_User_profile = Storage::disk('s3')->put($path, fopen($decodedFile, 'r+'));

            if ($storage_User_profile) {
                // Prepare data to insert into the Measurment table
                $data = [
                    "customer_id" => $request->customer_id,
                    "user_id" => $request->user_id,
                    "added_by" => $request->user_id,
                    //  "order_id" => $request->order_id,
                    "value" => "4",  // Adjust the value based on your needs (e.g., for audio files)
                    "file" => $path  // Store the path to the uploaded audio file
                ];

                // Insert the measurement record into the database
                $insertMeasurement = Measurment::create($data);

                // Return success or error based on the insertion result
                if ($insertMeasurement) {
                    $url = $this->getS3urls($path);
                    $data = [
                        "audio_id" => $insertMeasurement->id,
                        "audio_url" => $url
                    ];
                    $response = apiResponse($this->success_code, $this->success, "Voice note saved successfully", $data);
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Failed to save data");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Failed to upload file");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("saveAudioNotes FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" saveAudioNotes Response: " . json_encode($response));
        return $response;
    }
    public function deleteAudio(Request $request)
    {
        Log::channel('Measurement')->info(" deleteAudio Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',  // Ensure the customer exists in the database
            'user_id' => 'required|integer|exists:users,id',           // Ensure the user exists in the database
            'audio_id' => 'required|integer|exists:measurments,id',    // Ensure audio_id exists in the Measurment table
            // 'order_id' => 'required|integer|exists:orders,id',         // Ensure order_id exists in the orders table
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            // Extract parameters from request
            $custId = $request->customer_id;
            $userId = $request->user_id;
            $audioId = $request->audio_id;
            //  $orderId = $request->order_id;

            // Retrieve the image data from the Measurment model
            $imageData = Measurment::where('customer_id', $custId)
                ->where('id', $audioId)
                ->first();

            // Check if image data exists
            if (!$imageData) {
                return apiResponse($this->error_code, $this->error, "Audio not found with the provided details");
            }
            if ($imageData->file && Storage::disk('s3')->exists($imageData->file)) {
                $delete = Storage::disk('s3')->delete($imageData->file);

                if ($delete) {
                    Measurment::where('id', $audioId)->delete();
                    $response = apiResponse($this->success_code, $this->success, "Voice note deleted successfully");
                } else {
                    $response = apiResponse($this->error_code, $this->error, "Failed to delete audio file from S3");
                }
            } else {
                $response = apiResponse($this->error_code, $this->error, "Audio file not found on S3");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("deleteAudio FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" deleteAudio Response: " . json_encode($response));
        return $response;
    }

    public function getAllMeasurementData(Request $request)
    {
        Log::channel('Measurement')->info(" getAllMeasurementData Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',  // Validate customer_id exists in the 'customers' table
            //'order_id' => 'required|exists:orders,id',         // Validate order_id exists in the 'orders' table
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            // Extract customer_id and order_id from the request
            $custId = $request->customer_id;
            $custPicture = Customer::where('id', $custId)
                ->where('status', '1') // Ensure the customer is active
                ->first();
            if ($custPicture) {

                $physiqueImage = $custPicture->physique_image;

                if (!empty($physiqueImage)) {
                    
                    $imageArray = json_decode($physiqueImage, true);

                    
                    if (is_array($imageArray)) {
                        $imageArray = array_filter($imageArray, function ($imagePath) {
                            return !empty($imagePath);
                        });
                        $imageArray = array_values($imageArray);
                        $imageUrls = array_map(function ($imagePath) {
                            return $this->getS3urls($imagePath);
                        }, $imageArray);
                    } else {
                        $imageUrls = [];
                    }
                } else {
                    $imageUrls = [];
                }
            }
            $measuremt = Measurment::where('customer_id', $custId)
                // ->where('order_id', $order_id)
                ->with('details') 
                ->get();

            if ($measuremt->isEmpty()) {
                $response =  apiResponse($this->error_code, $this->error, "No measurements found for the provided customer and order ID.");
            }

            $customerData = [
                'physique_image' => $imageUrls,
                'customer_id_primarykey' => $custPicture->id,
                'customer_id' => $custPicture->customer_id,
                'customer_mob' => $custPicture->contact,
                'customer_name' => $custPicture->name,
                'profile_picture' => $this->getS3urls($custPicture->avtar)
            ];
            $formattedData = [
                'customerdata' => $customerData,
                'body_type' => [],
                'solder_type' => [],
                'image' => [],
                'voice_notes' => [],
                'upper_body' => [],
                'lower_body' => [],
                'length' => [],
                'length_measurement_compleated' => false,
                'upper_body_compleated' => false,
                'lower_body_compleated' => false,
                'Solder_measurement_compleated' => false,
                'body_measurement_compleated' => false,
                'image_compleated' => false,
                'voice_note_compleated' => false,
            ];

            // Loop through each measurement and its associated details
            foreach ($measuremt as $measurement) {
                if ($measurement->value == '1') {
                    $formattedData['body_measurement_compleated'] = true;
                    $formattedData['body_type']["url"] = $measurement->file;
                } elseif ($measurement->value == '2') {
                    $formattedData['Solder_measurement_compleated'] = true;
                    $formattedData['solder_type']["url"] = $measurement->file;
                } elseif ($measurement->value == '3') {
                    $formattedData['image_compleated'] = true;
                    $formattedData['image'][] = [
                        "img_url" => $this->getS3urls($measurement->file),
                        "image_id" => $measurement->id
                    ];
                } elseif ($measurement->value == '4') {
                    $formattedData['voice_note_compleated'] = true;
                    $formattedData['voice_notes'][] = [
                        "audio_url" => $this->getS3urls($measurement->file),
                        "audio_id" => $measurement->id
                    ];
                }

                // Process measurement types and their details
                if ($measurement->measurment_type == "1") {
                    $formattedData['length_measurement_compleated'] = true;
                    foreach ($measurement->details as $detail) {
                        $formattedData['length'][$detail->key] = $detail->value;
                    }
                } elseif ($measurement->measurment_type == "2") {
                    $formattedData['upper_body_compleated'] = true;
                    foreach ($measurement->details as $detail) {
                        $formattedData['upper_body'][$detail->key] = $detail->value;
                    }
                } elseif ($measurement->measurment_type == "3") {
                    $formattedData['lower_body_compleated'] = true;
                    foreach ($measurement->details as $detail) {
                        $formattedData['lower_body'][$detail->key] = $detail->value;
                    }
                }
            }
            if (count($formattedData) >= 0) {
                $response =  apiResponse($this->success_code, $this->success, "Data fetch successfully", $formattedData);
            } else {
                $response =  apiResponse($this->success_code, $this->success, "No data found", $formattedData);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("getAllMeasurementData FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" getAllMeasurementData Response: " . json_encode($response));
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
    public function checkMeasurement(Request $request)
    {
        // // Log::channel('Measurement')->info(" checkMeasurement Request: " . json_encode($request->all()));
        // // $validator = Validator::make($request->all(), [
        // //     'order_id' => 'required|exists:orders,id',
        // // ]);

        // if ($validator->fails()) {
        //     return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        // }
        try {

            $details = Garments::get();
            if ($details) {
                $garmentData = $details->map(function ($detail) {
                    return [
                        'name' => $detail->name ?? null,
                        'image_url' => $detail->image ? $this->getS3urls($detail->image) : null
                    ];
                })->unique(); // Duplicate hataane ke liye

                // Body types collect karne ke liye
                // $bodyTypes = $details->pluck('getGarments.body_type')->unique();

                // $hasUB = $bodyTypes->contains('UB');
                // $hasLB = $bodyTypes->contains('LB');

                $data = [
                    'garments' => $garmentData, // Har ek garment ka name + image_url
                    'Upper_body' => true, // true ya false
                    'Lower_body' => true  // true ya false
                ];
                $response =  apiResponse($this->success_code, $this->success, "Data fetch successfully",  $data);
            } else {
                $response =  apiResponse($this->success_code, $this->success, "No data found");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("checkMeasurement FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" checkMeasurement Response: " . json_encode($response));
        return $response;
    }
    public function reassingMaster()
    {
        try {
            $anotherController = app(OrderController::class);
            $trailerAvilebel = $anotherController->fetchTailorAvailabilityForMeasurment();
            if (count($trailerAvilebel['data']) >= 0) {
                $response =  apiResponse($this->success_code, $this->success, "Data fetch successfully",  $trailerAvilebel['data']);
            } else {
                $response =  apiResponse($this->success_code, $this->success, "No data found");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("reassingMaster FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" reassingMaster Response: " . json_encode($response));
        return $response;
    }
    public function postReassingMaster(Request $request)
    {
        Log::channel('Measurement')->info(" postReassingMaster Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'tailor_id' => 'required|exists:users,id',

        ]);
        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $userId = $this->apiMaskedServices->userId();
            $update = Customer::where('id', $request->customer_id)->update(['measurment_assign_to' => $request->tailor_id, 'measurment_assign_by' => $userId]);
            if ($update) {
                $response =  apiResponse($this->success_code, $this->success, "Measurement reassing successfully");
            } else {
                $response = apiResponse($this->error_code, $this->error, "Measurement reassing not successfully please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("lowerBodyMesurement FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" postReassingMaster Response: " . json_encode($response));
        return $response;
    }
    public function measurementCompleate(Request $request)
    {
        Log::channel('Measurement')->info(" measurementCompleate Request: " . json_encode($request->all()));
        $validator = Validator::make($request->all(), [
            'customer_id' => [
                'required',
                Rule::exists('customers', 'id'),
                Rule::exists('order_item_statuses', 'customer_id'),
            ],
        ]);

        if ($validator->fails()) {
            return apiResponse($this->error_code, $this->error, $validator->errors()->first());
        }
        try {
            $updateOrder = Customer::where('id', $request->customer_id)->update(['measurment_status' => '1','is_measurment_done_once'=>'1']);
            $updateItemStatue = OrderItemStatus::where('customer_id', $request->customer_id)->update(['measurement_status' => '2']);
            if ($updateOrder && $updateItemStatue) {
                $response =  apiResponse($this->success_code, $this->success, "Measurement upadate forward for next step");
            } else {
                $response =  apiResponse($this->error_code, $this->error, "Measurement not update please try again");
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("measurementCompleate FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Somthing went wrong", []);
        }
        Log::channel('Measurement')->info(" measurementCompleate Response: " . json_encode($response));
        return $response;
    }
    public function mesurementCustomerListMeasurementOrder()
    {
        try {
            $userId = $this->apiMaskedServices->userId();
    
            $search = request()->input('search');
            $page = request()->input('page', 1);
            $pageLength = request()->input('page_length', 10);
    
            // Build query with conditions
            $query = Order::where('order_add_from', '2')
                ->with('customer')
                ->orderBy('id', 'DESC');
    
            if ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('id', 'LIKE', "%$search%")
                        ->orWhere('customer_id', 'LIKE', "%$search%")
                        ->orWhere('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%");
                });
            }
    
            // Get paginated results
            $ordersPaginated = $query->paginate($pageLength, ['*'], 'page', $page);
            $orderCount = $ordersPaginated->total();
    
            if ($ordersPaginated->isNotEmpty()) {
                $responseData = $ordersPaginated->groupBy(function ($order) {
                    return $order->customer->id;
                })->map(function ($ordersGroup) {
                    $allOrdersAdvancePaid = $ordersGroup->every(function ($order) {
                        return $order->advance_payment_status == 1;
                    });
    
                    return [
                        'customer_id_primarykey' => $ordersGroup->first()->customer->id,
                        'customer_id' => $ordersGroup->first()->customer->customer_id,
                        'customer_name' => $ordersGroup->first()->customer->name,
                        'customer_mob' => $ordersGroup->first()->customer->contact,
                        'profile_picture' => $this->getS3urls($ordersGroup->first()->customer->avtar),
                        'orders_advance_paid' => $allOrdersAdvancePaid, // true if all orders have advance_payment_status = 1
                        'orders' => $ordersGroup->map(function ($order) {
                            return [
                                'date_time' => $order->created_at,
                                'order_id' => $order->id,
                                'order_no' => $order->order_no,
                                'total_item' => $order->total_item,
                                'delivery_date' => $order->delivery_date,
                                'selsman_name' => optional($order->salesman)->name,
                            ];
                        }),
                    ];
                });
    
                $responseData = [
                    'customerData' => $responseData->values()->toArray(),
                    'total_order_count' => $orderCount,
                    'user_id' => $userId,
                    'current_page' => $ordersPaginated->currentPage(),
                    'total_pages' => $ordersPaginated->lastPage(),
                    'per_page' => $ordersPaginated->perPage(),
                ];
    
                $response = apiResponse($this->success_code, $this->success, "Data retrieved successfully", $responseData);
            } else {
                $response = apiResponse($this->success_code, $this->success, "No orders found", []);
            }
        } catch (\Exception $e) {
            Log::channel('Exception')->info("mesurementCustomerListMeasurementOrder FUNCTION EXCEPTION : " . $e->getMessage());
            $response = apiResponse($this->error_code, $this->error, "Something went wrong", []);
        }
        Log::channel('Measurement')->info("mesurementCustomerListMeasurementOrder Response: " . json_encode($response));
        return $response;
    }
    
}
