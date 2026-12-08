<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class TaskController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $tasks = $request->user()->tasks()
            ->status($request->query('status'))
            ->priority($request->query('priority'))
            ->search($request->query('search'))
            ->sort(
                $request->query('sort_by', 'created_at'),
                $request->query('direction', 'desc')
            )
            ->paginate(10);

        return response()->json($tasks);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $request->user()->tasks()->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Tarea creada correctamente.',
            'data' => $task,
        ], 201);
    }

    public function show(Request $request, Task $task): JsonResponse
    {
        $task = $this->ownedTask($request, $task);

        return response()->json([
            'data' => $task,
        ]);
    }

    public function update(
        UpdateTaskRequest $request,
        Task $task
    ): JsonResponse {
        $task = $this->ownedTask($request, $task);

        $task->update($request->validated());

        return response()->json([
            'message' => 'Tarea actualizada correctamente.',
            'data' => $task->fresh(),
        ]);
    }

    public function updateStatus(
        Request $request,
        Task $task
    ): JsonResponse {
        $task = $this->ownedTask($request, $task);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,completed'],
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Estado actualizado correctamente.',
            'data' => $task->fresh(),
        ]);
    }

    public function destroy(Request $request, Task $task): JsonResponse
    {
        $task = $this->ownedTask($request, $task);

        $task->delete();

        return response()->json([
            'message' => 'Tarea eliminada correctamente.',
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $tasks = $request->user()->tasks();

        return response()->json([
            'total' => (clone $tasks)->count(),
            'pending' => (clone $tasks)
                ->where('status', Task::STATUS_PENDING)
                ->count(),
            'completed' => (clone $tasks)
                ->where('status', Task::STATUS_COMPLETED)
                ->count(),
            'overdue' => (clone $tasks)->overdue()->count(),
        ]);
    }

    private function ownedTask(Request $request, Task $task): Task
    {
        return $request->user()
            ->tasks()
            ->findOrFail($task->id);
    }
}
