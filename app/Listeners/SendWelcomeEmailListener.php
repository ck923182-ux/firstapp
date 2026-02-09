<?php

namespace App\Listeners;
use App\Events\UserRegistered;
use App\Jobs\SendWelcomeEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendWelcomeEmailListener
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
    // public function handle(object $event): void
    // {
    //     //
    // }
     public function handle(UserRegistered $event): void
    {
        SendWelcomeEmail::dispatch(
            $event->user->email,
            $event->user->name
        );
    }
}
