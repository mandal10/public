<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddMeasurementTimeRequest;
use App\Http\Requests\Web\UpdateMeasurementTimeRequest;
use App\Models\MeasurmentTime;
use App\Models\Role;
use App\Models\Tailor;
use App\Models\User;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class MeasurementTimeController extends Controller
{
    #Bind Garement prep model
    protected $measurementTime;

    #Bind LogServices
    protected $logServices;
 
    # Bind LogServices
    protected $authInfo;

    #Bind user Model
    protected $user;

    #Bind user Model
    protected $role;
 
    # controller name
    protected $controller = "MeasurementTimeController";
 
     public function __construct(MeasurmentTime $measurementTime,LogServices $logServices,AuthInfo $authInfo,User $user,Role $role)
     {
         $this->measurementTime  = $measurementTime;
         $this->logServices      = $logServices;
         $this->authInfo         = $authInfo;
         $this->user             = $user;
         $this->role             = $role;
     }

     /**
     * @method helps to get Measurement time Index page(GET)
     * @param
     * @return
     */
     public function Measurement(Request $request)
     {
         try{
             $measurementTime = $this->measurementTime->with('measurmentPerson')->orderBy('id','DESC');
             if ($request->ajax()) {
                 $measurementTime = DataTables::of($measurementTime) 
                     ->addColumn('measurement_person',function($row){
                        return isset($row->measurmentPerson) ? $row->measurmentPerson->name : 'NA';
                     })
                     ->editColumn('body_type',function($row){
                         return ($row->body_type == "UB") ? "Upper Body" : (($row->body_type == "LB") ? "Lower Body" : "Length");
                     })
                     ->addColumn ('action',function($row){
                         return '<div class="table_view_icon">
                                     <a title="Edit" href="' . route('edit-measurement', ['id' => $row->slug]) . '">
                                         <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                     </a>
                                 </div>';
                     })
                     ->rawColumns(['status','action','tailor_name'])
                     ->make(true);
                 return $measurementTime;
             }
             return view('Admin.Settings.Measurement.measurement');
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Measurement() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
     }
    /**
     * @method helps to get Measurement time Add page(GET)
     * @param
     * @return
     */
     public function AddMeasurement()
     {
        #tailor list is basically consisting the measurement persons names
        try{
            $measurementRoleId = $this->role->whereRaw('LOWER(name) = ?', ['measurement'])->value('id');
            $tailorList        = $this->user->where('role_id',$measurementRoleId)->get();
            return view('Admin.Settings.Measurement.add-measurement')->with(['tailorList' => $tailorList]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' AddMeasurement() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
     }

    /**
     * @method helps to get Measurement timeb Edit page(POST)
     * @param
     * @return
     */
     public function EditMeasurement($slug)
     {
             #tailor list is basically consisting the measurement persons names
         try{
              $measurementRoleId   =  $this->role->whereRaw('LOWER(name) = ?', ['measurement'])->value('id');
              $tailorList          =  $this->user->where('role_id',$measurementRoleId)->get();
              $measurementTimeData =  $this->measurementTime->with('measurmentPerson')->firstWhere(['slug' => $slug]);
              if(!$measurementTimeData)
              {
                  $notification = [
                      'message'    => 'An error occurred. Please try again later.',
                      'alert-type' => 'error'
                      ];
                      return redirect()->back()->with($notification);
              }
             return view('Admin.Settings.Measurement.edit-measurement')->with(['measurementTimeData' => $measurementTimeData,'tailorList' => $tailorList]);
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' EditMeasurement() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
     }

     /**
     * @method helps to store Measurement time(POST)
     * @param
     * @return
     */
    public function storeMeasurementTime(AddMeasurementTimeRequest $request)
    {
        try{
            $checkExistence = $this->measurementTime->firstWhere(['body_type'=> $request->body_type,'tailor_id' => $request->tailor_id]);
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
                'tailor_id'            => $request->tailor_id ?? '',
                'body_type'            => $request->body_type ?? '',
                'time'                 => $request->time ?? '',
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $measurementTimeCreated = $this->measurementTime->create($data);
            $notification = [
                'message'    => $measurementTimeCreated ? 'Measurement time created successfully' : 'Something went wrong',
                'alert-type' => $measurementTimeCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $measurementTimeCreated ? 200 : 400);
            return to_route('measurement')->with($notification, $measurementTimeCreated ? 200 : 400);
            
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeMeasurementTime() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to update Measurement time(POST)
     * @param
     * @return
     */
    public function updateMeasurementTime(UpdateMeasurementTimeRequest $request,$slug)
    {
        try{
            $getMeasurementTime = $this->measurementTime->firstWhere(['slug' => $slug]);
            if (!$getMeasurementTime) {
                return redirect()->back()->with([
                    'message' => 'Data not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $data = [
                'time'                 => $request->time ?? $getMeasurementTime->time,
                'added_by'             => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $updateSuccess = $getMeasurementTime->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Measurement Time updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('measurement')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateMeasurementTime() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
