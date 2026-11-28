<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GenerateTaskReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:report {--project_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерація звіту по завданнях у консолі';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query();

        if (!empty($projectId)) {
            $query->where('project_id', $projectId);
        }

        $tasks = $query->orderBy('id')->get();

        if ($tasks->isEmpty()) {
            $this->warn('Завдань за вказаними критеріями не знайдено.');

            return self::SUCCESS;
        }

        $this->info("Звіт по завданнях (знайдено: {$tasks->count()}):");

        $rows = $tasks->map(function (Task $task): array {
            return [
                $task->id,
                $task->title,
                $task->status,
                $task->due_date ? Carbon::parse($task->due_date)->format('Y-m-d') : 'Не вказано',
            ];
        })->toArray();

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $rows
        );

        return self::SUCCESS;
    }
}