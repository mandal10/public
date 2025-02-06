<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddGarmentPrepRequest;
use App\Http\Requests\Web\UpdateGarmentPrepRequest;
use App\Models\GarmentPreparationTime;
use App\Models\Item;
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
    protected $item;

    # controller name
    protected $controller = "GarmentPrepController";

    public function __construct(GarmentPreparationTime $garmentPrep,LogServices $logServices,AuthInfo $authInfo,Item $item)
    {
        $this->garmentPrep  = $garmentPrep;
        $this->logServices  = $logServices;
        $this->authInfo     = $authInfo;
        $this->item         = $item;
    }
         /**
         * @method helps to get garment prep time index page(GET)
         * @param
         * @return
         */
        public function GarmentPrepDetails(Request $request)
        {
            try{
                $garmentPrepTimeData = $this->garmentPrep->with('getItem')->orderBy('id','DESC');
                if ($request->ajax()) {
                    $garmentPrepTimeData = DataTables::of($garmentPrepTimeData) 
                        ->addColumn ('action',function($row){
                            return '<div class="table_view_icon">
                                        <a href="' . route('edit-garment-prep', ['id' => $row->slug]) . '">
                                            <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                        </a>
                                    </div>';
                        })
                        ->rawColumns(['action'])
                        ->make(true);
                    return $garmentPrepTimeData;
                }
                return view('Admin.Settings.GarmentPrep.garment-prep-details')->with(['garmentPrepTimeData' => $garmentPrepTimeData]);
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
         * @method helps to get garment prep time add page(GET)
         * @param
         * @return
         */
        public function AddGarmentPrep()
        {
            try{
                $item = $this->item->get();
                if(!$item)
                {
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                        ];
                        return redirect()->back()->with($notification);
                }
                return view('Admin.Settings.GarmentPrep.add-garment-prep')->with(['items' => $item]);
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
         * @method helps to get garment prep time edit page(GET)
         * @param
         * @return
         */
        public function EditGarmentPrep($slug)
        {
            try{
                $garmentPrep = $this->garmentPrep->firstWhere(['slug'=> $slug]);
                $items       = $this->item->get();
                if(!$garmentPrep)
                {
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                        ];
                        return redirect()->back()->with($notification);
                }
                return view('Admin.Settings.GarmentPrep.edit-garment-prep')->with(['garmentPrep' => $garmentPrep,'items' => $items]);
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
     * @method helps to store garment prep time(POST)
     * @param
     * @return
     */
    public function storeGarmentPrep(AddGarmentPrepRequest $request)
    {
        try{
            $checkExistence = $this->garmentPrep->firstWhere(['item_id'=> $request->item_id]);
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
                'item_id'              => $request->item_id ?? '',
                'no_item'              => $request->no_item ?? '',
                'till_booked_date'     => $request->till_booked_date ?? '',
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $getmentPrepTime = $this->garmentPrep->create($data);
            $notification = [
                'message'    => $getmentPrepTime ? 'Garment preparation time created successfully' : 'Something went wrong',
                'alert-type' => $getmentPrepTime ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $getmentPrepTime ? 200 : 400);
            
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
                'item_id'              => $request->item_id ?? $garmentPrepTime->item_id,
                'no_item'              => $request->no_item ?? $garmentPrepTime->no_item,
                'till_booked_date'     => $request->till_booked_date ?? $garmentPrepTime->till_booked_date,
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $updateSuccess = $garmentPrepTime->update($data);
            $notification = [
                'message'    => $updateSuccess ? 'Garment preparation time updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            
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
