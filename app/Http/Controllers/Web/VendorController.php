<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VendorController extends Controller
{
    // bind vendor model
    protected $vendor;
    
    // controller name
    protected $controller = "UserProfileController";

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }
    /**
     * @method (GET) helps to change vendor status
     * @param slug
     * @return response in json
     */
    public function changeVendorStatus(Request $request){
        try{
                $slug = $request->vendorSlug;
                if(isset($slug))
                {
                    $vendor = $this->vendor->where('slug', $slug)->first();
                    if ($vendor) {
                                    $status = $vendor->status == 0 ? 1 : 0;
                                    $vendor->update(['status' => $status]);
                                    return response()->json(['success' => 'Status updated successfully'],200);
                                    } else {
                                        return response()->json(['error' => 'Vendor not found'],404);
                                    }
                }
        }catch(\Exception $e)
        {
            Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller);
            $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
            ];
             return redirect()->back()->withErrors($notification);
        }
    }
}
