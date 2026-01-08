<?php

namespace App\Listeners;

use App\Events\UserOnline;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SetUserOnline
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
    public function handle(UserOnline $event)
    {
        $user = $event->user;
        Log::info('user'.$user);
        $user->update(['is_online' => true, 'last_seen_at' => now()]);
        return $user;
    }
}
