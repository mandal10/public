<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddTransportRequest;
use App\Http\Requests\Web\UpdateTransportRequest;
use App\Models\Transport;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class TransportController extends Controller
{

     # Bind LogServices
     protected $logServices;
     
     #Bind Transport Model
     protected $transport;

    #Bind authInfo Service
    protected $authInfo;

     protected $controller = "TransportController";

     public function __construct(LogServices $logServices,Transport $transport,AuthInfo $authInfo)
     {
        $this->logServices = $logServices;
        $this->transport   = $transport;
        $this->authInfo    = $authInfo;
     }
    /**
     * @method helps to get index page of transport (GET)
     * @param request
     * @return DataTable
     */
    public function index(Request $request)
    {
        try{
            $transportData = $this->transport->orderBy('created_at','DESC');
            if($request->ajax())
            {
                $transportListing = DataTables::of($transportData)
                ->editColumn('email',function($row){
                    return isset($row->email) ? $row->email : '---';
                })
                ->editColumn('contact',function($row){
                    return isset($row->contact) ? $row->contact : '---';
                })
                ->editColumn('address',function($row){
                    return isset($row->address) ? $row->address : '---';
                })
                ->addColumn('status', function($row) {
                    return '<label class="switch_togal">
                                       <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                       <span class="slider_togal round"></span>
                                   </label>';
                   })
                   ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a title="Edit" href="' . route('edit-transport', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['email','contact','address','status','action'])
                ->make(true);
                return $transportListing;
            }
            return view('Admin.Settings.transport.index');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' index() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get add page of transport (GET)
     * @param request
     * @return 
     */
    public function addTransport(Request $request)
    {
        try{
            return view('Admin.Settings.transport.add');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' index() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to store transport data (POST)
     * @param requestData
     * @return 
     */
    public function storeTransport(AddTransportRequest $request)
    {
        try{
             $transportData = [
                'slug'     => str()->random(15),
                'name'     => $request->name ?? null,
                'email'    => $request->email ?? null,
                'contact'  => $request->contact ?? null,
                'address'  => $request->address ?? null,
                'added_by' => $this->authInfo->getUserId() ?? Auth::user()->id,
             ];
             $createdSuccess = $this->transport->create($transportData);
             $notification = [
                'message'    => $createdSuccess ? 'Transport Data created successfully' : 'Something went wrong',
                'alert-type' => $createdSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $createdSuccess ? 200 : 400);
            return to_route('transport')->with($notification, $createdSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' index() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get edit page of transport (GET)
     * @param transportSlug
     * @return 
     */
    public function editTransport(Request $request,$transportSlug)
    {
        try{
            $data = $this->transport->firstWhere('slug',$transportSlug);
          
            if(!$data)
            {
                $notification = [
                    'message'    => 'Transport Data not found!!',
                    'alert-type' => 'error',
                ];
                return redirect()->back()->with($notification,400);
            }
            return view('Admin.Settings.transport.edit')->with(['data' => $data]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' index() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update transportData (POST)
     * @param slug
     * @return 
     */
    public function updateTransport($transportSlug,UpdateTransportRequest $request)
    {
        try{
           $data =  $this->transport->firstWhere('slug',$transportSlug);
           if(!$data)
           {
               $notification = [
                   'message'    => 'Transport Data not found!!',
                   'alert-type' => 'error',
               ];
               return redirect()->back()->with($notification,400);
           }
           $updateTransportData = [
                'name'       => $request->name ?? $data->name,
                'email'      => $request->email ?? $data->email,
                'contact'    => $request->contact ?? $data->contact,
                'address'    => $request->address ?? $data->address,
                'updated_by' => $this->authInfo->getUserId() ?? Auth::user()->id,
           ];
           $updateSuccess = $data->update($updateTransportData);

           $notification = [
            'message'    => $updateSuccess ? 'Transport Data updated successfully' : 'Something went wrong',
            'alert-type' => $updateSuccess ? 'success' : 'error'
        ];
        // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        return to_route('transport')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateTransport() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
       /**
     * @method (GET) helps to change Transport status
     * @param slug
     * @return response in json
     */
    public function changeStatus(Request $request){
        try{
                $slug = $request->transportSlug;
                if(isset($slug))
                {
                    $transport = $this->transport->where('slug', $slug)->first();
                    if ($transport) {
                                    $status = $transport->status == 0 ? 1 : 0;
                                    $transport->update(['status' => $status]);
                                    return response()->json(['success' => 'Status updated successfully'],200);
                                    } else {
                                        return response()->json(['error' => 'Transport data not found'],404);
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
}
