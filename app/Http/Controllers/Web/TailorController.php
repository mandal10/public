<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Tailor;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TailorController extends Controller
{
    use StatusTrait;
     # Bind Tailor Model
     protected $tailor;

    # Bind LogServices
    protected $logServices;

     protected $controller = "TailorController";

     public function __construct(Tailor $tailor,LogServices $logServices)
     {
        $this->tailor      = $tailor;
        $this->logServices = $logServices;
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
                                     <a title="Edit" class="view_icon_table" title="View" onclick="addExtraAmount(\''.$row->slug.'\',\''.$row->extra_amount.'\')">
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
            $slug   = $request->slugg;
            $tailor = $this->tailor->firstWhere(['slug' => $slug]);
            if (!$tailor) {
                return redirect()->back()->with([
                    'message'    => 'Tailor not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $data = [
                'extra_amount' => $request->extra_amount ?? $tailor->extra_amount,
            ];
            $updateSuccess = $tailor->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Amount updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            
          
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

}
