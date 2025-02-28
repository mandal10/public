<?php

namespace App\Observers;

use Log;
use App\Models\Order;
use App\Models\Incentive;
use App\Models\Notification;
use App\Services\SlugServices;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        Incentive::create([
                            'slug'            => SlugServices::smallSlug() ??'',
                            'type'            => 2 ??'', #Salesman
                            'order_type'      => 1 ??'', #Noraml Order
                            'beneficiary_id'  => $order->added_by ??'',
                            'order_id'        => $order->id ??'',
                            'comment'         => "Incentive"??'',
                            'transaction_type'=> 1 ??'', #Credit
                            'status'          => 0 ??'', #Pending
                            'amount'          => 0 ??'', 
                            'added_by'        => Auth::guard('api')->user()->id ?? 1,
                          ]); 
                        
    }
    
    /**
     * Handle the Order "updating" event.
     */
    public function updating(Order $order): void
    {
            if($order->status == 1){
                #Update incentive details
                Incentive::where(['order_id'=>$order->id,'beneficiary_id'=>$order->added_by,'type'=>2])->update([
                                                                                                                    'status'     => 1 ??'', #Paid
                                                                                                                    'amount'     => round(($order->total_payment*1)/100,2) ??'',
                                                                                                                    'updated_by' => Auth::guard('api')->user()->id ??''
                                                                                                                ]); 
            } 
            
            
        
    }
   
    /**
     * Handle the Inventory "updated" event.
     */
    public function updated(Order $order): void
    {
        if($order->advance_payment_status == 1){
            #Create Notification for order create
            Notification::create(['type' => 2 ??'','order_id' => $order->id ??'','description'  => $order->order_no."-Order Created Successfully." ??'']);  
        }
    }

    
    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
