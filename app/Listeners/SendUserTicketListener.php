<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use App\Jobs\SendUserTicketMail;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendUserTicketListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(BookingCreated $event): void
    {
        dispatch(new SendUserTicketMail($event->booking));
    }
}
