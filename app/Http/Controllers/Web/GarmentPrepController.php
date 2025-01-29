<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddGarmentPrepRequest;
use App\Http\Requests\Web\UpdateGarmentPrepRequest;
use App\Models\GarmentPreparationTime;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GarmentPrepController extends Controller
{
    #Bind Garement prep model
    protected $garmentPrep;

    # Bind LogServices
     protected $logServices;

    # Bind LogServices
    protected $authInfo;

    # controller name
    protected $controller = "GarmentPrepController";

    public function __construct(GarmentPreparationTime $garmentPrep,LogServices $logServices,AuthInfo $authInfo)
    {
        $this->garmentPrep  = $garmentPrep;
        $this->logServices  = $logServices;
        $this->authInfo     = $authInfo;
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
