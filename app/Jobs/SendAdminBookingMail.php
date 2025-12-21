<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Models\User;
use App\Mail\AdminBookingNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
class SendAdminBookingMail implements ShouldQueue
{
    use Queueable;

    public Booking $booking;

    /**
     * Create a new job instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $admins = User::permission('manage bookings')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)
                ->send(new AdminBookingNotification($this->booking));
        }
    }
}
