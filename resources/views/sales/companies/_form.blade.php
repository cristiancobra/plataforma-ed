{{--
    Campos da organização, compartilhados entre criar e editar.
    Variáveis: $company (nova ou existente), $contacts, $states, $types, $statuses, $sectors, $businessModelTypes.
--}}
@php
    // opções de um select (valor => rótulo); lista simples vira valor = rótulo.
    // Um valor gravado que não está na lista (dado antigo) continua aparecendo selecionado.
    $opts = function ($options, $field) use ($company) {
        $options = array_is_list($options) ? array_combine($options, $options) : $options;
        $current = (string) old($field, $company->$field);
        if ($current !== '' && !array_key_exists($current, $options)) {
            $options = [$current => $current] + $options;
        }

        return $options;
    };
    $selectedContacts = collect(old('contacts', $company->exists ? $company->contacts->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-id-card">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$company->name" col="md-8" required />
        <x-form.input name="cnpj" label="CNPJ:" :value="$company->cnpj" col="md-4" />
    </div>
    <div class="row">
        <x-form.select name="type" label="TIPO:" :options="$opts($types, 'type')" :selected="$company->type"
            :placeholder="false" col="md-4" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="$opts($statuses, 'status')" :selected="$company->status"
            placeholder="" col="md-4" />
    </div>
    <div class="row">
        <x-form.textarea name="description" label="DESCRIÇÃO:" :value="$company->description" rows="2" maxlength="255"
            col="md-12" />
    </div>
</x-form.section>

<x-form.section title="SITUAÇÃO CADASTRAL (CADIN)" icon="fas fa-file-invoice-dollar"
    hint="Situação no Cadastro Informativo de créditos não quitados do setor público.">
    <div class="row">
        <x-form.select name="cadin_estadual" label="CADIN ESTADUAL:"
            :options="$opts(\App\Models\Company::cadinStatusOptions(), 'cadin_estadual')"
            :selected="$company->cadin_estadual" placeholder="Não consultado" col="md-4" />
        <x-form.select name="cadin_federal" label="CADIN FEDERAL:"
            :options="$opts(\App\Models\Company::cadinStatusOptions(), 'cadin_federal')"
            :selected="$company->cadin_federal" placeholder="Não consultado" col="md-4" />
        <x-form.input type="date" name="cadin_checked_at" label="DATA DA CONSULTA:"
            :value="$company->cadin_checked_at?->format('Y-m-d')" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="CONTATO" icon="fas fa-address-book">
    <div class="row">
        <x-form.input type="email" name="email" label="EMAIL:" :value="$company->email" col="md-6" />
        <x-form.input type="email" name="financial_email" label="EMAIL FINANCEIRO:" :value="$company->financial_email"
            col="md-6" />
    </div>
    <div class="row">
        <x-form.input name="phone" label="TELEFONE:" :value="$company->phone" col="md-4" />
        <x-form.input type="url" name="site" label="SITE:" :value="$company->site" placeholder="https://" col="md-8" />
    </div>
</x-form.section>

<x-form.section title="LOCALIZAÇÃO" icon="fas fa-map-marker-alt">
    <div class="row">
        <x-form.input name="address" label="ENDEREÇO:" :value="$company->address" col="md-8" />
        <x-form.input name="neighborhood" label="BAIRRO:" :value="$company->neighborhood" col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="zip_code" label="CEP:" :value="$company->zip_code" col="md-3" />
        <x-form.input name="city" label="CIDADE:" :value="$company->city" col="md-3" />
        <x-form.select name="state" label="ESTADO:" :options="$opts($states, 'state')" :selected="$company->state"
            placeholder="" col="md-3" />
        <x-form.input name="country" label="PAÍS:" :value="$company->country" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="REDES SOCIAIS" icon="fas fa-share-alt">
    <div class="row">
        @foreach (['instagram' => 'INSTAGRAM', 'facebook' => 'FACEBOOK', 'linkedin' => 'LINKEDIN', 'twitter' => 'TWITTER'] as $field => $label)
            <x-form.input :name="$field" :label="$label . ':'" :value="$company->$field" col="md-3" />
        @endforeach
    </div>
</x-form.section>

<x-form.section title="ÁREAS DE ATUAÇÃO" icon="fas fa-briefcase">
    <div class="row">
        @foreach (range(1, 5) as $i)
            <x-form.input :name="'field_of_activity_' . $i" :label="'ÁREA ' . $i . ':'"
                :value="$company->{'field_of_activity_' . $i}" col="md-4" />
        @endforeach
    </div>
</x-form.section>

<x-form.section title="PERFIL" icon="fas fa-chart-line">
    <div class="row">
        <x-form.input type="number" min="0" step="1" name="employees" label="QUANTIDADE DE EMPREGADOS:"
            :value="$company->employees" class="text-end" col="md-4" />
        <x-form.input type="number" min="0" step="1" name="client_number" label="QUANTIDADE DE CLIENTES:"
            :value="$company->client_number" class="text-end" col="md-4" />
        <x-form.input type="number" min="0" step="1" name="revenues" label="FATURAMENTO (R$):"
            :value="$company->revenues" class="text-end" col="md-4" />
    </div>
    <div class="row">
        <x-form.select name="sector" label="SETOR:" :options="$opts($sectors, 'sector')" :selected="$company->sector"
            placeholder="" col="md-4" />
        <x-form.select name="business_model" label="MODELO DE NEGÓCIOS:" :options="$opts($businessModelTypes, 'business_model')"
            :selected="$company->business_model" placeholder="" col="md-4" />
        <x-form.input name="competitive_advantage" label="DIFERENCIAL COMPETITIVO:"
            :value="$company->competitive_advantage" col="md-4" />
    </div>
    <div class="row">
        <x-form.textarea name="value_offer" label="PROPOSTA DE VALOR:" :value="$company->value_offer" rows="4"
            col="md-12" />
    </div>
</x-form.section>

@if ($contacts->isNotEmpty())
    <x-form.section title="EQUIPE" icon="fas fa-users" hint="Contatos que trabalham nesta organização.">
        <div class="border rounded p-2" style="max-height: 260px; overflow-y: auto;">
            <div class="row g-0">
                @foreach ($contacts as $contact)
                    <div class="col-12 col-md-4">
                        <x-form.checkbox name="contacts[]" :value="$contact->id" :label="$contact->name" spacing=""
                            :checked="in_array($contact->id, $selectedContacts)" />
                    </div>
                @endforeach
            </div>
        </div>
    </x-form.section>
@endif
