<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Incentive;
use App\Services\SlugServices;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if($order->status == 1){

            #create incentive
            Incentive::create([
                                //  'slug'            => SlugServices::smallSlug() ??'',
                                //  'type'            => 2 ??'',
                                //  'beneficiary_id'  => ??'',
                                //  'order_id'        => ??'',
                                //  'order_detail_id' => ??'',
                                //  'comment'         => ??'',
                                //  'transaction_type'=> ??'',
                                //  'amount'          => ??'',
                                //  'added_by'        => ??'',
                              ]);  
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
