<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class VendorController extends Controller
{
    // bind vendor model
    protected $vendor;

    // Bind LogServices
    protected $logServices;
    
    // controller name
    protected $controller = "VendorController";

    public function __construct(Vendor $vendor,LogServices $logServices)
    {
        $this->vendor      = $vendor;
        $this->logServices = $logServices;
    }

    public function vendor(Request $request)
    {
        try{
        $vendor = $this->vendor->select('id','slug', 'company_name','gstin','address','created_at', 'status')->orderBy('id','DESC');
        if ($request->ajax()) {
            $vendors = DataTables::of($vendor)
                ->addColumn('status', function($row) {
                 return '<label class="switch_togal">
                                    <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                    <span class="slider_togal round"></span>
                                </label>';
                })
                ->rawColumns(['status'])
                ->make(true);
            return $vendors;
        }
        return view('Admin.vendor.vendorIndex')->with(['vendor' => $vendor->get()]);
    }catch(\Throwable $e)
    {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' vendor() function','MFD_Web');
        $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
        ];
        return redirect()->back()->with($notification);
    }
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeVendorStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
