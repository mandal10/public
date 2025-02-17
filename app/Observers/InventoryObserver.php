<?php

namespace App\Observers;

use App\Models\Inventory;
use App\Models\Notification;
use App\Services\SlugServices;

class InventoryObserver
{
    /**
     * Handle the Inventory "created" event.
     */
    public function created(Inventory $inventory): void
    {
        if ($inventory->qty <= $inventory->alert_level) {  
           
            Notification::create([
                                    'type'           => 1 ??"",
                                    'inventory_id'   => $inventory->id ??"",
                                    'description'    => "Alert: Low Stock on Fabric (".$inventory->mfid.") action required to replenish inventory" ??'',
                                 ]);
        }
    }

    /**
     * Handle the Inventory "updated" event.
     */
    public function updated(Inventory $inventory): void
    {
        if ($inventory->qty <= $inventory->alert_level) {  
            Notification::create([
                                    'type'            => 1 ??"",
                                    'inventory_id'    => $inventory->id ??"",
                                    'description'     => "Alert: Low Stock on Fabric (".$inventory->mfid.") action required to replenish inventory" ??'',
                                 ]);
        }
    }

    /**
     * Handle the Inventory "deleted" event.
     */
    public function deleted(Inventory $inventory): void
    {
        //
    }

    /**
     * Handle the Inventory "restored" event.
     */
    public function restored(Inventory $inventory): void
    {
        //
    }

    /**
     * Handle the Inventory "force deleted" event.
     */
    public function forceDeleted(Inventory $inventory): void
    {
        //
    }
}
