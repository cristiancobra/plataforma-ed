<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Concerns\CreatesAuthenticatedUser;
use Tests\TestCase;

/**
 * Middleware roles: rotas com model vinculado de outra conta devem dar 403 mesmo sem um case próprio no switch
 * (ex.: transaction.trash / transaction.restore).
 */
class RolesTenantOwnershipTest extends TestCase
{
    use RefreshDatabase;
    use CreatesAuthenticatedUser;

    protected function setUp(): void
    {
        parent::setUp();
        Schema::disableForeignKeyConstraints();
    }

    private function transactionFor(int $accountId, int $userId, int $trash = 0): Transaction
    {
        return Transaction::forceCreate([
            'account_id' => $accountId,
            'user_id' => $userId,
            'invoice_id' => 0,
            'bank_account_id' => 0,
            'type' => 'crédito',
            'pay_day' => now()->toDateString(),
            'value' => 10,
            'status' => 'paga',
            'trash' => $trash,
        ]);
    }

    public function test_cannot_trash_or_restore_another_accounts_transaction(): void
    {
        $user = $this->loginAsAccountOwner();
        $otherAccountId = $user->account_id + 1000;

        $foreign = $this->transactionFor($otherAccountId, $user->id);
        $this->put(route('transaction.trash', $foreign))->assertForbidden();
        $this->assertSame(0, (int) $foreign->fresh()->trash);

        $foreignTrashed = $this->transactionFor($otherAccountId, $user->id, 1);
        $this->put(route('transaction.restore', $foreignTrashed))->assertForbidden();
        $this->assertSame(1, (int) $foreignTrashed->fresh()->trash);
    }

    public function test_can_trash_own_transaction(): void
    {
        $user = $this->loginAsAccountOwner();
        $own = $this->transactionFor($user->account_id, $user->id);

        $this->put(route('transaction.trash', $own))->assertRedirect();
        $this->assertSame(1, (int) $own->fresh()->trash);
    }
}
