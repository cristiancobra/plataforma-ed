@extends('layouts/master')

@section('title', 'TRANSFERÊNCIA')

@section('image-top')
    <i class="fas fa-exchange-alt"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model='transaction' :principalColor=$principalColor ?? null />
@endsection

@section('main')
    <form action="{{ route('transaction.storeTransfer') }}" method="post">
        @csrf

        <x-form.section title="CONTAS" icon="fas fa-university">
            <div class="row">
                <x-form.select name="user_id" label="REGISTRADO POR:" :options="$users" labelField="contact.name"
                    :selected="auth()->id()" :placeholder="false" col="md-12" />
                <x-form.select name="bank_account_id" label="CONTA DE ORIGEM:" :options="$bankAccounts"
                    :placeholder="false" col="md-6" />
                <x-form.select name="bank_account_destiny_id" label="CONTA DE DESTINO:" :options="$bankAccounts"
                    :placeholder="false" col="md-6" />
            </div>
        </x-form.section>

        <x-form.section title="TRANSFERÊNCIA" icon="fas fa-dollar-sign">
            <div class="row">
                <x-form.input type="date" name="pay_day" label="DATA:" :value="request('pay_day') ?: date('Y-m-d')" col="md-4" />
                <x-form.input name="value" label="VALOR:" currency col="md-4" />
                <x-form.select name="payment_method" label="MEIO DE PAGAMENTO:" :options="returnPaymentMethods()"
                    :placeholder="false" col="md-4" />
            </div>
        </x-form.section>

        <x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
            <x-form.textarea name="observations" rows="5" editor />
        </x-form.section>

        <x-form.actions saveTitle="Criar transferência" />
    </form>
@endsection
