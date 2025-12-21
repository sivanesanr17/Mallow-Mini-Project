<?php

namespace App\Listeners;

use App\Events\BusCancelled;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\BusCancelledMail;
use Illuminate\Support\Facades\Mail;
class SendBusCancelledMail implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(BusCancelled $event): void
    {
        $bus = $event->bus->load('bookings.user');

        foreach ($bus->bookings as $booking) {
            if ($booking->user?->email) {
                Mail::to($booking->user->email)
                    ->queue(new BusCancelledMail($bus, $booking->user));
            }
        }
    }
}
