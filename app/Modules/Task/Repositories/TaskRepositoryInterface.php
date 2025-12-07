<?php

namespace App\Modules\Task\Repositories;

use App\Models\Task;

interface TaskRepositoryInterface
{
    public function save(Task $task): void;
    public function getList(array $filters): iterable;
    public function get(int $id): Task;
    public function create(array $data): Task;
    public function update(int $id, array $data): Task;
    public function delete(int $id): void;
}
