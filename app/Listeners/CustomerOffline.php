<?php

namespace App\Listeners;

use App\Events\SetCustomerOffline;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CustomerOffline
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SetCustomerOffline $event): mixed
    {
        $customer = $event->customer;
        $customer->update(['is_online' => false, 'last_seent_at' => now()]);
        return $customer;
    }
}
