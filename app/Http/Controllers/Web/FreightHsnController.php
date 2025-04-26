<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\FreightHsnAddRequest;
use App\Http\Requests\UpdateFreightHsnRequest;
use App\Http\Requests\Web\AddFreightHsnRequest;
use App\Http\Requests\Web\AddHsnRequest;
use App\Http\Requests\Web\UpdateFreightHsnRequests;
use App\Models\FreightAmount;
use App\Models\HsnCode;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class FreightHsnController extends Controller
{
    #Bind FreightAmount model
    protected $freightAmount;

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "FreightHsnController";

    #Bind AuthInfo Service
    protected $authInfo;

    #Bind hsn code model
    protected $hsnCode;

    public function __construct(FreightAmount $freightAmount,LogServices $logServices,AuthInfo $authInfo,HsnCode $hsnCode)
    {
        $this->freightAmount = $freightAmount;
        $this->logServices   = $logServices;
        $this->authInfo      = $authInfo;
        $this->hsnCode       = $hsnCode;
    }
     /**
     * @method helps to get index page of freight hsn (GET)
     * @param
     * @return 
     */
        public function indexHsn(Request $request)
        {
            try{
                $freightAmount = $this->freightAmount->orderBy('id','DESC');
                if ($request->ajax()) {
                    $freightHsn = DataTables::of($freightAmount)
                        ->addColumn('status', function($row) {
                        return '<label class="switch_togal">
                                            <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                            <span class="slider_togal round"></span>
                                        </label>';
                        })
                        ->addColumn ('action',function($row){
                            return '<div class="table_view_icon">
                                        <a title="Edit" href="' . route('edit-freight-hsn', ['id' => $row->slug]) . '">
                                            <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                        </a>
                                    </div>';
                        })
                        ->rawColumns(['status','action'])
                        ->make(true);
                    return $freightHsn;
                }
            return view('Admin.Settings.FreightHsn.freightHsnIndex');
            }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' indexHsn() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
        /**
         * @method helps to get add page of freight hsn (GET)
         * @param
         * @return 
         */
        public function addHsn()
        {
            return view('Admin.Settings.FreightHsn.freightHsnAdd');
        }
        /**
         * @method helps to get the edit page of freight hsn(GET)
         * @param
         * @return 
         */
        public function editHsn($slug)
        {
            try{
                $freightHsn = $this->freightAmount->firstWhere('slug',$slug);
                if(!$freightHsn)
                {
                    return redirect()->back()->with([
                        'message' => 'freightHsn not found',
                        'alert-type' => 'error'
                    ], 404);
                }
                return view('Admin.Settings.FreightHsn.freightHsnEdit')->with(['freightHsn' => $freightHsn]);
                }catch(\Throwable $e)
                {
                    $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' editHsn() function','MFD_Web');
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
                }
        }
    /**
     * @method helps to store freight hsn(POST)
     * @param
     * @return 
     */
    public function storeHsn(AddFreightHsnRequest $request)
    {
        try{
            $data = [
                    'slug'       => str()->random(10), 
                    'hsn'        => $request->hsn ?? null,
                    'percent'    => $request->percent ?? 0,
                    'added_by'   => $this->authInfo->getUserId() ?? Auth::user()->id,
                   ];
            $freightCreated = $this->freightAmount->create($data);
            $notification = [
                'message'    => $freightCreated ? 'freight hsn created successfully' : 'Something went wrong',
                'alert-type' => $freightCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $freightCreated ? 200 : 400);
            return to_route('freight-hsn')->with($notification, $freightCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeHsn() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to change status of freight hsn(POST)
     * @param
     * @return 
     */
    public function changeStatus(Request $request)
    {
        try{
            $slug = $request->freightSlug;
            if(isset($slug))
            {
                $freightHsn = $this->freightAmount->firstWhere('slug', $slug);
                if ($freightHsn) {
                                $status = $freightHsn->status == 0 ? 1 : 0;
                                $freightHsn->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'freightHsn not found'],404);
                                }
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
     * @method helps to update freight hsn(POST)
     * @param
     * @return 
     */
    public function updateHsn(UpdateFreightHsnRequests $request,$slug)
    {
        try{
            $getFreight = $this->freightAmount->firstWhere('slug',$slug);
            if (!$getFreight) {
                return redirect()->back()->with([
                    'message' => 'freightHsn not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $data = [
                'hsn'                     => $request->hsn ?? $getFreight->hsn,
                'percent'                 => $request->percent ?? $getFreight->percent,
            ];
            $updateSuccess = $getFreight->update($data);
            $notification = [
                'message'    => $updateSuccess ? 'freightHsns updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('freight-hsn')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateHsn() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get index of hsn (GET)
     * @param
     * @return 
     */
    public function hsnIndex(Request $request)
    {
        try{
            $hsnCodes = $this->hsnCode::query();
            if($request->ajax())
            {
                $hsnCodeData = DataTables::of($hsnCodes)
                                           ->addColumn('action',function($row){
                                            return  '<div class="table_view_icon">
                                                        <a title="Edit" href="' . route('add-update', ['id' => $row->slug]) . '">
                                                            <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                                        </a>
                                                    </div>';
                                           })
                                           ->rawColumns(['action'])
                                           ->make(true);
                return $hsnCodeData;
            }
            return view('Admin.Settings.hsn.index');
         }
      catch(\Exception $e)
      {
          $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' addOrUpdate() function','MFD_Web');
          $notification = [
              'message'    => 'An error occurred. Please try again later.',
              'alert-type' => 'error'
          ];
          return redirect()->back()->with($notification);
      }
    }

    /**
     * @method helps to add or update the hsn data(GET,POST)
     * @param request
     * @return 
     */
    public function addOrUpdate(Request $request,$hsnSlug = null)
    {
        try{
            #for add
            if($request->isMethod('POST') && $hsnSlug)
            {
                $hsnCodeIs =  $this->hsnCode->firstWhere('slug',$hsnSlug); 
                if ($hsnCodeIs && $hsnCodeIs->hsn != $request->hsn) {
                    $rules = [
                        'hsn'  => 'required|unique:hsn_codes,hsn|regex:/^[A-Za-z0-9 ]+$/',
                    ];
                }else{
                    $rules = [
                        'hsn'  => 'required|regex:/^[A-Za-z0-9 ]+$/',
                    ];
                }
                $validator = Validator::make($request->all(),$rules);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                if(!$hsnCodeIs)
                {
                    $notification = [
                        'alert-type' => "error",
                        'message'    => "Hsn code not found!!"
                    ];
                    return redirect()->back()->with($notification);
                }
                $data = [
                    'hsn'          => $request->hsn ?? $hsnCodeIs->hsn,
                    'updated_by'   => $this->authInfo->getUserId() ?? Auth::user()->id,
                ];
                $hsnCodeUpdated = $hsnCodeIs->update($data);
                $notification = [
                    'message'    => $hsnCodeUpdated ? 'Hsn code updated successfully' : 'Something went wrong',
                    'alert-type' => $hsnCodeUpdated ? 'success' : 'error'
                ];
                // return redirect()->back()->with($notification, $hsnCodeUpdated ? 200 : 400);
                return to_route('hsn')->with($notification, $hsnCodeUpdated ? 200 : 400);

            }
               #for update
            else if($request->isMethod('POST') && !isset($hsnSlug))
            {
                $validator = Validator::make($request->all(), [
                    'hsn'  => 'required|unique:hsn_codes,hsn|regex:/^[A-Za-z0-9 ]+$/',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                $data = [
                    'slug'       => str()->random(15),
                    'hsn'        => $request->hsn ?? '',
                    'added_by'   => $this->authInfo->getUserId() ?? Auth::user()->id,
                ];
                $hsnCodeCreated =  $this->hsnCode->create($data);
                $notification = [
                    'message'    => $hsnCodeCreated ? 'Hsn code created successfully' : 'Something went wrong',
                    'alert-type' => $hsnCodeCreated ? 'success' : 'error'
                ];
                // return redirect()->back()->with($notification, $hsnCodeCreated ? 200 : 400);
                return to_route('hsn')->with($notification, $hsnCodeCreated ? 200 : 400);
            }
            #for view
            else{
                $hsnCodes = $this->hsnCode::query()->orderBy('id','DESC');
                if($request->ajax())
                {
                    $hsnCodeData = DataTables::of($hsnCodes)
                                               ->addColumn('action',function($row){
                                                return  '<div class="table_view_icon">
                                                            <a title="Edit" href="' . route('add-update', ['id' => $row->slug]) . '">
                                                                <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                                            </a>
                                                        </div>';
                                               })
                                               ->rawColumns(['action'])
                                               ->make(true);
                    return $hsnCodeData;
                }
                if($request->isMethod('GET') && $hsnSlug)
                {
                    $hsnCodeIs =  $this->hsnCode->firstWhere('slug',$hsnSlug); 
                    return view('Admin.Settings.hsn.add')->with(['hsnCodeIs' => $hsnCodeIs]);
                }else{
                    return view('Admin.Settings.hsn.add');
                }
            }
        }
        catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' addOrUpdate() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
