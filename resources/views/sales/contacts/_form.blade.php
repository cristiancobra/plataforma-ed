{{--
    Campos do contato, compartilhados entre criar e editar.
    Variáveis: $contact (novo ou existente) e as listas de formOptions() do ContactController.
--}}
@php
    // opções de um select (valor => rótulo); lista simples vira valor = rótulo.
    // Um valor gravado que não está na lista (dado antigo) continua aparecendo selecionado.
    $opts = function ($options, $field) use ($contact) {
        $options = array_is_list($options) ? array_combine($options, $options) : $options;
        $current = (string) old($field, $contact->$field);
        if ($current !== '' && !array_key_exists($current, $options)) {
            $options = [$current => $current] + $options;
        }

        return $options;
    };
    $selectedCompanies = collect(old('companies', $contact->exists ? $contact->companies->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    // contatos antigos podem ter só o nome completo: usa-o como primeiro nome para não travar a edição
    $firstName = $contact->first_name ?: ($contact->last_name ? null : $contact->name);
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-id-card">
    <div class="row">
        <x-form.input name="first_name" label="PRIMEIRO NOME:" :value="$firstName" col="md-6" required />
        <x-form.input name="last_name" label="SOBRENOME:" :value="$contact->last_name" col="md-6" />
    </div>
    <div class="row">
        <x-form.select name="type" label="TIPO:" :options="$opts($contactTypes, 'type')" :selected="$contact->type"
            placeholder="" col="md-4" />
        <x-form.select name="status" label="SITUAÇÃO:" :options="$opts($statuses, 'status')" :selected="$contact->status"
            placeholder="" col="md-4" />
        <x-form.select name="lead_source" label="ORIGEM DO CONTATO:" :options="$opts($leadSources, 'lead_source')"
            :selected="$contact->lead_source" placeholder="" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="CONTATO" icon="fas fa-envelope">
    <div class="row">
        <x-form.input type="email" name="email" label="EMAIL:" :value="$contact->email" col="md-5" />
        <x-form.input name="phone" label="TELEFONE:" :value="$contact->phone" col="md-3" />
        <x-form.input name="site" label="SITE:" :value="$contact->site" placeholder="https://" col="md-4" />
    </div>
    <div class="row">
        @foreach (['instagram' => 'INSTAGRAM', 'facebook' => 'FACEBOOK', 'linkedin' => 'LINKEDIN', 'twitter' => 'TWITTER'] as $field => $label)
            <x-form.input :name="$field" :label="$label . ':'" :value="$contact->$field" col="md-3" />
        @endforeach
    </div>
</x-form.section>

<x-form.section title="PROFISSIONAL" icon="fas fa-briefcase">
    <div class="row">
        <div class="col-12 col-md-6 mb-3">
            <x-form.label for="companies">ORGANIZAÇÕES:</x-form.label>
            <select name="companies[]" id="companies" class="form-select" multiple size="6">
                @foreach ($companies as $id => $name)
                    <option value="{{ $id }}" @selected(in_array($id, $selectedCompanies))>{{ $name }}</option>
                @endforeach
            </select>
            <div class="form-text">Segure Ctrl (ou Cmd) para selecionar mais de uma.</div>
        </div>
        <div class="col-12 col-md-6">
            <div class="row">
                <x-form.input name="job_position" label="CARGO:" :value="$contact->job_position" col="md-12" />
                <x-form.select name="profession" label="PROFISSÃO:" :options="$opts($professions, 'profession')"
                    :selected="$contact->profession" placeholder="" col="md-12" />
            </div>
        </div>
    </div>
    <div class="row">
        <x-form.select name="schollarity" label="ESCOLARIDADE:" :options="$opts($schollarities, 'schollarity')"
            :selected="$contact->schollarity" placeholder="" col="md-6" />
        <x-form.input name="usp_id" label="NÚMERO USP:" :value="$contact->usp_id" maxlength="8" col="md-6" />
    </div>
    <div class="row">
        @foreach (range(1, 5) as $i)
            <x-form.input :name="'area_of_knowledge_' . $i" :label="'ÁREA DO CONHECIMENTO ' . $i . ':'"
                :value="$contact->{'area_of_knowledge_' . $i}" col="md-4" />
        @endforeach
    </div>
</x-form.section>

<x-form.section title="LOCALIZAÇÃO" icon="fas fa-map-marker-alt">
    <div class="row">
        <x-form.input name="address" label="ENDEREÇO:" :value="$contact->address" col="md-8" />
        <x-form.input name="neighborhood" label="BAIRRO:" :value="$contact->neighborhood" col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="zip_code" label="CEP:" :value="$contact->zip_code" col="md-3" />
        <x-form.input name="city" label="CIDADE:" :value="$contact->city" col="md-3" />
        <x-form.select name="state" label="ESTADO:" :options="$opts($states, 'state')" :selected="$contact->state"
            placeholder="" col="md-3" />
        <x-form.input name="country" label="PAÍS:" :value="$contact->country" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="PERFIL" icon="fas fa-user-circle">
    <div class="row">
        <x-form.input type="date" name="date_birth" label="DATA DE NASCIMENTO:"
            :value="$contact->date_birth ? substr($contact->date_birth, 0, 10) : null" col="md-4" />
        <x-form.input name="cpf" label="CPF:" :value="$contact->cpf" col="md-4" />
        <x-form.select name="gender" label="GÊNERO:" :options="$opts($genderTypes, 'gender')" :selected="$contact->gender"
            placeholder="" col="md-4" />
    </div>
    <div class="row">
        <x-form.select name="civil_state" label="ESTADO CIVIL:" :options="$opts($civilStates, 'civil_state')"
            :selected="$contact->civil_state" placeholder="" col="md-4" />
        <x-form.input name="naturality" label="NATURALIDADE:" :value="$contact->naturality" col="md-4" />
        <x-form.input type="number" min="0" step="1" name="kids" label="FILHOS:" :value="$contact->kids"
            class="text-end" col="md-4" />
    </div>
    <div class="row">
        <x-form.select name="hobbie" label="HOBBIE PRINCIPAL:" :options="$opts($hobbies, 'hobbie')"
            :selected="$contact->hobbie" placeholder="" col="md-3" />
        <x-form.input name="income" label="RENDA:" :value="$contact->income" col="md-3" />
        <x-form.select name="religion" label="RELIGIÃO:" :options="$opts($religions, 'religion')"
            :selected="$contact->religion" placeholder="" col="md-3" />
        <x-form.select name="etinicity" label="ETNIA:" :options="$opts($etinicities, 'etinicity')"
            :selected="$contact->etinicity" placeholder="" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="OBSERVAÇÕES" icon="fas fa-comment-dots">
    <x-form.textarea name="observations" :value="$contact->observations" rows="4" />
</x-form.section>

<x-form.section title="AUTORIZAÇÕES" icon="fas fa-shield-alt">
    @foreach ([
        'authorization_data' => 'Autorizo o armazenamento dos meus dados.',
        'authorization_contact' => 'Permito que a empresa entre em contato comigo.',
        'authorization_newsletter' => 'Quero receber notícias sobre a empresa e seus produtos/serviços.',
    ] as $field => $label)
        <x-form.checkbox :name="$field" :label="$label" spacing="mb-2" :checked="$contact->$field" />
    @endforeach
</x-form.section>
