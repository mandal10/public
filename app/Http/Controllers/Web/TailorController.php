<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Tailor;
use App\Services\LogServices;
use Illuminate\Http\Request;

class TailorController extends Controller
{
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }

}
