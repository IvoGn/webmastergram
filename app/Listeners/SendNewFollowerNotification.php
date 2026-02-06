<?php

namespace App\Listeners;

use App\Events\UserFollowed;
use App\Mail\NewFollowerMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendNewFollowerNotification implements ShouldQueue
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
    public function handle(UserFollowed $event): void
    {
        Mail::to($event->followed->email)
            ->queue(new NewFollowerMail($event->follower, $event->followed));
    }
}
