<?php

namespace Tests\Feature;

use App\Models\Collection as CollectionItem;
use App\Models\CollectionType;
use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesAuthenticatedUser;
use Tests\TestCase;

class CollectionGoalTest extends TestCase
{
    use RefreshDatabase;
    use CreatesAuthenticatedUser;

    private function makeGoal($accountId, string $name): Goal
    {
        $goal = new Goal([
            'department' => 'administrative',
            'name' => $name,
            'date_start' => now(),
            'date_due' => now()->addYear(),
            'date_conclusion' => now()->addYear(),
            'trash' => 0,
            'status' => 'ativo',
            'type' => 'monthly',
        ]);
        $goal->account_id = $accountId;
        $goal->save();

        return $goal;
    }

    public function test_item_saves_goal_and_index_filters_by_it(): void
    {
        $user = $this->loginAsAccountOwner();
        $type = CollectionType::create(['account_id' => $user->account_id, 'name' => 'Computador', 'category' => 'físico']);
        $goal = $this->makeGoal($user->account_id, 'Edital Alpha');

        $payload = ['type_id' => $type->id, 'initial_location' => 'Sala 1', 'status' => 'available'];

        $this->post(route('collection.store'), $payload + ['name' => 'Com meta', 'goal_id' => $goal->id])
            ->assertSessionHasNoErrors();
        $this->post(route('collection.store'), $payload + ['name' => 'Sem meta'])
            ->assertSessionHasNoErrors();

        $item = CollectionItem::where('name', 'Com meta')->first();
        $this->assertSame($goal->id, $item->goal_id);
        $this->assertTrue($goal->collections->contains($item));

        $this->get(route('collection.show', $item))->assertOk()->assertSee('Edital Alpha');
        $this->get(route('collection.create'))->assertOk()->assertSee('name="goal_id"', false)->assertSee('Edital Alpha');
        $this->get(route('collection.edit', $item))->assertOk()->assertSee('name="goal_id"', false);
        $this->get(route('collection.index', ['goal_id' => $goal->id]))
            ->assertOk()->assertSee('Com meta')->assertDontSee('Sem meta');
    }

    public function test_goal_from_another_account_is_rejected(): void
    {
        $user = $this->loginAsAccountOwner();
        $type = CollectionType::create(['account_id' => $user->account_id, 'name' => 'Computador', 'category' => 'físico']);
        $foreign = $this->makeGoal($user->account_id + 999, 'Alheia');

        $this->post(route('collection.store'), [
            'name' => 'X', 'type_id' => $type->id, 'initial_location' => 'Sala 1', 'status' => 'available', 'goal_id' => $foreign->id,
        ])->assertSessionHasErrors('goal_id');
    }
}
