<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(TaskService $tasks): JsonResponse
    {
        return response()->json($tasks->summaries());
    }

    public function store(Request $request, TaskService $tasks): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:pessoal,trabalho'],
        ]);

        return response()->json([
            'description' => $tasks->create(
                $data['title'],
                $data['category'],
                (int) $request->user()->id,
            ),
        ], 201);
    }

    public function update(Request $request, int $id, TaskService $tasks): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:pessoal,trabalho'],
        ]);

        return response()->json([
            'description' => $tasks->update($id, $data['title'], $data['category']),
        ]);
    }

    public function destroy(int $id, TaskService $tasks): JsonResponse
    {
        $tasks->delete($id);

        return response()->json(null, 204);
    }
}
