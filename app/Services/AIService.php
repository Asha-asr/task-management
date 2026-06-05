<?php
namespace App\Services;

use App\Models\Task;

class AIService
{
    public function generateSummary(Task $task): array
    {
        return [

            'ai_summary' =>
                'Task related to ' .
                $task->title,

            'ai_priority' =>
                $task->priority
        ];
    }
}