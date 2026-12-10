@extends('layouts/index')

@section('title', $config['title'])

@section('image-top')
    <i class="{{ $config['icon'] }}"></i>
@endsection


@section('buttons')
    <x-buttons.trash-index :trash-status="$trashStatus" :parameter="'proposal'" />

    <x-buttons.create model="proposal" parameter="type" :value="$type" />
@endsection

@section('filter')
    <x-table.filter :action="route('proposal.index')" :reset-url="route('proposal.index', ['type' => $type])" :total-filtered="$proposals->total()"
        :filters-active="collect(request()->except(['page', 'trash', 'type']))->filter(fn ($v) => !is_null($v) && trim($v) !== '')->isNotEmpty()">
        <input type="hidden" name="type" value="{{ $type }}">
        @if (request('trash'))
            <input type="hidden" name="trash" value="1">
        @endif
        <x-filter.input name="name" placeholder="nome da proposta" />
        <x-filter.input name="date_start" type="date" title="Data inicial" />
        <x-filter.input name="date_end" type="date" title="Data final" />
        <x-filter.select name="company_id" :options="$companies->pluck('name', 'id')->all()" placeholder="Todas as organizações" />
        <x-filter.select name="contact_id" :options="$contacts->pluck('name', 'id')->all()" placeholder="Todos os contatos" />
        <x-filter.select name="product_id" :options="$products->pluck('name', 'id')->all()" placeholder="Todos os produtos" />
        <x-filter.select name="status" :options="returnInvoiceStatusToFilter()" placeholder="Todas as situações" />
    </x-table.filter>
@endsection

@section('table')
    <x-table.header :background-color="$principalColor" :columns="[
        ['label' => 'NOME', 'class' => 'col-4'],
        ['label' => 'CONTATO', 'class' => 'col-2'],
        ['label' => $config['companyLabel'], 'class' => 'col-2'],
        ['label' => 'VENCIMENTO', 'class' => 'col-1'],
        ['label' => 'TOTAL', 'class' => 'col-1'],
        ['label' => 'SALDO', 'class' => 'col-1'],
        ['label' => 'PAGAMENTO', 'class' => 'col-1'],
    ]" />

    @foreach ($proposals as $proposal)
        <div class="row row-link table2 position-relative"
            data-href="{{ route('proposal.show', ['proposal' => $proposal, 'type' => $type]) }}"
            style="color: {{ $principalColor }}; border-left-color: {{ $complementaryColor }}">
            <div class="cel col-4 justify-content-start">
                {{ $proposal->name ?: 'Sem nome' }}
            </div>
            <div class="cel col-2">
                {{ $proposal->contact->name ?? 'não possui' }}
            </div>
            <div class="cel col-2">
                {{ $proposal->company->name ?? 'não possui' }}
            </div>
            <div class="cel col-1"
                @if ($proposal->status == 'aprovada' and $proposal->pay_day < date('Y-m-d')) style="color: red" @endif>
                {{ date('d/m/Y', strtotime($proposal->pay_day)) }}
            </div>
            <div class="cel col-1 justify-content-end" @if ($proposal->totalPrice <= 0) style="color: red" @endif>
                {{ formatCurrencyReal($proposal->totalPrice) }}
            </div>
            <div class="cel col-1 justify-content-end" @if ($proposal->paid <= 0) style="color: red" @endif>
                {{ formatCurrencyReal($proposal->balance) }}
            </div>
            <div class="cel col-1">
                {{ faiconInvoiceStatus($proposal->status) }}
            </div>
        </div>
    @endforeach

@endsection

@section('pagination')
    <div class="mt-3">{{ $proposals->appends(request()->query())->links() }}</div>
@endsection
