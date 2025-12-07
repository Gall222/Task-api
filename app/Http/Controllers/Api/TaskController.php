<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\Task\Requests\TaskCreateRequest;
use App\Modules\Task\Requests\TaskFilterRequest;
use App\Modules\Task\Requests\TaskUpdateRequest;
use App\Modules\Task\Services\TaskServiceInterface;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct(
        private TaskServiceInterface $service
    ) {}

    /**
     * @OA\Get(
     *     path="/api/tasks",
     *     summary="Получить список задач",
     *     tags={"Tasks"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="status", in="query", description="Фильтр по статусу", required=false,
     *         @OA\Schema(type="string", enum={"planned","in_progress","done"})
     *     ),
     *     @OA\Parameter(name="user_id", in="query", description="Фильтр по пользователю", required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список задач",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Task"))
     *     )
     * )
     */
    public function index(TaskFilterRequest $request): JsonResponse
    {
        return response()->json(
            $this->service->list($request->all())
        );
    }

    /**
     * @OA\Post(
     *     path="/api/tasks",
     *     summary="Создать новую задачу",
     *     tags={"Tasks"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"title","description","status","due_date","user_id"},
     *                 @OA\Property(property="title", type="string", example="Моя задача"),
     *                 @OA\Property(property="description", type="string", example="Описание задачи"),
     *                 @OA\Property(property="status", type="string", enum={"planned","in_progress","done"}),
     *                 @OA\Property(property="due_date", type="string", format="date", example="2025-01-10"),
     *                 @OA\Property(property="user_id", type="integer", example=1),
     *                 @OA\Property(property="attachment", type="string", format="binary")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Задача создана",
     *         @OA\JsonContent(ref="#/components/schemas/Task")
     *     )
     * )
     */
    public function create(TaskCreateRequest $request): JsonResponse
    {
        $task = $this->service->create(
            $request->validated(),
            $request->file('attachment')
        );

        return response()->json($task, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/tasks/{id}",
     *     summary="Получить задачу по ID",
     *     tags={"Tasks"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID задачи",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Данные задачи",
     *         @OA\JsonContent(ref="#/components/schemas/Task")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Задача не найдена"
     *     )
     * )
     */
    public function show(int $id): JsonResponse
    {
        $task = $this->service->get($id);

        return response()->json($task->load('media', 'user'));
    }

    /**
     * @OA\Put(
     *     path="/api/tasks/{id}",
     *     summary="Обновить задачу",
     *     tags={"Tasks"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID задачи",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="title", type="string"),
     *                 @OA\Property(property="description", type="string"),
     *                 @OA\Property(property="status", type="string", enum={"planned","in_progress","done"}),
     *                 @OA\Property(property="due_date", type="string", format="date"),
     *                 @OA\Property(property="user_id", type="integer"),
     *                 @OA\Property(property="attachment", type="string", format="binary")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Задача обновлена",
     *         @OA\JsonContent(ref="#/components/schemas/Task")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Задача не найдена"
     *     )
     * )
     */
    public function update(TaskUpdateRequest $request, int $id): JsonResponse
    {
        $task = $this->service->update(
            $id,
            $request->validated(),
            $request->file('attachment')
        );

        return response()->json($task);
    }

    /**
     * @OA\Delete(
     *     path="/api/tasks/{id}",
     *     summary="Удалить задачу",
     *     tags={"Tasks"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID задачи",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Задача удалена",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Task deleted")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Задача не найдена"
     *     )
     * )
     */
    public function delete(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Task deleted']);
    }
}
