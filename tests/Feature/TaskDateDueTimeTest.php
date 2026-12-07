<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Concerns\CreatesAuthenticatedUser;
use Tests\TestCase;

// O prazo da tarefa tem data e hora: comparações com o dia (date('Y-m-d')) não podem depender da hora.
class TaskDateDueTimeTest extends TestCase
{
    use RefreshDatabase;
    use CreatesAuthenticatedUser;

    private function makeTask($user, string $name, string $dateDue): Task
    {
        $task = new Task([
            'name' => $name,
            'date_entered' => date('Y-m-d'),
            'created_by' => $user->id,
            'stage_id' => 0,
            'project_id' => 0,
            'department' => 'operacional',
            'description' => 'teste',
            'date_start' => date('Y-m-d'),
            'date_due' => $dateDue,
            'priority' => 'média',
            'status' => 'fazer',
            'user_id' => $user->id,
        ]);
        $task->account_id = $user->account_id;
        $task->trash = 0;
        $task->save();

        return $task;
    }

    public function test_date_due_column_keeps_the_time(): void
    {
        $this->assertSame('datetime', Schema::getColumnType('tasks', 'date_due'));
    }

    public function test_monthly_calendar_shows_task_due_on_last_day_with_time(): void
    {
        $user = $this->loginAsAccountOwner();
        $this->makeTask($user, 'Prazo no ultimo dia', date('Y-m-t').' 17:30:00');

        $this->get(route('task.calendar'))->assertOk()->assertSee('Prazo no ultimo dia');
    }

    public function test_monthly_calendar_navigates_months_and_shows_first_days(): void
    {
        $user = $this->loginAsAccountOwner();
        $this->makeTask($user, 'Prazo dia 3 de marco', '2027-03-03 09:15:00');
        $this->makeTask($user, 'Prazo de abril', '2027-04-20 10:00:00');

        $this->get(route('task.calendar', ['mes' => '2027-03']))
            ->assertOk()
            ->assertSee('Março 2027')
            ->assertSee('Prazo dia 3 de marco')
            ->assertSee('09:15')
            ->assertDontSee('Prazo de abril')
            ->assertSee('mes=2027-04', false);

        // mês inválido cai no mês atual
        $this->get(route('task.calendar', ['mes' => 'xx']))->assertOk()->assertSee(returnMonth((int) date('m')).' '.date('Y'));
    }

    public function test_format_date_due_uses_only_the_day(): void
    {
        $today = (object) ['date_due' => date('Y-m-d').' 17:30:00'];
        $yesterday = (object) ['date_due' => date('Y-m-d', strtotime('-1 day')).' 23:00:00'];
        $tomorrow = (object) ['date_due' => date('Y-m-d', strtotime('+1 day')).' 08:00:00'];

        $this->assertStringContainsString('hoje', $this->render($today));
        $this->assertStringContainsString('color: red', $this->render($yesterday));
        $this->assertStringNotContainsString('color: red', $this->render($tomorrow));
    }

    private function render($model): string
    {
        ob_start();
        formatDateDue($model);

        return ob_get_clean();
    }
}
