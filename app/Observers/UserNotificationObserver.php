<?php

namespace App\Observers;

use App\Models\UserNotification;
use App\Models\User;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;

class UserNotificationObserver
{
    /**
     * Handle the UserNotification "created" event.
     */
    public function created(UserNotification $notification): void
    {
        try {
            // Get the user associated with this notification
            $user = User::find($notification->user_id);
            
            if ($user && $user->email) {
                // Send the notification email
                Mail::to($user->email)->send(new NotificationMail($notification, $user));
            }
        } catch (\Exception $e) {
            // Log the error but don't break the flow
            \Log::error('Failed to send notification email for UserNotification #' . $notification->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Handle the UserNotification "updated" event.
     */
    public function updated(UserNotification $notification): void
    {
        //
    }

    /**
     * Handle the UserNotification "deleted" event.
     */
    public function deleted(UserNotification $notification): void
    {
        //
    }

    /**
     * Handle the UserNotification "restored" event.
     */
    public function restored(UserNotification $notification): void
    {
        //
    }

    /**
     * Handle the UserNotification "force deleted" event.
     */
    public function forceDeleted(UserNotification $notification): void
    {
        //
    }
}
