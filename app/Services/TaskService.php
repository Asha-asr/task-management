<?php
namespace App\Services;

use DB;
use App\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $repo,
        private AIService $aiService
    ) {}

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {

            $task = $this->repo->create($data);

            $aiData =
                $this->aiService
                     ->generateSummary($task);

            return $this->repo
                        ->update(
                            $task->id,
                            $aiData
                        );
        });
    }

    public function getUsers()
    {
        return $this->repo->getUsers();
    }

    public function getAllTasks(array $filters = [])
    {
        return $this->repo->getAllTasks(
            $filters
        );
    }

    public function find($id)
    {
        return $this->repo->find($id);
    }

    public function update($id, array $data)
    {
        return $this->repo->update(
            $id,
            $data
        );
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }

    public function totalTasks()
    {
        return $this->repo->totalTasks();
    }

    public function pendingTasks()
    {
        return $this->repo->pendingTasks();
    }

    public function completedTasks()
    {
        return $this->repo->completedTasks();
    }

    public function highPriorityTasks()
    {
        return $this->repo->highPriorityTasks();
    }
}