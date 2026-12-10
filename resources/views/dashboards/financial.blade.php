@extends('layouts/master')

@section('title', 'FINANCEIRO')

@section('image-top')
    <i class="fa fa-money-bill"></i>
@endsection

@section('buttons')
@endsection

@section('main')
    <x-dashboard.cards>
        <x-dashboard.card icon="fas fa-donate" title="PROPOSTAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova proposta', 'href' => route('proposal.create', ['type' => 'receita'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as propostas', 'href' => route('proposal.index', ['type' => 'receita'])],
            ['icon' => 'fas fa-paperclip', 'title' => 'minhas propostas', 'href' => route('proposal.index', ['type' => 'receita', 'user_id' => auth()->user()->id])],
        ]" />
        <x-dashboard.card icon="fas fa-boxes" title="DESPESAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo item de despesa', 'href' => route('proposal.create', ['type' => 'despesa'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas os itens de desepsas', 'href' => route('proposal.index', ['type' => 'despesa'])],
        ]" />
        <x-dashboard.card icon="fas fa-truck" title="FORNECEDORES" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo fornecedor', 'href' => route('company.create', ['typeCompanies' => 'fornecedor'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todos os fornecedores', 'href' => route('company.index', ['typeCompanies' => 'fornecedor'])],
        ]" />
        <x-dashboard.card icon="fas fa-boxes" title="ITENS DE DESPESA" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'novo item de despesa', 'href' => route('product.create', ['variation' => 'despesa'])],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas os itens de desepsas', 'href' => route('product.index', ['variation' => 'despesa'])],
        ]" />
        <x-dashboard.card icon="fas fa-piggy-bank" title="CONTAS BANCÁRIAS" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'nova conta bancária', 'href' => route('bankAccount.create')],
            ['icon' => 'fas fa-list-alt', 'title' => 'todas as contas bancárias', 'href' => route('bankAccount.index')],
        ]" />
    </x-dashboard.cards>

    <x-dashboard.ledger icon="fas fa-check-square" title="PAGAMENTOS" :moreHref="route('transaction.index')"
        moreLabel="ver todas as movimentações" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'registrar nova entrada', 'color' => '#0088ff', 'href' => route('transaction.create', ['typeTransactions' => 'crédito'])],
            ['icon' => 'fas fa-list', 'title' => 'todas as entradas', 'color' => '#0088ff', 'href' => route('transaction.index', ['type' => 'crédito'])],
            ['icon' => 'fas fa-minus-circle', 'title' => 'registrar nova saída', 'color' => '#c40233', 'href' => route('transaction.create', ['typeTransactions' => 'débito'])],
            ['icon' => 'fas fa-list', 'title' => 'todas as saídas', 'color' => '#c40233', 'href' => route('transaction.index', ['type' => 'débito'])],
            ['icon' => 'fas fa-sync-alt', 'title' => 'registrar nova transferência', 'href' => route('transaction.createTransfer', ['typeTransactions' => 'transferência'])],
        ]">
        @foreach ($transactions as $transaction)
            <x-dashboard.ledger-row :href="route('transaction.show', ['transaction' => $transaction->id])"
                :color="$transaction->type == 'crédito' ? '#0088ff' : '#c40233'">
                <span class="dash-ledger-date">{{ dateBr($transaction->pay_day) }}</span>
                <span class="dash-ledger-text">
                    @if ($transaction->bankAccount)
                        <a href="{{ route('bankAccount.show', ['bankAccount' => $transaction->bankAccount->id]) }}">{{ $transaction->bankAccount->name }}</a>
                    @else
                        conta excluída
                    @endif
                </span>
                <span class="dash-ledger-text">
                    @if (isset($transaction->invoice->proposal->company->name))
                        <a href="{{ route('company.show', ['company' => $transaction->invoice->proposal->company->id]) }}">{{ $transaction->invoice->proposal->company->name }}</a>
                    @elseif(isset($transaction->invoice->proposal->contact->name))
                        <a href="{{ route('contact.show', ['contact' => $transaction->invoice->proposal->contact->id]) }}">{{ $transaction->invoice->proposal->contact->name }}</a>
                    @elseif($transaction->type == 'transferência')
                        {{ $transaction->account->name }}
                    @else
                        Não possui
                    @endif
                </span>
                <span class="dash-ledger-value">{{ formatCurrencyReal($transaction->value) }}</span>
            </x-dashboard.ledger-row>
        @endforeach
    </x-dashboard.ledger>

    <x-dashboard.ledger icon="fas fa-calendar-times" title="FATURAS" :moreHref="route('invoice.index')"
        moreLabel="ver todas as faturas" :links="[
            ['icon' => 'fas fa-plus-circle', 'title' => 'registrar nova entrada', 'color' => '#0088ff', 'href' => route('invoice.create', ['typeInvoices' => 'receita'])],
            ['icon' => 'fas fa-list', 'title' => 'todas as entradas', 'color' => '#0088ff', 'href' => route('invoice.index', ['type' => 'receita'])],
            ['icon' => 'fas fa-minus-circle', 'title' => 'registrar nova saída', 'color' => '#c40233', 'href' => route('invoice.create', ['typeInvoices' => 'despesa'])],
            ['icon' => 'fas fa-list', 'title' => 'todas as saídas', 'color' => '#c40233', 'href' => route('invoice.index', ['type' => 'despesa'])],
        ]">
        @foreach ($invoices as $invoice)
            <x-dashboard.ledger-row :href="route('invoice.show', ['invoice' => $invoice])"
                :color="$invoice->type == 'receita' ? '#0088ff' : '#c40233'">
                <span class="dash-ledger-date">{{ dateBr($invoice->pay_day) }}</span>
                <span class="dash-ledger-text">
                    @if ($invoice->proposal)
                        <a href="{{ route('proposal.show', ['proposal' => $invoice->proposal]) }}">{{ $invoice->proposal->name }}</a>
                    @else
                        não possui
                    @endif
                </span>
                <span class="dash-ledger-text">
                    @if ($invoice->proposal?->company)
                        {{ $invoice->proposal->company->name }}
                    @elseif($invoice->proposal?->contact)
                        {{ $invoice->proposal->contact->name }}
                    @elseif($invoice->type == 'transferência')
                        {{ $invoice->account->name }}
                    @else
                        Não possui
                    @endif
                </span>
                <span class="dash-ledger-value">{{ formatCurrencyReal($invoice->totalPrice) }}</span>
                <span class="dash-ledger-value">{{ formatCurrencyReal($invoice->value) }}</span>
            </x-dashboard.ledger-row>
        @endforeach
    </x-dashboard.ledger>

    <div class="dash-summaries">
        <x-dashboard.summary image="images/financial-planning.png" :rows="[
            ['label' => 'VENDIDO:', 'value' => formatCurrency($estimatedRevenueMonthly)],
            ['label' => 'COMPROMETIDO:', 'value' => formatCurrency($estimatedExpenseMonthly)],
            ['label' => 'SALDO:', 'value' => formatCurrency($estimatedRevenueMonthly - $estimatedExpenseMonthly)],
        ]" />
        <x-dashboard.summary image="images/invoice.png" :rows="[
            ['label' => 'ENTRADAS:', 'value' => formatCurrency($revenueMonthly), 'href' => route('transaction.index')],
            ['label' => 'SAÍDAS:', 'value' => formatCurrency($expenseMonthly)],
            ['label' => 'SALDO:', 'value' => formatCurrency($revenueMonthly + $expenseMonthly)],
        ]" />
        <x-dashboard.summary image="images/financeiro.png" :rows="$bankAccounts->map(fn ($bankAccount) => [
            'label' => $bankAccount->name,
            'value' => formatCurrency($bankAccount->balance),
            'href' => route('bankAccount.show', ['bankAccount' => $bankAccount]),
        ])->all()" />
    </div>
@endsection
