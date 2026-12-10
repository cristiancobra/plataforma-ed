@extends('layouts/show')

@section('title', 'MOVIMENTAÇÕES')

@section('image-top')
    <i class="fas fa-exchange-alt"></i>
@endsection

@section('actions')

    <x-buttons.edit model="transaction" :object="$transaction" parameter2="typeTransactions" :value2="$transaction->type" />
@endsection

@section('buttons')
    <x-buttons.list model='transaction' :principalColor=$principalColor ?? null />
@endsection

@section('trash')
    <x-buttons.trash :object="$transaction" model="transaction" />
@endsection

@section('name')
    {{ $transaction->type }} por {{ strtoupper($transaction->payment_method) }} em
    {{ strtoupper($transaction->bankAccount->name) }}
@endsection

@section('priority')
    <div class='pb-2 pt-1' style='background-color: var(--principal-color, #874983); border-radius:30px'>
        {{ date('d/m/Y', strtotime($transaction->pay_day)) }}
    </div>
@endsection

@section('status')
    @if ($transaction->value < 0)
        <div class='pe-4 pb-2 pt-1' style='background-color: #FDDBDD;border-radius:30px;text-align: right'>
            {{ formatCurrencyReal($transaction->value) }}
        </div>
    @else
        <div class='pe-4 pb-2 pt-1' style='background-color: lightblue;border-radius:30px;text-align: right'>
            {{ formatCurrencyReal($transaction->value) }}
        </div>
    @endif
@endsection

@section('description')
    {!! html_entity_decode($transaction->observations) !!}
@endsection


@section('fieldsId')
    @php
        $txProposal = $transaction->invoice->proposal ?? null;
    @endphp
    <x-show.field-grid :items="[
        ['label' => 'ORGANIZAÇÃO', 'value' => $txProposal->company->name ?? 'Pessoa física',
            'href' => isset($txProposal->company->name) ? route('company.show', ['company' => $txProposal->company_id]) : null],
        ['label' => 'RESPONSÁVEL', 'value' => $transaction->user->contact->name ?? 'foi excluído',
            'href' => isset($transaction->user->contact->name) ? route('user.show', ['user' => $transaction->user_id]) : null],
        ['label' => 'OPORTUNIDADE', 'value' => $txProposal->opportunity->name ?? 'Não possui',
            'href' => isset($txProposal->opportunity->name) ? route('opportunity.show', ['opportunity' => $txProposal->opportunity_id]) : null],
        ['label' => 'CONTA', 'value' => $transaction->bankAccount->name ?? 'conta excluída',
            'href' => $transaction->bankAccount ? route('bankAccount.show', ['bankAccount' => $transaction->bank_account_id]) : null],
        ['label' => 'FATURA', 'value' => $transaction->invoice->identifier ?? 'Não possui',
            'href' => isset($transaction->invoice) ? route('invoice.show', ['invoice' => $transaction->invoice_id]) : null],
        ['label' => 'MÉTODO', 'value' => $transaction->payment_method],
        ['label' => $type == 'débito' ? 'DESPESA' : 'PROPOSTA', 'value' => $txProposal->name ?? 'Não possui',
            'href' => $txProposal ? route('proposal.show', ['proposal' => $transaction->invoice->proposal_id]) : null],
    ]" />
@endsection

@section('main')
    <br>
    <p class='fields'>Criado em: {{ date('d/m/Y H:i', strtotime($transaction->created_at)) }}
    @endsection
