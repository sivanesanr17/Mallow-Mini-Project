<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Mail\UserTicketMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendUserTicketMail implements ShouldQueue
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
        Mail::to($this->booking->user->email)
            ->send(new UserTicketMail($this->booking));
    }
}
