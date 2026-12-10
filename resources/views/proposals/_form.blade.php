{{--
    Campos da proposta/despesa, compartilhados entre criar e editar (sem a lista de produtos).
    Variáveis: $proposal (novo ou existente), $type, $users, $companies, $contacts, $status, $contracts (edit),
    $opportunities e $opportunity (create).
--}}
@php
    $isRevenue = $type == 'receita';
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;

    $userOptions = [];
    if ($proposal->exists && $proposal->user_id) {
        $userOptions[$proposal->user_id] = $proposal->user?->contact?->name ?? (string) $proposal->user_id;
    }
    foreach ($users as $user) {
        $userOptions[$user->id] = $user->contact?->name;
    }

    $linkedOpportunity = $proposal->exists ? $proposal->opportunity : ($opportunity ?? null);
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-file-signature">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$proposal->name" col="md-6" />
        <x-form.select name="user_id" :label="$proposal->exists ? 'RESPONSÁVEL:' : ($isRevenue ? 'VENDEDOR:' : 'REGISTRADO POR:')"
            :options="$userOptions" :selected="$proposal->user_id ?? auth()->id()" :placeholder="false" col="md-6" />
    </div>
    <div class="row">
        @if ($linkedOpportunity)
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>OPORTUNIDADE:</x-form.label>
                <input type="hidden" name="opportunity_id" value="{{ $linkedOpportunity->id }}">
                <div class="form-control-plaintext">{{ $linkedOpportunity->name }}</div>
            </div>
        @elseif (!$proposal->exists && $type == 'despesa')
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>OPORTUNIDADE:</x-form.label>
                <div class="form-control-plaintext">não possui</div>
            </div>
        @elseif (!$proposal->exists)
            <x-form.select name="opportunity_id" label="OPORTUNIDADE:" :options="$opportunities" placeholder="Não possui" col="md-6">
                <x-form.add-link route="opportunity.create" label="Nova oportunidade" />
            </x-form.select>
        @endif
        <x-form.select name="company_id" :label="$isRevenue ? 'ORGANIZAÇÃO:' : 'FORNECEDOR:'" :options="$companies"
            :selected="$proposal->company_id" placeholder="Não possui" col="md-6">
            <x-form.add-link route="company.create" :params="['typeCompanies' => $type == 'despesa' ? 'fornecedor' : 'cliente']"
                :label="$type == 'despesa' ? 'Novo fornecedor' : 'Nova organização'" />
        </x-form.select>
        <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" :selected="$proposal->contact_id"
            placeholder="Não possui" col="md-6">
            <x-form.add-link route="contact.create" label="Novo contato" />
        </x-form.select>
        @if ($proposal->exists)
            <x-form.input type="number" name="identifier" label="IDENTIFICADOR:" :value="$proposal->identifier" col="md-3" />
            @if (!empty($proposal->contract_id))
                <div class="col-12 col-md-3 mb-3">
                    <x-form.label for="contract_id">CONTRATO:</x-form.label>
                    <select name="contract_id" id="contract_id" class="form-select">
                        <option value="{{ $proposal->contract_id }}">{{ $proposal->contract_id }}</option>
                        @foreach ($contracts as $contract)
                            <option value="{{ $contract->id }}">{{ $contract->id }} - {{ $contract->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="col-12 col-md-3 mb-3">
                    <x-form.label>CONTRATO:</x-form.label>
                    <div class="form-control-plaintext">Sem contrato</div>
                </div>
            @endif
        @endif
    </div>
</x-form.section>

<x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
    <div class="row">
        <x-form.input type="date" name="date_creation" :label="$proposal->exists ? 'CRIAÇÃO:' : 'DATA DE CRIAÇÃO:'"
            :value="$date($proposal->date_creation) ?? date('Y-m-d')" col="md-3" />
        <x-form.input type="date" name="pay_day" :label="$proposal->exists ? 'VENCIMENTO:' : 'DATA DO PAGAMENTO:'"
            :value="$date($proposal->pay_day)" col="md-3" />
        <x-form.input type="number" name="expiration_date" label="VALIDADE (DIAS):" :value="$proposal->expiration_date ?? 30"
            min="1" max="365" col="md-2" />
        <x-form.input type="number" name="installment" label="PARCELAS:" :value="$proposal->installment ?? 1" max="12" col="md-2" />
        @if (!$proposal->exists && !empty(request('proposalStatus')))
            <div class="col-12 col-md-2 mb-3">
                <x-form.label>SITUAÇÃO:</x-form.label>
                <input type="hidden" name="status" value="{{ request('proposalStatus') }}">
                <div class="form-control-plaintext">{{ request('proposalStatus') }}</div>
            </div>
        @else
            <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$proposal->status"
                :placeholder="false" col="md-2" />
        @endif
    </div>
</x-form.section>

@if ($proposal->exists || empty(request('opportunityDescription')))
    <x-form.section title="DETALHAMENTO" icon="fas fa-align-left">
        <x-form.textarea name="description" :value="$proposal->description" rows="12" editor />
    </x-form.section>
@else
    <x-form.section title="DETALHAMENTO" icon="fas fa-align-left">
        <div>{!! html_entity_decode(request('opportunityDescription')) !!}</div>
    </x-form.section>
@endif
