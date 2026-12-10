{{--
    Campos da conta, compartilhados entre criar e editar.
    Variáveis: $account (nova ou existente), $states, $logos e, conforme o caso, $users (criar),
    $status e $businessModelTypes (editar).
--}}
@php
    $segments = [
        'agricultura' => 'Agricultura',
        'biotecnologia' => 'Biotecnologia',
        'química' => 'Substâncias e produtos químicos',
        'aeroespacial' => 'Aeroespacial',
        'hardware' => 'Computadores e hardware',
        'construção' => 'Construção',
        'consultoria' => 'Consultoria',
        'produtos de consumo' => 'Produtos de consumo',
        'serviços ao consumidor' => 'Serviços ao consumidor',
        'marketing digital' => 'Marketing digital',
        'educação' => 'Educação',
        'eletrônica' => 'Eletrônica',
        'moda' => 'Moda',
        'serviços financeiros' => 'Serviços financeiros',
        'alimentos e bebidas' => 'Alimentos e bebidas',
        'jogos' => 'Jogos',
        'serviços de saúde' => 'Serviços de saúde',
        'indústria' => 'Indústria',
        'internet/serviços da web' => 'Internet/serviços da web',
        'serviços de TI' => 'Serviços de TI',
        'jurídico' => 'Jurídico',
        'estilo de vida' => 'Estilo de vida',
        'marítimo' => 'Marítimo',
        'marketing/publicidade' => 'Marketing/publicidade',
        'mídias e entretenimento' => 'Mídias e entretenimento',
        'mineração' => 'Mineração',
        'petróleo e gás' => 'Petróleo e gás',
        'política' => 'Política',
        'imóveis' => 'Imóveis',
        'varejo/distribuição' => 'Varejo/distribuição',
        'segurança' => 'Segurança',
        'software' => 'Software',
        'esportes' => 'Esportes',
        'telecomunicações' => 'Telecomunicações',
        'transportes' => 'Transportes',
        'turismo' => 'Turismo',
        'outros' => 'Outros',
    ];
    // no cadastro o campo é "type"; na edição, "sector" (como nas telas originais)
    $segmentField = $account->exists ? 'sector' : 'type';
    $defaultColor = 'var(--principal-color, #874983)';
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-store">
    <div class="row">
        <x-form.input name="name" label="NOME:" :value="$account->name" col="md-8" />
        <x-form.input name="cnpj" label="CNPJ:" :value="$account->cnpj" col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="email" label="EMAIL:" :value="$account->email" col="md-4" />
        <x-form.input name="phone" label="TELEFONE:" :value="$account->phone" col="md-4" />
        <x-form.input name="whatsapp_sales" label="WHATSAPP PARA VENDAS:" :value="$account->whatsapp_sales" col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="site" label="SITE:" :value="$account->site" col="md-12" />
    </div>
</x-form.section>

<x-form.section title="APARÊNCIA" icon="fas fa-palette">
    <div class="row">
        <x-form.select name="image_id" label="LOGOMARCA:" :options="$logos" :selected="$account->image_id"
            placeholder="Sem logo" col="md-3" />
        <x-form.input name="principal_color" label="COR PRINCIPAL:"
            :value="$account->exists ? $account->principal_color : $defaultColor" col="md-3" />
        <x-form.input name="complementary_color" label="COR COMPLEMENTAR:"
            :value="$account->exists ? $account->complementary_color : $defaultColor" col="md-3" />
        <x-form.input name="opposite_color" label="COR OPOSTA:"
            :value="$account->exists ? $account->opposite_color : '#49d194'" col="md-3" />
    </div>
</x-form.section>

<x-form.section title="LOCALIZAÇÃO" icon="fas fa-map-marker-alt">
    <div class="row">
        <x-form.input name="address" label="ENDEREÇO:" :value="$account->address" col="md-6" />
        <x-form.input name="city" label="CIDADE:" :value="$account->city" col="md-3" />
        <x-form.select name="state" label="ESTADO:" :options="$states" :selected="$account->state" :placeholder="false"
            col="md-3" />
    </div>
    <div class="row">
        <x-form.input name="country" label="PAÍS:" :value="$account->exists ? $account->country : 'Brasil'" col="md-6" />
        <x-form.input name="zip_code" label="CEP:" :value="$account->zip_code" col="md-6" />
    </div>
</x-form.section>

<x-form.section title="PERFIL" icon="fas fa-building">
    <div class="row">
        <x-form.select :name="$segmentField" label="SETOR:" :options="$segments"
            :selected="$account->exists ? $account->sector : null" col="md-4" placeholder="" />
        <x-form.input name="employees" label="QTDE EMPREGADOS:" :value="$account->employees" col="md-4" />
        <x-form.input :type="$account->exists ? 'number' : 'text'" name="revenues" label="FATURAMENTO:"
            :value="$account->revenues" col="md-4" />
    </div>
    @if ($account->exists)
        <div class="row">
            <x-form.input name="competitive_advantage" label="DIFERENCIAL COMPETITIVO:"
                :value="$account->competitive_advantage" col="md-8" />
            <x-form.select name="business_model" label="MODELO DE NEGÓCIOS:" :options="$businessModelTypes"
                :selected="$account->business_model" placeholder="" col="md-4" />
        </div>
        <x-form.textarea name="description" label="DESCRIÇÃO:" :value="$account->description" rows="8" editor />
        <x-form.textarea name="value_offer" label="PROPOSTA DE VALOR:" :value="$account->value_offer" rows="6" editor />
    @endif
</x-form.section>

<x-form.section title="SITUAÇÃO" icon="fas fa-flag">
    <div class="row">
        @if ($account->exists)
            <x-form.select name="status" label="SITUAÇÃO:" :options="$status" :selected="$account->status"
                :placeholder="false" col="md-4" />
        @else
            <x-form.select name="status" label="SITUAÇÃO:" :options="['ativo', 'pendente', 'desativado']"
                :placeholder="false" col="md-4" />
        @endif
    </div>
    @unless ($account->exists)
        @if (!empty($users) && count($users))
            <x-form.label>EQUIPE:</x-form.label>
            <div class="mb-3">
                @foreach ($users as $user)
                    <x-form.checkbox name="users[]" :value="$user->id" :label="$user->name" spacing="" />
                @endforeach
            </div>
        @endif
    @endunless
</x-form.section>
