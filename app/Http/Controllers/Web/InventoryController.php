<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\InventoryUpdateRequest;
use App\Models\Inventory;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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

    # controller name
    protected $controller = "InventoryController";

    /**
     * @method helps to initialize classes 
     */
    public function __construct(Inventory $inventory,LogServices $logServices,UploadImage $upload)
    {
        $this->inventory          = $inventory;
        $this->logServices        = $logServices;
        $this->s3                 = Storage::disk('s3');
        $this->upload             = $upload;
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
            $data = [
                'slug'                 => str()->random(6), 
                'article_name'         => $request->article_name ?? $inventory->article_name,
                'mfid'                 => $request->mfid ?? $inventory->mfid,
                'article_no'           => $request->article_no ?? $inventory->article_no,
                'qty'                  => $request->qty ?? $inventory->qty,
                'alert_level'          => $request->alert_level ?? $inventory->alert_level,
                'buying_price'         => $request->buying_price ?? $inventory->buying_price,
                'selling_price'        => $request->selling_price ?? $inventory->selling_price,
                'margin_by_time'       => $request->margin_by_time ?? $inventory->margin_by_time,
                'margin_by_amount'     => $request->margin_by_amount ?? $inventory->margin_by_amount,
                'block_no'             => $request->block_no ?? $inventory->block_no,
                'images'               => json_encode($resultantImagepathToSave) ?? $inventory->images
            ];
            $updateSuccess = $inventory->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Inventory updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            $param = $inventory->slug;
            return to_route('inventory-edit', [$param])->with($notification, $updateSuccess ? 200 : 400);
        
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->withErrors($notification);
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
        catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->withErrors($notification);
         }
   
    }
}
