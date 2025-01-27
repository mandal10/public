<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GarmentController extends Controller
{

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "GarmentController";

    # Bind s3
    protected $s3;

    # Bind Item Model
    protected $item;

    # Bind UploadImage service
    protected $upload;

    public function __construct(LogServices $logServices,UploadImage $upload,Item $item)
    {
        $this->logServices = $logServices;
        $this->s3          = Storage::disk('s3');
        $this->upload      = $upload;
        $this->item     = $item;
    }

    /**
     * @method helps to change Status of garment
     * @param 
     * @return response in json
     */
    public function changeGarmentStatus(Request $request)
    {
        try{
            $slug = $request->itemSlug;
            if(isset($slug))
            {
                $item = $this->item->where('slug', $slug)->first();
                if ($item) {
                                $status = $item->status == 0 ? 1 : 0;
                                $item->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Item not found'],404);
                                }
            }
        }
        catch(\Throwable $e)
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
     * @method helps to update garment
     * @param 
     * @return 
     */
    public function updateGarment($slug)
    {
        dd($slug);

    }


}
