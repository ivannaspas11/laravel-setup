<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTelegramNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Task $task
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (empty($token) || empty($chatId)) {
            Log::error('Telegram сповіщення не надіслано: відсутній TELEGRAM_BOT_TOKEN або TELEGRAM_CHAT_ID у .env.');
            return;
        }

        $title = htmlspecialchars($this->task->title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $status = htmlspecialchars((string) $this->task->status, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $assignee = $this->task->assigned_to ? "ID: {$this->task->assigned_to}" : 'Не призначено';
        $deadline = $this->task->due_date
            ? Carbon::parse($this->task->due_date)->format('Y-m-d')
            : 'Не вказано';

        $message = "📌 <b>Нове завдання #{$this->task->id}</b>\n"
            . "<b>Назва:</b> {$title}\n"
            . "<b>Статус:</b> {$status}\n"
            . "<b>Виконавець:</b> {$assignee}\n"
            . "<b>Дедлайн:</b> {$deadline}";

        try {
            $response = Http::timeout(10)->post(
                "https://api.telegram.org/bot{$token}/sendMessage",
                [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]
            );

            if ($response->successful()) {
                Log::info("Telegram сповіщення успішно надіслано для завдання ID={$this->task->id}.", [
                    'status' => $response->status(),
                ]);
            } else {
                Log::error("Помилка Telegram Bot API для завдання ID={$this->task->id}.", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (Throwable $e) {
            Log::error("Виняток під час відправки в Telegram для завдання ID={$this->task->id}: {$e->getMessage()}");
        }
    }
}