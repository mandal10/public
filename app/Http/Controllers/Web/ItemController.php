<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddGarmentRequest;
use App\Http\Requests\Web\AddItemRequest;
use App\Http\Requests\Web\UpdateGarmentRequest;
use App\Http\Requests\Web\UpdateItemRequest;
use App\Models\Garments;
use App\Models\Item;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ItemController extends Controller
{

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "ItemController";

    # Bind s3
    protected $s3;

    # Bind Garment Model
    protected $item;

    # Bind UploadImage service
    protected $upload;

    #Bind authInfo Service
    protected $authInfo;

    public function __construct(LogServices $logServices,UploadImage $upload,Item $item,AuthInfo $authInfo)
    {
        $this->logServices = $logServices;
        $this->s3          = Storage::disk('s3');
        $this->upload      = $upload;
        $this->item        = $item;
        $this->authInfo    = $authInfo;
    }

     /**
     * @method helps to get  garment index page (GET)
     * @param 
     * @return
     */
    public function item(Request $request)
    {
        try{
            $items = $this->item->orderBy('id','DESC');
            if ($request->ajax()) {
                $items = DataTables::of($items)
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a title="Edit" href="' . route('item-edit', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $items;
            }
            return view('Admin.Settings.Item.item')->with(['garments' => $items]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' item() function','MFD_Web');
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
        public function itemAdd()
        {
            return view('Admin.Settings.Item.addItem');
        }

     /**
     * @method helps to get  item edit page (GET)
     * @param 
     * @return
     */
    public function itemEdit($slug)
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
           return view('Admin.Settings.Item.editItem')->with(['item' => $item]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' itemEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to change Status of item
     * @param 
     * @return response in json
     */
    public function changeItemStatus(Request $request)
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeItemStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to store item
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
                'name'                    => $request->name ?? '',
                'added_by'                => $this->authInfo->getUserId() ?? '',
            ];
            $itemCreated = $this->item->create($data);
            $notification = [
                'message'    => $itemCreated ? 'Item created successfully' : 'Something went wrong',
                'alert-type' => $itemCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $itemCreated ? 200 : 400);
            return to_route('item')->with($notification, $itemCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeItem() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to update item
     * @param 
     * @return 
     */
    public function reformItem(UpdateItemRequest $request ,$slug)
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
                'added_by'                 => $this->authInfo->getUserId() ?? '',
            ];
            $updateSuccess = $getItem->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Item updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('item')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' reformItem() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
