<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Tailor;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PDO;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class TailorController extends Controller
{
    use StatusTrait;

    # Bind Tailor Model
    protected $tailor;

    #Bind UploadImage service
    protected $upload;

    # initialize s3
    protected $s3;

    # Bind LogServices
    protected $logServices;

    #Bind authInfo Serviec
    protected $authInfo;

    protected $controller = "TailorController";

    public function __construct(Tailor $tailor,LogServices $logServices,UploadImage $upload,AuthInfo $authInfo)
    {
        $this->tailor      = $tailor;
        $this->logServices = $logServices;
        $this->s3          = Storage::disk('s3');
        $this->upload      = $upload;
        $this->authInfo    = $authInfo;
    }

       /**
     * @method get tailor index page (GET)
     * @param
     * @return 
     */
     public function TailorList(Request $request)
     {
         try{
             $tailorData = $this->tailor->orderBy('id','DESC');
             if(isset($request->fromDate) && isset($request->toDate))
             {   
                 $tailorData = $tailorData->whereDate('created_at', '>=',$request->fromDate)
                                            ->whereDate('created_at','<=',$request->toDate);
             }
             if ($request->ajax()) {
                 $garments = DataTables::of($tailorData) 
                 ->editColumn('avtar', function($row) {
                                if(!empty($row->avtar))
                                {
                                    $avatarUrl = $this->imageBaseurl.$row->avtar;
                                   return  '<img src="'.$avatarUrl.'" alt="Avatar" onclick="imageEnlarge(this.src)" class="img-fluid" style="width: 40px; height: 40px;border-radius: 50%;cursor:pointer"/>';
                                }else{
                                    return false;
                                }
                            })
                    ->editColumn('adhaar_img', function($row) {
                        if(!empty($row->avtar))
                        {
                            $avatarUrl = $this->imageBaseurl.$row->adhaar_img;
                            return  '<img src="'.$avatarUrl.'" alt="Avatar" onclick="imageEnlarge(this.src)" class="img-fluid" style="width: 40px; height: 40px;border-radius: 50%;cursor:pointer"/>';
                        }else{
                            return false;
                        }
                    })
                     ->addColumn('status', function($row) {
                      return '<label class="switch_togal">
                                         <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                         <span class="slider_togal round"></span>
                                     </label>';
                     })
                     ->addColumn ('action',function($row){
                         return '<div class="table_view_icon">
                                     <a title="Edit Extra Amount" class="view_icon_table" title="View" onclick="addExtraAmount(\''.$row->slug.'\',\''.$row->extra_amount.'\')">
                                      <i style="color:black;cursor:pointer;" class="fas fa-rupee-sign"></i>
                                     </a>
                                        <a title="Edit" class="view_icon_table" title="View" onclick="EditModal(\''.$row->slug.'\',\''.$row->extra_amount.'\')">
                                         <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                     </a>
                                 </div>';
                     })
                     ->rawColumns(['status','action','avtar','adhaar_img'])
                     ->make(true);
                 return $garments;
             }
             return view('Admin.Settings.Tailor.tailor-list');
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' TailorList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
     }
    /**
     * @method change tailor status (GET)
     * @param
     * @return 
     */
    public function changeTailorStatus(Request $request)
    {
        try{
            $slug = $request->tailorSlug;
            if(isset($slug))
            {
                $tailor = $this->tailor->where('slug', $slug)->first();
                if ($tailor) {
                                $status = $tailor->status == 0 ? 1 : 0;
                                $tailor->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Tailor not found'],404);
                                }
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeTailorStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method Edit Tailor Extra Amount (POST)
     * @param
     * @return 
     */
    public function editExtraAmount(Request $request)
    {
        try{
            $slug   = $request->tailorSlug;
            $tailor = $this->tailor->firstWhere(['slug' => $slug]);
            if (!$tailor) {
                return redirect()->back()->with([
                    'message'    => 'Tailor not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $data = [
                'extra_amount' => $request->extraAmount ?? $tailor->extra_amount,
            ];
            $updateSuccess = $tailor->update($data);
            if($updateSuccess)
            {
                return response()->json(['success' => 'Tailor Extra Amount updated successfully','status' => true],200);
            }else{
                return response()->json(['error' => 'Something went wrong','status' => false],400);
            }          
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' editExtraAmount() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to fetch data using tailor slug (GET)
     * @param request
     * @return json response
     */
        public function getTailorInfo(Request $request)
        {
            try{
               $tailorInfo = $this->tailor->firstWhere('slug',$request->tailorSlug);
               if(!$tailorInfo)
               {
                     return response()->json(['error' => 'Tailor not found','status' => false],404);
               }
               return response()->json(['success' => 'Tailor found successfully','status' => true,'data' => $tailorInfo],200);
            }catch(Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getTailorInfo() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
    /**
     * @method helps to update tailor info (POST)
     * @param request
     * @return json response
     */
    public function updateTailorData(Request $request){
        try{

            $getTailor = $this->tailor->firstWhere('slug', $request->slugg);
            if (!$getTailor) {
                return response()->json(['error' => 'Tailor not found','status' => false],404);
            }
            $avtar = $getTailor->avtar;
            if ($request->hasFile('profile')) {
                if ($avtar && $avtar != '' && $this->s3->exists($avtar)) {
                    $this->s3->delete($avtar);
                }
                $avtar = $this->upload->uploadToS3('profile', $request->file('profile')) ?? '';
            }
            $aadharImage = $getTailor->adhaar_img;
            if ($request->hasFile('aadhar_profile')) {
                if ($aadharImage && $aadharImage != '' && $this->s3->exists($aadharImage)) {
                    $this->s3->delete($aadharImage);
                }
                $aadharImage = $this->upload->uploadToS3('AadharImage', $request->file('aadhar_profile')) ?? '';
            }
            $data = [
                    'name'       => $request->name ?? $getTailor->name,
                    'contact'    => $request->phone ?? $getTailor->contact,
                    'adhaar'     => $request->a_number ?? $getTailor->adhaar,
                    'pan'        => $request->p_number ?? $getTailor->pan,
                    'avtar'      => $avtar ?? $getTailor->avtar,
                    'adhaar_img' => $aadharImage ??  $getTailor->adhaar_img,
                    'machine_no' => $request->mac_num ?? $getTailor->machine_no,
                    'updated_by' => $this->authInfo->getUserId() ?? Auth::user()->id
            ];
            $updateSuccess = $getTailor->update($data);
            if($updateSuccess)
            {
                return response()->json(['success' => 'Tailor info updated successfully','status' => true],200);
            }else{
                return response()->json(['error' => 'Something went wrong','status' => false],400);
            }
        }catch(Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateTailorData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

}
