<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalTaskService
{
    protected string $baseUrl = 'https://jsonplaceholder.typicode.com';

    /**
     * Отримати перелік сторонніх завдань.
     */
    public function getExternalTasks(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos");

            if ($response->successful()) {
                Log::info('Успішний GET-запит до зовнішнього API (/todos)', [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('Помилка GET-запиту до зовнішнього API (/todos)', [
                    'status' => $response->status(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => 'Не вдалося отримати список завдань із зовнішнього сервісу.',
            ];
        } catch (Throwable $e) {
            Log::error('Збій підключення під час GET-запиту (/todos)', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Помилка з\'єднання із зовнішнім API: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Отримати конкретне зовнішнє завдання за ID.
     */
    public function getExternalTaskById(int|string $id): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/todos/{$id}");

            if ($response->successful()) {
                Log::info("Успішний GET-запит до зовнішнього API (/todos/{$id})", [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error("Помилка GET-запиту до зовнішнього API (/todos/{$id})", [
                    'status' => $response->status(),
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => "Завдання з ID={$id} не знайдено або зовнішній сервіс повернув помилку.",
            ];
        } catch (Throwable $e) {
            Log::error("Збій підключення під час GET-запиту (/todos/{$id})", [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Помилка з\'єднання із зовнішнім API: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Експортувати нове завдання на зовнішній сервер.
     */
    public function sendTaskData(array $data): array
    {
        $payload = [
            'title' => $data['title'],
            'completed' => (bool) ($data['completed'] ?? false),
            'userId' => (int) $data['userId'],
        ];

        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/todos", $payload);

            if ($response->successful()) {
                Log::info('Успішний POST-запит до зовнішнього API (/todos)', [
                    'status' => $response->status(),
                    'payload' => $payload,
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error('Помилка POST-запиту до зовнішнього API (/todos)', [
                    'status' => $response->status(),
                    'payload' => $payload,
                ]);
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => 'Не вдалося експортувати завдання на зовнішній сервер.',
            ];
        } catch (Throwable $e) {
            Log::error('Збій підключення під час POST-запиту (/todos)', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Помилка з\'єднання із зовнішнім API: ' . $e->getMessage(),
            ];
        }
    }
}