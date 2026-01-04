<?php

namespace App\Listeners;

use App\Events\SetCustomerOnline;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CustomerOnline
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
    public function handle(SetCustomerOnline $event): mixed
    {
        $customer = $event->customer;
        $customer->update(['is_online' => true,'last_seen_at' => now()]);
        return $customer;
    }
}
