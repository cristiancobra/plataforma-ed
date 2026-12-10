@extends('layouts/show')

@if ($variation == 'receita')
    @section('title', 'PRODUTOS')
@else
    @section('title', 'ITENS DE DESPESA')
@endif

@section('image-top')
    <i class="fas fa-box-open"></i>
@endsection

@section('actions')
    <x-buttons.icon icon="fas fa-shopping-cart" title="Ver na loja" :href="route('product.public', ['product' => $product])"
        target="_blank" :principalColor="$principalColor" />
    <x-buttons.icon icon="fas fa-gifts" title="Vendas deste produto" :href="route('proposal.index', ['product_id' => $product->id])"
        :principalColor="$principalColor" />
    <x-buttons.edit model="product" :object="$product" parameter2="variation" :value2="$variation" :principalColor="$principalColor" />
@endsection

@section('buttons')
    <x-buttons.list model="product" parameter="variation" :value="$variation" :principalColor="$principalColor" />
@endsection

@section('trash')
    <x-buttons.trash :object="$product" model="product" />
@endsection

@section('name', $product->name)

@section('priority')
    {{ formatShowCategory($product) }}
@endsection


@section('status')
    @if ($product->status == 'fazer' and $product->journeys()->exists())
        <div class="doing">
            fazendo
        </div>
    @else
        {{ formatShowStatus($product) }}
    @endif
@endsection


@section('fieldsId')
    @php
        // linhas rótulo / explicação / valor; 'gap' abre um espaço antes do grupo (como no layout antigo)
        $productRows = [
            ['label' => 'PREÇO', 'hint' => $variation == 'despesa' ? 'valor de compra' : 'valor de venda',
                'value' => formatCurrencyReal($product->price), 'red' => $variation == 'despesa'],
            ['label' => 'LOJA', 'hint' => 'disponibilizar na loja virtual', 'value' => $product->shop == 1 ? 'Sim' : 'Não'],
        ];
        if ($product->category != 'serviço') {
            $productRows[] = ['label' => 'ESTOQUE', 'hint' => 'situação atual', 'value' => $product->stock];
        }
        $productRows[] = ['label' => 'PRODUÇÃO', 'hint' => 'em horas', 'value' => $product->work_hours ?: 'não informado', 'gap' => true];
        if ($product->category == 'serviço') {
            $productRows[] = ['label' => 'PONTOS FUNCIONAIS', 'hint' => 'pontos para cada função de projeto', 'value' => $product->points ?: 0];
        }
        $productRows[] = ['label' => 'PRAZO DE ENTREGA', 'hint' => 'estimativa', 'value' => $product->due_date ?: 'não informado'];
        if ($variation == 'despesa') {
            $productRows[] = ['label' => 'GRUPO', 'hint' => 'classificação para gerar relatório', 'value' => $product->group, 'gap' => true];
        }
    @endphp
    <div class='col-12 col-lg-4 mb-4 mb-lg-0' style='text-align: center'>
        <div class='product-image'>
            <img src='{{ $product->image ? asset($product->image->path) : asset('images/products.png') }}' width='100%'>
        </div>
        @if ($product->cnae)
            <div class='show-label justify-content-center mt-3'>
                CNAE: {{ $product->cnae }}
            </div>
        @endif
    </div>
    <div class='col-12 col-lg-8'>
        @foreach ($productRows as $row)
            <div class='row g-0 align-items-stretch {{ !empty($row['gap']) ? 'mt-4' : '' }}'>
                <div class='col-5 col-md-4 show-label'>{{ $row['label'] }}</div>
                {{-- explicação do campo: só no tablet/desktop --}}
                <div class='d-none d-md-block col-md-4 show-field-start'>{{ $row['hint'] }}</div>
                <div class='col-7 col-md-4 show-field-end text-end' @if (!empty($row['red'])) style='color:red' @endif>
                    {{ $row['value'] }}
                </div>
            </div>
        @endforeach
    </div>
@endsection

@if ($product->type == 'produto')
    @section('stock')
        <div class='row'>
            <div class='show-field-start'>
                Quantidade em estoque
            </div>
            <div class='show-field-end text-end'>
                10
            </div>
        </div>
    @endsection
@endif

@section('description')
    {!! html_entity_decode($product->description) !!}
@endsection

@if ($variation == 'receita')
    @section('main')
        <div class='row show-label-large mt-5'>
            PRECIFICAÇÃO
        </div>
        <div class='row description-field'>

            <div class='col-lg-3 col-xs-6' style='text-align: center'>
                <div class='show-label'>
                    CUSTO 1
                </div>
                <div class='show-label'>
                    CUSTO 2
                </div>
                <div class='show-label'>
                    CUSTO 3
                </div>
                <div class='show-label'>
                    IMPOSTO
                </div>
                <div class='show-label'>
                    MARGEM DE CONTRIBUIÇÃO
                </div>
                <div class='show-label'>
                    PREÇO
                </div>
            </div>

            <div class='col-lg-7 col-xs-6' style='text-align: center'>
                <div class='show-field-start'>
                    @if ($product->cost1_description)
                        {{ $product->cost1_description }}
                    @else
                        não possui
                    @endif
                </div>
                <div class='show-field-start'>
                    @if ($product->cost2_description)
                        {{ $product->cost2_description }}
                    @else
                        não possui
                    @endif
                </div>
                <div class='show-field-start'>
                    @if ($product->cost3_description)
                        {{ $product->cost3_description }}
                    @else
                        não possui
                    @endif
                </div>
                <div class='show-field-start'>
                    {{ $product->tax_rate }} %
                </div>
                <div class='show-field-start'>
                    preço menos custos
                </div>
                <div class='show-field-start'>
                    valor de venda
                </div>
            </div>


            <div class='col-lg-2 col-xs-6' style='text-align: center'>
                <div class='show-field-end text-end' style='color:red'>
                    - {{ formatCurrencyReal($product->cost1) }}
                </div>
                <div class='show-field-end text-end' style='color:red'>
                    - {{ formatCurrencyReal($product->cost2) }}
                </div>
                <div class='show-field-end text-end' style='color:red'>
                    - {{ formatCurrencyReal($product->cost3) }}
                </div>
                <div class='show-field-end text-end' style='color:red'>
                    - {{ formatCurrencyReal($product->taxPrice) }}
                </div>
                <div class='show-field-end text-end'>
                    {{ formatCurrencyReal($product->margin) }}
                </div>
                <div class='show-field-end text-end'>
                    {{ formatCurrencyReal($product->price) }}
                </div>
            </div>

        </div>
    @endsection
@endif

@section('createdAt')
    <div class='row' style='margin-top: 30px'>
        <div class='col-12'style='padding-top: -10px'>
            Primeiro registro em: {{ date('d/m/Y H:i', strtotime($product->created_at)) }}
        </div>
    </div>
@endsection
