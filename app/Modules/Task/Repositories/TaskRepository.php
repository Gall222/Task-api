<?php

declare(strict_types=1);

namespace App\Modules\Task\Repositories;

use App\Exceptions\RepositoryException;
use App\Models\Task;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskRepository implements TaskRepositoryInterface
{
    /**
     * @throws RepositoryException
     */
    public function save(Task $task): void
    {
        if ($task->save() === false) {
            throw new RepositoryException();
        }
    }

    public function getList(array $filters): iterable
    {
        return Task::query()
            ->when($filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($filters['user_id'] ?? null, fn($q, $v) => $q->where('user_id', $v))
            ->when($filters['due_date'] ?? null, fn($q, $v) => $q->whereDate('due_date', $v))
            ->with('user')
            ->get();
    }

    public function get(int $id): Task
    {
        $task = Task::with('media', 'user')->find($id);

        if($task === null){
            throw new ModelNotFoundException();
        }

        return $task;
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->get($id);
        $task->update($data);

        return $task;
    }

    public function delete(int $id): void
    {
        $task = $this->get($id);
        $task->delete();
    }
}
