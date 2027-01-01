<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GlobalCreationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $icon = 'bi-bell',
        public string $audience = 'member',
        public ?string $url = null,
        public array $context = [],
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'global_creation',
            'title' => $this->title,
            'message' => $this->message,
            'icon' => $this->icon,
            'audience' => $this->audience,
            'url' => $this->url,
            'context' => $this->context,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
