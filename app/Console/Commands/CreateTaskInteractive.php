<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:create-interactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Інтерактивне створення нового завдання';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $title = $this->ask('Введіть назву завдання');

        if (empty($title)) {
            $this->warn('Назва завдання не може бути порожньою. Операцію скасовано.');

            return self::FAILURE;
        }

        $description = $this->ask('Введіть опис завдання (необов\'язково)');
        $projectId = $this->ask('Введіть ID проєкту', '1');
        $authorId = $this->ask('Введіть ID автора завдання', '1');
        $dueDate = $this->ask('Введіть дедлайн у форматі YYYY-MM-DD (необов\'язково)');
        $assignedTo = $this->ask('Введіть ID виконавця (необов\'язково)');

        $status = $this->choice(
            'Оберіть статус завдання',
            ['new', 'in_progress', 'done'],
            0
        );

        if (!$this->confirm('Зберегти створене завдання?', true)) {
            $this->warn('Створення завдання скасовано.');

            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description ?: null,
            'status' => $status,
            'project_id' => (int) $projectId,
            'author_id' => (int) ($authorId ?: (User::value('id') ?? 1)),
            'due_date' => $dueDate ?: null,
            'assigned_to' => $assignedTo ? (int) $assignedTo : null,
        ]);

        TaskCreated::dispatch($task);

        $this->info("Завдання успішно створено! ID: {$task->id}");

        return self::SUCCESS;
    }
}