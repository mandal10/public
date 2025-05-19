<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\InventoryUpdateRequest;
use App\Models\Inventory;
use App\Models\InventoryStock;
use App\Models\Item;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{
    #Bind the Inventory Mdel
    protected $inventory;

    #Bind UploadImage service
   protected $upload;

    #Bind the log services
    protected $logServices;

    # initialize s3
    protected $s3;

    # Bind Item Model
    protected $item;

    #Bind Inventory Stocks
    protected $inventoryStock;

    #Bind Auth Info Service
    protected $authInfo;

    # controller name
    protected $controller = "InventoryController";

    /**
     * @method helps to initialize classes 
     */
    public function __construct(Inventory $inventory,InventoryStock $inventoryStock, LogServices $logServices,UploadImage $upload,Item $item,AuthInfo $authInfo)
    {
        $this->inventory          = $inventory;
        $this->logServices        = $logServices;
        $this->s3                 = Storage::disk('s3');
        $this->upload             = $upload;
        $this->item               = $item;
        $this->inventoryStock     = $inventoryStock;
        $this->authInfo           = $authInfo;
        
    }

    /**
     * @method helps to get inventory (Get)
     * @param slug
     * @return 
     */
    public function inventory(Request $request)
    {
        try{
            $inventory = $this->inventory->with('vendor')->select('id','slug','mfid','article_no','created_at','vendor_id','qty','status')->orderBy('id','DESC');
            if ($request->ajax()) {
                $inventories = DataTables::of($inventory)
                ->editColumn('status', function($row) {
                    return '<label class="switch_togal">
                                       <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                       <span class="slider_togal round"></span>
                                   </label>';
                   })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a class="view_icon_table" title="View" href="' . route('inventory-view', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                </a>
                                <a title="Edit" href="' . route('inventory-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                          
                            </div>
                        ';
                            //   <a onclick="deleteInventory(\''.$row->slug.'\')" class="deleteIcon" style="margin-left:5px;">
                            //             <img src="http://127.0.0.1:8000/assets/images/delete.png" alt="edit-icon">
                            //             </a>
                })
                ->rawColumns(['action','status'])
                    ->make(true);
                return $inventories;
            }
            return view('Admin.Inventory.inventory')->with(['inventory' => $inventory->get()]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' inventory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to view inventory (get)
     * @param slug
     * @return 
     */
    public function inventoryView(Request $request,$slug)
    {
        try{
           $inventorRecord =  $this->inventory->with('vendor','inventoryStocks','getItem')->where('slug',$slug)->first();
           if (!$inventorRecord) {
                return redirect()->back()->with([
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error',
                ]);
            }
        return view('Admin.Inventory.inventory-view')->with(['inventory' => $inventorRecord]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' inventoryView() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get edit inventory  page(GET)
     * @param slug
     * @return 
     */
    public function inventoryEdit(Request $request,$slug)
    {
        try{
            $inventorRecord  =  $this->inventory->with('vendor','getItem')->where('slug',$slug)->first();
            $stocks          =  $this->inventoryStock->where('inventory_id',$inventorRecord->id)->select('bill_no')->get();
            $lastBill        =  $stocks->last();
            $getItems        =  $this->item->get();
            $inventoryStock  =  $this->inventoryStock->firstWhere('bill_no',$lastBill->bill_no);
            $billCount       =  count($stocks);
            if($inventorRecord && $stocks)
            {
                return view('Admin.Inventory.inventory-edit')->with(['inventory' => $inventorRecord,'items' => $getItems,'stocks' =>$lastBill ,'inventoryStock' => $inventoryStock,'billCount' => $billCount]);
            }else{
             $notification = [
                 'message'    => 'An error occurred. Please try again later.',
                 'alert-type' => 'error'
                 ];
                 return redirect()->back()->with($notification);
            } 
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' inventoryEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to update inventory (POST)
     * @param slug
     * @return 
     */
    public function inventoryUpdate($slug,InventoryUpdateRequest $request)
    {
        try {
            $imagePathToSave = []; 
            $inventory = $this->inventory->where('slug', $slug)->first();
            if (!$inventory) {
                return redirect()->back()->with([
                    'message' => 'Inventory not found',
                    'alert-type' => 'error'
                ], 404);
            }
            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $image) {
                    if ($image && $image->isValid()) {
                        $imagePathToSave[] = $this->upload->uploadToS3('inventory/image', $image) ?? '';
                    }
                }
            }
            $images                   = isset($inventory->images) ? json_decode($inventory->images, true) : [];
            $resultantImagepathToSave = array_merge($imagePathToSave,$images);

            $stockData    = $this->inventoryStock->firstWhere('bill_no',$request->bill_no);
            $diffQty      = $inventory->qty - $stockData->qty;
            $qtyToReplace = $diffQty + $request->qty;

            $inventoryStockData = [
                'qty'                   => $request->qty ?? $stockData->bill_no,
                'alert_level'           => $request->alert_level ?? $stockData->alert_level,
                'buying_price'          => $request->buying_price ?? $stockData->buying_price,
                'selling_price'         => $request->selling_price ?? $stockData->selling_price,
                'margin_by_time'        => $request->margin_by_time ?? $stockData->margin_by_time,
                'margin_by_amount'      => $request->margin_by_amount ?? $stockData->margin_by_amount,
                'block_no'              => $request->block_no ?? $stockData->block_no,
                'updated_by'            => $this->authInfo->getUserId() ?? $stockData->updated_by,
            ];
            $data = [
                'slug'                 => str()->random(10), 
                'item_id'              => $request->item_id ?? $inventory->item_id,
                'mfid'                 => $request->mfid ?? $inventory->mfid,
                'article_no'           => $request->article_no ?? $inventory->article_no,
                'qty'                  => $qtyToReplace ?? $inventory->qty,
                'alert_level'          => $request->alert_level ?? $inventory->alert_level,
                'buying_price'         => $request->buying_price ?? $inventory->buying_price,
                'selling_price'        => $request->selling_price ?? $inventory->selling_price,
                'margin_by_time'       => $request->margin_by_time ?? $inventory->margin_by_time,
                'margin_by_amount'     => $request->margin_by_amount ?? $inventory->margin_by_amount,
                'block_no'             => $request->block_no ?? $inventory->block_no,
                'images'               => $resultantImagepathToSave ?? $inventory->images,
                'updated_by'           => $this->authInfo->getUserId(),
            ];
            $stockUpdate   = $stockData->update($inventoryStockData);
            $updateSuccess = $inventory->update($data);

                $notification = [
                    'message' => $updateSuccess && $stockUpdate ? 'Inventory updated successfully' : 'Something went wrong',
                    'alert-type' => $updateSuccess && $stockUpdate ? 'success' : 'error'
                ];
           
            $param = $inventory->slug;
            // return to_route('inventory-edit', [$param])->with($notification, $updateSuccess ? 200 : 400);
            return to_route('inventory')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' inventoryUpdate() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to delete inventory image(GET)
     * @param Request data
     * @return response in json
     */
    public function deleteInventoryImage(Request $request)
    {
        try {
            $inventory = $this->inventory->where('slug', $request->slug)->first();
            if (!$inventory) {
                return redirect()->back()->with([
                    'message' => 'Inventory not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $images         = isset($inventory->images) ? json_decode($inventory->images, true) : [];
            $deletedIndexes = isset($request->deletedIndexes) ? $request->deletedIndexes : [];
            if (!empty($deletedIndexes)) {
                foreach ($deletedIndexes as $index) {
                    $imagePath = Arr::get($images, $index);
                    if ($imagePath && $this->s3->exists($imagePath)) {
                        $this->s3->delete($imagePath);
                    }
                    Arr::forget($images, $index);
                }
            }
            $images        = array_values($images);
            $updateSuccess = $inventory->update(['images' => !empty($images) ? json_encode($images) : null]);
            return $updateSuccess ?  response()->json(['success' => 'Image removed  successfully','status' => true],200)
             : response()->json(['error' => 'something went wrong','status' => false],400);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' deleteInventoryImage() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function inventoryBillData(Request $request)
    {
        try{
            $bill = $request->bill_no;
            if(!$bill)
            {
                return redirect()->back()->with([
                    'message' => 'Bill not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $inventoryStock = $this->inventoryStock->firstWhere('bill_no',$bill);
            return response()->json(['status' => true,'inventoryStock' => $inventoryStock,]);
        }  catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' inventoryBillData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to change inventory status(GET)
     * @param Request data
     * @return response in json
     */
    public function changeStatus(Request $request)
    {
        try{
            $slug = $request->inventorySlug;
            if(isset($slug))
            {
                $inventory = $this->inventory->firstWhere('slug', $slug);
                if ($inventory) {
                                $status = $inventory->status == 0 ? 1 : 0;
                                $inventory->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Inventory not found'],404);
                                }
            }else{
                return response()->json(['error' => 'Slug not matched'],404);
            }
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to delete inventory(GET)
     * @param inventorySlug
     * @return response in json
     */
    public function deleteInventory(Request $request)
    {
        try{
                $slug = $request->inventorySlug;
                $inventoryRecord = $this->inventory->firstWhere('slug',$slug);
                if(!$inventoryRecord)
                {
                    return response()->json(['error' => 'Inventory not found','status' => false],404);
                }
                dd($inventoryRecord);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' deleteInventory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
