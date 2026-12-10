@extends('layouts/master')

@php
    $type = $transaction->type ?? ($transaction->value < 0 ? 'débito' : 'crédito');

    $invoiceLabel = fn ($invoice) => trim(
        $invoice->id . ' - ' . ($invoice->opportunity?->company?->name ?? $invoice->company?->name ?? ''),
    ) . ' - ' . formatCurrencyReal($invoice->totalPrice) . ' - ' . dateBr($invoice->pay_day);

    $invoiceOptions = [];
    if ($transaction->invoice_id) {
        $invoiceOptions[$transaction->invoice_id] = $transaction->invoice
            ? $invoiceLabel($transaction->invoice)
            : (string) $transaction->invoice_id;
    }
    foreach ($invoices as $invoice) {
        $invoiceOptions[$invoice->id] = $invoiceLabel($invoice);
    }

    $bankAccountOptions = [];
    if ($transaction->bank_account_id) {
        $bankAccountOptions[$transaction->bank_account_id] = $transaction->bankAccount?->name ?? (string) $transaction->bank_account_id;
    }
    foreach ($bankAccounts as $bankAccount) {
        $bankAccountOptions[$bankAccount->id] = $bankAccount->name;
    }

    $userOptions = [];
    if ($transaction->user_id) {
        $userOptions[$transaction->user_id] = $transaction->user?->contact?->name ?? (string) $transaction->user_id;
    }
    foreach ($users as $user) {
        $userOptions[$user->id] = $user->contact?->name;
    }
@endphp

@section('title', $type == 'crédito' ? 'ENTRADAS' : 'SAÍDAS')

@section('image-top')
    <i class="fas fa-exchange-alt"></i>
@endsection

@section('buttons')
    <x-buttons.list model='transaction' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('transaction.update', ['transaction' => $transaction, 'typeTransactions' => $type]) }}"
        method="post">
        @csrf
        @method('put')

        <x-form.section title="ORIGEM" icon="fas fa-university">
            <div class="row">
                <x-form.select name="user_id" label="REGISTRADO POR:" :options="$userOptions" :selected="$transaction->user_id"
                    :placeholder="false" col="md-4" />
                <x-form.select name="bank_account_id" label="CONTA:" :options="$bankAccountOptions"
                    :selected="$transaction->bank_account_id" :placeholder="false" col="md-4" />
                <x-form.select name="invoice_id" label="FATURA:" :options="$invoiceOptions" :selected="$transaction->invoice_id"
                    :placeholder="false" col="md-4" />
            </div>
        </x-form.section>

        <x-form.section title="PAGAMENTO" icon="fas fa-dollar-sign">
            <div class="row">
                <div class="col-12 col-md-3 mb-3">
                    <x-form.label>TIPO:</x-form.label>
                    <div class="form-control-plaintext">{{ $type }}</div>
                </div>
                <x-form.input type="date" name="pay_day" label="DATA:"
                    :value="$transaction->pay_day ? date('Y-m-d', strtotime($transaction->pay_day)) : null" col="md-3" />
                <x-form.input name="value" label="VALOR:" currency :value="formatCurrencyReal(abs($transaction->value))" col="md-3" />
                <x-form.select name="payment_method" label="MEIO DE PAGAMENTO:" :options="returnPaymentMethods()"
                    :selected="$transaction->payment_method" :placeholder="false" col="md-3" />
            </div>
        </x-form.section>

        <x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
            <x-form.textarea name="observations" :value="$transaction->observations" rows="5" editor />
        </x-form.section>

        <x-form.actions :cancelHref="route('transaction.show', ['transaction' => $transaction])" />
    </form>
@endsection
