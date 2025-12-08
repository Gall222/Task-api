<?php

declare(strict_types=1);

namespace App\Modules\Task\Services;

use App\Models\Task;
use App\Modules\Sender\Services\MailServiceInterface;
use App\Modules\Task\Repositories\TaskRepositoryInterface;

class TaskService implements TaskServiceInterface
{
    public function __construct(
        private TaskRepositoryInterface $repository,
        private MailServiceInterface $mailService,
    ) {}

    public function list(array $filters)
    {
        return $this->repository->getList($filters);
    }

    public function get(int $id): Task
    {
        return $this->repository->get($id);
    }

    public function create(array $data, $uploadedFile = null): Task
    {
        $data['user_id'] = auth()->id();

        $task = $this->repository->create($data);

        if ($uploadedFile) {
            $media = $task->addMedia($uploadedFile)
                ->toMediaCollection('attachments');

            $task->attachment = $media->getPathRelativeToRoot();
            $this->repository->save($task);
        }

        $this->mailService->send("Создана новая задача: {$task->title}", $task->user->email);

        return $task->load('media', 'user');
    }

    public function update(int $id, array $data, $uploadedFile = null): Task
    {
        $task = $this->repository->update($id, $data);

        if ($uploadedFile) {
            $task->clearMediaCollection('attachments');
            $media = $task->addMedia($uploadedFile)
                ->toMediaCollection('attachments');

            $task->attachment = $media->getPathRelativeToRoot();
            $task->save();
        }

        return $task->load('media', 'user');
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }
}
