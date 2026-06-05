<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TaskService;


class DashboardController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    public function index()
    {
        return view('dashboard', [

            'totalTasks' =>
                $this->taskService->totalTasks(),

            'pendingTasks' =>
                $this->taskService->pendingTasks(),

            'completedTasks' =>
                $this->taskService->completedTasks(),

            'highPriorityTasks' =>
                $this->taskService->highPriorityTasks(),
        ]);
    }
}
