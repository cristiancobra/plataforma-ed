@extends('layouts/master')

@section('title', 'EDITAR PARCELAMENTO')

@section('image-top')
    <i class="fas fa-box"></i>
@endsection

@section('buttons')
    <x-buttons.list model="proposal" :principalColor="$principalColor" />
@endsection

@section('main')
    <form id="installment-form"
        action="{{ route('proposal.updateInstallment', ['proposal' => $proposal, 'invoice' => $invoices]) }}" method="post">
        @csrf
        @method('put')

        <x-form.section :title="$proposal->name" icon="fas fa-file-signature"
            hint="O valor da soma das parcelas não pode ser MAIOR que o valor total da proposta. Para realizar essa alteração clique em PROPOSTA e edite o valor total da proposta.">
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>PROPOSTA:</x-form.label>
                    <div class="form-control-plaintext">
                        <a href="{{ route('proposal.show', ['proposal' => $proposal]) }}">{{ $proposal->name }}</a>
                        (#{{ $proposal->identifier }} - {{ $proposal->status }})
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>ORGANIZAÇÃO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal->company?->name ?? 'Não possui' }}</div>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>CONTATO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal->contact?->name ?? 'Não possui' }}</div>
                </div>
                @if ($proposal->opportunity)
                    <div class="col-12 col-md-4 mb-3">
                        <x-form.label>OPORTUNIDADE:</x-form.label>
                        <input type="hidden" name="opportunity_id" value="{{ $proposal->opportunity_id }}">
                        <div class="form-control-plaintext">{{ $proposal->opportunity->name }}</div>
                    </div>
                @endif
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>VENDEDOR:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal->user?->contact?->name ?? 'Não possui' }}</div>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    @if (!empty($proposal->contract_id))
                        <x-form.label for="contract_id">CONTRATO:</x-form.label>
                        <select name="contract_id" id="contract_id" class="form-select">
                            <option value="{{ $proposal->contract_id }}">{{ $proposal->contract_id }}</option>
                            @foreach ($contracts ?? [] as $contract)
                                <option value="{{ $contract->id }}">{{ $contract->id }} - {{ $contract->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <x-form.label>CONTRATO:</x-form.label>
                        <div class="form-control-plaintext">Sem contrato</div>
                    @endif
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>PARCELAMENTO:</x-form.label>
                    <div class="form-control-plaintext">{{ $proposal->installment }}</div>
                </div>
            </div>
        </x-form.section>

        <x-form.section title="PARCELAS" icon="fas fa-file-invoice-dollar">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>FATURA</th>
                            <th>PROPOSTA</th>
                            <th style="min-width: 150px;">VENCIMENTO</th>
                            <th class="text-end">VALOR ATUAL</th>
                            <th style="min-width: 140px;">NOVO VALOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td class="fw-bold">{{ $counter + $loop->index }}</td>
                                <td>{{ $invoice->proposal?->name }}</td>
                                <td>
                                    <input class="form-control" type="date" name="pay_day[]"
                                        value="{{ $invoice->pay_day ? date('Y-m-d', strtotime($invoice->pay_day)) : '' }}">
                                </td>
                                <td class="text-end">{{ formatCurrencyReal($invoice->totalPrice) }}</td>
                                <td>
                                    <input class="form-control text-end" id="totalPrice_{{ $counter + $loop->index }}"
                                        name="totalPrice[]" type="text" inputmode="decimal"
                                        value="{{ formatCurrency($proposal->type == 'receita' ? $invoice->totalPrice : $invoice->totalPrice * -1) }}"
                                        onkeyup="formatCurrencyReal('totalPrice_{{ $counter + $loop->index }}')">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">TOTAL DA PROPOSTA</td>
                            <td class="text-end">{{ formatCurrency($proposal->totalPrice) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-form.section>

        <x-form.actions :cancelHref="route('proposal.show', ['proposal' => $proposal])" />
    </form>
@endsection
