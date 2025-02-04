<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddItemRequest;
use App\Http\Requests\Web\UpdateItemRequest;
use App\Models\Item;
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
     * @method helps to get  garment index page (GET)
     * @param 
     * @return
     */
    public function Garment(Request $request)
    {
        try{
            $garments = $this->item->orderBy('id','DESC');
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
                                    <a href="' . route('garment-edit', ['id' => $row->slug]) . '">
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
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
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
            $item = $this->item->firstWhere(['slug'=> $slug]);
            if(!$item)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
           return view('Admin.Settings.Garment.garment-edit')->with(['item' => $item]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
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
     * @method helps to store garment
     * @param 
     * @return 
     */
    public function storeItem(AddItemRequest $request)
    {
        try{
            if ($request->hasFile('profile')) {
                $image = $this->upload->uploadToS3('item/image', $request->file('profile')) ?? null;
            }
            $data = [
                'slug'                    => str()->random(10), 
                'image'                   => $image,
                'name'                    => $request->name ?? null,
                'tailor_stiching_price'   => $request->tailor_stiching_price ?? 0,
                'customer_stiching_price' => $request->customer_stiching_price ?? 0,
            ];
            $itemCreated = $this->item->create($data);
            $notification = [
                'message'    => $itemCreated ? 'Item created successfully' : 'Something went wrong',
                'alert-type' => $itemCreated ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $itemCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
     /**
     * @method helps to update garment
     * @param 
     * @return 
     */
    public function updateGarment(UpdateItemRequest $request ,$slug)
    {
        try{
            $getItem = $this->item->where('slug', $slug)->first();
            if (!$getItem) {
                return redirect()->back()->with([
                    'message' => 'Item not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $image = $getItem->image;
            if ($request->hasFile('profile')) {
                if ($image && $image != '' && $this->s3->exists($image)) {
                    $this->s3->delete($image);
                }
                $image = $this->upload->uploadToS3('item/image', $request->file('profile')) ?? '';
            }
            $data = [
                'image'                    => $image,
                'name'                     => $request->name ?? $getItem->name,
                'customer_stiching_price'  => $request->customer_stiching_price ?? $getItem->customer_stiching_price,
                'tailor_stiching_price'    => $request->tailor_stiching_price ?? $getItem->tailor_stiching_price,
            ];
            $updateSuccess = $getItem->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Item updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
}
