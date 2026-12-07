<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class TaskCompletedNotification extends Notification
{
    public function __construct(
        public readonly int $taskId,
        public readonly string $title,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{task_id: int, title: string, message: string} */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->taskId,
            'title' => $this->title,
            'message' => 'Your task was marked as completed.',
        ];
    }
}
