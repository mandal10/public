<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\Item;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InventoryReportController extends Controller
{
    use StatusTrait;
    # Bind Item Model
    protected $item;

    # Bind LogServices
    protected $logServices;

    # Bind Inventory Model
    protected $inventory;

    # Bind Inventory History model
    protected $inventoryHistory;

    #Bind Controller name
    protected $controller = "InventoryReportController";

    public function __construct(Item $item,LogServices $logServices,Inventory $inventory,InventoryHistory $inventoryHistory)
    {
        $this->item             = $item;
        $this->logServices      = $logServices;
        $this->inventory        = $inventory;
        $this->inventoryHistory = $inventoryHistory;
    }
    /**
     * @method helps to get inventory report page(GET)
     * @param
     * @return 
     */
    public function ReportInventory(Request $request)
    {
        try{
            $items = $this->item->with('inventories')
                                ->withSum('inventories as total_qty', 'qty')
                                ->withSum('inventories as stock_amount_value','total_price')
                                ->withCount('inventories as total_count');

                if ($request->ajax()) {
                $inventoryReport = DataTables::of($items)
                ->addColumn('total_qty',function($row){
                    return isset($row->total_qty) ? $row->total_qty : '---';
                })
                ->addColumn('stock_amount_value',function($row){
                    return isset($row->stock_amount_value) ? $row->stock_amount_value : '---';
                })
                ->addColumn('total_count',function($row){
                    return $row->total_count;
                })
                ->addColumn ('action',function($row){
                return '<div class="table_view_icon">
                            <a class="view_icon_table" title="View" href="' . route('inventory-report-list', ['id' => $row->slug]) . '">
                                <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                            </a>
                        </div>';
                })
                ->rawColumns(['action','total_count','total_qty','total_price'])
                    ->make(true); 
                    return $inventoryReport;
                }
            return view('Admin.Reports.Inventory.inventory-report')->with(['items' => $items->get()]);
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
     * @method helps to get inventory list page(GET)
     * @param
     * @return 
     */
    public function ReportInventoryList(Request $request,$slug)
    {
        try{
            $getItem               = $this->item->whereSlug($slug)->select('id','name')->first();
            $getAllInventoryRecord = $this->inventory->with('vendor','inventoryStocks')->withSum('inventoryStocks as total_qty', 'qty')->where('item_id', $getItem->id);
                if(isset($request->fromDate) && isset($request->toDate))
                {   
                    $getAllInventoryRecord = $getAllInventoryRecord->whereBetween('created_at', [$request->fromDate, $request->toDate]);
                }
                if ($request->ajax()) {
                $inventoryReport = DataTables::of($getAllInventoryRecord)
                                    ->addColumn('total_qty',function($row){
                                        return isset($row->total_qty) ? $row->total_qty : '---';
                                    })
                                    ->addColumn ('action',function($row){
                                    return '<div class="table_view_icon">
                                                <a class="view_icon_table" title="View" href="' . route('inventory-report-fabric-list', ['id' => $row->slug]) . '">
                                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                                </a>
                                            </div>';
                                    })
                                    ->with(['item_name' => isset($getItem) ? $getItem->name : 'Item'])
                                    ->rawColumns(['action','total_qty'])
                                        ->make(true);
                                        return $inventoryReport;
                                    }
                return view('Admin.Reports.Inventory.inventory-report-list')->with(['inventoryRecord' => $getAllInventoryRecord->get(),'getItem' => $getItem]);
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
     * @method helps to get inventory history page(GET)
     * @param
     * @return 
     */
    public function ReportInventoryFabricList($slug,Request $request)
    {
        try{
            $inventory          = $this->inventory->with('item')->firstWhere(['slug' => $slug]);
            $inventoryHistories = $this->inventoryHistory->where(['inventory_id' => $inventory->id])->get();
                if ($request->ajax()) {
                $inventoryReport = DataTables::of($inventoryHistories)
                ->editColumn('in_date',function($row){
                    if(isset($row->in_date) && $row->in_date != '')
                    {
                        return $row->in_date;
                    }else{
                        return "-----";
                    }
                })->editColumn('out_date',function($row){
                    if(isset($row->out_date) && $row->out_date != '')
                    {
                        return $row->out_date;
                    }else{
                        return "-----";
                    }
                })
                ->with(['back_slug' => $inventory->item->slug,'fabric_id' => $inventory->article_no,'item_name' => $inventory->item->name])
                ->rawColumns(['action','out_date','in_date'])
                    ->make(true);
                    return $inventoryReport;
                }
                return view('Admin.Reports.Inventory.inventory-report-fabric-list')->with(['inventory' => $inventory]);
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
}
