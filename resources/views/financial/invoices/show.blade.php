@extends('layouts/show')

@section('title', 'FATURAS')

@section('image-top')
    <i class="fas fa-file-invoice-dollar"></i>
@endsection

@section('actions')
    <x-buttons.pdf :object="$invoice" model="invoice" :principalColor="$principalColor" />
    <x-buttons.email :object="$invoice" model="invoice" route="invoice.email" :principalColor="$principalColor" />
    <x-buttons.edit model="invoice" :object="$invoice" :principalColor="$principalColor" />
@endsection

@section('buttons')
    <x-buttons.list model="invoice" parameter="typeInvoices" :value="$typeInvoices" :principalColor="$principalColor" />
@endsection

@section('trash')
    <x-buttons.trash :object="$invoice" model="invoice" />
@endsection

@if ($invoice->opportunity)
    @section('name', $invoice->proposal->name)
@else
    @section('name', 'sem oportunidade')
@endif


@section('priority', $priority)


@section('status', $status)


@section('fieldsId')
    @php
        $invoiceItems = [
            ['label' => 'ORGANIZAÇÃO', 'value' => $invoice->proposal->company->name ?? 'Pessoa física'],
            ['label' => 'RESPONSÁVEL', 'value' => $invoice->user->contact->name ?? 'foi excluído'],
            ['label' => 'CONTATO', 'value' => $invoice->contact->name ?? 'Não possui'],
            ['label' => 'IDENTIFICADOR', 'value' => $invoice->identifier],
        ];
        if (isset($invoice->proposal->opportunity)) {
            $invoiceItems[] = ['label' => 'OPORTUNIDADE', 'value' => $invoice->proposal->opportunity->name,
                'href' => route('opportunity.show', ['opportunity' => $invoice->proposal->opportunity])];
        }
        $invoiceItems[] = ['label' => 'CONTRATO', 'value' => empty($invoice->contract_id) ? 'Sem contrato' : ($invoice->contract->name ?? 'Sem contrato'),
            'href' => empty($invoice->contract_id) ? null : route('contract.show', ['contract' => $invoice->contract_id])];
        $invoiceItems[] = ['label' => $variation == 'débito' ? 'DESPESA' : 'PROPOSTA', 'value' => $invoice->proposal->name ?? 'Não possui',
            'href' => isset($invoice->proposal) ? route('proposal.show', ['proposal' => $invoice->proposal_id]) : null];
        $invoiceItems[] = ['label' => 'PARCELA', 'value' => $invoice->number_installment . ($invoice->proposal ? ' de ' . $invoice->proposal->installment : '')];
        $invoiceItems[] = ['label' => 'SALDO', 'value' => $invoice->totalBalance < 0 ? $invoice->totalBalance : '0,00'];
        $invoiceItems[] = ['label' => 'VALOR', 'value' => $invoice->totalPrice];
    @endphp
    <x-show.field-grid :items="$invoiceItems" />
@endsection

    @section('description')
        {!! html_entity_decode($invoice->description) !!}
    @endsection

    @section('date_start')
        <div class='circle-date-start'>
            @if ($invoice->date_creation == null)
                indefinida
            @else
                {{ date('d/m/Y', strtotime($invoice->date_creation)) }}
            @endif
        </div>
        <p class='labels' style='text-align: center'>
            CRIAÇÃO
        </p>
    @endsection

    @section('date_due')
        <div class='circle-date-due'>
            @if ($invoice->expiration_date == null)
                indefinida
            @else
                {{ date('d/m/Y', strtotime($invoice->expiration_date)) }}
            @endif
        </div>
        <p class='labels' style='text-align: center'>
            VALIDADE
        </p>
    @endsection

    @section('date_conclusion')
        <div class='circle-date-conclusion'>
            @if ($invoice->pay_day == null)
                indefinida
            @else
                {{ date('d/m/Y', strtotime($invoice->pay_day)) }}
            @endif
        </div>
        <p class='labels' style='text-align: center'>
            VENCIMENTO
        </p>
    @endsection

    @section('attachments')
        <x-attachments-section :attachments="$invoice->attachments" modelId="{{ $invoice->id }}" modelIdField="invoice_id"
            :types="['nota_fiscal', 'boleto', 'comprovante']" :principalColor="$principalColor" title="DOCUMENTOS" />
    @endsection

    @section('main')
        <x-sections.transactions :invoice='$invoice' />

        <p class='labels'> Criado em: {{ date('d/m/Y H:i', strtotime($invoice->created_at)) }} </p>
    @endsection
