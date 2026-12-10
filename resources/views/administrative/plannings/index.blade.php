@extends('layouts/index')

@section('title', 'PLANEJAMENTO')

@section('image-top')
    <i class="fas fa-calendar-check"></i>
@endsection


@section('buttons')
    <x-buttons.create model="planning" :principalColor="$principalColor ?? null" />
@endsection

@section('table')
    <x-table.header :background-color="$principalColor" class="mt-2 mb-4" :columns="[
        ['label' => 'NOME', 'class' => 'col-4'],
        ['label' => 'MESES', 'class' => 'col-1'],
        ['label' => 'DESPESAS', 'class' => 'col-1'],
        ['label' => 'CRESCIMENTO DESPESAS', 'class' => 'col-1'],
        ['label' => 'CUSTOS', 'class' => 'col-1'],
        ['label' => 'IMPOSTOS', 'class' => 'col-1'],
        ['label' => 'RECEITAS', 'class' => 'col-1'],
        ['label' => 'CRESCIMENTO RECEITAS', 'class' => 'col-1'],
        ['label' => 'LUCRO', 'class' => 'col-1'],
    ]" />

    @foreach ($plannings as $planning)
        <div class="row row-link table2 position-relative" data-href="{{ route('planning.show', ['planning' => $planning]) }}"
            style="color: {{ $principalColor }}; border-left-color: {{ $complementaryColor }}">
            <div class='cel col-4 justify-content-start'>
                {{ $planning->name }}
            </div>
            <div class='cel col-1'>
                {{ $planning->months }}
            </div>
            <div class='cel col-1 justify-content-end'>
                {{ formatCurrencyReal($planning->expenses) }}
            </div>
            <div class='cel col-1'>
                {{ $planning->increased_expenses }} %
            </div>
            <div class='cel col-1 justify-content-end'>
                {{ formatCurrencyReal($planning->cost1 + $planning->cost2 + $planning->cost3) }}
            </div>
            <div class='cel col-1 justify-content-end'>
                {{ formatCurrencyReal(($planning->price * $planning->tax_rate) / 100) }}
            </div>
            <div class='cel col-1 justify-content-end'>
                {{ formatCurrencyReal($planning->total_price) }}
            </div>
            <div class='cel col-1'>
                {{ $planning->growth_rate }} %
            </div>
            <div class='cel col-1 justify-content-end'>
                {{ formatCurrencyReal($planning->price) }}
            </div>
        </div>
    @endforeach
    <p style="text-align: right">
        <br>
        {{ $plannings->links() }}
    </p>
    <br>
@endsection
