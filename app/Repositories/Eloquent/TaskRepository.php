<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Contracts\TaskRepositoryInterface;
use App\Models\User;

class TaskRepository implements TaskRepositoryInterface
{
    public function all(array $filters = [])
    {
        return Task::with('assignedUser')
            ->latest()
            ->paginate(10);
    }

    public function find(int $id)
    {
        return Task::findOrFail($id);
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function update(int $id, array $data)
    {
        $task = $this->find($id);

        $task->update($data);

        return $task;
    }

    public function delete(int $id)
    {
        return $this->find($id)->delete();
    }

    public function getUsers()
    {
        return User::all();
    }

   public function getAllTasks(
        array $filters = []
    )
    {
        $query = Task::with('assignedUser');

        if (!empty($filters['search'])) {

            $query->where(
                'title',
                'like',
                '%' . $filters['search'] . '%'
            );
        }

        if (!empty($filters['status'])) {

            $query->where(
                'status',
                $filters['status']
            );
        }

        if (!empty($filters['priority'])) {

            $query->where(
                'priority',
                $filters['priority']
            );
        }

        return $query
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function totalTasks()
    {
        return Task::count();
    }

    public function pendingTasks()
    {
        return Task::where('status', 'pending')->count();
    }

    public function completedTasks()
    {
        return Task::where('status', 'completed')->count();
    }

    public function highPriorityTasks()
    {
        return Task::where('priority', 'high')->count();
    }


}