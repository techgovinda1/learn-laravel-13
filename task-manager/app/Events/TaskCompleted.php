<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class TaskCompleted implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly int $taskId,
        public readonly int $ownerId,
        public readonly string $title,
    ) {}
}
