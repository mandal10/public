<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CustomerUpdateRequest;
use App\Models\Customer;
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

    public function __construct(Customer $customer,LogServices $logServices,UploadImage $upload)
    {
        $this->customer    = $customer;
        $this->logServices = $logServices;
        $this->s3          = Storage::disk('s3');
        $this->upload      = $upload;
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
        try{
            dd($request->all(),$slug);
            if(isset($request->orderItems) && sizeof($request->orderItems))
            {
                foreach($request->orderItems as $item)
                {
                    $data = [
                        'delivery_date' => $item->delivery_date,
                        
                    ];
                }
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller .'inside updateCustomerOrderItems()','MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

    }
}
