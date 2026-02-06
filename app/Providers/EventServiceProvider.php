<?php

namespace App\Providers;

use App\Events\UserFollowed;
use App\Listeners\SendNewFollowerNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{   
    public function shouldDiscoverEvents()
    {
        return true;
    }

    protected function discoverEventsWithin()
    {
        return [
            app_path('Listeners'),
            app_path('Events/Listeners'),
        ];
    }

    protected $listen = [
        UserFollowed::class => [
            SendNewFollowerNotification::class,
        ],
    ];
}
