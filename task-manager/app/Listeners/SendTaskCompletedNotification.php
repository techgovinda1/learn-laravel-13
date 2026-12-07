<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Models\User;
use App\Notifications\TaskCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTaskCompletedNotification implements ShouldQueueAfterCommit
{
    public function handle(TaskCompleted $event): void
    {
        User::find($event->ownerId)?->notify(new TaskCompletedNotification($event->taskId, $event->title));
    }
}
