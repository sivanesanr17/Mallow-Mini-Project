<?php

namespace App\Listeners;

use App\Events\BusCancelled;
use App\Mail\AdminCancelNotification;
use App\Mail\AdminDeletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
class NotifyAdminListenerCancel implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(BusCancelled $event): void
    {
        $admins = User::permission('manage bookings')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)
                ->queue(new AdminDeletedNotification($event->bus));
        }
    }
}
