<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    /**
     * Отримати список усіх зовнішніх завдань.
     */
    public function index(ExternalTaskService $externalTaskService): JsonResponse
    {
        $result = $externalTaskService->getExternalTasks();

        return response()->json($result, $result['status']);
    }

    /**
     * Отримати одне зовнішнє завдання за ID.
     */
    public function show(int $id, ExternalTaskService $externalTaskService): JsonResponse
    {
        $result = $externalTaskService->getExternalTaskById($id);

        return response()->json($result, $result['status']);
    }

    /**
     * Експортувати нове завдання у зовнішній сервіс.
     */
    public function store(Request $request, ExternalTaskService $externalTaskService): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['sometimes', 'boolean'],
            'userId' => ['required', 'integer', 'min:1'],
        ]);

        $result = $externalTaskService->sendTaskData($validated);

        return response()->json($result, $result['status']);
    }
}