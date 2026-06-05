<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TaskService;
use App\Http\Requests\StoreTaskRequest;
use App\Models\User;

class TaskController extends Controller
{
   public function __construct(
        private TaskService $taskService
    ) {
    }

    public function create()
    {
        $users = $this->taskService->getUsers();

        return view(
            'tasks.create',
            compact('users')
        );
    }
   
    public function store(
        StoreTaskRequest $request
    )
    {
        $this->taskService->store(
            $request->validated()
        );

        return redirect()
            ->route('tasks.index')
            ->with(
                'success',
                'Task created successfully'
            );
    }

    public function index(Request $request)
    {
        $tasks = $this->taskService->getAllTasks(
            $request->all()
        );

        return view(
            'tasks.index',
            compact('tasks')
        );
    }

    public function show($id)
    {
        $task = $this->taskService->find($id);

        $this->authorize('view', $task);

        return view(
            'tasks.show',
            compact('task')
        );
    }

    public function edit($id)
    {
        $task = $this->taskService->find($id);

        $this->authorize('update', $task);

        $users = $this->taskService->getUsers();

        return view(
            'tasks.edit',
            compact('task', 'users')
        );
    }

    public function update(
        StoreTaskRequest $request,
        $id
    )
    {
        $task = $this->taskService->find($id);

        $this->authorize('update', $task);

        $this->taskService->update(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('tasks.index')
            ->with(
                'success',
                'Task updated successfully'
            );
    }

    public function destroy($id)
    {
        $task = $this->taskService->find($id);

        $this->authorize('delete', $task);

        $this->taskService->delete($id);

        return redirect()
            ->route('tasks.index')
            ->with(
                'success',
                'Task deleted successfully'
            );
    }
}
