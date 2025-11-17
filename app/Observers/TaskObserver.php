<?php

namespace App\Observers;

use App\Models\Task;

class TaskObserver
{
    public function creating(Task $task): void
    {
        $task->karada_test_label = 'karada_test_label';
        $task->importance_score = $task->priority * 20;
        if (auth()->check()) {
            $task->user_id = auth()->id();
        }
    }

    public function updating(Task $task): void
    {
        if ($task->isDirty('priority')) {
            $task->importance_score = $task->priority * 20;
        }
    }
}
