@extends('layouts/master')

@php
    $type = $type ?? $proposal->type;
    $isExpense = $type == 'despesa';
@endphp

@section('title', $type == 'receita' ? 'PROPOSTAS' : 'DESPESAS')

@section('image-top')
    <i class="fas fa-box"></i>
@endsection

@section('buttons')
    <x-buttons.list model="proposal" parameter="type" :value="$type" :principalColor="$principalColor" />
@endsection

@section('main')
    <form id="proposal-form" action="{{ route('proposal.update', ['proposal' => $proposal]) }}" method="post"
        enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('proposals._form')

        <x-form.section title="PRODUTOS ATUAIS" icon="fas fa-box-open">
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>FOTO</th>
                            <th>QTDE</th>
                            <th>NOME</th>
                            <th class="text-end">PRAZO</th>
                            <th class="text-end">HORAS</th>
                            <th class="text-end">PONTOS</th>
                            <th class="text-end">CUSTOS</th>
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
                                    <input type="hidden" name="product_proposal_id[]" value="{{ $productProposal->id }}">
                                    <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                                    <input type="hidden" name="product_margin[]"
                                        value="{{ (-$product->price * $product->tax_rate) / 100 - $product->cost1 - $product->cost2 - $product->cost3 + $product->price }}">
                                    <input type="hidden" name="product_due_date[]" value="{{ $product->due_date }}">
                                    <input type="hidden" name="product_work_hours[]" value="{{ $product->work_hours }}">
                                    <input type="hidden" name="product_points[]" value="{{ $product->points }}">
                                    <input type="hidden" name="product_cost[]" value="{{ $product->cost1 + $product->cost2 + $product->cost3 }}">
                                    <input type="hidden" name="product_tax_rate[]" value="{{ ($product->price * $product->tax_rate) / 100 }}">
                                    <a href="{{ route('product.show', ['product' => $productProposal->product_id]) }}">
                                        <img src="{{ $product->image_url }}" alt="" class="rounded"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    </a>
                                </td>
                                <td style="min-width: 80px;">
                                    <input type="number" name="product_amount[]" class="form-control form-control-sm text-end"
                                        value="{{ $productProposal->amount }}">
                                </td>
                                <td>
                                    <a href="{{ route('product.show', ['product' => $productProposal->product_id]) }}">{{ $product->name }}</a>
                                </td>
                                <td class="text-end">{{ number_format($product->due_date) }}</td>
                                <td class="text-end">{{ number_format($product->work_hours) }}</td>
                                <td class="text-end">{{ number_format($product->points) }}</td>
                                <td class="text-end">{{ number_format($product->cost1 + $product->cost2 + $product->cost3, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format(($product->price * $product->tax_rate) / 100, 2, ',', '.') }}</td>
                                <td style="min-width: 120px;">
                                    <input type="text" name="price[]" class="prices form-control form-control-sm text-end"
                                        onkeyup="formatCurrencyRealAll('input.prices')"
                                        value="{{ formatCurrency($isExpense ? $productProposal->price * -1 : $productProposal->price) }}">
                                </td>
                                <td class="text-end">{{ formatCurrencyReal($productProposal->subtotalPrice) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($productProposals->isEmpty())
                <p class="text-muted">Nenhum produto nesta {{ $proposal->type == 'despesa' ? 'despesa' : 'proposta' }}.</p>
            @endif
        </x-form.section>

        @if ($availableProducts->isNotEmpty())
            <x-form.section title="ADICIONAR PRODUTOS" icon="fas fa-plus-circle"
                hint="Informe a quantidade dos produtos que deseja incluir.">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>FOTO</th>
                                <th>QTDE</th>
                                <th>NOME</th>
                                <th class="text-end">PRAZO</th>
                                <th class="text-end">HORAS</th>
                                <th class="text-end">PONTOS</th>
                                <th class="text-end">CUSTOS</th>
                                <th class="text-end">IMPOSTO</th>
                                <th class="text-end">UNITÁRIO</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($availableProducts as $product)
                                <tr>
                                    <td>
                                        <input type="hidden" name="product_proposal_id[]" value="">
                                        <input type="hidden" name="product_id[]" value="{{ $product->id }}">
                                        <input type="hidden" name="product_margin[]"
                                            value="{{ (-$product->price * $product->tax_rate) / 100 - $product->cost1 - $product->cost2 - $product->cost3 + $product->price }}">
                                        <input type="hidden" name="product_due_date[]" value="{{ $product->due_date }}">
                                        <input type="hidden" name="product_work_hours[]" value="{{ $product->work_hours }}">
                                        <input type="hidden" name="product_points[]" value="{{ $product->points }}">
                                        <input type="hidden" name="product_cost[]" value="{{ $product->cost1 + $product->cost2 + $product->cost3 }}">
                                        <input type="hidden" name="product_tax_rate[]" value="{{ ($product->price * $product->tax_rate) / 100 }}">
                                        <a href="{{ route('product.show', ['product' => $product->id]) }}">
                                            <img src="{{ $product->image_url }}" alt="" class="rounded"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        </a>
                                    </td>
                                    <td style="min-width: 80px;">
                                        <input type="number" name="product_amount[]" min="0" value=""
                                            class="form-control form-control-sm text-end">
                                    </td>
                                    <td>
                                        <a href="{{ route('product.show', ['product' => $product->id]) }}">{{ $product->name }}</a>
                                    </td>
                                    <td class="text-end">{{ number_format($product->due_date) }}</td>
                                    <td class="text-end">{{ number_format($product->work_hours) }}</td>
                                    <td class="text-end">{{ number_format($product->points) }}</td>
                                    <td class="text-end">{{ number_format($product->cost1 + $product->cost2 + $product->cost3, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format(($product->price * $product->tax_rate) / 100, 2, ',', '.') }}</td>
                                    <td style="min-width: 120px;">
                                        <input type="text" name="price[]" class="prices form-control form-control-sm text-end"
                                            onkeyup="formatCurrencyRealAll('input.prices')"
                                            value="{{ formatCurrency($proposal->type == 'despesa' ? $product->price * -1 : $product->price) }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-form.section>
        @endif

        <x-form.section title="VALORES" icon="fas fa-dollar-sign">
            <div class="row">
                <x-form.input name="discount" label="DESCONTO (R$):" currency :value="formatCurrency(abs($proposal->discount))" col="md-4" />
                <div class="col-12 col-md-4 mb-3">
                    <x-form.label>TOTAL:</x-form.label>
                    <div class="form-control-plaintext fw-bold">{{ formatCurrencyReal($proposal->totalPrice) }}</div>
                </div>
            </div>
        </x-form.section>

        @if (!$isExpense)
            <x-form.actions :cancelHref="route('proposal.index', ['type' => $type])" />
        @endif
    </form>

    @if ($isExpense)
        <x-form.actions formId="proposal-form" :cancelHref="route('proposal.index', ['type' => $type])" class="mb-4" />

        @if (count($proposal->attachments ?? []) > 0)
            <x-form.section title="DOCUMENTOS ANEXADOS" icon="fas fa-paperclip">
                <div class="row">
                    @foreach ($proposal->attachments as $attachment)
                        <div class="col-12 col-lg-6 mb-3">
                            <div class="card p-3">
                                <form action="{{ route('attachment.update', ['attachment' => $attachment->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-2">
                                            <x-form.label>Tipo:</x-form.label>
                                            <select name="type" class="form-select form-select-sm" required>
                                                @foreach (['Nota fiscal', 'Orçamento aprovado', 'Orçamento concorrente', 'Boleto'] as $attachmentType)
                                                    <option value="{{ $attachmentType }}"
                                                        {{ $attachment->type == $attachmentType ? 'selected' : '' }}>
                                                        {{ $attachmentType }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <x-form.label>Data:</x-form.label>
                                            <input type="date" name="created_at" class="form-control form-control-sm"
                                                value="{{ date('Y-m-d', strtotime($attachment->created_at)) }}">
                                        </div>
                                        <div class="col-12 mb-2">
                                            <x-form.label>Nome do arquivo:</x-form.label>
                                            <input type="text" name="name" class="form-control form-control-sm"
                                                value="{{ $attachment->name }}" required>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 mt-2">
                                        <button type="button" class="btn rounded-circle"
                                            onclick="document.getElementById('delete-form-{{ $attachment->id }}').requestSubmit()"
                                            title="Apagar"
                                            style="background-color: #dc3545; border-color: #dc3545; color: white; width: 38px; height: 38px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                        <x-buttons.icon icon="fa fa-download" title="Baixar" :href="asset('storage/' . $attachment->path)"
                                            download="{{ $attachment->name }}" :principalColor="$principalColor" />
                                        <x-buttons.save title="Salvar" :principalColor="$principalColor" />
                                    </div>
                                </form>

                                {{-- Form separado para delete --}}
                                <form id="delete-form-{{ $attachment->id }}"
                                    action="{{ route('attachment.destroy', ['attachment' => $attachment->id]) }}"
                                    method="POST" style="display: none;"
                                    data-confirm="Tem certeza que deseja apagar? Esta ação não pode ser desfeita."
                                    data-confirm-title="Apagar" data-confirm-label="Apagar">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-form.section>
        @endif

        <x-form.section title="ADICIONAR NOVO DOCUMENTO" icon="fas fa-plus-circle">
            <form action="{{ route('attachment.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="proposal_id" value="{{ $proposal->id }}">
                <div class="row align-items-end">
                    <div class="col-12 col-md-4 mb-3">
                        <x-form.label for="attachment_type_edit">Tipo de documento:</x-form.label>
                        <select id="attachment_type_edit" name="type" class="form-select" required>
                            <option value="">Selecione o tipo</option>
                            <option value="Nota fiscal">Nota fiscal</option>
                            <option value="Orçamento aprovado">Orçamento aprovado</option>
                            <option value="Orçamento concorrente">Orçamento concorrente</option>
                            <option value="Boleto">Boleto</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <x-form.label for="attachment_file_edit">Selecione o arquivo PDF:</x-form.label>
                        <input type="file" id="attachment_file_edit" name="attachment" accept=".pdf" class="form-control"
                            required>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <button type="submit" class="btn w-100"
                            style="background-color: {{ $principalColor }}; color: white;">
                            <i class="fa fa-upload me-2"></i> Enviar Documento
                        </button>
                    </div>
                </div>
            </form>
        </x-form.section>
    @endif
@endsection
