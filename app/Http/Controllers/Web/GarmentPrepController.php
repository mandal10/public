<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddGarmentPrepRequest;
use App\Http\Requests\Web\UpdateGarmentPrepRequest;
use App\Models\GarmentPreparationTime;
use App\Models\Garments;
use App\Models\Item;
use App\Models\OrderItemStatus;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class GarmentPrepController extends Controller
{
    #Bind Garement prep model
    protected $garmentPrep;

    # Bind LogServices
     protected $logServices;

    # Bind LogServices
    protected $authInfo;

    # Bind Item Model
    protected $garment;

    #Bind Order Item Status Model
    protected $orderItemStatus;

    # controller name
    protected $controller = "GarmentPrepController";

    public function __construct(GarmentPreparationTime $garmentPrep,LogServices $logServices,AuthInfo $authInfo,Garments $garment,OrderItemStatus $orderItemStatus)
    {
        $this->garmentPrep     = $garmentPrep;
        $this->logServices     = $logServices;
        $this->authInfo        = $authInfo;
        $this->garment         = $garment;
        $this->orderItemStatus = $orderItemStatus;
    }
         /**
         * @method helps to get garment prep time index page(GET)
         * @param
         * @return
         */
        public function GarmentPrepDetails(Request $request)
        {
            try{
                $garmentPrepTimeData = $this->garmentPrep->with('getGarment','getGarment.itemDetail')->orderBy('id','DESC');
                // dd($garmentPrepTimeData->get());
                if ($request->ajax()) {
                    $garmentPrepTimeData = DataTables::of($garmentPrepTimeData) 
                    ->addColumn('status', function($row) {
                        return '<label class="switch_togal">
                                           <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                           <span class="slider_togal round"></span>
                                       </label>';
                       })
                       ->editColumn('till_booked_date', function($row) {
                        return date('d-m-Y',strtotime($row->till_booked_date)) ?? 0;
                       })
                       ->addColumn('blocked_date_by_system',function($row){
                        $item_Ids = $row->getGarment->itemDetail->pluck('id')->toArray();
                        $garmentCount = $this->orderItemStatus->whereIn('item_id',$item_Ids)->whereBetween('item_current_status',[1,7])->count();
                        $numberOfDays = $garmentCount / $row->total_garment ;

                        $ceilValueOfNumberOfDays = ceil($numberOfDays);
                        $currentDate = now();
                        $blockedDate = $currentDate->addDays($ceilValueOfNumberOfDays + 1);
                    
                         return date('d-m-Y',strtotime($blockedDate)) ?? 0;
                       })
                        ->addColumn ('action',function($row){   
                            return '<div class="table_view_icon">
                                        <a title="Edit" href="' . route('edit-garment-prep', ['id' => $row->slug]) . '">
                                            <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                        </a>
                                    </div>';
                        })
                        ->rawColumns(['action','status','blocked_date_by_system'])
                        ->make(true);
                    return $garmentPrepTimeData;
                }
                return view('Admin.Settings.GarmentPrep.garment-prep-details')->with(['garmentPrepTimeData' => $garmentPrepTimeData]);
            }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' GarmentPrepDetails() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
         /**
         * @method helps to get garment prep time add page(GET)
         * @param
         * @return
         */
        public function AddGarmentPrep()
        {
            try{
                $garment = $this->garment->get();
                if(!$garment)
                {
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                        ];
                        return redirect()->back()->with($notification);
                }
                return view('Admin.Settings.GarmentPrep.add-garment-prep')->with(['items' => $garment]);
            }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' AddGarmentPrep() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
        /**
         * @method helps to get garment prep time edit page(GET)
         * @param
         * @return
         */
        public function EditGarmentPrep($slug)
        {
            try{
                $garmentPrep = $this->garmentPrep->firstWhere(['slug'=> $slug]);
                $garments       = $this->garment->get();
                if(!$garmentPrep)
                {
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                        ];
                        return redirect()->back()->with($notification);
                }
                return view('Admin.Settings.GarmentPrep.edit-garment-prep')->with(['garmentPrep' => $garmentPrep,'items' => $garments]);
            }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' EditGarmentPrep() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
    /**
     * @method helps to store garment prep time(POST)
     * @param
     * @return
     */
    public function storeGarmentPrep(AddGarmentPrepRequest $request)
    {
        try{
            $checkExistence = $this->garmentPrep->firstWhere(['garment_id'=> $request->garment_id]);
            if($checkExistence)
            {
                $notification = [
                    'message'    =>  'Already created',
                    'alert-type' =>   'error',
                ];
                return redirect()->back()->with($notification,400);
            }
            $data = [
                'slug'                 => str()->random(10),
                'garment_id'           => $request->garment_id ?? '',
                'total_garment'        => $request->total_garment ?? '',
                'till_booked_date'     => $request->till_booked_date ?? '',
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $getmentPrepTime = $this->garmentPrep->create($data);
            $notification = [
                'message'    => $getmentPrepTime ? 'Garment preparation time created successfully' : 'Something went wrong',
                'alert-type' => $getmentPrepTime ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $getmentPrepTime ? 200 : 400);
            return to_route('garment-prep-details')->with($notification, $getmentPrepTime ? 200 : 400);
            
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeGarmentPrep() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update garment prep time(POST)
     * @param
     * @return
     */
    public function updateGarmentPrepTime(UpdateGarmentPrepRequest $request,$slug)
    {
        try{
            $garmentPrepTime = $this->garmentPrep->firstWhere(['slug' => $slug]);
            if(!$garmentPrepTime)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            $data = [
                'garment_id'           => $request->garment_id ?? $garmentPrepTime->garment_id,
                'total_garment'        => $request->total_garment ?? $garmentPrepTime->total_garment,
                'till_booked_date'     => $request->till_booked_date ?? $garmentPrepTime->till_booked_date,
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $updateSuccess = $garmentPrepTime->update($data);
            $notification = [
                'message'    => $updateSuccess ? 'Garment preparation time updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('garment-prep-details')->with($notification, $updateSuccess ? 200 : 400);
            
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateGarmentPrepTime() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

      /**
     * @method helps to change Status of garment prep detail
     * @param 
     * @return response in json
     */
    public function changeGarmentPrepStatus(Request $request)
    {
        try{
            $slug = $request->garmentPrepSlug;
            if(isset($slug))
            {
                $garmentPrep = $this->garmentPrep->where('slug', $slug)->first();
                if ($garmentPrep) {
                                $status = $garmentPrep->status == 1 ? 0 : 1;
                                $garmentPrep->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Garment prep data not found'],404);
                                }
            }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeGarmentPrepStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
