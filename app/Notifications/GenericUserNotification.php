<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenericUserNotification extends Notification
{
    use Queueable;

    public string $title;
    public string $description;
    protected $fcmResult;
    protected $data;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $title, string $description, $fcmResult = null, array $data = [])
    {
        $this->title = $title;
        $this->description = $description;
        $this->fcmResult = $fcmResult;
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'fcm_result' => $this->fcmResult,
            'data' => $this->data,
        ];
    }
}
