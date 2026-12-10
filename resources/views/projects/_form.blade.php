{{--
    Campos do projeto, compartilhados entre criar e editar.
    Variáveis: $project (novo ou existente), $users, $goals, $companies, $contacts, $status e, no criar, $department
--}}
@php
    $date = fn ($value) => $value && strtotime($value) > 0 ? date('Y-m-d', strtotime($value)) : null;
    $showCompany = $project->exists || ($department ?? null) != 'desenvolvimento';
@endphp

@if ($project->exists && $project->department == 'desenvolvimento')
    <input type="hidden" name="department" value="{{ $project->department }}">
@endif

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-folder">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$project->name" col="md-8" required />
        <x-form.select name="goal_id" label="META:" :options="$goals" :selected="$project->goal_id"
            placeholder="Não possui" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="RESPONSÁVEIS" icon="fas fa-users">
    <div class="row">
        <x-form.select name="user_id" label="RESPONSÁVEL:" :options="$users" labelField="contact.name"
            :selected="$project->user_id ?? auth()->id()" :placeholder="false" col="md-4" />
        @if ($showCompany)
            <x-form.select name="company_id" label="ORGANIZAÇÃO:" :options="$companies"
                :selected="$project->company_id" placeholder="Pessoa física" col="md-4">
                <x-form.add-link route="company.create" :params="['typeCompanies' => 'cliente']" label="Nova organização" />
            </x-form.select>
        @endif
        @if (!$project->exists && request('contact_id'))
            <div class="col-12 col-md-4 mb-3">
                <x-form.label>CONTATO:</x-form.label>
                <input type="hidden" name="contact_id" value="{{ request('contact_id') }}">
                <div class="form-control-plaintext">{{ request('contact_name') }}</div>
            </div>
        @else
            <x-form.select name="contact_id" label="CONTATO:" :options="$contacts" :selected="$project->contact_id"
                placeholder="Não possui" col="md-4">
                <x-form.add-link route="contact.create" label="Novo contato" />
            </x-form.select>
        @endif
    </div>
</x-form.section>

<x-form.section title="PRAZOS E SITUAÇÃO" icon="fas fa-calendar-alt">
    <div class="row">
        <x-form.input type="date" name="date_start" label="DATA DE CRIAÇÃO:" :value="$date($project->date_start)" col="md-3" />
        <x-form.input type="date" name="date_due" label="PRAZO FINAL:" :value="$date($project->date_due)" col="md-3" />
        <x-form.input type="date" name="date_conclusion" label="DATA DE CONCLUSÃO:"
            :value="$date($project->date_conclusion)" col="md-3" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$project->status"
            :placeholder="false" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="DESCRIÇÃO" icon="fas fa-align-left">
    <x-form.textarea name="description" :value="$project->description" rows="8" editor />
</x-form.section>
