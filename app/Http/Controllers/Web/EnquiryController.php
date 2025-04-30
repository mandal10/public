<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Role;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EnquiryController extends Controller
{
    use StatusTrait;

    #Bind Enquiry Model
    protected $enquiry;

    # Bind User Model
    protected $role;

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "EnquiryController";

    public function __construct(LogServices $logServices,Role $role,Enquiry $enquiry)
    {
        $this->enquiry     = $enquiry;
        $this->logServices = $logServices;
        $this->role        = $role;
    }

    /**
     * @method helps to get enquiry page(GET)
     * @param 
     * @return view
     */
    public function Enquiry(Request $request)
    {
        try{
               $searchValue = $request->input('search.value');    
               $enquiries   = $this->enquiry->with('getUser');
               if($searchValue == 'r')
               {
                    $enquiries = $enquiries->where('status',1);
               }
               if($searchValue == 'p')
               {
                $enquiries = $enquiries->where('status',0);
               }
                if ($request->ajax()) {
                    $enquiryData = DataTables::of($enquiries)
                    ->addColumn ('user_name',function($row){
                    return $row->getUser->name;
                })
                ->addColumn ('user_role',function($row){
                   $roleData = $this->role->where(['id'=> $row->getUser->role_id])->first();
                   return $roleData->name;
                  })
                  ->editColumn('status', function($row) {
                    if ($row->status == 0) {
                        return '<p class="panding_status cur_set"  onclick="changeStatus(\''.$row->slug.'\')">Pending</p>';
                    } else {
                        return '<p class="paid_status cur_set" onclick="changeStatus(\''.$row->slug.'\')">Resolved</p>';
                    }
                })
                ->editColumn('enq_photo', function($row) {
                    if (isset($row->enq_photo) && !empty($row->enq_photo)) {
                        $images = json_decode($row->enq_photo, true);
                        $imageHtml = '<div class="Trial_Image set_img">';
                        if(sizeof($images) > 0)
                        {
                            foreach ($images as $item) {
                                $imageHtml .= '<img class="Design_Image_td" src="' . $this->imageBaseurl . $item . '" alt="Design Image" onclick="imageEnlarge(this.src)" style="cursor: pointer" >';
                            }
                            $imageHtml .= '</div>';
                            return $imageHtml;
                        }else{
                            return "No Images";
                        }
                    } else {
                        return "No Images";
                    }                    
                })
                ->editColumn('created_at', function($row) {
                    return date('d-m-Y', strtotime($row->created_at));
                })
                ->editColumn('enq_audio',function($row){
                    if (isset($row->enq_audio) && !empty($row->enq_audio)) {
                        $audios = json_decode($row->enq_audio, true);
                        $audioHtml = '<div class="audio_enq">';
                        if(sizeof($audios) > 0)
                        {
                            foreach ($audios as $index => $item) {
                                $audioHtml .= '<audio id="track'.$index.'"><source src="' . $this->imageBaseurl . $item . '" type="audio/mpeg" /></audio>';
                                $audioHtml .= '<div id="player-container">
                                                                     <div onclick="playAudio(\''.$index.'\',this)" class="play" style="color:white;cursor:pointer !important;">.</div>
                                                                 </div>';
                            }
                            $audioHtml .= '</div>';
                            return $audioHtml;
                        }else{
                            return "No Voice Notes";                        }
                    } else {
                        return "No Voice Notes";
                    }   
                })
                ->rawColumns(['user_name','user_role','status','enq_photo','enq_audio','created_at'])
                    ->make(true);
                    return $enquiryData;
                }
             return view('Admin.Enquiry.enquiry');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Enquiry() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to change enquiry status(GET)
     * @param 
     * @return view
     */
    public function changeStatus(Request $request)
    {
        try{
            $slug = $request->enquirySlug;
            if(isset($slug))
            {
                $enquiries = $this->enquiry->firstWhere('slug', $slug);
                if ($enquiries) {
                                $status = $enquiries->status == 0 ? 1 : 0;
                                $enquiries->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Enquiry not found'],404);
                                }
            }
        }catch(\Throwable $e)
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
