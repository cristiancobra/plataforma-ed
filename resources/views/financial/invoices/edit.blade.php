@extends('layouts/master')

@section('title', 'FATURAS')

@push('scripts')
    <script src='{{ url(mix('js/scripts.js')) }}'></script>
@endpush

@section('image-top')
    <i class="fas fa-file-invoice-dollar"></i>
@endsection

@section('buttons')
    <x-buttons.list model="invoice" :principalColor="$principalColor" />
@endsection

@php
    $proposal = $invoice->proposal;
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
    $total = $invoice->totalPrice >= 0 ? $invoice->totalPrice : $invoice->totalPrice * -1;
@endphp

@section('main')
    <form action="{{ route('invoice.update', ['invoice' => $invoice]) }}" method="post">
        @csrf
        @method('put')

        <x-form.section title="IDENTIFICAÇÃO" icon="fas fa-file-invoice-dollar">
            <div class="row">
                <x-form.input name="name" label="NOME:" :value="$proposal?->name" col="md-6" />
                <x-form.input type="number" name="identifier" label="IDENTIFICADOR:" :value="$invoice->identifier" col="md-3" />
                <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$proposal?->status"
                    :placeholder="false" col="md-3" />
            </div>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>PROPOSTA:</x-form.label>
                    <div class="form-control-plaintext">
                        @if ($proposal)
                            <a href="{{ route('proposal.show', ['proposal' => $proposal]) }}">{{ $proposal->name }}</a>
                        @else
                            Não possui
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>ORGANIZAÇÃO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal?->company?->name ?? 'Não possui' }}</div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>CONTATO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal?->contact?->name ?? 'Não possui' }}</div>
                </div>
                @if ($proposal?->opportunity)
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>OPORTUNIDADE:</x-form.label>
                        <input type="hidden" name="opportunity_id" value="{{ $proposal->opportunity_id }}">
                        <div class="form-control-plaintext">{{ $proposal->opportunity->name }}</div>
                    </div>
                @endif
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>VENDEDOR:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal?->user?->contact?->name ?? 'Não possui' }}</div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <x-form.label>PARCELAMENTO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal?->installment }}</div>
                </div>
                @if ($proposal && !empty($proposal->contract_id))
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label for="contract_id">CONTRATO:</x-form.label>
                        <select name="contract_id" id="contract_id" class="form-select">
                            <option value="{{ $proposal->contract_id }}">{{ $proposal->contract_id }}</option>
                            @foreach ($contracts as $contract)
                                <option value="{{ $contract->id }}">{{ $contract->id }} - {{ $contract->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>CONTRATO:</x-form.label>
                        <div class="form-control-plaintext">Sem contrato</div>
                    </div>
                @endif
            </div>
        </x-form.section>

        <x-form.section title="DATAS" icon="fas fa-calendar-alt">
            <div class="row">
                <x-form.input type="date" name="date_creation" label="CRIAÇÃO:" :value="$date($invoice->date_creation)" col="md-6" />
                <x-form.input type="date" name="pay_day" label="VENCIMENTO:" :value="$date($invoice->pay_day)" col="md-6" />
            </div>
        </x-form.section>

        <x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
            <x-form.textarea name="description" :value="$proposal?->description" rows="10" editor />
        </x-form.section>

        <x-form.section title="PRODUTOS ATUAIS" icon="fas fa-box-open">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>FOTO</th>
                            <th class="text-end">QTDE</th>
                            <th>NOME</th>
                            <th class="text-end">PONTOS</th>
                            <th class="text-end">IMPOSTO</th>
                            <th class="text-end">UNITÁRIO</th>
                            <th class="text-end">PREÇO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productProposals as $productProposal)
                            @php $product = $productProposal->product; @endphp
                            <tr>
                                <td>
                                    <input type="hidden" name="product_margin[]"
                                        value="{{ (-$product->price * $product->tax_rate) / 100 - $product->cost1 - $product->cost2 - $product->cost3 + $product->price }}">
                                    <input type="hidden" name="product_work_hours[]" value="{{ $product->work_hours }}">
                                    <input type="hidden" name="product_points[]" value="{{ $product->points }}">
                                    <input type="hidden" name="product_cost[]" value="{{ $product->cost1 + $product->cost2 + $product->cost3 }}">
                                    <input type="hidden" name="product_tax_rate[]" value="{{ ($product->price * $product->tax_rate) / 100 }}">
                                    <img src="{{ $product->image_url }}" alt="" class="rounded"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="text-end">{{ number_format($productProposal->amount) }}</td>
                                <td>{{ $product->name }}</td>
                                <td class="text-end">{{ number_format($product->points) }}</td>
                                <td class="text-end">{{ number_format(($product->price * $product->tax_rate) / 100, 2, ',', '.') }}</td>
                                <td class="text-end">{{ formatCurrency($product->price) }}</td>
                                <td class="text-end">{{ formatCurrency($productProposal->subtotalPrice) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row justify-content-end">
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>DESCONTO:</x-form.label>
                    <div class="form-control-plaintext text-end fw-bold">{{ formatCurrencyReal($proposal?->discount ?? 0) }}</div>
                </div>
                <x-form.input name="totalPrice" label="TOTAL (R$):" currency :value="formatCurrency($total)"
                    maxlength="11" col="md-4" />
            </div>
        </x-form.section>

        <x-form.actions :cancelHref="route('invoice.show', ['invoice' => $invoice])" />
    </form>
@endsection
