<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory;
use App\Models\InventoryStock;
use App\Models\InventoryHistory;
use App\Services\ApiMaskedServices;
use App\Services\UploadImage;
use App\Http\Requests\Api\InventoryCreateRequest;
use App\Http\Requests\Api\InventoryImageRequest;
use App\Http\Requests\Api\InventoryRestockRequest;
use App\Http\Requests\Api\InventoryUpdateRequest;
use Carbon\Carbon;
use DB;
use App\Models\HsnCode;

class InventoryController extends Controller
{
    use StatusTrait;

    #Bind the log services
    protected $logServices;

    #Bind the Model Inventory
    protected $inventory;

    #Bind the Model InventoryStock
    protected $inventoryStock;

    #Bind the Model SlugServices
    protected $slugServices;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;

    #Bind upload file services
    protected $uploadImage;

    #Bind model InventoryHistory
    protected $inventoryHistory;
    #Bind model hsn
    protected $hsnCode;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Inventory $inventory, SlugServices $slugServices, InventoryStock $inventoryStock, ApiMaskedServices $apiMaskedServices, UploadImage $uploadImage, InventoryHistory $inventoryHistory, HsnCode $hsnCode)
    {
        $this->inventory            = $inventory;
        $this->uploadImage          = $uploadImage;
        $this->slugServices         = $slugServices;
        $this->logServices          = $logServices;
        $this->inventoryStock       = $inventoryStock;
        $this->inventoryHistory     = $inventoryHistory;
        $this->apiMaskedServices    = $apiMaskedServices;
        $this->hsnCode              = $hsnCode;
    }

    /**
     * @method Get Inventory details
     * @param
     * @return vendor list
     */
    public function index(Request $request)
    {
        try {
            $inventoryQuery = $this->inventory->select('id', 'vendor_id', 'mfid', 'article_no', 'qty', 'selling_price', 'images', 'status')->latest();

            $inventoryDetails = $this->inventory->select('qty', 'selling_price', 'total_price')->get();
            $totalPrice       = $inventoryDetails->sum('total_price');
            $totalItems       = count($inventoryDetails);
            $totalQty         = $inventoryDetails->sum('qty');

            $serachKey = $request->search;
            if ($serachKey) {
                $inventoryQuery->where(function ($inventoryQuery) use ($serachKey) {
                    $inventoryQuery->where('mfid', 'like', "%{$serachKey}%")
                        ->orWhere('article_no', 'like', "%{$serachKey}%")
                        ->orWhere('qty', 'like', "%{$serachKey}%")
                        ->orWhere('selling_price', 'like', "%{$serachKey}%");
                });
            }
            $inventoryDetails = $inventoryQuery->paginate($request->per_page, ['*'], 'page', $request->page_no);

            $inventoryItemDetail = [];
            foreach ($inventoryDetails as $inventoryDetail) {
                $inventoryItemDetail[] =  [
                                                'id'               => $inventoryDetail->id ?? '',
                                                'vendor_id'        => $inventoryDetail->vendor->company_name ?? '',
                                                'mfid'             => $inventoryDetail->mfid ?? '',
                                                'article_no'       => $inventoryDetail->article_no ?? '',
                                                'qty'              => $inventoryDetail->qty ?? '',
                                                'selling_price'    => $inventoryDetail->selling_price ?? '',
                                                'images'           => json_decode($inventoryDetail->images) ?? '',
                                                'status'           => $inventoryDetail->status ?? '',
                                            ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Inventory Fetched Successfully !!',
                                        'totalPrice'         => $totalPrice ?? 0,
                                        'totalItems'         => $totalItems ?? 0,
                                        'totalQty'           => $totalQty ?? 0,
                                        'data'               => $inventoryItemDetail,
                                        'basePath'           => $this->imageBaseurl ?? '',
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method store Inventory 
     * @param article details
     * @return add new article
     */
    public function store(InventoryCreateRequest $request)
    {
        try {
            $getInventoryDetails = $this->inventory->where('article_no', $request->article_no)->first();

            if (empty($getInventoryDetails)) {

                $inventoryDetails = [
                                        'slug'              => $this->slugServices->smallSlug() ?? '',
                                        'vendor_id'         => $request->vendor_id ?? '',
                                        'item_id'           => $request->item_id ?? '',
                                        'mfid'              => 'MF_' . str_pad($this->inventory->count() + 1, 3, '0', STR_PAD_LEFT) ?? '',
                                        'article_no'        => $request->article_no ?? '',
                                        'qr_code'           => $this->slugServices->largeSlug() ?? '',
                                        'qty'               => $request->qty ?? '',
                                        'alert_level'       => $request->alert_level ?? '',
                                        'alert_status'      => $request->alert_status ?? 0,
                                        'buying_price'      => $request->buying_price ?? '',
                                        'selling_price'     => $request->selling_price ?? '',
                                        'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                        'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                        'block_no'          => $request->block_no ?? '',
                                        'images'            => $request->article_image ?? '',
                                        'added_by'          => $this->apiMaskedServices->userId() ?? '',
                                    ];
                $getInventory = $this->inventory->create($inventoryDetails);

                $inventoryStockDetails = [
                                            'slug'              => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'      => $getInventory->id ?? '',
                                            'vendor_id'         => $request->vendor_id ?? '',
                                            'bill_no'           => $request->bill_no ?? '',
                                            'article_no'        => $request->article_no ?? '',
                                            'qty'               => $request->qty ?? '',
                                            'alert_level'       => $request->alert_level ?? '',
                                            'buying_price'      => $request->buying_price ?? '',
                                            'selling_price'     => $request->selling_price ?? '',
                                            'margin_by_time'    => $request->margin_by_time ?? '',
                                            'margin_by_amount'  => $request->margin_by_amount ?? '',
                                            'block_no'          => $request->block_no ?? '',
                                            'total_amount'      => $request->total_amount ?? '',
                                            'stock_type'        => 1 ?? '',
                                            'added_by'          => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryStock->create($inventoryStockDetails);

                $inventoryDetails = [
                                        'qr_code'      => $getInventory->qr_code ?? '',
                                        'article_no'   => $getInventory->article_no ?? '',
                                        'mfid'         => $getInventory->mfid ?? '',
                                        'selling_price' => $getInventory->selling_price ?? '',
                                    ];

                #Create Inventory History
                $inventoryDataHistory = [
                                            'slug'            => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'    => $getInventory->id ?? '',
                                            'type'            => 1 ?? '',
                                            'in_date'         => $this->slugServices->getCurrentDate() ?? '',
                                            'qty'             => $request->qty ?? '',
                                            'total_qty'       => $request->qty ?? '',
                                            'amount'          => $request->total_amount ?? '',
                                            'added_by'        => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryHistory->create($inventoryDataHistory);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Added Successfully !!',
                                            'data'         => $inventoryDetails
                                        ], $this->success_code);
            } else {

                $totalQty = $getInventoryDetails->qty + $request->qty ?? '';
                $restockData =  [
                                    'item_id'           => $request->item_id ?? '',
                                    'qty'               => $totalQty ?? '',
                                    #'mfid'              => $request->mfid ??'',
                                    'alert_level'       => $request->alert_level ?? '',
                                    'buying_price'      => $request->buying_price ?? '',
                                    'selling_price'     => $request->selling_price ?? '',
                                    'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                    'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                    'block_no'          => $request->block_no ?? '',
                                    'images'            => $request->article_image ?? '',
                                    'updated_by'        => $this->apiMaskedServices->userId() ?? '',
                                ];
                $this->inventory->whereId($getInventoryDetails->id)->update($restockData);

                $inventoryStockDetails = [
                                            'slug'              => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'      => $getInventoryDetails->id ?? '',
                                            'vendor_id'         => $getInventoryDetails->vendor_id ?? '',
                                            'bill_no'           => $request->bill_no ?? '',
                                            'article_no'        => $request->article_no ?? '',
                                            'qty'               => $request->qty ?? '',
                                            'alert_level'       => $request->alert_level ?? '',
                                            'buying_price'      => $request->buying_price ?? '',
                                            'selling_price'     => $request->selling_price ?? '',
                                            'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                            'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                            'block_no'          => $request->block_no ?? '',
                                            'total_amount'      => $request->total_amount ?? '',
                                            'stock_type'        => 2 ?? '',
                                            'added_by'          => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryStock->create($inventoryStockDetails);

                $inventoryDetails = [
                                        'qr_code'      => $getInventoryDetails->qr_code ?? '',
                                        'article_no'   => $getInventoryDetails->article_no ?? '',
                                        'mfid'         => $getInventoryDetails->mfid ?? '',
                                        'selling_price' => $request->selling_price ?? '',
                                    ];

                #Create Inventory History
                $inventoryDataHistory = [
                                            'slug'            => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'    => $getInventoryDetails->id ?? '',
                                            'type'            => 2 ?? '',
                                            'in_date'         => $this->slugServices->getCurrentDate() ?? '',
                                            'qty'             => $request->qty ?? '',
                                            'total_qty'       => $totalQty ?? '',
                                            'amount'          => round($request->selling_price * $totalQty, 2) ?? '',
                                            'added_by'        => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryHistory->create($inventoryDataHistory);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Restock Successfully !!',
                                            'data'         => $inventoryDetails
                                        ], $this->success_code);
            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Create Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }


    /**
     * @method Inventory article details
     * @param article no
     * @return article details
     */
    public function getArticle($inventoryId)
    {
        try {
            $getInventoryDetails = $this->inventory->whereId($inventoryId)->first();
            if (!empty($getInventoryDetails)) {
                $articleDetails = [
                                    'id'                => $getInventoryDetails->id ?? '',
                                    'vendor_id'         => $getInventoryDetails->vendor_id ?? '',
                                    'article_no'        => $getInventoryDetails->article_no ?? '',
                                    'item_id'           => $getInventoryDetails->getItem->name ?? '',
                                    'mfid'              => $getInventoryDetails->mfid ?? '',
                                    'qty'               => $getInventoryDetails->qty ?? '',
                                    'qr_code'           => $getInventoryDetails->qr_code ?? '',
                                    'alert_level'       => $getInventoryDetails->alert_level ?? '',
                                    'alert_status'      => $getInventoryDetails->alert_status ?? 0,
                                    'buying_price'      => $getInventoryDetails->buying_price ?? '',
                                    'selling_price'     => $getInventoryDetails->selling_price ?? '',
                                    'margin_by_time'    => $getInventoryDetails->margin_by_time ?? '',
                                    'margin_by_amount'  => $getInventoryDetails->margin_by_amount ?? '',
                                    'block_no'          => $getInventoryDetails->block_no ?? '',
                                    'article_image'     => json_decode($getInventoryDetails->images) ?? '',
                                    'basePath'          => $this->imageBaseurl ?? '',
                                ];
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Article Fetched Successfully !!',
                                            'data'         => $articleDetails
                                        ], $this->success_code);
            } else {
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Article Not Found !!',
                                        ], $this->error_code);
            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Article details Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }



    /**
     * @method Edit Inventory 
     * @param inventory id and article no
     * @return Edit Inventory
     */
    public function edit($inventoryId)
    {
        try {
            $getInventoryDetails = $this->inventory->select('id', 'mfid', 'item_id', 'qr_code', 'vendor_id', 'article_no', 'qr_code', 'images', 'alert_status')->whereId($inventoryId)->first();
            $inventoryDetails = [];
            foreach ($getInventoryDetails->inventoryStocks  as $stock) {
                $inventoryDetails[] = [
                                            'id'                => $stock->id ?? '',
                                            'inventory_id'      => $stock->inventory_id ?? '',
                                            'bill_no'           => $stock->bill_no ?? '',
                                            'qty'               => $stock->qty ?? '',
                                            'alert_level'       => $stock->alert_level ?? '',
                                            'buying_price'      => $stock->buying_price ?? '',
                                            'selling_price'     => $stock->selling_price ?? '',
                                            'margin_by_time'    => $stock->margin_by_time ?? '',
                                            'margin_by_amount'  => $stock->margin_by_amount ?? '',
                                            'block_no'          => $stock->block_no ?? '',
                                            'total_amount'      => $stock->total_amount ?? '',
                                        ];
            }
            return response()->json([
                                        'status_code'     => $this->success_code,
                                        'status'          => $this->success,
                                        'message'         => 'Inventory Fetched Successfully !!',
                                        'id'              => $getInventoryDetails->id,
                                        'vendor_id'       => $getInventoryDetails->vendor_id ?? '',
                                        'vendor_name'     => $getInventoryDetails->vendor->company_name ?? '',
                                        'article_no'      => $getInventoryDetails->article_no ?? '',
                                        'item_id'         => $getInventoryDetails->item_id ?? '',
                                        'item_name'       => $getInventoryDetails->getItem->name ?? '',
                                        'mfid'            => $getInventoryDetails->mfid ?? '',
                                        'qr_code'         => $getInventoryDetails->qr_code ?? '',
                                        'alert_level'     => $getInventoryDetails->alert_level ?? '',
                                        'alert_status'    => $getInventoryDetails->alert_status ?? '',
                                        'basePath'        => $this->imageBaseurl ?? '',
                                        'article_image'   => json_decode($getInventoryDetails->images),
                                        'data'            => $inventoryDetails,
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Edit Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Update Inventory 
     * @param
     * @return Update Inventory
     */
    public function update(InventoryUpdateRequest $request)
    {
        try {
            $getInventoryStockDetail = $this->inventoryStock->where([
                                                                        'id'           => $request->id,
                                                                        'inventory_id' => $request->inventory_id
                                                                    ])->first();
            $getInventoryDetail = $this->inventory->whereId($request->inventory_id)->first();

            $inventoryQty = $getInventoryDetail->qty - $getInventoryStockDetail->qty;
            $updatedQty = $inventoryQty + $request->qty;

            $updateData =  [
                                'vendor_id'         => $request->vendor_id ?? '',
                                'item_id'           => $request->item_id ?? '',
                                'article_no'        => ($getInventoryStockDetail->stock_type == 1) ? $request->article_no : $getInventoryDetail->article_no ?? '',
                                #'mfid'             => ($getInventoryStockDetail->stock_type == 1) ? $request->mfid : $getInventoryDetail->mfid ??'',
                                'qty'               => $updatedQty ?? '',
                                'alert_level'       => $request->alert_level ?? '',
                                'alert_status'      => $request->alert_status ?? 0,
                                'buying_price'      => $request->buying_price ?? '',
                                'selling_price'     => $request->selling_price ?? '',
                                'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                'block_no'          => $request->block_no ?? '',
                                'images'            => $request->article_image ?? '',
                                'updated_by'        => $this->apiMaskedServices->userId() ?? '',
                            ];
            $getInventoryDetail->update($updateData);

            $inventoryStockDetails = [
                                        'vendor_id'         => $request->vendor_id ?? '',
                                        'bill_no'           => $request->bill_no ?? '',
                                        'article_no'        => $request->article_no ?? '',
                                        'qty'               => $request->qty ?? '',
                                        'alert_level'       => $request->alert_level ?? '',
                                        'buying_price'      => $request->buying_price ?? '',
                                        'selling_price'     => $request->selling_price ?? '',
                                        'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                        'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                        'block_no'          => $request->block_no ?? '',
                                        'total_amount'      => $request->total_amount ?? '',
                                        'updated_by'        => $this->apiMaskedServices->userId() ?? '',
                                    ];
            $this->inventoryStock->whereId($request->id)->update($inventoryStockDetails);


            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Inventory Updated Successfully !!',
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Update Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Get Inventory article details
     * @param qrcode
     * @return Inventory article details
     */
    public function scanInventoryArticle($qrcode)
    {
        try {
            $getInventoryDetails = $this->inventory->where('qr_code', $qrcode)->first();
            if (!empty($getInventoryDetails)) {
                if($getInventoryDetails->status == 1){
                    $articleDetails = [
                                        'id'                => $getInventoryDetails->id ?? '',
                                        'vendor_id'         => $getInventoryDetails->vendor_id ?? '',
                                        'article_no'        => $getInventoryDetails->article_no ?? '',
                                        'item_id'           => $getInventoryDetails->item_id ?? '',
                                        'item_name'         => $getInventoryDetails->getItem->name ?? '',
                                        'mfid'              => $getInventoryDetails->mfid ?? '',
                                        'qty'               => $getInventoryDetails->qty ?? '',
                                        'qr_code'           => $getInventoryDetails->qr_code ?? '',
                                        'alert_level'       => $getInventoryDetails->alert_level ?? '',
                                        'alert_status'      => $getInventoryDetails->alert_status ?? 0,
                                        'buying_price'      => $getInventoryDetails->buying_price ?? '',
                                        'selling_price'     => $getInventoryDetails->selling_price ?? '',
                                        'margin_by_time'    => $getInventoryDetails->margin_by_time ?? '',
                                        'margin_by_amount'  => $getInventoryDetails->margin_by_amount ?? '',
                                        'block_no'          => $getInventoryDetails->block_no ?? '',
                                        'article_image'     => json_decode($getInventoryDetails->images) ?? '',
                                        'basePath'          => $this->imageBaseurl ?? '',
                                    ];
                    return response()->json([
                                                'status_code'  => $this->success_code,
                                                'status'       => $this->success,
                                                'message'      => 'Article Fetched Successfully !!',
                                                'data'         => $articleDetails
                                            ], $this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Article is Deactivated !!',
                                            ], $this->error_code);
                }
                
            } else {
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Article Not Found !!',
                                        ], $this->error_code);
            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Restock Article details Function" . $e->getMessage());
            return response()->json([
                'status_code'  => $this->error_code,
                'status'       => $this->error,
                'message'      => 'Something went wrong',
            ], $this->error_code);
        }
    }

    /**
     * @method Restock Inventory update
     * @param inventory details
     * @return Restock Inventory article
     */
    public function restock(InventoryRestockRequest $request)
    {
        try {
            $getInventoryDetails = $this->inventory->where('qr_code', $request->qr_code)->first();
            if (!empty($getInventoryDetails)) {
                $totalQty = $getInventoryDetails->qty + $request->qty ?? '';
                $restockData =  [
                                    'vendor_id'         => $getInventoryDetails->vendor_id ?? '',
                                    'item_id'           => $request->item_id ?? '',
                                    #'article_no'       => $request->article_no ??'',
                                    #'mfid'             => $request->mfid ??'',
                                    'qty'               => $totalQty ?? '',
                                    'alert_level'       => $request->alert_level ?? '',
                                    'alert_status'      => $request->alert_status ?? 0,
                                    'buying_price'      => $request->buying_price ?? '',
                                    'selling_price'     => $request->selling_price ?? '',
                                    'margin_by_time'    => $request->margin_by_time ?? '',
                                    'margin_by_amount'  => $request->margin_by_amount ?? '',
                                    'block_no'          => $request->block_no ?? '',
                                    'images'            => $request->article_image ?? '',
                                    'updated_by'        => $this->apiMaskedServices->userId() ?? '',
                                ];
                $this->inventory->whereId($getInventoryDetails->id)->update($restockData);

                $inventoryStockDetails = [
                                            'slug'              => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'      => $getInventoryDetails->id ?? '',
                                            'vendor_id'         => $getInventoryDetails->vendor_id ?? '',
                                            'bill_no'           => $request->bill_no ?? '',
                                            'article_no'        => $getInventoryDetails->article_no ?? '',
                                            'qty'               => $request->qty ?? '',
                                            'alert_level'       => $request->alert_level ?? '',
                                            'buying_price'      => $request->buying_price ?? '',
                                            'selling_price'     => $request->selling_price ?? '',
                                            'margin_by_time'    => round($request->margin_by_time, 2) ?? '',
                                            'margin_by_amount'  => round($request->margin_by_amount, 2) ?? '',
                                            'block_no'          => $request->block_no ?? '',
                                            'total_amount'      => $request->total_amount ?? '',
                                            'stock_type'        => 2 ?? '',
                                            'added_by'          => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryStock->create($inventoryStockDetails);

                #Create Inventory Restock History
                $inventoryDataHistory = [
                                            'slug'            => $this->slugServices->smallSlug() ?? '',
                                            'inventory_id'    => $getInventoryDetails->id ?? '',
                                            'type'            => 2 ?? '',
                                            'in_date'         => $this->slugServices->getCurrentDate() ?? '',
                                            'qty'             => $request->qty ?? '',
                                            'total_qty'       => $totalQty ?? '',
                                            'amount'          => round($totalQty * $request->selling_price, 2) ?? '',
                                            'added_by'        => $this->apiMaskedServices->userId() ?? '',
                                        ];
                $this->inventoryHistory->create($inventoryDataHistory);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Restock Successfully !!',
                                        ], $this->success_code);
            } else {
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Inventory Not Found!!',
                                        ], $this->error_code);
            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Restock Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Upload Images  
     * @param images
     * @return image url
     */
    public function uploadImage(InventoryImageRequest $request)
    {
        try {

            $imagePath = $this->uploadImage->uploadToS3($request->type, $request->article_image);

            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Image Uploded Successfully !!',
                                        'data'         => $imagePath,
                                        'basePath'     => $this->imageBaseurl ?? '',
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Upload Image Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Update the Inventory status
     * @param status, inventory id
     * @return response
     */
    public function updateStatus(Request $request)
    {
        try {
            $getInventoryDetails  = $this->inventory->whereId($request->id)->first();
            if (!empty($getInventoryDetails)) {
                $inventoryDetail = [
                                        'status'      => $request->status ?? 0,
                                        'updated_by'  => $this->apiMaskedServices->userId() ?? '',
                                    ];
                $getInventoryDetails->update($inventoryDetail);
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Status Updated Successfully !!',
                                        ], $this->success_code);
            } else {
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Inventory Not Found !!',
                                        ], $this->error_code);
            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Update Inventory Status Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Get Inventory History
     * @param inventory id
     * @return response
     */
    public function history(Request $request)
    {
        try {
                $startDate = $request->from;
                $endDate = $request->to;
                if(!empty($startDate) && !empty($endDate)){
                    $getInventoryHistoryDetails  = $this->inventoryHistory->where('inventory_id', $request->inventoryId)->latest();
                    $getInventoryHistoryDetails->where(function($getInventoryHistoryDetails) use ($startDate,$endDate){
                        $getInventoryHistoryDetails->whereDate('created_at', '>=', $startDate)
                                            ->whereDate('created_at', '<=', $endDate);
                    });
                }else{
                    #Get today history only
                    $getInventoryHistoryDetails  = $this->inventoryHistory->where('inventory_id', $request->inventoryId)->whereDate('created_at', Carbon::today())->latest();
                }
                $getInventoryHistoryDetails = $getInventoryHistoryDetails->paginate($request->per_page,['*'],'page',$request->page_no);
                
                $historyDetails = [];
                foreach ($getInventoryHistoryDetails as $getInventoryHistoryDetail) {
                    $historyDetails[] = [
                                            'id'         => $getInventoryHistoryDetail->id ?? '',
                                            'type'       => ($getInventoryHistoryDetail->type == 1) ? "ADDED" : ($getInventoryHistoryDetail->type == 2 ? "Restock" : ($getInventoryHistoryDetail->type == 3 ? "Dispatched" : ($getInventoryHistoryDetail->type == 4 ? "Good Return" : "Extra Fabric"))),
                                            'in_date'    => $getInventoryHistoryDetail->in_date ?? '',
                                            'out_date'   => $getInventoryHistoryDetail->out_date ?? '',
                                            'qty'        => $getInventoryHistoryDetail->qty ?? '',
                                            'total_qty'  => $getInventoryHistoryDetail->total_qty ?? '',
                                            'amount'     => $getInventoryHistoryDetail->amount ?? '',
                                            'customer_id' => ($getInventoryHistoryDetail->type == 3 && $getInventoryHistoryDetail->customer_id != Null) ? $getInventoryHistoryDetail->getCutomer->customer_id : "-" ?? '',
                                        ];
                }

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory History Fetched Successfully.',
                                            'data'         => $historyDetails
                                        ], $this->success_code);
            
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Inventory History Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Low Stock Inventory 
     * @param
     * @return Low Stock Inventory List
     */
    public function lowStock()
    {
        try {
            $getInventoryLowStocks  = $this->inventory->whereRaw('CAST(qty AS UNSIGNED) <= CAST(alert_level AS UNSIGNED)')->get();
            $lowStock = [];
            foreach ($getInventoryLowStocks as $getInventoryLowStock) {
                $lowStock[] =  [
                                    'id'          => $getInventoryLowStock->id ?? '',
                                    'qty'         => $getInventoryLowStock->qty ?? '',
                                    'article_no'  => $getInventoryLowStock->article_no ?? '',
                                    'alert_level' => $getInventoryLowStock->alert_level ?? '',
                                    'updated_at'  => Carbon::parse($getInventoryLowStock->updated_at ?? "")->format('d-m-y') ?? "",
                                    'images'      => json_decode($getInventoryLowStock->images) ?? '',
                                ];
            }
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Low Stock Inventory List !!',
                                        'data'         => $lowStock
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Low Inventory Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method In Out Inventory Transaction
     * @param
     * @return In Out Inventory Transaction List
     */
    public function inOutTransaction()
    {
        try {
            #$getTodayInventoryHistories = $this->inventoryHistory->whereDate('created_at', Carbon::today())->get();
            $getTodayInventoryHistories = $this->inventoryHistory->get();
            $getTodayInventoryHistories = $getTodayInventoryHistories->unique('inventory_id');
            if(count($getTodayInventoryHistories)){
                $inventoryHistory = [];
                foreach ($getTodayInventoryHistories as $getTodayInventoryHistory) {
    
                    $inventoryHistory[] = [
                                                'id'           => $getTodayInventoryHistory->id ?? '',
                                                'inventory_id' => $getTodayInventoryHistory->inventory_id ?? '',
                                                'mfid'         => $getTodayInventoryHistory->getInventory->mfid ?? '',
                                                'article_no'   => $getTodayInventoryHistory->getInventory->article_no ?? '',
                                                'image'        => json_decode($getTodayInventoryHistory->getInventory->images) ?? '',
                                            ];
                }
    
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory History List !!',
                                            'data'         => $inventoryHistory
                                        ], $this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Inventory History Found !!',
                                            'data'         => $inventoryHistory
                                        ], $this->error_code);
            }
            
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("In Out Inventory Transaction  Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Get Inventory list
     * @param
     * @return Inventory list
     */
    public function getInventoryWithQr()
    {
        try {
            $inventoryDetails = $this->inventory->select('id', 'mfid', 'article_no', 'qr_code')->latest()->get();

            $inventoryItemDetail = [];
            foreach ($inventoryDetails as $inventoryDetail) {
                $inventoryItemDetail[] = [
                                            'id'               => $inventoryDetail->id ?? '',
                                            'mfid'             => $inventoryDetail->mfid ?? '',
                                            'article_no'       => $inventoryDetail->article_no ?? '',
                                            'qr_code'          => $inventoryDetail->qr_code ?? '',
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Inventory Fetched Successfully !!',
                                        'data'               => $inventoryItemDetail,
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Inventory Qr List Function" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Get order by inventory item
     * @param item id
     * @return response
     */
    public function getItemByInventory(Request $request)
    {
        try {
            $inventoryQuery = DB::table('inventories')->select('inventories.id', 'inventories.qty', 'inventories.images', 'inventories.selling_price', 'inventories.mfid', 'inventories.article_no')->where('inventories.item_id', $request->id)->latest();
            $serachKey = $request->search;
            if ($serachKey) {
                $inventoryQuery->where(function ($inventoryQuery) use ($serachKey) {
                    $inventoryQuery->where('mfid', 'like', "%{$serachKey}%")
                        ->orWhere('article_no', 'like', "%{$serachKey}%")
                        ->orWhere('qty', 'like', "%{$serachKey}%")
                        ->orWhere('selling_price', 'like', "%{$serachKey}%");
                });
            }
            $inventoryDetails = $this->inventory->select('qty', 'selling_price', 'total_price')->where('item_id', $request->id)->get();
            $totalPrice       = $inventoryDetails->sum('total_price');
            $totalItems       = count($inventoryDetails);
            $totalQty         = $inventoryDetails->sum('qty');

            $getInventoryItems = $inventoryQuery->paginate($request->per_page, ['*'], 'page', $request->page_no);
            $inventoryItemDetails = [];
            foreach ($getInventoryItems as $getInventoryItem) {
                $inventoryItemDetails[] = [
                                                'id'            => $getInventoryItem->id ?? '',
                                                'mfid'          => $getInventoryItem->mfid ?? '',
                                                'article_no'    => $getInventoryItem->article_no ?? '',
                                                'selling_price' => $getInventoryItem->selling_price ?? '',
                                                'qty'           => $getInventoryItem->qty ?? '',
                                                'images'        => json_decode($getInventoryItem->images) ?? '',
                                            ];
            }
            return response()->json([
                                        'status_code'            => $this->success_code,
                                        'status'                 => $this->success,
                                        'message'                => 'Inventory Details Fetched Successfully',
                                        'inventoryItemDetails'   => $inventoryItemDetails,
                                        'totalPrice'             => $totalPrice ?? 0,
                                        'totalItems'             => $totalItems ?? 0,
                                        'totalQty'               => $totalQty ?? 0,
                                    ], $this->success_code);
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get inventory list on behalf of order item -" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }
    }

    /**
     * @method Get Article Hsn
     * @param 
     * @return response
     */
    public function getHsnForArtical()
    {
        try {
            $hsnCode =  $this->hsnCode->select('hsn')->get();
            $hsns =[];
            if (count($hsnCode) > 0) {
                foreach($hsnCode as $hsn){
                    $hsns[] =['hsn'=>$hsn->hsn];
                } 
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Hsn Code Fetced Successfully.',
                                            'data'         => $hsns
                                        ], $this->success_code);
            } else {
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No hsn code found.',
                                        ], $this->error_code);

            }
        } catch (\Throwable $e) {
            $this->logServices->createErrorLog("Get Hsn code for articles -" . $e->getMessage());
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong',
                                    ], $this->error_code);
        }

    }
}
