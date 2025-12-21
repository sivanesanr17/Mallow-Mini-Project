<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\BookingCreated;
use App\Jobs\SendAdminBookingMail;
class NotifyAdminsListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(BookingCreated $event): void
    {
        dispatch(new SendAdminBookingMail($event->booking));
    }
}
