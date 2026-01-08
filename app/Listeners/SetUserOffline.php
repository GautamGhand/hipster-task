<?php

namespace App\Listeners;

use App\Events\UserOffline;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SetUserOffline
{
    /**
     * Handle the event.
     */
    public function handle(UserOffline $event)
    {
        $user = $event->user;
        Log::info('user' . $user);
        $user->update(['is_online' => false]);
        return $user;
    }
}
