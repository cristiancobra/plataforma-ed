<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use Tests\Feature\Concerns\CreatesAuthenticatedUser;
use Tests\TestCase;

/**
 * Seção de pagamentos do detalhe da fatura (x-sections.transactions): uma fatura com pagamento na lixeira
 * dava erro 500, porque o bloco de "apagados" tratava cada pagamento como fatura ($transaction->transactions).
 */
class InvoiceTransactionsSectionTest extends TestCase
{
    use RefreshDatabase;
    use CreatesAuthenticatedUser;

    protected function setUp(): void
    {
        parent::setUp();
        Schema::disableForeignKeyConstraints();
    }

    public function test_section_lists_active_and_trashed_payments(): void
    {
        $user = $this->loginAsAccountOwner();

        $bankAccount = BankAccount::forceCreate([
            'account_id' => $user->account_id,
            'name' => 'Conta Corrente Teste',
            'opening_balance' => 0,
            'status' => 'ativa',
        ]);

        $invoice = Invoice::forceCreate([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'contact_id' => $user->contact_id,
            'company_id' => 0,
            'identifier' => 1,
            'type' => 'crédito',
            'date_creation' => now()->toDateString(),
            'pay_day' => now()->toDateString(),
            'expiration_date' => now()->toDateString(),
            'number_installment' => 1,
            'number_installment_total' => 1,
            'status' => 'aprovada',
            'trash' => 0,
        ]);

        $active = Transaction::forceCreate([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'invoice_id' => $invoice->id,
            'bank_account_id' => $bankAccount->id,
            'type' => 'crédito',
            'pay_day' => now()->toDateString(),
            'value' => 150,
            'status' => 'paga',
            'trash' => 0,
        ]);

        $trashed = Transaction::forceCreate([
            'account_id' => $user->account_id,
            'user_id' => $user->id,
            'invoice_id' => $invoice->id,
            'bank_account_id' => $bankAccount->id,
            'type' => 'crédito',
            'pay_day' => now()->toDateString(),
            'value' => 99,
            'status' => 'paga',
            'trash' => 1,
        ]);

        // fora de uma requisição HTTP o middleware não compartilha $errors com as views
        view()->share('errors', new ViewErrorBag());
        $html = (string) $this->blade('<x-sections.transactions :invoice="$invoice" />', ['invoice' => $invoice]);

        // pagamento ativo e o da lixeira aparecem, cada um com o link do próprio pagamento
        $this->assertStringContainsString(route('transaction.show', ['transaction' => $active]), $html);
        $this->assertStringContainsString(route('transaction.show', ['transaction' => $trashed]), $html);
        $this->assertStringContainsString('99,00', $html);

        // o botão do pagamento na lixeira restaura o pagamento (não uma fatura com o mesmo id)
        $this->assertStringContainsString(route('transaction.restore', ['transaction' => $trashed]), $html);
        $this->assertStringNotContainsString(route('invoice.restore', ['invoice' => $trashed->id]), $html);
    }
}
