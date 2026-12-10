@extends('layouts/master')

@section('title', 'PLANEJAMENTO')

@section('image-top')
    <i class="fas fa-calendar-check"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="planning" :principalColor="$principalColor ?? null" />
@endsection

@section('main')
    <form action="{{ route('planning.store') }}" method="post">
        @csrf
        @include('administrative.plannings._form', ['planning' => new \App\Models\Planning()])

        <x-form.section title="PREVISÃO DE VENDAS MENSAL" icon="fas fa-box-open"
            hint="Indique sua previsão de venda de cada produto para descobrir seu balanço mensal.">
            @foreach ($products as $product)
                <div class="row align-items-center g-2 border-bottom py-2">
                    <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                    <input type="hidden" name="product_name[]" value="{{ $product->name }}">
                    <input type="hidden" name="product_due_date[]" value="{{ $product->due_date }}">
                    <input type="hidden" name="product_work_hours[]" value="{{ $product->work_hours }}">
                    <input type="hidden" name="product_cost[]" value="{{ $product->cost1 + $product->cost2 + $product->cost3 }}">
                    <input type="hidden" name="product_tax_rate[]" value="{{ ($product->price * $product->tax_rate) / 100 }}">
                    <input type="hidden" name="product_margin[]"
                        value="{{ (-$product->price * $product->tax_rate) / 100 - $product->cost1 - $product->cost2 - $product->cost3 + $product->price }}">

                    <div class="col-12 col-md-5 d-flex align-items-center gap-2">
                        <img src="{{ $product->image_url }}" alt="" width="50" height="50" class="rounded"
                            loading="lazy">
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $product->name }}</div>
                            <a href="{{ route('product.show', ['product' => $product->id]) }}" class="small me-2"
                                title="Ver"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('product.edit', ['product' => $product->id]) }}" class="small"
                                title="Editar"><i class="fa fa-edit"></i></a>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 small text-muted">
                        Horas: {{ number_format($product->due_date) }}<br>
                        Entrega: {{ number_format($product->work_hours) }} dia(s)<br>
                        Imposto: {{ formatCurrencyReal(($product->price * $product->tax_rate) / 100) }}
                    </div>
                    <div class="col-6 col-md-2">
                        <x-form.label :for="'product_amount_' . $product->id">QTDE:</x-form.label>
                        <input type="number" name="product_amount[]" id="product_amount_{{ $product->id }}"
                            class="form-control text-end" value="{{ old('product_amount.' . $loop->index) }}">
                    </div>
                    <div class="col-6 col-md-2">
                        <x-form.label :for="'product_price_' . $product->id">PREÇO:</x-form.label>
                        <input type="text" name="product_price[]" id="product_price_{{ $product->id }}"
                            class="form-control text-end" value="{{ formatCurrency($product->price) }}">
                    </div>
                </div>
            @endforeach
        </x-form.section>

        <x-form.actions saveTitle="Criar planejamento" />
    </form>
@endsection
