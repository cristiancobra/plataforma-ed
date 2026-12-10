@extends('layouts/master')

@section('title', 'VENDAS POR PRODUTO')

@section('image-top')
    <i class="fas fa-donate"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    {{ createButtonFilter() }}
    {{ createButtonPdfReport('proposal') }}

    <x-buttons.list model='product' :principalColor=$principalColor ?? null />
@endsection

@section('main')

    <div class="row mt-4 align-items-center">
        <div class="col-12 col-lg-7">
            <canvas id="chart" style="width: 100%; height: auto; max-width: 100%"></canvas>
        </div>
        <div class="col-12 col-lg-5 pt-3 pt-lg-0">
            <x-report.year-filter id="filter" :action="route('product.report')" :year="$year" />
        </div>
    </div>



    <x-report.scroll>
    <!--cabeçalho de mais vendidos-->
    <div class="row table-header mt-5">
        <div class="col justify-content-center" style='font-weight: 600'>
            MAIS VENDIDOS
        </div>
    </div>


    <!--linhas de mais vendidos-->

    @php
        $counterArray = 1;
        $counterMonth = 1;
    @endphp

    <div class="container m-0 mt-4 p-0"
        style='
         border-style: solid;
         border-width: 1px;
         border-color: darkblue;
         border-radius: 8px;
             overflow: hidden;
         '>
        <div class="row m-0">
            <div class="cel col-2 m-0 pt-1 pb-1 justify-content-start"
                style='
         background-color: #4863A0;
         color:white;
         font-weight: 600;
         '>
                ITENS
            </div>

            @while ($counterMonth <= 12)
                <div class='cel col justify-content-end'
                    style='
         background-color: lightblue;
         border-style: solid;
         border-width: 1px;
         border-color: darkblue;
         color: darkblue;
         font-weight: 600;
         font-size: 15px
         '>
                    <a style='color: darkblue'
                        href='{{ route('proposal.index', [
                            'status' => 'aprovada',
                            'type' => 'receita',
                            'date_start' => date("$year-$counterMonth-01"),
                            'date_end' => date("$year-$counterMonth-t"),
                        ]) }}'>

                        {{ formatCurrency($monthlyRevenues[$counterArray]) }}
                    </a>
                </div>
                @php
                    $counterMonth++;
                    $counterArray++;
                @endphp
            @endwhile

            <div class="cel col pt-1 pb-1 justify-content-end"
                style='
         background-color: #4863A0;
         color:white;
         font-size: 15px;
         font-weight: 600;
         '>
                {{ formatCurrency($annualRevenues) }}
            </div>
        </div>


        @php
            $counterArray = 1;
            $counterMonth = 1;
        @endphp

        @foreach ($products as $product)
            <div class="row m-0">
                <div class="cel col-2 justify-content-start"
                    style='
         background-color: lightblue;
         font-weight: 600;
         border-style: solid;
         border-width: 1px;
         border-color: gray;
         '>
                    {{ $product->name }}
                </div>
                @foreach ($months as $key => $month)
                    @if ($product['monthlys'][$month] != null)
                        <div class='cel col justify-content-end'
                            style='
         border-style: solid;
         border-width: 1px;
         border-color: gray;
         background-color: #e8f4f8;
         font-weight: 600;
         font-size: 15px
         '>
                        @else
                            <div class='cel col justify-content-end'
                                style='
         border-style: solid;
         border-width: 1px;
         border-color: lightgray;
         font-size: 15px
         '>
                    @endif
                    <a style="font-size: 13px"
                        href="{{ route('proposal.index', [
                            'category' => 'despesa',
                            'status' => 'aprovada',
                            'type' => 'receita',
                            'date_start' => date("$year-$key-01"),
                            'date_end' => date("$year-$key-t"),
                        ]) }}">


                        {{ formatCurrency(floatval($product['monthlys'][$month])) }}
                    </a>
            </div>
        @endforeach
        <div class="cel col justify-content-end"
            style='
                  border-style: solid;
         border-width: 1px;
         border-color: gray;
         background-color: lightblue;
         font-weight: 600
         '>
            {{ formatCurrency(floatval($product['year'])) }}
        </div>
    </div>
    @endforeach
    </div>
    </x-report.scroll>

@endsection

@section('js-scripts')
@endsection
