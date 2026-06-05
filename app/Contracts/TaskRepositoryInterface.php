<?php

namespace App\Contracts;

interface TaskRepositoryInterface
{
    public function all(array $filters = []);

    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    public function getUsers();

    public function getAllTasks(
        array $filters = []
    );

    public function totalTasks();
    
    public function pendingTasks();
    
    public function completedTasks();
    
    public function highPriorityTasks();
}
