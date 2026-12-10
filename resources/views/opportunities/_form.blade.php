{{--
    Campos da oportunidade, compartilhados entre criar e editar.
    Variáveis: $opportunity (novo ou existente), $department, $users, $companies, $contacts, $stages, $status
    e, opcionalmente, $goals (departamento desenvolvimento).
--}}
@php
    $isDevelopment = $department == 'desenvolvimento';
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
@endphp

@if ($isDevelopment)
    <input type="hidden" name="department" value="{{ $department }}">
@endif

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-bullseye">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$opportunity->name" col="md-12" required />
        @if ($isDevelopment && !empty($goals))
            <x-form.select name="goal" label="META:" :options="$goals" placeholder="Não possui" col="md-8" />
        @endif
    </div>
</x-form.section>

<x-form.section title="RESPONSÁVEIS" icon="fas fa-users">
    <div class="row">
        <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
            :selected="$opportunity->user_id ?? auth()->id()" :placeholder="false" col="md-4" />
        @if (!$isDevelopment)
            <x-form.select name="company_id" label="ORGANIZAÇÃO:" :options="$companies"
                :selected="$opportunity->company_id" placeholder="Pessoa física" col="md-4">
                <x-form.add-link route="company.create" :params="['typeCompanies' => 'cliente']" label="Nova organização" />
            </x-form.select>
        @endif
        @if (!$opportunity->exists && request('contact_id'))
            <div class="col-12 col-md-4 mb-3">
                <x-form.label>CONTATO:</x-form.label>
                <input type="hidden" name="contact_id" value="{{ request('contact_id') }}">
                <div class="form-control-plaintext">{{ request('contact_name') }}</div>
            </div>
        @else
            <x-form.select name="contact_id" label="CONTATO:" :options="$contacts"
                :selected="$opportunity->contact_id" placeholder="Não possui" col="md-4">
                <x-form.add-link route="contact.create" label="Novo contato" />
            </x-form.select>
        @endif
    </div>
</x-form.section>

<x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
    <div class="row">
        <x-form.input type="date" name="date_start" label="DATA DE CRIAÇÃO:" :value="$date($opportunity->date_start)" col="md-4" />
        <x-form.input type="date" name="date_due" label="PRAZO FINAL:" :value="$date($opportunity->date_due)" col="md-4" />
        @if ($opportunity->exists)
            <x-form.input type="date" name="date_conclusion" label="DATA DE CONCLUSÃO:"
                :value="$date($opportunity->date_conclusion)" col="md-4" />
        @endif
    </div>
    <div class="row">
        @if ($stages != null)
            <x-form.select name="stage" label="ETAPA DA VENDA:" :options="$stages" :selected="$opportunity->stage"
                :placeholder="false" col="md-6" />
        @endif
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$opportunity->status"
            :placeholder="false" col="md-6" />
    </div>
</x-form.section>

<x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
    <x-form.textarea name="description" :value="$opportunity->description" rows="8" editor />
</x-form.section>
