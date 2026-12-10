{{--
    Campos do concorrente, compartilhados entre criar e editar.
    Variáveis: $competitor (novo ou existente), $accounts.
--}}
@php
    $states = ['Acre', 'Alagoas', 'Amapá', 'Amazonas', 'Bahia', 'Ceará', 'Distrito Federal', 'Espírito Santo', 'Goiás', 'Maranhão', 'Mato Grosso', 'Mato Grosso do Sul', 'Minas Gerais', 'Pará', 'Paraíba', 'Paraná', 'Pernambuco', 'Piauí', 'Rio de Janeiro', 'Rio Grande do Norte', 'Rio Grande do Sul', 'Rondônia', 'Roraima', 'Santa Catarina', 'São Paulo', 'Sergipe', 'Tocantins'];
    $types = ['Agricultura' => 'Agricultura', 'Biotecnologia' => 'Biotecnologia', 'Química41' => 'Substâncias e produtos químicos', 'Aeroespacial' => 'Aeroespacial', 'Computadores e hardware' => 'Computadores e hardware', 'Construção' => 'Construção', 'Consultoria' => 'Consultoria', 'Produtos de consumo' => 'Produtos de consumo', 'Serviços ao consumidor' => 'Serviços ao consumidor', 'Marketing digital' => 'Marketing digital', 'Educação' => 'Educação', 'Eletrônica' => 'Eletrônica', 'Moda' => 'Moda', 'Serviços financeiros' => 'Serviços financeiros', 'Alimentos e bebidas' => 'Alimentos e bebidas', 'Jogos' => 'Jogos', 'Serviços de saúde' => 'Serviços de saúde', 'Indústria' => 'Indústria', 'Internet/serviços da web' => 'Internet/serviços da web', 'Serviços de TI' => 'Serviços de TI', 'Jurídico' => 'Jurídico', 'Estilo de vida' => 'Estilo de vida', 'Marítimo' => 'Marítimo', 'Marketing/publicidade' => 'Marketing/publicidade', 'Mídias e entretenimento' => 'Mídias e entretenimento', 'Mineração' => 'Mineração', 'Petróleo e gás' => 'Petróleo e gás', 'Imóveis' => 'Imóveis', 'Varejo/distribuição' => 'Varejo/distribuição', 'Segurança' => 'Segurança', 'Software' => 'Software', 'Esportes' => 'Esportes', 'Telecomunicações' => 'Telecomunicações', 'Transportes' => 'Transportes', 'Turismo' => 'Turismo', 'Outros' => 'Outros'];
@endphp

<x-form.section title="IDENTIFICAÇÃO" icon="fas fa-trophy">
    <div class="row">
        <x-form.select name="account_id" label="DONO:" :options="$accounts" :selected="$competitor->account_id"
            :placeholder="false" col="md-4" />
        <x-form.input name="name" label="NOME:" :value="$competitor->name" col="md-8" />
    </div>
    <div class="row">
        <x-form.input name="description" label="DESCRIÇÃO:" :value="$competitor->description" col="md-8" />
        <x-form.select name="type" label="TIPO:" :options="$types" :selected="$competitor->type" :placeholder="false"
            col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="site" label="SITE:" :value="$competitor->site" col="md-12" />
    </div>
</x-form.section>

<x-form.section title="LOCALIZAÇÃO" icon="fas fa-map-marker-alt">
    <div class="row">
        <x-form.input name="city" label="CIDADE:" :value="$competitor->city" col="md-4" />
        <x-form.select name="state" label="ESTADO:" :options="$states" :selected="$competitor->state"
            :placeholder="false" col="md-4" />
        <x-form.input name="country" label="PAÍS:" :value="$competitor->exists ? $competitor->country : 'Brasil'" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="GOOGLE MEU NEGÓCIO E IFOOD" icon="fas fa-store"
    hint="Se não possui sede e/ou loja física, marque NÃO SE APLICA.">
    <div class="row">
        <x-form.input name="google_business" label="GOOGLE MEU NEGÓCIO:"
            :value="$competitor->exists ? $competitor->google_business : 'não se aplica'" col="md-4" />
        <x-form.input type="number" step="any" name="google_business_score" label="PONTUAÇÃO:"
            :value="$competitor->google_business_score" col="md-4" />
        <x-form.input type="number" name="google_business_comments" label="QUANTIDADE DE COMENTÁRIOS:"
            :value="$competitor->google_business_comments" col="md-4" />
    </div>
    <div class="row">
        <x-form.input name="ifood" label="IFOOD:" :value="$competitor->exists ? $competitor->ifood : 'não se aplica'"
            col="md-4" />
        <x-form.input type="number" name="ifood_score" label="PONTUAÇÃO:" :value="$competitor->ifood_score" col="md-4" />
        <x-form.input type="number" name="ifood_comments" label="QUANTIDADE DE COMENTÁRIOS:"
            :value="$competitor->ifood_comments" col="md-4" />
    </div>
</x-form.section>

<x-form.section title="REDES SOCIAIS" icon="fas fa-share-alt">
    <div class="row">
        <x-form.input name="spotfy" label="SPOTIFY:" :value="$competitor->spotfy" col="md-12" />
    </div>
    <div class="row">
        <x-form.input type="number" min="0" name="facebook_followers" label="SEGUIDORES NO FACEBOOK:"
            :value="$competitor->facebook_followers ?? 0" col="md-4" />
        <x-form.input type="number" min="0" name="instagram_followers" label="SEGUIDORES NO INSTAGRAM:"
            :value="$competitor->instagram_followers ?? 0" col="md-4" />
        <x-form.input type="number" min="0" name="linkedin_followers" label="SEGUIDORES NO LINKEDIN:"
            :value="$competitor->linkedin_followers ?? 0" col="md-4" />
    </div>
    <div class="row">
        <x-form.input type="number" min="0" name="twitter_followers" label="SEGUIDORES NO TWITTER:"
            :value="$competitor->twitter_followers ?? 0" col="md-4" />
        <x-form.input type="number" min="0" name="pinterest_followers" label="SEGUIDORES NO PINTEREST:"
            :value="$competitor->pinterest_followers ?? 0" col="md-4" />
    </div>
</x-form.section>
