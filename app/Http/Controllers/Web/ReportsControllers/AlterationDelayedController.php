<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Web\OrderController;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class AlterationDelayedController extends Controller
{
    //
       use StatusTrait;
      #Bind LogServices
      protected $logServices;

      #Bind Role Model
      protected $role;
  
      #Bind Role Model
      protected $user;
  
      #Bind orderDetail
      protected $orderDetail;
 
      #Bind order Model
      protected $order;
 
      #Bind the class Name as controller name
      protected $controller = "DelayedOrdersController";
      
      public function __construct(LogServices $logServices,OrderDetail $orderDetail,Order $order)
      {
          $this->logServices     = $logServices;
          $this->orderDetail     = $orderDetail;
          $this->order           = $order;
      }
    public function AlterationDelayed(Request $request)
    {
    
        try{
            $delayedItems =  $this->orderDetail->with('getOrder','getOrder.getCustomer','getGarments','getInventory')->where('receiving_from_alteration_date' ,'<=', now())->where('receive_status_from_alteration',0);
            if($request->ajax())
            {
               $alterationDelayed =  DataTables::of($delayedItems)
                                             ->editColumn('order_no',function($row)
                                             {
                                                return isset($row->getOrder) ? $row->getOrder->order_no : "---";
                                             })
                                             ->editColumn('item_id',function($row){
                                               return  isset($row->getGarments) ? mb_substr($row->getGarments->name, 0, 2) . '_' . $row->id: '---';
                                             })
                                             ->editColumn('article_no',function($row){
                                                return isset($row->getInventory) ? $row->getInventory->article_no : '---';
                                             })
                                             ->editColumn('customer_id',function($row){
                                                return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->customer_id : '---';
                                             })
                                             ->editColumn('customer_name',function($row){
                                                return isset($row->getOrder->getCustomer) ? $row->getOrder->getCustomer->name : '---';
                                             })
                                             ->editColumn('trial_image',function($row){
                                                $html = '<div class="Trial_Image set_img">';
                                                if (isset($row->alteration_images) && !empty($row->alteration_images) && (is_array($row->alteration_images) || str()->isJson($row->alteration_images)) && ($row->alteration_images != "null")) {
                                                    foreach (json_decode($row->alteration_images, true) as $image) {
                                                        $html .= '<img class="Design_Image_td" src="'. $this->imageBaseurl.$image .'" alt="Design Image" onclick="imageEnlarge(this.src)" style="cursor: pointer" >';
                                                            }
                                                        } else {
                                                            $html .= 'No Images';
                                                        }
                                                        $html .= '</div>';
                                                
                                                return $html;
                                             })
                                             ->editColumn('trial_audio',function($row)
                                             {
                                                if (isset($row->alteration_audio) && !empty($row->alteration_audio)) {
                                                    $audios = json_decode($row->alteration_audio, true);
                                                    if ($audios !== null) {
                                                        $audiosArray[] = $audios;
                                                    }
                                                    $audioHtml = '<div>';
                                                    if(sizeof($audiosArray) > 0)
                                                    {
                                                        foreach ($audiosArray as $index => $item) {
                                                            $audioHtml .= '<audio id="track'.$index.'"><source src="' . $this->imageBaseurl . $item . '" type="audio/mpeg" /></audio>';
                                                            $audioHtml .= '<div id="player-container">
                                                                                                 <div onclick="playAudio(\''.$index.'\',this)" class="play" style="color:white;">.</div>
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
                                             ->rawColumns(['order_no','item_id','article_no','customer_id','customer_name','trial_image','trial_audio'])
                                            ->make(true);
                        return $alterationDelayed;
            }
            return view('Admin.Reports.alterationDelayed.alteration-delayed');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' AlterationDelayed() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
