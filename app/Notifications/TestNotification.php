<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TestNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        // Use database instead of mail
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'This is a test notification!',
        ];
    }
}
