@extends('layouts/master')

@section('title', $type == 'receita' ? 'PROPOSTAS' : 'DESPESAS')

@section('image-top')
    <i class="fas fa-box"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="proposal" parameter="type" :value="$type" :principalColor="$principalColor" />
@endsection

@section('main')
    <form action="{{ route('proposal.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        @include('proposals._form', ['proposal' => new \App\Models\Proposal()])

        <x-form.section title="PRODUTOS" icon="fas fa-box-open">
            <x-form.add-link route="product.create" :params="['variation' => $type == 'receita' ? 'receita' : 'despesa']" label="Novo produto" />
            <div class="table-responsive mt-2">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>QTDE</th>
                            <th>FOTO</th>
                            <th>NOME</th>
                            <th class="text-center">HORAS</th>
                            <th class="text-center">ENTREGA</th>
                            <th class="text-end">IMPOSTO</th>
                            <th class="text-end">PREÇO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td style="min-width: 80px;">
                                    <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                                    <input type="number" name="product_amount[]" class="form-control form-control-sm"
                                        value="{{ old('product_amount.' . $loop->index) }}">
                                </td>
                                <td><img src="{{ $product->image_url }}" alt="" class="rounded"
                                        style="width: 50px; height: 50px; object-fit: cover;"></td>
                                <td>
                                    <a href="{{ route('product.show', ['product' => $product->id]) }}" class="me-1"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('product.edit', ['product' => $product->id]) }}" class="me-1"><i class="fa fa-edit"></i></a>
                                    <input type="hidden" name="product_name[]" value="{{ $product->name }}">
                                    {{ $product->name }}
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="product_due_date[]" value="{{ $product->due_date }}">
                                    {{ number_format($product->due_date) }}
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="product_work_hours[]" value="{{ $product->work_hours }}">
                                    {{ number_format($product->work_hours) }} dia(s)
                                </td>
                                <td class="text-end">
                                    <input type="hidden" name="product_cost[]" value="{{ $product->cost1 + $product->cost2 + $product->cost3 }}">
                                    <input type="hidden" name="product_tax_rate[]" value="{{ ($product->price * $product->tax_rate) / 100 }}">
                                    <input type="hidden" name="product_margin[]"
                                        value="{{ (-$product->price * $product->tax_rate) / 100 - $product->cost1 - $product->cost2 - $product->cost3 + $product->price }}">
                                    {{ formatCurrencyReal(($product->price * $product->tax_rate) / 100) }}
                                </td>
                                <td style="min-width: 120px;">
                                    <input type="text" name="product_price[]" class="form-control form-control-sm text-end"
                                        value="{{ formatCurrency($type == 'receita' ? $product->price : $product->price * -1) }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row">
                <x-form.input name="discount" label="DESCONTO (R$):" currency col="md-4" />
            </div>
        </x-form.section>

        <x-form.actions :saveTitle="$type == 'receita' ? 'Criar proposta' : 'Criar despesa'" />
    </form>
@endsection
