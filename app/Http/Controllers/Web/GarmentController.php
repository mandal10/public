<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddGarmentRequest;
use App\Http\Requests\Web\UpdateGarmentRequest;
use App\Models\Garments;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class GarmentController extends Controller
{

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "GarmentController";

    # Bind s3
    protected $s3;

    # Bind Garment Model
    protected $garment;

    # Bind UploadImage service
    protected $upload;

    public function __construct(LogServices $logServices,UploadImage $upload,Garments $garment)
    {
        $this->logServices = $logServices;
        $this->s3          = Storage::disk('s3');
        $this->upload      = $upload;
        $this->garment     = $garment;
    }

     /**
     * @method helps to get  garment index page (GET)
     * @param 
     * @return
     */
    public function Garment(Request $request)
    {
        try{
            $garments = $this->garment->orderBy('id','DESC');
            if ($request->ajax()) {
                $garments = DataTables::of($garments)
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a title="Edit" href="' . route('garment-edit', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $garments;
            }
            return view('Admin.Settings.Garment.garment')->with(['garments' => $garments]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Garment() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get  garment add page (GET)
     * @param 
     * @return
     */
        public function GarmentAdd()
        {
            return view('Admin.Settings.Garment.garment-add');
        }

     /**
     * @method helps to get  garment edit page (GET)
     * @param 
     * @return
     */
    public function GarmentEdit($slug)
    {
        try{
            $garment = $this->garment->firstWhere(['slug'=> $slug]);
            if(!$garment)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
           return view('Admin.Settings.Garment.garment-edit')->with(['item' => $garment]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' GarmentEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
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
                $garment = $this->garment->where('slug', $slug)->first();
                if ($garment) {
                                $status = $garment->status == 0 ? 1 : 0;
                                $garment->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Garment not found'],404);
                                }
            }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeGarmentStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to store garment
     * @param 
     * @return 
     */
    public function storeGarment(AddGarmentRequest $request)
    {
        try{
            if ($request->hasFile('profile')) {
                $image = $this->upload->uploadToS3('garment/image', $request->file('profile')) ?? null;
            }
            $data = [
                'slug'                    => str()->random(10), 
                'image'                   => $image,
                'body_type'               => $request->body_type ?? '',
                'name'                    => $request->name ?? null,
                'tailor_stiching_price'   => $request->tailor_stiching_price ?? 0,
                'customer_stiching_price' => $request->customer_stiching_price ?? 0,
            ];
            $garmentCreated = $this->garment->create($data);
            $notification = [
                'message'    => $garmentCreated ? 'Garment created successfully' : 'Something went wrong',
                'alert-type' => $garmentCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $garmentCreated ? 200 : 400);
            return to_route('garment')->with($notification, $garmentCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeGarment() function','MFD_Web');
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
    public function updateGarment(UpdateGarmentRequest $request ,$slug)
    {
        try{
            $getGarment = $this->garment->where('slug', $slug)->first();
            if (!$getGarment) {
                return redirect()->back()->with([
                    'message' => 'Garment not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $image = $getGarment->image;
            if ($request->hasFile('profile')) {
                if ($image && $image != '' && $this->s3->exists($image)) {
                    $this->s3->delete($image);
                }
                $image = $this->upload->uploadToS3('garment/image', $request->file('profile')) ?? '';
            }
            $data = [
                'image'                    => $image,
                'body_type'                => $request->body_type ?? $getGarment->body_type ,
                'name'                     => $request->name ?? $getGarment->name,
                'customer_stiching_price'  => $request->customer_stiching_price ?? $getGarment->customer_stiching_price,
                'tailor_stiching_price'    => $request->tailor_stiching_price ?? $getGarment->tailor_stiching_price,
            ];
            $updateSuccess = $getGarment->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Garment updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('garment')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateGarment() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
