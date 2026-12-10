@extends('layouts/master')

@section('title', $typeInvoices == 'receita' ? 'RECEITA' : 'DESPESA')

@section('image-top')
    <i class="fas fa-file-invoice-dollar"></i>
@endsection

@section('description')
@endsection

@section('buttons')
    <x-buttons.list model="invoice" parameter="typeInvoices" :value="$typeInvoices" :principalColor="$principalColor" />
@endsection

@php
    $isRevenue = $typeInvoices == 'receita';
    $hasOpportunityParam = !empty(request('opportunityName'));
    $hasCompanyParam = !empty(request('opportunityCompanyName'));
    $hasContactParam = !empty(request('contact_id'));
@endphp

@section('main')
    <form action="{{ route('invoice.store') }}" method="post">
        @csrf
        <input type="hidden" name="type" value="{{ $typeInvoices }}">

        <x-form.section title="ORIGEM" icon="fas fa-link">
            <div class="row">
                <x-form.select name="user_id" :label="$isRevenue ? 'VENDEDOR:' : 'REGISTRADO POR:'" :options="$users"
                    labelField="contact.name" :selected="auth()->id()" :placeholder="false" col="md-6" />
                <x-form.select name="proposal_id" label="PROPOSTA:" :options="$proposals" :placeholder="false" col="md-6">
                    <x-form.add-link route="proposal.create" label="Nova proposta" />
                </x-form.select>
            </div>
            <div class="row">
                @if ($hasOpportunityParam)
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>OPORTUNIDADE:</x-form.label>
                        <input type="hidden" name="opportunity_id" value="{{ request('opportunityId') }}">
                        <div class="form-control-plaintext">{{ request('opportunityName') }}</div>
                        @error('opportunity_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                @elseif ($typeInvoices == 'despesa')
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>OPORTUNIDADE:</x-form.label>
                        <div class="form-control-plaintext">não possui</div>
                    </div>
                @else
                    <x-form.select name="opportunity_id" label="OPORTUNIDADE:" :options="$opportunities"
                        :placeholder="false" col="md-6">
                        <x-form.add-link route="opportunity.create" label="Nova oportunidade" />
                    </x-form.select>
                @endif

                @if ($hasCompanyParam)
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>ORGANIZAÇÃO:</x-form.label>
                        <input type="hidden" name="company_id" value="{{ request('opportunityCompanyId') }}">
                        <div class="form-control-plaintext">{{ request('opportunityCompanyName') }}</div>
                    </div>
                @elseif ($typeInvoices == 'despesa')
                    <x-form.select name="company_id" label="FORNECEDOR:" :options="$companies" :placeholder="false" col="md-6">
                        <x-form.add-link route="company.create" :params="['typeCompanies' => 'fornecedor']" label="Novo fornecedor" />
                    </x-form.select>
                @else
                    <x-form.select name="company_id" label="ORGANIZAÇÃO:" :options="$companies" placeholder="Não possui" col="md-6">
                        <x-form.add-link route="company.create" :params="['typeCompanies' => 'cliente']" label="Nova organização" />
                    </x-form.select>
                @endif
            </div>
            <div class="row">
                @if ($hasContactParam)
                    <div class="col-12 col-md-6 mb-3">
                        <x-form.label>CONTATO:</x-form.label>
                        <input type="hidden" name="contact_id" value="{{ request('contact_id') }}">
                        <div class="form-control-plaintext">{{ request('contact_name') }}</div>
                    </div>
                @else
                    <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" :placeholder="false" col="md-6">
                        <x-form.add-link route="contact.create" label="Novo contato" />
                    </x-form.select>
                @endif
            </div>
        </x-form.section>

        <x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
            <div class="row">
                <x-form.input type="date" name="date_creation" label="DATA DE CRIAÇÃO:" col="md-3" />
                <x-form.input type="number" name="expiration_date" label="VALIDADE DA PROPOSTA (DIAS):" value="30"
                    min="1" max="365" col="md-3" />
                <x-form.input type="date" name="pay_day" label="DATA DO PAGAMENTO:" col="md-3" />
                @if (!empty(request('invoiceStatus')))
                    <div class="col-12 col-md-3 mb-3">
                        <x-form.label>SITUAÇÃO:</x-form.label>
                        <input type="hidden" name="status" value="{{ request('invoiceStatus') }}">
                        <div class="form-control-plaintext">{{ request('invoiceStatus') }}</div>
                    </div>
                @else
                    <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :placeholder="false" col="md-3" />
                @endif
            </div>
        </x-form.section>

        <x-form.section title="OBSERVAÇÕES" icon="fas fa-align-left">
            <x-form.textarea name="description" rows="10" editor />
        </x-form.section>

        <x-form.section title="PRODUTOS" icon="fas fa-box-open">
            <x-form.add-link route="product.create" :params="['variation' => $isRevenue ? 'receita' : 'despesa']" label="Novo produto" />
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
                                        value="{{ formatCurrency($product->price) }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-form.section>

        <x-form.section title="VALORES" icon="fas fa-dollar-sign">
            <div class="row">
                <x-form.input name="discount" label="DESCONTO (R$):" :value="formatCurrency(0)" inputmode="decimal"
                    class="text-end" col="md-6" />
                <x-form.input type="number" name="number_installment_total" label="NÚMERO DE PARCELAS:" value="1"
                    max="12" col="md-6" />
            </div>
        </x-form.section>

        <x-form.actions saveTitle="Criar fatura" />
    </form>
@endsection
