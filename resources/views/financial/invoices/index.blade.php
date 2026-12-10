@extends('layouts/index')

@section('title', 'FATURAS')

@section('image-top')
    <i class="fas fa-file-invoice-dollar"></i>
@endsection

@section('filter')
    <x-table.filter :action="route('invoice.index')" :reset-url="route('invoice.index')" :total-filtered="$invoices->total()">
        @if (request('trash'))
            <input type="hidden" name="trash" value="1">
        @endif
        <x-filter.input name="name" placeholder="nome da proposta" />
        <x-filter.input name="date_start" type="date" title="Data inicial" />
        <x-filter.input name="date_end" type="date" title="Data final" />
        <x-filter.select name="company_id" :options="$companies->pluck('name', 'id')->all()" placeholder="Todas as organizações" />
        <x-filter.select name="contact_id" :options="$contacts->pluck('name', 'id')->all()" placeholder="Todos os contatos" />
        <x-filter.select name="status" :options="returnInvoiceStatusToFilter()" placeholder="Todas as situações" />
        <x-filter.select name="type" :options="['receita', 'despesa']" placeholder="Todos os tipos" />
    </x-table.filter>
@endsection

@section('buttons')
    <x-buttons.trash-index :trash-status="request('trash')" :parameter="'invoice'" />
    <x-buttons.icon icon="fas fa-minus" title="Nova despesa" :href="route('proposal.create', ['type' => 'despesa'])" :principalColor="$principalColor" />
    <x-buttons.icon icon="fas fa-plus" title="Nova receita" :href="route('proposal.create', ['type' => 'receita'])" :principalColor="$principalColor" />
@endsection

@section('shortcuts')
    <x-shortcut :href="route('invoice.index', ['date_start' => $monthStart, 'date_end' => $monthEnd])" label="mês atual" />
    <div class='col-6'>
        <div class='row  table-header mb-2' style="background-color: {{ $principalColor }}">
            <div class='col-1'>
                PREVISÃO
            </div>
            <div class="cel col">
                MÊS
            </div>
            <div class="cel col">
                ANO
            </div>
        </div>
        <div class='row'>
            <div class="cel col justify-content-start">
                RECEITAS:
            </div>
            <div class="cel col justify-content-end">
                + {{ formatCurrencyReal($estimatedRevenueMonthly) }}
            </div>
            <div class="cel col justify-content-end">
                + {{ formatCurrencyReal($estimatedRevenueYearly) }}
            </div>
        </div>
        <div class='row'>
            <div class="cel col justify-content-start">
                DESPESAS:
            </div>
            <div class="cel col justify-content-end">
                - {{ formatCurrencyReal($estimatedExpenseMonthly) }}
            </div>
            <div class="cel col justify-content-end">
                - {{ formatCurrencyReal($estimatedExpenseYearly) }}
            </div>
        </div>
        <div class='row'>
            <div class="cel col justify-content-start">
                SALDO:
            </div>
            <div class="cel col justify-content-end">
                {{ formatCurrencyReal($estimatedRevenueMonthly - $estimatedExpenseMonthly) }}
            </div>
            <div class="cel col justify-content-end">
                {{ formatCurrencyReal($estimatedRevenueYearly - $estimatedExpenseYearly) }}
            </div>
        </div>
    </div>
@endsection


@section('table')
    <x-table.header :background-color="$principalColor" :columns="[
        ['label' => 'ID', 'class' => 'col-1'],
        ['label' => 'PROPOSTA', 'class' => 'col-3', 'mobile' => 'title'],
        ['label' => 'CONTATO', 'class' => 'col-2'],
        ['label' => 'ORGANIZAÇÃO', 'class' => 'col-2'],
        ['label' => 'VENCIMENTO', 'class' => 'col-1'],
        ['label' => 'TOTAL', 'class' => 'col-1'],
        ['label' => 'SALDO', 'class' => 'col-1'],
        ['label' => 'SITUAÇÃO', 'class' => 'col-1'],
    ]" />

    @foreach ($invoices as $invoice)
        <div class="row row-link table2 position-relative" data-href="{{ route('invoice.show', ['invoice' => $invoice]) }}"
            style="color: {{ $principalColor }}; border-left-color: {{ $complementaryColor }}">
            <div class="cel col-1">
                {{ $invoice->identifier }}
            </div>
            <div class="cel col-3">
                {{ $invoice->proposal->name ?? 'não possui' }}
            </div>
            <div class="cel col-2">
                {{ $invoice->contact->name ?? 'não possui' }}
            </div>
            <div class="cel col-2">
                {{ $invoice->proposal->company->name ?? 'não possui' }}
            </div>
            <div class="cel col-1"
                @if ($invoice->status == 'aprovada' and $invoice->pay_day < date('Y-m-d')) style="color: red" @endif>
                {{ date('d/m/Y', strtotime($invoice->pay_day)) }}
            </div>
            <div class="cel col-1 justify-content-end"
                style="text-align: right; @if ($invoice->totalPrice < 0) color: red; @endif">
                {{ formatCurrencyReal($invoice->totalPrice) }}
            </div>
            <div class="cel col-1 justify-content-end"
                style="text-align: right; @if ($invoice->totalPrice < 0) color: red; @endif">
                {{ formatCurrencyReal($invoice->balance) }}
            </div>
            <div class="cel col-1">
                {{ faiconInvoiceStatus($invoice->status) }}
            </div>
        </div>
    @endforeach
@endsection

@section('pagination')
    <div class="mt-3">{{ $invoices->appends(request()->query())->links() }}</div>
@endsection
