<?php

namespace App\Modules\Task\Services;

use App\Models\Task;

interface TaskServiceInterface
{
    public function list(array $filters);

    public function get(int $id);

    public function create(array $data, $uploadedFile = null): Task;

    public function update(int $id, array $data, $uploadedFile = null): Task;

    public function delete(int $id): void;
}
