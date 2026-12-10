@extends('layouts/master')

@section('title', match ($typeTransactions) {
    'crédito' => 'ENTRADAS',
    'débito' => 'SAÍDAS',
    'transferência' => 'TRANSFERÊNCIAS',
    default => 'TRANSAÇÕES',
})

@section('image-top')
    <i class="fas fa-exchange-alt"></i>
@endsection

@section('buttons')
    <x-buttons.list model='transaction' :principalColor=$principalColor ?? null />
@endsection

@php
    $invoiceOptions = [];
    foreach ($invoices as $invoice) {
        $invoiceOptions[$invoice->id] = trim(
            $invoice->id . ' - ' . ($invoice->opportunity?->company?->name ?? '') . ' ' . ($invoice->company?->name ?? ''),
        ) . ' - ' . formatCurrencyReal($invoice->totalPrice) . ' - ' . dateBr($invoice->pay_day);
    }
@endphp

@section('main')
    <form action="{{ route('transaction.store') }}" method="post">
        @csrf
        <input type="hidden" name="typeTransactions" value="{{ $typeTransactions }}">
        @if (!empty(request('invoiceType')))
            <input type="hidden" name="type" value="{{ request('invoiceType') }}">
        @elseif (in_array($typeTransactions, ['crédito', 'débito', 'transferência']))
            <input type="hidden" name="type" value="{{ $typeTransactions }}">
        @endif

        <x-form.section title="ORIGEM" icon="fas fa-university">
            <div class="row">
                <x-form.select name="user_id" label="REGISTRADO POR:" :options="$users" labelField="contact.name"
                    :selected="auth()->id()" :placeholder="false" col="md-6" />
                <x-form.select name="bank_account_id" :label="$typeTransactions == 'transferência' ? 'CONTA DE ORIGEM:' : 'CONTA:'"
                    :options="$bankAccounts" :placeholder="false" col="md-6" />
                @if ($typeTransactions == 'transferência')
                    <x-form.select name="bank_account_destiny_id" label="CONTA DE DESTINO:" :options="$bankAccounts"
                        :placeholder="false" col="md-6" />
                @endif
                @if ($typeTransactions != 'transferência')
                    @if (!empty(request('invoiceId')))
                        <input type="hidden" name="invoice_id" value="{{ request('invoiceId') }}">
                    @else
                        <x-form.select name="invoice_id" label="FATURA:" :options="$invoiceOptions" :placeholder="false" col="md-6">
                            <x-form.add-link route="invoice.create" label="Nova fatura" />
                        </x-form.select>
                    @endif
                @endif
            </div>
        </x-form.section>

        <x-form.section title="PAGAMENTO" icon="fas fa-dollar-sign">
            <div class="row">
                <x-form.input type="date" name="pay_day" label="DATA:" :value="request('pay_day') ?: date('Y-m-d')" col="md-4" />
                <x-form.input name="value" label="VALOR:" currency :value="formatCurrencyReal($invoiceTotalPrice)" col="md-4" />
                <x-form.select name="payment_method" label="MEIO DE PAGAMENTO:" :options="returnPaymentMethods()"
                    :placeholder="false" col="md-4" />
            </div>
        </x-form.section>

        <x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
            <x-form.textarea name="observations" rows="5" editor />
        </x-form.section>

        <x-form.actions saveTitle="Criar transação" />
    </form>
@endsection
