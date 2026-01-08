<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SyncUserPresence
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
    public function handle(object $event): void
    {
        $user = $event->connection->user;

        if (!$user)
            return;

        if ($event instanceof Subscribed) {
            $user->update(['is_online' => true, 'last_seen_at' => now()]);
        } else {
            $user->update(['is_online' => false]);
        }
    }
}
