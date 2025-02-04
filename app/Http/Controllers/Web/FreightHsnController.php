<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\FreightHsnAddRequest;
use App\Http\Requests\UpdateFreightHsnRequest;
use App\Models\FreightAmount;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function __construct(FreightAmount $freightAmount,LogServices $logServices,AuthInfo $authInfo)
    {
        $this->freightAmount = $freightAmount;
        $this->logServices   = $logServices;
        $this->authInfo      = $authInfo;
    }
    /**
     * @method helps to store freight hsn(POST)
     * @param
     * @return 
     */
    public function storeHsn(FreightHsnAddRequest $request)
    {
        try{
            $data = [
                'slug'                    => str()->random(10), 
                'hsn'                     => $request->hsn ?? null,
                'percent'                 => $request->percent ?? 0,
                'added_by'                => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $freightCreated = $this->freightAmount->create($data);
            $notification = [
                'message'    => $freightCreated ? 'freight hsn created successfully' : 'Something went wrong',
                'alert-type' => $freightCreated ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $freightCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }

    }


    /**
     * @method helps to update freight hsn(POST)
     * @param
     * @return 
     */
    public function updateHsn(UpdateFreightHsnRequest $request,$slug)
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
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
}
