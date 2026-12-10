{{--
    Campos do contrato, compartilhados entre criar e editar.
    Variáveis: $contract (novo ou existente), $users, $opportunities, $proposals, $companies, $contacts,
    $contractsTemplates (só no criar).
--}}
@php
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
    $proposalLabel = fn ($proposal) => $proposal->identifier . ' - '
        . ($proposal->company ? $proposal->company->name . ' - ' : '') . formatCurrencyReal($proposal->totalPrice);
    $proposalOptions = collect($proposals)->mapWithKeys(fn ($proposal) => [$proposal->id => $proposalLabel($proposal)])->all();
    // a proposta atual pode não estar mais na lista de aprovadas: mantém como opção
    if ($contract->exists && $contract->proposal && !array_key_exists($contract->proposal_id, $proposalOptions)) {
        $proposalOptions = [$contract->proposal_id => $proposalLabel($contract->proposal)] + $proposalOptions;
    }
    $fixedOpportunity = !$contract->exists && !empty(request('opportunityName'));
    $fixedCompany = !$contract->exists && !empty(request('contactCompanyNames'));
    $fixedContact = !$contract->exists && !empty(request('opportunityContactName'));
@endphp

<x-form.section title="RESPONSÁVEIS" icon="fas fa-users">
    <div class="row">
        <x-form.select name="user_id" label="RESPONSÁVEL NA MINHA EMPRESA:" :options="$users" labelField="contact.name"
            :selected="$contract->user_id ?? auth()->id()" :placeholder="false" col="md-6" />
        @if ($fixedOpportunity)
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>OPORTUNIDADE:</x-form.label>
                <input type="hidden" name="opportunity_id" value="{{ request('opportunityId') }}">
                <div class="form-control-plaintext">{{ request('opportunityName') }}</div>
            </div>
        @else
            <x-form.select name="opportunity_id" label="OPORTUNIDADE:" :options="$opportunities"
                :selected="$contract->opportunity_id" :placeholder="false" col="md-6" />
        @endif
    </div>
    <div class="row">
        <x-form.select name="proposal_id" label="PROPOSTA:" :options="$proposalOptions"
            :selected="$contract->proposal_id" :placeholder="false" col="md-12" />
    </div>
    <div class="row">
        @if ($fixedCompany)
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>ORGANIZAÇÃO CONTRATANTE:</x-form.label>
                <input type="hidden" name="company_id" value="{{ request('contactCompanyIds') }}">
                <div class="form-control-plaintext">{{ request('contactCompanyNames') }}</div>
            </div>
        @else
            <x-form.select name="company_id" label="ORGANIZAÇÃO CONTRATANTE:" :options="$companies"
                :selected="$contract->company_id" :placeholder="false" col="md-6">
                @unless ($contract->exists)
                    <x-form.add-link route="company.create" :params="['typeCompanies' => 'cliente']" label="Nova organização" />
                @endunless
            </x-form.select>
        @endif
        @if ($fixedContact)
            <div class="col-12 col-md-6 mb-3">
                <x-form.label>CLIENTE RESPONSÁVEL:</x-form.label>
                <input type="hidden" name="contact_id" value="{{ request('opportunityContactId') }}">
                <div class="form-control-plaintext">{{ request('opportunityContactName') }}</div>
            </div>
        @else
            <x-form.select name="contact_id" label="CLIENTE RESPONSÁVEL:" :options="$contacts"
                :selected="$contract->contact_id" :placeholder="false" col="md-6">
                @unless ($contract->exists)
                    <x-form.add-link route="contact.create" label="Novo contato" />
                @endunless
            </x-form.select>
        @endif
    </div>
    <div class="row">
        <x-form.select name="witness1" label="PRIMEIRA TESTEMUNHA:" :options="$contacts"
            :selected="$contract->witness1" :placeholder="false" col="md-6">
            @unless ($contract->exists)
                <x-form.add-link route="contact.create" label="Novo contato" />
            @endunless
        </x-form.select>
        <x-form.select name="witness2" label="SEGUNDA TESTEMUNHA:" :options="$contacts"
            :selected="$contract->witness2" :placeholder="false" col="md-6">
            @unless ($contract->exists)
                <x-form.add-link route="contact.create" label="Novo contato" />
            @endunless
        </x-form.select>
    </div>
</x-form.section>

<x-form.section title="DADOS DO CONTRATO" icon="fas fa-file-signature">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$contract->name" col="md-6" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="returnContractStatus()"
            :selected="$contract->status" :placeholder="false" col="md-6" />
    </div>
    <div class="row">
        @unless ($contract->exists)
            <x-form.select name="contractTemplate_id" label="MODELO DO CONTRATO:" :options="$contractsTemplates"
                :placeholder="false" col="md-4">
                <x-form.add-link route="contractTemplate.create" label="Novo modelo" />
            </x-form.select>
        @endunless
        <x-form.input type="date" name="date_start" label="DATA DE INÍCIO:" :value="$date($contract->date_start)" col="md-4" />
        <x-form.input type="date" name="date_due" label="DATA DO VENCIMENTO:" :value="$date($contract->date_due)" col="md-4" />
    </div>
</x-form.section>

@if ($contract->exists)
    <x-form.section title="TEXTO DO CONTRATO" icon="fas fa-align-left">
        <x-form.textarea name="text" :value="$contract->text" rows="10" editor />
    </x-form.section>
@endif

<x-form.section title="OBSERVAÇÕES" icon="fas fa-comment-dots"
    hint="Informações internas, não aparecerão no contrato final (PDF).">
    <x-form.textarea name="observations" :value="$contract->exists ? html_entity_decode($contract->observations) : null"
        rows="10" editor />
</x-form.section>
